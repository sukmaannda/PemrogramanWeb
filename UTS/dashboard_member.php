<?php
session_start();

// Check if user is logged in and is member
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'member') {
    header('Location: login.php');
    exit();
}

// Menu data
$menuItems = [
    [
        'name' => 'Salmon Sushi',
        'description' => 'Fresh salmon dengan nori premium',
        'price' => 45000,
        'badge' => 'Best Seller',
        'badge_color' => 'success',
        'icon' => 'fish',
        'gradient' => 'linear-gradient(135deg,#ff6b6b,#ee5a6f)'
    ],
    [
        'name' => 'Tobiko Sushi',
        'description' => 'Telur ikan dengan rasa unik',
        'price' => 38000,
        'badge' => 'New',
        'badge_color' => 'info',
        'icon' => 'drumstick-bite',
        'gradient' => 'linear-gradient(135deg,#f093fb,#f5576c)'
    ],
    [
        'name' => 'Inari Sushi',
        'description' => 'Tahu goreng isi nasi sushi',
        'price' => 42000,
        'badge' => 'Popular',
        'badge_color' => 'warning',
        'icon' => 'leaf',
        'gradient' => 'linear-gradient(135deg,#4facfe,#00f2fe)'
    ],
    [
        'name' => 'Ebi Tempura',
        'description' => 'Udang tempura dengan saus teriyaki',
        'price' => 48000,
        'badge' => 'Hot',
        'badge_color' => 'danger',
        'icon' => 'shrimp',
        'gradient' => 'linear-gradient(135deg,#fa709a,#fee140)'
    ],
    [
        'name' => 'Dragon Roll',
        'description' => 'Unagi dengan avocado topping',
        'price' => 55000,
        'badge' => 'Premium',
        'badge_color' => 'dark',
        'icon' => 'dragon',
        'gradient' => 'linear-gradient(135deg,#667eea,#764ba2)'
    ],
    [
        'name' => 'Spicy Tuna Sushi Rolls',
        'description' => 'Tuna pedas dengan saus spesial',
        'price' => 40000,
        'badge' => 'Spicy',
        'badge_color' => 'danger',
        'icon' => 'fire',
        'gradient' => 'linear-gradient(135deg,#f83600,#f9d423)'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Sukma Sushi</title>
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
                        <a class="nav-link active" href="dashboard_member.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Member Dashboard -->
    <div class="container">
        <div class="dashboard-card">
            <div class="user-info">
                <h3><i class="fas fa-user"></i> Member Dashboard</h3>
                <p class="mb-0">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            </div>

            <!-- Member Stats -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-center p-3 stat-card">
                        <h4 class="text-primary"><i class="fas fa-shopping-cart"></i></h4>
                        <h2>12</h2>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3 stat-card">
                        <h4 class="text-success"><i class="fas fa-star"></i></h4>
                        <h2>350</h2>
                        <p class="text-muted mb-0">Points</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3 stat-card">
                        <h4 class="text-warning"><i class="fas fa-trophy"></i></h4>
                        <h2>Gold</h2>
                        <p class="text-muted mb-0">Member Status</p>
                    </div>
                </div>
            </div>

            <h4 class="mb-3"><i class="fas fa-book-open"></i> Menu Sushi Kami</h4>

            <?php foreach ($menuItems as $menu): ?>
                <div class="menu-item">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <div style="width:100px;height:100px;background:<?php echo $menu['gradient']; ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-<?php echo $menu['icon']; ?> fa-3x text-white"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5><?php echo $menu['name']; ?></h5>
                            <p class="text-muted mb-0"><?php echo $menu['description']; ?></p>
                            <span class="badge bg-<?php echo $menu['badge_color']; ?> mt-2"><?php echo $menu['badge']; ?></span>
                        </div>
                        <div class="col-md-3 text-end">
                            <h4 class="text-primary">Rp <?php echo number_format($menu['price'], 0, ',', '.'); ?></h4>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-shopping-cart"></i> Pesan
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Galeri Gambar dari Admin -->
            <?php
            // Get uploaded images from admin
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

            <?php if (count($uploadedImages) > 0): ?>
                <h4 class="mb-3 mt-5"><i class="fas fa-images"></i> Galeri Menu</h4>
                <div class="row">
                    <?php foreach ($uploadedImages as $image): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card gallery-card">
                                <img src="<?php echo $image['path']; ?>" class="card-img-top" style="height:250px;object-fit:cover;cursor:pointer;" onclick="viewImage('<?php echo $image['path']; ?>')">
                                <div class="card-body">
                                    <?php
                                    // Remove timestamp and extension from display name
                                    $displayName = preg_replace('/^\d+_/', '', $image['name']);
                                    $displayName = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '', $displayName);
                                    ?>
                                    <h6 class="card-title mb-1"><?php echo htmlspecialchars($displayName); ?></h6>
                                    <small class="text-muted"><i class="far fa-calendar"></i> <?php echo $image['date']; ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle"></i> Belum ada menu yang ditampilkan.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal untuk melihat gambar full -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" style="max-height:70vh;">
                </div>
            </div>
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
        function viewImage(imagePath) {
            $('#modalImage').attr('src', imagePath);
            var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }
    </script>
</body>

</html>