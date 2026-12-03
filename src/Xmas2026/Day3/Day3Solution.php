<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day3;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\Map;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day3Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $map = $this->createMap($input);

        $squares = 0;
        foreach ($map->getAll() as [$coordinates, $true]) {
            $squares += $this->countSquares($map, $coordinates);
        }

        return (string) $squares;
    }

    public function solveSecondPart(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $map = $this->createMap($input);

        $squares = 0;
        foreach ($map->getAll() as [$coordinates, $true]) {
            $squares += $this->countSquares($map, $coordinates);
        }

        foreach ($map->getAll() as [$coordinates, $true]) {
            $squares += $this->countRotatedSquares($map, $coordinates);
        }

        return (string) $squares;
    }

    /**
     * @return Map<bool>
     */
    protected function createMap(string $input): Map
    {
        /** @var Map<bool> $map */
        $map = new Map();
        $map->setDefaultElement(false);

        foreach (explode(PHP_EOL, $input) as $y => $line) {
            foreach (str_split($line) as $x => $char) {
                if ($char === '#') {
                    $map->add(new Coordinates($x, $y), true);
                }
            }
        }

        return $map;
    }

    private function countSquares(Map $map, Coordinates $upperLeftCorner): int
    {
        if (! $map->get($upperLeftCorner)) {
            return 0;
        }

        $squares = 0;

        foreach ($this->nextCoords($upperLeftCorner->x + 1, $map->getMaxCoordinates()->x) as $newX) {
            $upperRightCorner = new Coordinates($newX, $upperLeftCorner->y);
            if (! $map->get($upperRightCorner)) {
                continue;
            }

            $squareEdge = $upperRightCorner->x - $upperLeftCorner->x;
            $newY = $upperLeftCorner->y + $squareEdge;
            $lowerLeftCorner = new Coordinates($upperLeftCorner->x, $newY);

            if (! $map->get($lowerLeftCorner)) {
                continue;
            }

            $lowerRightCorner = new Coordinates($newX, $newY);
            if ($map->get($lowerRightCorner)) {
                ++$squares;
            }
        }

        return $squares;
    }

    private function countRotatedSquares(Map $map, Coordinates $upperCorner): int
    {
        if ($this->isNotValidCorner($map, $upperCorner)) {
            return 0;
        }

        $squares = 0;

        foreach ($this->nextCoords(1, $map->getMaxCoordinates()->x - $upperCorner->x) as $delta1) {
            foreach ($this->nextCoords(1, $map->getMaxCoordinates()->y - $upperCorner->y) as $delta2) {
                $rightCorner = $upperCorner->moveToward(Direction::Right, $delta1)
                    ->moveToward(Direction::Down, $delta2);

                if ($this->isNotValidCorner($map, $rightCorner)) {
                    continue;
                }

                $lowerCorner = $rightCorner->moveToward(Direction::Down, $delta1)
                    ->moveToward(Direction::Left, $delta2);

                if ($this->isNotValidCorner($map, $lowerCorner)) {
                    continue;
                }

                $leftCorner = $lowerCorner->moveToward(Direction::Left, $delta1)
                    ->moveToward(Direction::Up, $delta2);

                if ($this->isNotValidCorner($map, $leftCorner)) {
                    continue;
                }

                echo 'Found square at ';
                echo $upperCorner->x . ', ' . $upperCorner->y
                    . ' with delta1: ' . $delta1
                    . ' delta2: ' . $delta2
                    . PHP_EOL;
                ++$squares;
            }
        }

        return $squares;
    }

    /**
     * @return list<int>
     */
    private function nextCoords(int $start, int $end): array
    {
        if ($start > $end) {
            return [];
        }

        return range($start, $end);
    }

    private function isNotValidCorner(Map $map, Coordinates $rightCorner): bool
    {
        return ! $map->isWithinBound($rightCorner)
            || ! $map->get($rightCorner);
    }
}
