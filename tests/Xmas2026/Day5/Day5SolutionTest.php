<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day5;

use Jean85\AdventOfCode\Xmas2026\Day5\Day5Solution;
use PHPUnit\Framework\TestCase;

class Day5SolutionTest extends TestCase
{
    public const string TEST_INPUT = '[9] [*9] [/2] [1->9] [oct] [bksp]';

    public function test(): void
    {
        $Day5Solution = new Day5Solution();

        $this->assertSame('4268', $Day5Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        $Day5Solution = new Day5Solution();

        $this->assertSame('35332647', $Day5Solution->solveSecondPart(self::TEST_INPUT));
    }
}
