<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day2;

enum Waypoint: string
{
    case Red = 'r';
    case Orange = 'o';
    case Yellow = 'y';
    case Green = 'g';
    case Blue = 'b';
    case Violet = 'v';

    public static function iterateIndefinitely(): \Generator
    {
        do {
            foreach (self::cases() as $case) {
                yield $case;
            }
        } while (true);
    }
}
