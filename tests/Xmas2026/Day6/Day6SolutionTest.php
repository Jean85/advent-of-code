<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day6;

use Jean85\AdventOfCode\Xmas2026\Day6\Day6Solution;
use PHPUnit\Framework\TestCase;

class Day6SolutionTest extends TestCase
{
    private const string TEST_INPUT = '7-8
6-9,8
1-4,6
5-7,6,2
9-2,4
3-1
8-3';

    public function test(): void
    {
        $day6Solution = new Day6Solution();

        $this->assertSame('6', $day6Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        self::markTestIncomplete();
        $day6Solution = new Day6Solution();

        $this->assertSame('193050', $day6Solution->solveSecondPart(self::TEST_INPUT));
    }
}
