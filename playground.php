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
