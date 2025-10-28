<?php
declare(strict_types=1);

namespace Toon;

final class LineWriter
{
    /** @var string[] */
    private array $lines = [];
    private string $indentationString;

    public function __construct(int $indentSize)
    {
        $this->indentationString = str_repeat(' ', $indentSize);
    }

    public function push(int $depth, string $content): void
    {
        $indent = str_repeat($this->indentationString, $depth);
        $this->lines[] = $indent . $content;
    }

    public function toString(): string
    {
        return implode("\n", $this->lines);
    }
}
