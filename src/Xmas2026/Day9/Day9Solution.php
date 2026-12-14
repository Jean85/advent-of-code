<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day9;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day9Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);

        return (string) Mainboard::from($input)
            ->deduceAllTraces()
            ->calculatePrintTime();
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);

        return (string) Mainboard::from($input)
            ->deduceSingleCircuit()
            ->calculatePrintTime();
    }
}
