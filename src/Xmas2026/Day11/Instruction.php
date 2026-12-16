<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

abstract class Instruction
{
    public static function createFrom(string $input): self
    {
        if (! str_starts_with($input, 'acc = ')) {
            throw new \InvalidArgumentException('Input is wrong: ' . $input);
        }

        $operation = substr($input, 6);
        $condition = null;

        if (str_contains($input, ' if ')) {
            [$operation, $condition] =  explode(' if ', $operation);
        }

        if (str_starts_with($operation, 'acc + ')) {
            return new Addition((int) substr($operation, 6), $condition);
        }
        if (str_ends_with($operation, ' - acc')) {
            return new Subtraction((int) substr($operation, 0, -6), $condition);
        }
    }

    public function __construct(
        public readonly int $operand,
        public readonly ?string $condition = null,
    ) {
        if (
            $this->condition
            && (
                ! str_contains($this->condition, ' > ')
                && ! str_contains($this->condition, ' < ')
            )
        ) {
            throw new \InvalidArgumentException('Invalid condition: ' . $this->condition);
        }
    }

    public function execute(int $accumulator): int
    {
        if (! $this->isConditionMet($accumulator)) {
            return $accumulator;
        }

        return $this->applyOperation($accumulator);
    }

    protected function isConditionMet(int $accumulator): bool
    {
        if (! $this->condition) {
            return true;
        }

        $conditionOperator = $this->condition[4];
        $comparationValue = (int) substr($this->condition, 6);

        return match ($conditionOperator) {
            '>' => $accumulator > $comparationValue,
            '<' => $accumulator < $comparationValue,
            default => throw new \InvalidArgumentException('Invalid condition: ' . $this->condition),
        };
    }

    abstract protected function applyOperation(int $accumulator): int;
}
