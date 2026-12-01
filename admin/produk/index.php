<?php
$pageTitle = 'Data Produk';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$keyword    = trim($_GET['cari'] ?? '');
$idKategori = (int) ($_GET['kategori'] ?? 0);
$statusStok = trim($_GET['status_stok'] ?? '');

$kategoriList = getAllKategori($pdo);
$produk       = cariProduk($pdo, $keyword, $idKategori > 0 ? $idKategori : null, $statusStok);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Data Produk</h1>
                <p class="text-secondary small mb-0">Kelola katalog barang, harga, dan pemantauan stok.</p>
            </div>
            <a href="<?= baseUrl('admin/produk/tambah.php') ?>" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>

        <div class="surface-card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-secondary mb-1">Pencarian</label>
                    <input type="text" name="cari" class="form-control form-control-sm" placeholder="Nama produk atau kode..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-sm-6 col-md-3">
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
                <div class="col-sm-6 col-md-3">
                    <label class="form-label small text-secondary mb-1">Status Stok</label>
                    <select name="status_stok" class="form-select form-select-sm">
                        <option value="">Semua Stok</option>
                        <option value="menipis" <?= $statusStok === 'menipis' ? 'selected' : '' ?>>Menipis (&le;<?= STOK_RENDAH_BATAS ?>)</option>
                        <option value="habis" <?= $statusStok === 'habis' ? 'selected' : '' ?>>Habis (0)</option>
                        <option value="aman" <?= $statusStok === 'aman' ? 'selected' : '' ?>>Aman (&gt;<?= STOK_RENDAH_BATAS ?>)</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                    <?php if ($keyword !== '' || $idKategori > 0 || $statusStok !== ''): ?>
                        <a href="<?= baseUrl('admin/produk/index.php') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="surface-card overflow-hidden">
            <?php if ($produk): ?>
            <div class="table-responsive">
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produk as $i => $p): ?>
                        <tr>
                            <td class="text-secondary"><?= $i + 1 ?></td>
                            <td>
                                <?php if ($img = produkImageUrl($p['path'] ?? null)): ?>
                                    <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>" class="produk-thumb">
                                <?php else: ?>
                                    <span class="produk-thumb-placeholder" title="Belum ada gambar"><i class="bi bi-image"></i></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary small"><?= htmlspecialchars($p['kode_produk'] ?? '-') ?></td>
                            <td>
                                <div class="fw-medium"><?= htmlspecialchars($p['nama_produk']) ?></div>
                                <?php if (!empty($p['deskripsi'])): ?>
                                    <div class="text-muted small text-truncate" style="max-width:220px;"><?= htmlspecialchars($p['deskripsi']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-soft-gray"><?= htmlspecialchars($p['nama_kategori']) ?></span></td>
                            <td class="text-nowrap"><?= formatRupiah($p['harga_beli']) ?></td>
                            <td class="text-nowrap fw-medium"><?= formatRupiah($p['harga_jual']) ?></td>
                            <td>
                                <?php if ((int) $p['stok'] === 0): ?>
                                    <span class="badge badge-soft-danger">Habis (0)</span>
                                <?php elseif ((int) $p['stok'] <= STOK_RENDAH_BATAS): ?>
                                    <span class="badge badge-soft-warning"><?= $p['stok'] ?> unit</span>
                                <?php else: ?>
                                    <span class="badge badge-soft-success"><?= $p['stok'] ?> unit</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= baseUrl('admin/produk/edit.php?id=' . $p['id_produk']) ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-action="<?= baseUrl('process/produk/hapus.php') ?>"
                                        data-delete-id="<?= $p['id_produk'] ?>"
                                        data-delete-message="Yakin ingin menghapus produk '<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES) ?>'?">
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
                <i class="bi bi-box"></i>
                <?= ($keyword !== '' || $idKategori > 0 || $statusStok !== '') ? 'Produk tidak ditemukan sesuai filter.' : 'Belum ada data produk.' ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
