<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day11Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $computer = Computer::create($input);

        return (string) $computer->runProgram();
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $computer = Computer::create($input);

        $count = 0;
        foreach ($computer->reverseRunProgram() as $range) {
            $count += $range->end - $range->start + 1;
        }

        return (string) $count;
    }
}
