<?php

use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase
{
    public function testAddition(): void
    {
        $result = 100 + 200;

        $this->assertEquals(300, $result);
    }
}
