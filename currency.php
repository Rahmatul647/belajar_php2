<?php
$rate = [
    'usd' => 14367,
    'jpy' => 1192,
    'cny' => 2262,
    'krw' => 11.87,
    'myr' => 3416,
    'sgd' => 10621,
    'gbp' => 19074,
    'eur' => 15891
];

function konversiKeRupiah($jumlah, $mataUang, $rate) {
    if (isset($rate[$mataUang])) {
        $hasil = $jumlah * $rate[$mataUang];
        return number_format($hasil, 0, ',', '.');
    } else {
        return "Mata uang tidak dikenali";
    }
}

echo "8 usd dikonversi menjadi Rp " . konversiKeRupiah(8, 'usd', $rate) . "<br>";
echo "7 jpy dikonversi menjadi Rp " . konversiKeRupiah(7, 'jpy', $rate) . "<br>";
echo "5 eur dikonversi menjadi Rp " . konversiKeRupiah(5, 'eur', $rate) . "<br>";
echo "10 krw dikonversi menjadi Rp " . konversiKeRupiah(10, 'krw', $rate) . "<br>";
?>