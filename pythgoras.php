<?php
// Rumus Pythagoras (mencari sisi miring segitiga siku-siku)
function pythagoras($a, $b) {
    return sqrt(($a * $a) + ($b * $b));
}

// Contoh penggunaan
$a = 3; $b = 4;
echo "Sisi miring segitiga siku-siku dengan sisi $a dan $b = " . pythagoras($a, $b);
?>