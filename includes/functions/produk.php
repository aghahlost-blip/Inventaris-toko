<?php

require_once __DIR__ . '/../validasi.php';
require_once __DIR__ . '/../upload_produk.php';

function cariProduk(PDO $pdo, string $keyword = '', ?int $idKategori = null, string $statusStok = ''): array
{
    $keyword = trim($keyword);
    $sql = 'SELECT p.*, k.nama_kategori
            FROM produk p
            JOIN kategori k ON p.id_kategori = k.id_kategori';

    $conditions = [];
    $params     = [];

    if ($keyword !== '') {
        $conditions[] = "(p.nama_produk LIKE ? ESCAPE '\\\\'
                          OR p.kode_produk LIKE ? ESCAPE '\\\\'
                          OR k.nama_kategori LIKE ? ESCAPE '\\\\')";
        $like = '%' . escapeLikeKeyword($keyword) . '%';
        array_push($params, $like, $like, $like);
    }

    if ($idKategori !== null && $idKategori > 0) {
        $conditions[] = 'p.id_kategori = ?';
        $params[]     = $idKategori;
    }

    if ($statusStok === 'habis') {
        $conditions[] = 'p.stok = 0';
    } elseif ($statusStok === 'rendah') {
        $conditions[] = 'p.stok > 0 AND p.stok <= ' . (int) STOK_RENDAH_BATAS;
    } elseif ($statusStok === 'menipis') {
        $conditions[] = 'p.stok <= ' . (int) STOK_RENDAH_BATAS;
    } elseif ($statusStok === 'aman') {
        $conditions[] = 'p.stok > ' . (int) STOK_RENDAH_BATAS;
    }

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY p.nama_produk ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function getProdukById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE id_produk = ?');
    $stmt->execute([$id]);

    $row = $stmt->fetch();
    return $row ?: null;
}

function getProdukUntukTransaksi(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id_produk, nama_produk, kode_produk, stok FROM produk ORDER BY nama_produk ASC');
    return $stmt->fetchAll();
}

function tambahProduk(PDO $pdo, array $data, array $file = []): array
{
    if ($error = validasiProduk($data, false)) {
        return ['success' => false, 'error' => $error];
    }

    $idKategori = (int) $data['id_kategori'];
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM kategori WHERE id_kategori = ?');
    $stmt->execute([$idKategori]);
    if ($stmt->fetchColumn() == 0) {
        return ['success' => false, 'error' => 'Kategori yang dipilih tidak ditemukan.'];
    }

    $kode = trim($data['kode_produk'] ?? '');
    $kodeVal = $kode !== '' ? $kode : null;

    if ($kodeVal !== null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE kode_produk = ?');
        $stmt->execute([$kodeVal]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'error' => "Kode produk '$kodeVal' sudah terdaftar. Gunakan kode lain."];
        }
    }

    // Gambar bersifat opsional (jika diunggah akan divalidasi ketat)
    $upload = uploadProdukImage($file, false);
    if (!$upload['success']) {
        return $upload;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO produk (id_kategori, nama_produk, kode_produk, harga_beli, harga_jual, stok, path, deskripsi)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $idKategori,
        trim($data['nama_produk']),
        $kodeVal,
        (float) $data['harga_beli'],
        (float) $data['harga_jual'],
        (int) $data['stok'],
        $upload['path'],
        trim($data['deskripsi'] ?? '') ?: null,
    ]);

    return ['success' => true, 'message' => 'Produk berhasil ditambahkan.'];
}

function editProduk(PDO $pdo, array $data, array $file = []): array
{
    $id = (int) ($data['id_produk'] ?? 0);

    if ($error = validasiProduk($data, true)) {
        return ['success' => false, 'error' => $error];
    }

    $existing = getProdukById($pdo, $id);
    if (!$existing) {
        return ['success' => false, 'error' => 'Produk tidak ditemukan.'];
    }

    $idKategori = (int) $data['id_kategori'];
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM kategori WHERE id_kategori = ?');
    $stmt->execute([$idKategori]);
    if ($stmt->fetchColumn() == 0) {
        return ['success' => false, 'error' => 'Kategori yang dipilih tidak ditemukan.'];
    }

    $kode = trim($data['kode_produk'] ?? '');
    $kodeVal = $kode !== '' ? $kode : null;

    if ($kodeVal !== null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE kode_produk = ? AND id_produk != ?');
        $stmt->execute([$kodeVal, $id]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'error' => "Kode produk '$kodeVal' sudah digunakan produk lain."];
        }
    }

    $path = $existing['path'];
    $hasNewImage = isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE;

    if ($hasNewImage) {
        $upload = uploadProdukImage($file, false);
        if (!$upload['success']) {
            return $upload;
        }

        deleteProdukImage($path);
        $path = $upload['path'];
    }

    // Kolom stok TIDAK diubah di sini agar integritas audit transaksi tetap terjaga
    $stmt = $pdo->prepare(
        'UPDATE produk SET id_kategori = ?, nama_produk = ?, kode_produk = ?, harga_beli = ?,
         harga_jual = ?, path = ?, deskripsi = ? WHERE id_produk = ?'
    );
    $stmt->execute([
        $idKategori,
        trim($data['nama_produk']),
        $kodeVal,
        (float) $data['harga_beli'],
        (float) $data['harga_jual'],
        $path,
        trim($data['deskripsi'] ?? '') ?: null,
        $id,
    ]);

    return ['success' => true, 'message' => 'Produk berhasil diperbarui.'];
}

function hapusProduk(PDO $pdo, int $id): array
{
    if ($error = validasiIdPositif($id)) {
        return ['success' => false, 'error' => $error];
    }

    $produk = getProdukById($pdo, $id);
    if (!$produk) {
        return ['success' => false, 'error' => 'Produk tidak ditemukan.'];
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM transaksi_masuk WHERE id_produk = ?');
    $stmt->execute([$id]);
    $masuk = $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM transaksi_keluar WHERE id_produk = ?');
    $stmt->execute([$id]);
    $keluar = $stmt->fetchColumn();

    if ($masuk > 0 || $keluar > 0) {
        return ['success' => false, 'error' => 'Produk tidak dapat dihapus karena memiliki riwayat transaksi.'];
    }

    deleteProdukImage($produk['path']);

    $stmt = $pdo->prepare('DELETE FROM produk WHERE id_produk = ?');
    $stmt->execute([$id]);

    return ['success' => true, 'message' => 'Produk berhasil dihapus.'];
}

function getProdukStokRendah(PDO $pdo, int $limit = 6): array
{
    $stmt = $pdo->prepare(
        'SELECT p.id_produk, p.kode_produk, p.nama_produk, p.stok, k.nama_kategori
         FROM produk p
         JOIN kategori k ON p.id_kategori = k.id_kategori
         WHERE p.stok <= ?
         ORDER BY p.stok ASC, p.nama_produk ASC
         LIMIT ?'
    );
    $stmt->bindValue(1, (int) STOK_RENDAH_BATAS, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function hitungTotalProduk(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM produk')->fetchColumn();
}

function hitungProdukStokRendah(PDO $pdo): int
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE stok <= ?');
    $stmt->execute([(int) STOK_RENDAH_BATAS]);
    return (int) $stmt->fetchColumn();
}

function hitungNilaiStokModal(PDO $pdo): float
{
    return (float) $pdo->query('SELECT COALESCE(SUM(stok * harga_beli), 0) FROM produk')->fetchColumn();
}
