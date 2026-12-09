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

    public function generatePassword(): string
    {
        $password = $this->seed;
        $neededLength = $this->passwordStart + $this->passwordLength;
        $step = 1;

        do {
            $password .= $password
                |> substr(?, $step - 1, $step)
                |> strrev(...);

            ++$step;
        } while (strlen($password) < $neededLength);

        return substr($password, $this->passwordStart - 1, $this->passwordLength);
    }
}
