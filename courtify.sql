-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2026 pada 08.41
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `courtify`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_log`
--

CREATE TABLE `audit_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `aksi`, `booking_id`, `waktu`) VALUES
(1, 1, 'Membuat booking', 1, '2026-11-24 06:59:40'),
(2, 1, 'Membatalkan booking', 1, '2026-11-25 02:31:36'),
(3, 1, 'Membuat booking', 2, '2026-11-25 02:36:54'),
(4, 3, 'Mengonfirmasi pembayaran', 2, '2026-11-25 05:40:01'),
(5, 3, 'Menyelesaikan booking', 2, '2026-11-25 05:40:09'),
(6, 3, 'Petugas membuat booking', 3, '2026-11-25 05:59:03'),
(7, 3, 'Mengonfirmasi pembayaran', 3, '2026-11-25 06:04:05'),
(8, 3, 'Menyelesaikan booking', 3, '2026-11-25 06:05:38'),
(9, 4, 'Login', NULL, '2026-11-25 14:01:55'),
(10, 4, 'Ekspor laporan pendapatan', NULL, '2026-11-25 14:02:21'),
(11, 1, 'Login', NULL, '2026-11-25 14:03:53'),
(12, 1, 'Login', NULL, '2026-11-25 14:27:54'),
(13, 1, 'Login', NULL, '2026-11-28 05:30:51'),
(14, 1, 'Login', NULL, '2026-11-28 05:32:49'),
(15, 4, 'Login', NULL, '2026-11-28 05:34:49'),
(16, 3, 'Login', NULL, '2026-11-28 05:52:22'),
(17, 1, 'Login', NULL, '2026-11-28 05:53:18'),
(18, 2, 'Login', NULL, '2026-11-28 05:53:45'),
(19, 3, 'Login', NULL, '2026-11-28 07:30:57'),
(20, 1, 'Login', NULL, '2026-11-28 08:26:46'),
(21, 1, 'Membuat booking', 4, '2026-11-28 08:27:31'),
(22, 3, 'Login', NULL, '2026-11-28 08:28:21'),
(23, 3, 'Mengonfirmasi pembayaran', 4, '2026-11-28 08:28:37'),
(24, 3, 'Petugas membatalkan booking', 4, '2026-11-28 08:29:04'),
(25, 1, 'Login', NULL, '2026-11-28 08:29:18'),
(26, 4, 'Login', NULL, '2026-11-28 08:29:31'),
(27, 4, 'Login', NULL, '2026-11-28 10:15:46'),
(28, 4, 'Login', NULL, '2026-11-28 11:04:39'),
(29, 1, 'Login', NULL, '2026-11-28 11:05:01'),
(30, 3, 'Login', NULL, '2026-11-28 11:05:17'),
(31, 1, 'Login', NULL, '2026-11-28 11:05:28'),
(32, 4, 'Login', NULL, '2026-11-28 11:05:38'),
(33, 4, 'Ekspor laporan pendapatan', NULL, '2026-11-28 11:08:51'),
(34, 4, 'Login', NULL, '2026-11-30 02:04:25'),
(35, 1, 'Login', NULL, '2026-11-30 02:04:37'),
(36, 1, 'Membuat booking', 5, '2026-11-30 02:05:20'),
(37, 4, 'Login', NULL, '2026-11-30 02:05:58'),
(38, 3, 'Login', NULL, '2026-11-30 02:06:21'),
(39, 3, 'Mengonfirmasi pembayaran', 5, '2026-11-30 02:06:39'),
(40, 3, 'Menyelesaikan booking', 5, '2026-11-30 02:06:52'),
(41, 4, 'Login', NULL, '2026-11-30 02:07:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_booking` varchar(30) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `lapangan_id` bigint(20) UNSIGNED NOT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `durasi_jam` decimal(5,2) NOT NULL,
  `total_biaya` decimal(12,2) NOT NULL,
  `status` enum('menunggu_pembayaran','dibayar','dibatalkan','selesai') NOT NULL DEFAULT 'menunggu_pembayaran',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id`, `kode_booking`, `user_id`, `lapangan_id`, `dibuat_oleh`, `tanggal`, `jam_mulai`, `jam_selesai`, `durasi_jam`, `total_biaya`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CRT-20261124-S6IWDZ', 1, 6, 1, '2026-11-24', '21:00:00', '22:00:00', 1.00, 120000.00, 'dibatalkan', '2026-11-24 06:59:40', '2026-11-25 02:31:36'),
(2, 'CRT-20261125-F6MIZK', 1, 3, 1, '2026-11-25', '11:00:00', '15:00:00', 4.00, 600000.00, 'selesai', '2026-11-25 02:36:54', '2026-11-25 05:40:09'),
(3, 'CRT-20261125-PSG1TX', 2, 1, 3, '2026-11-25', '15:00:00', '16:00:00', 1.00, 100000.00, 'selesai', '2026-11-25 05:59:03', '2026-11-25 06:05:38'),
(4, 'CRT-20261128-JHKPZR', 1, 2, 1, '2026-11-28', '16:00:00', '17:00:00', 1.00, 60000.00, 'dibatalkan', '2026-11-28 08:27:31', '2026-11-28 08:29:04'),
(5, 'CRT-20261130-A2FBIG', 1, 2, 1, '2026-11-30', '10:00:00', '13:00:00', 3.00, 150000.00, 'selesai', '2026-11-30 02:05:20', '2026-11-30 02:06:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_lapangan`
--

CREATE TABLE `jenis_lapangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_jenis` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_lapangan`
--

INSERT INTO `jenis_lapangan` (`id`, `nama_jenis`, `created_at`, `updated_at`) VALUES
(1, 'sepak bola', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(2, 'mini soccer', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(3, 'futsal', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(4, 'voli', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(5, 'tennis', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(6, 'padel', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(7, 'badminton', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(8, 'Kolam Renang', '2026-11-24 02:01:35', '2026-11-24 02:01:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan`
--

CREATE TABLE `lapangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis_id` bigint(20) UNSIGNED NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `jam_buka` time NOT NULL,
  `jam_tutup` time NOT NULL,
  `jam_mulai_lampu` time NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lapangan`
--

INSERT INTO `lapangan` (`id`, `jenis_id`, `nama_lapangan`, `gambar`, `jam_buka`, `jam_tutup`, `jam_mulai_lampu`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'Futsal A', 'lapangan/95zYFudNg0EFAbyqjU4fg24KQHcvRcSzZUPeRHo0.jpg', '08:00:00', '22:00:00', '17:00:00', 'aktif', '2026-11-23 05:44:08', '2026-11-28 05:52:06'),
(2, 7, 'Badminton A', 'lapangan/4F50iYSZUbRK0bddJjXFikIz5ajNKErjxxzhEEbk.jpg', '08:00:00', '22:00:00', '17:00:00', 'aktif', '2026-11-23 05:44:08', '2026-11-28 05:46:12'),
(3, 6, 'Padel A', 'lapangan/5NhJfk0KGiNHNxGr5XXf6rf1sKw1dKdyImMGpleQ.jpg', '08:00:00', '22:00:00', '17:00:00', 'aktif', '2026-11-23 05:44:08', '2026-11-28 05:48:48'),
(4, 7, 'Badminton B', 'lapangan/OHOLYOxDIVrXGUUFz1KYSx11r5fDfm6zbdadEvkN.jpg', '08:00:00', '22:00:00', '17:00:00', 'aktif', '2026-11-23 18:20:16', '2026-11-28 05:45:30'),
(6, 7, 'Badminton C', 'lapangan/h41iuimpT3HkkyaRLy15gBB4qI2gcCqBtI1easy6.jpg', '08:00:00', '22:00:00', '17:00:00', 'aktif', '2026-11-23 18:49:04', '2026-11-28 05:47:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_11_23_115533_create_jenis_lapangan_table', 1),
(3, '2026_11_23_115542_create_lapangan_table', 1),
(4, '2026_11_23_115551_create_tarif_table', 1),
(5, '2026_11_23_115559_create_booking_table', 1),
(6, '2026_11_23_115606_create_audit_log_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarif`
--

CREATE TABLE `tarif` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lapangan_id` bigint(20) UNSIGNED NOT NULL,
  `tipe_hari` enum('weekday','weekend') NOT NULL,
  `pakai_lampu` tinyint(1) NOT NULL DEFAULT 0,
  `harga_per_jam` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tarif`
--

INSERT INTO `tarif` (`id`, `lapangan_id`, `tipe_hari`, `pakai_lampu`, `harga_per_jam`, `created_at`, `updated_at`) VALUES
(1, 1, 'weekday', 0, 100000.00, '2026-11-28 05:52:06', '2026-11-28 05:52:06'),
(2, 1, 'weekday', 1, 120000.00, '2026-11-28 05:52:06', '2026-11-28 05:52:06'),
(3, 1, 'weekend', 0, 130000.00, '2026-11-28 05:52:06', '2026-11-28 05:52:06'),
(4, 1, 'weekend', 1, 150000.00, '2026-11-28 05:52:06', '2026-11-28 05:52:06'),
(5, 2, 'weekday', 0, 50000.00, '2026-11-28 05:46:12', '2026-11-28 05:46:12'),
(6, 2, 'weekday', 1, 65000.00, '2026-11-28 05:46:12', '2026-11-28 05:46:12'),
(7, 2, 'weekend', 0, 60000.00, '2026-11-28 05:46:12', '2026-11-28 05:46:12'),
(8, 2, 'weekend', 1, 75000.00, '2026-11-28 05:46:12', '2026-11-28 05:46:12'),
(9, 3, 'weekday', 0, 150000.00, '2026-11-28 05:48:48', '2026-11-28 05:48:48'),
(10, 3, 'weekday', 1, 180000.00, '2026-11-28 05:48:48', '2026-11-28 05:48:48'),
(11, 3, 'weekend', 0, 180000.00, '2026-11-28 05:48:48', '2026-11-28 05:48:48'),
(12, 3, 'weekend', 1, 250000.00, '2026-11-28 05:48:48', '2026-11-28 05:48:48'),
(13, 4, 'weekday', 0, 100000.00, '2026-11-28 05:45:30', '2026-11-28 05:45:30'),
(14, 4, 'weekday', 1, 120000.00, '2026-11-28 05:45:30', '2026-11-28 05:45:30'),
(15, 4, 'weekend', 0, 140000.00, '2026-11-28 05:45:30', '2026-11-28 05:45:30'),
(16, 4, 'weekend', 1, 160000.00, '2026-11-28 05:45:30', '2026-11-28 05:45:30'),
(21, 6, 'weekday', 0, 100000.00, '2026-11-28 05:47:49', '2026-11-28 05:47:49'),
(22, 6, 'weekday', 1, 120000.00, '2026-11-28 05:47:49', '2026-11-28 05:47:49'),
(23, 6, 'weekend', 0, 130000.00, '2026-11-28 05:47:49', '2026-11-28 05:47:49'),
(24, 6, 'weekend', 1, 150000.00, '2026-11-28 05:47:49', '2026-11-28 05:47:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'penyewa',
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `no_hp`, `created_at`, `updated_at`) VALUES
(1, 'Penyewa Satu', 'penyewa1', '$2y$12$/UZX7qWxq6bKMcxUWdCwVuRj6twG5s2Jal1fUKckGFVItd6tKy1hC', 'penyewa', '081200000001', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(2, 'Penyewa Dua', 'penyewa2', '$2y$12$Uvw7EDsqr73dha3d7rmAyOL.HjwvN75ai2aiBbsUVLkX8TUptCfGi', 'penyewa', '081200000002', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(3, 'Petugas Satu', 'petugas1', '$2y$12$1P65wYYXBan2MMT4a6I4KuaH7/5OwM/5CGVQxgCY31TIa1UsBzbV2', 'petugas', '081200000003', '2026-11-23 05:44:08', '2026-11-23 05:44:08'),
(4, 'Administrator', 'admin', '$2y$12$H3wfQfXke0MpprzjsDWLOuk1ab9MvWYr9wB7ISe5Fqn98KKIZq3bi', 'admin', '081200000004', '2026-11-23 05:44:08', '2026-11-23 05:44:08');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_log_booking_id_foreign` (`booking_id`),
  ADD KEY `audit_log_user_id_waktu_index` (`user_id`,`waktu`),
  ADD KEY `audit_log_aksi_index` (`aksi`);

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_kode_booking_unique` (`kode_booking`),
  ADD KEY `booking_user_id_foreign` (`user_id`),
  ADD KEY `booking_dibuat_oleh_foreign` (`dibuat_oleh`),
  ADD KEY `booking_lapangan_id_tanggal_index` (`lapangan_id`,`tanggal`);

--
-- Indeks untuk tabel `jenis_lapangan`
--
ALTER TABLE `jenis_lapangan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_lapangan_nama_jenis_unique` (`nama_jenis`);

--
-- Indeks untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lapangan_jenis_id_foreign` (`jenis_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tarif`
--
ALTER TABLE `tarif`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tarif_lapangan_hari_lampu_unique` (`lapangan_id`,`tipe_hari`,`pakai_lampu`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jenis_lapangan`
--
ALTER TABLE `jenis_lapangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tarif`
--
ALTER TABLE `tarif`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_log_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `booking_lapangan_id_foreign` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`),
  ADD CONSTRAINT `booking_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD CONSTRAINT `lapangan_jenis_id_foreign` FOREIGN KEY (`jenis_id`) REFERENCES `jenis_lapangan` (`id`);

--
-- Ketidakleluasaan untuk tabel `tarif`
--
ALTER TABLE `tarif`
  ADD CONSTRAINT `tarif_lapangan_id_foreign` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
