<?php
namespace Tests\Unit;

use App\Services\PivotCalculatorService;
use PHPUnit\Framework\TestCase;

class PivotCalculatorServiceTest extends TestCase
{
    public function test_it_calculates_classic_pivot_levels(): void
    {
        $result = (new PivotCalculatorService())->calculate(110, 90, 100);
        $this->assertEqualsWithDelta(100, $result['P'], 0.000001);
        $this->assertEqualsWithDelta(110, $result['R1'], 0.000001);
        $this->assertEqualsWithDelta(90, $result['S1'], 0.000001);
        $this->assertEqualsWithDelta(120, $result['R2'], 0.000001);
        $this->assertEqualsWithDelta(80, $result['S2'], 0.000001);
    }
}
