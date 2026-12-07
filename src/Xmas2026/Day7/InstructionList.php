<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

class InstructionList
{
    public function __construct(
        /** @var array<string, Instruction> */
        public readonly array $instructions,
    ) {}

    public static function createFromInput(string $input): self
    {
        $instructions = [];
        foreach (explode("\n", $input) as $line) {
            $instruction = Instruction::createFromInput($line);
            //            if (isset($instructions[$instruction->name])) {
            //                throw new \LogicException('Duplicate instruction: ' . $instruction->name);
            //            }

            $instructions[$instruction->name] = $instruction;
        }

        return new self($instructions);
    }

    public function getInstructionFor(string $node): Instruction
    {
        return $this->instructions[$node]
            ?? throw new \LogicException('No instruction found for: ' . $node);
    }
}
