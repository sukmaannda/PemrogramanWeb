<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Clear remember me cookies
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/');
}
if (isset($_COOKIE['remember_role'])) {
    setcookie('remember_role', '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Redirect to home page with logout message
header('Location: index.php?logout=success');
exit();
