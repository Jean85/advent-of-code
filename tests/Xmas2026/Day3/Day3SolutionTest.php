<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day3;

use Jean85\AdventOfCode\Xmas2026\Day3\Day3Solution;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class Day3SolutionTest extends TestCase
{
    public static function stepOneDataProvider(): array
    {
        return [
            [
                '#...#
.....
.....
.....
#...#', 1],

            ['.#..#
.....
.....
.#..#
.....
', 1],
            ['.....
.....
.##..
.##..
.....
', 1],
            ['#.###
.##.#
##.##
.#.#.
.##.#', 1],

            ['#..#
.##.
.##.
#..#', 2],

            ['#...#
.....
..#.#
.....
#.#.#
', 2],
            ['#...#..
.......
..#...#
.......
#...#..
.......
..#...#
', 2],
            ['.##..
.##.#
.....
#.##.
..##.
', 2],
            ['#.#.#
                .....
#.#.#
.....
#.#.#', 5],
            ['#####
#####
#####
#####
#####', 30],
        ];
    }

    #[DataProvider('stepOneDataProvider')]
    public function test(string $input, int $expected): void
    {
        $day3Solution = new Day3Solution();

        $this->assertSame((string) $expected, $day3Solution->solve($input));
    }

    public static function stepTwoDataProvider()
    {
        return [
            ['#...#
.....
.....
.....
#...#', 1],

            ['.#...
....#
.....
#....
...#.', 1],

            ['..#..
.....
#...#
.....
..#..', 1],

            ['....#..
.......
#......
.......
......#
.......
..#....', 1],
            ['#..#..#
.......
.......
#..#..#
.......
.......
#..#..#', 6],

            ['..#....
....#..
.#....#
...#...
#....#.
..#....
....#..', 6],
            ['#.###
.##.#
##.##
.#.#.
.##.#', 5],
            ['#######
#######
#######
#######
#######
#######
#######', 196],
        ];
    }

    #[DataProvider('stepTwoDataProvider')]
    public function testPartTwo(string $input, int $expected): void
    {
        $day3Solution = new Day3Solution();

        $this->assertSame((string) $expected, $day3Solution->solveSecondPart($input));
    }
}
