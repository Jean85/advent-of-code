<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day4;

use Jean85\AdventOfCode\Xmas2026\Day4\Barcode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BarcodeTest extends TestCase
{
    public static function barcodeWithColorCountDataProvider(): array
    {
        return [
            [0, '???'],
            [1, 'r'],
            [1, 'r??'],
            [1, 'rrr'],
            [1, 'r?r'],
            [2, 'r?b'],
            [2, 'r?br???'],
        ];
    }

    #[DataProvider('barcodeWithColorCountDataProvider')]
    public function testCountMinColors(int $expected, string $input): void
    {
        $this->assertSame(
            $expected,
            Barcode::fromInput($input)->countMinColors(),
        );
    }

    public static function findShortestPatternDataProvider(): array
    {
        return [
            ['rgbrgbrgbr', 'rgb'],
            ['?rv', '?r'],
            ['o??v???y', 'o??v?'],
            ['??bg?v??', '??bg'],
            ['??b?????', '?'],
            ['???', '?'],
        ];
    }

    #[DataProvider('findShortestPatternDataProvider')]
    public function testFindShortestPattern(string $input, string $expectedPattern): void
    {
        $this->assertSame(
            Barcode::fromInput($expectedPattern)->colors,
            Barcode::fromInput($input)->findShortestPattern(),
        );
    }
}
