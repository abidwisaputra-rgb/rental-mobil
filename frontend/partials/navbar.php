<?php
$currentUser = getCurrentUser();
$isAdmin     = $currentUser && ($currentUser['role'] ?? '') === 'admin';
$aktifMenu   = $aktifMenu ?? '';

if (!$currentUser) {
    $menus = [];
} elseif ($isAdmin) {
    $menus = [
        ['admin', 'admin.php', 'Panel Admin'],
        ['katalog', 'index.php', 'Lihat Katalog'],
    ];
} else {
    $menus = [
        ['beranda', 'beranda.php', 'Beranda'],
        ['unit', 'pemilihan-unit.php', 'Pilih unit'],
        ['riwayat', 'riwayat.php', 'Riwayat'],
    ];
}

$homeHref = !$currentUser ? 'index.php' : ($isAdmin ? 'admin.php' : 'beranda.php');
?>
<nav class="nav" aria-label="Menu utama">
  <a class="logo" href="<?= $homeHref ?>"><i>M</i> Madiun Trans</a>
  <ul>
    <?php foreach ($menus as $m): ?>
      <li>
        <a href="<?= $m[1] ?>" <?= $m[0] === $aktifMenu ? 'aria-current="page"' : '' ?>>
          <?= esc($m[2]) ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="user">
    <?php if ($currentUser): ?>
      <span><?= esc(explode(' ', $currentUser['nama'])[0]) ?><?= $isAdmin ? ' (Admin)' : '' ?></span>
      <a class="btn kecil garis" href="../backend/proses/auth.php?action=logout">Keluar</a>
    <?php else: ?>
      <a class="btn kecil kuning" href="login.php">Masuk</a>
    <?php endif; ?>
  </div>
</nav>
