<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day6;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SolutionInterface;

class Day6Solution implements SolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);

        return (string) LightGrid::fromInput($input)->getMiddleLight()->id;
    }
}
