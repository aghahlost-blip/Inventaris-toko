<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();
requirePostWithCsrf('admin/produk/tambah.php');

$result = tambahProduk($pdo, $_POST, $_FILES['gambar'] ?? []);

if (!$result['success']) {
    $_SESSION['flash_error'] = $result['error'];
    redirect('admin/produk/tambah.php');
}

$_SESSION['flash_success'] = $result['message'];
redirect('admin/produk/index.php');
