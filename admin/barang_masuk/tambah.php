<?php
$pageTitle = 'Catat Barang Masuk';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$produk       = getProdukUntukTransaksi($pdo);
$preselected  = (int) ($_GET['produk'] ?? 0);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold mb-0">Catat Barang Masuk</h1>
            <a href="<?= baseUrl('admin/barang_masuk/index.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <?php flashMessage(); ?>

        <div class="surface-card p-4" style="max-width:560px;">
            <?php if (!$produk): ?>
                <div class="alert alert-warning mb-0">Tambahkan produk terlebih dahulu sebelum mencatat transaksi.</div>
            <?php else: ?>
            <form method="POST" action="<?= baseUrl('process/barang_masuk/tambah.php') ?>">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="id_produk" class="form-label small fw-medium">Produk</label>
                    <select id="id_produk" name="id_produk" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($produk as $p): ?>
                        <option value="<?= $p['id_produk'] ?>" <?= $preselected === (int)$p['id_produk'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nama_produk']) ?>
                            <?= !empty($p['kode_produk']) ? '[' . htmlspecialchars($p['kode_produk']) . ']' : '' ?>
                            (Stok: <?= $p['stok'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tanggal_masuk" class="form-label small fw-medium">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control"
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jumlah_masuk" class="form-label small fw-medium">Jumlah Masuk</label>
                        <input type="number" id="jumlah_masuk" name="jumlah_masuk" class="form-control" min="1" step="1" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="keterangan" class="form-label small fw-medium">Keterangan / Supplier <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" id="keterangan" name="keterangan" class="form-control" maxlength="255"
                           placeholder="Contoh: Restok dari Supplier PT Maju / No. Nota #012">
                </div>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Transaksi
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
