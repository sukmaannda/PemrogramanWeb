<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sukma Sushi - Restoran Sushi Terbaik</title>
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
                    <?php if (!isset($_SESSION['username'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $_SESSION['role'] == 'admin' ? 'dashboard_admin.php' : 'dashboard_member.php'; ?>">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1><i class="fas fa-star"></i> Selamat Datang di Sukma Sushi</h1>
            <p class="lead">Nikmati Kelezatan Sushi Autentik Jepang</p>
            <?php if (!isset($_SESSION['username'])): ?>
                <a href="login.php" class="btn btn-primary btn-lg mt-3">
                    <i class="fas fa-sign-in-alt"></i> Login Sekarang
                </a>
            <?php else: ?>
                <a href="<?php echo $_SESSION['role'] == 'admin' ? 'dashboard_admin.php' : 'dashboard_member.php'; ?>" class="btn btn-primary btn-lg mt-3">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- About Section -->
    <div class="container my-5">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-box">
                    <i class="fas fa-fish fa-4x text-primary mb-3"></i>
                    <h4>Fresh Ingredients</h4>
                    <p>Kami menggunakan bahan-bahan segar langsung dari pasar ikan setiap hari</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-box">
                    <i class="fas fa-users fa-4x text-primary mb-3"></i>
                    <h4>Expert Chefs</h4>
                    <p>Chef berpengalaman dengan sertifikasi internasional dari Jepang</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-box">
                    <i class="fas fa-heart fa-4x text-primary mb-3"></i>
                    <h4>Made with Love</h4>
                    <p>Setiap hidangan dibuat dengan penuh perhatian dan cinta</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-0">&copy; 2025 Sukma Sushi Restaurant. All rights reserved.</p>
            <p class="mt-2">
                <i class="fas fa-map-marker-alt"></i> Malang, Indonesia |
                <i class="fas fa-phone"></i> +62 812-3456-7890
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>