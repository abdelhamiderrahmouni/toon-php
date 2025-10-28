<?php

namespace Toon;

if (! function_exists('Toon\encode')) {
    /**
     * Encode a PHP value into Toon format.
     *
     * @param  mixed  $input  The input value to encode.
     * @param  \Toon\Types\EncodeOptions|null  $options  Optional encoding options.
     * @return string The encoded Toon string.
     */
    function encode($input, ?\Toon\Types\EncodeOptions $options = null): string
    {
        return Toon::encode($input, $options);
    }
}
