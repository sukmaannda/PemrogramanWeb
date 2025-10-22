<?php
session_start();
// simple user store (contoh). Password disimpan sebagai hash.
$USERS = [
    'admin' => [
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ],
    'member' => [
        'password' => password_hash('member123', PASSWORD_DEFAULT),
        'role' => 'member'
    ]
];


function is_logged_in()
{
    return isset($_SESSION['username']) && isset($_SESSION['role']);
}


function require_role($role)
{
    if (!is_logged_in() || $_SESSION['role'] !== $role) {
        header('Location: index.php');
        exit;
    }
}


function safe_filename($name)
{
    // remove anything but letters, numbers, dots, dashes and underscores
    return preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
}
