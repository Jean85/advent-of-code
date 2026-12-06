<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day6;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Xmas2026\Day6\Light;
use Jean85\AdventOfCode\Xmas2026\Day6\LightGrid;
use PHPUnit\Framework\TestCase;

class LightGridTest extends TestCase
{
    public const string TEST_INPUT = '7-8
6-9,8
1-4,6
5-7,6,2
9-2,4
3-1
8-3';

    public function testLightGrid(): void
    {
        $lightGrid = LightGrid::fromInput(self::TEST_INPUT);

        $this->assertSame(6, $lightGrid->getMiddleLight()->id);
    }

    public function testLightGridWithAlignment(): void
    {
        $lightGrid = LightGrid::fromInput(
            self::TEST_INPUT,
            new Light(1)->setCoordinates(new Coordinates(11, 20)),
            new Light(2)->setCoordinates(new Coordinates(10, 22)),
            new Light(3)->setCoordinates(new Coordinates(12, 20)),
        );

        $this->assertEquals(new Coordinates(12, 22), $lightGrid->getLight(7)->getCoordinates());
    }
}
