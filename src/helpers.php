<?php

namespace Toon;

use Toon\Types\EncodeOptions;

if (! function_exists('Toon\encode')) {
    /**
     * Encode a PHP value into Toon format.
     *
     * @param  mixed  $input  The input value to encode.
     * @param  EncodeOptions|null  $options  Optional encoding options.
     * @return string The encoded Toon string.
     */
    function encode(mixed $input, ?EncodeOptions $options = null): string
    {
        return Toon::encode($input, $options);
    }
}

if (! function_exists('Toon\toon_encode')) {
    /**
     * Alias for the encode function.
     *
     * @param  mixed  $input  The input value to encode.
     * @param  EncodeOptions|null  $options  Optional encoding options.
     * @return string The encoded Toon string.
     */
    function toon_encode(mixed $input, ?EncodeOptions $options = null): string
    {
        return Toon::encode($input, $options);
    }
}