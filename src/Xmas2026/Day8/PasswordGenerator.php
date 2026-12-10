<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day8;

class PasswordGenerator
{
    public function __construct(
        public readonly string $seed,
        public readonly int $passwordStart,
        public readonly int $passwordLength,
    ) {}

    public static function initFrom(string $input): self
    {
        \Safe\preg_match('/Seed: (\w+)\nPassword start: (\d+)\nPassword length: (\d+)/', $input, $matches);

        return new self($matches[1], (int) $matches[2], (int) $matches[3]);
    }

    public function generatePassword(int $increasedLength = 0): string
    {
        $password = '';
        $passwordStart = $this->passwordStart + $increasedLength;

        foreach (range(0, $this->passwordLength - 1) as $i) {
            $password .= $this->findCharRecursivelyAt($passwordStart + $i);
        }

        return $password;
    }

    private function findCharRecursivelyAt(int $position): string
    {
        if ($position <= strlen($this->seed)) {
            return $this->seed[$position - 1];
        }

        if ($position < 50) {
            $n = 0;
        } else {
            $n = (int) (sqrt($position * 2) - 1);
        }

        do {
            ++$n;
            $triangle = $n * ($n + 1) / 2;
        } while ((strlen($this->seed) + $triangle) < $position);

        $diff = $triangle + strlen($this->seed) - $position;

        return $this->findCharRecursivelyAt($n + (int) $diff);
    }
}
