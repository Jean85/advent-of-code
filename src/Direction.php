<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode;

enum Direction
{
    case Up;
    case UpLeft;
    case UpRight;
    case Down;
    case DownLeft;
    case DownRight;
    case Left;
    case Right;

    public static function fromName(string $name): self
    {
        foreach (self::cases() as $case) {
            if ($case->name === $name) {
                return $case;
            }
        }

        throw new \InvalidArgumentException('Name does not match: ' . $name);
    }

    public function turnClockWise(): self
    {
        return match ($this) {
            self::Up => self::Right,
            self::Down => self::Left,
            self::Left => self::Up,
            self::Right => self::Down,
            default => throw new \Exception('Diagonals to be implemented'),
        };
    }

    public function turnCounterClockWise(): self
    {
        return match ($this) {
            self::Up => self::Left,
            self::Down => self::Right,
            self::Left => self::Down,
            self::Right => self::Up,
            default => throw new \Exception('Diagonals to be implemented'),
        };
    }

    /**
     * @return self[]
     */
    public static function noDiagonals(): array
    {
        return [
            self::Up,
            self::Right,
            self::Down,
            self::Left,
        ];
    }

    public function opposite(): self
    {
        return match ($this) {
            self::Up => self::Down,
            self::UpLeft => self::DownRight,
            self::UpRight => self::DownLeft,
            self::Down => self::Up,
            self::DownLeft => self::UpRight,
            self::DownRight => self::UpLeft,
            self::Left => self::Right,
            self::Right => self::Left,
        };
    }
}
