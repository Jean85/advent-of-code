<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Coordinates;

class ExactPosition extends Instruction
{
    public function __construct(
        string $name,
        public readonly Coordinates $position,
    ) {
        parent::__construct($name);
    }

    public function solveInternally(InstructionList $list): Coordinates
    {
        return $this->position;
    }

    public function reverse(Node $originNode, InstructionList $instructionList): void
    {
        // noop - not reversible
    }
}
