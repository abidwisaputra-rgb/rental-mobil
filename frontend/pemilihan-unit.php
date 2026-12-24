<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';
require_once __DIR__ . '/partials/komponen.php';

$user = requirePelanggan();
$db   = getDB();

$ambil   = trim((string)($_GET['ambil'] ?? ''));
$kembali = trim((string)($_GET['kembali'] ?? ''));
$tipe    = trim((string)($_GET['tipe'] ?? 'Semua'));
$today   = date('Y-m-d');

$errDate = '';
$tanggalValid = false;
if ($ambil !== '' || $kembali !== '') {
    if (hitungHari($ambil, $kembali) > 0 && $ambil >= $today) {
        $tanggalValid = true;
    } else {
        $errDate = 'Tanggal kembali harus sama atau setelah tanggal ambil (dan tidak di masa lalu).';
    }
}

$cars  = $db->query('SELECT * FROM cars ORDER BY id ASC')->fetchAll();
$tipes = array_merge(['Semua'], array_values(array_unique(array_column($cars, 'tipe'))));

$busyIds = [];
if ($tanggalValid) {
    $placeholders = implode(',', array_fill(0, count(STATUS_AKTIF), '?'));
    $stmt = $db->prepare(
        "SELECT DISTINCT car_id FROM orders
         WHERE car_id IS NOT NULL AND status IN ($placeholders) AND ambil <= ? AND kembali >= ?"
    );
    $stmt->execute(array_merge(STATUS_AKTIF, [$kembali, $ambil]));
    $busyIds = array_map('intval', array_column($stmt->fetchAll(), 'car_id'));
}

$filtered = array_filter($cars, fn($c) => $tipe === 'Semua' || $c['tipe'] === $tipe);
$aktifMenu = 'unit';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pilih unit – Madiun Trans</title>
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
        <h2>Pilih unit</h2>
        <?php if ($tanggalValid): ?>
          <p class="sub">
            Menampilkan ketersediaan unit untuk <b><?= tglIndo($ambil) ?> – <?= tglIndo($kembali) ?></b> (<?= hitungHari($ambil, $kembali) ?> hari).
          </p>
        <?php else: ?>
          <p class="sub">Tentukan tanggal ambil dan kembali terlebih dahulu agar hanya unit yang kosong yang bisa dipilih.</p>
        <?php endif; ?>
      </div>

      <form class="dua" method="GET" action="pemilihan-unit.php" style="max-width:600px;align-items:end">
        <input type="hidden" name="tipe" value="<?= esc($tipe) ?>">
        <div>
          <label for="ambil">Tanggal ambil</label>
          <input type="date" id="ambil" name="ambil" min="<?= $today ?>" value="<?= esc($ambil) ?>" required>
        </div>
        <div>
          <label for="kembali">Tanggal kembali</label>
          <input type="date" id="kembali" name="kembali" min="<?= $today ?>" value="<?= esc($kembali) ?>" required>
        </div>
        <div>
          <button class="btn" type="submit">Cek ketersediaan</button>
        </div>
      </form>

      <div class="filter" role="group" aria-label="Filter tipe">
        <?php foreach ($tipes as $t): ?>
          <?php $qs = http_build_query(['tipe' => $t, 'ambil' => $ambil, 'kembali' => $kembali]); ?>
          <a class="chip" href="?<?= $qs ?>" aria-pressed="<?= $t === $tipe ? 'true' : 'false' ?>">
            <?= esc($t) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if ($errDate): ?>
        <p class="err" role="alert"><?= esc($errDate) ?></p>
      <?php endif; ?>

      <div class="grid" style="margin-bottom:56px">
        <?php if ($filtered): ?>
          <?php foreach ($filtered as $m): ?>
            <?php
            $terpakai = in_array((int)$m['id'], $busyIds, true);
            if (!$tanggalValid) {
                $btn = '<button class="btn kecil" disabled>Pilih tanggal dulu</button>';
            } elseif ($terpakai) {
                $btn = '<button class="btn kecil" disabled>Tidak tersedia</button>';
            } else {
                $href = 'pemesanan.php?' . http_build_query(['car_id' => $m['id'], 'ambil' => $ambil, 'kembali' => $kembali]);
                $btn  = '<a class="btn kecil" href="' . $href . '">Pilih</a>';
            }
            ?>
            <?= renderKartuMobil($m, $btn) ?>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="kosong">Belum ada unit untuk tipe ini.</p>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
