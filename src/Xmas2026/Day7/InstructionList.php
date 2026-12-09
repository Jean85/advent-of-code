<?php

declare(strict_types=1);

namespace Jean85\AdventOfCode\Xmas2026\Day7;

use Jean85\AdventOfCode\Map;

class InstructionList
{
    /** @var array<string, Node> */
    private array $nodes = [];

    /** @var Instruction[] */
    private readonly array $instructions = [];

    public function __construct(
    ) {}

    public static function createFromInput(string $input): self
    {
        $list = new self();

        foreach (explode("\n", $input) as $line) {
            $instruction = Instruction::createFromInput($line);

            $list->addInstruction($instruction);
        }

        return $list;
    }

    private function addInstruction(Instruction $instruction): void
    {
        $node = $this->nodes[$instruction->name] ??= new Node($instruction->name, $this);
        $node->addInstruction($instruction);
    }

    public function getNode(string $node): Node
    {
        return $this->nodes[$node]
            ?? new Node($node, $this);
    }

    public function print(): void
    {
        /** @var Map<string> $map */
        $map = new Map();
        $map->setDefaultElement(false);

        do {
            $exceptions = 0;
            foreach ($this->nodes as $node) {
                try {
                    $map->add($node->getPosition(), $node);
                } catch (\Throwable $exception) {
                    # echo $exception->getMessage() . PHP_EOL;
                    ++$exceptions;
                }
            }

            echo 'Impossible to map nodes: ' . $exceptions
                . '/' . count($this->nodes)
                . ' (' . $exceptions / count($this->nodes) * 100 . '%)'
                . PHP_EOL;
        } while ($exceptions > 0);

        $maxX = $map->getMaxCoordinates()->x + 200;
        $maxY = $map->getMaxCoordinates()->y + 50;
        $svg = <<<SVG
            <?xml version="1.0" encoding="UTF-8"?>
            <svg width="{$maxX}" height="{$maxY}" xmlns="http://www.w3.org/2000/svg">
                <rect width="{$maxX}" height="{$maxY}" fill="#1e293b" />
            SVG;
        /** @var Instruction $node */
        foreach ($map->getAllValidElements() as $node) {
            $nodePosition = $node->solve($this);

            $svg .= <<<SVG
                    <text x="{$nodePosition->x}" y="{$nodePosition->y}" 
                          fill="grey" 
                          font-family="Arial, sans-serif" 
                          font-size="12">
                        {$node->name}
                    </text>
                    <text x="{$nodePosition->x}" y="{$nodePosition->y}" 
                          fill="white" 
                          font-family="Arial, sans-serif" 
                          font-size="64">
                        O
                    </text>
                SVG;
        }

        $svg .= <<<'SVG'
            </svg>
            SVG;

        file_put_contents('absolute.svg', $svg);
    }
}
