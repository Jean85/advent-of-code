<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day4;

use Jean85\AdventOfCode\Xmas2026\Day4\Day4Solution;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class Day4SolutionTest extends TestCase
{
    public function test(): void
    {
        $day4Solution = new Day4Solution();
        $input = 'rgbrgbrgbr
?rv
o??v???y
??bg?v??
??b?????
???';

        $this->assertSame('16', $day4Solution->solve($input));
    }

    public static function stepTwoDataProvider(): array
    {
        return [
            ['rgbrgbrgbr', 3],
        ];
    }

    #[DataProvider('stepTwoDataProvider')]
    public function testPartTwo(string $input, int $expected): void
    {
        self::markTestIncomplete();
        $day4Solution = new Day4Solution();

        $this->assertSame((string) $expected, $day4Solution->solveSecondPart($input));
    }
}
