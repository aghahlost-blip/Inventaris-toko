<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$id = (int) ($_POST['id_user'] ?? 0);
requirePostWithCsrf($id > 0 ? 'admin/users/edit.php?id=' . $id : 'admin/users/index.php');

$result = editUser($pdo, $_POST);

if (!$result['success']) {
    $_SESSION['flash_error'] = $result['error'];
    redirect($id > 0 ? 'admin/users/edit.php?id=' . $id : 'admin/users/index.php');
}

$_SESSION['flash_success'] = $result['message'];
redirect('admin/users/index.php');
