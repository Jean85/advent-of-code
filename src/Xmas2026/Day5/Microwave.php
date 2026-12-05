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
    /** @var array<int, true> */
    private static array $cache;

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
            $newDisplay = $button->press($this->display);

            if ($newDisplay->isOverflowing()) {
                return $this->display;
            }

            $this->display = $newDisplay;
        }

        return $this->display;
    }

    /**
     * @return list<int>
     */
    public function findAllReachableNumbers(int $upTo): array
    {
        self::$cache = [];

        $microwave = new Microwave([]);
        $microwave->findAllPossibleNumbersRecursively($this->buttons, $upTo);

        return array_keys(self::$cache);
    }

    /**
     * @param Button[] $possibleButtons
     */
    private function findAllPossibleNumbersRecursively(array $possibleButtons, int $upTo): void
    {
        if ($upTo-- > 0) {
            foreach ($possibleButtons as $button) {
                $nextStep = new Microwave([$button], $this->display);

                $number = $nextStep->pressAllButtonsInSequence()->getAsInt();
                if (self::$cache[$number] ?? false) {
                    continue;
                }

                self::$cache[$number] = true;

                $nextStep->findAllPossibleNumbersRecursively($possibleButtons, $upTo);
            }
        }
    }
}
