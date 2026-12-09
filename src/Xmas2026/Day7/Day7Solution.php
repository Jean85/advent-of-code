<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Input;
use Jean85\AdventOfCode\SecondPartSolutionInterface;
use Jean85\AdventOfCode\SolutionInterface;

class Day7Solution implements SolutionInterface, SecondPartSolutionInterface
{
    public function solve(?string $input = null): string
    {
        $input ??= Input::read(__DIR__);
        $instructionList = InstructionList::createFromInput($input);

        return $instructionList->getNode('SHOVEL')
            ->getPosition()
            ->__toString();
    }

    public function solveSecondPart(): string
    {
        $input ??= Input::read(__DIR__);
        $instructionList = InstructionList::createFromInput($input);

        echo 'Printing...' . PHP_EOL;
        $instructionList->print();
        echo 'Done' . PHP_EOL;

        return $instructionList->getNode('???')
            ->getPosition()
            ->__toString();
    }
}
