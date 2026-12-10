<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day8;

use Jean85\AdventOfCode\Xmas2026\Day8\PasswordGenerator;
use PHPUnit\Framework\Attributes\DataProvider;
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

    #[DataProvider('recursiveFindDataProvider')]
    public function testRecursiveFind(int $start, string $expected): void
    {
        $passwordGenerator = new PasswordGenerator('abcde', $start, 1);

        $this->assertSame($expected, $passwordGenerator->generatePassword());
    }

    public static function recursiveFindDataProvider(): array
    {
        return [
            [62, 'e'],
            [61, 'c'],
            [60, 'd'],
            [6, 'a'],
            [5, 'e'],
            [1, 'a'],
        ];
    }
}
