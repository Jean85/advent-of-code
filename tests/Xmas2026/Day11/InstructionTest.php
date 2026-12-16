<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day11;

use Jean85\AdventOfCode\Xmas2026\Day11\Addition;
use Jean85\AdventOfCode\Xmas2026\Day11\Instruction;
use Jean85\AdventOfCode\Xmas2026\Day11\Subtraction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InstructionTest extends TestCase
{
    #[DataProvider('instructionsDataProvider')]
    public function testCreate(Instruction $expected, string $input): void
    {
        $this->assertEquals($expected, Instruction::createFrom($input));
    }

    public static function instructionsDataProvider(): array
    {
        return [
            [new Addition(48, 'acc < 460'), 'acc = acc + 48 if acc < 460'],
            [new Subtraction(1_538), 'acc = 1538 - acc'],
            [new Subtraction(2_109, 'acc > 1055'), 'acc = 2109 - acc if acc > 1055'],
            [new Addition(513), 'acc = acc + 513'],
            [new Addition(-8, 'acc > 1554'), 'acc = acc + -8 if acc > 1554'],
            [new Subtraction(3_937), 'acc = 3937 - acc'],
            [new Subtraction(4_773, 'acc > 2385'), 'acc = 4773 - acc if acc > 2385'],
            [new Addition(1, 'acc > 2380'), 'acc = acc + 1 if acc > 2380'],
            [new Subtraction(4_765, 'acc < 2382'), 'acc = 4765 - acc if acc < 2382'],
            [new Addition(-1, 'acc < 2384'), 'acc = acc + -1 if acc < 2384'],
            [new Subtraction(4_769, 'acc < 2385'), 'acc = 4769 - acc if acc < 2385'],
            [new Addition(-359), 'acc = acc + -359'],
        ];
    }
}
