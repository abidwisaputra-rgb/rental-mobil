<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';
require_once __DIR__ . '/partials/komponen.php';

$db    = getDB();
$user  = getCurrentUser();
$cars  = $db->query('SELECT * FROM cars ORDER BY id ASC')->fetchAll();
$tipe  = trim((string)($_GET['tipe'] ?? 'Semua'));
$tipes = array_merge(['Semua'], array_values(array_unique(array_column($cars, 'tipe'))));

$hargaMin = $cars ? min(array_column($cars, 'harga')) : 0;
$filtered = array_filter($cars, fn($c) => $tipe === 'Semua' || $c['tipe'] === $tipe);

$today    = date('Y-m-d');
$waLink   = 'https://wa.me/' . NOMOR_WA . '?text=' . rawurlencode('Halo Madiun Trans, saya mau tanya soal sewa mobil.');
$ctaHref  = $user ? ($user['role'] === 'admin' ? 'admin.php' : 'pemilihan-unit.php') : 'login.php';
$ctaLabel = $user ? ($user['role'] === 'admin' ? 'Kelola' : 'Pilih unit') : 'Pesan';

$aktifMenu = 'katalog';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Madiun Trans – Rental Mobil Madiun</title>
  <meta name="description" content="Sewa Innova dan Hiace di Madiun. Lepas kunci atau dengan sopir. Pesan online, bayar transfer atau QRIS.">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="wrap">
      <?php include __DIR__ . '/partials/navbar.php'; ?>
      <div class="hero2">
        <div>
          <span class="tag">Rental mobil Madiun</span>
          <h1>Sewa mobil di Madiun, <em>tanpa ribet.</em></h1>
          <p>Innova untuk keluarga, Hiace untuk rombongan. Pilih unit, tentukan tanggal, bayar, lalu ambil kuncinya. Lepas kunci atau lengkap dengan sopir.</p>
          <div class="aksi-hero">
            <a class="btn kuning besar" href="<?= $user ? $ctaHref : 'login.php' ?>">
              <?= $user ? ($user['role'] === 'admin' ? 'Buka Panel Admin' : 'Pilih Unit Sekarang') : 'Masuk dan pesan' ?>
            </a>
            <a class="btn garis besar" href="#armada">Lihat armada</a>
          </div>
        </div>
        <div class="hero-foto">
          <img src="images/hero.jpg" alt="Toyota Innova Reborn putih siap disewa">
          <div class="lencana">
            <small>Mulai dari</small>
            <b><?= $hargaMin ? rp((int)$hargaMin) : '–' ?></b>
            <small>per hari</small>
          </div>
        </div>
      </div>
    </div>
    <div class="garis-jalan" aria-hidden="true"></div>
  </header>

  <main>
    <div class="wrap pencarian">
      <form class="cari" method="GET" action="<?= $user ? 'pemilihan-unit.php' : 'login.php' ?>">
        <div class="judul-cari">Cek ketersediaan unit</div>
        <div>
          <label for="ambil">Tanggal ambil</label>
          <input type="date" id="ambil" name="ambil" min="<?= $today ?>" required>
        </div>
        <div>
          <label for="kembali">Tanggal kembali</label>
          <input type="date" id="kembali" name="kembali" min="<?= $today ?>" required>
        </div>
        <button class="btn kuning" type="submit">Cari unit</button>
      </form>
    </div>

    <section style="padding:48px 0 8px">
      <div class="wrap">
        <div class="keunggulan">
          <div>
            <span class="ikon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>
                <path d="M9 12l2 2 4-4"/>
              </svg>
            </span>
            <p><b>Unit terawat</b><span>Dicek rutin sebelum diserahkan.</span></p>
          </div>
          <div>
            <span class="ikon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
              </svg>
            </span>
            <p><b>Dengan atau tanpa sopir</b><span>Tambah sopir cukup satu centang.</span></p>
          </div>
          <div>
            <span class="ikon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="6" width="18" height="13" rx="2"/>
                <path d="M3 10h18M7 15h3"/>
              </svg>
            </span>
            <p><b>Bayar fleksibel</b><span>Transfer, QRIS, atau di tempat.</span></p>
          </div>
          <div>
            <span class="ikon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M3 10h18M8 3v4M16 3v4"/>
              </svg>
            </span>
            <p><b>Tanggal pasti</b><span>Hanya unit kosong yang bisa dipilih.</span></p>
          </div>
        </div>
      </div>
    </section>

    <section id="armada" style="padding-top:40px">
      <div class="wrap">
        <div class="kepala-seksi">
          <div>
            <h2>Armada kami</h2>
            <p class="sub">Foto asli unit yang akan Anda sewa. Masuk untuk memesan.</p>
          </div>
        </div>

        <div class="filter" role="group" aria-label="Filter tipe">
          <?php foreach ($tipes as $t): ?>
            <a class="chip" href="?tipe=<?= urlencode($t) ?>#armada" aria-pressed="<?= $t === $tipe ? 'true' : 'false' ?>">
              <?= esc($t) ?>
            </a>
          <?php endforeach; ?>
        </div>

        <div class="grid">
          <?php if ($filtered): ?>
            <?php foreach ($filtered as $m): ?>
              <?= renderKartuMobil($m, '<a class="btn kecil" href="' . $ctaHref . '">' . $ctaLabel . '</a>') ?>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="kosong">Belum ada unit untuk tipe ini.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="cara">
      <div class="wrap">
        <h2>Cara sewa</h2>
        <ol>
          <li><b>Masuk atau daftar</b><span>Cukup email dan nomor WhatsApp.</span></li>
          <li><b>Pilih unit</b><span>Hanya unit yang kosong di tanggal Anda yang bisa dipilih.</span></li>
          <li><b>Isi pemesanan dan bayar</b><span>Transfer, QRIS, atau bayar di tempat.</span></li>
          <li><b>Ambil mobil</b><span>Bawa KTP dan SIM A asli.</span></li>
        </ol>
      </div>
    </section>

    <section>
      <div class="wrap">
        <div class="cta">
          <div>
            <h2>Ada pertanyaan sebelum memesan?</h2>
            <p>Tanya langsung lewat WhatsApp, misalnya soal tarif sopir, paket luar kota, atau ketersediaan di tanggal padat.</p>
          </div>
          <a class="btn besar" href="<?= esc($waLink) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
