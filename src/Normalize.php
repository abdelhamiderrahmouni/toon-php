<?php

declare(strict_types=1);

namespace Toon;

use DateTimeInterface;
use Traversable;

final class Normalize
{
    /**
     * Normalize arbitrary PHP values to JSON-like values:
     * - primitives: string|int|float|bool|null
     * - arrays: list-arrays as arrays, associative arrays as objects
     * - objects: public properties to associative arrays
     * - Traversable: converted to arrays
     *
     * @param  mixed  $value
     * @return mixed
     */
    public static function normalizeValue($value)
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value) || is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            if (is_float($value) && self::isNegativeZero($value)) {
                return 0.0;
            }
            if (is_infinite($value) || is_nan($value)) {
                return null;
            }

            return $value;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format(DATE_ATOM);
        }

        if (is_array($value)) {
            $result = [];
            foreach ($value as $k => $v) {
                $result[$k] = self::normalizeValue($v);
            }

            return $result;
        }

        if ($value instanceof Traversable) {
            $arr = iterator_to_array($value);
            foreach ($arr as $k => $v) {
                $arr[$k] = self::normalizeValue($v);
            }

            return $arr;
        }

        if (is_object($value)) {
            $props = get_object_vars($value);
            $result = [];
            foreach ($props as $k => $v) {
                $result[(string) $k] = self::normalizeValue($v);
            }

            return $result;
        }

        // resources, closures, unknowns
        return null;
    }

    public static function isJsonPrimitive($value): bool
    {
        return is_string($value) || is_int($value) || is_float($value) || is_bool($value) || $value === null;
    }

    public static function isJsonArray($value): bool
    {
        return is_array($value) && self::isListArray($value);
    }

    public static function isJsonObject($value): bool
    {
        return is_array($value) && ! self::isListArray($value);
    }

    public static function isArrayOfPrimitives(array $value): bool
    {
        if (! self::isListArray($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (! self::isJsonPrimitive($item)) {
                return false;
            }
        }

        return true;
    }

    public static function isArrayOfArrays(array $value): bool
    {
        if (! self::isListArray($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (! (is_array($item) && self::isListArray($item))) {
                return false;
            }
        }

        return true;
    }

    public static function isArrayOfObjects(array $value): bool
    {
        if (! self::isListArray($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (! (is_array($item) && ! self::isListArray($item))) {
                return false;
            }
        }

        return true;
    }

    private static function isListArray(array $arr): bool
    {
        $i = 0;
        foreach ($arr as $k => $_) {
            if ($k !== $i) {
                return false;
            }
            $i++;
        }

        return true;
    }

    private static function isNegativeZero(float $x): bool
    {
        return $x == 0.0 && (1 / $x) === -INF;
    }
}
