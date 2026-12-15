<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day10;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Map;

class Region
{
    /** @var Map<Tile> */
    private readonly Map $map;

    /** @var Robot[] */
    private array $robots = [];
    private int $shortestPathCost = PHP_INT_MAX;

    /** @var array<string, int> */
    private array $alreadyVisitedCache = [];

    public function __construct(string $input)
    {
        $this->map = new Map();

        foreach (explode("\n", $input) as $y => $line) {
            foreach (str_split($line) as $x => $char) {
                $coordinate = new Coordinates($x, $y);

                $tile = Tile::from($char);
                if ($tile === Tile::Robot) {
                    $this->robots[$coordinate->__toString()] = new Robot($coordinate, $this->map);
                    $tile = Tile::Path;
                }

                $this->map->add($coordinate, $tile);
            }
        }
    }

    public function calculateInstructionTotalCost(): int
    {
        return $this->getInstructions()
            |> array_map(count(...), ?)
            |> array_sum(?);
    }

    /**
     * @return array<string, list<Direction>>
     */
    private function getInstructions(): array
    {
        $instructions = [];

        foreach ($this->robots as $robot) {
            $instructions[] = $robot->getShortestPathToShelter();
        }

        return $instructions;
    }

    public function calculateBroadcastInstructionCost(): int
    {
        $directions = $this->getBroadcastInstructions();

        return count($directions);
    }

    /**
     * @return list<Direction>
     */
    public function getBroadcastInstructions(): array
    {
        $robotPositions = [];
        foreach ($this->robots as $robotName => $robot) {
            $robotPositions[$robotName] = $robot->startPosition;
            $robot->getShortestPathToShelter();
            $robot->calculateReverseCostMap();
        }

        $this->alreadyVisitedCache = [];

        return $this->calculateBroadcastCost($robotPositions);
    }

    /**
     * @param array<string, Coordinates> $robotStartingPositions
     *
     * @return list<Direction>
     */
    private function calculateBroadcastCost(array $robotStartingPositions): array
    {
        /** @var array<string, array{robots: array<string, Coordinates>, list<Direction>}> $positionsToExplore */
        $positionsToExplore = [
            [
                'robots' => $robotStartingPositions,
                'instructions' => [],
                'h' => $this->getMaxRobotDistance($robotStartingPositions),
            ],
        ];

        while (! empty($positionsToExplore)) {
            usort($positionsToExplore, static fn($a, $b): int => count($a['instructions']) <=> count($b['instructions']));
            $current = array_shift($positionsToExplore);

            $robotPositions = $current['robots'];
            $maxDistance = $this->getMaxRobotDistance($robotPositions);
            if ($maxDistance === 0) {
                return $current['instructions'];
            }

            $currentCacheKey = $this->getRobotPositionCacheKey($robotPositions);
            $currentCost = count($current['instructions']);
            if ($currentCost >= ($visited[$currentCacheKey] ?? PHP_INT_MAX)) {
                continue;
            }

            $visited[$currentCacheKey] = $currentCost;

            foreach (Direction::noDiagonals() as $direction) {
                $instructions = $current['instructions'];
                $instructions[] = $direction;
                $newRobotPositions = $this->moveRobots($robotPositions, $direction);
                $positionsToExplore[] = [
                    'robots' => $newRobotPositions,
                    'instructions' => $instructions,
                    'h' => 1 + $currentCost + $this->getMaxRobotDistance($newRobotPositions),
                ];
            }
        }

        throw new \RuntimeException('No path found');
    }

    /**
     * @param Coordinates[] $robotPositions
     */
    private function getRobotPositionCacheKey(array $robotPositions): string
    {
        return $robotPositions
            |> array_map(strval(...), ?)
            |> implode('-', ?);
    }

    /**
     * @param array<string, Coordinates> $robotPositions
     */
    private function getMaxRobotDistance(array $robotPositions): int
    {
        $maxDistance = 0;
        foreach ($robotPositions as $robotName => $robotPosition) {
            $maxDistance = max(
                $maxDistance,
                $this->robots[$robotName]->getCostAt($robotPosition, null),
            );
        }

        return $maxDistance;
    }

    /**
     * @param array<string, Coordinates> $robotPositions
     *
     * @return array<string, Coordinates>
     */
    private function moveRobots(array $robotPositions, Direction $direction): array
    {
        $newPositions = [];

        foreach ($robotPositions as $name => $oldPosition) {
            $newPosition = $oldPosition->moveToward($direction);
            $newPositions[$name] = $this->map->get($newPosition) === Tile::Crystal
                ? $oldPosition
                : $newPosition;
        }

        return $newPositions;
    }
}
