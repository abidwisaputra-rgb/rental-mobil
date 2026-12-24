<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth_guard.php';

$user = requirePelanggan();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('../../frontend/riwayat.php');
}

$orderId = (int)($_POST['order_id'] ?? 0);
$metode  = trim((string)($_POST['metode'] ?? ''));

$allowedMetode = ['Transfer bank', 'QRIS', 'Bayar di tempat'];
if ($orderId <= 0 || !in_array($metode, $allowedMetode, true)) {
    setFlash('error', 'Metode pembayaran tidak valid.');
    redirectTo('../../frontend/pembayaran.php?id=' . $orderId);
}

$db = getDB();
$stmt = $db->prepare('SELECT id, user_id, status FROM orders WHERE id = ? LIMIT 1');
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order || (int)$order['user_id'] !== $user['id'] || $order['status'] !== 'Menunggu pembayaran') {
    setFlash('error', 'Pesanan tidak ditemukan atau sudah dibayar.');
    redirectTo('../../frontend/riwayat.php');
}

$upd = $db->prepare("UPDATE orders SET metode = ?, status = 'Menunggu verifikasi' WHERE id = ?");
$upd->execute([$metode, $orderId]);

setFlash('ok', 'Konfirmasi pembayaran dikirim. Menunggu verifikasi admin.');
redirectTo('../../frontend/riwayat.php');
