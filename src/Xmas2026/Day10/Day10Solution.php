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
        $costClosure = fn(Region $r): int => $r->calculateInstructionTotalCost();

        return $this->calculateSolution($input, $costClosure);
    }

    public function solveSecondPart(?string $input = null): string
    {
        $costClosure = static fn(Region $r): int => $r->calculateBroadcastInstructionCost();

        return $this->calculateSolution($input, $costClosure);
    }

    /**
     * @param \Closure(Region): int $costClosure
     */
    private function calculateSolution(?string $input, \Closure $costClosure): string
    {
        $input ??= Input::read(__DIR__);

        $regions = [];
        foreach (explode("\n\n", $input) as $regionInput) {
            $regions[] = new Region($regionInput);
        }

        return $regions
                |> array_map($costClosure, ?)
                |> array_reduce(?, fn(int $a, int $b): int => $a * $b, 1)
                |> strval(...);
    }
}
