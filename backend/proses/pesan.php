<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth_guard.php';

$user = requirePelanggan();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('../../frontend/pemilihan-unit.php');
}

$carId   = (int)($_POST['car_id'] ?? 0);
$ambil   = trim((string)($_POST['ambil'] ?? ''));
$kembali = trim((string)($_POST['kembali'] ?? ''));
$nama    = trim((string)($_POST['nama'] ?? ''));
$wa      = trim((string)($_POST['wa'] ?? ''));
$sopir   = !empty($_POST['sopir']);
$catatan = trim((string)($_POST['catatan'] ?? ''));

$backUrl = '../../frontend/pemesanan.php?car_id=' . $carId . '&ambil=' . urlencode($ambil) . '&kembali=' . urlencode($kembali);

$d1    = DateTimeImmutable::createFromFormat('Y-m-d', $ambil);
$d2    = DateTimeImmutable::createFromFormat('Y-m-d', $kembali);
$today = new DateTimeImmutable('today');

if (!$d1 || !$d2 || $d2 < $d1) {
    setFlash('error', 'Tanggal kembali harus sama atau setelah tanggal ambil.');
    redirectTo($backUrl);
}
if ($d1 < $today) {
    setFlash('error', 'Tanggal ambil tidak boleh di masa lalu.');
    redirectTo($backUrl);
}
if (mb_strlen($nama) < 3) {
    setFlash('error', 'Isi nama pemesan.');
    redirectTo($backUrl);
}
$cleanWa = preg_replace('/[\s-]+/', '', $wa);
if (!preg_match('/^(\+62|62|0)8\d{8,11}$/', (string)$cleanWa)) {
    setFlash('error', 'Nomor WhatsApp tidak valid.');
    redirectTo($backUrl);
}

$db = getDB();
$carStmt = $db->prepare('SELECT id, nama, harga FROM cars WHERE id = ? LIMIT 1');
$carStmt->execute([$carId]);
$car = $carStmt->fetch();

if (!$car) {
    setFlash('error', 'Unit mobil tidak ditemukan.');
    redirectTo('../../frontend/pemilihan-unit.php');
}

$placeholders = implode(',', array_fill(0, count(STATUS_AKTIF), '?'));
$busyStmt = $db->prepare(
    "SELECT COUNT(*) FROM orders WHERE car_id = ? AND status IN ($placeholders) AND ambil <= ? AND kembali >= ?"
);
$busyStmt->execute(array_merge([$carId], STATUS_AKTIF, [$kembali, $ambil]));

if ((int)$busyStmt->fetchColumn() > 0) {
    setFlash('error', 'Unit ini sudah dipesan di tanggal tersebut. Pilih tanggal atau unit lain.');
    redirectTo($backUrl);
}

$hari  = hitungHari($ambil, $kembali);
$total = $hari * (int)$car['harga'] + ($sopir ? $hari * BIAYA_SOPIR : 0);
$kode  = 'RM-' . substr((string)time(), -4) . str_pad((string)random_int(0, 99), 2, '0', STR_PAD_LEFT);

$insert = $db->prepare(
    'INSERT INTO orders (kode_pesanan, user_id, car_id, car_nama, nama_pemesan, wa_pemesan, ambil, kembali, hari, sopir, catatan, total, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$insert->execute([
    $kode,
    $user['id'],
    $carId,
    $car['nama'],
    $nama,
    $wa,
    $ambil,
    $kembali,
    $hari,
    $sopir ? 1 : 0,
    $catatan,
    $total,
    'Menunggu pembayaran',
]);

$orderId = (int)$db->lastInsertId();
redirectTo('../../frontend/pembayaran.php?id=' . $orderId);
