<?php

include __DIR__.'/vendor/autoload.php';

// var_dump(\Toon\Toon::encode('{"key": "value"}'));

// var_dump(\Toon\encode([
//    'tags' => ['x', 'y', 'z'],
// ]));

// $object = (object) [
//    'name' => 'A',
//    'age' => 30,
//    'tags' => ['x', 'y'],
// ];
//
// echo \Toon\encode($object);

$object = (object) [
    'users' => [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ],
];

echo \Toon\encode($object);

echo "\n\n";

$array = [
    'products' => [
        ['id' => 101, 'name' => 'Laptop', 'price' => 999.99, 'attributes' => ['color' => 'silver', 'warranty' => '2 years']],
        ['id' => 102, 'name' => 'Smartphone', 'price' => 499.49],
    ],
    'store' => 'TechMart',
];

echo \Toon\encode($array);


echo "\n\n";

$tags = ['php', 'yaml', 'encoding', 'toon'];

echo \Toon\encode($tags);


echo "\n\n";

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
            ['name' => 'LibraryA', 'version' => '2.1.0'],
            ['name' => 'LibraryB', 'version' => '3.4.5'],
        ],
    ],
];

echo \Toon\toon_encode($data);