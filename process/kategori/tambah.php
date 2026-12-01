<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();
requirePostWithCsrf('admin/kategori/tambah.php');

$result = tambahKategori($pdo, $_POST);

if (!$result['success']) {
    $_SESSION['flash_error'] = $result['error'];
    redirect('admin/kategori/tambah.php');
}

$_SESSION['flash_success'] = $result['message'];
redirect('admin/kategori/index.php');
