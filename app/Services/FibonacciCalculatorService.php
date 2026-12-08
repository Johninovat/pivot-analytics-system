<?php
namespace App\Services;

class FibonacciCalculatorService
{
    public function calculate(float $high, float $low, string $trend): array
    {
        $range = $high - $low;
        $ratios = [0.236, 0.382, 0.5, 0.618, 0.786];
        $extensions = [1.382, 1.5, 1.618, 2.0, 2.382, 2.618];
        $result = ['retracement' => [], 'extension' => []];

        foreach ($ratios as $ratio) {
            $label = rtrim(rtrim(number_format($ratio * 100, 1), '0'), '.').'%';
            $result['retracement'][$label] = $trend === 'uptrend'
                ? $high - ($range * $ratio)
                : $low + ($range * $ratio);
        }

        foreach ($extensions as $ratio) {
            $label = rtrim(rtrim(number_format($ratio * 100, 1), '0'), '.').'%';
            $result['extension'][$label] = $trend === 'uptrend'
                ? $high + ($range * ($ratio - 1))
                : $low - ($range * ($ratio - 1));
        }

        return $result;
    }
}
