<?php
$M = [[1,2,3], [4,5,6], [7,8,9]];

// 3 diagonal turun ke kanan
$pos = $M[0][0]*$M[1][1]*$M[2][2]
     + $M[0][1]*$M[1][2]*$M[2][0]
     + $M[0][2]*$M[1][0]*$M[2][1];
// 3 diagonal turun ke kiri
$neg = $M[0][2]*$M[1][1]*$M[2][0]
     + $M[0][0]*$M[1][2]*$M[2][1]
     + $M[0][1]*$M[1][0]*$M[2][2];

$D = $pos - $neg;
echo "Positif = $pos, Negatif = $neg\n";
echo "Determinan = $D\n";
echo ($D != 0) ? "Jawaban tunggal\n" : "Tidak ada jawaban tunggal\n";
