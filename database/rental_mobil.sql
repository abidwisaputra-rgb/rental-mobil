-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Des 2026 pada 16.24
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `rental_mobil`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cars`
--

CREATE TABLE `cars` (
  `id` int(10) UNSIGNED NOT NULL,
  `plat` varchar(20) NOT NULL DEFAULT '',
  `nama` varchar(100) NOT NULL,
  `tipe` varchar(50) NOT NULL,
  `kursi` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `trans` varchar(30) NOT NULL DEFAULT 'Manual',
  `harga` int(10) UNSIGNED NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cars`
--

INSERT INTO `cars` (`id`, `plat`, `nama`, `tipe`, `kursi`, `trans`, `harga`, `foto`, `created_at`) VALUES
(1, 'AE 1111 AA', 'Toyota Innova Reborn', 'MPV', 7, 'Matic', 700000, 'images/innova-reborn-1.jpg', '2026-12-24 14:33:32'),
(2, 'AE 2222 AB', 'Toyota Innova Reborn 2', 'MPV', 7, 'Matic', 750000, 'images/innova-reborn-2.jpg', '2026-12-24 14:33:32'),
(3, 'AE 3333 AC', 'Toyota Innova 2KD', 'MPV', 7, 'Manual', 550000, 'images/innova-barong.jpg', '2026-12-24 14:33:32'),
(4, 'AE 4444 AD', 'Toyota Hiace Commuter', 'Minibus', 14, 'Manual', 1200000, 'images/hiace-commuter.jpg', '2026-12-24 14:33:32'),
(5, 'AE 5555 AE', 'Toyota Hiace Premio', 'Minibus', 14, 'Manual', 1500000, 'images/hiace-premio.jpg', '2026-12-24 14:33:32'),
(6, 'AE 1222 AA', 'Toyota Innova 2KD', 'SUV', 6, 'Manual', 100000, '', '2026-12-24 15:09:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode_pesanan` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `car_id` int(10) UNSIGNED DEFAULT NULL,
  `car_nama` varchar(100) NOT NULL,
  `nama_pemesan` varchar(100) NOT NULL,
  `wa_pemesan` varchar(25) NOT NULL,
  `ambil` date NOT NULL,
  `kembali` date NOT NULL,
  `hari` int(10) UNSIGNED NOT NULL,
  `sopir` tinyint(1) NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL,
  `total` int(10) UNSIGNED NOT NULL,
  `metode` varchar(50) DEFAULT NULL,
  `status` enum('Menunggu pembayaran','Menunggu verifikasi','Dikonfirmasi','Ditolak','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu pembayaran',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `kode_pesanan`, `user_id`, `car_id`, `car_nama`, `nama_pemesan`, `wa_pemesan`, `ambil`, `kembali`, `hari`, `sopir`, `catatan`, `total`, `metode`, `status`, `created_at`) VALUES
(1, 'RM-292363', 3, 1, 'Toyota Innova Reborn', 'Abi', '085667889665', '2026-12-25', '2026-12-26', 2, 0, '', 1400000, 'Bayar di tempat', 'Selesai', '2026-12-24 14:35:23'),
(2, 'RM-404217', 2, 3, 'Toyota Innova 2KD', 'Budi Santoso', '081298765432', '2026-12-26', '2026-12-27', 2, 0, '', 1100000, 'Bayar di tempat', 'Dikonfirmasi', '2026-12-24 14:54:02'),
(3, 'RM-571258', 2, 1, 'Toyota Innova Reborn', 'Budi Santoso', '081298765432', '2026-12-26', '2026-12-27', 2, 0, '', 1400000, 'Bayar di tempat', 'Menunggu verifikasi', '2026-12-24 15:21:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `wa` varchar(25) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `role` enum('pelanggan','admin') NOT NULL DEFAULT 'pelanggan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `wa`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Madiun Trans', 'admin@rental.com', '081234567890', '$2y$12$wJNX5j10UiihhOBGVubDue8oRQ8b0R5EVJonl4wSBUDeHZnkF0Jym', 'admin', '2026-12-24 14:33:32'),
(2, 'Budi Santoso', 'pelanggan@rental.com', '081298765432', '$2y$12$cGzZd6Am/u3M.WZ8bxLcdumuKPJCepfxrXARA6J5VEBteVY2oXM.q', 'pelanggan', '2026-12-24 14:33:32'),
(3, 'Abi', 'abi@gmail.com', '085667889665', '$2y$12$5z5RiJuRpKsRvxAghDJ/6OLHaTVbveE6YTvhyN76xxPumWrLfRgbC', 'pelanggan', '2026-12-24 14:34:59');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `idx_orders_dates` (`car_id`,`ambil`,`kembali`,`status`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_car` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
