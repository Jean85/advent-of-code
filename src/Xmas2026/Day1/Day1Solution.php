<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day1;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day1Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        return $this->findTopThreeRecurrentIds($input, asort(...));
    }
    public function solveSecondPart(?string $input = null): string
    {
        return $this->findTopThreeRecurrentIds($input, arsort(...));
    }
    private function findTopThreeRecurrentIds(?string $input = null, callable $sortFunction): string
    {
        $input ??= Input::read(__DIR__);
        $ids = explode("\n", $input);
        $counter = [];
        foreach ($ids as $id) {
            $counter[$id] ??= 0;
            ++$counter[$id];
        }

        $sortFunction($counter);
        $threeMostRecurrentIds = array_slice(array_keys($counter), offset: -3);

        return (string) ($threeMostRecurrentIds[0] * $threeMostRecurrentIds[1] * $threeMostRecurrentIds[2]);
    }
}
