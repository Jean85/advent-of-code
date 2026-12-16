<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day11;

use Jean85\AdventOfCode\Xmas2026\Day11\Day11Solution;
use PHPUnit\Framework\TestCase;

class Day11SolutionTest extends TestCase
{
    private const string TEST_INPUT = 'acc = acc + 48 if acc < 460
acc = 1538 - acc
acc = 2109 - acc if acc > 1055
acc = acc + 513
acc = acc + -8 if acc > 1554
acc = 3937 - acc
acc = 4773 - acc if acc > 2385
acc = acc + 1 if acc > 2380
acc = 4765 - acc if acc < 2382
acc = acc + -1 if acc < 2384
acc = 4769 - acc if acc < 2385
acc = acc + -359';

    public function test(): void
    {
        $day11Solution = new Day11Solution();

        $this->assertSame('3545', $day11Solution->solve(self::TEST_INPUT));
    }

    public function testPartTwo(): void
    {
        self::markTestIncomplete();
        $day11Solution = new Day11Solution();

        $this->assertSame($expectedMap, Mainboard::from($input)->deduceSingleCircuit()->getMap()->__toString());
        $this->assertSame($expected, $day11Solution->solveSecondPart($input));
    }
}
