<?php
$pageTitle = 'Edit Produk';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$id = (int) ($_GET['id'] ?? 0);
$produk = getProdukById($pdo, $id);

if (!$produk) {
    $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
    redirect('admin/produk/index.php');
}

$kategori = getAllKategori($pdo);
$currentImg = produkImageUrl($produk['path'] ?? null);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold mb-0">Edit Produk</h1>
            <a href="<?= baseUrl('admin/produk/index.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <?php flashMessage(); ?>

        <div class="surface-card p-4" style="max-width:680px;">
            <form method="POST" action="<?= baseUrl('process/produk/edit.php') ?>" enctype="multipart/form-data">
                <?= csrfField() ?>
                <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="id_kategori" class="form-label small fw-medium">Kategori</label>
                        <select id="id_kategori" name="id_kategori" class="form-select" required>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>" <?= (int)$k['id_kategori'] === (int)$produk['id_kategori'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="kode_produk" class="form-label small fw-medium">Kode Produk</label>
                        <input type="text" id="kode_produk" name="kode_produk" class="form-control" maxlength="30"
                               value="<?= htmlspecialchars($produk['kode_produk'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label for="nama_produk" class="form-label small fw-medium">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="form-control" maxlength="150"
                               value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="harga_beli" class="form-label small fw-medium">Harga Beli (Rp)</label>
                        <input type="number" id="harga_beli" name="harga_beli" class="form-control" min="1" step="1"
                               value="<?= (int) $produk['harga_beli'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="harga_jual" class="form-label small fw-medium">Harga Jual (Rp)</label>
                        <input type="number" id="harga_jual" name="harga_jual" class="form-control" min="1" step="1"
                               value="<?= (int) $produk['harga_jual'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-medium">Stok Saat Ini</label>
                        <input type="text" class="form-control bg-light fw-semibold" value="<?= (int) $produk['stok'] ?> unit" disabled>
                        <div class="form-text" style="font-size:0.73rem;">Ubah stok melalui menu Transaksi Masuk/Keluar.</div>
                    </div>
                    <div class="col-12">
                        <div id="marginInfo" class="small text-muted"></div>
                    </div>
                    <div class="col-12">
                        <label for="gambar" class="form-label small fw-medium">Gambar Produk</label>
                        <div class="mb-2">
                            <img id="gambarPreview"
                                 src="<?= $currentImg ? htmlspecialchars($currentImg) : '' ?>"
                                 alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                                 class="produk-preview <?= $currentImg ? '' : 'd-none' ?>">
                        </div>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <div id="gambarClientError" class="text-danger small mt-1 d-none"></div>
                        <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</div>
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label small fw-medium">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" maxlength="500"><?= htmlspecialchars($produk['deskripsi'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Perbarui Produk</button>
                </div>
            </form>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
