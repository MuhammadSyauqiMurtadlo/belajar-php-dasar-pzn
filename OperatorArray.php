<?php

//Operator Unian : menggabungkan data array
$first = [
    "first_name" => "Syauqi"
];

$last = [
    "last_name" => "Murtadlo"
];

$full = $first + $last;
var_dump($full);

//Operator Equality dan Identity (pengertian dibuku)
$a = [
    "first_name" => "Syauqi",
    "last_name" => "Murtadlo",
];

$b = [
    "last_name" => "Murtadlo",
    "first_name" => "Syauqi"
];

var_dump($a == $b);
var_dump($a === $b);

//Operator Inequality (pengertian dibuku)
$a = [
    "first_name" => "Syauqi",
];

$b = [
    "last_name" => "Murtadlo"
];

var_dump($a != $b);


