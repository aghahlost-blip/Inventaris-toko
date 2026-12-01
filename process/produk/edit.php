<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$id = (int) ($_POST['id_produk'] ?? 0);
requirePostWithCsrf($id > 0 ? 'admin/produk/edit.php?id=' . $id : 'admin/produk/index.php');

$result = editProduk($pdo, $_POST, $_FILES['gambar'] ?? []);

if (!$result['success']) {
    $_SESSION['flash_error'] = $result['error'];
    redirect($id > 0 ? 'admin/produk/edit.php?id=' . $id : 'admin/produk/index.php');
}

$_SESSION['flash_success'] = $result['message'];
redirect('admin/produk/index.php');
