<?php

declare(strict_types=1);

use function Toon\encode;

it('inline primitive array as object value', function () {
    $input = ['tags' => ['a', 'b']];
    $expected = "tags[2]: a,b";
    expect(encode($input))->toBe($expected);
});

it('top-level primitive array encodes inline with length header and colon', function () {
    $input = ['a', 'b', 'c'];
    $expected = '[3]: a,b,c';
    expect(encode($input))->toBe($expected);
});

it('empty arrays only render a header line with colon', function () {
    expect(encode([]))->toBe('[0]:');
    expect(encode(['x' => []]))->toBe('x[0]:');
});

