<?php
// penjualan 3 produk x 4 minggu
$A = [[15,20,18,25], [12,14,10,16], [30,28,35,32]];
$B = [[10,12,13,15], [8,9,7,11], [20,18,22,25]];
$C = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $C[$b][$k] = $A[$b][$k] - $B[$b][$k];
    }
}

//Menampilkan hasil selisih penjualan
echo "Hasil Selisih Penjualan:\n";

foreach ($C as $baris) {
    echo implode("\t", $baris) . "\n";
}
