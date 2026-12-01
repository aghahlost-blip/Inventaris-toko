<?php
$pageTitle = 'Barang Keluar';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SESSION['role'] === 'admin') {
    redirect('admin/barang_keluar/index.php');
}

$keyword = trim($_GET['cari'] ?? '');
$produk  = getProdukUntukTransaksi($pdo);
$riwayat = cariTransaksiKeluar($pdo, $keyword, (int) $_SESSION['id_user']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="mb-4">
            <h1 class="h4 fw-bold mb-1">Barang Keluar</h1>
            <p class="text-secondary small mb-0">Catat barang keluar untuk penjualan, retur, atau kebutuhan lainnya.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="surface-card p-4">
                    <h2 class="h6 fw-semibold mb-3">Catat Barang Keluar</h2>
                    <?php if (!$produk): ?>
                        <div class="alert alert-warning mb-0">Belum ada produk tersedia.</div>
                    <?php else: ?>
                    <form method="POST" action="<?= baseUrl('process/barang_keluar/tambah.php') ?>">
                        <?= csrfField() ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="id_produk_keluar" class="form-label small fw-medium mb-0">Produk</label>
                                <span id="stokTersediaInfo"></span>
                            </div>
                            <select id="id_produk_keluar" name="id_produk" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($produk as $p): ?>
                                <option value="<?= $p['id_produk'] ?>" data-stok="<?= (int) $p['stok'] ?>">
                                    <?= htmlspecialchars($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_keluar" class="form-label small fw-medium">Tanggal Keluar</label>
                            <input type="date" id="tanggal_keluar" name="tanggal_keluar" class="form-control"
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_keluar" class="form-label small fw-medium">Jumlah Keluar</label>
                            <input type="number" id="jumlah_keluar" name="jumlah_keluar" class="form-control" min="1" step="1" required>
                        </div>
                        <div id="stokKeluarWarning" class="alert alert-danger py-2 small d-none"></div>
                        <div class="mb-4">
                            <label for="keterangan" class="form-label small fw-medium">Keterangan / Tujuan <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" id="keterangan" name="keterangan" class="form-control" list="opsiKeteranganKeluarUser"
                                   maxlength="255" placeholder="Contoh: Penjualan harian, Rusak, Retur">
                            <datalist id="opsiKeteranganKeluarUser">
                                <option value="Penjualan harian">
                                <option value="Barang rusak">
                                <option value="Kedaluwarsa">
                                <option value="Retur ke supplier">
                            </datalist>
                        </div>
                        <button type="submit" id="btnSubmitKeluar" class="btn btn-danger w-100">Simpan Barang Keluar</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="surface-card overflow-hidden">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="h6 fw-semibold mb-0">Riwayat Barang Keluar Saya</h2>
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
                                    <td class="text-nowrap small"><?= date('d/m/Y', strtotime($t['tanggal_keluar'])) ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($t['nama_produk']) ?></td>
                                    <td><span class="badge badge-soft-danger">-<?= $t['jumlah_keluar'] ?></span></td>
                                    <td class="text-secondary small"><?= htmlspecialchars($t['keterangan'] ?: '-') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <?= $keyword !== '' ? 'Riwayat tidak ditemukan.' : 'Belum ada riwayat transaksi barang keluar.' ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
