<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth_guard.php';

$user = requirePelanggan();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('../../frontend/riwayat.php');
}

$orderId = (int)($_POST['order_id'] ?? 0);
if ($orderId <= 0) {
    redirectTo('../../frontend/riwayat.php');
}

$db = getDB();
$stmt = $db->prepare('SELECT id, user_id, status FROM orders WHERE id = ? LIMIT 1');
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order || (int)$order['user_id'] !== $user['id']) {
    setFlash('error', 'Pesanan tidak ditemukan.');
    redirectTo('../../frontend/riwayat.php');
}

if (!in_array($order['status'], ['Menunggu pembayaran', 'Menunggu verifikasi'], true)) {
    setFlash('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan.');
    redirectTo('../../frontend/riwayat.php');
}

$upd = $db->prepare("UPDATE orders SET status = 'Dibatalkan' WHERE id = ?");
$upd->execute([$orderId]);

setFlash('ok', 'Pesanan berhasil dibatalkan.');
redirectTo('../../frontend/riwayat.php');
