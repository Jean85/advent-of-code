<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5\Buttons;

use Jean85\AdventOfCode\Xmas2026\Day5\Button;
use Jean85\AdventOfCode\Xmas2026\Day5\Display;

class Backspace implements Button
{
    public function __construct(
    ) {}

    public function press(Display $display): Display
    {
        $asArray = $display->getAsArray();
        array_pop($asArray);

        return new Display($asArray);
    }
}
