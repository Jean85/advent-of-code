<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5\Buttons;

use Jean85\AdventOfCode\Xmas2026\Day5\Button;
use Jean85\AdventOfCode\Xmas2026\Day5\Display;

class Replace implements Button
{
    public function __construct(
        public readonly int $from,
        public readonly int $to,
    ) {}

    public function press(Display $display): Display
    {
        return Display::fromInt(
            (int) str_replace(
                (string) $this->from,
                (string) $this->to,
                $display->getAsString(),
            ),
        );
    }
}
