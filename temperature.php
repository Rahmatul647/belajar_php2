<?php
$suhuUdara = [29,35,38,31,34,36,39,33,34,40,35,32,37,34,31,36,33,39,30,33,41];

$total = array_sum($suhuUdara);
$jumlah = count($suhuUdara);
$rataRata = $total / $jumlah;

sort($suhuUdara); 
$terendah = array_slice($suhuUdara, 0, 5);

rsort($suhuUdara); 
$tertinggi = array_slice($suhuUdara, 0, 5);

echo "Rata-rata suhu adalah " . round($rataRata, 1) . "<br>";
echo "5 suhu paling rendah adalah " . implode(",", $terendah) . "<br>";
echo "5 suhu paling tinggi adalah " . implode(",", $tertinggi) . "<br>";
?>