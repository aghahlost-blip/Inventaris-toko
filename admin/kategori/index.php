<?php
$pageTitle = 'Data Kategori';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$keyword  = trim($_GET['cari'] ?? '');
$kategori = cariKategori($pdo, $keyword);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Data Kategori</h1>
                <p class="text-secondary small mb-0">Kelompokkan produk toko agar mudah dicari dan difilter.</p>
            </div>
            <a href="<?= baseUrl('admin/kategori/tambah.php') ?>" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
            </a>
        </div>

        <div class="surface-card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-sm-8 col-md-4">
                    <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama kategori..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="<?= baseUrl('admin/kategori/index.php') ?>" class="btn btn-link btn-sm text-secondary text-decoration-none">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="surface-card overflow-hidden">
            <?php if ($kategori): ?>
            <div class="table-responsive">
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th class="text-end" style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategori as $i => $k): ?>
                        <tr>
                            <td class="text-secondary"><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($k['nama_kategori']) ?></td>
                            <td><span class="badge badge-soft-gray"><?= $k['jumlah_produk'] ?> produk</span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= baseUrl('admin/kategori/edit.php?id=' . $k['id_kategori']) ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-action="<?= baseUrl('process/kategori/hapus.php') ?>"
                                        data-delete-id="<?= $k['id_kategori'] ?>"
                                        data-delete-message="Yakin ingin menghapus kategori '<?= htmlspecialchars($k['nama_kategori'], ENT_QUOTES) ?>'?">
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
                <i class="bi bi-tags"></i>
                <?= $keyword !== '' ? 'Kategori tidak ditemukan.' : 'Belum ada data kategori.' ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
