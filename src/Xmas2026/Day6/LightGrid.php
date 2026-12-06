<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day6;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Map;

class LightGrid
{
    /** @var array<int, Light> */
    private array $lights = [];
    /** @var Map<Light> */
    private readonly Map $map;

    private function __construct() {}

    public static function fromInput(string $input): self
    {
        $lightGrid = new self();

        foreach (explode("\n", $input) as $line) {
            [$id, $linkedLights] = explode('-', $line);
            $linkedLightsIds = explode(',', $linkedLights);

            $light = $lightGrid->getLight((int) $id);
            foreach ($linkedLightsIds as $linkedLightId) {
                $linkedLight = $lightGrid->getLight((int) $linkedLightId);
                $linkedLight->link($light);
            }
        }

        $lightGrid->initMap();

        return $lightGrid;
    }

    private function initMap(): void
    {
        $this->map = new Map();

        $this->initMapEdges();
        $this->initInnerLights();
    }

    private function initMapEdges(): void
    {
        $light = $prevLight = $this->findCorner();
        $coordinates = new Coordinates(0, 0);
        $this->addToMap($coordinates, $light);
        $direction = Direction::Right;
        $coordinates = $coordinates->moveToward($direction);

        do {
            $nextLight = $light->findNextEdgeExcept($prevLight);
            if (! $nextLight instanceof Light) {
                $nextLight = $light->findNextCornerExcept($prevLight);
                $direction = $direction->turnClockWise();
            }

            $this->addToMap($coordinates, $nextLight);
            $prevLight = $light;
            $light = $nextLight;

            $coordinates = $coordinates->moveToward($direction);
        } while ($coordinates != new Coordinates(0, 0));
    }

    private function initInnerLights(): void
    {
        foreach (range(0, $this->map->getMaxCoordinates()->y - 2) as $y) {
            foreach (range(1, $this->map->getMaxCoordinates()->x - 1) as $x) {
                $edgeCoordinates = new Coordinates($x, $y);
                $edge = $this->map->get($edgeCoordinates);
                $this->addToMap(
                    $edgeCoordinates->moveToward(Direction::Down),
                    $edge->findLastUnplacedLinkedLight(),
                );
            }
        }
    }

    public function getMiddleLight(): Light
    {
        $middle = new Coordinates(
            $this->map->getMaxCoordinates()->x / 2,
            $this->map->getMaxCoordinates()->y / 2,
        );

        return $this->map->get($middle);
    }

    private function findCorner(): Light
    {
        foreach ($this->lights as $light) {
            if ($light->isCorner()) {
                return $light;
            }
        }

        throw new \LogicException('Light grid cannot find a corner.');
    }

    private function addToMap(Coordinates $coordinates, Light $light): void
    {
        $this->map->add($coordinates, $light);
        $light->setCoordinates($coordinates);
    }

    public function getLight(int $id): Light
    {
        return $this->lights[$id] ??= new Light($id);
    }
}
