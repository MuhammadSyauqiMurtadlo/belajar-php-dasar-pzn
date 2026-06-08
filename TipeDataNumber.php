<?php

// di PHP terdapat 2 tipe data number yaitu int dan float

// int = bilangan bulat decimal (base 10), hexadecimal (base 16), octa (base 6), dan binary (base 2)
echo "decimal : ";
var_dump(1234);

echo "octa : ";
var_dump(01234);

echo "hexadecimal : ";
var_dump(0x1A);

echo "binary : ";
var_dump(0b111111);

echo "underscore : ";
var_dump(1_768_368_329);

// Float bilangan pecahan menggunakan titik(.)
echo "floating point : ";
var_dump(1.234);

echo "floating point dengan E Notation : (1.7 x 1000) : ";
var_dump(1.7e3);

echo "Floating point dengan E Notation minus :  (1.7 x 0.001) : ";
var_dump(1.7e-3);

echo "underscore di floating point";
var_dump(1_123.123);

echo "integer overflow(kapasitas int di PHP) : ";
var_dump(9223372036854775807);
// jika kita membuat number integer yang melebihi nilai di atas ini, maka secara otomatis 
// tipe numbernya akan menjadi Floating Point 
