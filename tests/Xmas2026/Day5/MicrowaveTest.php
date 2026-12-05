<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day5;

use Jean85\AdventOfCode\Xmas2026\Day5\Button;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Append;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Backspace;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Divide;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Multiply;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Octal;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Replace;
use Jean85\AdventOfCode\Xmas2026\Day5\Display;
use Jean85\AdventOfCode\Xmas2026\Day5\Microwave;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MicrowaveTest extends TestCase
{
    public static function singleButtonPressDataProvider(): array
    {
        return [
            [0, new Append(3), 3],
            [3, new Append(3), 33],
            [0, new Multiply(11), 0],
            [123, new Multiply(11), 1_353],
            [118, new Divide(7), 16],
            [16, new Divide(7), 2],
            [101, new Replace(1, 8), 808],
            [0, new Replace(0, 8), 8],
            [123, new Octal(), 173],
            [173, new Octal(), 255],
            [26, new Backspace(), 2],
            [2, new Backspace(), 0],
            [0, new Backspace(), 0],
            [4_096, new Multiply(2), 8_192],
        ];
    }

    #[DataProvider('singleButtonPressDataProvider')]
    public function testButtonsInSequence(int $start, Button $button, int $expectedResult): void
    {
        $display = $button->press(Display::fromInt($start));

        $this->assertSame($expectedResult, $display->getAsInt());
    }

    public function testPressAllButtonsInSequence(): void
    {
        $microwave = new Microwave([
            new Multiply(2),
            new Multiply(2),
        ], Display::fromInt(4_096));

        $this->assertSame(8_192, $microwave->pressAllButtonsInSequence()->getAsInt());
    }

    public function testCreateFromInput(): void
    {
        $microwave = Microwave::createFromInput('[9] [*9] [/2] [1->9] [oct] [bksp]');

        $this->assertEquals([
            new Append(9),
            new Multiply(9),
            new Divide(2),
            new Replace(1, 9),
            new Octal(),
            new Backspace(),
        ], $microwave->getButtons());
    }

    public function testFindAllReachableNumbers(): void
    {
        $microwave = Microwave::createFromInput('[9] [*9] [/2] [1->9] [oct] [bksp]');
        $allReachableNumbers = iterator_to_array($microwave->findAllReachableNumbers(3));
        $allReachableNumbers = array_unique($allReachableNumbers);
        sort($allReachableNumbers);

        $this->assertEquals(
            [0, 1, 2, 4, 5, 8, 9, 11, 13, 36, 40, 49, 81, 89, 99, 119, 121, 143, 729, 819, 891, 999],
            $allReachableNumbers,
        );
    }

    public function testFindAllReachableNumbersWithInfinitePressings(): void
    {
        $microwave = Microwave::createFromInput('[9] [*9] [/2] [1->9] [oct] [bksp]');
        $allReachableNumbers = iterator_to_array($microwave->findAllReachableNumbers(PHP_INT_MAX));
        $allReachableNumbers = array_unique($allReachableNumbers);

        $this->assertSame(35_332_647, array_sum($allReachableNumbers));
    }
}
