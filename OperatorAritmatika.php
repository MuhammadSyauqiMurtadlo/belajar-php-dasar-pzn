<?php

$a = 10;
$b = 10;

$result = $a + $b;
var_dump($result);

// jika kita ingin mengubah variable menjadi negative :
$resultNegative = -$result;
var_dump($resultNegative);

// jika kita ingin mengubahnya lagi menjadi positif :
$resultPositif = +$result;
var_dump($resultPositif);

// Operator Penambahan :
$resultPenambahan = $result + $result;
var_dump($resultPenambahan);

// Operator Pengurangan :
$resultPengurangan = $result - $result;
var_dump($resultPengurangan);

// Operator Perkalian :
$resultPerkalian = $result * $result;
var_dump($resultPerkalian);

// Operator Pembagian :
$resultPembagian = $result / $result;
var_dump($resultPembagian);

// Operator Sisa Bagi :
$resultModulo = 100  % 3 ;
var_dump($resultModulo);

// Operator Pangkat :
$resultPangkat = 100 ** 5;
var_dump($resultPangkat);