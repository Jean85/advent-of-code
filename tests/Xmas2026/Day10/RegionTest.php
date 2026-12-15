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

    public static function costDataProvider(): array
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
    #[DataProvider('broadcastDataProvider')]
    public function testCalculateBroadcastInstructionCost(int $expectedCost, string $input): void
    {
        $region = new Region($input);

        $this->assertSame($expectedCost, $region->calculateBroadcastInstructionCost());
    }

    public static function broadcastDataProvider(): array
    {
        return [
            'this' => [21, '###################
#@#...#@....#@....#
#.#.#.#.###.#.#####
#...#.#.#.#.#.#...#
#.#####.#.#.#.#.#.#
#....S#...#S#...#S#
###################'],
            [16, '#########################
#@..#.#@....#@..#.#@....#
#.###.#.#####.#.#.#####.#
#.....#.#...#.#.#.#.#...#
#####.#.#.###.###.#.#.###
#....S#....S#....S#....S#
#########################'],
            [34, '#########################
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
