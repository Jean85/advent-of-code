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

    public function __construct(string $input)
    {
        $this->map = new Map();

        foreach (explode("\n", $input) as $y => $line) {
            foreach (str_split($line) as $x => $char) {
                $coordinate = new Coordinates($x, $y);

                $tile = Tile::from($char);
                if ($tile === Tile::Robot) {
                    $this->robots[] = new Robot($coordinate, $this->map);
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
    public function getInstructions(): array
    {
        $instructions = [];

        foreach ($this->robots as $robot) {
            $instructions[] = $robot->getShortestPathToShelter();
        }

        return $instructions;
    }
}
