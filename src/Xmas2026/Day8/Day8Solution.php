<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day8;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SolutionInterface;

class Day8Solution implements SolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);

        return PasswordGenerator::initFrom($input)->generatePassword();
    }
}
