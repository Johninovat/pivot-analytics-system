<?php
namespace App\Services;

class PivotCalculatorService
{
    public function calculate(float $high, float $low, float $close): array
    {
        $p = ($high + $low + $close) / 3;
        return [
            'R3' => $high + 2 * ($p - $low),
            'R2' => $p + ($high - $low),
            'R1' => (2 * $p) - $low,
            'P'  => $p,
            'S1' => (2 * $p) - $high,
            'S2' => $p - ($high - $low),
            'S3' => $low - 2 * ($high - $p),
        ];
    }
}
