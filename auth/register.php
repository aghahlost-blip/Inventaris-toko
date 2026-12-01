<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['id_user'])) {
    header('Location: ' . getLoginRedirectUrl($_SESSION['role']));
    exit;
}

require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $result = registerUser($pdo, $_POST);

        if ($result['success']) {
            $_SESSION['flash_success'] = $result['message'];
            redirect('auth/login.php');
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
    <title>Daftar Akun - <?= htmlspecialchars(APP_NAME) ?></title>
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
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Daftar Akun Baru</h1>
                <p class="text-secondary small mb-0">Buat akun staf/kasir untuk mengakses sistem inventaris</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="nama" class="form-label small fw-medium">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                           placeholder="Minimal 3 karakter" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label small fw-medium">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="Huruf, angka, atau garis bawah" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label small fw-medium">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="nama@contoh.com">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Minimal 6 karakter" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label small fw-medium">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                           placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-medium mt-1">Daftar</button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="small text-secondary mb-2">
                    Sudah punya akun? <a href="<?= baseUrl('auth/login.php') ?>" class="fw-medium text-decoration-none">Masuk di sini</a>
                </p>
                <a href="<?= baseUrl('index.php') ?>" class="small text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>
</html>
