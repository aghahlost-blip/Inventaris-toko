<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user'])) {
    redirect('auth/login.php');
}

function requireAdmin(): void
{
    if (($_SESSION['role'] ?? '') !== 'admin') {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman tersebut.';
        redirect('user/index.php');
    }
}
