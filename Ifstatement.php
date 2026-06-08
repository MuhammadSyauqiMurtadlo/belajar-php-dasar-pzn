<?php

$nilai = 70;
$absen = 90;

// If Statement :
if ($nilai >= 50 && $absen >= 90) {
    echo "selamat anda lulus" . PHP_EOL;
} else {
    echo "maaf anda tidak lulus" . PHP_EOL;
}

// Else If Statement :
if ($nilai >= 80 && $absen >= 80) {
    echo "nilai anda A" . PHP_EOL;
} else if ($nilai >= 70 && $absen >= 70) {
    echo "nilai anda B" . PHP_EOL;
} else if ($nilai >= 60 && $absen >= 60) {
    echo "nilai anda C" . PHP_EOL;
} else if ($nilai >= 50 && $absen >= 50) {
    echo "nilai anda D" . PHP_EOL;
} else {
    echo "nilai anda E" . PHP_EOL;
}

// kurung kurawal bisa diganti menggunakan titik dua (:), asalkan di akhir statement harus
// menggunakan kata kunci 'endif" dan kata else if harus di gabung (tapi ini tidak disarankan)
if ($nilai >= 80 && $absen >= 80) :
    echo "nilai anda A" . PHP_EOL;
 elseif ($nilai >= 70 && $absen >= 70) :
    echo "nilai anda B" . PHP_EOL;
 elseif ($nilai >= 60 && $absen >= 60) :
    echo "nilai anda C" . PHP_EOL;
 elseif ($nilai >= 50 && $absen >= 50) :
    echo "nilai anda D" . PHP_EOL;
 else :
    echo "nilai anda E" . PHP_EOL;
 endif;