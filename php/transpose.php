<?php
// nilai: 3 mahasiswa x 4 mapel
$A = [ [85,70,90,75], [60,80,65,88], [92,78,84,70]];
$AT = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $AT[$k][$b] = $A[$b][$k];
    }
}

// Menampilkan hasil transpose
echo "Hasil Transpose:\n";

foreach ($AT as $baris) {
    echo implode("\t", $baris) . "\n";
}

// Menghitung rata-rata tiap mapel
echo "\nRata-rata tiap Mapel:\n";

$no = 1;

foreach ($AT as $baris) {
    $jumlah = 0;

    foreach ($baris as $nilai) {
        $jumlah += $nilai;
    }

    $rata = $jumlah / 3;

    echo "Mapel " . $no . ": " . $rata . "\n";

    $no++;
}

?>
