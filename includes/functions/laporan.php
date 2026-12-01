<?php

require_once __DIR__ . '/../validasi.php';

function getLaporanBarangMasuk(PDO $pdo, string $tanggalAwal, string $tanggalAkhir): array
{
    $stmt = $pdo->prepare(
        'SELECT tm.id_masuk, tm.tanggal_masuk, tm.jumlah_masuk, tm.keterangan,
                p.kode_produk, p.nama_produk, p.harga_beli,
                k.nama_kategori, u.nama AS nama_user,
                (tm.jumlah_masuk * p.harga_beli) AS estimasi_nilai
         FROM transaksi_masuk tm
         JOIN produk p ON tm.id_produk = p.id_produk
         JOIN kategori k ON p.id_kategori = k.id_kategori
         JOIN users u ON tm.id_user = u.id_user
         WHERE tm.tanggal_masuk BETWEEN ? AND ?
         ORDER BY tm.tanggal_masuk DESC, tm.id_masuk DESC'
    );
    $stmt->execute([$tanggalAwal, $tanggalAkhir]);

    return $stmt->fetchAll();
}

function getLaporanBarangKeluar(PDO $pdo, string $tanggalAwal, string $tanggalAkhir): array
{
    $stmt = $pdo->prepare(
        'SELECT tk.id_keluar, tk.tanggal_keluar, tk.jumlah_keluar, tk.keterangan,
                p.kode_produk, p.nama_produk, p.harga_beli, p.harga_jual,
                k.nama_kategori, u.nama AS nama_user,
                (tk.jumlah_keluar * p.harga_jual) AS estimasi_omzet,
                (tk.jumlah_keluar * (p.harga_jual - p.harga_beli)) AS estimasi_laba
         FROM transaksi_keluar tk
         JOIN produk p ON tk.id_produk = p.id_produk
         JOIN kategori k ON p.id_kategori = k.id_kategori
         JOIN users u ON tk.id_user = u.id_user
         WHERE tk.tanggal_keluar BETWEEN ? AND ?
         ORDER BY tk.tanggal_keluar DESC, tk.id_keluar DESC'
    );
    $stmt->execute([$tanggalAwal, $tanggalAkhir]);

    return $stmt->fetchAll();
}

function getLaporanStokProduk(PDO $pdo, ?int $idKategori = null, string $statusStok = ''): array
{
    $sql = 'SELECT p.id_produk, p.kode_produk, p.nama_produk, p.harga_beli, p.harga_jual, p.stok,
                   k.nama_kategori,
                   (p.stok * p.harga_beli) AS nilai_modal,
                   (p.stok * p.harga_jual) AS nilai_jual,
                   (p.stok * (p.harga_jual - p.harga_beli)) AS potensi_laba
            FROM produk p
            JOIN kategori k ON p.id_kategori = k.id_kategori';

    $conditions = [];
    $params     = [];

    if ($idKategori !== null && $idKategori > 0) {
        $conditions[] = 'p.id_kategori = ?';
        $params[]     = $idKategori;
    }

    if ($statusStok === 'habis') {
        $conditions[] = 'p.stok = 0';
    } elseif ($statusStok === 'menipis') {
        $conditions[] = 'p.stok <= ' . (int) STOK_RENDAH_BATAS;
    } elseif ($statusStok === 'aman') {
        $conditions[] = 'p.stok > ' . (int) STOK_RENDAH_BATAS;
    }

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY k.nama_kategori ASC, p.nama_produk ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}
