<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day8;

use Jean85\AdventOfCode\Xmas2026\Day8\PasswordGenerator;
use PHPUnit\Framework\TestCase;

class PasswordGeneratorTest extends TestCase
{
    public function testInitFrom(): void
    {
        $input = 'Seed: abcde
Password start: 60
Password length: 8';

        $this->assertEquals(
            new PasswordGenerator('abcde', 60, 8),
            PasswordGenerator::initFrom($input),
        );
    }
}
