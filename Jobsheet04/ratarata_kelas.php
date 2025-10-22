<?php
$siswa = [
    ["Alice", 85],
    ["Bob", 92],
    ["Charlie", 78],
    ["David", 64],
    ["Eva", 90]
];

$total = 0;
foreach ($siswa as $data) {
    $total += $data[1];
}

$rataRata = $total / count($siswa);

echo "Rata-rata kelas: $rataRata <br><br>";
echo "Daftar siswa dengan nilai di atas rata-rata:<br>";

foreach ($siswa as $data) {
    if ($data[1] > $rataRata) {
        echo "Nama: {$data[0]}, Nilai: {$data[1]} <br>";
    }
}
?>