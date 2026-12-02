<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day2;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day2Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $instructions = str_split($input);

        $steps = 0;
        $waypointToReach = Waypoint::Red;
        foreach (Waypoint::iterateIndefinitely() as $currentWaypoint) {
            if ($waypointToReach !== $currentWaypoint) {
                ++$steps;
                continue;
            }

            if (empty($instructions)) {
                return (string) $steps;
            }

            $waypointToReach = Waypoint::from(array_shift($instructions));
            ++$steps;
        }
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $instructions = str_split($input);

        $sortedWaypoints = [
            Waypoint::Red->value => 0,
            Waypoint::Violet->value => 1,
            Waypoint::Blue->value => 2,
            Waypoint::Green->value => 3,
            Waypoint::Yellow->value => 4,
            Waypoint::Orange->value => 5,
        ];

        usort(
            $instructions,
            static fn(string $a, string $b) => $sortedWaypoints[$a] <=> $sortedWaypoints[$b],
        );

        return $this->solve(implode($instructions));
    }
}
