<?php

namespace Tests\Unit;

use App\Services\FibonacciCalculatorService;
use PHPUnit\Framework\TestCase;

class FibonacciCalculatorServiceTest extends TestCase
{
    public function test_uptrend_retracement_and_extension(): void
    {
        $result = (new FibonacciCalculatorService())->calculate(120, 100, 'uptrend');

        $this->assertEqualsWithDelta(115.28, $result['retracement']['23.6%'], 0.000001);
        $this->assertEqualsWithDelta(112.36, $result['retracement']['38.2%'], 0.000001);
        $this->assertEqualsWithDelta(110.0,  $result['retracement']['50%'],   0.000001);
        $this->assertEqualsWithDelta(107.64, $result['retracement']['61.8%'], 0.000001);
        $this->assertEqualsWithDelta(104.28, $result['retracement']['78.6%'], 0.000001);
        $this->assertEqualsWithDelta(132.36, $result['extension']['161.8%'],  0.000001);
    }
}