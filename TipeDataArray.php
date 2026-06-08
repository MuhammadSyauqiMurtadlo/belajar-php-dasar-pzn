<?php

$values = array(10, 9, 8, 7.5);
var_dump($values);

$names = ["Muhammad", "Syauqi", "Murtadlo"];
var_dump($names);

// mengaksess data array pada nomor index:
$names = ["Muhammad", "Syauqi", "Murtadlo"];
var_dump($names[1]);

// mengubah data array pada nomor index dengan value baru:
$names[0] = "aad";
var_dump($names);

// menghapus data array, index otomatis hilang dari array:
unset($names[0]);
var_dump($names);

// menambhakan array pada posisi paling belakang:
$names[] = "kholili";
var_dump($names);

// mengambil total data array:
var_dump(count($names));

// Map menggunakan Array:
$syauqi = array(
    "id" => "syauqi",
    "nama" => "Muhammad Syauqi Muratdlo ",
    "umur" => 18
);
var_dump($syauqi);
var_dump($syauqi["id"]);

// Array didalam Array
$kholili = [
    "id" => "kholili",
    "nama" => "Ahamad Nur Wahid Al-Kholili",
    "age" => 6,
    "Address" => array (
        "City" => "Jombang",
        "Country" => "Indonesia"    )
];
var_dump($kholili);
var_dump($kholili["Address"]["Country"]);
