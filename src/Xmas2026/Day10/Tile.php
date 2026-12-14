<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day10;

enum Tile: string
{
    case Path = '.';
    case Crystal = '#';
    case Robot = '@';
    case Shelter = 'S';
}
