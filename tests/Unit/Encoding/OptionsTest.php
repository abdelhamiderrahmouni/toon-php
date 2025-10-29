<?php

declare(strict_types=1);

use Toon\EncodeOptions;

use function Toon\encode;

it('custom delimiter applies to headers and rows', function () {
    $input = [
        'rows' => [
            ['id' => 1, 'name' => 'a'],
            ['id' => 2, 'name' => 'b'],
        ],
    ];

    $expected = <<<'TXT'
rows[2	]{id	name}:
  1	a
  2	b
TXT;

    $opts = new EncodeOptions(delimiter: "\t");
    expect(encode($input, $opts))->toBe($expected);
});

it('length marker # appears in array headers when enabled', function () {
    $input = ['a', 'b'];
    $expected = '[#2]: a,b';
    $opts = new EncodeOptions(lengthMarker: '#');
    expect(encode($input, $opts))->toBe($expected);
});

it('custom indent affects nesting spaces', function () {
    $input = ['user' => ['id' => 1, 'name' => 'a']];
    $expected = <<<'TXT'
user:
    id: 1
    name: a
TXT;
    $opts = new EncodeOptions(indent: 4);
    expect(encode($input, $opts))->toBe($expected);
});
