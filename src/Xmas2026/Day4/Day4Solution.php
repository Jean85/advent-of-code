<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day4;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day4Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $total = 0;

        foreach (explode("\n", $input) as $line) {
            $barcode = Barcode::fromInput($line);
            $total += count($barcode->findShortestPattern());
        }

        return (string) $total;
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $input = str_replace(PHP_EOL, '', $input);

        $barcode = Barcode::fromInput($input);

        return (string) count($barcode->findShortestPattern());
    }
}
