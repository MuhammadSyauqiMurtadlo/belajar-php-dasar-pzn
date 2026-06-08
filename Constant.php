<?php

// Constant adalah tempat untuk menyimpan data yang tidak bisa dirubah lagi setelah di deklarasikan
// untuk membuat constant kita bisa menggunakan function define()
// Best practice pembuatan nama constant adalah menggunakan UPPER CASE
define("NAMA_CLUB", "Real Madrid");
define("KOLEKSI_UCL", 14);

echo "Nama Club : ";
echo NAMA_CLUB;
echo "\n";

echo "Koleksi Ucl : ";
echo KOLEKSI_UCL;
echo "\n";

define("NAMES_CLUB", "PERSIJA");
define("PERINGKAT", 1);

echo " Nama Club : ";
echo NAMES_CLUB;
echo "\n";

echo "Peringkat : ";
echo PERINGKAT;
echo "\n";
