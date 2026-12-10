<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day9;

use Jean85\AdventOfCode\Xmas2026\Day9\Day9Solution;
use PHPUnit\Framework\TestCase;

class Day9SolutionTest extends TestCase
{
    public function test(): void
    {
        $day9Solution = new Day9Solution();

        $this->assertSame('1853455', $day9Solution->solve('F7F-.....7
|||F..|L..
..||FJL-..
...LJF-..J
L..7#L..-7
F..JF-.F7|
|F7#L..|||
|||F...JLJ
||||..---7
LJLJL----J'));
    }

    public function testPartTwo(): void
    {
        self::markTestIncomplete();
        $day9Solution = new Day9Solution();

        $this->assertSame('edebcaac', $day9Solution->solveSecondPart(self::TEST_INPUT));
    }
}
