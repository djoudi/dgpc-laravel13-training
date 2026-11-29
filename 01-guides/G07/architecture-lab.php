<?php
declare(strict_types=1);
interface StockReader { public function quantity(string $sku): int; }
final class MemoryStockReader implements StockReader {
    public function quantity(string $sku): int { return $sku === 'P001' ? 100 : 0; }
}
final class CheckAvailability {
    public function __construct(private StockReader $reader) {}
    public function execute(string $sku, int $qty): bool {
        if ($qty <= 0) throw new InvalidArgumentException('Positive quantity required');
        return $this->reader->quantity($sku) >= $qty;
    }
}
$action = new CheckAvailability(new MemoryStockReader());
if (!$action->execute('P001', 30) || $action->execute('P001', 101)) {
    throw new RuntimeException('Test failed');
}
try { $action->execute('P001', 0); throw new RuntimeException('Expected exception'); }
catch (InvalidArgumentException $e) { echo "Invalid quantity rejected\n"; }
echo "OK: availability checks\n";
