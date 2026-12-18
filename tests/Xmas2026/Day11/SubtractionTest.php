<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day11;

use Jean85\AdventOfCode\Xmas2026\Day11\Range;
use Jean85\AdventOfCode\Xmas2026\Day11\Subtraction;
use PHPUnit\Framework\TestCase;

class SubtractionTest extends TestCase
{
    public function testReverse(): void
    {
        $subtraction = new Subtraction(2);

        $accumulator = 10;
        $result = $subtraction->applyOperation($accumulator);

        $this->assertEquals(
            [new Range($accumulator, $accumulator)],
            iterator_to_array($subtraction->reverse([new Range($result, $result)])),
        );
    }
}
