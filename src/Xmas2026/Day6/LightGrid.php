<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day6;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;
use Jean85\AdventOfCode\Map;
use Webmozart\Assert\Assert;

class LightGrid
{
    /** @var array<int, Light> */
    private array $lights = [];
    /** @var Map<Light> */
    private readonly Map $map;

    private function __construct() {}

    public static function fromInput(string $input, Light ...$alignedLights): self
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

        $lightGrid->initMap(...$alignedLights);

        return $lightGrid;
    }

    private function initMap(Light ...$alignedLights): void
    {
        $this->map = new Map();

        $corners = array_filter($this->lights, static fn(Light $light) => $light->isCorner());
        Assert::count($corners, 4, 'Expecting 4 corners, got ' . count($corners));

        foreach ($corners as $corner) {
            foreach ($corner->getLinkedLights() as $nonFirstEdge) {
                $this->initMapEdges($corner, $nonFirstEdge);
                $this->initInnerLights();

                if ($this->mapIsAlignedTo(...$alignedLights)) {
                    return;
                }

                $this->resetAllCoordinates();
            }
        }

        throw new \RuntimeException('Unable to align map');
    }

    private function mapIsAlignedTo(Light ...$alignedLights): bool
    {
        if (empty($alignedLights)) {
            return true;
        }

        $firstLight = array_shift($alignedLights);
        $this->moveAllCoordinates(
            $this->getLight($firstLight->id)->getCoordinates(),
            $firstLight->getCoordinates(),
        );

        foreach ($alignedLights as $alignedLight) {
            $realLight = $this->lights[$alignedLight->id]
                ?? throw new \LogicException('Missing light with ID ' . $alignedLight->id);
            $distanceFromExpectedPosition = $alignedLight->getCoordinates()
                ->getManhattanDistanceFrom($realLight->getCoordinates());
            if ($distanceFromExpectedPosition > 0) {
                return false;
            }
        }

        return true;
    }

    private function initMapEdges(Light $startingCorner, Light $nonFirstEdge): void
    {
        $light = $startingCorner;
        $prevLight = $nonFirstEdge;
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

    private function addToMap(Coordinates $coordinates, Light $light): void
    {
        $this->map->add($coordinates, $light);
        $light->setCoordinates($coordinates);
    }

    public function getLight(int $id): Light
    {
        return $this->lights[$id] ??= new Light($id);
    }

    private function resetAllCoordinates(): void
    {
        foreach ($this->lights as $light) {
            $light->setCoordinates(null);
        }
    }

    private function moveAllCoordinates(Coordinates $from, Coordinates $to): void
    {
        $deltaX = $to->x - $from->x;
        $deltaY = $to->y - $from->y;

        foreach ($this->lights as $light) {
            $newCoordinates = $light->getCoordinates()
                ->moveToward(Direction::Right, $deltaX)
                ->moveToward(Direction::Down, $deltaY);

            $light->setCoordinates($newCoordinates);
        }
    }
}
