document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Sidebar Toggle
    const sidebar   = document.getElementById('appSidebar');
    const backdrop  = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const closeBtn  = document.getElementById('sidebarCloseBtn');

    function openSidebar() {
        if (sidebar) sidebar.classList.add('open');
        if (backdrop) backdrop.classList.add('show');
    }

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('open');
        if (backdrop) backdrop.classList.remove('show');
    }

    if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    // 2. Reusable Delete Confirmation Modal (POST + CSRF)
    const deleteModalEl = document.getElementById('deleteConfirmModal');
    if (deleteModalEl) {
        const deleteForm = document.getElementById('deleteConfirmForm');
        const deleteId   = document.getElementById('deleteConfirmId');
        const deleteMsg  = document.getElementById('deleteConfirmMessage');

        document.querySelectorAll('[data-delete-action]').forEach((btn) => {
            btn.addEventListener('click', () => {
                deleteForm.setAttribute('action', btn.getAttribute('data-delete-action') || '');
                deleteId.value = btn.getAttribute('data-delete-id') || '';
                deleteMsg.textContent = btn.getAttribute('data-delete-message') || 'Apakah Anda yakin ingin menghapus data ini?';
            });
        });
    }

    // 3. Live Image Preview untuk Tambah & Edit Produk
    const imageInput   = document.getElementById('gambar');
    const imagePreview = document.getElementById('gambarPreview');
    const imageError   = document.getElementById('gambarClientError');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (imageError) {
                imageError.textContent = '';
                imageError.classList.add('d-none');
            }

            if (!file) return;

            const maxBytes = 2 * 1024 * 1024;
            if (file.size > maxBytes) {
                if (imageError) {
                    imageError.textContent = 'Ukuran gambar melebihi batas maksimal 2 MB.';
                    imageError.classList.remove('d-none');
                }
                imageInput.value = '';
                return;
            }

            const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowed.includes(file.type)) {
                if (imageError) {
                    imageError.textContent = 'Format file harus JPG, PNG, GIF, atau WEBP.';
                    imageError.classList.remove('d-none');
                }
                imageInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                imagePreview.src = ev.target.result;
                imagePreview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    // 4. Kalkulator Margin Otomatis di Form Produk
    const hargaBeliInput = document.getElementById('harga_beli');
    const hargaJualInput = document.getElementById('harga_jual');
    const marginInfo     = document.getElementById('marginInfo');

    function updateMarginPreview() {
        if (!hargaBeliInput || !hargaJualInput || !marginInfo) return;

        const beli = parseFloat(hargaBeliInput.value);
        const jual = parseFloat(hargaJualInput.value);

        if (isNaN(beli) || isNaN(jual) || beli <= 0 || jual <= 0) {
            marginInfo.className = 'small text-muted mt-1';
            marginInfo.textContent = 'Estimasi laba per unit akan tampil otomatis.';
            return;
        }

        const selisih = jual - beli;
        const persen  = ((selisih / beli) * 100).toFixed(1);
        const formatted = new Intl.NumberFormat('id-ID').format(Math.abs(selisih));

        if (selisih < 0) {
            marginInfo.className = 'small text-danger fw-medium mt-1';
            marginInfo.textContent = `Peringatan: Harga jual lebih rendah Rp ${formatted} dari harga beli.`;
        } else {
            marginInfo.className = 'small text-success fw-medium mt-1';
            marginInfo.textContent = `Estimasi laba per unit: Rp ${formatted} (${persen}%)`;
        }
    }

    if (hargaBeliInput && hargaJualInput && marginInfo) {
        hargaBeliInput.addEventListener('input', updateMarginPreview);
        hargaJualInput.addEventListener('input', updateMarginPreview);
        updateMarginPreview();
    }

    // 5. Indikator & Validasi Stok Real-Time pada Form Barang Keluar
    const produkKeluarSelect = document.getElementById('id_produk_keluar');
    const jumlahKeluarInput  = document.getElementById('jumlah_keluar');
    const stokInfoBadge      = document.getElementById('stokTersediaInfo');
    const stokWarning        = document.getElementById('stokKeluarWarning');
    const submitKeluarBtn    = document.getElementById('btnSubmitKeluar');

    function updateStokKeluarUI() {
        if (!produkKeluarSelect || !jumlahKeluarInput) return;

        const selected = produkKeluarSelect.options[produkKeluarSelect.selectedIndex];
        const stokAttr = selected ? selected.getAttribute('data-stok') : null;

        if (stokAttr === null || stokAttr === '') {
            if (stokInfoBadge) stokInfoBadge.innerHTML = '';
            if (stokWarning) stokWarning.classList.add('d-none');
            jumlahKeluarInput.removeAttribute('max');
            if (submitKeluarBtn) submitKeluarBtn.disabled = false;
            return;
        }

        const stok = parseInt(stokAttr, 10);
        jumlahKeluarInput.setAttribute('max', String(stok));

        if (stokInfoBadge) {
            const cls = stok <= 5 ? 'badge-soft-danger' : 'badge-soft-teal';
            stokInfoBadge.innerHTML = `<span class="badge ${cls}">Stok tersedia: ${stok} unit</span>`;
        }

        const jumlah = parseInt(jumlahKeluarInput.value, 10);
        const exceeds = (!isNaN(jumlah) && jumlah > stok) || stok === 0;

        if (stokWarning) {
            if (stok === 0) {
                stokWarning.textContent = 'Stok produk ini sedang habis (0 unit). Tidak dapat mencatat barang keluar.';
                stokWarning.classList.remove('d-none');
            } else if (!isNaN(jumlah) && jumlah > stok) {
                stokWarning.textContent = `Jumlah keluar (${jumlah}) melebihi stok tersedia (${stok} unit).`;
                stokWarning.classList.remove('d-none');
            } else {
                stokWarning.classList.add('d-none');
            }
        }

        if (submitKeluarBtn) {
            submitKeluarBtn.disabled = exceeds;
        }
    }

    if (produkKeluarSelect && jumlahKeluarInput) {
        produkKeluarSelect.addEventListener('change', updateStokKeluarUI);
        jumlahKeluarInput.addEventListener('input', updateStokKeluarUI);
        updateStokKeluarUI();
    }
});
