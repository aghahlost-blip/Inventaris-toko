<header class="app-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-icon d-lg-none" id="sidebarToggleBtn" aria-label="Buka Menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></div>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="<?= baseUrl('profil.php') ?>" class="topbar-user text-decoration-none">
            <div class="user-avatar">
                <?= strtoupper(mb_substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="d-none d-sm-block lh-sm">
                <div class="fw-semibold text-dark small"><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></div>
                <div class="text-muted" style="font-size:0.72rem;"><?= ucfirst(htmlspecialchars($_SESSION['role'] ?? 'user')) ?></div>
            </div>
        </a>
        <a href="<?= baseUrl('auth/logout.php') ?>" class="btn btn-sm btn-outline-secondary" title="Keluar">
            <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-md-inline">Keluar</span>
        </a>
    </div>
</header>
