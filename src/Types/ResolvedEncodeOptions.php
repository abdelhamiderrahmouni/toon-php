<?php

namespace Toon\Types;

use Toon\Constants;

final class ResolvedEncodeOptions
{
    public int $indent;
    public string $delimiter;
    /** @var string|false */
    public $lengthMarker;

    /**
     * @param EncodeOptions|null $options
     * @return self
     */
    public static function from(?EncodeOptions $options): self
    {
        $o = new self();
        $o->indent = $options?->indent ?? 2;
        $o->delimiter = $options?->delimiter ?? Constants::DEFAULT_DELIMITER;
        $lm = $options?->lengthMarker;
        $o->lengthMarker = ($lm === '#') ? '#' : false;
        return $o;
    }
}