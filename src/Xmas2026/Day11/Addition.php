<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

class Addition extends Instruction
{
    public function applyOperation(int $accumulator): int
    {
        return $accumulator + $this->operand;
    }
}
