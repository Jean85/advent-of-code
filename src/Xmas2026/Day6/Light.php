<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day6;

use Jean85\AdventOfCode\Coordinates;

class Light
{
    /** @var array<int, self> */
    private array $linkedLights = [];
    private Coordinates $coordinates;

    public function __construct(
        public readonly int $id,
    ) {}

    public function link(self $otherLight): void
    {
        $this->linkedLights[$otherLight->id] = $otherLight;
        $otherLight->linkedLights[$this->id] = $this;
    }

    public function isCorner(): bool
    {
        return count($this->linkedLights) === 2;
    }

    public function isEdge(): bool
    {
        return count($this->linkedLights) === 3;
    }

    public function setCoordinates(Coordinates $coordinates): void
    {
        $this->coordinates = $coordinates;
    }

    public function isPlaced(): bool
    {
        return isset($this->coordinates);
    }

    public function findNextCornerExcept(self $otherLight): Light
    {
        foreach ($this->linkedLights as $light) {
            if ($light->isCorner() && $light !== $otherLight) {
                return $light;
            }
        }

        throw new \RuntimeException('This lights is not adjacent to a corner');
    }

    public function findNextEdgeExcept(self $otherLight): ?self
    {
        return array_find(
            $this->linkedLights,
            static fn(Light $light) => $light->isEdge() && $light !== $otherLight,
        );
    }

    public function findLastUnplacedLinkedLight(): self
    {
        $unplacedLights = array_filter(
            $this->linkedLights,
            static fn(Light $light): bool => ! $light->isPlaced(),
        );

        if (count($unplacedLights) !== 1) {
            throw new \RuntimeException('Unplaced light is not one');
        }

        return array_first($unplacedLights);
    }
}
