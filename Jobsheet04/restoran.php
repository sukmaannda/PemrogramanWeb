<?php

$total_kursi = 45;
$kursi_terisi = 28;

$kursi_kosong = $total_kursi - $kursi_terisi;

$persentase_kosong = ($kursi_kosong / $total_kursi) * 100;

echo "Total kursi di restoran: " . $total_kursi . " kursi. <br>";
echo "Kursi yang terisi: " . $kursi_terisi . " kursi. <br>";
echo "Jumlah kursi yang masih kosong: " . $kursi_kosong . " kursi. <br>";
echo "Persentase kursi yang kosong: " . $persentase_kosong . "%.";
?>