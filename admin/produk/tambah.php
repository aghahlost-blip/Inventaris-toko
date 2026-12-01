<?php
$pageTitle = 'Tambah Produk';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$kategori = getAllKategori($pdo);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold mb-0">Tambah Produk</h1>
            <a href="<?= baseUrl('admin/produk/index.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <?php flashMessage(); ?>

        <div class="surface-card p-4" style="max-width:680px;">
            <?php if (!$kategori): ?>
                <div class="alert alert-warning mb-0">
                    Tambahkan kategori terlebih dahulu sebelum menambah produk.
                    <a href="<?= baseUrl('admin/kategori/tambah.php') ?>" class="alert-link">Tambah kategori</a>
                </div>
            <?php else: ?>
            <form method="POST" action="<?= baseUrl('process/produk/tambah.php') ?>" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="id_kategori" class="form-label small fw-medium">Kategori</label>
                        <select id="id_kategori" name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="kode_produk" class="form-label small fw-medium">Kode Produk <span class="text-muted fw-normal">(Opsional, unik)</span></label>
                        <input type="text" id="kode_produk" name="kode_produk" class="form-control" maxlength="30" placeholder="Contoh: BR-002">
                    </div>
                    <div class="col-12">
                        <label for="nama_produk" class="form-label small fw-medium">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="form-control" maxlength="150" required>
                    </div>
                    <div class="col-md-4">
                        <label for="harga_beli" class="form-label small fw-medium">Harga Beli (Rp)</label>
                        <input type="number" id="harga_beli" name="harga_beli" class="form-control" min="1" step="1" required>
                    </div>
                    <div class="col-md-4">
                        <label for="harga_jual" class="form-label small fw-medium">Harga Jual (Rp)</label>
                        <input type="number" id="harga_jual" name="harga_jual" class="form-control" min="1" step="1" required>
                    </div>
                    <div class="col-md-4">
                        <label for="stok" class="form-label small fw-medium">Stok Awal</label>
                        <input type="number" id="stok" name="stok" class="form-control" min="0" step="1" value="0" required>
                    </div>
                    <div class="col-12">
                        <div id="marginInfo" class="small text-muted"></div>
                    </div>
                    <div class="col-12">
                        <label for="gambar" class="form-label small fw-medium">Gambar Produk <span class="text-muted fw-normal">(Opsional)</span></label>
                        <div class="mb-2">
                            <img id="gambarPreview" src="" alt="Preview Gambar" class="produk-preview d-none">
                        </div>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <div id="gambarClientError" class="text-danger small mt-1 d-none"></div>
                        <div class="form-text">Format: JPG, PNG, GIF, atau WEBP. Maksimal 2 MB.</div>
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label small fw-medium">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" maxlength="500" placeholder="Keterangan singkat produk..."></textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Simpan Produk</button>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
