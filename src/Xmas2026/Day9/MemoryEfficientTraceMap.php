<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day9;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;

class MemoryEfficientTraceMap
{
    private Coordinates $maxCoordinates;
    private readonly int $obstructions;

    public function __construct(
        private string $map,
    ) {
        $explodedMap = explode("\n", trim($this->map));

        $this->map = str_replace(PHP_EOL, '', $this->map);
        $this->maxCoordinates = new Coordinates(
            strlen($explodedMap[0]) - 1,
            count($explodedMap) - 1,
        );

        $this->obstructions = strlen($map) - strlen(str_replace(Trace::Obstruction->value, '', $map));
    }

    public function getSize(): int
    {
        return (1 + $this->maxCoordinates->x) * (1 + $this->maxCoordinates->y);
    }

    public function add(Coordinates $coordinates, Trace $tile): void
    {
        if (! $this->isWithinBound($coordinates)) {
            throw new \RuntimeException('Coordinates are out of the map: ' . $coordinates);
        }

        $this->map[$this->getMapPosition($coordinates)] = $tile->value;
        $this->maxCoordinates = new Coordinates(
            max($coordinates->x, $this->maxCoordinates->x),
            max($coordinates->y, $this->maxCoordinates->y),
        );
    }

    public function get(Coordinates $coordinates): Trace
    {
        if ($this->isWithinBound($coordinates)) {
            return Trace::from($this->map[$this->getMapPosition($coordinates)]);
        }

        return Trace::Obstruction;
    }

    private function getMapPosition(Coordinates $coordinates): int
    {
        $y = ($coordinates->y * (1 + $this->maxCoordinates->x));

        return $coordinates->x + $y;
    }

    /**
     * @return \Generator<array{Coordinates, Trace}>
     */
    public function getAll(): \Generator
    {
        foreach (range(0, $this->maxCoordinates->y) as $y) {
            foreach (range(0, $this->maxCoordinates->x) as $x) {
                $coordinates = new Coordinates($x, $y);
                yield [$coordinates, $this->get($coordinates)];
            }
        }
    }

    public function getMaxCoordinates(): Coordinates
    {
        return $this->maxCoordinates;
    }

    public function isWithinBound(Coordinates $coordinates): bool
    {
        return $this->maxCoordinates->x >= $coordinates->x
            && $this->maxCoordinates->y >= $coordinates->y
            && $coordinates->x >= 0
            && $coordinates->y >= 0;
    }

    public function draw(): void
    {
        echo PHP_EOL;
        echo $this->map;
        echo PHP_EOL;
        echo PHP_EOL;
    }

    public function __toString(): string
    {
        return $this->map
            |> str_split(?, $this->maxCoordinates->x + 1)
            |> implode(PHP_EOL, ?);
    }

    public function everyTraceIsReachable(): bool
    {
        /** @var array<string, true> $reachableCoordinates */
        $reachableCoordinates = [];

        $this->listReachableCoordinates(new Coordinates(0, 0), $reachableCoordinates);

        return $this->getSize() === (count($reachableCoordinates) + $this->obstructions);
    }

    /**
     * @param array<string, true> $reachableCoordinates
     */
    private function listReachableCoordinates(Coordinates $position, array &$reachableCoordinates): void
    {
        if ($reachableCoordinates[$position->__toString()] ?? false) {
            return;
        }

        $reachableCoordinates[$position->__toString()] = true;

        $trace = $this->get($position);
        foreach (Direction::noDiagonals() as $direction) {
            if (! $trace->isPossiblyConnectableTo($direction)) {
                continue;
            }

            $neighbourPosition = $position->moveToward($direction);
            $neighbour = $this->get($neighbourPosition);
            if ($neighbour->isPossiblyConnectableFrom($direction)) {
                $this->listReachableCoordinates($neighbourPosition, $reachableCoordinates);
            }
        }
    }
}
