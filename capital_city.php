<?php
$negaraAsia = [
    "Indonesia" => "Jakarta",
    "India" => "New Delhi",
    "Jepang" => "Tokyo",
    "Cina" => "Beijing",
    "Malaysia" => "Kuala Lumpur",
    "Filipina" => "Manila",
    "KoreaUtara" => "Pyongyang",
    "KoreaSelatan" => "Seoul",
    "Iran" => "Teheran",
    "Irak" => "Baghdad",
    "Vietnam" => "Hanoi",
    "Thailand" => "Bangkok"
];

$no = 1;
foreach ($negaraAsia as $negara => $ibukota) {
    echo "$no. $negara ibukotanya $ibukota<br>";
    $no++;
}
?>
