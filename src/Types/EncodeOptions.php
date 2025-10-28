<?php

namespace Toon\Types;

/**
 * EncodeOptions:
 * - indent: number of spaces per indentation level
 * - delimiter: delimiter for tabular rows and inline primitive arrays (default: comma)
 * - lengthMarker: '#' or false to prefix array lengths in headers
 */
final class EncodeOptions
{
    public ?int $indent = null;

    public ?string $delimiter = null;

    /** @var string|false|null */
    public $lengthMarker = null; // '#' | false | null
}
