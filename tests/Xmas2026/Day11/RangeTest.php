<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day11;

use Jean85\AdventOfCode\Xmas2026\Day11\Range;
use PHPUnit\Framework\TestCase;

class RangeTest extends TestCase
{
    public function testCompact(): void
    {
        $this->assertEquals(
            [new Range(1, 1)],
            Range::compact([new Range(1, 1), new Range(1, 1)]),
        );
    }
}
