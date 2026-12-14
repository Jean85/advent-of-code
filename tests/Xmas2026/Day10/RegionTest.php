<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day10;

use Jean85\AdventOfCode\Xmas2026\Day10\Region;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RegionTest extends TestCase
{
    #[DataProvider('costDataProvider')]
    public function testCalculateInstructionTotalCost(int $expectedCost, string $input): void
    {
        $region = new Region($input);

        $this->assertSame($expectedCost, $region->calculateInstructionTotalCost());
    }

    public static function costDataProvider()
    {
        return [
            [28, '###################
#@#...#@....#@....#
#.#.#.#.###.#.#####
#...#.#.#.#.#.#...#
#.#####.#.#.#.#.#.#
#....S#...#S#...#S#
###################'],
            [36, '#########################
#@..#.#@....#@..#.#@....#
#.###.#.#####.#.#.#####.#
#.....#.#...#.#.#.#.#...#
#####.#.#.###.###.#.#.###
#....S#....S#....S#....S#
#########################'],
            [48, '#########################
#@..#...#@....#.#@......#
#.#.#.#.#.#####.#.#.#####
#.#...#.#.#.....#.#.....#
#.#######.#.###.#.#####.#
#...#...#.#...#.#.#...#.#
#.#.#.###.###.#.#.###.#.#
#.#....S#.....#S#...#..S#
#########################'],
        ];
    }
}
