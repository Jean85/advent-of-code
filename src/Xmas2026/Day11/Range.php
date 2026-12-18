<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day11;

class Range
{
    public function __construct(
        public readonly int $start,
        public readonly int $end,
    ) {
        if ($this->start > $this->end) {
            throw new \InvalidArgumentException('Start range cannot be greater than end range');
        }
    }

    /**
     * @param self[] $ranges
     *
     * @return self[]
     */
    public static function compact(array $ranges): array
    {
        usort($ranges, static fn(self $a, self $b): int => $a->start <=> $b->start);
        $firstRange = array_shift($ranges);

        $compactedRanges = [];
        while ($secondRange = array_shift($ranges)) {
            if ($firstRange->end >= $secondRange->start - 1) {
                $firstRange = new self($firstRange->start, max($firstRange->end, $secondRange->end));
            } else {
                $compactedRanges[] = $firstRange;
                $firstRange = $secondRange;
            }
        }

        $compactedRanges[] = $firstRange;

        return $compactedRanges;
    }

    public function contains(?int $value): bool
    {
        if (null === $value) {
            return false;
        }

        return $this->start <= $value
            && $this->end >= $value;
    }

    public function __toString(): string
    {
        return '[' . $this->start . ',' . $this->end . ']';
    }
}
