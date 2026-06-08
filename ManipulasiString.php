<?php

$nama = "Muhammad Syauqi Murtadlo";

echo " nama : " . $nama . PHP_EOL;
echo " value : " . 100 . PHP_EOL;

//Konversi dari string ke number dan sebaliknya:
$ValueString = (string)100;
var_dump($ValueString);

$ValueInt = (int)"100";
var_dump($ValueInt);

$ValueFloat = (float)"1.01";
var_dump($ValueFloat);

//Mengakses karakter:
$name = "Syauqi";
echo $name[0] . PHP_EOL;
echo $name[1] . PHP_EOL;
echo $name[2] . PHP_EOL;
echo $name[3] . PHP_EOL;
echo $name[4] . PHP_EOL;
echo $name[5] . PHP_EOL;

//Variable parsing:
echo "hello $name, Selamat Belajar PHP" . PHP_EOL;

//Variable parsing dengan kurung kurawal:
$var = "Syauqi";
echo "This is {$var}s " . PHP_EOL;
