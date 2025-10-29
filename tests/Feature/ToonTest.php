<?php

declare(strict_types=1);

use function Toon\encode;

test('array of objects (uniform, primitive-only) renders as tabular', function () {
    $input = [
        'rows' => [
            ['id' => 1, 'name' => 'a'],
            ['name' => 'b', 'id' => 2], // different order, same keys
        ],
    ];

    $expected = <<<'TXT'
rows[2]{id,name}:
  1,a
  2,b
TXT;

    expect(encode($input))->toBe($expected);
});

// Keep a second end-to-end example covering mixed array forms and fallback behavior
// to ensure composed rules still work together.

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
items[4]:
  - 1
  - [2]: a,b
  - x: 1
  - z
TXT;

    expect(encode($input))->toBe($expected);
});
