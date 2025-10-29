<?php

declare(strict_types=1);

use function Toon\encode;

it('primitive string unquoted when safe', function () {
    expect(encode('hello'))
        ->toBe('hello');
});

it('string that looks boolean is quoted', function () {
    expect(encode('true'))->toBe('"true"');
    expect(encode('false'))->toBe('"false"');
});

it('escapes quotes, backslashes and control chars', function () {
    expect(encode("a\"b"))->toBe('"a\\"b"');
    expect(encode("a\\b"))->toBe('"a\\\\b"');
    expect(encode("a\nb"))->toBe('"a\\nb"');
});

