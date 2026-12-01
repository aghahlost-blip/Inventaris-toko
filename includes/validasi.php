<?php

function escapeLikeKeyword(string $keyword): string
{
    return strtr($keyword, [
        '\\' => '\\\\',
        '%'  => '\\%',
        '_'  => '\\_',
    ]);
}

function isValidEmail(string $value): bool
{
    return $value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

function isValidDateString(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date instanceof DateTimeImmutable && $date->format('Y-m-d') === $value;
}

function isPositiveInteger($value): bool
{
    if (is_string($value)) {
        $value = trim($value);
    }
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
}

function isNonNegativeInteger($value): bool
{
    if (is_string($value)) {
        $value = trim($value);
    }
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) !== false;
}

function isPositiveNumber($value): bool
{
    if (is_string($value)) {
        $value = trim($value);
    }
    return $value !== '' && filter_var($value, FILTER_VALIDATE_FLOAT) !== false && (float) $value > 0;
}

function isValidRole(string $role): bool
{
    return in_array($role, ['admin', 'user'], true);
}

function validasiStringWajib(string $value, string $label, int $min, int $max): ?string
{
    if ($value === '') {
        return "$label wajib diisi.";
    }

    $length = mb_strlen($value);
    if ($length < $min || $length > $max) {
        return "$label minimal $min karakter dan maksimal $max karakter.";
    }

    return null;
}

function validasiLogin(string $username, string $password): ?string
{
    if ($username === '' || $password === '') {
        return 'Username dan password wajib diisi.';
    }

    if ($error = validasiStringWajib($username, 'Username', 3, 50)) {
        return $error;
    }

    if (strlen($password) < 6 || strlen($password) > 64) {
        return 'Password minimal 6 karakter dan maksimal 64 karakter.';
    }

    return null;
}

function validasiRegister(array $data): ?string
{
    $nama            = trim($data['nama'] ?? '');
    $username        = trim($data['username'] ?? '');
    $email           = trim($data['email'] ?? '');
    $password        = $data['password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';

    if ($nama === '' || $username === '' || $password === '' || $confirmPassword === '') {
        return 'Nama lengkap, username, password, dan konfirmasi password wajib diisi.';
    }

    if ($error = validasiStringWajib($nama, 'Nama lengkap', 3, 100)) {
        return $error;
    }

    if ($error = validasiStringWajib($username, 'Username', 3, 50)) {
        return $error;
    }

    if (!preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
        return 'Username hanya boleh mengandung huruf, angka, titik, strip, atau garis bawah.';
    }

    if ($email !== '' && (mb_strlen($email) > 100 || !isValidEmail($email))) {
        return 'Format email tidak valid (maksimal 100 karakter).';
    }

    if (strlen($password) < 6 || strlen($password) > 64) {
        return 'Password minimal 6 karakter dan maksimal 64 karakter.';
    }

    if ($password !== $confirmPassword) {
        return 'Konfirmasi password tidak cocok.';
    }

    return null;
}

function validasiKategori(array $data): ?string
{
    $nama = trim($data['nama_kategori'] ?? '');
    return validasiStringWajib($nama, 'Nama kategori', 3, 100);
}

function validasiProduk(array $data, bool $isEdit = false): ?string
{
    $idKategoriRaw = $data['id_kategori'] ?? '';
    $nama          = trim($data['nama_produk'] ?? '');
    $kode          = trim($data['kode_produk'] ?? '');
    $hargaBeliRaw  = $data['harga_beli'] ?? '';
    $hargaJualRaw  = $data['harga_jual'] ?? '';
    $stokRaw       = $data['stok'] ?? '';
    $deskripsi     = trim($data['deskripsi'] ?? '');

    if ($isEdit && !isPositiveInteger($data['id_produk'] ?? '')) {
        return 'ID produk tidak valid.';
    }

    if (!isPositiveInteger($idKategoriRaw)) {
        return 'Kategori produk wajib dipilih.';
    }

    if ($error = validasiStringWajib($nama, 'Nama produk', 3, 150)) {
        return $error;
    }

    if ($kode !== '' && mb_strlen($kode) > 30) {
        return 'Kode produk maksimal 30 karakter.';
    }

    if (!isPositiveNumber($hargaBeliRaw)) {
        return 'Harga beli wajib diisi dengan angka lebih dari 0.';
    }

    if (!isPositiveNumber($hargaJualRaw)) {
        return 'Harga jual wajib diisi dengan angka lebih dari 0.';
    }

    if ((float) $hargaJualRaw < (float) $hargaBeliRaw) {
        return 'Harga jual tidak boleh lebih kecil dari harga beli.';
    }

    // Validasi stok hanya saat tambah produk (saat edit, stok dikunci melalui transaksi)
    if (!$isEdit && !isNonNegativeInteger($stokRaw)) {
        return 'Stok awal wajib berupa angka bulat 0 atau lebih.';
    }

    if ($deskripsi !== '' && mb_strlen($deskripsi) > 500) {
        return 'Deskripsi maksimal 500 karakter.';
    }

    return null;
}

function validasiUser(array $data, bool $isEdit = false): ?string
{
    $nama     = trim($data['nama'] ?? '');
    $username = trim($data['username'] ?? '');
    $email    = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $role     = $data['role'] ?? 'user';

    if ($isEdit && !isPositiveInteger($data['id_user'] ?? '')) {
        return 'ID pengguna tidak valid.';
    }

    if ($nama === '' || $username === '') {
        return 'Nama dan username wajib diisi.';
    }

    if ($error = validasiStringWajib($nama, 'Nama lengkap', 3, 100)) {
        return $error;
    }

    if ($error = validasiStringWajib($username, 'Username', 3, 50)) {
        return $error;
    }

    if (!preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
        return 'Username hanya boleh mengandung huruf, angka, titik, strip, atau garis bawah.';
    }

    if ($email !== '' && (mb_strlen($email) > 100 || !isValidEmail($email))) {
        return 'Format email tidak valid (maksimal 100 karakter).';
    }

    if (!$isEdit && $password === '') {
        return 'Password wajib diisi untuk pengguna baru.';
    }

    if ($password !== '' && (strlen($password) < 6 || strlen($password) > 64)) {
        return 'Password minimal 6 karakter dan maksimal 64 karakter.';
    }

    if (!isValidRole($role)) {
        return 'Role tidak valid.';
    }

    return null;
}

function validasiProfil(array $data): ?string
{
    $nama            = trim($data['nama'] ?? '');
    $email           = trim($data['email'] ?? '');
    $passwordLama    = $data['password_lama'] ?? '';
    $passwordBaru    = $data['password_baru'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';

    if ($error = validasiStringWajib($nama, 'Nama lengkap', 3, 100)) {
        return $error;
    }

    if ($email !== '' && (mb_strlen($email) > 100 || !isValidEmail($email))) {
        return 'Format email tidak valid (maksimal 100 karakter).';
    }

    if ($passwordBaru !== '' || $confirmPassword !== '' || $passwordLama !== '') {
        if ($passwordLama === '') {
            return 'Password lama wajib diisi untuk mengganti password.';
        }
        if (strlen($passwordBaru) < 6 || strlen($passwordBaru) > 64) {
            return 'Password baru minimal 6 karakter dan maksimal 64 karakter.';
        }
        if ($passwordBaru !== $confirmPassword) {
            return 'Konfirmasi password baru tidak cocok.';
        }
    }

    return null;
}

function validasiBarangMasuk(array $data): ?string
{
    $idProdukRaw = $data['id_produk'] ?? '';
    $tanggal     = trim($data['tanggal_masuk'] ?? '');
    $jumlahRaw   = $data['jumlah_masuk'] ?? '';
    $keterangan  = trim($data['keterangan'] ?? '');

    if (!isPositiveInteger($idProdukRaw)) {
        return 'Produk wajib dipilih.';
    }

    if ($tanggal === '' || !isValidDateString($tanggal)) {
        return 'Tanggal masuk wajib diisi dengan format YYYY-MM-DD yang valid.';
    }

    if (!isPositiveInteger($jumlahRaw)) {
        return 'Jumlah masuk harus berupa angka bulat lebih dari 0.';
    }

    if ($keterangan !== '' && mb_strlen($keterangan) > 255) {
        return 'Keterangan maksimal 255 karakter.';
    }

    return null;
}

function validasiBarangKeluar(array $data): ?string
{
    $idProdukRaw = $data['id_produk'] ?? '';
    $tanggal     = trim($data['tanggal_keluar'] ?? '');
    $jumlahRaw   = $data['jumlah_keluar'] ?? '';
    $keterangan  = trim($data['keterangan'] ?? '');

    if (!isPositiveInteger($idProdukRaw)) {
        return 'Produk wajib dipilih.';
    }

    if ($tanggal === '' || !isValidDateString($tanggal)) {
        return 'Tanggal keluar wajib diisi dengan format YYYY-MM-DD yang valid.';
    }

    if (!isPositiveInteger($jumlahRaw)) {
        return 'Jumlah keluar harus berupa angka bulat lebih dari 0.';
    }

    if ($keterangan !== '' && mb_strlen($keterangan) > 255) {
        return 'Keterangan maksimal 255 karakter.';
    }

    return null;
}

function validasiIdPositif(int $id, string $label = 'ID'): ?string
{
    if ($id <= 0) {
        return "$label tidak valid.";
    }

    return null;
}
