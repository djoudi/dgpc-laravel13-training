<?php
declare(strict_types=1);
namespace App\Actions\Stock;
use Illuminate\Support\Facades\DB;
use DomainException;
use InvalidArgumentException;
final class PostMovement {
    // Caller must authorize access to this stock and validate UUID.
    public function execute(int $stockId, int $delta, string $requestId): int {
        if ($delta === 0 || $delta < -2147483647 || $delta > 2147483647) {
            throw new InvalidArgumentException('Invalid delta');
        }
        return DB::transaction(function () use ($stockId, $delta, $requestId) {
            $stock = DB::table('stocks')->where('id', $stockId)->lockForUpdate()->first();
            if (!$stock) throw new DomainException('Stock absent');
            $existing = DB::table('stock_movements')->where('request_id', $requestId)->first();
            if ($existing) {
                if ((int)$existing->stock_id !== $stockId || (int)$existing->delta !== $delta) {
                    throw new DomainException('Idempotency conflict');
                }
                return (int)$existing->id;
            }
            $next = (int)$stock->quantity + $delta;
            if ($next < 0 || $next > 2147483647) throw new DomainException('Invalid balance');
            $id = DB::table('stock_movements')->insertGetId([
                'stock_id'=>$stockId, 'delta'=>$delta, 'request_id'=>$requestId,
                'created_at'=>now(),
            ]);
            DB::table('stocks')->where('id',$stockId)->update(['quantity'=>$next]);
            return (int)$id;
        }, 3);
    }
}
