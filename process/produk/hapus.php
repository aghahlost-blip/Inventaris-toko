<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();
requirePostWithCsrf('admin/produk/index.php');

$id = (int) ($_POST['id'] ?? 0);
$result = hapusProduk($pdo, $id);

$_SESSION[$result['success'] ? 'flash_success' : 'flash_error'] = $result['success']
    ? $result['message']
    : $result['error'];

redirect('admin/produk/index.php');
