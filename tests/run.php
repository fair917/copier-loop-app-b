<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Stock;

$stock = new Stock();
$stock->receive(300, 10);
$stock->receive(120, 5);

/** @var list<array{string, int, int}> $cases 名前、期待する値、実際の値 */
$cases = [
    ['評価額', 3600, $stock->value()],
];

$failed = 0;
foreach ($cases as [$name, $expected, $actual]) {
    $ok = $expected === $actual;
    $failed += $ok ? 0 : 1;
    printf("%s %s（期待 %d / 実際 %d）\n", $ok ? 'OK' : 'NG', $name, $expected, $actual);
}

exit($failed === 0 ? 0 : 1);
