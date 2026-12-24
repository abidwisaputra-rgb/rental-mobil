# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Abi Isma Dwi Saputra
- NIM: 2405101082
- Kelas: 5E
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026

## Deskripsi Aplikasi

**Madiun Trans** adalah aplikasi web rental mobil berbasis PHP Native dan MySQL untuk memudahkan pelanggan mencari ketersediaan unit mobil, melakukan pemesanan sewa (lepas kunci atau dengan sopir), memilih metode pembayaran, dan memantau riwayat pesanan. Aplikasi ini juga dilengkapi panel admin untuk mengelola data armada mobil (termasuk upload foto unit), memverifikasi pembayaran, memperbarui status pesanan, serta melihat daftar pelanggan terdaftar.

## Teknologi yang Digunakan

- Frontend: HTML5, CSS3, JavaScript (perhitungan estimasi total sewa pada halaman pemesanan)
- Backend: PHP Native (PHP 8.5, PDO, Session Authentication)
- Database: MySQL / MariaDB
- Tools: Visual Studio Code, XAMPP (Apache & MySQL / phpMyAdmin)

## Fitur yang Diimplementasikan

1. **Autentikasi & Manajemen Role (Pelanggan & Admin)**
   - Registrasi akun pelanggan baru dan login
   - Pengalihan otomatis dan proteksi halaman sesuai role (`pelanggan` diarahkan ke beranda pelanggan, `admin` diarahkan ke panel admin).
2. **Katalog & Pengecekan Ketersediaan Unit Real-Time**
   - Halaman utama menampilkan daftar armada dan filter berdasarkan tipe mobil.
   - Halaman pemilihan unit mewajibkan pemilihan tanggal ambil & tanggal kembali sehingga hanya unit yang kosong pada rentang tanggal tersebut yang bisa dipilih.
3. **Pemesanan & Pembayaran Pelanggan**
   - Form pemesanan dengan pilihan opsi sopir (+Rp 250.000/hari), catatan pesanan, dan validasi bentrok jadwal di sisi server.
   - Pemilihan metode pembayaran (Transfer bank, QRIS, Bayar di tempat), halaman riwayat pesanan, serta pembatalan pesanan yang belum diproses.
4. **Panel Admin**
   - Ringkasan statistik pesanan, status pembayaran, pendapatan terverifikasi, dan jumlah unit mobil.
   - Verifikasi pembayaran (Konfirmasi bayar / Tolak) dan penyelesaian pesanan (Tandai selesai).
   - Manajemen unit mobil: tambah unit, edit unit, ubah harga sewa, hapus unit, serta upload foto unit mobil yang path-nya tersimpan di database.
   - Daftar akun pelanggan terdaftar beserta total pesanan masing-masing.

## Struktur Folder

```text
rental-mobil/
├── index.php                       # Redirect ke frontend/index.php
├── README.md                       # Dokumentasi project
├── backend/
│   ├── config/
│   │   ├── app.php                 # Konfigurasi aplikasi, session, & fungsi helper
│   │   └── database.php            # Konfigurasi koneksi PDO MySQL
│   ├── middleware/
│   │   └── auth_guard.php          # Guard autentikasi & otorisasi role
│   └── proses/
│       ├── admin.php               # Proses aksi admin (pesanan & unit mobil)
│       ├── auth.php                # Proses login, daftar pelanggan, & logout
│       ├── batal.php               # Proses pembatalan pesanan pelanggan
│       ├── bayar.php               # Proses konfirmasi metode pembayaran
│       └── pesan.php               # Proses pembuatan pesanan baru
├── database/
│   └── rental_mobil.sql            # Skema database & data awal
├── frontend/
│   ├── css/
│   │   └── style.css               # Stylesheet utama aplikasi
│   ├── images/                     # Foto armada & hasil upload unit mobil
│   ├── partials/
│   │   ├── footer.php              # Komponen footer
│   │   ├── komponen.php            # Komponen kartu mobil
│   │   └── navbar.php              # Komponen navigasi dinamis sesuai role
│   ├── admin.php                   # Halaman panel admin
│   ├── beranda.php                 # Halaman dashboard pelanggan
│   ├── index.php                   # Halaman landing page & katalog publik
│   ├── login.php                   # Halaman masuk & daftar akun
│   ├── pembayaran.php              # Halaman pilih metode pembayaran
│   ├── pemesanan.php               # Halaman form pemesanan unit
│   ├── pemilihan-unit.php          # Halaman cek ketersediaan & pilih unit
│   └── riwayat.php                 # Halaman riwayat pesanan pelanggan
└── screenshots/                    # Kumpulan screenshot hasil implementasi
```

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository GitHub:
   ```bash
   git clone https://github.com/abidwisaputra-rgb/rental-mobil.git
   ```
2. Pindahkan folder `rental-mobil` ke direktori web server XAMPP (`C:\xampp\htdocs\rental-mobil`).
3. Jalankan **Apache** dan **MySQL** melalui **XAMPP Control Panel**.
4. Buka `http://localhost/phpmyadmin` dan buat database baru bernama `rental_mobil` (atau langsung import file SQL karena sudah menyertakan `CREATE DATABASE IF NOT EXISTS rental_mobil`).
5. Import file `database/rental_mobil.sql` melalui menu **Import** di phpMyAdmin.
6. Sesuaikan konfigurasi koneksi database pada `backend/config/database.php` jika username/password/port MySQL berbeda dari default XAMPP (`root` tanpa password, port `3306`).
7. Buka aplikasi melalui browser di `http://localhost/rental-mobil/`.

### Akun Demo

- **Admin**: `admin@rental.com` / `admin123`
- **Pelanggan**: `pelanggan@rental.com` / `pelanggan123`

## Database

- DBMS: MySQL / MariaDB
- Versi Database: MariaDB 10.11.16
- Nama Database: `rental_mobil`
- File Database: `database/rental_mobil.sql`

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `screenshots/`:

- `screenshots/01-halaman-utama.png` — Halaman utama & cek ketersediaan unit
- `screenshots/02-pilih-unit.png` — Halaman pilih unit sesuai ketersediaan tanggal
- `screenshots/03-pemesanan.png` — Halaman form pemesanan & hitung total sewa
- `screenshots/04-pembayaran.png` — Halaman pilih metode pembayaran
- `screenshots/05-riwayat-pesanan.png` — Halaman riwayat pesanan pelanggan
- `screenshots/06-admin-pesanan.png` — Panel admin tab kelola & verifikasi pesanan
- `screenshots/07-admin-unit-mobil.png` — Panel admin tab kelola unit mobil & upload foto

## Referensi
