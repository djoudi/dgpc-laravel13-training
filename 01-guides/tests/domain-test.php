<?php
declare(strict_types=1);
function balance(int $current, int $delta): int {
    if ($delta === 0 || $current < 0 || $delta < -2147483647 || $delta > 2147483647 || $current > 2147483647) throw new DomainException('Invalid input');
    $next = $current + $delta;
    if ($next < 0 || $next > 2147483647) throw new DomainException('Invalid balance');
    return $next;
}
foreach ([[0,100,100],[100,-30,70],[70,-70,0]] as [$a,$b,$expected]) {
    if (balance($a,$b)!==$expected) throw new RuntimeException('Unexpected balance');
}
foreach ([[-1,1],[0,-1],[70,-71],[70,0],[2147483647,1]] as [$a,$b]) {
    try { balance($a,$b); throw new RuntimeException('Expected refusal'); } catch (DomainException $e) {}
}
echo "OK: 8 domain cases\n";
