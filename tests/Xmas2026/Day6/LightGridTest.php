<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day6;

use Jean85\AdventOfCode\Xmas2026\Day6\LightGrid;
use PHPUnit\Framework\TestCase;

class LightGridTest extends TestCase
{
    public function testLightGrid(): void
    {
        $input = '7-8
6-9,8
1-4,6
5-7,6,2
9-2,4
3-1
8-3';

        $lightGrid = LightGrid::fromInput($input);

        $this->assertSame(6, $lightGrid->getMiddleLight()->id);
    }
}
