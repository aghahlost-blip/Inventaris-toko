<?php
// Deteksi otomatis base URL agar proyek tetap berjalan meski nama folder diubah
if (!defined('BASE_URL')) {
    $appRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: '');
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');

    if ($docRoot !== '' && $appRoot !== '' && stripos($appRoot, $docRoot) === 0) {
        $relative = substr($appRoot, strlen($docRoot));
        $baseUrl  = '/' . trim($relative, '/');
        if ($baseUrl === '/') {
            $baseUrl = '';
        }
    } else {
        $baseUrl = '/inventaris-toko';
    }

    define('BASE_URL', $baseUrl);
}

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Inventaris Toko');
}

if (!defined('STOK_RENDAH_BATAS')) {
    define('STOK_RENDAH_BATAS', 5);
}

function baseUrl(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return BASE_URL . ($clean !== '' ? '/' . $clean : '');
}

function assetUrl(string $path): string
{
    return baseUrl('assets/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    if (preg_match('#^https?://#i', $path)) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . baseUrl($path));
    }
    exit;
}

function formatRupiah(float|int|string $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function flashMessage(): void
{
    if (!empty($_SESSION['flash_success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">'
            . '<i class="bi bi-check-circle-fill"></i>'
            . '<div>' . htmlspecialchars($_SESSION['flash_success']) . '</div>'
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>'
            . '</div>';
        unset($_SESSION['flash_success']);
    }

    if (!empty($_SESSION['flash_error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">'
            . '<i class="bi bi-exclamation-triangle-fill"></i>'
            . '<div>' . htmlspecialchars($_SESSION['flash_error']) . '</div>'
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>'
            . '</div>';
        unset($_SESSION['flash_error']);
    }
}
