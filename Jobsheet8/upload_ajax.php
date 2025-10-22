<?php
if (isset($_FILES['files'])) {
    $targetDir = "uploads/";


    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $allowedExtensions = array("jpg", "jpeg", "png", "gif");
    $maxSize = 3 * 1024 * 1024;
    $totalFiles = count($_FILES['files']['name']);
    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = $_FILES['files']['name'][$i];
        $fileTmp = $_FILES['files']['tmp_name'][$i];
        $fileSize = $_FILES['files']['size'][$i];

        $targetFile = $targetDir . basename($fileName);
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));


        if (
            in_array($fileType, $allowedExtensions) && $fileSize <=
            $maxSize
        ) {
            if (move_uploaded_file($fileTmp, $targetFile)) {
                echo "File berhasil diunggah.<br>";
                echo "<img src='$targetFile' width='200' style='height:auto; margin:5px; border:1px solid #ccc;'><br>";
            } else {
                echo "Gagal mengunggah file
<strong>$fileName</strong>.<br>";
            }
        } else {
            echo "File <strong>$fileName</strong> tidak valid atau melebihi ukuran maksimum.<br>";
        }
    }
}
