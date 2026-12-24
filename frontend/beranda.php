<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';
require_once __DIR__ . '/partials/komponen.php';

$user = requirePelanggan();
$db   = getDB();

$stmt = $db->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$user['id']]);
$mine = $stmt->fetchAll();

$aktifCount   = count(array_filter($mine, fn($o) => in_array($o['status'], STATUS_AKTIF, true)));
$belumCount   = count(array_filter($mine, fn($o) => $o['status'] === 'Menunggu pembayaran'));
$selesaiCount = count(array_filter($mine, fn($o) => $o['status'] === 'Selesai'));
$terakhir     = $mine[0] ?? null;

$cars   = $db->query('SELECT * FROM cars ORDER BY id ASC LIMIT 3')->fetchAll();
$today  = date('Y-m-d');
$waLink = 'https://wa.me/' . NOMOR_WA . '?text=' . rawurlencode('Halo Madiun Trans, saya ' . $user['nama'] . '.');

$aktifMenu = 'beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda – Madiun Trans</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="sambut">
    <div class="wrap">
      <?php include __DIR__ . '/partials/navbar.php'; ?>
      <div class="isi-sambut">
        <h2>Halo, <em><?= esc(explode(' ', $user['nama'])[0]) ?></em>.</h2>
        <p>Mau sewa mobil kapan?</p>
      </div>
    </div>
  </header>

  <main>
    <div class="wrap">
      <div class="pencarian">
        <form class="cari" method="GET" action="pemilihan-unit.php">
          <div class="judul-cari">Cari unit yang kosong</div>
          <div>
            <label for="ambil">Tanggal ambil</label>
            <input type="date" id="ambil" name="ambil" min="<?= $today ?>">
          </div>
          <div>
            <label for="kembali">Tanggal kembali</label>
            <input type="date" id="kembali" name="kembali" min="<?= $today ?>">
          </div>
          <button class="btn kuning" type="submit">Cari unit</button>
        </form>
      </div>

      <div class="stat">
        <div><b><?= $aktifCount ?></b><span>Pesanan aktif</span></div>
        <div><b><?= $belumCount ?></b><span>Belum dibayar</span></div>
        <div><b><?= $selesaiCount ?></b><span>Sewa selesai</span></div>
      </div>

      <div class="aksi-cepat">
        <a href="pemilihan-unit.php">
          <span class="ikon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 16l1.5-5A2 2 0 0 1 8.4 9.6h7.2a2 2 0 0 1 1.9 1.4L19 16"/>
              <rect x="3" y="16" width="18" height="4" rx="1"/>
            </svg>
          </span>
          <p><b>Pilih unit</b><span>Lihat semua armada</span></p>
        </a>
        <a href="riwayat.php">
          <span class="ikon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9"/>
              <path d="M12 7v5l3 2"/>
            </svg>
          </span>
          <p><b>Riwayat</b><span>Pesanan &amp; pembayaran</span></p>
        </a>
        <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener">
          <span class="ikon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/>
            </svg>
          </span>
          <p><b>Hubungi kami</b><span>Tanya via WhatsApp</span></p>
        </a>
      </div>

      <div class="bagian">
        <h2>Pesanan terakhir</h2>
        <div style="margin-top:12px">
          <?php if ($terakhir): ?>
            <div class="pesanan">
              <div>
                <h3><?= esc($terakhir['car_nama']) ?> <?= badgeStatus($terakhir['status']) ?></h3>
                <small><?= esc($terakhir['kode_pesanan']) ?> · <?= tglIndo($terakhir['ambil']) ?> – <?= tglIndo($terakhir['kembali']) ?> · <?= rp((int)$terakhir['total']) ?></small>
              </div>
              <div class="tombol">
                <a class="btn kecil" href="riwayat.php">Lihat riwayat</a>
              </div>
            </div>
          <?php else: ?>
            <p class="sub">Belum ada pesanan. Mulai dengan mencari unit di atas.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="bagian">
        <div class="kepala-seksi">
          <h2>Unit populer</h2>
          <a href="pemilihan-unit.php" style="font-weight:600">Lihat semua →</a>
        </div>
        <div class="grid" style="margin:16px 0 56px">
          <?php foreach ($cars as $m): ?>
            <?= renderKartuMobil($m, '<a class="btn kecil" href="pemilihan-unit.php">Pilih</a>') ?>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
