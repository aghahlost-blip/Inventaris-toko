<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requirePostWithCsrf('profil.php');

$result = updateProfilUser($pdo, (int) $_SESSION['id_user'], $_POST);

$_SESSION[$result['success'] ? 'flash_success' : 'flash_error'] = $result['success']
    ? $result['message']
    : $result['error'];

redirect('profil.php');
