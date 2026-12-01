    <footer class="app-footer">
        &copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?> &middot; Sistem Manajemen Persediaan Barang
    </footer>
</div><!-- .app-main -->
</div><!-- .app-shell -->

<!-- Modal Konfirmasi Hapus (POST + CSRF) -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-semibold" id="deleteConfirmLabel">
                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>Konfirmasi Penghapusan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" id="deleteConfirmForm" action="">
                <?= csrfField() ?>
                <input type="hidden" name="id" id="deleteConfirmId" value="">
                <div class="modal-body text-secondary" id="deleteConfirmMessage">
                    Apakah Anda yakin ingin menghapus data ini?
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-3">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= assetUrl('js/app.js') ?>"></script>
</body>
</html>
