<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

use Webmozart\Assert\Assert;

abstract class Instruction
{
    public static function createFrom(string $input): self
    {
        if (! str_starts_with($input, 'acc = ')) {
            throw new \InvalidArgumentException('Input is wrong: ' . $input);
        }

        $operation = substr($input, 6);
        $condition = null;
        $conditionValue = null;

        if (str_contains($input, ' if ')) {
            [$operation, $conditionInput] =  explode(' if ', $operation);
            [$condition, $conditionValue] = explode(' ', substr($conditionInput, 4));
        }

        if (str_starts_with($operation, 'acc + ')) {
            return new Addition((int) substr($operation, 6), $condition, (int) $conditionValue);
        }
        if (str_ends_with($operation, ' - acc')) {
            return new Subtraction((int) substr($operation, 0, -6), $condition, (int) $conditionValue);
        }
    }

    public function __construct(
        public readonly int $operand,
        public readonly ?string $condition = null,
        public readonly ?int $conditionValue = null,
    ) {
        if ($this->condition || $this->conditionValue) {
            Assert::notNull($this->condition);
            Assert::notNull($this->conditionValue);
            Assert::inArray($this->condition, ['<', '>']);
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

        return match ($this->condition) {
            '>' => $accumulator > $this->conditionValue,
            '<' => $accumulator < $this->conditionValue,
        };
    }

    abstract protected function applyOperation(int $accumulator): int;

    /**
     * @param Range[] $ranges
     *
     * @return \Generator<int>
     */
    public function reverse(array $ranges, Instruction ...$instructions): \Generator
    {
        echo 'remaining instructions: ' . count($instructions) . PHP_EOL;

        $ranges = Range::compact($ranges);
        if (empty($instructions)) {
            yield from $this->splitRanges($ranges);

            return;
        }

        $instruction = array_pop($instructions);

        yield from $instruction->reverse($this->splitRanges($ranges), ...$instructions);
    }

    abstract protected function reverseApplyOperation(Range $range): Range;

    /**
     * @param Range[] $ranges
     *
     * @return Range[]
     */
    private function splitRanges(array $ranges): array
    {
        $splitRanges = [];
        foreach ($ranges as $range) {
            $reversedRange = $this->reverseApplyOperation($range);

            if (! $this->condition) {
                $splitRanges[] = $reversedRange;
                continue;
            }

            // Branch where the instruction was skipped: acc unchanged, condition failed
            [$skipStart, $skipEnd] = match ($this->condition) {
                '>' => [$range->start, min($range->end, $this->conditionValue)],
                '<' => [max($range->start, $this->conditionValue), $range->end],
            };

            if ($skipStart <= $skipEnd) {
                $splitRanges[] = new Range($skipStart, $skipEnd);
            }

            // Branch where the instruction ran: reverse the op, keep where condition held
            [$appliedStart, $appliedEnd] = match ($this->condition) {
                '>' => [max($reversedRange->start, $this->conditionValue + 1), $reversedRange->end],
                '<' => [$reversedRange->start, min($reversedRange->end, $this->conditionValue - 1)],
            };

            if ($appliedStart <= $appliedEnd) {
                $splitRanges[] = new Range($appliedStart, $appliedEnd);
            }
        }

        return Range::compact($splitRanges);
    }
}
