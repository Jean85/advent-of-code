<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day10;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Map;

class Robot
{
    private int $shortestPathCost = PHP_INT_MAX;
    private readonly Coordinates $shelterPosition;

    /** @var Map<int> */
    private readonly Map $costMap;

    /** @var Map<int> */
    private readonly Map $distanceFromShelter;

    public function __construct(
        public readonly Coordinates $startPosition,
        private readonly Map $map,
    ) {
        $this->costMap = new Map();
        $this->costMap->setDefaultElement(PHP_INT_MAX);
        $this->distanceFromShelter = new Map();
    }

    public function getCostAt(Coordinates $position, ?Direction $direction): int
    {
        if (! $direction) {
            return $this->distanceFromShelter->get($position);
        }

        $newPosition = $position->moveToward($direction);
        $newTile = $this->map->get($newPosition);

        return $newTile === Tile::Crystal
            ? $this->distanceFromShelter->get($position)
            : $this->distanceFromShelter->get($newPosition);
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
        $currentTile = $this->map->get($startPosition);
        if ($currentTile === Tile::Crystal) {
            return null;
        }

        $actualCost = $this->costMap->get($startPosition);
        if ($actualCost <= $currentCost) {
            return null;
        }

        $this->costMap->add($startPosition, $currentCost);

        if ($currentTile === Tile::Shelter) {
            $this->shelterPosition ??= $startPosition;
            $this->shortestPathCost = $currentCost;

            return $instructionList;
        }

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

    public function calculateReverseCostMap(): void
    {
        $this->distanceFromShelter->setDefaultElement(PHP_INT_MAX);
        $this->calculateDistanceFromShelterRecursively($this->shelterPosition, 0);
        $this->distanceFromShelter->setDefaultElement(null);
    }

    private function calculateDistanceFromShelterRecursively(Coordinates $position, int $currentDistance): void
    {
        if ($this->map->get($position) === Tile::Crystal) {
            return;
        }

        $distanceAlreadyMarked = $this->distanceFromShelter->get($position);
        if ($distanceAlreadyMarked < $currentDistance) {
            return;
        }

        $this->distanceFromShelter->add($position, $currentDistance);

        foreach (Direction::noDiagonals() as $direction) {
            $this->calculateDistanceFromShelterRecursively($position->moveToward($direction), $currentDistance + 1);
        }
    }
}
