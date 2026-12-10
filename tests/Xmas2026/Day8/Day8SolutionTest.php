<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day8;

use Jean85\AdventOfCode\Xmas2026\Day8\Day8Solution;
use PHPUnit\Framework\TestCase;

class Day8SolutionTest extends TestCase
{
    private const string TEST_INPUT = 'Seed: abcde
Password start: 60
Password length: 8';

    public function test(): void
    {
        $day8Solution = new Day8Solution();

        $this->assertSame('dceacbed', $day8Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        $day8Solution = new Day8Solution();

        $this->assertSame('edebcaac', $day8Solution->solveSecondPart(self::TEST_INPUT));
    }
}
