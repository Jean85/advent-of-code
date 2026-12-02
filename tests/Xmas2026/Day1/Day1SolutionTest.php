<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day1;

use Jean85\AdventOfCode\Xmas2026\Day1\Day2Solution;
use PHPUnit\Framework\TestCase;

class Day1SolutionTest extends TestCase
{
    private const string TEST_INPUT = '57
57
55
57
76
78
57
45
43
78
43
76
43
78
57
45
57
76
43
43
76';

    public function test(): void
    {
        $day1Solution = new Day2Solution();

        $this->assertSame('186276', $day1Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        $day1Solution = new Day2Solution();

        $this->assertSame('193050', $day1Solution->solveSecondPart(self::TEST_INPUT));
    }
}
