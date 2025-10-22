<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: dashboard_admin.php');
    } else {
        header('Location: dashboard_member.php');
    }
    exit();
}

// User database (dalam praktik nyata, gunakan database)
$users = [
    'admin' => ['password' => 'admin123', 'role' => 'admin'],
    'member' => ['password' => 'member123', 'role' => 'member']
];

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Validation
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    }
    // Check credentials
    elseif (isset($users[$username]) && $users[$username]['password'] === $password) {
        // Set session
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];

        // Set cookie for "Remember Me"
        if ($remember) {
            setcookie('remember_user', $username, time() + (86400 * 7), '/'); // 7 days
            setcookie('remember_role', $users[$username]['role'], time() + (86400 * 7), '/');
        }

        $success = 'Login berhasil! Mengalihkan...';

        // Redirect based on role
        if ($users[$username]['role'] == 'admin') {
            header('refresh:1;url=dashboard_admin.php');
        } else {
            header('refresh:1;url=dashboard_member.php');
        }
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}

// Check for remembered login
if (!isset($_SESSION['username']) && isset($_COOKIE['remember_user']) && isset($_COOKIE['remember_role'])) {
    $_SESSION['username'] = $_COOKIE['remember_user'];
    $_SESSION['role'] = $_COOKIE['remember_role'];

    if ($_SESSION['role'] == 'admin') {
        header('Location: dashboard_admin.php');
    } else {
        header('Location: dashboard_member.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sukma Sushi</title>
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
                        <a class="nav-link active" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <div class="container">
        <div class="login-card">
            <h2 class="text-center mb-4"><i class="fas fa-user-circle"></i> Login</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Ingat Saya</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="mt-4 p-3 bg-light rounded">
                <p class="mb-2"><strong>Demo Accounts:</strong></p>
                <p class="mb-1"><i class="fas fa-user-shield"></i> Admin: <code>admin / admin123</code></p>
                <p class="mb-0"><i class="fas fa-user"></i> Member: <code>member / member123</code></p>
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
</body>

</html>