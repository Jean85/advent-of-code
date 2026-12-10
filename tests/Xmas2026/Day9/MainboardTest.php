<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day9;

use Jean85\AdventOfCode\Coordinates;
use Jean85\AdventOfCode\Xmas2026\Day9\Mainboard;
use Jean85\AdventOfCode\Xmas2026\Day9\Trace;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MainboardTest extends TestCase
{
    public function testCreate(): void
    {
        $mainboard = Mainboard::from('...#..
......
F...F.
L..7..
......
...#..
');
        $this->assertSame(
            Trace::BottomToRight,
            $mainboard->deduceTrace(new Coordinates(0, 2)),
        );
    }

    public function testDeduceTrace(): void
    {
        $mainboard = Mainboard::from('...#..
......
F...F.
L..7..
......
...#..
');

        $this->assertSame(
            Trace::BottomToRight,
            $mainboard->deduceTrace(new Coordinates(0, 0)),
        );
        $this->assertSame(
            Trace::BottomToLeft,
            $mainboard->deduceTrace(new Coordinates(2, 0)),
        );
        $this->assertSame(
            Trace::Horizontal,
            $mainboard->deduceTrace(new Coordinates(1, 0)),
        );
        $this->assertSame(
            Trace::BottomToRight,
            $mainboard->deduceTrace(new Coordinates(4, 0)),
        );
        $this->assertSame(
            Trace::BottomToLeft,
            $mainboard->deduceTrace(new Coordinates(5, 0)),
        );
    }

    #[DataProvider('printTimeDataProvider')]
    public function testCalculatePrintTime(int $expected, string $input): void
    {
        $mainboard = Mainboard::from($input);
        $mainboard->deduceAllTraces();

        $this->assertSame($expected, $mainboard->calculatePrintTime());
    }

    public static function printTimeDataProvider(): array
    {
        return [
            [50_104, 'F-7
|#|
L-J'],
            [1_853_455, '..........
.|.F..|...
..|....-..
...L.F-..J
L...#...-.
.....-...|
..7#L..|..
|.........
..||..-.-.
..........'],
        ];
    }
}
