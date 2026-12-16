<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

class Computer
{
    public int $accumulator = 2_026;

    /** @var list<Instruction> */
    public readonly array $instructions;

    public function __construct(Instruction ...$instructions)
    {
        $this->instructions = $instructions;
    }

    public function runProgram(): int
    {
        foreach ($this->instructions as $instruction) {
            $this->accumulator = $instruction->execute($this->accumulator);
        }

        return $this->accumulator;
    }
}
