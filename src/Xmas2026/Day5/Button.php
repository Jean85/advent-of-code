<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5;

interface Button
{
    public function press(Display $display): Display;
}
