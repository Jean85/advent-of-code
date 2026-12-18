<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

class Subtraction extends Instruction
{
    public function applyOperation(int $accumulator): int
    {
        return $this->operand - $accumulator;
    }

    protected function reverseApplyOperation(Range $range): Range
    {
        return new Range(
            $this->operand - $range->end,
            $this->operand - $range->start,
        );
    }
}
