<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

function getCurrentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): array
{
    $user = getCurrentUser();
    if (!$user) {
        setFlash('error', 'Silakan masuk terlebih dahulu.');
        redirectTo('../frontend/login.php');
    }
    return $user;
}

function requirePelanggan(): array
{
    $user = requireLogin();
    if (($user['role'] ?? '') === 'admin') {
        redirectTo('../frontend/admin.php');
    }
    return $user;
}

function requireAdmin(): array
{
    $user = requireLogin();
    if (($user['role'] ?? '') !== 'admin') {
        redirectTo('../frontend/beranda.php');
    }
    return $user;
}
