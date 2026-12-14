<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day10;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day10Solution implements SolutionInterface # , SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);

        $regions = [];
        foreach (explode("\n\n", $input) as $regionInput) {
            $regions[] = new Region($regionInput);
        }

        return $regions
            |> array_map(fn(Region $r): int => $r->calculateInstructionTotalCost(), ?)
            |> array_reduce(?, fn(int $a, int $b): int => $a * $b, 1)
            |> strval(...);
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
    }
}
