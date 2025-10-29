<?php

declare(strict_types=1);

use DateTimeImmutable;

use function Toon\encode;

it('normalizes DateTimeInterface to ISO string', function () {
    $dt = new DateTimeImmutable('2020-01-02T03:04:05+00:00');
    expect(encode($dt))->toBe('2020-01-02T03:04:05+00:00');
});

it('normalizes Traversable to array', function () {
    $gen = (function () {
        yield 1;
        yield 2;
    })();
    expect(encode($gen))->toBe('[2]: 1,2');
});
