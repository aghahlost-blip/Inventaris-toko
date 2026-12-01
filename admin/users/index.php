<?php
$pageTitle = 'Data Pengguna';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$keyword = trim($_GET['cari'] ?? '');
$users   = cariUser($pdo, $keyword);

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>
<div class="app-main">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="app-content">
        <?php flashMessage(); ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Data Pengguna</h1>
                <p class="text-secondary small mb-0">Kelola akun administrator dan staf/kasir toko.</p>
            </div>
            <a href="<?= baseUrl('admin/users/tambah.php') ?>" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
            </a>
        </div>

        <div class="surface-card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-sm-8 col-md-4">
                    <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama, username, email, atau role..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="<?= baseUrl('admin/users/index.php') ?>" class="btn btn-link btn-sm text-secondary text-decoration-none">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="surface-card overflow-hidden">
            <?php if ($users): ?>
            <div class="table-responsive">
                <table class="table table-clean">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Terdaftar</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td class="text-secondary"><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($u['nama']) ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($u['username']) ?></td>
                            <td class="text-secondary small"><?= htmlspecialchars($u['email'] ?: '-') ?></td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'badge-soft-teal' : 'badge-soft-gray' ?>">
                                    <?= ucfirst(htmlspecialchars($u['role'])) ?>
                                </span>
                            </td>
                            <td class="text-secondary small"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= baseUrl('admin/users/edit.php?id=' . $u['id_user']) ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                                <?php if ((int)$u['id_user'] !== (int)$_SESSION['id_user']): ?>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteConfirmModal"
                                            data-delete-action="<?= baseUrl('process/users/hapus.php') ?>"
                                            data-delete-id="<?= $u['id_user'] ?>"
                                            data-delete-message="Yakin ingin menghapus pengguna '<?= htmlspecialchars($u['nama'], ENT_QUOTES) ?>'?">
                                        Hapus
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <?= $keyword !== '' ? 'Pengguna tidak ditemukan.' : 'Belum ada data pengguna.' ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
