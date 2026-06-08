<?php

// Untuk membuat string, kita bisa menggunakan tanda kutip satu dan tanda kutip ganda
// Kelebihan menggunakan tanda kutip ganda, kita bisa menggunakan Escape Sequence untuk beberapa hal
// seperti \n untuk Enter, \t untuk Tab, dan \" untuk double quote
echo 'Nama : ';
echo 'Muhammad Syauqi Murtadlo';
echo "\n";

echo "Nama : ";
echo "Muhammad\t Syauqi\t Murtadlo\n";

echo "Nama : ";
echo "Kholili\n";

// String yang lebih dari satu baris
echo <<<SYAUQI
Selamat Belajar PHP
Sekarang, kita belajar tipe data string
Ini adalah cara ke-3 membuat string
Bisa menggunakan heredoc
SYAUQI;

echo <<<'SYAUQI'
Selamat Belajar PHP
Sekarang, kita belajar tipe data string
Ini adalah cara ke-3 membuat string
Bisa menggunakan heredoc
SYAUQI;