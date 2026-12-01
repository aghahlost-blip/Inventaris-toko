<?php
$pageTitle = 'Barang Masuk';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SESSION['role'] === 'admin') {
    redirect('admin/barang_masuk/index.php');
}

$keyword = trim($_GET['cari'] ?? '');
$produk  = getProdukUntukTransaksi($pdo);
$riwayat = cariTransaksiMasuk($pdo, $keyword, (int) $_SESSION['id_user']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="mb-4">
            <h1 class="h4 fw-bold mb-1">Barang Masuk</h1>
            <p class="text-secondary small mb-0">Catat barang yang diterima dari supplier dan pantau riwayat input Anda.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="surface-card p-4">
                    <h2 class="h6 fw-semibold mb-3">Catat Barang Masuk</h2>
                    <?php if (!$produk): ?>
                        <div class="alert alert-warning mb-0">Belum ada produk tersedia.</div>
                    <?php else: ?>
                    <form method="POST" action="<?= baseUrl('process/barang_masuk/tambah.php') ?>">
                        <?= csrfField() ?>
                        <div class="mb-3">
                            <label for="id_produk" class="form-label small fw-medium">Produk</label>
                            <select id="id_produk" name="id_produk" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($produk as $p): ?>
                                <option value="<?= $p['id_produk'] ?>">
                                    <?= htmlspecialchars($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label small fw-medium">Tanggal Masuk</label>
                            <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control"
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_masuk" class="form-label small fw-medium">Jumlah Masuk</label>
                            <input type="number" id="jumlah_masuk" name="jumlah_masuk" class="form-control" min="1" step="1" required>
                        </div>
                        <div class="mb-4">
                            <label for="keterangan" class="form-label small fw-medium">Keterangan / Supplier <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" id="keterangan" name="keterangan" class="form-control" maxlength="255"
                                   placeholder="Contoh: Kiriman Supplier / No. Nota">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Barang Masuk</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="surface-card overflow-hidden">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="h6 fw-semibold mb-0">Riwayat Barang Masuk Saya</h2>
                        <form method="GET" class="d-flex gap-1">
                            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari..." value="<?= htmlspecialchars($keyword) ?>">
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
                        </form>
                    </div>
                    <?php if ($riwayat): ?>
                    <div class="table-responsive">
                        <table class="table table-clean">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $t): ?>
                                <tr>
                                    <td class="text-nowrap small"><?= date('d/m/Y', strtotime($t['tanggal_masuk'])) ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($t['nama_produk']) ?></td>
                                    <td><span class="badge badge-soft-success">+<?= $t['jumlah_masuk'] ?></span></td>
                                    <td class="text-secondary small"><?= htmlspecialchars($t['keterangan'] ?: '-') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <?= $keyword !== '' ? 'Riwayat tidak ditemukan.' : 'Belum ada riwayat transaksi barang masuk.' ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
