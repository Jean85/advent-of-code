<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Coordinates;

class Node
{
    /** @var Instruction[] */
    private array $instructions = [];

    private ?Coordinates $position = null;

    public function __construct(
        public readonly string $name,
        private readonly InstructionList $instructionList,
    ) {}

    public function addInstruction(Instruction $instruction): void
    {
        $this->instructions[] = $instruction;
    }

    /**
     * @return Instruction[]
     */
    public function getInstructions(): array
    {
        return $this->instructions;
    }

    public function isPositionSet(): bool
    {
        return isset($this->position);
    }

    public function getPosition(): Coordinates
    {
        return $this->position
            ??= $this->findPosition();
    }

    public function setPosition(Coordinates $position): void
    {
        $this->position = $position;
    }

    private function findPosition(): Coordinates
    {
        foreach ($this->instructions as $instruction) {
            $this->position ??= $instruction->solve($this->instructionList);

            if ($instruction instanceof Between) {
                $instruction->reverse($this, $this->instructionList);
            }
        }

        return $this->position;
    }
}
