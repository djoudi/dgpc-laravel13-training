<?php
declare(strict_types=1);
// Autonomous algorithm lab, not a Laravel or SQL benchmark.
$rows = range(1, 20000); $targets = range(19000, 19199);
$index = array_fill_keys($rows, true);
foreach (['linear' => fn($v) => in_array($v, $rows, true), 'indexed' => fn($v) => isset($index[$v])] as $name => $find) {
    $samples = [];
    for ($r=0; $r<11; $r++) {
        $start = hrtime(true); $hits=0;
        foreach ($targets as $v) { $hits += (int)$find($v); }
        if ($hits !== count($targets)) throw new RuntimeException('Incorrect result');
        if ($r>0) $samples[]=(hrtime(true)-$start)/1e6;
    }
    sort($samples);
    printf("%s: median %.3f ms; 200 hits; 10 repetitions\n", $name, ($samples[4]+$samples[5])/2);
}
echo "Index construction excluded; memory trade-off not measured.\n";
