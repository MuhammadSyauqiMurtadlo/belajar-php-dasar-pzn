<?php

// kalau kita tidak menggunakan goto, maka yang akan muncul "Hello World & Hello A". tapi kalau kita menggunakan goto
// dan memberikan label (a), maka program akan langsung loncat ke label a (Hello A). artinya Hello World akan di loncat i

// GoTo sederhana:
goto a;
echo "Hello World" . PHP_EOL;

a:
echo "Hello A" . PHP_EOL;

// GoTo operator di For Lopp:
$counter = 1;
while (true) {
    echo "ini adalah While Loop ke-$counter" . PHP_EOL;
    $counter++;

    if ($counter > 10) {
        goto end;
    }
}

end:
echo "End Loop";
