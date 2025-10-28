<?php

declare(strict_types=1);

namespace Toon;

use Toon\Types\EncodeOptions;
use Toon\Types\ResolvedEncodeOptions;

class Toon
{
    public static function encode($input, ?EncodeOptions $options = null): string
    {
        $normalized = Normalize::normalizeValue($input);
        $resolved = ResolvedEncodeOptions::from($options);

        return Encoders::encodeValue($normalized, $resolved);
    }
}
