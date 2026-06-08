<?php

// true jika $a sama dengan $b setelah dilakukan konversi tipe data (meskipun tipe datanya tidak sama)
var_dump("10" == 10);
// true jika $a sama dengan $b dan memiliki tipe data yang sama
var_dump("10" === "10");
// true jika $a tidak sama dengan $b setelah dilakukan konversi tipe data
var_dump("10" != 15);
// true jika $a tidak sama dengan $b setelah dilakukan konversi tipe data
var_dump(70 <> "80");
// true jika $a tidak sama dengan $b atau tidak sama tipe data
var_dump(100 !== "200");
// true jika $a kurang dari $b
var_dump(10 < 30);
// true jika $a kurang dari atau sama dengan $b
var_dump(500 <= 550);
// true jika $a lebih dari $b
var_dump(60 > 45);
// true jika $a lebih dari atau sama dengan
var_dump(10 >= 9);