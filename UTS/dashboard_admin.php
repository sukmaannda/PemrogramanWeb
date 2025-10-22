<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['menu_image'])) {
    $targetDir = "uploads/";

    // Create uploads directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["menu_image"]["name"]);
    $targetFile = $targetDir . time() . '_' . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is actual image
    $check = getimagesize($_FILES["menu_image"]["tmp_name"]);
    if ($check !== false) {
        // Check file size (max 5MB)
        if ($_FILES["menu_image"]["size"] > 5000000) {
            header('Location: dashboard_admin.php?upload=error&msg=file_too_large');
            exit();
        }
        // Allow certain file formats
        elseif ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            header('Location: dashboard_admin.php?upload=error&msg=invalid_format');
            exit();
        }
        // Upload file
        else {
            if (move_uploaded_file($_FILES["menu_image"]["tmp_name"], $targetFile)) {
                header('Location: dashboard_admin.php?upload=success&file=' . urlencode($fileName));
                exit();
            } else {
                header('Location: dashboard_admin.php?upload=error&msg=upload_failed');
                exit();
            }
        }
    } else {
        header('Location: dashboard_admin.php?upload=error&msg=not_image');
        exit();
    }
}

// Handle messages from redirect
$uploadMessage = '';
$uploadError = '';

if (isset($_GET['upload'])) {
    if ($_GET['upload'] == 'success' && isset($_GET['file'])) {
        $uploadMessage = "File " . htmlspecialchars($_GET['file']) . " berhasil diupload!";
    } elseif ($_GET['upload'] == 'error') {
        switch ($_GET['msg']) {
            case 'file_too_large':
                $uploadError = "File terlalu besar. Maksimal 5MB.";
                break;
            case 'invalid_format':
                $uploadError = "Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
                break;
            case 'upload_failed':
                $uploadError = "Terjadi kesalahan saat mengupload file.";
                break;
            case 'not_image':
                $uploadError = "File bukan gambar yang valid.";
                break;
            default:
                $uploadError = "Terjadi kesalahan.";
        }
    }
}

// Get uploaded images
$uploadedImages = [];
if (file_exists("uploads/")) {
    $files = scandir("uploads/");
    foreach ($files as $file) {
        if ($file != "." && $file != ".." && preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
            $uploadedImages[] = [
                'name' => $file,
                'path' => "uploads/" . $file,
                'date' => date("d/m/Y", filemtime("uploads/" . $file))
            ];
        }
    }
    // Sort by date (newest first)
    usort($uploadedImages, function ($a, $b) {
        return filemtime($b['path']) - filemtime($a['path']);
    });
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sakura Sushi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-fish"></i> Sukma Sushi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard_admin.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Admin Dashboard -->
    <div class="container">
        <div class="dashboard-card">
            <div class="user-info">
                <h3><i class="fas fa-user-shield"></i> Admin Dashboard</h3>
                <p class="mb-0">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            </div>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-center p-3 stat-card">
                        <h4 class="text-primary"><i class="fas fa-users"></i></h4>
                        <h2>156</h2>
                        <p class="text-muted mb-0">Total Users</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3 stat-card">
                        <h4 class="text-success"><i class="fas fa-utensils"></i></h4>
                        <h2>42</h2>
                        <p class="text-muted mb-0">Menu Items</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3 stat-card">
                        <h4 class="text-warning"><i class="fas fa-images"></i></h4>
                        <h2><?php echo count($uploadedImages); ?></h2>
                        <p class="text-muted mb-0">Uploaded Images</p>
                    </div>
                </div>
            </div>

            <!-- Upload Form -->
            <h4 class="mb-3"><i class="fas fa-upload"></i> Upload Gambar Menu</h4>

            <?php if ($uploadMessage): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> <?php echo $uploadMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($uploadError): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $uploadError; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="upload-area text-center">
                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                    <p>Pilih gambar untuk diupload</p>
                    <input type="file" class="form-control" name="menu_image" accept="image/*" required>
                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="fas fa-upload"></i> Upload Gambar
                    </button>
                </div>
            </form>

            <!-- Uploaded Images Gallery -->
            <?php if (count($uploadedImages) > 0): ?>
                <h5 class="mt-4 mb-3"><i class="fas fa-images"></i> Gambar yang Diupload:</h5>
                <div class="row">
                    <?php foreach ($uploadedImages as $image): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <img src="<?php echo $image['path']; ?>" class="card-img-top" style="height:200px;object-fit:cover;">
                                <div class="card-body">
                                    <?php
                                    // Remove timestamp and extension from display name
                                    $displayName = preg_replace('/^\d+_/', '', $image['name']); // Remove timestamp
                                    $displayName = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '', $displayName); // Remove extension
                                    ?>
                                    <p class="card-text mb-1"><strong><?php echo htmlspecialchars($displayName); ?></strong></p>
                                    <small class="text-muted"><?php echo $image['date']; ?></small><br>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle"></i> Belum ada gambar yang diupload.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-0">&copy; 2025 Sukma Sushi Restaurant. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function confirmDelete(fileName) {
            if (confirm('Yakin ingin menghapus gambar "' + fileName + '"?')) {
                window.location.href = 'delete_image.php?file=' + encodeURIComponent(fileName);
            }
        }
    </script>
</body>

</html>