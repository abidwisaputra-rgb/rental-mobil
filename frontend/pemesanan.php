<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';
require_once __DIR__ . '/partials/komponen.php';

$user  = requirePelanggan();
$carId = (int)($_GET['car_id'] ?? 0);

$db   = getDB();
$stmt = $db->prepare('SELECT * FROM cars WHERE id = ? LIMIT 1');
$stmt->execute([$carId]);
$car = $stmt->fetch();

if (!$car) {
    redirectTo('pemilihan-unit.php');
}

$ambil   = trim((string)($_GET['ambil'] ?? ''));
$kembali = trim((string)($_GET['kembali'] ?? ''));
$today   = date('Y-m-d');
$error   = getFlash('error');

if (!$error && $ambil !== '' && $kembali !== '' && hitungHari($ambil, $kembali) > 0) {
    $placeholders = implode(',', array_fill(0, count(STATUS_AKTIF), '?'));
    $busyStmt = $db->prepare(
        "SELECT COUNT(*) FROM orders WHERE car_id = ? AND status IN ($placeholders) AND ambil <= ? AND kembali >= ?"
    );
    $busyStmt->execute(array_merge([$carId], STATUS_AKTIF, [$kembali, $ambil]));
    if ((int)$busyStmt->fetchColumn() > 0) {
        $error = 'Unit ini sudah dipesan di tanggal tersebut. Pilih tanggal atau unit lain.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pemesanan – Madiun Trans</title>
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
        <h2>Pemesanan</h2>
        <p class="sub">Periksa detail, lalu lanjut ke pembayaran.</p>
      </div>

      <div class="dua-kolom" style="margin-bottom:56px">
        <div>
          <?= renderKartuMobil($car, '') ?>
        </div>

        <form class="kartu form" method="POST" action="../backend/proses/pesan.php">
          <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>">

          <div class="dua">
            <div>
              <label for="ambil">Tanggal ambil</label>
              <input type="date" id="ambil" name="ambil" min="<?= $today ?>" value="<?= esc($ambil) ?>" required>
            </div>
            <div>
              <label for="kembali">Tanggal kembali</label>
              <input type="date" id="kembali" name="kembali" min="<?= $today ?>" value="<?= esc($kembali) ?>" required>
            </div>
          </div>

          <div>
            <label for="nama">Nama pemesan</label>
            <input id="nama" name="nama" value="<?= esc($user['nama']) ?>" required>
          </div>

          <div>
            <label for="wa">Nomor WhatsApp</label>
            <input id="wa" name="wa" type="tel" value="<?= esc($user['wa']) ?>" required>
          </div>

          <label class="cek">
            <input type="checkbox" id="sopir" name="sopir" value="1">
            Dengan sopir (+<?= rp(BIAYA_SOPIR) ?> per hari)
          </label>

          <div>
            <label for="cat">Catatan (opsional)</label>
            <input id="cat" name="catatan" placeholder="Contoh: diantar ke Stasiun Madiun">
          </div>

          <div class="total" aria-live="polite">
            <div>
              <span id="tRinci">Pilih tanggal</span>
              <span id="tSewa">–</span>
            </div>
            <div>
              <span>Sopir</span>
              <span id="tSopir">Rp 0</span>
            </div>
            <div class="tot">
              <span>Total</span>
              <span id="tTotal">–</span>
            </div>
          </div>

          <?php if ($error): ?>
            <p class="err" role="alert"><?= esc($error) ?></p>
          <?php endif; ?>

          <div class="aksi">
            <a class="btn batal" href="pemilihan-unit.php">Ganti unit</a>
            <button class="btn" type="submit">Lanjut ke pembayaran</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>

  <script>
    (function () {
      const harga = <?= (int)$car['harga'] ?>;
      const biayaSopir = <?= (int)BIAYA_SOPIR ?>;
      const elAmbil = document.getElementById('ambil');
      const elKembali = document.getElementById('kembali');
      const elSopir = document.getElementById('sopir');
      const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

      function hitung() {
        const a = new Date(elAmbil.value), b = new Date(elKembali.value);
        const h = (isNaN(a) || isNaN(b) || b < a) ? 0 : Math.round((b - a) / 864e5) + 1;
        if (!h) {
          document.getElementById('tRinci').textContent = 'Pilih tanggal';
          document.getElementById('tSewa').textContent = '–';
          document.getElementById('tSopir').textContent = 'Rp 0';
          document.getElementById('tTotal').textContent = '–';
          return;
        }
        const sewa = h * harga;
        const sp = elSopir.checked ? h * biayaSopir : 0;
        document.getElementById('tRinci').textContent = h + ' hari × ' + rp(harga);
        document.getElementById('tSewa').textContent = rp(sewa);
        document.getElementById('tSopir').textContent = rp(sp);
        document.getElementById('tTotal').textContent = rp(sewa + sp);
      }

      [elAmbil, elKembali, elSopir].forEach(el => el.addEventListener('input', hitung));
      hitung();
    })();
  </script>
</body>
</html>
