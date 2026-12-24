<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('NOMOR_WA', '6281234567890');
define('BIAYA_SOPIR', 250000);
define('STATUS_AKTIF', ['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi']);

function esc(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rp(int|float $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

function tglIndo(string $tanggal): string
{
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', substr($tanggal, 0, 10));
    if (!$dt) {
        return $tanggal;
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return $dt->format('j') . ' ' . $bulan[(int)$dt->format('n')] . ' ' . $dt->format('Y');
}

function hitungHari(string $ambil, string $kembali): int
{
    $d1 = DateTimeImmutable::createFromFormat('Y-m-d', $ambil);
    $d2 = DateTimeImmutable::createFromFormat('Y-m-d', $kembali);
    if (!$d1 || !$d2 || $d2 < $d1) {
        return 0;
    }
    return (int)$d1->diff($d2)->days + 1;
}

function badgeStatus(string $status): string
{
    $slug = strtolower(str_replace(' ', '-', $status));
    return '<span class="badge s-' . esc($slug) . '">' . esc($status) . '</span>';
}

function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function getFlash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $msg = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function redirectTo(string $path): never
{
    header('Location: ' . $path);
    exit;
}
