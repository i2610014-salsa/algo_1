<?php
// nilai: 4 mahasiswa x 3 komponen
$nilai = [[80,70,90], [60,75,65], [90,85,95], [70,60,80]];
$bobot = [[20], [30], [50]];   // 3 x 1 (persen)
$C = [];

for ($i = 0; $i < 4; $i++) {
    $C[$i][0] = 0;
    for ($k = 0; $k < 3; $k++) {
        $C[$i][0] += $nilai[$i][$k] * $bobot[$k][0];
    }
    $akhir = $C[$i][0] / 100;
    echo "Mahasiswa " . ($i + 1) . ": $akhir\n";
}
