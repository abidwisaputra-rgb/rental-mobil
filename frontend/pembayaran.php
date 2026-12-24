<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';

$user    = requirePelanggan();
$orderId = (int)($_GET['id'] ?? 0);

$db   = getDB();
$stmt = $db->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$orderId, $user['id']]);
$order = $stmt->fetch();

$error  = getFlash('error');
$metode = [
    ['Transfer bank', 'BCA 1234567890 a.n. Madiun Trans'],
    ['QRIS', 'Scan kode QRIS yang kami kirim lewat WhatsApp'],
    ['Bayar di tempat', 'Bayar tunai saat mengambil mobil'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran – Madiun Trans</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="wrap">
      <?php include __DIR__ . '/partials/navbar.php'; ?>
    </div>
  </header>

  <main>
    <div class="wrap">
      <div class="judul">
        <h2>Pembayaran</h2>
      </div>

      <div style="margin-bottom:56px">
        <?php if (!$order || $order['status'] !== 'Menunggu pembayaran'): ?>
          <p class="kosong">
            Pesanan tidak ditemukan atau sudah dibayar.
            <a href="riwayat.php">Lihat riwayat</a>
          </p>
        <?php else: ?>
          <div class="dua-kolom">
            <div class="kartu">
              <h3><?= esc($order['car_nama']) ?></h3>
              <p class="sub">
                <?= esc($order['kode_pesanan']) ?> · <?= tglIndo($order['ambil']) ?> – <?= tglIndo($order['kembali']) ?> (<?= (int)$order['hari'] ?> hari)<?= $order['sopir'] ? ' · dengan sopir' : '' ?>
              </p>
              <p style="margin-top:14px">Total bayar</p>
              <b style="font-family:var(--narrow);font-size:2rem"><?= rp((int)$order['total']) ?></b>
            </div>

            <form class="kartu" method="POST" action="../backend/proses/bayar.php">
              <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
              <h3 style="margin-bottom:12px">Metode pembayaran</h3>

              <?php foreach ($metode as $i => $m): ?>
                <label class="opsi">
                  <input type="radio" name="metode" value="<?= esc($m[0]) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                  <span><?= esc($m[0]) ?><small><?= esc($m[1]) ?></small></span>
                </label>
              <?php endforeach; ?>

              <p class="sub" style="font-size:.85rem;margin-bottom:12px">
                Setelah menekan tombol, admin akan memverifikasi pembayaran Anda.
              </p>

              <?php if ($error): ?>
                <p class="err" role="alert"><?= esc($error) ?></p>
              <?php endif; ?>

              <button class="btn" type="submit">Saya sudah bayar</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
