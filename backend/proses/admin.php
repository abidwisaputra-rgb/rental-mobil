<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth_guard.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('../../frontend/admin.php');
}

$db     = getDB();
$action = trim((string)($_POST['action'] ?? ''));

if ($action === 'ubah_status') {
    $orderId   = (int)($_POST['order_id'] ?? 0);
    $newStatus = trim((string)($_POST['status'] ?? ''));
    $allowed   = ['Dikonfirmasi', 'Ditolak', 'Selesai'];

    if ($orderId > 0 && in_array($newStatus, $allowed, true)) {
        $stmt = $db->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$newStatus, $orderId]);
        setFlash('ok', 'Status pesanan berhasil diperbarui.');
    }
    redirectTo('../../frontend/admin.php?tab=pesanan');
}

function uploadFotoUnit(string $field = 'foto'): ?string
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal mengunggah foto.');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WebP.');
    }

    $uploadDir = __DIR__ . '/../../frontend/images';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'unit-' . time() . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    $dest     = $uploadDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Tidak dapat menyimpan file foto.');
    }

    return 'images/' . $filename;
}

if ($action === 'tambah_unit') {
    $nama  = trim((string)($_POST['nama'] ?? ''));
    $plat  = trim((string)($_POST['plat'] ?? ''));
    $tipe  = trim((string)($_POST['tipe'] ?? 'MPV'));
    $kursi = max(2, (int)($_POST['kursi'] ?? 5));
    $trans = trim((string)($_POST['trans'] ?? 'Manual'));
    $harga = (int)($_POST['harga'] ?? 0);

    if ($nama === '' || $harga < 50000) {
        setFlash('error', 'Nama mobil dan harga minimal Rp 50.000 wajib diisi.');
        redirectTo('../../frontend/admin.php?tab=unit');
    }

    try {
        $foto = uploadFotoUnit() ?? '';
    } catch (RuntimeException $e) {
        setFlash('error', $e->getMessage());
        redirectTo('../../frontend/admin.php?tab=unit');
    }

    $stmt = $db->prepare('INSERT INTO cars (plat, nama, tipe, kursi, trans, harga, foto) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$plat, $nama, $tipe, $kursi, $trans, $harga, $foto]);
    setFlash('ok', 'Unit mobil berhasil ditambahkan.');
    redirectTo('../../frontend/admin.php?tab=unit');
}

if ($action === 'edit_unit') {
    $carId = (int)($_POST['car_id'] ?? 0);
    $nama  = trim((string)($_POST['nama'] ?? ''));
    $plat  = trim((string)($_POST['plat'] ?? ''));
    $tipe  = trim((string)($_POST['tipe'] ?? 'MPV'));
    $kursi = max(2, (int)($_POST['kursi'] ?? 5));
    $trans = trim((string)($_POST['trans'] ?? 'Manual'));
    $harga = (int)($_POST['harga'] ?? 0);

    if ($carId <= 0 || $nama === '' || $harga < 50000) {
        setFlash('error', 'Data unit tidak valid. Nama mobil dan harga minimal Rp 50.000 wajib diisi.');
        redirectTo('../../frontend/admin.php?tab=unit&edit=' . $carId);
    }

    $oldStmt = $db->prepare('SELECT foto FROM cars WHERE id = ? LIMIT 1');
    $oldStmt->execute([$carId]);
    $oldCar = $oldStmt->fetch();
    $foto   = $oldCar['foto'] ?? '';

    try {
        $newFoto = uploadFotoUnit();
        if ($newFoto !== null) {
            if ($foto !== '' && str_starts_with($foto, 'images/unit-')) {
                $oldPath = __DIR__ . '/../../frontend/' . $foto;
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            $foto = $newFoto;
        }
    } catch (RuntimeException $e) {
        setFlash('error', $e->getMessage());
        redirectTo('../../frontend/admin.php?tab=unit&edit=' . $carId);
    }

    $stmt = $db->prepare('UPDATE cars SET plat = ?, nama = ?, tipe = ?, kursi = ?, trans = ?, harga = ?, foto = ? WHERE id = ?');
    $stmt->execute([$plat, $nama, $tipe, $kursi, $trans, $harga, $foto, $carId]);
    setFlash('ok', 'Data unit mobil berhasil diperbarui.');
    redirectTo('../../frontend/admin.php?tab=unit');
}

if ($action === 'ubah_harga') {
    $carId = (int)($_POST['car_id'] ?? 0);
    $harga = (int)($_POST['harga'] ?? 0);

    if ($carId <= 0 || $harga < 50000) {
        setFlash('error', 'Harga minimal Rp 50.000.');
        redirectTo('../../frontend/admin.php?tab=unit');
    }

    $stmt = $db->prepare('UPDATE cars SET harga = ? WHERE id = ?');
    $stmt->execute([$harga, $carId]);
    setFlash('ok', 'Harga unit berhasil disimpan.');
    redirectTo('../../frontend/admin.php?tab=unit');
}

if ($action === 'hapus_unit') {
    $carId = (int)($_POST['car_id'] ?? 0);
    if ($carId > 0) {
        $placeholders = implode(',', array_fill(0, count(STATUS_AKTIF), '?'));
        $check = $db->prepare("SELECT COUNT(*) FROM orders WHERE car_id = ? AND status IN ($placeholders)");
        $check->execute(array_merge([$carId], STATUS_AKTIF));
        if ((int)$check->fetchColumn() > 0) {
            setFlash('error', 'Unit masih memiliki pesanan aktif dan tidak dapat dihapus.');
            redirectTo('../../frontend/admin.php?tab=unit');
        }

        $stmt = $db->prepare('DELETE FROM cars WHERE id = ?');
        $stmt->execute([$carId]);
        setFlash('ok', 'Unit mobil berhasil dihapus.');
    }
    redirectTo('../../frontend/admin.php?tab=unit');
}

redirectTo('../../frontend/admin.php');
