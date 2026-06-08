<?php

// Nilai null mempresentasikan nilai variable tanpa nilai
$nama = "Syauqi";
$nama = NULL;

$age = 18;
$age = NULL;

echo "Nama : ";
echo $nama;
echo "\n";

echo "age : ";
echo $age;
echo "\n";

// Untuk mengecek apakah sebuah data bernilai null, kita bisa menggunakan function is_null($variable)
echo "Is Name Null : ";
var_dump(is_null($nama));
echo "\n";

// fanction unset untuk menghapus variable (harus hati-hati menggunakan function ini)
$contoh = "syauqi";
unset($contoh);

// fanctin isset untuk menghapus variable (fanction ini lebih aman daripada unset)
$contoh = "aad";
$contoh = NULL;
var_dump(isset($contoh));

$tes = "laptop";
echo "nama barang : ";
echo $tes;
echo "\n";


$negara = "Indonesia";
echo "negara : ";
// jika menggunakan var_dump, string nya akan keluar
var_dump($negara);
// echo "Is Name Null : ";
// var_dump(is_null($negara));