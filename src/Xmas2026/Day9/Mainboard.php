<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day9;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Map;

class Mainboard
{
    public static function from(string $input): self
    {
        $map = new Map();
        $map->setDefaultElement(Trace::Obstruction);

        foreach (explode("\n", $input) as $y => $line) {
            foreach (str_split($line) as $x => $char) {
                $map->add(new Coordinates($x, $y), Trace::from($char));
            }
        }

        return new self($map);
    }

    private function __construct(
        /** @var Map<Trace> */
        private readonly Map $map,
    ) {}

    public function deduceTrace(Coordinates $position): Trace
    {
        $trace = $this->map->get($position);
        if ($trace !== Trace::Damaged) {
            return $trace;
        }

        $clockwiseNeighbours = [
            $this->map->get($position->moveToward(Direction::Up))->isPossiblyConnectableTo(Direction::Down),
            $this->map->get($position->moveToward(Direction::Right))->isPossiblyConnectableTo(Direction::Left),
            $this->map->get($position->moveToward(Direction::Down))->isPossiblyConnectableTo(Direction::Up),
            $this->map->get($position->moveToward(Direction::Left))->isPossiblyConnectableTo(Direction::Right),
        ];

        if (count(array_filter($clockwiseNeighbours)) !== 2) {
            $clockwiseNeighbours = [
                $this->map->get($position->moveToward(Direction::Up))->isConnectableTo(Direction::Down),
                $this->map->get($position->moveToward(Direction::Right))->isConnectableTo(Direction::Left),
                $this->map->get($position->moveToward(Direction::Down))->isConnectableTo(Direction::Up),
                $this->map->get($position->moveToward(Direction::Left))->isConnectableTo(Direction::Right),
            ];
        }

        $deducedTrace = match ($clockwiseNeighbours) {
            [true, false, true, false] => Trace::Vertical,
            [false, true, false, true] => Trace::Horizontal,
            [false, true, true, false] => Trace::BottomToRight,
            [false, false, true, true] => Trace::BottomToLeft,
            [true, true, false, false] => Trace::TopToRight,
            [true, false, false, true] => Trace::TopToLeft,
            default => Trace::Damaged,
        };

        $this->map->add($position, $deducedTrace);

        return $deducedTrace;
    }

    /**
     * @return $this
     */
    public function deduceAllTraces(): self
    {
        do {
            $deducedTraces = 0;
            /**
             * @var Coordinates $position
             * @var Trace $trace
             */
            foreach ($this->map->getAll() as [$position, $trace]) {
                $deducedTrace = $this->deduceTrace($position);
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
}
