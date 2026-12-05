<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5\Buttons;

use Jean85\AdventOfCode\Xmas2026\Day5\Button;
use Jean85\AdventOfCode\Xmas2026\Day5\Display;

class Append implements Button
{
    public function __construct(
        public readonly int $x,
    ) {}

    public function press(Display $display): Display
    {
        $numbers = $display->getAsArray();
        $numbers[] = $this->x;

        return new Display($numbers);
    }
}
