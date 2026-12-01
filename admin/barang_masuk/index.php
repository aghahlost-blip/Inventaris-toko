<?php
$pageTitle = 'Transaksi Barang Masuk';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$keyword   = trim($_GET['cari'] ?? '');
$transaksi = cariTransaksiMasuk($pdo, $keyword);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Transaksi Barang Masuk</h1>
                <p class="text-secondary small mb-0">Riwayat penerimaan barang dari supplier atau penambahan stok.</p>
            </div>
            <a href="<?= baseUrl('admin/barang_masuk/tambah.php') ?>" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Catat Barang Masuk
            </a>
        </div>

        <div class="surface-card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-sm-8 col-md-5">
                    <input type="text" name="cari" class="form-control form-control-sm"
                           placeholder="Cari produk, kode, petugas, atau keterangan..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="<?= baseUrl('admin/barang_masuk/index.php') ?>" class="btn btn-link btn-sm text-secondary text-decoration-none">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="surface-card overflow-hidden">
            <?php if ($transaksi): ?>
            <div class="table-responsive">
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Kode</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $i => $t): ?>
                        <tr>
                            <td class="text-secondary"><?= $i + 1 ?></td>
                            <td class="text-nowrap"><?= date('d/m/Y', strtotime($t['tanggal_masuk'])) ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($t['nama_produk']) ?></td>
                            <td class="text-secondary small"><?= htmlspecialchars($t['kode_produk'] ?? '-') ?></td>
                            <td><span class="badge badge-soft-success">+<?= $t['jumlah_masuk'] ?></span></td>
                            <td class="text-secondary small"><?= htmlspecialchars($t['keterangan'] ?: '-') ?></td>
                            <td class="small"><?= htmlspecialchars($t['nama_user']) ?></td>
                            <td class="text-end">
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-action="<?= baseUrl('process/barang_masuk/hapus.php') ?>"
                                        data-delete-id="<?= $t['id_masuk'] ?>"
                                        data-delete-message="Yakin ingin menghapus transaksi barang masuk ini? Stok produk akan dikurangi sebesar <?= $t['jumlah_masuk'] ?> unit (hanya diizinkan jika stok mencukupi).">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-arrow-down-left-square"></i>
                <?= $keyword !== '' ? 'Transaksi tidak ditemukan.' : 'Belum ada transaksi barang masuk.' ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
