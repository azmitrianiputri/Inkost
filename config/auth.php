<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!ob_get_level()) {
    ob_start();
}

function cek_akses(array $allowedRoles): void
{
    $role = $_SESSION['role'] ?? '';
    $userId = $_SESSION['user_id'] ?? null;

    // 1. Belum login -> balik ke login.php
    if (empty($userId) || empty($role)) {
        header('Location: /auth/login.php');
        exit;
    }

    // 2. Sudah login, tapi role tidak sesuai halaman -> lempar ke dashboard sesuai role-nya
    if (!in_array($role, $allowedRoles, true)) {
        if ($role === 'admin') {
            header('Location: /index.php');
            exit;
        }
        if ($role === 'penyewa') {
            header('Location: /user/dashboard.php');
            exit;
        }

        header('Location: /auth/login.php');
        exit;
    }
}