<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'logout') {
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
    redirectTo('../../frontend/index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('../../frontend/login.php');
}

$db = getDB();

if ($action === 'login') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass  = (string)($_POST['pass'] ?? '');

    if ($email === '' || $pass === '') {
        setFlash('error', 'Email dan kata sandi wajib diisi.');
        redirectTo('../../frontend/login.php');
    }

    $stmt = $db->prepare('SELECT id, nama, email, wa, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($pass, $user['password'])) {
        setFlash('error', 'Email atau kata sandi salah.');
        redirectTo('../../frontend/login.php');
    }

    $_SESSION['user'] = [
        'id'    => (int)$user['id'],
        'nama'  => $user['nama'],
        'email' => $user['email'],
        'wa'    => $user['wa'],
        'role'  => $user['role'],
    ];

    if ($user['role'] === 'admin') {
        redirectTo('../../frontend/admin.php');
    }
    redirectTo('../../frontend/beranda.php');
}

if ($action === 'register') {
    $nama  = trim((string)($_POST['nama'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $wa    = trim((string)($_POST['wa'] ?? ''));
    $pass  = (string)($_POST['pass'] ?? '');

    if (mb_strlen($nama) < 3) {
        setFlash('error', 'Isi nama lengkap Anda (minimal 3 karakter).');
        redirectTo('../../frontend/login.php?tab=daftar');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Format email tidak valid.');
        redirectTo('../../frontend/login.php?tab=daftar');
    }
    $cleanWa = preg_replace('/[\s-]+/', '', $wa);
    if (!preg_match('/^(\+62|62|0)8\d{8,11}$/', (string)$cleanWa)) {
        setFlash('error', 'Nomor WhatsApp tidak valid. Contoh: 081234567890.');
        redirectTo('../../frontend/login.php?tab=daftar');
    }
    if (strlen($pass) < 6) {
        setFlash('error', 'Kata sandi minimal 6 karakter.');
        redirectTo('../../frontend/login.php?tab=daftar');
    }

    $check = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->execute([$email]);
    if ($check->fetch()) {
        setFlash('error', 'Email sudah terdaftar. Silakan masuk.');
        redirectTo('../../frontend/login.php');
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $insert = $db->prepare('INSERT INTO users (nama, email, wa, password, role) VALUES (?, ?, ?, ?, ?)');
    $insert->execute([$nama, $email, $wa, $hash, 'pelanggan']);

    $_SESSION['user'] = [
        'id'    => (int)$db->lastInsertId(),
        'nama'  => $nama,
        'email' => $email,
        'wa'    => $wa,
        'role'  => 'pelanggan',
    ];

    redirectTo('../../frontend/beranda.php');
}

redirectTo('../../frontend/login.php');
