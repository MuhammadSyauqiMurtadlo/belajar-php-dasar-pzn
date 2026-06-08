<?php

// Ternary Operator hanya menggunakkan kata kunci tanda tanya ? dan titik dua : (lebih simple dari IF Statement)
// jadi cara ini bisa mempersingkat kita daripada menggunakan IF Statement
$gender = "PRIA";
$hi = $gender == "PRIA" ? "Hi bro" : "Hi nona";
echo $hi . PHP_EOL;
//jika menggunakan IF Statement, Hi bro itu sebagai IF dan Hi nona sebagai Else