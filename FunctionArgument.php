<?php

// Function Argument
function sayHello($firstname, $lastname = "")
{
  echo "Hello $firstname $lastname" . PHP_EOL;
}

sayHello("Syauqi", "Murtadlo");
sayHello("Khudzem");


// Type Declaration
function sum(int $first, int $last)
{
  $total = $first + $last;
  echo "total $first + $last = $total" . PHP_EOL;
}

sum(100, 100);
sum("100", "100");
sum(true, false);

// Variable-length Argument List
function sumAll(...$values)
{
  $total = 0;
  foreach ($values as $value) {
    $total += $value;
  }
  echo "total " . implode(",", $values) . " = $total" . PHP_EOL;
}

$values = [1, 2, 3, 4, 5];
// data array yang sudah terlanjur dibuat

sumAll(1, 2, 3, 4, 5);
// kalau menggunakan nama array(tidak menggunakan titik tiga kali), maka ketika memanngil harus menggunakan array (kurung kotak)
sumAll(...$values);
// untuk mengirim data array yang sudah terlanjur dibuat, kita bisa menambahkan titik tiga kali
