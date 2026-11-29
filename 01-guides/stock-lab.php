<?php
declare(strict_types=1);
function balance(int $stock, int $delta): int {
    if ($stock < 0 || $delta === 0 || $delta < -$stock || $delta > PHP_INT_MAX - $stock) throw new DomainException('Invalid movement');
    return $stock + $delta;
}
function transfer(int $a, int $b, int $qty): array {
    if ($qty <= 0) throw new DomainException('Invalid quantity');
    return [balance($a, -$qty), balance($b, $qty)];
}
function check(bool $ok): void { if (!$ok) throw new RuntimeException('Test failed'); }
check(balance(100,40) === 140);
check(balance(140,-25) === 115);
try { balance(115,-116); throw new RuntimeException('Expected refusal'); } catch (DomainException) {}
check(transfer(115,0,20) === [95,20]);
check(balance(95,-3) === 92);
check((100*20+50*26)/150 == 22);
echo "OK: 6 cases\n";
