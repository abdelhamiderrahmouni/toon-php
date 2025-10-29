<?php

declare(strict_types=1);

use function Toon\encode;

it('encodes numbers and booleans', function () {
    expect(encode(42))->toBe('42');
    expect(encode(-3.14))->toBe('-3.14');
    expect(encode(true))->toBe('true');
    expect(encode(false))->toBe('false');
});

it('non-finite numbers are normalized to null', function () {
    expect(encode(INF))->toBe('null');
    expect(encode(-INF))->toBe('null');
    expect(encode(NAN))->toBe('null');
});

