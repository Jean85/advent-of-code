<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day2;

use Jean85\AdventOfCode\Xmas2026\Day2\Day2Solution;
use PHPUnit\Framework\TestCase;

class Day2SolutionTest extends TestCase
{
    private const string TEST_INPUT = 'obbvb';

    public function test(): void
    {
        $day2Solution = new Day2Solution();

        $this->assertSame('16', $day2Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        $this->markTestIncomplete();
        $day2Solution = new Day2Solution();

        $this->assertSame('193050', $day2Solution->solveSecondPart(self::TEST_INPUT));
    }
}
