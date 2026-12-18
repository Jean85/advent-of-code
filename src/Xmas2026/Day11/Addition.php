<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

class Addition extends Instruction
{
    public function applyOperation(int $accumulator): int
    {
        return $accumulator + $this->operand;
    }

    protected function reverseApplyOperation(Range $range): Range
    {
        return new Range(
            $range->start - $this->operand,
            $range->end - $this->operand,
        );
    }
}
