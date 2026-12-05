<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day5;

use Jean85\AdventOfCode\Xmas2026\Day5\Day5Solution;
use PHPUnit\Framework\TestCase;

class Day5SolutionTest extends TestCase
{
    public function test(): void
    {
        $Day5Solution = new Day5Solution();
        $input = '[9] [*9] [/2] [1->9] [oct] [bksp]';

        $this->assertSame('4268', $Day5Solution->solve($input));
    }

    public function testPartTwo(): void
    {
        self::markTestIncomplete();
        $Day5Solution = new Day5Solution();
        $input = 'rro??
?g
?g???
??r?????
??g?
??
yy?v?o
???v
b?g??
?y??v?or
????r?o
??
?????
?r??v?r';

        $this->assertSame('16', $Day5Solution->solveSecondPart($input));
    }
}
