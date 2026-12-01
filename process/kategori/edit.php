<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$id = (int) ($_POST['id_kategori'] ?? 0);
requirePostWithCsrf($id > 0 ? 'admin/kategori/edit.php?id=' . $id : 'admin/kategori/index.php');

$result = editKategori($pdo, $_POST);

if (!$result['success']) {
    $_SESSION['flash_error'] = $result['error'];
    redirect($id > 0 ? 'admin/kategori/edit.php?id=' . $id : 'admin/kategori/index.php');
}

$_SESSION['flash_success'] = $result['message'];
redirect('admin/kategori/index.php');
