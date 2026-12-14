<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day10;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Map;

class Robot
{
    private int $shortestPathCost = PHP_INT_MAX;

    /** @var Map<int> */
    private readonly Map $costMap;

    public function __construct(
        public readonly Coordinates $startPosition,
        private readonly Map $map,
    ) {
        $this->costMap = new Map();
        $this->costMap->setDefaultElement(PHP_INT_MAX);
    }

    /**
     * @return list<Direction>
     */
    public function getShortestPathToShelter(): array
    {
        return $this->calculateCostRecursively($this->startPosition, 0, []);
    }

    private function calculateCostRecursively(Coordinates $startPosition, int $currentCost, array $instructionList): ?array
    {
        if ($currentCost >= $this->shortestPathCost) {
            return [];
        }

        $currentTile = $this->map->get($startPosition);
        if ($currentTile === Tile::Shelter) {
            $this->shortestPathCost = $currentCost;

            return $instructionList;
        }

        if ($currentTile !== Tile::Path) {
            return [];
        }

        $actualCost = $this->costMap->get($startPosition);
        if ($actualCost <= $currentCost) {
            return [];
        }

        $this->costMap->add($startPosition, $currentCost);

        $possibleSolutions = [];

        foreach (Direction::noDiagonals() as $direction) {
            $possibleSolutions[] = $this->calculateCostRecursively($startPosition->moveToward($direction), $currentCost + 1, [...$instructionList, $direction]);
        }

        $possibleSolutions = array_filter($possibleSolutions);

        usort(
            $possibleSolutions,
            static fn(array $a, array $b): int => count($a[0]) <=> count($b),
        );

        return array_first($possibleSolutions);
    }
}
