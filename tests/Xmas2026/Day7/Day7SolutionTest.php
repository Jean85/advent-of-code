<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day7;

use Jean85\AdventOfCode\Xmas2026\Day7\Day7Solution;
use PHPUnit\Framework\TestCase;

class Day7SolutionTest extends TestCase
{
    private const string TEST_INPUT = 'A is at 10606,13707
B is +17,-161 from A
C is -91,+60 from D
E is at 10379,13888
G is +0,-0 from H
SHOVEL is between F and C
F is at 9960,13817
D is between E and B';

    public function test(): void
    {
        $day7Solution = new Day7Solution();

        $this->assertSame('10185,13797', $day7Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        self::markTestIncomplete();
        $day7Solution = new Day7Solution();

        $this->assertSame('193050', $day7Solution->solveSecondPart(self::TEST_INPUT));
    }
}
