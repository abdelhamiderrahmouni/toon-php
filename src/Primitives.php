<?php

declare(strict_types=1);

namespace Toon;

final class Primitives
{
    public static function encodePrimitive(string|int|float|bool|null $value, ?string $delimiter = null): string
    {
        $delimiter = $delimiter ?? Constants::COMMA;

        if ($value === null) {
            return Constants::NULL_LITERAL;
        }

        if (is_bool($value)) {
            return $value ? Constants::TRUE_LITERAL : Constants::FALSE_LITERAL;
        }

        if (is_int($value) || is_float($value)) {
            // Normalize -0.0 to 0
            if (is_float($value) && self::isNegativeZero($value)) {
                $value = 0.0;
            }

            if (is_infinite($value) || is_nan($value)) {
                return Constants::NULL_LITERAL;
            }

            return (string) $value;
        }

        // string
        return self::encodeStringLiteral((string) $value, $delimiter);
    }

    public static function encodeStringLiteral(string $value, string $delimiter = Constants::COMMA): string
    {
        if (self::isSafeUnquoted($value, $delimiter)) {
            return $value;
        }

        return Constants::DOUBLE_QUOTE.self::escapeString($value).Constants::DOUBLE_QUOTE;
    }

    public static function escapeString(string $value): string
    {
        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace('"', '\\"', $value);
        $value = str_replace("\n", '\\n', $value);
        $value = str_replace("\r", '\\r', $value);

        return str_replace("\t", '\\t', $value);
    }

    public static function isSafeUnquoted(string $value, string $delimiter = Constants::COMMA): bool
    {
        if ($value === '') {
            return false;
        }

        // padded with whitespace
        if ($value !== trim($value)) {
            return false;
        }

        if ($value === Constants::TRUE_LITERAL || $value === Constants::FALSE_LITERAL || $value === Constants::NULL_LITERAL) {
            return false;
        }

        if (self::isNumericLike($value)) {
            return false;
        }

        if (str_contains($value, ':')) {
            return false;
        }

        if (str_contains($value, '"') || str_contains($value, '\\')) {
            return false;
        }

        if (preg_match('/[\[\]{}]/', $value) === 1) {
            return false;
        }

        if (strpbrk($value, "\n\r\t") !== false) {
            return false;
        }

        if ($delimiter !== '' && str_contains($value, $delimiter)) {
            return false;
        }

        if (str_starts_with($value, Constants::LIST_ITEM_MARKER)) {
            return false;
        }

        return true;
    }

    public static function encodeKey(string $key): string
    {
        if (self::isValidUnquotedKey($key)) {
            return $key;
        }

        return Constants::DOUBLE_QUOTE.self::escapeString($key).Constants::DOUBLE_QUOTE;
    }

    public static function joinEncodedValues(array $values, string $delimiter = Constants::COMMA): string
    {
        $encoded = array_map(static function ($v) use ($delimiter): string {
            return Primitives::encodePrimitive($v, $delimiter);
        }, $values);

        return implode($delimiter, $encoded);
    }

    /**
     * @param int $length
     * @param array|null $options // ['key' => ?string, 'fields' => ?string[], 'delimiter' => ?string, 'lengthMarker' => '#'|false|null]
     * @return string
     */
    public static function formatHeader(int $length, ?array $options = null): string {
        $key = $options['key'] ?? null;
        /** @var string[]|null $fields */
        $fields = $options['fields'] ?? null;
        $delimiter = $options['delimiter'] ?? Constants::COMMA;
        $lengthMarker = $options['lengthMarker'] ?? false;

        $header = '';

        if ($key !== null && $key !== '') {
            // key followed by colon
            // $header .= self::encodeKey($key).Constants::COLON;
            $header .= self::encodeKey($key);
        }

        $header .= '['.($lengthMarker ?: '').$length;

        if ($delimiter !== Constants::DEFAULT_DELIMITER) {
            $header .= $delimiter;
        }

        $header .= ']';

        if (is_array($fields) && count($fields) > 0) {
            $quotedFields = array_map(static fn (string $f) => self::encodeKey($f), $fields);
            $header .= '{'.implode($delimiter, $quotedFields).'}';
        }

        $header .= Constants::COLON;

        return $header;
    }

    private static function isValidUnquotedKey(string $key): bool
    {
        return (bool) preg_match('/^[A-Z_][\w.]*$/i', $key);
    }

    private static function isNumericLike(string $value): bool
    {
        return preg_match('/^-?\d+(?:\.\d+)?(?:e[+-]?\d+)?$/i', $value)
            || preg_match('/^0\d+$/', $value);
    }

    private static function isNegativeZero(float $x): bool
    {
        // -0.0 check: 1 / -0.0 === -INF
        return $x == 0.0 && (1 / $x) === -INF;
    }
}
