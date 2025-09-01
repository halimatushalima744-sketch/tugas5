<?php
// Rumus Volume Balok
function volumeBalok($p, $l, $t) {
    return $p * $l * $t;
}

// Contoh penggunaan
$p = 4; $l = 3; $t = 5;
echo "Volume balok dengan p=$p, l=$l, t=$t adalah " . volumeBalok($p, $l, $t);
?>