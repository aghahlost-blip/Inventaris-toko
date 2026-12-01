<?php
$pageTitle = 'Laporan Inventaris';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$jenis = $_GET['jenis'] ?? 'masuk';
if (!in_array($jenis, ['masuk', 'keluar', 'stok'], true)) {
    $jenis = 'masuk';
}

$tanggalAwal  = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggalAkhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

if (!isValidDateString($tanggalAwal)) {
    $tanggalAwal = date('Y-m-01');
}
if (!isValidDateString($tanggalAkhir)) {
    $tanggalAkhir = date('Y-m-d');
}
if ($tanggalAwal > $tanggalAkhir) {
    [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
}

$idKategori   = (int) ($_GET['kategori'] ?? 0);
$statusStok   = trim($_GET['status_stok'] ?? '');
$kategoriList = getAllKategori($pdo);

$data = [];
$summary = [];

if ($jenis === 'masuk') {
    $data = getLaporanBarangMasuk($pdo, $tanggalAwal, $tanggalAkhir);
    $totalUnit  = array_sum(array_column($data, 'jumlah_masuk'));
    $totalNilai = array_sum(array_column($data, 'estimasi_nilai'));
    $summary = [
        'total_transaksi' => count($data),
        'total_unit'      => $totalUnit,
        'total_nilai'     => $totalNilai,
    ];
} elseif ($jenis === 'keluar') {
    $data = getLaporanBarangKeluar($pdo, $tanggalAwal, $tanggalAkhir);
    $totalUnit  = array_sum(array_column($data, 'jumlah_keluar'));
    $totalOmzet = array_sum(array_column($data, 'estimasi_omzet'));
    $totalLaba  = array_sum(array_column($data, 'estimasi_laba'));
    $summary = [
        'total_transaksi' => count($data),
        'total_unit'      => $totalUnit,
        'total_omzet'     => $totalOmzet,
        'total_laba'      => $totalLaba,
    ];
} else {
    $data = getLaporanStokProduk($pdo, $idKategori > 0 ? $idKategori : null, $statusStok);
    $summary = [
        'total_produk' => count($data),
        'total_unit'   => array_sum(array_column($data, 'stok')),
        'nilai_modal'  => array_sum(array_column($data, 'nilai_modal')),
        'nilai_jual'   => array_sum(array_column($data, 'nilai_jual')),
        'potensi_laba' => array_sum(array_column($data, 'potensi_laba')),
    ];
}

$exportParams = http_build_query([
    'jenis'         => $jenis,
    'tanggal_awal'  => $tanggalAwal,
    'tanggal_akhir' => $tanggalAkhir,
    'kategori'      => $idKategori,
    'status_stok'   => $statusStok,
]);

$judulLaporanMap = [
    'masuk'  => 'Laporan Transaksi Barang Masuk',
    'keluar' => 'Laporan Transaksi Barang Keluar',
    'stok'   => 'Laporan Stok & Valuasi Aset Produk',
];

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <!-- Header Khusus Cetak -->
        <div class="print-header">
            <h2 class="h4 fw-bold mb-1"><?= htmlspecialchars(APP_NAME) ?> — <?= $judulLaporanMap[$jenis] ?></h2>
            <div class="small text-secondary">
                <?php if ($jenis !== 'stok'): ?>
                    Periode: <strong><?= date('d/m/Y', strtotime($tanggalAwal)) ?> s.d. <?= date('d/m/Y', strtotime($tanggalAkhir)) ?></strong> &middot;
                <?php endif; ?>
                Dicetak oleh: <?= htmlspecialchars($_SESSION['nama']) ?> pada <?= date('d/m/Y H:i') ?>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 no-print">
            <div>
                <h1 class="h4 fw-bold mb-1">Laporan Inventaris</h1>
                <p class="text-secondary small mb-0">Rekap arus barang masuk, barang keluar, serta valuasi stok toko.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= baseUrl('admin/laporan/export.php?' . $exportParams) ?>" class="btn btn-outline-primary btn-sm bg-white">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
                </a>
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="bi bi-printer me-1"></i>Cetak Laporan
                </button>
            </div>
        </div>

        <!-- Tabs Jenis Laporan -->
        <ul class="nav nav-pills gap-2 mb-3 no-print">
            <li class="nav-item">
                <a class="nav-link <?= $jenis === 'masuk' ? 'active bg-dark' : 'bg-white border text-secondary' ?>"
                   href="<?= baseUrl('admin/laporan/index.php?jenis=masuk&tanggal_awal=' . urlencode($tanggalAwal) . '&tanggal_akhir=' . urlencode($tanggalAkhir)) ?>">
                    <i class="bi bi-arrow-down-left-square me-1"></i>Barang Masuk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $jenis === 'keluar' ? 'active bg-dark' : 'bg-white border text-secondary' ?>"
                   href="<?= baseUrl('admin/laporan/index.php?jenis=keluar&tanggal_awal=' . urlencode($tanggalAwal) . '&tanggal_akhir=' . urlencode($tanggalAkhir)) ?>">
                    <i class="bi bi-arrow-up-right-square me-1"></i>Barang Keluar
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $jenis === 'stok' ? 'active bg-dark' : 'bg-white border text-secondary' ?>"
                   href="<?= baseUrl('admin/laporan/index.php?jenis=stok') ?>">
                    <i class="bi bi-boxes me-1"></i>Stok &amp; Valuasi Aset
                </a>
            </li>
        </ul>

        <!-- Filter -->
        <div class="surface-card p-3 mb-4 no-print">
            <form method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="jenis" value="<?= htmlspecialchars($jenis) ?>">
                <?php if ($jenis !== 'stok'): ?>
                    <div class="col-sm-5 col-md-3">
                        <label class="form-label small text-secondary mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_awal" class="form-control form-control-sm" value="<?= htmlspecialchars($tanggalAwal) ?>">
                    </div>
                    <div class="col-sm-5 col-md-3">
                        <label class="form-label small text-secondary mb-1">Sampai Tanggal</label>
                        <input type="date" name="tanggal_akhir" class="form-control form-control-sm" value="<?= htmlspecialchars($tanggalAkhir) ?>">
                    </div>
                <?php else: ?>
                    <div class="col-sm-5 col-md-3">
                        <label class="form-label small text-secondary mb-1">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>" <?= $idKategori === (int)$k['id_kategori'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-5 col-md-3">
                        <label class="form-label small text-secondary mb-1">Status Stok</label>
                        <select name="status_stok" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="menipis" <?= $statusStok === 'menipis' ? 'selected' : '' ?>>Menipis (&le;<?= STOK_RENDAH_BATAS ?>)</option>
                            <option value="habis" <?= $statusStok === 'habis' ? 'selected' : '' ?>>Habis (0)</option>
                            <option value="aman" <?= $statusStok === 'aman' ? 'selected' : '' ?>>Aman (&gt;<?= STOK_RENDAH_BATAS ?>)</option>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm px-3">Tampilkan</button>
                </div>
            </form>
        </div>

        <!-- Kartu Ringkasan -->
        <?php if ($jenis === 'masuk'): ?>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Jumlah Transaksi</div>
                        <div class="stat-value fs-4"><?= $summary['total_transaksi'] ?></div>
                    </div>
                    <div class="stat-icon stat-icon-gray"><i class="bi bi-receipt"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Unit Masuk</div>
                        <div class="stat-value fs-4 text-success">+<?= $summary['total_unit'] ?></div>
                    </div>
                    <div class="stat-icon stat-icon-green"><i class="bi bi-box-arrow-in-down"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Estimasi Nilai Pembelian</div>
                        <div class="stat-value fs-5"><?= formatRupiah($summary['total_nilai']) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-teal"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
        <?php elseif ($jenis === 'keluar'): ?>
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Jumlah Transaksi</div>
                        <div class="stat-value fs-4"><?= $summary['total_transaksi'] ?></div>
                    </div>
                    <div class="stat-icon stat-icon-gray"><i class="bi bi-receipt"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Unit Keluar</div>
                        <div class="stat-value fs-4 text-danger">-<?= $summary['total_unit'] ?></div>
                    </div>
                    <div class="stat-icon stat-icon-red"><i class="bi bi-box-arrow-up"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Estimasi Nilai Jual</div>
                        <div class="stat-value fs-5"><?= formatRupiah($summary['total_omzet']) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-teal"><i class="bi bi-currency-dollar"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Estimasi Laba Kotor</div>
                        <div class="stat-value fs-5 text-success"><?= formatRupiah($summary['total_laba']) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-green"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total SKU / Unit</div>
                        <div class="stat-value fs-5"><?= $summary['total_produk'] ?> SKU / <?= $summary['total_unit'] ?> unit</div>
                    </div>
                    <div class="stat-icon stat-icon-gray"><i class="bi bi-boxes"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Nilai Modal</div>
                        <div class="stat-value fs-5"><?= formatRupiah($summary['nilai_modal']) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-teal"><i class="bi bi-wallet2"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Potensi Nilai Jual</div>
                        <div class="stat-value fs-5"><?= formatRupiah($summary['nilai_jual']) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-gray"><i class="bi bi-cash-coin"></i></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div>
                        <div class="stat-label">Estimasi Margin Aset</div>
                        <div class="stat-value fs-5 text-success"><?= formatRupiah($summary['potensi_laba']) ?></div>
                    </div>
                    <div class="stat-icon stat-icon-green"><i class="bi bi-graph-up"></i></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tabel Laporan -->
        <div class="surface-card overflow-hidden">
            <?php if (!$data): ?>
                <div class="empty-state">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Tidak ada data laporan untuk filter yang dipilih.
                </div>
            <?php elseif ($jenis === 'masuk'): ?>
                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kode</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Estimasi Nilai</th>
                                <th>Keterangan</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td class="text-secondary"><?= $i + 1 ?></td>
                                <td class="text-nowrap"><?= date('d/m/Y', strtotime($row['tanggal_masuk'])) ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($row['kode_produk'] ?? '-') ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td><span class="badge badge-soft-success">+<?= $row['jumlah_masuk'] ?></span></td>
                                <td class="text-nowrap"><?= formatRupiah($row['estimasi_nilai']) ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($row['keterangan'] ?: '-') ?></td>
                                <td class="small"><?= htmlspecialchars($row['nama_user']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-semibold">
                            <tr>
                                <td colspan="5" class="text-end">Total</td>
                                <td>+<?= $summary['total_unit'] ?></td>
                                <td class="text-nowrap"><?= formatRupiah($summary['total_nilai']) ?></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php elseif ($jenis === 'keluar'): ?>
                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kode</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Nilai Jual</th>
                                <th>Est. Laba</th>
                                <th>Keterangan</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td class="text-secondary"><?= $i + 1 ?></td>
                                <td class="text-nowrap"><?= date('d/m/Y', strtotime($row['tanggal_keluar'])) ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($row['kode_produk'] ?? '-') ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td><span class="badge badge-soft-danger">-<?= $row['jumlah_keluar'] ?></span></td>
                                <td class="text-nowrap"><?= formatRupiah($row['estimasi_omzet']) ?></td>
                                <td class="text-nowrap text-success"><?= formatRupiah($row['estimasi_laba']) ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($row['keterangan'] ?: '-') ?></td>
                                <td class="small"><?= htmlspecialchars($row['nama_user']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-semibold">
                            <tr>
                                <td colspan="5" class="text-end">Total</td>
                                <td>-<?= $summary['total_unit'] ?></td>
                                <td class="text-nowrap"><?= formatRupiah($summary['total_omzet']) ?></td>
                                <td class="text-nowrap text-success"><?= formatRupiah($summary['total_laba']) ?></td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Nilai Modal</th>
                                <th>Potensi Jual</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td class="text-secondary"><?= $i + 1 ?></td>
                                <td class="text-secondary small"><?= htmlspecialchars($row['kode_produk'] ?? '-') ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td>
                                    <?php if ((int)$row['stok'] === 0): ?>
                                        <span class="badge badge-soft-danger">0</span>
                                    <?php elseif ((int)$row['stok'] <= STOK_RENDAH_BATAS): ?>
                                        <span class="badge badge-soft-warning"><?= $row['stok'] ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-soft-success"><?= $row['stok'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap"><?= formatRupiah($row['harga_beli']) ?></td>
                                <td class="text-nowrap"><?= formatRupiah($row['harga_jual']) ?></td>
                                <td class="text-nowrap"><?= formatRupiah($row['nilai_modal']) ?></td>
                                <td class="text-nowrap fw-medium"><?= formatRupiah($row['nilai_jual']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-semibold">
                            <tr>
                                <td colspan="4" class="text-end">Total Keseluruhan</td>
                                <td><?= $summary['total_unit'] ?></td>
                                <td colspan="2"></td>
                                <td class="text-nowrap"><?= formatRupiah($summary['nilai_modal']) ?></td>
                                <td class="text-nowrap"><?= formatRupiah($summary['nilai_jual']) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
