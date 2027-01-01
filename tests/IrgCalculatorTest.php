<?php

use PHPUnit\Framework\TestCase;
use Calcirg\CalcIrgdz2022\IrgCalculator;

class IrgCalculatorTest extends TestCase
{
    public function test_calculate_irg(): void
    {
        $result = IrgCalculator::calculate(50000);

        $this->assertEquals(5800.0, $result);
    }

    public function test_format_result_to_two_decimal_places(): void
    {
        $result = IrgCalculator::format2(5800);

        $this->assertEquals('5800.00', $result);
    }
}