<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SolutionInterface;
use Jean85\AdventOfCode\Xmas2026\Day4\Barcode;

class Day5Solution implements SolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $microwave = Microwave::createFromInput($input);

        return (string) array_sum(
            new Microwave([])->findAllReachableNumbers($microwave->getButtons(), 3),
        );
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $input = str_replace(PHP_EOL, '', $input);

        $barcode = Barcode::fromInput($input);

        return (string) count($barcode->findShortestPattern());
    }
}
