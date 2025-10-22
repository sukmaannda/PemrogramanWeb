<?php

$nilaiSiswa = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];

sort($nilaiSiswa);

$nilaiTengah = array_slice($nilaiSiswa, 2, count($nilaiSiswa) - 4);

$totalNilai = array_sum($nilaiTengah);

$rataRata = $totalNilai / count($nilaiTengah);

echo "Daftar nilai setelah diurutkan: " . implode(", ", $nilaiSiswa) . "<br>";
echo "Nilai yang digunakan (setelah buang 2 tertinggi & 2 terendah): " . implode(", ", $nilaiTengah) . "<br>";
echo "Total nilai: $totalNilai <br>";
echo "Rata-rata: $rataRata <br>";
