<?php

$counter = 1 ;
while ($counter <= 10) {
    echo "ini adalah While Loop ke-$counter" . PHP_EOL;
    $counter++;
} 

// While Lopp juga ada syntax alternatif nya yaitu menggunakan titik dua(:) dan diakhiri dengan kata endwhile:
$counter = 1 ;
while ($counter <= 10) :
    echo "ini adalah While Loop ke-$counter" . PHP_EOL;
    $counter++;
endwhile;