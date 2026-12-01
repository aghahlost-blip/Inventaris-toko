<?php
$pageTitle = 'Edit Pengguna';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$id = (int) ($_GET['id'] ?? 0);
$user = getUserById($pdo, $id);

if (!$user) {
    $_SESSION['flash_error'] = 'Pengguna tidak ditemukan.';
    redirect('admin/users/index.php');
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold mb-0">Edit Pengguna</h1>
            <a href="<?= baseUrl('admin/users/index.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <?php flashMessage(); ?>

        <div class="surface-card p-4" style="max-width:540px;">
            <form method="POST" action="<?= baseUrl('process/users/edit.php') ?>">
                <?= csrfField() ?>
                <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">
                <div class="mb-3">
                    <label for="nama" class="form-label small fw-medium">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           value="<?= htmlspecialchars($user['nama']) ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label small fw-medium">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label small fw-medium">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="nama@contoh.com">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password Baru</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                <div class="mb-4">
                    <label for="role" class="form-label small fw-medium">Role</label>
                    <select id="role" name="role" class="form-select">
                        <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User / Kasir</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary px-4">Perbarui</button>
            </form>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
