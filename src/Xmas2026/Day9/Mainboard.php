<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day9;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Webmozart\Assert\Assert;

class Mainboard
{
    public static function from(string $input): self
    {
        return new self(
            new MemoryEfficientTraceMap($input),
        );
    }

    private function __construct(
        /** @var MemoryEfficientTraceMap<Trace> */
        private MemoryEfficientTraceMap $map,
    ) {}

    public function getMap(): MemoryEfficientTraceMap
    {
        return $this->map;
    }

    public function deduceTrace(Coordinates $position, ?MemoryEfficientTraceMap $map = null): Trace
    {
        $map ??= $this->map;
        $trace = $map->get($position);
        if ($trace !== Trace::Damaged) {
            return $trace;
        }

        $up = $map->get($position->moveToward(Direction::Up));
        $right = $map->get($position->moveToward(Direction::Right));
        $down = $map->get($position->moveToward(Direction::Down));
        $left = $map->get($position->moveToward(Direction::Left));

        $clockwiseNeighbours = [
            $up->isPossiblyConnectableTo(Direction::Down),
            $right->isPossiblyConnectableTo(Direction::Left),
            $down->isPossiblyConnectableTo(Direction::Up),
            $left->isPossiblyConnectableTo(Direction::Right),
        ];

        if (count(array_filter($clockwiseNeighbours)) !== 2) {
            $clockwiseNeighbours = [
                $up->isConnectableTo(Direction::Down),
                $right->isConnectableTo(Direction::Left),
                $down->isConnectableTo(Direction::Up),
                $left->isConnectableTo(Direction::Right),
            ];
        }

        $deducedTrace = Trace::createFromClockwiseNeighbours($clockwiseNeighbours);
        $map->add($position, $deducedTrace);

        return $deducedTrace;
    }

    /**
     * @return $this
     */
    public function deduceAllTraces(?MemoryEfficientTraceMap $map = null): self
    {
        $map ??= $this->map;

        do {
            $deducedTraces = 0;
            /**
             * @var Coordinates $position
             * @var Trace $trace
             */
            foreach ($map->getAll() as [$position, $trace]) {
                $deducedTrace = $this->deduceTrace($position, $map);
                if ($trace !== $deducedTrace) {
                    ++$deducedTraces;
                }
            }
        } while ($deducedTraces > 0);

        return $this;
    }

    public function calculatePrintTime(): int
    {
        $printTime = 0;

        /**
         * @var Coordinates $position
         * @var Trace $trace
         */
        foreach ($this->map->getAll() as [$position, $trace]) {
            $positionFactor = 1 + $position->y + (1_000 * $position->x);
            $printTime += $trace->basePrintTime() * $positionFactor;
        }

        return $printTime;
    }

    public function deduceSingleCircuit(): self
    {
        foreach ($this->map->getAll() as [$position, $trace]) {
            if (in_array($trace, [Trace::Damaged, Trace::Obstruction], true)) {
                continue;
            }

            break;
        }

        foreach ($trace->getPossibleDirections() as $direction) {
            $newMap = $this->fillMapRecursivelyWithOneCircuit(clone $this->map, $position->moveToward($direction), $direction);
            if ($newMap) {
                $this->map = $newMap;

                return $this;
            }
        }
    }

    /**
     * @param MemoryEfficientTraceMap<Trace> $map
     *
     * @return ?MemoryEfficientTraceMap<Trace>
     */
    private function fillMapRecursivelyWithOneCircuit(MemoryEfficientTraceMap $map, Coordinates $position, Direction $direction): ?MemoryEfficientTraceMap
    {
        $this->deduceAllTraces($map);

        if (! $map->everyTraceIsReachable()) {
            return null;
        }

        $trace = $map->get($position);
        if ($trace !== Trace::Damaged) {
            if (! $this->thereAreDamagedTiles($map)) {
                return $map;
            }

            $newPosition = $position;
            $newDirection = $direction;
            $newTile = $trace;
            while ($newTile !== Trace::Damaged) {
                try {
                    $newDirection = $newTile->getNextDirectionComingFrom($newDirection);
                } catch (\Throwable $t) {
                    throw new \LogicException('Failed to recursively fill next direction', 500, $t);
                }
                $newPosition = $newPosition->moveToward($newDirection);

                if (0 === $position->getManhattanDistanceFrom($newPosition)) {
                    // loop detected
                    return null;
                }

                $newTile = $map->get($newPosition);
                Assert::notSame($newTile, Trace::Obstruction);
            }

            return $this->fillMapRecursivelyWithOneCircuit($map, $newPosition, $newDirection);
        }

        $directionsTowardDamagedTraces = [];
        $directionsTowardClosedCircuit = [];
        $possibleTraces = array_filter(Trace::cases(), static fn(Trace $trace): bool => $trace->isConnectableFrom($direction));

        foreach ($possibleTraces as $possibleNewTrace) {
            $newDirection = $possibleNewTrace->getNextDirectionComingFrom($direction);

            $newPosition = $position->moveToward($newDirection);
            $newTile = $map->get($newPosition);
            if ($newTile->isConnectableFrom($newDirection)) {
                $directionsTowardClosedCircuit[] = $newDirection;
            } elseif ($newTile->isPossiblyConnectableFrom($newDirection)) {
                $directionsTowardDamagedTraces[] = $newDirection;
            }
        }

        $newMaps = [];
        foreach ([...$directionsTowardDamagedTraces, ...$directionsTowardClosedCircuit] as $newDirectionTowardDamagedTrace) {
            $damagedTracePosition = $position->moveToward($newDirectionTowardDamagedTrace);
            if (! $map->isWithinBound($damagedTracePosition)) {
                throw new \Error('We got out of the MemoryEfficientTraceMap');
            }

            $newTrace = Trace::connect($direction, $newDirectionTowardDamagedTrace);
            if ($this->blocksSomeNeighbour($map, $position, $newTrace)) {
                continue;
            }

            $newMap = clone $map;
            $newMap->add($position, $newTrace);

            $newMaps[] = $this->fillMapRecursivelyWithOneCircuit($newMap, $damagedTracePosition, $newDirectionTowardDamagedTrace);
        }

        $newMaps = array_filter($newMaps);
        $newMaps = array_filter($newMaps, fn(MemoryEfficientTraceMap $map): bool => ! $this->thereAreDamagedTiles($map));

        if (empty($newMaps)) {
            return null;
        }

        if (count($newMaps) === 1) {
            return array_first($newMaps);
        }

        throw new \LogicException('There should be only one solution!');
    }

    private function thereAreDamagedTiles(MemoryEfficientTraceMap $map): bool
    {
        foreach ($map->getAll() as [$position, $trace]) {
            if ($trace === Trace::Damaged) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param MemoryEfficientTraceMap<Trace> $map
     */
    private function blocksSomeNeighbour(MemoryEfficientTraceMap $map, Coordinates $position, Trace $newTrace): bool
    {
        foreach (Direction::noDiagonals() as $direction) {
            if (in_array($direction, $newTrace->getPossibleDirections(), true)) {
                continue;
            }

            $neighbourPosition = $position->moveToward($direction);
            $neighbour = $map->get($neighbourPosition);
            if ($neighbour->isConnectableFrom($direction)) {
                return true;
            }

            if ($neighbour === Trace::Damaged) {
                // it's not deduced yet, so we need to ensure we're leaving two more outlets for it
                $possibleConnectionsForNeighbour = 0;
                foreach (Direction::noDiagonals() as $directionFromNeighbour) {
                    if ($directionFromNeighbour === $direction->opposite()) {
                        continue;
                    }

                    $possibleConnection = $map->get($neighbourPosition->moveToward($directionFromNeighbour))
                        ->isPossiblyConnectableFrom($directionFromNeighbour);

                    if ($possibleConnection) {
                        ++$possibleConnectionsForNeighbour;
                    }
                }

                if ($possibleConnectionsForNeighbour < 2) {
                    return true;
                }
            }
        }

        return false;
    }
}
