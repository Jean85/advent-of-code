<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Coordinates;

class Between extends Instruction
{
    public function __construct(
        string $name,
        public readonly string $firstNode,
        public readonly string $secondNode,
    ) {
        parent::__construct($name);
    }

    public function solveInternally(InstructionList $list): Coordinates
    {
        $firstNode = $list->getNode($this->firstNode);
        $secondNode = $list->getNode($this->secondNode);

        return $this->calculateBetween($firstNode->getPosition(), $secondNode->getPosition());
    }

    private function calculateBetween(Coordinates $first, Coordinates $second): Coordinates
    {
        return new Coordinates(
            ($second->x + $first->x) / 2,
            ($second->y + $first->y) / 2,
        );
    }

    public function reverse(Node $originNode, InstructionList $instructionList): void
    {
        $firstNode = $instructionList->getNode($this->firstNode);
        $secondNode = $instructionList->getNode($this->secondNode);

        if (! $firstNode->isPositionSet() && ! $secondNode->isPositionSet()) {
            throw new \RuntimeException('Both ends of this instruction are unset');
        }

        if ($firstNode->isPositionSet() && $secondNode->isPositionSet()) {
            return;
        }

        if ($firstNode->isPositionSet()) {
            $fixedNode = $firstNode;
            $nodeToDetermine = $secondNode;
        } else {
            $fixedNode = $secondNode;
            $nodeToDetermine = $firstNode;
        }

        $distance = new Coordinates(
            $originNode->getPosition()->x - $fixedNode->getPosition()->x,
            $originNode->getPosition()->y - $fixedNode->getPosition()->y,
        );

        $nodeToDetermine->addInstruction(
            new RelativePosition($nodeToDetermine->name, $distance, $originNode->name),
        );
    }
}
