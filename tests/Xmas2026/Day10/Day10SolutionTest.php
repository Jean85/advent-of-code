<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day10;

use Jean85\AdventOfCode\Xmas2026\Day10\Day10Solution;
use PHPUnit\Framework\TestCase;

class Day10SolutionTest extends TestCase
{
    private const string TEST_INPUT = '###################
#@#...#@....#@....#
#.#.#.#.###.#.#####
#...#.#.#.#.#.#...#
#.#####.#.#.#.#.#.#
#....S#...#S#...#S#
###################

#########################
#@..#.#@....#@..#.#@....#
#.###.#.#####.#.#.#####.#
#.....#.#...#.#.#.#.#...#
#####.#.#.###.###.#.#.###
#....S#....S#....S#....S#
#########################

#########################
#@..#...#@....#.#@......#
#.#.#.#.#.#####.#.#.#####
#.#...#.#.#.....#.#.....#
#.#######.#.###.#.#####.#
#...#...#.#...#.#.#...#.#
#.#.#.###.###.#.#.###.#.#
#.#....S#.....#S#...#..S#
#########################';

    public function test(): void
    {
        self::markTestIncomplete();
        $day10Solution = new Day10Solution();

        $this->assertSame('48384', $day10Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        self::markTestIncomplete();
        $day10Solution = new Day10Solution();

        $this->assertSame($expectedMap, Mainboard::from($input)->deduceSingleCircuit()->getMap()->__toString());
        $this->assertSame($expected, $day10Solution->solveSecondPart($input));
    }
}
