-- Database Export for cPanel (MySQL / MariaDB)
-- Project: SIJITU (DaPol)
-- Target Database: poltekke_sijitu
-- Generated At: 2026-10-05 06:41:46

CREATE DATABASE IF NOT EXISTS `poltekke_sijitu` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `poltekke_sijitu`;

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Table structure for table `migrations`
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '2026_07_10_000001_create_admins_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_07_10_000002_create_alumni_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_07_10_000003_create_dokumen_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_07_10_000004_create_ijazah_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_07_10_000005_create_sessions_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_09_28_000001_create_pengembalian_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9, '2026_09_28_000002_make_dokumen_columns_nullable', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10, '2026_09_30_000001_update_dokumen_table_add_new_fields', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2026_10_02_000001_add_drive_link_to_dokumen_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12, '2026_10_02_000002_add_berkas_persyaratan_to_dokumen_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13, '2026_10_02_000003_add_username_to_admins_table', 1);

-- Table structure for table `admins`
DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`),
  UNIQUE KEY `admins_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `admins`
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`, `username`) VALUES (1, 'Admin D3 Keperawatan', 'admind3jkp@sijitu.local', '$2y$12$W1xB3lew5jyZTvsT3xpi9OX16n7iN8Z3FX/g49LdaHMXRZcFO5ba.', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45', 'AdminD3JKP');
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`, `username`) VALUES (2, 'Admin Sarjana Terapan Keperawatan', 'adminstrjkp@sijitu.local', '$2y$12$o5FJ/ejfTjel0JOmRGQBROudiWDt0.UGm0.yNj88MfD9A7bcbHUay', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45', 'AdminStrJKP');
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`, `username`) VALUES (3, 'Admin Profesi Ners Keperawatan', 'adminnersjkp@sijitu.local', '$2y$12$vSK7MuwfS6kXAj0IFC8akOx0oHo0Ohxlmd2nX3tA7BJOJfaqiEMa2', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45', 'AdminNersJKP');

-- Table structure for table `alumni`
DROP TABLE IF EXISTS `alumni`;
CREATE TABLE IF NOT EXISTS `alumni` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nisn` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tahun_lulus` varchar(255) NOT NULL,
  `jurusan` varchar(255) NOT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `alumni_nisn_unique` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `alumni`
INSERT INTO `alumni` (`id`, `nomor_registrasi`, `nama`, `nim`, `nik`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `program_studi`, `jurusan`, `tahun_masuk`, `tahun_lulus`, `email`, `no_hp`, `alamat`, `status_verifikasi`, `catatan_admin`, `created_at`, `updated_at`) VALUES (1, 'ALM-2026-000001', 'I Putu Gede Artawan', 'P07124219001', 5103011205990001, 'Denpasar', '1999-05-12 00:00:00', 'Laki-laki', 'D4 Kebidanan', 'Kebidanan', 2019, 2023, 'putuartawan@gmail.com', '081234567890', 'Jl. Sudirman No. 12 Denpasar, Bali', 'Sudah Diverifikasi', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45');
INSERT INTO `alumni` (`id`, `nomor_registrasi`, `nama`, `nim`, `nik`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `program_studi`, `jurusan`, `tahun_masuk`, `tahun_lulus`, `email`, `no_hp`, `alamat`, `status_verifikasi`, `catatan_admin`, `created_at`, `updated_at`) VALUES (2, 'ALM-2026-000002', 'Ni Made Rai Saraswati', 'P07120219015', 5104024810000002, 'Gianyar', '2000-10-18 00:00:00', 'Perempuan', 'D3 Keperawatan', 'Keperawatan', 2019, 2022, 'saraswati.made@gmail.com', '082145678901', 'Jl. Raya Ubud No. 45 Gianyar, Bali', 'Sudah Diverifikasi', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45');

-- Table structure for table `dokumen`
DROP TABLE IF EXISTS `dokumen`;
CREATE TABLE IF NOT EXISTS `dokumen` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `alumni_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_dokumen` varchar(255) DEFAULT NULL,
  `nomor_dokumen` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `drive_link` text DEFAULT NULL,
  `berkas_persyaratan` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'tersedia',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_alumni_id_foreign` (`alumni_id`),
  CONSTRAINT `dokumen_alumni_id_foreign` FOREIGN KEY (`alumni_id`) REFERENCES `alumni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `dokumen`
INSERT INTO `dokumen` (`id`, `alumni_id`, `pas_foto`, `surat_bebas_pustaka`, `tracer_kemenkes`, `tracer_poltekkes`, `created_at`, `updated_at`, `tracer_study`, `keabsahan_data`, `pengembalian_toga`, `bank_ijazah`, `pas_foto_status`, `pas_foto_catatan`, `tracer_study_status`, `tracer_study_catatan`, `surat_bebas_pustaka_status`, `surat_bebas_pustaka_catatan`, `keabsahan_data_status`, `keabsahan_data_catatan`, `pengembalian_toga_status`, `pengembalian_toga_catatan`, `bank_ijazah_status`, `bank_ijazah_catatan`, `drive_link`, `drive_link_status`, `drive_link_catatan`, `berkas_persyaratan`, `berkas_persyaratan_status`, `berkas_persyaratan_catatan`) VALUES (1, 1, 'pas_foto/sample.jpg', 'surat_bebas_pustaka/sample.pdf', 'tracer_kemenkes/sample.pdf', 'tracer_poltekkes/sample.pdf', '2026-10-05 06:41:45', '2026-10-05 06:41:45', NULL, NULL, NULL, NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, NULL, 'Menunggu Verifikasi', NULL, NULL, 'Menunggu Verifikasi', NULL);
INSERT INTO `dokumen` (`id`, `alumni_id`, `pas_foto`, `surat_bebas_pustaka`, `tracer_kemenkes`, `tracer_poltekkes`, `created_at`, `updated_at`, `tracer_study`, `keabsahan_data`, `pengembalian_toga`, `bank_ijazah`, `pas_foto_status`, `pas_foto_catatan`, `tracer_study_status`, `tracer_study_catatan`, `surat_bebas_pustaka_status`, `surat_bebas_pustaka_catatan`, `keabsahan_data_status`, `keabsahan_data_catatan`, `pengembalian_toga_status`, `pengembalian_toga_catatan`, `bank_ijazah_status`, `bank_ijazah_catatan`, `drive_link`, `drive_link_status`, `drive_link_catatan`, `berkas_persyaratan`, `berkas_persyaratan_status`, `berkas_persyaratan_catatan`) VALUES (2, 2, 'pas_foto/sample.jpg', 'surat_bebas_pustaka/sample.pdf', 'tracer_kemenkes/sample.pdf', 'tracer_poltekkes/sample.pdf', '2026-10-05 06:41:45', '2026-10-05 06:41:45', NULL, NULL, NULL, NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, 'Menunggu Verifikasi', NULL, NULL, 'Menunggu Verifikasi', NULL, NULL, 'Menunggu Verifikasi', NULL);

-- Table structure for table `ijazah`
DROP TABLE IF EXISTS `ijazah`;
CREATE TABLE IF NOT EXISTS `ijazah` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `alumni_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_ijazah` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'belum_diambil',
  `file_ijazah` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ijazah_alumni_id_foreign` (`alumni_id`),
  CONSTRAINT `ijazah_alumni_id_foreign` FOREIGN KEY (`alumni_id`) REFERENCES `alumni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `ijazah`
INSERT INTO `ijazah` (`id`, `alumni_id`, `status`, `tanggal_siap`, `tanggal_diambil`, `lokasi_pengambilan`, `jam_operasional`, `keterangan`, `created_at`, `updated_at`) VALUES (1, 1, 'Siap Diambil', '2026-10-05 06:41:45', NULL, 'Gedung Direktorat Poltekkes Denpasar', '08:00 - 15:00 WITA', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45');
INSERT INTO `ijazah` (`id`, `alumni_id`, `status`, `tanggal_siap`, `tanggal_diambil`, `lokasi_pengambilan`, `jam_operasional`, `keterangan`, `created_at`, `updated_at`) VALUES (2, 2, 'Siap Diambil', '2026-10-05 06:41:45', NULL, 'Gedung Direktorat Poltekkes Denpasar', '08:00 - 15:00 WITA', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45');

-- Table structure for table `pengembalian`
DROP TABLE IF EXISTS `pengembalian`;
CREATE TABLE IF NOT EXISTS `pengembalian` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `dokumen_id` bigint(20) UNSIGNED NOT NULL,
  `alumni_id` bigint(20) UNSIGNED NOT NULL,
  `nama_peminjam` varchar(255) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'dipinjam',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengembalian_dokumen_id_foreign` (`dokumen_id`),
  KEY `pengembalian_alumni_id_foreign` (`alumni_id`),
  CONSTRAINT `pengembalian_dokumen_id_foreign` FOREIGN KEY (`dokumen_id`) REFERENCES `dokumen` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengembalian_alumni_id_foreign` FOREIGN KEY (`alumni_id`) REFERENCES `alumni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `pengembalian`
INSERT INTO `pengembalian` (`id`, `alumni_id`, `pengambilan_ijazah_file`, `pengambilan_ijazah_status`, `pengambilan_ijazah_catatan`, `pengembalian_toga_file`, `pengembalian_toga_status`, `pengembalian_toga_catatan`, `bank_ijazah_file`, `bank_ijazah_status`, `bank_ijazah_catatan`, `foto_ijazah_file`, `foto_ijazah_status`, `foto_ijazah_catatan`, `bukti_transkrip_file`, `bukti_transkrip_status`, `bukti_transkrip_catatan`, `sertifikat_profesi_file`, `sertifikat_profesi_status`, `sertifikat_profesi_catatan`, `skpi_file`, `skpi_status`, `skpi_catatan`, `foto_wisuda_file`, `foto_wisuda_status`, `foto_wisuda_catatan`, `kartu_ikapode_file`, `kartu_ikapode_status`, `kartu_ikapode_catatan`, `created_at`, `updated_at`) VALUES (1, 1, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45');
INSERT INTO `pengembalian` (`id`, `alumni_id`, `pengambilan_ijazah_file`, `pengambilan_ijazah_status`, `pengambilan_ijazah_catatan`, `pengembalian_toga_file`, `pengembalian_toga_status`, `pengembalian_toga_catatan`, `bank_ijazah_file`, `bank_ijazah_status`, `bank_ijazah_catatan`, `foto_ijazah_file`, `foto_ijazah_status`, `foto_ijazah_catatan`, `bukti_transkrip_file`, `bukti_transkrip_status`, `bukti_transkrip_catatan`, `sertifikat_profesi_file`, `sertifikat_profesi_status`, `sertifikat_profesi_catatan`, `skpi_file`, `skpi_status`, `skpi_catatan`, `foto_wisuda_file`, `foto_wisuda_status`, `foto_wisuda_catatan`, `kartu_ikapode_file`, `kartu_ikapode_status`, `kartu_ikapode_catatan`, `created_at`, `updated_at`) VALUES (2, 2, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, NULL, 'Belum Upload', NULL, '2026-10-05 06:41:45', '2026-10-05 06:41:45');

-- Table structure for table `sessions`
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `cache`
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `cache_locks`
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `jobs`
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `job_batches`
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `failed_jobs`
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;
COMMIT;