<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['id_user'])) {
    header('Location: ' . getLoginRedirectUrl($_SESSION['role']));
    exit;
}

require_once __DIR__ . '/../config/database.php';

$error   = '';
$success = '';

if (!empty($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $result = loginUser($pdo, $_POST['username'] ?? '', $_POST['password'] ?? '');

        if ($result['success']) {
            header('Location: ' . getLoginRedirectUrl($result['role']));
            exit;
        }

        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetUrl('css/style.css') ?>">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="text-center mb-4">
                <div class="brand-icon mx-auto mb-2" style="width:44px;height:44px;font-size:1.25rem;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <h1 class="h4 fw-bold mb-1"><?= htmlspecialchars(APP_NAME) ?></h1>
                <p class="text-secondary small mb-0">Masuk ke akun Anda untuk mengelola persediaan</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success py-2 small"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="username" class="form-label small fw-medium">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="Masukkan username" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-medium mt-1">
                    Masuk
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="small text-secondary mb-2">
                    Belum punya akun? <a href="<?= baseUrl('auth/register.php') ?>" class="fw-medium text-decoration-none">Daftar di sini</a>
                </p>
                <a href="<?= baseUrl('index.php') ?>" class="small text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>
</html>
