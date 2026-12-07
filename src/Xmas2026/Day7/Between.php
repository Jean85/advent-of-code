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

    public function solve(InstructionList $list): Coordinates
    {
        $firstNode = $list->getInstructionFor($this->firstNode);
        $secondNode = $list->getInstructionFor($this->secondNode);

        return $this->calculateBetween($firstNode->solve($list), $secondNode->solve($list));
    }

    private function calculateBetween(Coordinates $first, Coordinates $second): Coordinates
    {
        return new Coordinates(
            ($second->x + $first->x) / 2,
            ($second->y + $first->y) / 2,
        );
    }
}
