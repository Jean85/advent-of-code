<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SolutionInterface;

class Day7Solution implements SolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $instructionList = InstructionList::createFromInput($input);

        return $instructionList->getInstructionFor('SHOVEL')
            ->solve($instructionList)
            ->__toString();
    }
}
