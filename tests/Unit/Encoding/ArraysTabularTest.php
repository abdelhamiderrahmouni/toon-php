<?php

declare(strict_types=1);

use function Toon\encode;

it('array of arrays of primitives (header + inline arrays)', function () {
    $input = [
        'rows' => [
            ['a', 'b'],
            ['c', 'd'],
        ],
    ];

    $expected = <<<'TXT'
rows[2]:
  - [2]: a,b
  - [2]: c,d
TXT;

    expect(encode($input))->toBe($expected);
});

it('array of objects (uniform, primitive-only) renders as tabular at top level', function () {
    $input = [
        ['id' => 1, 'name' => 'a'],
        ['name' => 'b', 'id' => 2],
    ];

    $expected = <<<'TXT'
[2]{id,name}:
  1,a
  2,b
TXT;

    expect(encode($input))->toBe($expected);
});

it('tabular detection fails when keys differ or non-primitives appear', function () {
    $input = [
        'rows' => [
            ['id' => 1, 'name' => 'a'],
            ['id' => 2, 'name' => ['x']], // nested array breaks tabular
        ],
    ];

    $expected = <<<'TXT'
rows[2]:
  - id: 1
    name: a
  - id: 2
    name[1]: x
TXT;

    expect(encode($input))->toBe($expected);
});
