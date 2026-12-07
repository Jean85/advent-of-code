<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day7;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Xmas2026\Day7\Between;
use Jean85\AdventOfCode\Xmas2026\Day7\ExactPosition;
use Jean85\AdventOfCode\Xmas2026\Day7\Instruction;
use Jean85\AdventOfCode\Xmas2026\Day7\RelativePosition;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InstructionTest extends TestCase
{
    public static function instructionInputDataProvider(): array
    {
        return [
            ['A is at 10606,13707', new ExactPosition('A', new Coordinates(10_606, 13_707))],
            ['B is +17,-161 from A', new RelativePosition('B', new Coordinates(17, -161), 'A')],
            ['C is -91,+60 from D', new RelativePosition('C', new Coordinates(-91, 60), 'D')],
            ['E is at 10379,13888', new ExactPosition('E', new Coordinates(10_379, 13_888))],
            ['G is +0,-0 from H', new RelativePosition('G', new Coordinates(0, 0), 'H')],
            ['SHOVEL is between F and C', new Between('SHOVEL', 'F', 'C')],
            ['F is at 9960,13817', new ExactPosition('F', new Coordinates(9_960, 13_817))],
            ['D is between E and B', new Between('D', 'E', 'B')],
        ];
    }

    #[DataProvider('instructionInputDataProvider')]
    public function testCreateFromInput(string $input, Instruction $expected): void
    {
        $this->assertEquals($expected, Instruction::createFromInput($input));
    }
}
