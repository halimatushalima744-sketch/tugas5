<?php
// Rumus Luas Lingkaran
function luasLingkaran($jari2) {
    return pi() * $jari2 * $jari2;
}

// Contoh penggunaan
$jari2 = 7;
echo "Luas lingkaran dengan jari-jari $jari2 = " . luasLingkaran($jari2);
?>