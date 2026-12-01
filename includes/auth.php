<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/validasi.php';

function loginUser(PDO $pdo, string $username, string $password): array
{
    $username = trim($username);

    if ($error = validasiLogin($username, $password)) {
        return ['success' => false, 'error' => $error];
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'Username atau password salah.'];
    }

    // Mencegah Session Fixation
    session_regenerate_id(true);

    $_SESSION['id_user']  = (int) $user['id_user'];
    $_SESSION['nama']     = $user['nama'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'] ?? '';
    $_SESSION['role']     = $user['role'];

    return [
        'success' => true,
        'message' => 'Login berhasil.',
        'role'    => $user['role'],
        'user'    => $user,
    ];
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function registerUser(PDO $pdo, array $data): array
{
    if ($error = validasiRegister($data)) {
        return ['success' => false, 'error' => $error];
    }

    $nama     = trim($data['nama']);
    $username = trim($data['username']);
    $email    = trim($data['email'] ?? '');
    $emailVal = $email !== '' ? $email : null;
    $password = $data['password'];

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        return ['success' => false, 'error' => 'Username sudah digunakan, silakan pilih username lain.'];
    }

    if ($emailVal !== null) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $stmt->execute([$emailVal]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'error' => 'Email sudah terdaftar pada akun lain.'];
        }
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$nama, $username, $emailVal, $hash, 'user']);

    return ['success' => true, 'message' => 'Registrasi berhasil! Silakan login dengan akun Anda.'];
}

function getLoginRedirectUrl(string $role): string
{
    return $role === 'admin'
        ? baseUrl('admin/index.php')
        : baseUrl('user/index.php');
}
