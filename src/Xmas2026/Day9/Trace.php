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
}
