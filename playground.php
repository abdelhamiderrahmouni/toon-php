<?php

include __DIR__.'/vendor/autoload.php';

function c(string $value, string $color): string
{
    return "\033[".$color."m$value\033[0m";
}

function title(string $value): void
{
    echo c('-----------------------------------------------', 32)."\n";
    echo c($value, 32)."\n";
    echo c('-----------------------------------------------', 32)."\n";
}

title('Encoding basic associative array');

echo \Toon\Toon::encode(['key' => 'value']);
echo "\n\n";

title('Encoding Simple Array');

$tags = ['php', 'yaml', 'encoding', 'toon'];

echo \Toon\encode($tags);
echo "\n\n";

title('Encoding Arrays of Arrays and simple associative arrays');

echo \Toon\encode([
    'tags' => ['x', 'y', 'z'],
]);
echo "\n\n";

$data = [
    'pairs' => [
        [1, 2],
        [3, 4],
    ],
];

echo \Toon\toon_encode($data);
echo "\n\n";

title('Encoding Simple Object');

$data = (object) [
    'name' => 'A',
    'age' => 30,
    'tags' => ['x', 'y'],
];

echo \Toon\encode($data);
echo "\n\n";

title('Encoding Object with Nested Arrays');

$data = (object) [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ],
];

echo \Toon\encode($data);
echo "\n\n";

title('Encoding Nested Array with Mixed Types');

$data = [
    'products' => [
        ['id' => 101, 'name' => 'Laptop', 'price' => 999.99, 'attributes' => ['color' => 'silver', 'warranty' => '2 years']],
        ['id' => 102, 'name' => 'Smartphone', 'price' => 499.49],
    ],
    'store' => 'TechMart',
];

echo \Toon\encode($data);
echo "\n\n";

title('Complex Data Structure Encoding');

$data = [
    'title' => 'Toon Encoding',
    'version' => 1.0,
    'features' => [
        'compact',
        'efficient',
        'human-readable',
    ],
    'metadata' => (object) [
        'author' => 'John Doe',
        'license' => 'MIT',
        'contributors' => [
            'Alice',
            'Bob',
        ],
        'released' => true,
        'release_date' => '2024-06-01',
        'dependencies' => [
            ['name' => 'Library A', 'version' => '2.1.0'],
            ['name' => 'Library B', 'version' => '3.4.5'],
        ],
    ],
    'products' => [
        ['id' => 101, 'name' => 'Laptop', 'price' => 999.99, 'attributes' => ['color' => 'silver', 'warranty' => '2 years']],
        ['id' => 102, 'name' => 'Smartphone', 'price' => 499.49],
    ],
    'preferences' => [],
];

// echo c("// Json Representation:", 90)."\n";
// echo json_encode($data, JSON_PRETTY_PRINT);
// echo "\n\n";
// echo c("// Toon Representation:", 90)."\n";
echo \Toon\toon_encode($data);
echo "\n\n";

title('Tabular formatting applies recursively:');

$data = [
    'items' => [
        [
            'users' => [
                ['id' => 1, 'name' => 'Ada'],
                ['id' => 2, 'name' => 'Bob'],
            ],
            'status' => 'active',
        ],
    ],
];

echo \Toon\toon_encode($data);
echo "\n\n";
