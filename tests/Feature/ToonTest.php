<?php

declare(strict_types=1);

use Toon\Types\EncodeOptions;

use function Toon\encode;

test('encodes primitive string unquoted when safe', function () {
    expect(encode('hello'))->toBe('hello');
});

test('encodes string that looks boolean as quoted', function () {
    expect(encode('true'))->toBe('"true"');
    expect(encode('false'))->toBe('"false"');
    expect(encode('null'))->toBe('"null"');
});

test('encodes numbers and booleans', function () {
    expect(encode(42))->toBe('42');
    expect(encode(-3.14))->toBe('-3.14');
    expect(encode(true))->toBe('true');
    expect(encode(false))->toBe('false');
});

test('encodes object with primitive properties', function () {
    $input = [
        'name' => 'A',
        'age' => 30,
        'active' => true,
    ];

    $expected = <<<'TXT'
name: A
age: 30
active: true
TXT;

    expect(encode($input))->toBe($expected);
});

test('quotes invalid keys but not valid ones', function () {
    $input = [
        'has space' => 1,
        'Valid_Key' => 2,
    ];

    $expected = <<<'TXT'
"has space": 1
Valid_Key: 2
TXT;

    expect(encode($input))->toBe($expected);
});

test('inline primitive array as object value', function () {
    $input = [
        'tags' => ['x', 'y', 'z'],
    ];

    $expected = <<<'TXT'
tags:[3]: x,y,z
TXT;

    expect(encode($input))->toBe($expected);
});

test('top-level primitive array encodes inline with length header', function () {
    $input = [1, 2, 3];

    $expected = <<<'TXT'
[3]: 1,2,3
TXT;

    expect(encode($input))->toBe($expected);
});

test('array of arrays of primitives: header + list items with inline arrays', function () {
    $input = [
        'rows' => [
            [1, 2],
            [3],
        ],
    ];

    $expected = <<<'TXT'
rows:[2]:
  - [2] 1,2
  - [1] 3
TXT;

    expect(encode($input))->toBe($expected);
});

test('array of objects (uniform, primitive-only) renders as tabular', function () {
    $input = [
        'rows' => [
            ['id' => 1, 'name' => 'a'],
            ['name' => 'b', 'id' => 2], // different order, same keys
        ],
    ];

    $expected = <<<'TXT'
rows:[2]{id,name}:
  1,a
  2,b
TXT;

    expect(encode($input))->toBe($expected);
});

test('tabular detection fails when keys differ or non-primitives appear, falling back to list items', function () {
    $input = [
        'rows' => [
            ['id' => 1, 'name' => 'a'],
            ['id' => 2], // missing "name"
        ],
    ];

    // Fallback to list items; each object is rendered as a list entry.
    $expected = <<<'TXT'
rows:[2]:
  - id: 1
    name: a
  - id: 2
TXT;

    expect(encode($input))->toBe($expected);
});

test('mixed arrays fall back to list items', function () {
    $input = [
        'items' => [
            1,
            ['a', 'b'],
            ['x' => 1],
            'z',
        ],
    ];

    $expected = <<<'TXT'
items:[4]:
  - 1
  - [2] a,b
  - x: 1
  - z
TXT;

    expect(encode($input))->toBe($expected);
});

test('custom delimiter: tab in headers and row joining', function () {
    $opts = new EncodeOptions;
    $opts->delimiter = "\t";

    $input = ['tags' => [1, 2, 3]];

    // Note the \t appears inside the header and between values
    $expected = "tags:[3\t]: 1\t2\t3";

    expect(encode($input, $opts))->toBe($expected);
});

test('length marker "#" appears in array headers', function () {
    $opts = new EncodeOptions;
    $opts->lengthMarker = '#';

    $input = ['tags' => [1, 2]];

    $expected = 'tags:[#2]: 1,2';

    expect(encode($input, $opts))->toBe($expected);
});

test('empty arrays only render a header line', function () {
    $input = ['items' => []];

    $expected = 'items:[0]:';

    expect(encode($input))->toBe($expected);
});

test('nested object indentation', function () {
    $input = [
        'a' => [
            'b' => 1,
            'c' => [
                'd' => 'x',
            ],
        ],
    ];

    $expected = <<<'TXT'
a:
  b: 1
  c:
    d: x
TXT;

    expect(encode($input))->toBe($expected);
});

test('string escaping for quotes, backslashes and control chars', function () {
    $input = ['s' => "a\"b\nc\\d"];
    // Control characters are escaped, not actual newlines; backslash is doubled
    $expected = 's: "a\"b\nc\\\d"';

    // Build expected carefully to keep escapes literal
    $expected = 's: "a\"b\\nc\\\\d"';

    expect(encode($input))->toBe($expected);
});

test('non-finite numbers are normalized to null', function () {
    // PHP INF and NAN normalize to null in encoder behavior
    expect(encode(INF))->toBe('null');
    expect(encode(-INF))->toBe('null');
    expect(encode(NAN))->toBe('null');
});

test('custom indent affects nesting spaces', function () {
    $opts = new EncodeOptions;
    $opts->indent = 4;

    $input = ['a' => ['b' => 1]];

    $expected = "a:\n    b: 1";

    expect(encode($input, $opts))->toBe($expected);
});
