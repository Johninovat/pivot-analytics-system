<?php
require __DIR__.'/../app/Services/PivotCalculatorService.php';
require __DIR__.'/../app/Services/FibonacciCalculatorService.php';

use App\Services\PivotCalculatorService;
use App\Services\FibonacciCalculatorService;

$pivot = (new PivotCalculatorService())->calculate(110, 90, 100);
$fib = (new FibonacciCalculatorService())->calculate(200, 100, 'uptrend');

$checks = [
    'Pivot P = 100' => abs($pivot['P'] - 100) < 0.000001,
    'Pivot R1 = 110' => abs($pivot['R1'] - 110) < 0.000001,
    'Pivot S1 = 90' => abs($pivot['S1'] - 90) < 0.000001,
    'Fib 23.6 = 176.4' => abs($fib['retracement']['23.6%'] - 176.4) < 0.000001,
    'Fib 138.2 = 238.2' => abs($fib['extension']['138.2%'] - 238.2) < 0.000001,
    'Fib 150 = 250' => abs($fib['extension']['150%'] - 250.0) < 0.000001,
    'Fib 161.8 = 261.8' => abs($fib['extension']['161.8%'] - 261.8) < 0.000001,
    'Fib 238.2 = 338.2' => abs($fib['extension']['238.2%'] - 338.2) < 0.000001,
];

foreach ($checks as $name => $ok) echo ($ok ? '[PASS] ' : '[FAIL] ').$name.PHP_EOL;
exit(in_array(false, $checks, true) ? 1 : 0);
