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

    public function solveInternally(InstructionList $list): Coordinates
    {
        $otherNode = $list->getNode($this->otherNode);

        return $otherNode->getPosition()
            ->moveToward(Direction::Right, $this->relativeCoordinates->x)
            ->moveToward(Direction::Down, $this->relativeCoordinates->y);
    }

    public function reverse(Node $originNode, InstructionList $instructionList): void
    {
        $currentNode = $instructionList->getNode($this->name);
        if ($currentNode->isPositionSet()) {
            return;
        }

        $currentNode->addInstruction(
            new self(
                $currentNode->name,
                new Coordinates(-$this->relativeCoordinates->x, -$this->relativeCoordinates->y),
                $originNode->name,
            ),
        );
    }
}
