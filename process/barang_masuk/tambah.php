<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$fallback = $isAdmin ? 'admin/barang_masuk/tambah.php' : 'user/barang_masuk.php';
requirePostWithCsrf($fallback);

$result = tambahBarangMasuk($pdo, $_POST, (int) $_SESSION['id_user']);

$_SESSION[$result['success'] ? 'flash_success' : 'flash_error'] = $result['success']
    ? $result['message']
    : $result['error'];

if (!$result['success']) {
    redirect($fallback);
}

redirect($isAdmin ? 'admin/barang_masuk/index.php' : 'user/barang_masuk.php');
