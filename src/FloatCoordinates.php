<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode;

class FloatCoordinates
{
    public function __construct(
        public readonly float $x,
        public readonly float $y,
    ) {}

    public static function fromString(string $line): self
    {
        [$x, $y] = explode(',', $line);

        if (! is_numeric($x)) {
            throw new \InvalidArgumentException('X must be numeric, got: ' . $x);
        }

        if (! is_numeric($y)) {
            throw new \InvalidArgumentException('Y must be numeric, got: ' . $y);
        }

        return new self((float) $x, (float) $y);
    }

    public function getManhattanDistanceFrom(self $other): float
    {
        return abs($this->x - $other->x) + abs($this->y - $other->y);
    }

    public function moveToward(Direction $direction, float $times = 1): self
    {
        return match ($direction) {
            Direction::Up => new self($this->x, $this->y - $times),
            Direction::Down => new self($this->x, $this->y + $times),
            Direction::Left => new self($this->x - $times, $this->y),
            Direction::Right => new self($this->x + $times, $this->y),
            Direction::UpLeft => $this->moveToward(Direction::Up, $times)->moveToward(Direction::Left, $times),
            Direction::UpRight => $this->moveToward(Direction::Up, $times)->moveToward(Direction::Right, $times),
            Direction::DownLeft => $this->moveToward(Direction::Down, $times)->moveToward(Direction::Left, $times),
            Direction::DownRight => $this->moveToward(Direction::Down, $times)->moveToward(Direction::Right, $times),
        };
    }

    public function __toString(): string
    {
        return $this->x . ',' . $this->y;
    }
}
