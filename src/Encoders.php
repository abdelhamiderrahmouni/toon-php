<?php
declare(strict_types=1);

namespace Toon;

use Toon\Types\ResolvedEncodeOptions;

final class Encoders
{
    // Encode normalized value
    public static function encodeValue($value, ResolvedEncodeOptions $options): string
    {
        if (Normalize::isJsonPrimitive($value)) {
            return Primitives::encodePrimitive($value, $options->delimiter);
        }

        $writer = new LineWriter($options->indent);

        if (Normalize::isJsonArray($value)) {
            self::encodeArray(null, $value, $writer, 0, $options);
        } elseif (Normalize::isJsonObject($value)) {
            self::encodeObject($value, $writer, 0, $options);
        }

        return $writer->toString();
    }

    // Object encoding
    public static function encodeObject(array $value, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        foreach (array_keys($value) as $key) {
            self::encodeKeyValuePair((string) $key, $value[$key], $writer, $depth, $options);
        }
    }

    public static function encodeKeyValuePair(string $key, $value, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        $encodedKey = Primitives::encodeKey($key);

        if (Normalize::isJsonPrimitive($value)) {
            $writer->push($depth, $encodedKey . ': ' . Primitives::encodePrimitive($value, $options->delimiter));
        } elseif (Normalize::isJsonArray($value)) {
            self::encodeArray($key, $value, $writer, $depth, $options);
        } elseif (Normalize::isJsonObject($value)) {
            $nestedKeys = array_keys($value);
            if (count($nestedKeys) === 0) {
                $writer->push($depth, $encodedKey . ':');
            } else {
                $writer->push($depth, $encodedKey . ':');
                self::encodeObject($value, $writer, $depth + 1, $options);
            }
        }
    }

    // Array encoding
    public static function encodeArray(?string $key, array $value, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        if (count($value) === 0) {
            $header = Primitives::formatHeader(0, [
                'key' => $key,
                'delimiter' => $options->delimiter,
                'lengthMarker' => $options->lengthMarker,
            ]);
            $writer->push($depth, $header);
            return;
        }

        if (Normalize::isArrayOfPrimitives($value)) {
            self::encodeInlinePrimitiveArray($key, $value, $writer, $depth, $options);
            return;
        }

        if (Normalize::isArrayOfArrays($value)) {
            $allPrimitiveArrays = true;
            foreach ($value as $arr) {
                if (!Normalize::isArrayOfPrimitives($arr)) {
                    $allPrimitiveArrays = false;
                    break;
                }
            }
            if ($allPrimitiveArrays) {
                self::encodeArrayOfArraysAsListItems($key, $value, $writer, $depth, $options);
                return;
            }
        }

        if (Normalize::isArrayOfObjects($value)) {
            $header = self::detectTabularHeader($value);
            if ($header !== null) {
                self::encodeArrayOfObjectsAsTabular($key, $value, $header, $writer, $depth, $options);
            } else {
                self::encodeMixedArrayAsListItems($key, $value, $writer, $depth, $options);
            }
            return;
        }

        // Mixed array: fallback
        self::encodeMixedArrayAsListItems($key, $value, $writer, $depth, $options);
    }

    // Primitive array encoding (inline)
    public static function encodeInlinePrimitiveArray(?string $prefix, array $values, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        // top-level or object value: keep trailing colon in header
        $formatted = self::formatInlineArray($values, $options->delimiter, $prefix, $options->lengthMarker, true);
        $writer->push($depth, $formatted);
    }

    // Array of arrays (expanded format)
    public static function encodeArrayOfArraysAsListItems(?string $prefix, array $values, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        $header = Primitives::formatHeader(count($values), [
            'key' => $prefix,
            'delimiter' => $options->delimiter,
            'lengthMarker' => $options->lengthMarker,
        ]);
        $writer->push($depth, $header);

        foreach ($values as $arr) {
            if (Normalize::isArrayOfPrimitives($arr)) {
                // inline array as list item value: omit trailing colon after [n]
                $inline = self::formatInlineArray($arr, $options->delimiter, null, $options->lengthMarker, false);
                $writer->push($depth + 1, Constants::LIST_ITEM_PREFIX . $inline);
            }
        }
    }

    public static function formatInlineArray(array $values, string $delimiter, ?string $prefix = null, $lengthMarker = false, bool $trailingColon = true): string
    {
        $header = Primitives::formatHeader(count($values), [
            'key' => $prefix,
            'delimiter' => $delimiter,
            'lengthMarker' => $lengthMarker,
        ]);
        if (!$trailingColon && str_ends_with($header, Constants::COLON)) {
            $header = substr($header, 0, -1);
        }
        $joinedValue = Primitives::joinEncodedValues($values, $delimiter);
        if (count($values) === 0) {
            return $header;
        }
        return $header . ' ' . $joinedValue;
    }

    // Array of objects (tabular format)
    public static function encodeArrayOfObjectsAsTabular(?string $prefix, array $rows, array $header, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        $headerStr = Primitives::formatHeader(count($rows), [
            'key' => $prefix,
            'fields' => $header,
            'delimiter' => $options->delimiter,
            'lengthMarker' => $options->lengthMarker,
        ]);
        $writer->push($depth, $headerStr);

        self::writeTabularRows($rows, $header, $writer, $depth + 1, $options);
    }

    public static function detectTabularHeader(array $rows): ?array
    {
        if (count($rows) === 0) {
            return null;
        }

        $firstRow = $rows[0];
        if (!is_array($firstRow)) {
            return null;
        }
        $firstKeys = array_keys($firstRow);
        if (count($firstKeys) === 0) {
            return null;
        }

        if (self::isTabularArray($rows, $firstKeys)) {
            return $firstKeys;
        }

        return null;
    }

    public static function isTabularArray(array $rows, array $header): bool
    {
        foreach ($rows as $row) {
            if (!is_array($row)) {
                return false;
            }
            $keys = array_keys($row);

            if (count($keys) !== count($header)) {
                return false;
            }

            foreach ($header as $key) {
                if (!array_key_exists($key, $row)) {
                    return false;
                }
                if (!Normalize::isJsonPrimitive($row[$key])) {
                    return false;
                }
            }
        }
        return true;
    }

    private static function writeTabularRows(array $rows, array $header, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        foreach ($rows as $row) {
            $values = [];
            foreach ($header as $key) {
                $values[] = $row[$key];
            }
            $joinedValue = Primitives::joinEncodedValues($values, $options->delimiter);
            $writer->push($depth, $joinedValue);
        }
    }

    // Array of objects (expanded / mixed format)
    public static function encodeMixedArrayAsListItems(?string $prefix, array $items, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        $header = Primitives::formatHeader(count($items), [
            'key' => $prefix,
            'delimiter' => $options->delimiter,
            'lengthMarker' => $options->lengthMarker,
        ]);
        $writer->push($depth, $header);

        foreach ($items as $item) {
            if (Normalize::isJsonPrimitive($item)) {
                $writer->push($depth + 1, Constants::LIST_ITEM_PREFIX . Primitives::encodePrimitive($item, $options->delimiter));
            } elseif (Normalize::isJsonArray($item)) {
                if (Normalize::isArrayOfPrimitives($item)) {
                    // omit trailing colon for inline array inside list
                    $inline = self::formatInlineArray($item, $options->delimiter, null, $options->lengthMarker, false);
                    $writer->push($depth + 1, Constants::LIST_ITEM_PREFIX . $inline);
                }
                // Note: complex arrays inside mixed arrays are not rendered here, mirroring TS behavior
            } elseif (Normalize::isJsonObject($item)) {
                self::encodeObjectAsListItem($item, $writer, $depth + 1, $options);
            }
        }
    }

    public static function encodeObjectAsListItem(array $obj, LineWriter $writer, int $depth, ResolvedEncodeOptions $options): void
    {
        $keys = array_keys($obj);
        if (count($keys) === 0) {
            $writer->push($depth, Constants::LIST_ITEM_MARKER);
            return;
        }

        $firstKey = (string) $keys[0];
        $encodedKey = Primitives::encodeKey($firstKey);
        $firstValue = $obj[$firstKey];

        if (Normalize::isJsonPrimitive($firstValue)) {
            $writer->push($depth, Constants::LIST_ITEM_PREFIX . $encodedKey . ': ' . Primitives::encodePrimitive($firstValue, $options->delimiter));
        } elseif (Normalize::isJsonArray($firstValue)) {
            if (Normalize::isArrayOfPrimitives($firstValue)) {
                $formatted = self::formatInlineArray($firstValue, $options->delimiter, $firstKey, $options->lengthMarker, true);
                $writer->push($depth, Constants::LIST_ITEM_PREFIX . $formatted);
            } elseif (Normalize::isArrayOfObjects($firstValue)) {
                $header = self::detectTabularHeader($firstValue);
                if ($header !== null) {
                    $headerStr = Primitives::formatHeader(count($firstValue), [
                        'key' => $firstKey,
                        'fields' => $header,
                        'delimiter' => $options->delimiter,
                        'lengthMarker' => $options->lengthMarker,
                    ]);
                    $writer->push($depth, Constants::LIST_ITEM_PREFIX . $headerStr);
                    self::writeTabularRows($firstValue, $header, $writer, $depth + 1, $options);
                } else {
                    $writer->push($depth, Constants::LIST_ITEM_PREFIX . $encodedKey . '[' . count($firstValue) . ']:');
                    foreach ($firstValue as $item) {
                        self::encodeObjectAsListItem($item, $writer, $depth + 1, $options);
                    }
                }
            } else {
                // Complex arrays on separate lines
                $writer->push($depth, Constants::LIST_ITEM_PREFIX . $encodedKey . '[' . count($firstValue) . ']:');
                foreach ($firstValue as $item) {
                    if (Normalize::isJsonPrimitive($item)) {
                        $writer->push($depth + 1, Constants::LIST_ITEM_PREFIX . Primitives::encodePrimitive($item, $options->delimiter));
                    } elseif (Normalize::isJsonArray($item) && Normalize::isArrayOfPrimitives($item)) {
                        $inline = self::formatInlineArray($item, $options->delimiter, null, $options->lengthMarker, false);
                        $writer->push($depth + 1, Constants::LIST_ITEM_PREFIX . $inline);
                    } elseif (Normalize::isJsonObject($item)) {
                        self::encodeObjectAsListItem($item, $writer, $depth + 1, $options);
                    }
                }
            }
        } elseif (Normalize::isJsonObject($firstValue)) {
            $nestedKeys = array_keys($firstValue);
            if (count($nestedKeys) === 0) {
                $writer->push($depth, Constants::LIST_ITEM_PREFIX . $encodedKey . ':');
            } else {
                $writer->push($depth, Constants::LIST_ITEM_PREFIX . $encodedKey . ':');
                self::encodeObject($firstValue, $writer, $depth + 2, $options);
            }
        }

        // Remaining keys
        for ($i = 1; $i < count($keys); $i++) {
            $key = (string) $keys[$i];
            self::encodeKeyValuePair($key, $obj[$key], $writer, $depth + 1, $options);
        }
    }
}
