# Inventaris Toko

Tugas Akhir Mata Kuliah Pemrograman Sisi Back-End — Sistem Manajemen Persediaan Barang berbasis web menggunakan **PHP Native (PDO)**, **MySQL/MariaDB**, **Bootstrap 5**, **CSS**, dan **JavaScript**.

## Persyaratan Sistem

- PHP 8.0 atau lebih baru
- MySQL / MariaDB
- Web server lokal (XAMPP, Laragon, WAMP, atau Herd)

## Cara Instalasi

1. Ekstrak folder `inventaris-toko` ke direktori web server (`htdocs` di XAMPP atau `www` di Laragon).
2. Buka **phpMyAdmin** lalu import file `database.sql` (database `inventaris_toko` akan otomatis dibuat beserta data contoh).
3. Jika username/password MySQL Anda berbeda dari default (`root` / kosong), sesuaikan di file `config/database.php`.
4. (Opsional) Jika Anda memiliki foto produk dari proyek sebelumnya, salin ke folder `assets/images/produk/`. Di dalam paket ini sudah tersedia gambar ilustrasi bawaan sehingga tampilan langsung rapi.
5. Akses aplikasi melalui browser: `http://localhost/inventaris-toko/`

## Akun Default

| Username | Password | Role |
|---|---|---|
| `admin` | `password` | Administrator |
| `kasir` | `password` | User / Kasir |

## Ringkasan Penyempurnaan & Fitur

### Perbaikan Logika & Keamanan
- Perbaikan syntax SQL pada data awal `produk` (`database.sql`) dan penambahan kolom `email` (sinkron dengan form register & profil) serta `keterangan` pada transaksi.
- Pencegahan stok minus saat menghapus transaksi barang masuk dan penguncian baris (`SELECT ... FOR UPDATE`) dalam transaksi database untuk mencegah *race condition*.
- Penguncian kolom stok pada halaman **Edit Produk** agar perubahan stok hanya melalui transaksi resmi.
- Validasi duplikasi `kode_produk`, `nama_kategori`, `username`, dan `email`, validasi `harga_jual >= harga_beli`, serta validasi angka sebelum konversi tipe data.
- Perlindungan **CSRF Token**, aksi hapus berbasis `POST` dengan modal konfirmasi, `session_regenerate_id(true)` saat login, dan deteksi otomatis `BASE_URL` di `config/app.php`.

### Fitur Tambahan & Antarmuka Baru
- **Tampilan Modern Bootstrap 5** bertema minimalis Putih, Abu-abu, dan aksen Deep Teal (`#0f766e`) yang responsif untuk desktop dan mobile.
- **Modul Laporan (`Admin -> Laporan`)**: Filter laporan Barang Masuk, Barang Keluar per rentang tanggal, dan Laporan Stok & Valuasi Aset (modal, potensi omzet, estimasi laba), dilengkapi fitur **Cetak (`window.print()`)** dan **Export CSV/Excel**.
- **Kolom Keterangan Transaksi** pada Barang Masuk (supplier/nota) dan Barang Keluar (penjualan/rusak/retur).
- **Filter Produk** berdasarkan Kategori dan Status Stok (Menipis, Habis, Aman).
- **Interaktivitas JavaScript**: Live preview & cek ukuran gambar produk, kalkulator estimasi laba per unit, dan validasi stok tersedia secara real-time saat input barang keluar.
- **Halaman Profil & Ganti Password Mandiri** untuk Admin dan Kasir.
