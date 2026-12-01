<?php
$isAdmin     = ($_SESSION['role'] ?? '') === 'admin';
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));

function navActive(string $dir, ?string $page = null): string
{
    global $currentDir, $currentPage;
    if ($page === null) {
        return $currentDir === $dir ? 'active' : '';
    }
    return ($currentDir === $dir && $currentPage === $page) ? 'active' : '';
}

$isProfilPage = ($currentPage === 'profil.php');
?>
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-box-seam-fill"></i>
        </div>
        <div>
            <div class="brand-title"><?= htmlspecialchars(APP_NAME) ?></div>
            <div class="brand-subtitle"><?= $isAdmin ? 'Panel Administrator' : 'Panel Staf / Kasir' ?></div>
        </div>
        <button type="button" class="btn-close d-lg-none ms-auto" id="sidebarCloseBtn" aria-label="Tutup Menu"></button>
    </div>

    <nav class="sidebar-menu">
        <?php if ($isAdmin): ?>
            <div class="nav-label">Utama</div>
            <a href="<?= baseUrl('admin/index.php') ?>" class="nav-item-link <?= navActive('admin', 'index.php') ?>">
                <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
            </a>

            <div class="nav-label">Master Data</div>
            <a href="<?= baseUrl('admin/kategori/index.php') ?>" class="nav-item-link <?= navActive('kategori') ?>">
                <i class="bi bi-tags"></i><span>Kategori</span>
            </a>
            <a href="<?= baseUrl('admin/produk/index.php') ?>" class="nav-item-link <?= navActive('produk') ?>">
                <i class="bi bi-box"></i><span>Produk</span>
            </a>
            <a href="<?= baseUrl('admin/users/index.php') ?>" class="nav-item-link <?= navActive('users') ?>">
                <i class="bi bi-people"></i><span>Pengguna</span>
            </a>

            <div class="nav-label">Transaksi &amp; Laporan</div>
            <a href="<?= baseUrl('admin/barang_masuk/index.php') ?>" class="nav-item-link <?= navActive('barang_masuk') ?>">
                <i class="bi bi-arrow-down-left-square"></i><span>Barang Masuk</span>
            </a>
            <a href="<?= baseUrl('admin/barang_keluar/index.php') ?>" class="nav-item-link <?= navActive('barang_keluar') ?>">
                <i class="bi bi-arrow-up-right-square"></i><span>Barang Keluar</span>
            </a>
            <a href="<?= baseUrl('admin/laporan/index.php') ?>" class="nav-item-link <?= navActive('laporan') ?>">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span>
            </a>
        <?php else: ?>
            <div class="nav-label">Menu Kasir</div>
            <a href="<?= baseUrl('user/index.php') ?>" class="nav-item-link <?= navActive('user', 'index.php') ?>">
                <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
            </a>
            <a href="<?= baseUrl('user/produk.php') ?>" class="nav-item-link <?= navActive('user', 'produk.php') ?>">
                <i class="bi bi-box"></i><span>Daftar Produk</span>
            </a>
            <a href="<?= baseUrl('user/barang_masuk.php') ?>" class="nav-item-link <?= navActive('user', 'barang_masuk.php') ?>">
                <i class="bi bi-arrow-down-left-square"></i><span>Barang Masuk</span>
            </a>
            <a href="<?= baseUrl('user/barang_keluar.php') ?>" class="nav-item-link <?= navActive('user', 'barang_keluar.php') ?>">
                <i class="bi bi-arrow-up-right-square"></i><span>Barang Keluar</span>
            </a>
        <?php endif; ?>

        <div class="nav-label">Akun</div>
        <a href="<?= baseUrl('profil.php') ?>" class="nav-item-link <?= $isProfilPage ? 'active' : '' ?>">
            <i class="bi bi-person-gear"></i><span>Profil &amp; Password</span>
        </a>
        <a href="<?= baseUrl('auth/logout.php') ?>" class="nav-item-link text-danger-soft">
            <i class="bi bi-box-arrow-right"></i><span>Keluar</span>
        </a>
    </nav>
</aside>
