<?php

namespace Toon;

/**
 * EncodeOptions:
 * - indent: number of spaces per indentation level
 * - delimiter: delimiter for tabular rows and inline primitive arrays (default: comma)
 * - lengthMarker: '#' or false to prefix array lengths in headers
 */
final class EncodeOptions
{
    public function __construct(
        public ?int $indent = 2,
        public ?string $delimiter = Constants::DEFAULT_DELIMITER,
        public string|false $lengthMarker = false,
    )
    {}
}
