<?php
namespace App\Services;
final class StockService {
    public function available(int $received, int $issued): int {
        return $received - $issued;
    }
}
