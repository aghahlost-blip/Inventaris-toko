<?php
$pageTitle = 'Dashboard Kasir';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SESSION['role'] === 'admin') {
    redirect('admin/index.php');
}

$totalProduk   = hitungTotalProduk($pdo);
$stokRendah    = hitungProdukStokRendah($pdo);
$masukHariIni  = hitungBarangMasukHariIni($pdo, (int) $_SESSION['id_user']);
$keluarHariIni = hitungBarangKeluarHariIni($pdo, (int) $_SESSION['id_user']);
$produk        = array_slice(cariProduk($pdo), 0, 10);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></h1>
                <p class="text-secondary small mb-0">Ringkasan stok produk dan aktivitas transaksi Anda hari ini.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= baseUrl('user/barang_masuk.php') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Barang Masuk
                </a>
                <a href="<?= baseUrl('user/barang_keluar.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
                    <i class="bi bi-dash-lg me-1"></i>Barang Keluar
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Produk</div>
                        <div class="stat-value"><?= $totalProduk ?></div>
                    </div>
                    <div class="stat-icon stat-icon-teal"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Stok Menipis (&le;<?= STOK_RENDAH_BATAS ?>)</div>
                        <div class="stat-value text-warning"><?= $stokRendah ?></div>
                    </div>
                    <div class="stat-icon stat-icon-amber"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Masuk Saya Hari Ini</div>
                        <div class="stat-value text-success">+<?= $masukHariIni ?></div>
                    </div>
                    <div class="stat-icon stat-icon-green"><i class="bi bi-arrow-down-left"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Keluar Saya Hari Ini</div>
                        <div class="stat-value text-danger">-<?= $keluarHariIni ?></div>
                    </div>
                    <div class="stat-icon stat-icon-red"><i class="bi bi-arrow-up-right"></i></div>
                </div>
            </div>
        </div>

        <div class="surface-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-semibold mb-0">Daftar Produk Tersedia</h2>
                <a href="<?= baseUrl('user/produk.php') ?>" class="small text-decoration-none fw-medium">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <?php if ($produk): ?>
            <div class="table-responsive">
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produk as $p): ?>
                        <tr>
                            <td class="text-secondary small"><?= htmlspecialchars($p['kode_produk'] ?? '-') ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><span class="badge badge-soft-gray"><?= htmlspecialchars($p['nama_kategori']) ?></span></td>
                            <td><?= formatRupiah($p['harga_jual']) ?></td>
                            <td>
                                <?php if ((int)$p['stok'] === 0): ?>
                                    <span class="badge badge-soft-danger">Habis (0)</span>
                                <?php elseif ((int)$p['stok'] <= STOK_RENDAH_BATAS): ?>
                                    <span class="badge badge-soft-warning"><?= $p['stok'] ?> unit</span>
                                <?php else: ?>
                                    <span class="badge badge-soft-success"><?= $p['stok'] ?> unit</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-box"></i>
                Belum ada data produk.
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
