<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';

$user = requirePelanggan();
$db   = getDB();

$stmt = $db->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

$ok    = getFlash('ok');
$error = getFlash('error');
$aktifMenu = 'riwayat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Riwayat – Madiun Trans</title>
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
        <h2>Riwayat pesanan</h2>
      </div>

      <?php if ($ok): ?>
        <p class="ok" role="status"><?= esc($ok) ?></p>
      <?php endif; ?>
      <?php if ($error): ?>
        <p class="err" role="alert"><?= esc($error) ?></p>
      <?php endif; ?>

      <div style="margin-bottom:56px">
        <?php if ($orders): ?>
          <?php foreach ($orders as $o): ?>
            <div class="pesanan">
              <div>
                <h3><?= esc($o['car_nama']) ?> <?= badgeStatus($o['status']) ?></h3>
                <small>
                  <?= esc($o['kode_pesanan']) ?> · <?= tglIndo($o['ambil']) ?> – <?= tglIndo($o['kembali']) ?> (<?= (int)$o['hari'] ?> hari)<?= $o['sopir'] ? ' · dengan sopir' : '' ?><?= $o['metode'] ? ' · ' . esc($o['metode']) : '' ?>
                </small>
              </div>
              <div class="tombol">
                <b><?= rp((int)$o['total']) ?></b>
                <?php if ($o['status'] === 'Menunggu pembayaran'): ?>
                  <a class="btn kecil" href="pembayaran.php?id=<?= (int)$o['id'] ?>">Bayar</a>
                <?php endif; ?>
                <?php if (in_array($o['status'], ['Menunggu pembayaran', 'Menunggu verifikasi'], true)): ?>
                  <form method="POST" action="../backend/proses/batal.php" style="display:inline" onsubmit="return confirm('Batalkan pesanan ini?')">
                    <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                    <button class="btn kecil garis" type="submit">Batalkan</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="kosong">Belum ada pesanan. <a href="pemilihan-unit.php">Pilih unit</a> untuk mulai.</p>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
