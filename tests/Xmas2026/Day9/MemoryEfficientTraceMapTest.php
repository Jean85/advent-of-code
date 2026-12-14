<?php

declare(strict_types=1);

namespace Tests\Xmas2026\Day9;

use Jean85\AdventOfCode\Xmas2026\Day9\MemoryEfficientTraceMap;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MemoryEfficientTraceMapTest extends TestCase
{
    #[DataProvider('allReachableDataProvider')]
    public function testEveryTraceIsReachable(string $input): void
    {
        $map = new MemoryEfficientTraceMap($input);

        $this->assertTrue($map->everyTraceIsReachable());
    }

    public static function allReachableDataProvider(): array
    {
        return [
            ['...#..
......
F...F.
L..7..
......
...#..'],
            ['F-7
|#|
L-J
'],
            ['..........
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
