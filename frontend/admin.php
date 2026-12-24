<?php
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/middleware/auth_guard.php';

$user = requireAdmin();
$db   = getDB();

$tab         = $_GET['tab'] ?? 'pesanan';
$filterBayar = $_GET['bayar'] ?? 'Semua';

$orders = $db->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
$cars   = $db->query('SELECT * FROM cars ORDER BY id ASC')->fetchAll();
$users  = $db->query(
    "SELECT u.id, u.nama, u.email, u.wa, u.created_at, COUNT(o.id) AS total_pesanan
     FROM users u
     LEFT JOIN orders o ON o.user_id = u.id
     WHERE u.role = 'pelanggan'
     GROUP BY u.id
     ORDER BY u.id DESC"
)->fetchAll();

function statusBayar(string $status): string
{
    return match ($status) {
        'Menunggu pembayaran' => 'Belum bayar',
        'Menunggu verifikasi' => 'Menunggu verifikasi',
        'Dikonfirmasi', 'Selesai' => 'Sudah dibayar',
        'Ditolak' => 'Ditolak',
        default => 'Belum bayar',
    };
}

$omzet    = array_sum(array_map(fn($o) => in_array($o['status'], ['Dikonfirmasi', 'Selesai'], true) ? (int)$o['total'] : 0, $orders));
$belum    = count(array_filter($orders, fn($o) => statusBayar($o['status']) === 'Belum bayar'));
$menunggu = count(array_filter($orders, fn($o) => statusBayar($o['status']) === 'Menunggu verifikasi'));
$lunas    = count(array_filter($orders, fn($o) => statusBayar($o['status']) === 'Sudah dibayar'));

$tampilOrders = array_filter($orders, fn($o) => $filterBayar === 'Semua' || statusBayar($o['status']) === $filterBayar);

$editId  = (int)($_GET['edit'] ?? 0);
$editCar = null;
if ($editId > 0) {
    foreach ($cars as $c) {
        if ((int)$c['id'] === $editId) {
            $editCar = $c;
            break;
        }
    }
}

$ok        = getFlash('ok');
$error     = getFlash('error');
$aktifMenu = 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin – Madiun Trans</title>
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
        <h2>Panel admin</h2>
        <p class="sub">Kelola pesanan, verifikasi pembayaran, unit mobil, dan data pelanggan.</p>
      </div>

      <div class="stat">
        <div><b><?= count($orders) ?></b><span>Total pesanan</span></div>
        <div><b><?= $belum ?></b><span>Belum bayar</span></div>
        <div><b><?= $menunggu ?></b><span>Menunggu verifikasi</span></div>
        <div><b><?= $lunas ?></b><span>Sudah dibayar</span></div>
        <div><b><?= rp($omzet) ?></b><span>Pendapatan terverifikasi</span></div>
        <div><b><?= count($cars) ?></b><span>Unit mobil</span></div>
      </div>

      <?php if ($ok): ?>
        <p class="ok" role="status"><?= esc($ok) ?></p>
      <?php endif; ?>
      <?php if ($error): ?>
        <p class="err" role="alert"><?= esc($error) ?></p>
      <?php endif; ?>

      <div class="tabs">
        <a class="chip" href="?tab=pesanan" aria-pressed="<?= $tab === 'pesanan' ? 'true' : 'false' ?>">Pesanan</a>
        <a class="chip" href="?tab=unit" aria-pressed="<?= $tab === 'unit' ? 'true' : 'false' ?>">Unit mobil</a>
        <a class="chip" href="?tab=pelanggan" aria-pressed="<?= $tab === 'pelanggan' ? 'true' : 'false' ?>">Pelanggan</a>
      </div>

      <?php if ($tab === 'pesanan'): ?>
        <section style="padding:0 0 56px">
          <form method="GET" action="admin.php" style="max-width:280px;margin:0 0 14px">
            <input type="hidden" name="tab" value="pesanan">
            <label for="filterBayar">Filter pembayaran</label>
            <select id="filterBayar" name="bayar" onchange="this.form.submit()">
              <?php foreach (['Semua', 'Belum bayar', 'Menunggu verifikasi', 'Sudah dibayar', 'Ditolak'] as $opt): ?>
                <option value="<?= esc($opt) ?>" <?= $filterBayar === $opt ? 'selected' : '' ?>>
                  <?= $opt === 'Semua' ? 'Semua pembayaran' : esc($opt) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </form>

          <div class="tabel">
            <table>
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Pemesan</th>
                  <th>Unit</th>
                  <th>Tanggal</th>
                  <th>Total</th>
                  <th>Metode</th>
                  <th>Pembayaran</th>
                  <th>Status pesanan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($tampilOrders): ?>
                  <?php foreach ($tampilOrders as $o): ?>
                    <tr>
                      <td><?= esc($o['kode_pesanan']) ?></td>
                      <td><?= esc($o['nama_pemesan']) ?><br><small><?= esc($o['wa_pemesan']) ?></small></td>
                      <td><?= esc($o['car_nama']) ?></td>
                      <td><?= tglIndo($o['ambil']) ?> – <?= tglIndo($o['kembali']) ?></td>
                      <td><?= rp((int)$o['total']) ?></td>
                      <td><?= esc($o['metode'] ?: '–') ?></td>
                      <td><strong><?= esc(statusBayar($o['status'])) ?></strong></td>
                      <td><?= badgeStatus($o['status']) ?></td>
                      <td>
                        <?php if ($o['status'] === 'Menunggu verifikasi'): ?>
                          <form method="POST" action="../backend/proses/admin.php" style="display:inline">
                            <input type="hidden" name="action" value="ubah_status">
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <input type="hidden" name="status" value="Dikonfirmasi">
                            <button class="btn kecil" type="submit">Konfirmasi bayar</button>
                          </form>
                          <form method="POST" action="../backend/proses/admin.php" style="display:inline">
                            <input type="hidden" name="action" value="ubah_status">
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <input type="hidden" name="status" value="Ditolak">
                            <button class="btn kecil garis" type="submit">Tolak</button>
                          </form>
                        <?php elseif ($o['status'] === 'Dikonfirmasi'): ?>
                          <form method="POST" action="../backend/proses/admin.php" style="display:inline">
                            <input type="hidden" name="action" value="ubah_status">
                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <input type="hidden" name="status" value="Selesai">
                            <button class="btn kecil" type="submit">Tandai selesai</button>
                          </form>
                        <?php else: ?>
                          –
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="9">Tidak ada pesanan pada kategori ini.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

      <?php elseif ($tab === 'unit'): ?>
        <section style="padding:0 0 56px">
          <form class="form-unit" method="POST" action="../backend/proses/admin.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $editCar ? 'edit_unit' : 'tambah_unit' ?>">
            <?php if ($editCar): ?>
              <input type="hidden" name="car_id" value="<?= (int)$editCar['id'] ?>">
            <?php endif; ?>

            <div>
              <label for="nNama">Nama mobil</label>
              <input id="nNama" name="nama" value="<?= esc($editCar['nama'] ?? '') ?>" required>
            </div>
            <div>
              <label for="nPlat">Plat</label>
              <input id="nPlat" name="plat" value="<?= esc($editCar['plat'] ?? '') ?>">
            </div>
            <div>
              <label for="nTipe">Tipe</label>
              <select id="nTipe" name="tipe">
                <?php foreach (['City Car', 'MPV', 'SUV', 'Minibus'] as $tOpt): ?>
                  <option value="<?= esc($tOpt) ?>" <?= ($editCar['tipe'] ?? 'City Car') === $tOpt ? 'selected' : '' ?>>
                    <?= esc($tOpt) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="nKursi">Kursi</label>
              <input id="nKursi" name="kursi" type="number" min="2" value="<?= (int)($editCar['kursi'] ?? 5) ?>">
            </div>
            <div>
              <label for="nTrans">Transmisi</label>
              <select id="nTrans" name="trans">
                <?php foreach (['Manual', 'Matic'] as $trOpt): ?>
                  <option value="<?= esc($trOpt) ?>" <?= ($editCar['trans'] ?? 'Manual') === $trOpt ? 'selected' : '' ?>>
                    <?= esc($trOpt) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="nHarga">Harga/hari</label>
              <input id="nHarga" name="harga" type="number" min="50000" step="10000" value="<?= $editCar ? (int)$editCar['harga'] : '' ?>" required>
            </div>
            <div>
              <label for="nFoto">Foto mobil <?= $editCar && !empty($editCar['foto']) ? '(opsional)' : '' ?></label>
              <input id="nFoto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div style="display:flex;gap:8px;align-items:center">
              <button class="btn" type="submit"><?= $editCar ? 'Simpan perubahan' : 'Tambah unit' ?></button>
              <?php if ($editCar): ?>
                <a class="btn batal" href="?tab=unit">Batal</a>
              <?php endif; ?>
            </div>
          </form>

          <div class="tabel">
            <table>
              <thead>
                <tr>
                  <th>Mobil</th>
                  <th>Plat</th>
                  <th>Tipe</th>
                  <th>Harga/hari</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($cars as $m): ?>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:10px">
                        <?php if (!empty($m['foto'])): ?>
                          <img src="<?= esc($m['foto']) ?>" alt="<?= esc($m['nama']) ?>" style="width:56px;height:38px;object-fit:cover;border-radius:6px">
                        <?php endif; ?>
                        <span><?= esc($m['nama']) ?></span>
                      </div>
                    </td>
                    <td><?= esc($m['plat'] ?: '–') ?></td>
                    <td><?= esc($m['tipe']) ?> · <?= (int)$m['kursi'] ?> kursi · <?= esc($m['trans']) ?></td>
                    <td>
                      <form method="POST" action="../backend/proses/admin.php" style="display:flex;gap:6px;align-items:center">
                        <input type="hidden" name="action" value="ubah_harga">
                        <input type="hidden" name="car_id" value="<?= (int)$m['id'] ?>">
                        <input type="number" name="harga" min="50000" step="10000" value="<?= (int)$m['harga'] ?>" aria-label="Harga <?= esc($m['nama']) ?>">
                        <button class="btn kecil" type="submit">Simpan</button>
                      </form>
                    </td>
                    <td style="white-space:nowrap">
                      <a class="btn kecil" href="?tab=unit&edit=<?= (int)$m['id'] ?>">Edit</a>
                      <form method="POST" action="../backend/proses/admin.php" style="display:inline" onsubmit="return confirm('Hapus unit ini?')">
                        <input type="hidden" name="action" value="hapus_unit">
                        <input type="hidden" name="car_id" value="<?= (int)$m['id'] ?>">
                        <button class="btn kecil garis" type="submit">Hapus</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

      <?php else: ?>
        <section style="padding:0 0 56px">
          <div class="tabel">
            <table>
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>WhatsApp</th>
                  <th>Total pesanan</th>
                  <th>Terdaftar</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($users): ?>
                  <?php foreach ($users as $c): ?>
                    <tr>
                      <td><?= esc($c['nama']) ?></td>
                      <td><?= esc($c['email']) ?></td>
                      <td><?= esc($c['wa'] ?: '–') ?></td>
                      <td><?= (int)$c['total_pesanan'] ?></td>
                      <td><?= tglIndo($c['created_at']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="5">Belum ada pelanggan terdaftar.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
