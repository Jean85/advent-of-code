<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day9;

use Jean85\AdventOfCode\Direction;

enum Trace: string
{
    case Obstruction = '#';
    case Damaged = '.';
    case Vertical = '|';
    case Horizontal = '-';
    case BottomToRight = 'F';
    case BottomToLeft = '7';
    case TopToRight = 'L';
    case TopToLeft = 'J';

    public static function connect(Direction $from, Direction $to): self
    {
        return Trace::cases()
            |> array_filter(?, static fn(Trace $t): bool => $t->isConnectableFrom($from) && $t->isConnectableTo($to))
            |> array_first(...);
    }

    public function getNextDirectionComingFrom(Direction $direction): Direction
    {
        if (! $this->isConnectableFrom($direction)) {
            throw new \LogicException('Trying to connect from the wrong direction: ' . $direction->name . ' for trace ' . $this->name);
        }

        return $this->getPossibleDirections() // two directions
                |> array_filter(?, static fn(Direction $d): bool => $d !== $direction->opposite()) // exclude one
                |> array_first(...); // only one left
    }

    public function isPossiblyConnectableTo(Direction $direction): bool
    {
        if ($this === self::Damaged) {
            return true;
        }

        return $this->isConnectableTo($direction);
    }

    public function isConnectableTo(Direction $direction): bool
    {
        if ($this === self::Obstruction) {
            return false;
        }

        return match ($direction) {
            Direction::Up => match ($this) {
                self::Vertical,
                self::TopToRight,
                self::TopToLeft => true,
                default => false,
            },
            Direction::Down => match ($this) {
                self::Vertical,
                self::BottomToRight,
                self::BottomToLeft => true,
                default => false,
            },
            Direction::Left => match ($this) {
                self::Horizontal,
                self::TopToLeft,
                self::BottomToLeft => true,
                default => false,
            },
            Direction::Right => match ($this) {
                self::Horizontal,
                self::TopToRight,
                self::BottomToRight=> true,
                default => false,
            },
            default => throw new \LogicException('Unacceptable direction'),
        };
    }

    public function isConnectableFrom(Direction $direction): bool
    {
        return $this->isConnectableTo($direction->opposite());
    }

    public function isPossiblyConnectableFrom(Direction $direction): bool
    {
        return $this->isPossiblyConnectableTo($direction->opposite());
    }

    /**
     * @return list<Direction>
     */
    public function getPossibleDirections(): array
    {
        return match ($this) {
            self::Damaged => Direction::noDiagonals(),
            self::Obstruction => throw new \LogicException('No connection possible for ' . $this->name),
            self::Vertical => [Direction::Up, Direction::Down],
            self::Horizontal => [Direction::Left, Direction::Right],
            self::BottomToRight => [Direction::Down, Direction::Right],
            self::BottomToLeft => [Direction::Down, Direction::Left],
            self::TopToRight => [Direction::Up, Direction::Right],
            self::TopToLeft => [Direction::Up, Direction::Left],
        };
    }

    public function basePrintTime(): int
    {
        return match ($this) {
            self::Vertical => 2,
            self::Horizontal => 3,
            self::BottomToRight => 5,
            self::BottomToLeft => 7,
            self::TopToRight => 11,
            self::TopToLeft => 13,
            default => 0,
        };
    }

    /**
     * @param array{bool, bool, bool, bool} $clockwiseNeighbours starting from top
     */
    public static function createFromClockwiseNeighbours(array $clockwiseNeighbours): self
    {
        return match ($clockwiseNeighbours) {
            [true, false, true, false] => Trace::Vertical,
            [false, true, false, true] => Trace::Horizontal,
            [false, true, true, false] => Trace::BottomToRight,
            [false, false, true, true] => Trace::BottomToLeft,
            [true, true, false, false] => Trace::TopToRight,
            [true, false, false, true] => Trace::TopToLeft,
            default => Trace::Damaged,
        };
    }
}
