<?php
require_once __DIR__ . '/../backend/middleware/auth_guard.php';

$user = getCurrentUser();
if ($user) {
    redirectTo($user['role'] === 'admin' ? 'admin.php' : 'beranda.php');
}

$tab   = ($_GET['tab'] ?? 'masuk') === 'daftar' ? 'daftar' : 'masuk';
$error = getFlash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk – Madiun Trans</title>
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
      <div class="kartu tengah">
        <div class="tabs">
          <a class="chip" href="?tab=masuk" aria-pressed="<?= $tab === 'masuk' ? 'true' : 'false' ?>">Masuk</a>
          <a class="chip" href="?tab=daftar" aria-pressed="<?= $tab === 'daftar' ? 'true' : 'false' ?>">Daftar Pelanggan</a>
        </div>

        <form class="form" method="POST" action="../backend/proses/auth.php" style="padding:0">
          <input type="hidden" name="action" value="<?= $tab === 'daftar' ? 'register' : 'login' ?>">
          <h2><?= $tab === 'daftar' ? 'Buat akun pelanggan' : 'Masuk ke akun' ?></h2>

          <?php if ($tab === 'daftar'): ?>
            <div>
              <label for="nama">Nama lengkap</label>
              <input id="nama" name="nama" autocomplete="name" required>
            </div>
          <?php endif; ?>

          <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" required>
          </div>

          <?php if ($tab === 'daftar'): ?>
            <div>
              <label for="wa">Nomor WhatsApp</label>
              <input id="wa" name="wa" type="tel" placeholder="08xxxxxxxxxx" autocomplete="tel" required>
            </div>
          <?php endif; ?>

          <div>
            <label for="pass">Kata sandi</label>
            <input id="pass" name="pass" type="password" autocomplete="current-password" required>
          </div>

          <?php if ($error): ?>
            <p class="err" role="alert"><?= esc($error) ?></p>
          <?php endif; ?>

          <button class="btn" type="submit"><?= $tab === 'daftar' ? 'Daftar' : 'Masuk' ?></button>

          <div class="sub" style="font-size:.85rem;margin-top:8px;line-height:1.6">
            <b>Akun demo:</b><br>
            Pelanggan: <code>pelanggan@rental.com</code> / <code>pelanggan123</code><br>
            Admin: <code>admin@rental.com</code> / <code>admin123</code>
          </div>
        </form>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
