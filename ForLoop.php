<?php

// $counter = 1; //ini adalah init statement

// for  ( ; $counter <= 10 ; ) { //yang ada di dalam kurung adalah kondisi
//     echo "ini adalah For Lopp ke-$counter" . PHP_EOL;
//     $counter++; // ini adalah post statement
// }

for ($counter = 1 ; $counter <= 10 ; $counter++) {
    echo "ini adalah For Lopp ke-$counter" . PHP_EOL;
} //penambahan

for ($counter = 10 ; $counter >= 1 ; $counter--) {
    echo "ini adalah For Lopp ke-$counter" . PHP_EOL;
} //pengurangan

// Sintax Alternatif pada for loop bisa menggunakan titik dua (:), tapi harus di akhiri dengan kata endfor
for ($counter = 1 ; $counter <= 10 ; $counter++) :
    echo "ini adalah For Lopp ke-$counter" . PHP_EOL;
endfor; //penambahan

for ($counter = 86 ; $counter >= 1 ; $counter--) :
    echo "ini adalah For Lopp ke-$counter" . PHP_EOL;
endfor; //pengurangan