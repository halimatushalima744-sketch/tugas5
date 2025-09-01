<?php
// Rumus Keliling Segitiga
function kelilingSegitiga($a, $b, $c) {
    return $a + $b + $c;
}

// Contoh penggunaan
$a = 3; $b = 4; $c = 5;
echo "Keliling segitiga dengan sisi $a, $b, $c = " . kelilingSegitiga($a, $b, $c);
?>