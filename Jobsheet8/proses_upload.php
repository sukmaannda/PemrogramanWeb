<?php

// Folder penyimpanan file gambar
$targetDirectory = "uploads_images/";

// Buat folder jika belum ada
if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

// Ekstensi gambar yang diperbolehkan
$allowedExtensions = array("jpg", "jpeg", "png", "gif");

// Maksimum ukuran file (dalam byte), misalnya 2 MB
$maxSize = 2 * 1024 * 1024;

if ($_FILES['files']['name'][0]) {
    $totalFiles = count($_FILES['files']['name']);

    // Loop untuk setiap file yang diunggah
    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = $_FILES['files']['name'][$i];
        $fileTmp = $_FILES['files']['tmp_name'][$i];
        $fileSize = $_FILES['files']['size'][$i];

        // Ambil ekstensi file
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $targetFile = $targetDirectory . $fileName;

        // Validasi tipe file dan ukuran file
        if (in_array($fileExt, $allowedExtensions) && $fileSize <= $maxSize) {
            if (move_uploaded_file($fileTmp, $targetFile)) {
                echo "Gambar <b>$fileName</b> berhasil diunggah.<br>";
            } else {
                echo "Gagal mengunggah gambar <b>$fileName</b>.<br>";
            }
        } else {
            echo "File <b>$fileName</b> tidak valid atau melebihi 2 MB.<br>";
        }
    }
} else {
    echo "Tidak ada file gambar yang diunggah.";
}
?>
