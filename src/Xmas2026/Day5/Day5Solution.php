<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day5Solution implements SolutionInterface, SecondPartSolutionInterface
{
    private function searchReachableNumbers(?string $input, int $upTo): string
    {
        $input ??= Input::read(__DIR__);
        $microwave = Microwave::createFromInput($input);

        return (string) array_sum(
            $microwave->findAllReachableNumbers($upTo),
        );
    }

    public function solve(?string $input = null): string
    {
        return $this->searchReachableNumbers($input, 3);
    }

    public function solveSecondPart(?string $input = null): string
    {
        return $this->searchReachableNumbers($input, PHP_INT_MAX);
    }
}
