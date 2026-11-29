<?php
declare(strict_types=1);
namespace App\Services;
use Illuminate\Support\Facades\DB;
final class StockPosting {
    public function post(int $stockId, int $delta, string $requestId): int {
        if ($delta === 0 || trim($requestId) === '') {
            throw new \InvalidArgumentException('Invalid movement');
        }
        return DB::transaction(function () use ($stockId, $delta, $requestId): int {
            $stock = DB::table('stocks')->where('id', $stockId)->lockForUpdate()->first();
            if (!$stock) throw new \DomainException('Unknown stock');
            $next = (int) $stock->quantity + $delta;
            if (!is_int($next) || $next < 0) throw new \DomainException('Invalid balance');
            DB::table('stock_movements')->insert(['stock_id'=>$stockId,'delta'=>$delta,'request_id'=>$requestId]);
            DB::table('stocks')->where('id',$stockId)->update(['quantity'=>$next]);
            return $next;
        }, 3);
    }
}
