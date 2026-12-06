<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day6;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day6Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);

        return (string) LightGrid::fromInput($input)->getMiddleLight()->id;
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $lightGrid = LightGrid::fromInput(
            $input,
            new Light(1)->setCoordinates(new Coordinates(47, 30)),
            new Light(2)->setCoordinates(new Coordinates(29, 59)),
            new Light(3)->setCoordinates(new Coordinates(56, 35)),
        );

        return $lightGrid->getLight(2_026)
            ->getCoordinates()
            ->__toString();
    }
}
