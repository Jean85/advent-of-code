<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day5;

use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Append;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Backspace;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Divide;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Multiply;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Octal;
use Jean85\AdventOfCode\Xmas2026\Day5\Buttons\Replace;

class Microwave
{
    public function __construct(
        /** @var Button[] */
        public readonly array $buttons,
        private Display $display = new Display([]),
    ) {}

    public static function createFromInput(string $string): self
    {
        $buttonsInput = explode(' ', $string);
        $buttons = [];
        foreach ($buttonsInput as $button) {
            if (($button[3] ?? '') === '>') {
                $buttons[] = new Replace((int) $button[1], (int) $button[4]);
            } else {
                $buttons[] = match (substr($button, 0, 2)) {
                    '[*' => new Multiply((int) $button[2]),
                    '[/' => new Divide((int) $button[2]),
                    '[o' => new Octal(),
                    '[b' => new Backspace(),
                    default => new Append((int) $button[1]),
                };
            }
        }

        return new self($buttons);
    }

    /**
     * @return Button[]
     */
    public function getButtons(): array
    {
        return $this->buttons;
    }

    public function getDisplay(): Display
    {
        return $this->display;
    }

    public function pressAllButtonsInSequence(): Display
    {
        foreach ($this->buttons as $button) {
            $this->display = $button->press($this->display);
        }

        return $this->display;
    }

    /**
     * @param Button[] $possibleButtons
     *
     * @return list<int>
     */
    public function findAllReachableNumbers(array $possibleButtons, int $upTo): array
    {
        if (count($this->buttons) >= $upTo) {
            $this->pressAllButtonsInSequence();

            return [$this->display->getAsInt()];
        }

        /** @var array<int, true> $reachableNumbers */
        $reachableNumbers = [];

        foreach ($possibleButtons as $button) {
            $nextStep = new Microwave([...$this->buttons, $button], $this->display);
            $reachableNumbers = [...$reachableNumbers, ...$nextStep->findAllReachableNumbers($possibleButtons, $upTo)];
        }

        $this->pressAllButtonsInSequence();

        return array_unique([...$reachableNumbers, $this->display->getAsInt()]);
    }
}
