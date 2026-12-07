<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Coordinates;

abstract class Instruction
{
    final public static function createFromInput(string $input): self
    {
        \Safe\preg_match('/^([A-Z]+) (is at|is between|is) (?:([+-]?\d+),([+-]?\d+)|([A-Z]+) and ([A-Z]+))(?: from ([A-Z]+))?$/', $input, $matches);

        return match ($matches[2]) {
            'is at' => new ExactPosition($matches[1], new Coordinates((int) $matches[3], (int) $matches[4])),
            'is' => new RelativePosition($matches[1], new Coordinates((int) $matches[3], (int) $matches[4]), $matches[7]),
            'is between' => new Between($matches[1], $matches[5], $matches[6]),
        };
    }

    protected function __construct(
        public readonly string $name,
    ) {}

    abstract public function solve(InstructionList $list): Coordinates;
}
