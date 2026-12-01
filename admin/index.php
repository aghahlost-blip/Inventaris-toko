<?php
$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$totalProduk      = hitungTotalProduk($pdo);
$totalKategori    = hitungTotalKategori($pdo);
$totalUsers       = hitungTotalUser($pdo);
$stokRendah       = hitungProdukStokRendah($pdo);
$masukHariIni     = hitungBarangMasukHariIni($pdo);
$keluarHariIni    = hitungBarangKeluarHariIni($pdo);
$nilaiAsetModal   = hitungNilaiStokModal($pdo);
$produkStokRendah = getProdukStokRendah($pdo, 8);
$keyword          = trim($_GET['cari'] ?? '');
$hasilProduk      = $keyword !== '' ? cariProduk($pdo, $keyword) : [];

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Ringkasan Inventaris</h1>
                <p class="text-secondary small mb-0">Pantau kondisi stok, arus barang hari ini, dan total aset toko.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= baseUrl('admin/barang_masuk/tambah.php') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Barang Masuk
                </a>
                <a href="<?= baseUrl('admin/barang_keluar/tambah.php') ?>" class="btn btn-outline-secondary btn-sm bg-white">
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
                        <div class="stat-label">Stok Rendah (&le;<?= STOK_RENDAH_BATAS ?>)</div>
                        <div class="stat-value text-warning"><?= $stokRendah ?></div>
                    </div>
                    <div class="stat-icon stat-icon-amber"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Masuk Hari Ini</div>
                        <div class="stat-value text-success">+<?= $masukHariIni ?></div>
                    </div>
                    <div class="stat-icon stat-icon-green"><i class="bi bi-arrow-down-left"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Keluar Hari Ini</div>
                        <div class="stat-value text-danger">-<?= $keluarHariIni ?></div>
                    </div>
                    <div class="stat-icon stat-icon-red"><i class="bi bi-arrow-up-right"></i></div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Nilai Modal Stok</div>
                        <div class="stat-value fs-5"><?= formatRupiah($nilaiAsetModal) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-teal"><i class="bi bi-wallet2"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Kategori</div>
                        <div class="stat-value fs-5"><?= $totalKategori ?></div>
                    </div>
                    <div class="stat-icon stat-icon-gray"><i class="bi bi-tags"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Pengguna</div>
                        <div class="stat-value fs-5"><?= $totalUsers ?></div>
                    </div>
                    <div class="stat-icon stat-icon-gray"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>

        <div class="surface-card p-3 p-md-4 mb-4">
            <h2 class="h6 fw-semibold mb-3">Cari Cepat Produk</h2>
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-sm-8 col-md-5">
                    <input type="text" name="cari" class="form-control" placeholder="Ketik nama produk, kode, atau kategori..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="<?= baseUrl('admin/index.php') ?>" class="btn btn-outline-secondary ms-1">Reset</a>
                    <?php endif; ?>
                </div>
            </form>

            <?php if ($keyword !== ''): ?>
            <div class="table-responsive mt-3 border rounded">
                <?php if ($hasilProduk): ?>
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasilProduk as $p): ?>
                        <tr>
                            <td class="text-secondary small"><?= htmlspecialchars($p['kode_produk'] ?? '-') ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><span class="badge badge-soft-gray"><?= htmlspecialchars($p['nama_kategori']) ?></span></td>
                            <td><?= formatRupiah($p['harga_jual']) ?></td>
                            <td>
                                <?php if ((int) $p['stok'] === 0): ?>
                                    <span class="badge badge-soft-danger">Habis (0)</span>
                                <?php elseif ((int) $p['stok'] <= STOK_RENDAH_BATAS): ?>
                                    <span class="badge badge-soft-warning"><?= $p['stok'] ?> unit</span>
                                <?php else: ?>
                                    <span class="badge badge-soft-success"><?= $p['stok'] ?> unit</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= baseUrl('admin/produk/edit.php?id=' . $p['id_produk']) ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state py-4">
                    <i class="bi bi-search"></i>
                    Produk dengan kata kunci "<strong><?= htmlspecialchars($keyword) ?></strong>" tidak ditemukan.
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="surface-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h6 fw-semibold mb-0">Produk dengan Stok Menipis (&le;<?= STOK_RENDAH_BATAS ?>)</h2>
                </div>
                <a href="<?= baseUrl('admin/produk/index.php?status_stok=menipis') ?>" class="small text-decoration-none fw-medium">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <?php if ($produkStokRendah): ?>
            <div class="table-responsive">
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Sisa Stok</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produkStokRendah as $p): ?>
                        <tr>
                            <td class="text-secondary small"><?= htmlspecialchars($p['kode_produk'] ?? '-') ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><span class="badge badge-soft-gray"><?= htmlspecialchars($p['nama_kategori']) ?></span></td>
                            <td>
                                <span class="badge <?= (int)$p['stok'] === 0 ? 'badge-soft-danger' : 'badge-soft-warning' ?>">
                                    <?= $p['stok'] ?> unit
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= baseUrl('admin/barang_masuk/tambah.php?produk=' . $p['id_produk']) ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Restok
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state py-4">
                <i class="bi bi-check-circle text-success"></i>
                Semua stok produk saat ini dalam kondisi aman.
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
