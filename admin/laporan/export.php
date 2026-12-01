<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../auth/cek_login.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$jenis = $_GET['jenis'] ?? 'masuk';
if (!in_array($jenis, ['masuk', 'keluar', 'stok'], true)) {
    $jenis = 'masuk';
}

$tanggalAwal  = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggalAkhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');
if (!isValidDateString($tanggalAwal)) $tanggalAwal = date('Y-m-01');
if (!isValidDateString($tanggalAkhir)) $tanggalAkhir = date('Y-m-d');
if ($tanggalAwal > $tanggalAkhir) {
    [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
}

$idKategori = (int) ($_GET['kategori'] ?? 0);
$statusStok = trim($_GET['status_stok'] ?? '');

$filename = 'laporan_' . $jenis . '_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
// UTF-8 BOM agar dibuka rapi di Microsoft Excel
fwrite($output, "\xEF\xBB\xBF");

if ($jenis === 'masuk') {
    fputcsv($output, ['No', 'Tanggal', 'Kode Produk', 'Nama Produk', 'Kategori', 'Jumlah Masuk', 'Harga Beli', 'Estimasi Nilai', 'Keterangan', 'Petugas']);
    $rows = getLaporanBarangMasuk($pdo, $tanggalAwal, $tanggalAkhir);
    foreach ($rows as $i => $r) {
        fputcsv($output, [
            $i + 1,
            $r['tanggal_masuk'],
            $r['kode_produk'] ?? '-',
            $r['nama_produk'],
            $r['nama_kategori'],
            $r['jumlah_masuk'],
            $r['harga_beli'],
            $r['estimasi_nilai'],
            $r['keterangan'] ?? '-',
            $r['nama_user'],
        ]);
    }
} elseif ($jenis === 'keluar') {
    fputcsv($output, ['No', 'Tanggal', 'Kode Produk', 'Nama Produk', 'Kategori', 'Jumlah Keluar', 'Harga Jual', 'Estimasi Omzet', 'Estimasi Laba', 'Keterangan', 'Petugas']);
    $rows = getLaporanBarangKeluar($pdo, $tanggalAwal, $tanggalAkhir);
    foreach ($rows as $i => $r) {
        fputcsv($output, [
            $i + 1,
            $r['tanggal_keluar'],
            $r['kode_produk'] ?? '-',
            $r['nama_produk'],
            $r['nama_kategori'],
            $r['jumlah_keluar'],
            $r['harga_jual'],
            $r['estimasi_omzet'],
            $r['estimasi_laba'],
            $r['keterangan'] ?? '-',
            $r['nama_user'],
        ]);
    }
} else {
    fputcsv($output, ['No', 'Kode Produk', 'Nama Produk', 'Kategori', 'Stok', 'Harga Beli', 'Harga Jual', 'Nilai Modal', 'Potensi Nilai Jual', 'Potensi Laba']);
    $rows = getLaporanStokProduk($pdo, $idKategori > 0 ? $idKategori : null, $statusStok);
    foreach ($rows as $i => $r) {
        fputcsv($output, [
            $i + 1,
            $r['kode_produk'] ?? '-',
            $r['nama_produk'],
            $r['nama_kategori'],
            $r['stok'],
            $r['harga_beli'],
            $r['harga_jual'],
            $r['nilai_modal'],
            $r['nilai_jual'],
            $r['potensi_laba'],
        ]);
    }
}

fclose($output);
exit;
