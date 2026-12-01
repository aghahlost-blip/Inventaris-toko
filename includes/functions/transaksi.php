<?php

require_once __DIR__ . '/../validasi.php';
require_once __DIR__ . '/produk.php';

function cariTransaksiMasuk(PDO $pdo, string $keyword = '', ?int $idUser = null): array
{
    $keyword = trim($keyword);
    $sql = 'SELECT tm.*, p.nama_produk, p.kode_produk, u.nama AS nama_user
            FROM transaksi_masuk tm
            JOIN produk p ON tm.id_produk = p.id_produk
            JOIN users u ON tm.id_user = u.id_user';
    $params     = [];
    $conditions = [];

    if ($idUser !== null) {
        $conditions[] = 'tm.id_user = ?';
        $params[]     = $idUser;
    }

    if ($keyword !== '') {
        $conditions[] = "(p.nama_produk LIKE ? ESCAPE '\\\\'
                          OR p.kode_produk LIKE ? ESCAPE '\\\\'
                          OR u.nama LIKE ? ESCAPE '\\\\'
                          OR tm.keterangan LIKE ? ESCAPE '\\\\')";
        $like = '%' . escapeLikeKeyword($keyword) . '%';
        array_push($params, $like, $like, $like, $like);
    }

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY tm.tanggal_masuk DESC, tm.id_masuk DESC';

    if ($idUser !== null && $keyword === '') {
        $sql .= ' LIMIT 25';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function cariTransaksiKeluar(PDO $pdo, string $keyword = '', ?int $idUser = null): array
{
    $keyword = trim($keyword);
    $sql = 'SELECT tk.*, p.nama_produk, p.kode_produk, u.nama AS nama_user
            FROM transaksi_keluar tk
            JOIN produk p ON tk.id_produk = p.id_produk
            JOIN users u ON tk.id_user = u.id_user';
    $params     = [];
    $conditions = [];

    if ($idUser !== null) {
        $conditions[] = 'tk.id_user = ?';
        $params[]     = $idUser;
    }

    if ($keyword !== '') {
        $conditions[] = "(p.nama_produk LIKE ? ESCAPE '\\\\'
                          OR p.kode_produk LIKE ? ESCAPE '\\\\'
                          OR u.nama LIKE ? ESCAPE '\\\\'
                          OR tk.keterangan LIKE ? ESCAPE '\\\\')";
        $like = '%' . escapeLikeKeyword($keyword) . '%';
        array_push($params, $like, $like, $like, $like);
    }

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY tk.tanggal_keluar DESC, tk.id_keluar DESC';

    if ($idUser !== null && $keyword === '') {
        $sql .= ' LIMIT 25';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function tambahBarangMasuk(PDO $pdo, array $data, int $idUser): array
{
    if ($error = validasiBarangMasuk($data)) {
        return ['success' => false, 'error' => $error];
    }

    $idProduk   = (int) $data['id_produk'];
    $tanggal    = trim($data['tanggal_masuk']);
    $jumlah     = (int) $data['jumlah_masuk'];
    $keterangan = trim($data['keterangan'] ?? '');
    $ketVal     = $keterangan !== '' ? $keterangan : null;

    try {
        $pdo->beginTransaction();

        // Kunci baris produk selama transaksi
        $stmt = $pdo->prepare('SELECT id_produk, stok FROM produk WHERE id_produk = ? FOR UPDATE');
        $stmt->execute([$idProduk]);
        $produk = $stmt->fetch();

        if (!$produk) {
            $pdo->rollBack();
            return ['success' => false, 'error' => 'Produk tidak ditemukan.'];
        }

        $stmt = $pdo->prepare(
            'INSERT INTO transaksi_masuk (id_produk, id_user, tanggal_masuk, jumlah_masuk, keterangan)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$idProduk, $idUser, $tanggal, $jumlah, $ketVal]);

        $stmt = $pdo->prepare('UPDATE produk SET stok = stok + ? WHERE id_produk = ?');
        $stmt->execute([$jumlah, $idProduk]);

        $pdo->commit();

        return ['success' => true, 'message' => 'Transaksi barang masuk berhasil dicatat dan stok diperbarui.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['success' => false, 'error' => 'Gagal menyimpan transaksi: ' . $e->getMessage()];
    }
}

function tambahBarangKeluar(PDO $pdo, array $data, int $idUser): array
{
    if ($error = validasiBarangKeluar($data)) {
        return ['success' => false, 'error' => $error];
    }

    $idProduk   = (int) $data['id_produk'];
    $tanggal    = trim($data['tanggal_keluar']);
    $jumlah     = (int) $data['jumlah_keluar'];
    $keterangan = trim($data['keterangan'] ?? '');
    $ketVal     = $keterangan !== '' ? $keterangan : null;

    try {
        $pdo->beginTransaction();

        // Kunci baris produk untuk mencegah race condition / stok minus
        $stmt = $pdo->prepare('SELECT id_produk, nama_produk, stok FROM produk WHERE id_produk = ? FOR UPDATE');
        $stmt->execute([$idProduk]);
        $produk = $stmt->fetch();

        if (!$produk) {
            $pdo->rollBack();
            return ['success' => false, 'error' => 'Produk tidak ditemukan.'];
        }

        if ((int) $produk['stok'] < $jumlah) {
            $pdo->rollBack();
            return [
                'success' => false,
                'error'   => 'Stok tidak mencukupi. Stok tersedia untuk ' . $produk['nama_produk'] . ': ' . $produk['stok'] . '.',
            ];
        }

        $stmt = $pdo->prepare(
            'INSERT INTO transaksi_keluar (id_produk, id_user, tanggal_keluar, jumlah_keluar, keterangan)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$idProduk, $idUser, $tanggal, $jumlah, $ketVal]);

        $stmt = $pdo->prepare('UPDATE produk SET stok = stok - ? WHERE id_produk = ?');
        $stmt->execute([$jumlah, $idProduk]);

        $pdo->commit();

        return ['success' => true, 'message' => 'Transaksi barang keluar berhasil dicatat dan stok diperbarui.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['success' => false, 'error' => 'Gagal menyimpan transaksi: ' . $e->getMessage()];
    }
}

function hapusBarangMasuk(PDO $pdo, int $id): array
{
    if ($error = validasiIdPositif($id)) {
        return ['success' => false, 'error' => $error];
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('SELECT * FROM transaksi_masuk WHERE id_masuk = ? FOR UPDATE');
        $stmt->execute([$id]);
        $transaksi = $stmt->fetch();

        if (!$transaksi) {
            $pdo->rollBack();
            return ['success' => false, 'error' => 'Transaksi tidak ditemukan.'];
        }

        // Validasi agar stok tidak menjadi minus saat transaksi masuk dihapus
        $stmt = $pdo->prepare('SELECT nama_produk, stok FROM produk WHERE id_produk = ? FOR UPDATE');
        $stmt->execute([$transaksi['id_produk']]);
        $produk = $stmt->fetch();

        if (!$produk) {
            $pdo->rollBack();
            return ['success' => false, 'error' => 'Produk terkait tidak ditemukan.'];
        }

        if ((int) $produk['stok'] < (int) $transaksi['jumlah_masuk']) {
            $pdo->rollBack();
            return [
                'success' => false,
                'error'   => 'Transaksi tidak dapat dihapus karena stok ' . $produk['nama_produk']
                    . ' saat ini (' . $produk['stok'] . ') lebih kecil dari jumlah masuk ('
                    . $transaksi['jumlah_masuk'] . '). Menghapus transaksi ini akan membuat stok minus.',
            ];
        }

        $stmt = $pdo->prepare('DELETE FROM transaksi_masuk WHERE id_masuk = ?');
        $stmt->execute([$id]);

        $stmt = $pdo->prepare('UPDATE produk SET stok = stok - ? WHERE id_produk = ?');
        $stmt->execute([$transaksi['jumlah_masuk'], $transaksi['id_produk']]);

        $pdo->commit();

        return ['success' => true, 'message' => 'Transaksi barang masuk berhasil dihapus dan stok telah disesuaikan.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['success' => false, 'error' => 'Gagal menghapus transaksi: ' . $e->getMessage()];
    }
}

function hapusBarangKeluar(PDO $pdo, int $id): array
{
    if ($error = validasiIdPositif($id)) {
        return ['success' => false, 'error' => $error];
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('SELECT * FROM transaksi_keluar WHERE id_keluar = ? FOR UPDATE');
        $stmt->execute([$id]);
        $transaksi = $stmt->fetch();

        if (!$transaksi) {
            $pdo->rollBack();
            return ['success' => false, 'error' => 'Transaksi tidak ditemukan.'];
        }

        $stmt = $pdo->prepare('DELETE FROM transaksi_keluar WHERE id_keluar = ?');
        $stmt->execute([$id]);

        $stmt = $pdo->prepare('UPDATE produk SET stok = stok + ? WHERE id_produk = ?');
        $stmt->execute([$transaksi['jumlah_keluar'], $transaksi['id_produk']]);

        $pdo->commit();

        return ['success' => true, 'message' => 'Transaksi barang keluar berhasil dihapus dan stok telah dikembalikan.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['success' => false, 'error' => 'Gagal menghapus transaksi: ' . $e->getMessage()];
    }
}

function hitungBarangMasukHariIni(PDO $pdo, ?int $idUser = null): int
{
    if ($idUser === null) {
        return (int) $pdo->query(
            'SELECT COALESCE(SUM(jumlah_masuk), 0) FROM transaksi_masuk WHERE tanggal_masuk = CURDATE()'
        )->fetchColumn();
    }

    $stmt = $pdo->prepare(
        'SELECT COALESCE(SUM(jumlah_masuk), 0) FROM transaksi_masuk WHERE id_user = ? AND tanggal_masuk = CURDATE()'
    );
    $stmt->execute([$idUser]);

    return (int) $stmt->fetchColumn();
}

function hitungBarangKeluarHariIni(PDO $pdo, ?int $idUser = null): int
{
    if ($idUser === null) {
        return (int) $pdo->query(
            'SELECT COALESCE(SUM(jumlah_keluar), 0) FROM transaksi_keluar WHERE tanggal_keluar = CURDATE()'
        )->fetchColumn();
    }

    $stmt = $pdo->prepare(
        'SELECT COALESCE(SUM(jumlah_keluar), 0) FROM transaksi_keluar WHERE id_user = ? AND tanggal_keluar = CURDATE()'
    );
    $stmt->execute([$idUser]);

    return (int) $stmt->fetchColumn();
}
