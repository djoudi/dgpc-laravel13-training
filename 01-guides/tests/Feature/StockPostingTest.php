<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Actions\Stock\PostMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DomainException;
final class StockPostingTest extends TestCase {
    public function test_posting_and_replay(): void {
        self::assertSame('pgsql', DB::connection()->getDriverName());
        self::assertSame('gestock_test', DB::connection()->getDatabaseName());
        DB::beginTransaction();
        try {
            $sku = (string) Str::uuid();
            $p = DB::table('products')->insertGetId(['sku'=>$sku]);
            $w = DB::table('warehouses')->insertGetId(['name'=>$sku]);
            $s = DB::table('stocks')->insertGetId(['product_id'=>$p,'warehouse_id'=>$w,'quantity'=>100]);
            $action = app(PostMovement::class);
            $key = (string) Str::uuid();
            $id = $action->execute($s,-30,$key);
            self::assertSame($id,$action->execute($s,-30,$key));
            foreach ([[-71,(string) Str::uuid()],[-31,$key]] as [$delta,$ref]) {
                try { $action->execute($s,$delta,$ref); self::fail('Expected refusal'); }
                catch (DomainException $e) { self::assertNotEmpty($e->getMessage()); }
            }
            self::assertSame(70,(int) DB::table('stocks')->where('id',$s)->value('quantity'));
            self::assertSame(1,DB::table('stock_movements')->where('stock_id',$s)->count());
        } finally { DB::rollBack(); }
    }
}
