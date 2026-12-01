<?php
require_once __DIR__ . '/config/app.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$loggedInUrl = null;
if (isset($_SESSION['id_user'])) {
    $loggedInUrl = (($_SESSION['role'] ?? '') === 'admin')
        ? baseUrl('admin/index.php')
        : baseUrl('user/index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME) ?> - Sistem Manajemen Persediaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetUrl('css/style.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="landing-nav py-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="<?= baseUrl('index.php') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-icon"><i class="bi bi-box-seam-fill"></i></span>
                <span class="fw-bold fs-5 text-dark"><?= htmlspecialchars(APP_NAME) ?></span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <?php if ($loggedInUrl): ?>
                    <a href="<?= $loggedInUrl ?>" class="btn btn-primary btn-sm px-3">Buka Dashboard</a>
                <?php else: ?>
                    <a href="<?= baseUrl('auth/login.php') ?>" class="btn btn-primary btn-sm px-3">Masuk</a>
                    <a href="<?= baseUrl('auth/register.php') ?>" class="btn btn-outline-secondary btn-sm px-3">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <section class="landing-hero">
            <div class="container text-center">
                <span class="badge badge-soft-teal rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-shield-check me-1"></i> Pencatatan Stok Terstruktur &amp; Akurat
                </span>
                <h1 class="fw-bold display-6 text-dark mb-3">
                    Kelola Inventaris Toko Lebih Rapi &amp; Efisien
                </h1>
                <p class="text-secondary mx-auto mb-4" style="max-width: 580px; font-size: 1.02rem;">
                    Sistem manajemen persediaan sederhana untuk memantau katalog produk, mencatat arus barang masuk dan keluar, serta menyusun laporan stok secara cepat.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap mb-5">
                    <?php if ($loggedInUrl): ?>
                        <a href="<?= $loggedInUrl ?>" class="btn btn-primary px-4 py-2">
                            Lanjut ke Dashboard <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?= baseUrl('auth/login.php') ?>" class="btn btn-primary px-4 py-2">
                            Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="<?= baseUrl('auth/register.php') ?>" class="btn btn-outline-secondary px-4 py-2 bg-white">
                            Buat Akun Kasir
                        </a>
                    <?php endif; ?>
                </div>

                <div class="row g-3 text-start mt-2">
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="stat-icon stat-icon-teal mb-3"><i class="bi bi-box-seam"></i></div>
                            <h5 class="fw-semibold fs-6 mb-2">Manajemen Produk</h5>
                            <p class="text-secondary small mb-0">
                                Kelola data produk, kategori, harga beli &amp; jual, foto barang, serta pantau produk dengan stok menipis secara otomatis.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="stat-icon stat-icon-green mb-3"><i class="bi bi-arrow-left-right"></i></div>
                            <h5 class="fw-semibold fs-6 mb-2">Transaksi Masuk &amp; Keluar</h5>
                            <p class="text-secondary small mb-0">
                                Catat barang masuk dari supplier dan barang keluar dengan keterangan transaksi. Stok langsung menyesuaikan secara aman.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="stat-icon stat-icon-gray mb-3"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                            <h5 class="fw-semibold fs-6 mb-2">Laporan &amp; Export CSV</h5>
                            <p class="text-secondary small mb-0">
                                Rekap laporan arus barang per periode dan valuasi aset stok, siap dicetak langsung atau diunduh ke format Excel/CSV.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="app-footer">
        &copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?> &middot; Sistem Manajemen Persediaan Barang
    </footer>
</body>
</html>
