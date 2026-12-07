<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Direction;

class RelativePosition extends Instruction
{
    public function __construct(
        string $name,
        public readonly Coordinates $relativeCoordinates,
        public readonly string $otherNode,
    ) {
        parent::__construct($name);
    }

    public function solve(InstructionList $list): Coordinates
    {
        $otherNode = $list->getInstructionFor($this->otherNode);

        return $otherNode->solve($list)
            ->moveToward(Direction::Right, $this->relativeCoordinates->x)
            ->moveToward(Direction::Down, $this->relativeCoordinates->y);
    }
}
