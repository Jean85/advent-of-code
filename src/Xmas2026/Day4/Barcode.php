<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day4;

class Barcode
{
    /** @var list<Color> */
    public readonly array $colors;

    /**
     * @param list<Color> $colors
     */
    public function __construct(array $colors)
    {
        $this->colors = $colors;
    }

    public static function fromInput(string $input): self
    {
        $colors = $input
            |> str_split(...)
            |> array_map(static fn(string $char) => Color::from($char), ?);

        return new self($colors);
    }

    public function countMinColors(): int
    {
        return $this->colors
            |> array_map(static fn(Color $c): string => $c->value, ...)
            |> array_unique(...)
            |> array_filter(?, fn(string $c): bool => $c !== Color::Unreadable->value)
            |> count(...);
    }

    /**
     * @return list<Color>
     */
    public function findShortestPattern(): array
    {
        foreach (range($this->countMinColors(), count($this->colors) - 1) as $length) {
            $pattern = array_slice($this->colors, 0, $length);

            if ($this->matches($pattern)) {
                return $pattern;
            }
        }

        return $this->colors;
    }

    /**
     * @param list<Color> $pattern
     */
    private function matches(array $pattern): bool
    {
        if (count($pattern) === 0) {
            return false;
        }

        foreach ($this->colors as $i => $color) {
            $j = $i % count($pattern);
            if ($color !== Color::Unreadable && $pattern[$j] === Color::Unreadable) {
                // wildcard replaced, let's see if it matches the rest
                $pattern[$j] = $color;

                return $this->matches($pattern);
            }

            if ($color === Color::Unreadable) {
                continue;
            }

            if ($pattern[$j] !== $color) {
                return false;
            }
        }

        return true;
    }
}
