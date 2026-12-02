<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day2;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SolutionInterface;

class Day2Solution implements SolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $instructions = str_split($input);

        $steps = 0;
        $waypointToReach = Waypoint::Red;
        echo 'waypoint to reach: ' . $waypointToReach->name . PHP_EOL;
        foreach (Waypoint::iterateIndefinitely() as $currentWaypoint) {
            echo 'current waypoint: ' . $currentWaypoint->name . PHP_EOL;

            if ($waypointToReach !== $currentWaypoint) {
                ++$steps;
                continue;
            }

            echo 'waypoint reached at ' . $steps . PHP_EOL;
            if (empty($instructions)) {
                return (string) $steps;
            }

            $waypointToReach = Waypoint::from(array_shift($instructions));
            echo 'waypoint to reach: ' . $waypointToReach->name . PHP_EOL;
            ++$steps;
        }
    }
}
