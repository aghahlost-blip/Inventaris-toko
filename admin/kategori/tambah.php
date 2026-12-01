<?php
$pageTitle = 'Tambah Kategori';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
requireAdmin();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold mb-0">Tambah Kategori</h1>
            <a href="<?= baseUrl('admin/kategori/index.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <?php flashMessage(); ?>

        <div class="surface-card p-4" style="max-width:520px;">
            <form method="POST" action="<?= baseUrl('process/kategori/tambah.php') ?>">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="nama_kategori" class="form-label small fw-medium">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" class="form-control"
                           placeholder="Contoh: Makanan, Minuman, ATK" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
            </form>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
