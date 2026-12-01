<?php
$pageTitle = 'Profil & Ganti Password';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/auth/cek_login.php';
require_once __DIR__ . '/includes/functions.php';

$user = getUserById($pdo, (int) $_SESSION['id_user']);
if (!$user) {
    redirect('auth/logout.php');
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Profil Saya</h1>
                <p class="text-secondary small mb-0">Perbarui informasi akun dan ubah password Anda secara mandiri.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="surface-card p-4 text-center">
                    <div class="user-avatar mx-auto mb-3" style="width:68px;height:68px;font-size:1.65rem;">
                        <?= strtoupper(mb_substr($user['nama'], 0, 1)) ?>
                    </div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['nama']) ?></h5>
                    <p class="text-secondary small mb-2">@<?= htmlspecialchars($user['username']) ?></p>
                    <span class="badge <?= $user['role'] === 'admin' ? 'badge-soft-teal' : 'badge-soft-gray' ?> px-3 py-2">
                        <?= $user['role'] === 'admin' ? 'Administrator' : 'User / Kasir' ?>
                    </span>
                    <hr class="my-3">
                    <div class="text-start small text-secondary">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Email</span>
                            <span class="text-dark fw-medium"><?= htmlspecialchars($user['email'] ?: '-') ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Terdaftar</span>
                            <span class="text-dark fw-medium"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="surface-card p-4">
                    <form method="POST" action="<?= baseUrl('process/profil/update.php') ?>">
                        <?= csrfField() ?>
                        <h6 class="fw-semibold mb-3">Informasi Akun</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nama" class="form-label small fw-medium">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" class="form-control"
                                       value="<?= htmlspecialchars($user['nama']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Username</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                                <div class="form-text">Username tidak dapat diubah mandiri.</div>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label small fw-medium">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="nama@contoh.com">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-semibold mb-1">Ganti Password</h6>
                        <p class="text-secondary small mb-3">Kosongkan kolom di bawah jika tidak ingin mengubah password.</p>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="password_lama" class="form-label small fw-medium">Password Lama</label>
                                <input type="password" id="password_lama" name="password_lama" class="form-control" autocomplete="current-password">
                            </div>
                            <div class="col-md-6">
                                <label for="password_baru" class="form-label small fw-medium">Password Baru</label>
                                <input type="password" id="password_baru" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" autocomplete="new-password">
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label small fw-medium">Konfirmasi Password Baru</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
