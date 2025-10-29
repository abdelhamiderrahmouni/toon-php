<?php

declare(strict_types=1);

namespace Toon;

class Toon
{
    public static function encode($input, ?EncodeOptions $options = null): string
    {
        $normalized = Normalize::normalizeValue($input);
        $options ??= new EncodeOptions();

        return Encoders::encodeValue($normalized, $options);
    }
}
