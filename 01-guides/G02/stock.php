<?php
declare(strict_types=1);
enum MovementType: string { case IN = 'in'; case OUT = 'out'; }
final class Product {
    private int $quantity = 0;
    public function __construct(public readonly string $sku) {}
    public function quantity(): int { return $this->quantity; }
    public function move(MovementType $type, int $qty): void {
        if ($qty <= 0) throw new InvalidArgumentException('Positive quantity required');
        if ($type === MovementType::OUT && $qty > $this->quantity)
            throw new DomainException('Insufficient stock');
        $this->quantity += $type === MovementType::IN ? $qty : -$qty;
    }
}
$p = new Product('P001');
$p->move(MovementType::IN, 100);
$p->move(MovementType::OUT, 30);
if ($p->quantity() !== 70) throw new RuntimeException('Wrong balance');
try { $p->move(MovementType::OUT, 71); throw new RuntimeException('Expected refusal'); }
catch (DomainException $e) { echo $e->getMessage(), PHP_EOL; }
if ($p->quantity() !== 70) throw new RuntimeException('Balance changed');
echo 'OK: 70', PHP_EOL;
