<?php

// Soal a
// Deret: 4 6 9 13 18 ? ?

echo "<h3>Deret a</h3>";
$a = 4;
$selisih = 2;

echo "$a ";
for ($i = 1; $i <= 6; $i++) {
    $a += $selisih;
    echo "$a ";
    $selisih++;
}
echo "<br><br>";


// Soal b
// Deret  2 2 3 3 4 ? ? 
echo "<h3>Deret b</h3>";
$angka = 2;
for ($i = 1; $i <= 7; $i++) {
    echo "$angka ";
    if ($i % 2 == 0) { 
        $angka++;
    }
}
echo "<br><br>";


// Soal c
// Deret  1 9 2 10 3 ? ?
echo "<h3>Deret c</h3>";
$a = 1; 
$b = 9; 

for ($i = 1; $i <= 7; $i++) {
    if ($i % 2 == 1) {
        echo "$a ";
        $a++;
    } else {
        echo "$b ";
        $b++;
    }
}
echo "<br><br>";
?>