<?php

declare(strict_types=1);

use function Toon\encode;

it('object with primitive properties', function () {
    $input = ['a' => 1, 'b' => 'x', 'c' => true];
    $expected = <<<'TXT'
a: 1
b: x
c: true
TXT;
    expect(encode($input))->toBe($expected);
});

it('quotes invalid keys but not valid ones', function () {
    $input = ['valid_key' => 1, 'invalid key' => 2, '3bad' => 3];
    $expected = <<<'TXT'
valid_key: 1
"invalid key": 2
"3bad": 3
TXT;
    expect(encode($input))->toBe($expected);
});

it('nested object indentation', function () {
    $input = [
        'user' => [
            'id' => 1,
            'name' => 'a',
            'meta' => ['active' => true],
        ],
    ];
    $expected = <<<'TXT'
user:
  id: 1
  name: a
  meta:
    active: true
TXT;
    expect(encode($input))->toBe($expected);
});

