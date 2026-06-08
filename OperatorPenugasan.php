<?php

$total = 0;

$fruit = 7000;
$chicken = 15000;
$orangeJuice = 5000;

// Operasi penugasan asalnya seperti ini :
// $total = $total + $fruit;
// $total = $total + $chicken;
// $total = $total + $orangeJuice;

// Tapi ada yang lebih simple :
$total += $fruit;
$total += $chicken;
$total += $orangeJuice;

var_dump($total);