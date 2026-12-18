<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

class Computer
{
    public int $accumulator = 2_026;

    /** @var list<Instruction> */
    public readonly array $instructions;

    public static function create(string $input): self
    {
        $instructions = $input
                |> explode(PHP_EOL, ?)
                |> array_map(Instruction::createFrom(...), ?);

        return new self(...$instructions);
    }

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

    /**
     * @return \Generator<Range>
     */
    public function reverseRunProgram(): \Generator
    {
        $ranges = [new Range($this->accumulator, $this->accumulator)];
        $instructions = $this->instructions;

        $instruction = array_pop($instructions);

        return $instruction->reverse($ranges, ...$instructions);
    }
}
