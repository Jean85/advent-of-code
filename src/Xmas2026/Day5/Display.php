<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5;

use Webmozart\Assert\Assert;

class Display
{
    /** @var list<int> */
    private array $numbers;

    public function __construct(array $numbers)
    {
        Assert::allInteger($numbers);

        if (array_first($numbers) === 0) {
            array_shift($numbers);
        }

        if (empty($numbers)) {
            $numbers = [0];
        }

        $this->numbers = $numbers;
    }

    public static function fromInt(int $number): Display
    {
        $numbers = (string) $number
            |> str_split(...)
            |> array_map(intval(...), ?);

        return new Display($numbers);
    }

    public function getAsString(): string
    {
        return implode($this->numbers);
    }

    public function getAsInt(): int
    {
        return (int) $this->getAsString();
    }

    /**
     * @return list<int>
     */
    public function getAsArray(): array
    {
        return $this->numbers;
    }

    public function isOverflowing(): bool
    {
        return strlen($this->getAsString()) > 4;
    }
}
