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
    public function test_calculate_zero_salary(): void
{
    $this->assertEquals(0.0, IrgCalculator::calculate(0));
}

public function test_calculate_negative_salary(): void
{
    $this->assertEquals(0.0, IrgCalculator::calculate(-1000));
}
public function test_calculate_from_text(): void
{
    $this->assertEquals(
        IrgCalculator::calculate(50000),
        IrgCalculator::calculateFromText('50000')
    );
}

public function test_calculate_from_text_with_decimal(): void
{
    $this->assertEquals(
        IrgCalculator::calculate(50000),
        IrgCalculator::calculateFromText('50000.00')
    );
}

public function test_calculate_from_empty_text(): void
{
    $this->assertEquals(
        0.0,
        IrgCalculator::calculateFromText('')
    );
}
}