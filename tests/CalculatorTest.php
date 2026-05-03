<?php

/**
 * Tests for Calculator.
 */

namespace Test;

use App\Calculator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Class CalculatorTest.
 */
#[CoversClass(Calculator::class)]
class CalculatorTest extends TestCase
{
    /**
     * Test add() method.
     */
    public function testAdd()
    {
        $calculator = new Calculator();
        $result = $calculator->add(67, 69);

        // assert that your calculator added the numbers correctly!
        $this->assertEquals(136, $result);
    }
}
