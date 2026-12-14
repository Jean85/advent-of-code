<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day9;

use Jean85\AdventOfCode\Xmas2026\Day9\Day9Solution;
use Jean85\AdventOfCode\Xmas2026\Day9\Mainboard;
use PHPUnit\Framework\Attributes\DataProvider;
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

    #[DataProvider('partTwoDataProvider')]
    public function testPartTwo(string $expected, string $input, string $expectedMap): void
    {
        $day9Solution = new Day9Solution();

        $this->assertSame($expectedMap, Mainboard::from($input)->deduceSingleCircuit()->getMap()->__toString());
        $this->assertSame($expected, $day9Solution->solveSecondPart($input));
    }

    public static function partTwoDataProvider(): array
    {
        return [
            ['662985', 'F-7#F7
L.....
F..JF.
L..7..
F.....
L-J#LJ', 'F-7#F7
L7|FJ|
FJLJFJ
L7F7L7
FJ|L7|
L-J#LJ'],
            'debug' => ['2663193', '..........
.|.F..|...
..|....-..
...L.F-..J
L...#...-.
.....-...|
..7#L..|..
|.........
..||..-.-.
..........',
                'F7F-7F7F-7
|||FJ||L7|
||||FJL-J|
|LJLJF---J
L--7#L---7
F--JF-7F7|
|F7#L7||||
|||F7|LJLJ
|||||L---7
LJLJL----J', ],
        ];
    }
}
