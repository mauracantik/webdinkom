-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 09:15 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webdinkom`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint UNSIGNED NOT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deadline` datetime DEFAULT NULL,
  `status` enum('published','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-op|10.100.0.181', 'i:1;', 1792635553),
('laravel-cache-op|10.100.0.181:timer', 'i:1792635553;', 1792635553),
('laravel-cache-opd_setda|10.100.0.120', 'i:1;', 1792979419),
('laravel-cache-opd_setda|10.100.0.120:timer', 'i:1792979419;', 1792979419),
('laravel-cache-setda_dinkom|10.100.0.153', 'i:1;', 1794538833),
('laravel-cache-setda_dinkom|10.100.0.153:timer', 'i:1794538833;', 1794538833);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `period_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `weight` decimal(5,2) NOT NULL DEFAULT '0.00',
  `is_scored` tinyint(1) NOT NULL DEFAULT '1',
  `deadline` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `period_id`, `name`, `description`, `weight`, `is_scored`, `deadline`, `is_active`, `created_at`, `updated_at`) VALUES
(5, 1, 'Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Rincian Laporan Akses Informasi Badan Publik', '100.00', 1, '2026-12-22 09:03:00', 1, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(6, 1, 'Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Profil Pimpinan', '100.00', 1, '2026-12-22 23:59:00', 1, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(7, 1, 'Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Deskripsi Kegiatan dan Kinerja', '100.00', 1, '2026-12-23 23:59:00', 1, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(8, 1, 'Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Mekanisme Hak Perolehan Informasi di Badan Publik', '100.00', 1, '2026-12-22 09:08:00', 1, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(9, 1, 'Informasi Mengenai Keuangan Badan Publik', 'Laporan Keuangan', '100.00', 1, '2026-12-23 23:59:00', 1, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(10, 1, 'Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Laporan Tata Cara Pengaduan', '100.00', 1, '2026-12-22 09:11:00', 1, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(11, 1, 'Informasi mengenai Regulasi Badan Publik', 'Berkas Regulasi', '100.00', 1, '2026-12-22 09:14:00', 1, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(12, 1, 'Informasi tentang Kepegawaian', 'Kepegawaian Unit Kerja', '100.00', 1, '2026-12-22 09:16:00', 1, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(13, 1, 'Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Prosedur Peringatan Dini/Keadaan Darurat Badan Publik', '100.00', 1, '2026-12-22 09:18:00', 1, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(14, 1, 'Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Layanan Dukungan Disabilitas', '100.00', 1, '2026-12-22 09:19:00', 1, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(15, 1, 'Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Penetapan SK DIP & DIK', '100.00', 1, '2026-12-22 09:23:00', 1, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(16, 1, 'Informasi yang Berkaitan dengan Profil Badan Publik', NULL, '8.00', 1, '2026-12-26 23:59:00', 1, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(23, NULL, 'Informasi Berkala', 'Informasi yang wajib diperbarui dan diumumkan secara berkala oleh Badan Publik.', '0.00', 1, '2027-01-24 06:25:05', 1, '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(24, NULL, 'Informasi Wajib Sedia Setiap Saat', 'Informasi yang harus siap sedia sewaktu-waktu diminta oleh publik atau PPID.', '0.00', 1, '2027-01-24 06:25:05', 1, '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(25, NULL, 'Pengadaan Barang dan Jasa', 'Transparansi proses perencanaan dan pengadaan barang/jasa.', '0.00', 1, '2027-01-24 06:25:05', 1, '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(26, NULL, 'Pengelolaan Kanal Publik & Aduan', 'Keaktifan dan keterbukaan informasi pada portal resmi dan media sosial.', '0.00', 1, '2027-01-24 06:25:05', 1, '2026-11-23 23:25:05', '2026-11-23 23:25:05');

-- --------------------------------------------------------

--
-- Table structure for table `compliance_notifications`
--

CREATE TABLE `compliance_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `opd_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `type` enum('h_minus_3','h_minus_2','h_day') COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `sent_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `indicators`
--

CREATE TABLE `indicators` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `weight` decimal(5,2) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indicators`
--

INSERT INTO `indicators` (`id`, `category_id`, `name`, `description`, `weight`, `created_at`, `updated_at`) VALUES
(11, 5, 'Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', NULL, '2.00', '2026-10-21 19:05:06', '2026-11-10 21:53:52'),
(13, 5, 'Menyampaikan Jumlah permohonan informasi publik yang diterima', NULL, '2.00', '2026-10-21 19:05:43', '2026-11-10 21:53:42'),
(14, 5, 'Menyampaikan Waktu yang diperlukan dalam memenuhi setiap permohonan informasi publik', NULL, '2.00', '2026-10-21 19:06:12', '2026-11-10 21:53:32'),
(15, 5, 'Menyampaikan Jumlah permohonan informasi publik yang dikabulkan sebagian atau seluruhnya', NULL, '2.00', '2026-10-21 19:06:42', '2026-11-10 21:53:24'),
(17, 5, 'Menyampaikan  Alasan penolakan permohonan informasi publik.', NULL, '2.00', '2026-10-21 19:07:12', '2026-11-10 21:53:12'),
(21, 8, 'Menyampaikan Tata Cara Memperoleh Informasi Publik', NULL, '3.00', '2026-10-21 19:09:32', '2026-11-10 23:16:54'),
(22, 8, 'Menyampaikan Tata Cara Mengajukan Keberatan atas Permohonan Informasi Publik', NULL, '3.00', '2026-10-21 19:09:51', '2026-11-10 23:17:11'),
(23, 8, 'Tata Cara Proses Penyelesaian Sengketa Informasi Publik Berikut Pihak-pihak yang Bertanggungjawab yang dapat dihubungi', NULL, '3.00', '2026-10-21 19:10:39', '2026-11-10 23:17:25'),
(24, 9, 'Menyampaikan informasi laporan keuangan hasil audit LRA 2026', 'PDF', '5.00', '2026-10-21 19:10:55', '2026-11-10 23:20:48'),
(25, 8, 'Menyediakan Form Permohonan dan Keberatan', NULL, '3.00', '2026-10-21 19:11:12', '2026-11-10 23:17:39'),
(26, 9, 'Menyampaikan informasi laporan keuangan hasil audit Catatan Atas Laporan Keuangan (CALK) 2026', 'PDF', '5.00', '2026-10-21 19:11:15', '2026-11-10 23:21:05'),
(27, 9, 'Menyampaikan informasi laporan keuangan hasil audit Neraca 2026', 'PDF', '5.00', '2026-10-21 19:11:42', '2026-11-10 23:21:59'),
(28, 9, 'Menyampaikan informasi laporan keuangan hasil audit Daftar Aset Tahun 2026', 'PDF', '5.00', '2026-10-21 19:12:00', '2026-11-10 23:22:19'),
(29, 10, 'Menyampaikan alur/skema pengaduan (tata cara)', NULL, '2.00', '2026-10-21 19:12:25', '2026-11-10 21:59:53'),
(31, 10, 'Menyampaikan kontak pengaduan', NULL, '2.00', '2026-10-21 19:13:42', '2026-11-10 22:00:11'),
(33, 9, '\'Menyampaikan informasi keuangan tahun 2026 dalam bentuk DPA atau sejenisnya (APBD Murni)', 'PDF', '5.00', '2026-10-21 19:16:38', '2026-11-10 23:27:43'),
(34, 9, '\'Menyampaikan informasi keuangan tahun 2026 dalam bentuk RKA atau sejenisnya (APBD Murni)', 'PDF', '5.00', '2026-10-21 19:16:52', '2026-11-10 23:28:02'),
(35, 9, '\'Menyediakan informasi keuangan bentuk lainnya tahun 2026 (RKO, RAB dan sejenisnya)', 'PDF', '5.00', '2026-10-21 19:17:09', '2026-11-10 23:28:19'),
(38, 14, 'SOP Pelayanan Informasi untuk Penyandang Disabilitas', NULL, '2.00', '2026-10-21 19:20:39', '2026-11-10 23:12:05'),
(39, 14, 'Website Mendukung Aksesibilitas Bagi Penyandang Disabilitas', NULL, '2.00', '2026-10-21 19:21:57', '2026-11-10 23:12:16'),
(40, 15, 'Penetapan SK DIP Tahun 2026', NULL, '2.00', '2026-10-21 19:24:30', '2026-11-10 23:11:35'),
(41, 15, 'Penetapan SK DIK Tahun 2026', NULL, '2.00', '2026-10-21 19:25:57', '2026-11-10 23:11:47'),
(42, 13, 'SOP atau Video Safety Briefing', NULL, '2.00', '2026-10-21 19:29:14', '2026-11-10 23:12:39'),
(43, 12, 'Informasi tentang kepegawaian pada unit kerja', NULL, '2.00', '2026-10-21 19:31:39', '2026-11-10 23:15:37'),
(44, 11, 'Menyampaikan daftar peraturan, keputusan, dan/atau kebijakan yang telah ditetapkan', NULL, '2.00', '2026-10-21 19:33:57', '2026-11-10 23:16:21'),
(45, 16, 'Menyampaikan informasi terkait alamat lengkap Badan Publik, dengan mencakup nama jalan, nomor, kota/kab, provinsi, kode pos, no.tlp/fax dan alamat email/webmail', NULL, '1.00', '2026-10-29 18:45:19', '2026-11-23 01:28:40'),
(46, 16, 'Menyampaikan informasi terkait tugas dan fungsi Badan Publik', NULL, '2.00', '2026-10-29 18:46:14', '2026-10-29 18:46:14'),
(47, 16, 'Menyampaikan informasi terkait struktur organisasi Badan Publik sampai dengan dua tingkat kebawah', NULL, '2.00', '2026-10-29 18:46:24', '2026-10-29 18:46:24'),
(48, 16, 'Menyampaikan informasi terkait profil dan struktur PPID  Badan Publik', NULL, '2.00', '2026-10-29 18:46:33', '2026-10-29 18:46:33'),
(50, 6, 'Menyampaikan informasi terkait profil singkat Pimpinan  Badan Publik', NULL, '2.00', '2026-10-29 18:47:35', '2026-10-29 18:47:35'),
(63, 7, 'Menyampaikan informasi tentang program/kegiatan yang sedang dan atau telah dijalankan di tahun 2026', 'Meliputi:\r\n- Nama Program/Kegiatan\r\n- Penanggungjawab/Pelaksana Kegiatan\r\n- Jadwal Kegiatan/Program', '9.00', '2026-11-10 23:15:18', '2026-11-10 23:15:18'),
(64, 7, 'Menyampaikan informasi tentang agenda terkait pelaksanaan tugas Badan Publik di tahun 2026', NULL, '3.00', '2026-11-10 23:19:00', '2026-11-10 23:19:00'),
(65, 7, 'Menyampaikan informasi kinerja dalam bentuk Laporan Akuntabilitas Kinerja Tahun (LAKIP) / SAKIP / LKJIP 2025 atau sejenisnya', NULL, '3.00', '2026-11-10 23:20:11', '2026-11-10 23:20:11'),
(66, 23, 'Rencana Kerja & Anggaran (RKA/DPA)', 'Dokumen DPA murni / perubahan tahun anggaran berjalan.', '10.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(67, 23, 'Laporan Realisasi Anggaran (LRA)', 'Laporan realisasi fisik dan keuangan per semester/triwulan.', '10.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(68, 23, 'Laporan Kinerja Instansi Pemerintah (LKjIP)', 'Dokumen evaluasi capaian target kinerja tahunan.', '10.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(69, 24, 'Daftar Informasi Publik (DIP)', 'SK Penetapan DIP tahun berjalan yang telah dimutakhirkan.', '10.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(70, 24, 'Profil & Struktur Pejabat PPID Pelaksana', 'SK tim pengelola informasi dan bagan struktur organisasi.', '8.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(71, 24, 'Standar Operasional Prosedur (SOP) Layanan', 'SOP permohonan informasi publik dan pengajuan keberatan.', '9.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(72, 24, 'Rencana Strategis (Renstra)', 'Dokumen perencanaan jangka menengah (Renstra OPD 5 tahun).', '8.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(73, 25, 'Rencana Umum Pengadaan (RUP)', 'Tangkapan layar/tautan pengumuman RUP pada SiRUP LKPP.', '8.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(74, 25, 'Daftar Paket Kontrak Pengadaan Selesai', 'Daftar paket pengadaan langsung / lelang tahun berjalan.', '7.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(75, 26, 'Pembaruan Informasi Website Resmi', 'Adanya rilis berita kegiatan dan update dokumen pada portal resmi.', '10.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05'),
(76, 26, 'Layanan Aduan Masyarakat (SP4N Lapor/Medsos)', 'Publikasi rekap dan respon cepat tindak lanjut aduan publik.', '10.00', '2026-11-23 23:25:05', '2026-11-23 23:25:05');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_opds_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000001_create_users_table', 1),
(4, '0001_01_01_000002_create_jobs_table', 1),
(5, '2026_09_18_061610_create_categories_table', 1),
(6, '2026_09_18_061620_create_indicators_table', 1),
(7, '2026_09_18_061638_create_submissions_table', 1),
(8, '2026_09_18_061646_create_announcements_table', 1),
(9, '2026_09_18_061656_create_compliance_notifications_table', 1),
(10, '2026_09_21_070929_create_sessions_table', 1),
(11, '2026_09_22_012840_create_news_table', 1),
(12, '2026_09_28_060051_create_opd_posts_table', 1),
(13, '2026_10_05_033657_create_notifications_table', 1),
(14, '2026_10_19_015247_add_details_to_opds_table', 1),
(15, '2026_11_24_020725_create_periods_and_link_to_categories', 2);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` date NOT NULL DEFAULT '2026-10-21',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `url`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(2, 3, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(3, 4, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(4, 5, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(5, 6, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(6, 7, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(7, 8, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(8, 9, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(9, 10, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(10, 11, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(11, 12, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(12, 13, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(13, 14, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(14, 15, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(15, 16, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(16, 17, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 18:59:26', '2026-10-26 20:19:01'),
(17, 18, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(18, 19, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(19, 20, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(20, 21, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(21, 22, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(22, 23, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(23, 24, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(24, 25, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(25, 26, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(26, 27, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(27, 28, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(28, 29, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(29, 30, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 18:59:26', '2026-10-21 18:59:26'),
(30, 2, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(31, 3, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(32, 4, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(33, 5, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(34, 6, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(35, 7, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(36, 8, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(37, 9, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(38, 10, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(39, 11, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(40, 12, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(41, 13, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(42, 14, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(43, 15, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(44, 16, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(45, 17, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:03:51', '2026-10-26 20:19:03'),
(46, 18, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(47, 19, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(48, 20, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(49, 21, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(50, 22, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(51, 23, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(52, 24, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(53, 25, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(54, 26, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(55, 27, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(56, 28, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(57, 29, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(58, 30, 'Kategori Penilaian Baru: Informasi mengenai Laporan Akses informasi Badan Publik 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:03:51', '2026-10-21 19:03:51'),
(59, 2, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(60, 3, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(61, 4, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(62, 5, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(63, 6, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(64, 7, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(65, 8, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(66, 9, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(67, 10, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(68, 11, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(69, 12, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(70, 13, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(71, 14, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(72, 15, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(73, 16, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(74, 17, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:06:36', '2026-10-26 20:19:04'),
(75, 18, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(76, 19, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(77, 20, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(78, 21, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(79, 22, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(80, 23, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(81, 24, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(82, 25, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(83, 26, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(84, 27, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(85, 28, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(86, 29, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(87, 30, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Pimpinan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:06:36', '2026-10-21 19:06:36'),
(88, 2, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(89, 3, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(90, 4, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(91, 5, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(92, 6, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(93, 7, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(94, 8, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(95, 9, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(96, 10, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(97, 11, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(98, 12, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(99, 13, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(100, 14, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(101, 15, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(102, 16, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(103, 17, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:08:05', '2026-10-26 20:19:05'),
(104, 18, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(105, 19, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(106, 20, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(107, 21, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(108, 22, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(109, 23, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(110, 24, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(111, 25, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(112, 26, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(113, 27, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(114, 28, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(115, 29, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(116, 30, 'Kategori Penilaian Baru: Informasi Mengenai Kegiatan dan Kinerja Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:05', '2026-10-21 19:08:05'),
(117, 2, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(118, 3, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(119, 4, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(120, 5, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(121, 6, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(122, 7, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(123, 8, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(124, 9, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(125, 10, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(126, 11, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(127, 12, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(128, 13, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(129, 14, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(130, 15, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(131, 16, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(132, 17, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:08:49', '2026-10-26 20:19:06'),
(133, 18, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(134, 19, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(135, 20, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(136, 21, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(137, 22, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(138, 23, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(139, 24, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(140, 25, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(141, 26, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(142, 27, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(143, 28, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(144, 29, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(145, 30, 'Kategori Penilaian Baru: Informasi mengenai Hak Memperoleh Informasi di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:08:49', '2026-10-21 19:08:49'),
(146, 2, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(147, 3, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(148, 4, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(149, 5, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(150, 6, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(151, 7, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(152, 8, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(153, 9, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(154, 10, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(155, 11, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(156, 12, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(157, 13, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(158, 14, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(159, 15, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(160, 16, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(161, 17, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:09:57', '2026-10-26 20:19:11'),
(162, 18, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(163, 19, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(164, 20, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(165, 21, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(166, 22, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(167, 23, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(168, 24, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(169, 25, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(170, 26, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(171, 27, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(172, 28, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(173, 29, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57'),
(174, 30, 'Kategori Penilaian Baru: Informasi Mengenai Keuangan Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:09:57', '2026-10-21 19:09:57');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `url`, `is_read`, `created_at`, `updated_at`) VALUES
(175, 2, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(176, 3, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(177, 4, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(178, 5, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(179, 6, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(180, 7, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(181, 8, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(182, 9, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(183, 10, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(184, 11, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(185, 12, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(186, 13, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(187, 14, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(188, 15, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(189, 16, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(190, 17, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:12:01', '2026-10-26 20:18:23'),
(191, 18, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(192, 19, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(193, 20, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(194, 21, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(195, 22, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(196, 23, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(197, 24, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(198, 25, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(199, 26, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(200, 27, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(201, 28, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(202, 29, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(203, 30, 'Kategori Penilaian Baru: Informasi mengenai Laporan Tata Cara Pengaduan Penyalahgunaan Wewenang atau Pelanggaran di Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:12:01', '2026-10-21 19:12:01'),
(204, 2, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(205, 3, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(206, 4, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(207, 5, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(208, 6, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(209, 7, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(210, 8, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(211, 9, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(212, 10, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(213, 11, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(214, 12, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(215, 13, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(216, 14, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(217, 15, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(218, 16, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(219, 17, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:14:39', '2026-10-26 20:18:21'),
(220, 18, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(221, 19, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(222, 20, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(223, 21, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(224, 22, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(225, 23, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(226, 24, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(227, 25, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(228, 26, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(229, 27, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(230, 28, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(231, 29, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(232, 30, 'Kategori Penilaian Baru: Informasi mengenai Regulasi Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:14:39', '2026-10-21 19:14:39'),
(233, 2, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(234, 3, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(235, 4, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(236, 5, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(237, 6, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(238, 7, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(239, 8, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(240, 9, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(241, 10, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(242, 11, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(243, 12, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(244, 13, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(245, 14, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(246, 15, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(247, 16, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(248, 17, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:16:53', '2026-10-26 20:18:19'),
(249, 18, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(250, 19, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(251, 20, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(252, 21, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(253, 22, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(254, 23, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(255, 24, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(256, 25, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(257, 26, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(258, 27, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(259, 28, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(260, 29, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(261, 30, 'Kategori Penilaian Baru: Informasi tentang Kepegawaian', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:16:53', '2026-10-21 19:16:53'),
(262, 2, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(263, 3, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(264, 4, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(265, 5, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(266, 6, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(267, 7, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(268, 8, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(269, 9, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(270, 10, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(271, 11, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(272, 12, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(273, 13, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(274, 14, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(275, 15, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(276, 16, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(277, 17, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:18:51', '2026-10-26 20:18:18'),
(278, 18, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(279, 19, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(280, 20, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(281, 21, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(282, 22, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(283, 23, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(284, 24, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(285, 25, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(286, 26, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(287, 27, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(288, 28, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(289, 29, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(290, 30, 'Kategori Penilaian Baru: Informasi tentang Prosedur Peringatan dini dan Prosedur Evakuasi Keadaan Darurat di Setiap Kantor Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:18:51', '2026-10-21 19:18:51'),
(291, 2, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(292, 3, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(293, 4, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(294, 5, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(295, 6, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(296, 7, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(297, 8, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(298, 9, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(299, 10, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(300, 11, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(301, 12, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(302, 13, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(303, 14, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(304, 15, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(305, 16, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(306, 17, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:20:03', '2026-10-26 20:18:08'),
(307, 18, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(308, 19, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(309, 20, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(310, 21, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(311, 22, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(312, 23, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(313, 24, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(314, 25, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(315, 26, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(316, 27, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(317, 28, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(318, 29, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(319, 30, 'Kategori Penilaian Baru: Pelayanan Mendukung Aksesibilitas Bagi Penyandang Disabilitas', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:20:03', '2026-10-21 19:20:03'),
(320, 2, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(321, 3, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(322, 4, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(323, 5, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(324, 6, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(325, 7, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(326, 8, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(327, 9, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(328, 10, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(329, 11, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(330, 12, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(331, 13, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(332, 14, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(333, 15, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(334, 16, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(335, 17, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 1, '2026-10-21 19:23:22', '2026-10-26 20:18:06'),
(336, 18, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(337, 19, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(338, 20, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22');
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `url`, `is_read`, `created_at`, `updated_at`) VALUES
(339, 21, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(340, 22, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(341, 23, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(342, 24, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(343, 25, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(344, 26, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:22', '2026-10-21 19:23:22'),
(345, 27, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:23', '2026-10-21 19:23:23'),
(346, 28, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:23', '2026-10-21 19:23:23'),
(347, 29, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:23', '2026-10-21 19:23:23'),
(348, 30, 'Kategori Penilaian Baru: Telah menetapkan dan memutakhirkan secara berkala Daftar Informasi Publik dan Dikecualikan Tahun 2026', 'Kategori baru telah ditambahkan dengan bobot 100%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.181:8000/opd/dashboard', 0, '2026-10-21 19:23:23', '2026-10-21 19:23:23'),
(349, 2, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(350, 3, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(351, 4, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(352, 5, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(353, 6, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(354, 7, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(355, 8, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(356, 9, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(357, 10, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(358, 11, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(359, 12, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(360, 13, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(361, 14, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(362, 15, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(363, 16, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(364, 17, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(365, 18, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(366, 19, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(367, 20, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(368, 21, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(369, 22, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(370, 23, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(371, 24, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(372, 25, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(373, 26, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(374, 27, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(375, 28, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(376, 29, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(377, 30, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:04', '2026-10-29 18:45:04'),
(378, 2, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(379, 3, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(380, 4, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(381, 5, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(382, 6, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(383, 7, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(384, 8, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(385, 9, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(386, 10, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(387, 11, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(388, 12, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(389, 13, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(390, 14, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(391, 15, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(392, 16, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(393, 17, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(394, 18, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(395, 19, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(396, 20, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(397, 21, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(398, 22, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(399, 23, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(400, 24, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(401, 25, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(402, 26, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(403, 27, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(404, 28, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(405, 29, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(406, 30, 'Kategori Penilaian Baru: Informasi yang Berkaitan dengan Profil Badan Publik', 'Kategori baru telah ditambahkan dengan bobot 8%. Silakan periksa indikator dan kelengkapan bukti.', 'http://10.100.0.139:8000/opd/dashboard', 0, '2026-10-29 18:45:50', '2026-10-29 18:45:50'),
(407, 2, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(408, 3, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(409, 4, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(410, 5, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(411, 6, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(412, 7, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(413, 8, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(414, 9, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(415, 10, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:03', '2026-11-10 21:04:03'),
(416, 11, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(417, 12, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(418, 13, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(419, 14, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(420, 15, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(421, 16, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(422, 17, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(423, 18, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(424, 19, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(425, 20, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(426, 21, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(427, 22, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(428, 23, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(429, 24, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(430, 25, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(431, 26, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(432, 27, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(433, 28, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(434, 29, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04'),
(435, 30, 'Kategori Instrumen Baru: Laporan Layanan Informasi dan Dokumentasi (LLID) tahun 2025 yang telah dikirimkan ke Komisi Informasi', 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.', 'http://10.100.0.136:8000/opd/dashboard', 0, '2026-11-10 21:04:04', '2026-11-10 21:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `opds`
--

CREATE TABLE `opds` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_opd` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_opd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dinas',
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medsos` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opds`
--

INSERT INTO `opds` (`id`, `kode_opd`, `nama_opd`, `kategori`, `website`, `medsos`, `kontak`, `email`, `created_at`, `updated_at`) VALUES
(1, 'SETDA', 'SEKRETARIAT DAERAH KAB. BANYUMAS', 'Sekretariat', 'https://banyumaskab.go.id', NULL, NULL, 'setda@banyumaskab.go.id', '2026-10-20 23:09:54', '2026-10-20 23:09:54'),
(2, 'SETWAN', 'SEKRETARIAT DPRD KAB. BANYUMAS', 'Sekretariat', 'https://setwan.banyumaskab.go.id', NULL, NULL, 'setwan@banyumaskab.go.id', '2026-10-20 23:09:54', '2026-10-20 23:09:54'),
(3, 'INSPEKTORAT', 'INSPEKTORAT DAERAH KABUPATEN BANYUMAS', 'Badan', 'https://inspektorat.banyumaskab.go.id', NULL, NULL, 'inspektorat@banyumaskab.go.id', '2026-10-20 23:09:55', '2026-10-20 23:09:55'),
(4, 'BKPSDM', 'BADAN KEPEGAWAIAN PENGEMBANGAN SDM KAB. BANYUMAS', 'Badan', 'https://bkpsdm.banyumaskab.go.id', NULL, NULL, 'bkpsdm@banyumaskab.go.id', '2026-10-20 23:09:55', '2026-10-20 23:09:55'),
(5, 'BAKESBANGPOL', 'BADAN KESATUAN BANGSA DAN POLITIK KAB. BANYUMAS', 'Badan', 'https://kesbangpol.banyumaskab.go.id', NULL, NULL, 'bakesbangpol@banyumaskab.go.id', '2026-10-20 23:09:55', '2026-10-20 23:09:55'),
(6, 'BKAD', 'BADAN KEUANGAN DAN ASET DAERAH KAB. BANYUMAS', 'Badan', 'https://bkad.banyumaskab.go.id', NULL, NULL, 'bkad@banyumaskab.go.id', '2026-10-20 23:09:55', '2026-10-20 23:09:55'),
(7, 'BPBD', 'BADAN PENANGGULANGAN BENCANA DAERAH KAB. BANYUMAS', 'Badan', 'https://bpbd.banyumaskab.go.id', NULL, NULL, 'bpbd@banyumaskab.go.id', '2026-10-20 23:09:56', '2026-10-20 23:09:56'),
(8, 'BAPENDA', 'BADAN PENDAPATAN DAERAH KAB. BANYUMAS', 'Badan', 'https://bapenda.banyumaskab.go.id', NULL, NULL, 'bapenda@banyumaskab.go.id', '2026-10-20 23:09:56', '2026-10-20 23:09:56'),
(9, 'BAPPEDALITBANG', 'BADAN PERENCANAAN PEMBANGUNAN, PENELITIAN DAN PENGEMBANGAN DAERAH KAB. BANYUMAS', 'Badan', 'https://bappedalitbang.banyumaskab.go.id', NULL, NULL, 'bappedalitbang@banyumaskab.go.id', '2026-10-20 23:09:56', '2026-10-20 23:09:56'),
(10, 'DINARPUS', 'DINAS ARSIP DAN PERPUSTAKAAN KAB. BANYUMAS', 'Dinas', 'https://dinarpus.banyumaskab.go.id', NULL, NULL, 'dinarpus@banyumaskab.go.id', '2026-10-20 23:09:57', '2026-10-20 23:09:57'),
(11, 'DUKCAPIL', 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL KAB. BANYUMAS', 'Dinas', 'https://dindukcapil.banyumaskab.go.id', NULL, NULL, 'dukcapil@banyumaskab.go.id', '2026-10-20 23:09:57', '2026-10-20 23:09:57'),
(12, 'DINKES', 'DINAS KESEHATAN KAB. BANYUMAS', 'Dinas', 'https://dinkes.banyumaskab.go.id', NULL, NULL, 'dinkes@banyumaskab.go.id', '2026-10-20 23:09:57', '2026-10-20 23:09:57'),
(13, 'DINKOMINFO', 'DINAS KOMUNIKASI DAN INFORMATIKA KAB. BANYUMAS', 'Dinas', 'https://dinkominfo.banyumaskab.go.id', NULL, NULL, 'dinkominfo@banyumaskab.go.id', '2026-10-20 23:09:58', '2026-10-20 23:09:58'),
(14, 'DLH', 'DINAS LINGKUNGAN HIDUP KAB. BANYUMAS', 'Dinas', 'https://dlh.banyumaskab.go.id', NULL, NULL, 'dlh@banyumaskab.go.id', '2026-10-20 23:09:58', '2026-10-20 23:09:58'),
(15, 'DPU', 'DINAS PEKERJAAN UMUM KAB. BANYUMAS', 'Dinas', 'https://dpu.banyumaskab.go.id', NULL, NULL, 'dpu@banyumaskab.go.id', '2026-10-20 23:09:58', '2026-10-20 23:09:58'),
(16, 'DINPORABUDPAR', 'DINAS PEMUDA, OLAH RAGA, KEBUDAYAAN DAN PARIWISATA KAB. BANYUMAS', 'Dinas', 'https://dinporabudpar.banyumaskab.go.id', NULL, NULL, 'dinporabudpar@banyumaskab.go.id', '2026-10-20 23:09:59', '2026-10-20 23:09:59'),
(17, 'DPMPTSP', 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU KAB. BANYUMAS', 'Dinas', 'https://dpmptsp.banyumaskab.go.id', NULL, NULL, 'dpmptsp@banyumaskab.go.id', '2026-10-20 23:09:59', '2026-10-20 23:09:59'),
(18, 'DINDIK', 'DINAS PENDIDIKAN KAB. BANYUMAS', 'Dinas', 'https://dindik.banyumaskab.go.id', NULL, NULL, 'dindik@banyumaskab.go.id', '2026-10-20 23:09:59', '2026-10-20 23:09:59'),
(19, 'DPPKBP3A', 'DINAS PENGENDALIAN PENDUDUK DAN KB, PP DAN PA KAB. BANYUMAS', 'Dinas', 'https://dppkbp3a.banyumaskab.go.id', NULL, NULL, 'dppkbp3a@banyumaskab.go.id', '2026-10-20 23:10:00', '2026-10-20 23:10:00'),
(20, 'DISHUB', 'DINAS PERHUBUNGAN KAB. BANYUMAS', 'Dinas', 'https://dinhub.banyumaskab.go.id', NULL, NULL, 'dishub@banyumaskab.go.id', '2026-10-20 23:10:00', '2026-10-20 23:10:00'),
(21, 'DINKANNAK', 'DINAS PERIKANAN DAN PETERNAKAN KAB. BANYUMAS', 'Dinas', 'https://dinkannak.banyumaskab.go.id', NULL, NULL, 'dinkannak@banyumaskab.go.id', '2026-10-20 23:10:00', '2026-10-20 23:10:00'),
(22, 'DINPERINDAG', 'DINAS PERINDUSTRIAN DAN PERDAGANGAN KAB. BANYUMAS', 'Dinas', 'https://dinperindag.banyumaskab.go.id', NULL, NULL, 'dinperindag@banyumaskab.go.id', '2026-10-20 23:10:01', '2026-10-20 23:10:01'),
(23, 'DINPERTANKP', 'DINAS PERTANIAN DAN KETAHANAN PANGAN KAB. BANYUMAS', 'Dinas', 'https://dinpertankp.banyumaskab.go.id', NULL, NULL, 'dinpertankp@banyumaskab.go.id', '2026-10-20 23:10:01', '2026-10-20 23:10:01'),
(24, 'DINPERKIM', 'DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN KAB. BANYUMAS', 'Dinas', 'https://dinperkim.banyumaskab.go.id', NULL, NULL, 'dinperkim@banyumaskab.go.id', '2026-10-20 23:10:01', '2026-10-20 23:10:01'),
(25, 'DINSOSPERMASDES', 'DINAS SOSIAL DAN PEMBERDAYAAN MASYARAKAT DAN DESA KAB. BANYUMAS', 'Dinas', 'https://dinsospermasdes.banyumaskab.go.id', NULL, NULL, 'dinsospermasdes@banyumaskab.go.id', '2026-10-20 23:10:02', '2026-10-20 23:10:02'),
(26, 'DINNAKERKOPUKM', 'DINAS TENAGA KERJA, KOPERASI DAN USAHA KECIL DAN MENENGAH KAB. BANYUMAS', 'Dinas', 'https://dinnakerkopukm.banyumaskab.go.id', NULL, NULL, 'dinnakerkopukm@banyumaskab.go.id', '2026-10-20 23:10:02', '2026-10-20 23:10:02'),
(27, 'SATPOLPP', 'SATUAN POLISI PAMONG PRAJA KAB. BANYUMAS', 'Satuan', 'https://satpolpp.banyumaskab.go.id', NULL, NULL, 'satpolpp@banyumaskab.go.id', '2026-10-20 23:10:02', '2026-10-20 23:10:02'),
(28, 'RSUD_AJIBARANG', 'RUMAH SAKIT UMUM DAERAH AJIBARANG', 'RSUD', 'https://rsudajibarang.banyumaskab.go.id', NULL, NULL, 'rsud_ajibarang@banyumaskab.go.id', '2026-10-20 23:10:02', '2026-10-20 23:10:02'),
(29, 'RSUD_BMS', 'RUMAH SAKIT UMUM DAERAH BANYUMAS', 'RSUD', 'https://rsudbms.banyumaskab.go.id', NULL, NULL, 'rsud_bms@banyumaskab.go.id', '2026-10-20 23:10:03', '2026-10-20 23:10:03');

-- --------------------------------------------------------

--
-- Table structure for table `opd_posts`
--

CREATE TABLE `opd_posts` (
  `id` bigint UNSIGNED NOT NULL,
  `opd_id` bigint UNSIGNED NOT NULL,
  `platform` enum('instagram','website') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` int NOT NULL DEFAULT '5',
  `posted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opd_posts`
--

INSERT INTO `opd_posts` (`id`, `opd_id`, `platform`, `title`, `url`, `points`, `posted_at`, `created_at`, `updated_at`) VALUES
(1, 28, 'website', 'PEMERINTAH KABUPATEN BANYUMAS TETAP LANJUTKAN PROGRAM UHC, PASTIKAN BANTUAN KESEHATAN TEPAT SASARAN', 'https://rsudajibarang.banyumaskab.go.id/read/58567/pemerintah-kabupaten-banyumas-tetap-lanjutkan-program-uhc-pastikan-bantuan-kesehatan-tepat-sasaran#', 5, '2026-10-26 20:01:08', '2026-10-26 20:01:08', '2026-10-26 20:01:08'),
(2, 29, 'website', 'Kementerian Lingkungan Hidup Kunjungi RSUD Banyumas, Tinjau Pengelolaan Limbah dan Sampah Dalam Penilaian Adipura', 'https://rsudbms.banyumaskab.go.id/read/58642/kementerian-lingkungan-hidup-kunjungi-rsud-banyumas-tinjau-pengelolaan-limbah-dan-sampah-dalam-penilaian-adipura', 5, '2026-10-26 20:17:41', '2026-10-26 20:17:41', '2026-10-26 20:17:41'),
(3, 27, 'website', 'Leaflet Pelayanan Publik Ramah Kelompok Rentan', 'https://satpolpp.banyumaskab.go.id/read/58571/leaflet-pelayanan-publik-ramah-kelompok-rentan', 5, '2026-10-26 20:35:59', '2026-10-26 20:35:59', '2026-10-26 20:35:59');

-- --------------------------------------------------------

--
-- Table structure for table `periods`
--

CREATE TABLE `periods` (
  `id` bigint UNSIGNED NOT NULL,
  `year` year NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `periods`
--

INSERT INTO `periods` (`id`, `year`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2026, 'Periode Penilaian Tahun 2026', 1, '2026-11-23 23:24:45', '2026-11-23 23:24:45'),
(2, 2028, 'REKAP TAHUNAN', 0, '2026-11-24 00:33:54', '2026-11-24 00:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4cRJNvDu8luObxccoJieFzIa8yAsMp07qmGi3ksN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJUVGZwcmRiazhqaFpKRXdGMnhDb0xYUDNNWlNMMVZnY2Vpc2VqcFpzIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796130128),
('6KlX8erx3MibvgvznvVXaTNdaAvwRiRSdwwDgB4X', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJvQlpwSkgzUDl3bHpQdDJqRUYxc01xckFqNkJCUTZJaDFJTWZPazBWIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1795951884),
('Z0V5t9cM8cMUhiQWq6DjakaQTITfajbfnx0YuGYl', 1, '10.100.0.177', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJZdEpZNVEzTVNla2U2UmZYdk40WTZiWXBrQkh0c3c0NmNJRzhCR0NLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEwLjEwMC4wLjE3Nzo4MDAwXC9hZG1pblwvcGVyaW9kcyIsInJvdXRlIjoiYWRtaW4ucGVyaW9kcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==', 1795506184);

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` bigint UNSIGNED NOT NULL,
  `opd_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `indicator_id` bigint UNSIGNED NOT NULL,
  `link_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes_opd` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `verified_by` bigint UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `opd_id`, `category_id`, `indicator_id`, `link_url`, `notes_opd`, `status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(5, 4, 14, 39, 'https://bkpsdm.banyumaskab.go.id/site', NULL, 'approved', NULL, 1, NULL, '2026-10-25 19:36:05', '2026-10-25 19:39:14'),
(10, 16, 5, 11, 'https://dinporabudpar.banyumaskab.go.id/category/agenda-kegiatan', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 19:42:39', '2026-10-26 19:42:39'),
(16, 28, 8, 21, 'https://rsudajibarang.banyumaskab.go.id/page/25474/standar-pelayanan', NULL, 'approved', NULL, 1, NULL, '2026-10-26 19:55:31', '2026-10-26 20:02:49'),
(17, 28, 10, 29, 'https://rsudajibarang.banyumaskab.go.id/page/36561/pengelolaan-pengaduan', NULL, 'approved', NULL, 1, NULL, '2026-10-26 19:56:54', '2026-10-26 20:03:05'),
(18, 28, 10, 31, 'https://rsudajibarang.banyumaskab.go.id/page/36561/pengelolaan-pengaduan', NULL, 'approved', NULL, 1, NULL, '2026-10-26 19:56:55', '2026-10-26 20:03:06'),
(19, 28, 12, 43, 'https://rsudajibarang.banyumaskab.go.id/page/33347/pelayanan-dokter', NULL, 'approved', NULL, 1, NULL, '2026-10-26 19:58:12', '2026-10-26 20:03:20'),
(20, 28, 14, 38, 'https://rsudajibarang.banyumaskab.go.id/site', NULL, 'approved', NULL, 1, NULL, '2026-10-26 19:59:21', '2026-10-26 20:03:35'),
(21, 28, 14, 39, 'https://rsudajibarang.banyumaskab.go.id/site', NULL, 'approved', NULL, 1, NULL, '2026-10-26 19:59:22', '2026-10-26 20:03:33'),
(27, 29, 8, 21, 'https://rsudbms.banyumaskab.go.id/page/50879/standar-pelayanan-publik', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:14:04', '2026-10-26 20:14:04'),
(28, 29, 10, 29, 'https://rsudbms.banyumaskab.go.id/page/50879/standar-pelayanan-publik', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:14:34', '2026-10-26 20:14:34'),
(29, 29, 10, 31, 'https://rsudbms.banyumaskab.go.id/page/50879/standar-pelayanan-publik', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:14:35', '2026-10-26 20:14:35'),
(30, 29, 12, 43, 'https://rsudbms.banyumaskab.go.id/page/26800/jadwal-pelayanan-dokter', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:16:06', '2026-10-26 20:16:06'),
(36, 27, 8, 21, 'https://satpolpp.banyumaskab.go.id/#', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:27:39', '2026-10-26 20:27:39'),
(37, 27, 10, 29, 'https://satpolpp.banyumaskab.go.id/page/2277/hubungi-kami', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:28:16', '2026-10-26 20:28:16'),
(38, 27, 10, 31, 'https://satpolpp.banyumaskab.go.id/page/2277/hubungi-kami', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:28:17', '2026-10-26 20:28:17'),
(39, 27, 11, 44, 'https://satpolpp.banyumaskab.go.id/page/25133/perda-kab-banyumas-no-16-th-2015', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:29:35', '2026-10-26 20:29:35'),
(40, 27, 12, 43, 'https://satpolpp.banyumaskab.go.id/page/2287/lihat-semua', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:31:07', '2026-10-26 20:31:07'),
(41, 27, 14, 38, 'https://satpolpp.banyumaskab.go.id/', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:34:42', '2026-10-26 20:34:42'),
(42, 27, 14, 39, 'https://satpolpp.banyumaskab.go.id/', NULL, 'pending', NULL, NULL, NULL, '2026-10-26 20:34:44', '2026-10-26 20:34:44'),
(43, 5, 5, 11, 'https://instagram.com', NULL, 'approved', NULL, 1, NULL, '2026-11-10 20:06:23', '2026-11-10 20:06:52'),
(44, 5, 5, 13, 'https://instagram.com', NULL, 'approved', NULL, 1, NULL, '2026-11-10 20:06:25', '2026-11-10 20:06:54'),
(45, 5, 5, 14, 'https://instagram.com', NULL, 'approved', NULL, 1, NULL, '2026-11-10 20:06:26', '2026-11-10 20:06:58'),
(46, 5, 5, 15, 'https://drivegoogle.com', NULL, 'approved', NULL, 1, NULL, '2026-11-10 20:23:52', '2026-11-12 18:47:59'),
(47, 4, 5, 11, 'https://bkpsdm.banyumaskab.go.id/page/5279/alamat-kontak', NULL, 'approved', NULL, 1, NULL, '2026-11-10 23:28:54', '2026-11-12 18:46:47'),
(48, 4, 5, 13, 'https://bkpsdm.banyumaskab.go.id/site', NULL, 'approved', NULL, 1, NULL, '2026-11-10 23:28:54', '2026-11-12 18:46:29'),
(49, 4, 5, 14, 'https://bkpsdm.banyumaskab.go.id/page/5279/alamat-kontak', NULL, 'approved', NULL, 1, NULL, '2026-11-10 23:28:55', '2026-11-12 18:46:10'),
(50, 4, 5, 15, 'https://bkpsdm.banyumaskab.go.id/page/5277/tugas-dan-fungsi', NULL, 'approved', NULL, 1, NULL, '2026-11-10 23:28:56', '2026-11-12 18:45:56'),
(51, 4, 5, 17, 'https://bkpsdm.banyumaskab.go.id/site', NULL, 'approved', NULL, 1, NULL, '2026-11-10 23:28:57', '2026-11-12 18:45:44'),
(52, 1, 5, 11, 'https://drivegoogle.com', NULL, 'approved', NULL, 1, NULL, '2026-11-23 01:21:34', '2026-11-23 01:35:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plain_password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('master_admin','opd') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'opd',
  `opd_id` bigint UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `plain_password`, `role`, `opd_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Master Admin Dinkominfo', 'admin_dinkom', '$2y$12$2zo0jouMzE5kaLHLdTViw.m8q5jxIRaOtMF7roOLWAoNJBtZ6WG86', 'eyJpdiI6Im5hRlBoYUpxRU1MMWJNdzQzU1RJUEE9PSIsInZhbHVlIjoiOWFOb0p0MHE2TUNubzZia2s4ZFNuUT09IiwibWFjIjoiOTNlNWZhYWZjYzRlMjRkNGY1MmJjMWYxNjllMTljZTYxMTNkYTdlYTM5ZWU4NWY0YmRhZTA4OWIwMDkxMTI5YSIsInRhZyI6IiJ9', 'master_admin', NULL, NULL, '2026-10-20 23:09:54', '2026-11-23 23:24:55'),
(2, 'Admin SEKRETARIAT DAERAH KAB. BANYUMAS', 'opd_setda', '$2y$12$TCl5h.SDp4KzjPVE8tYhI.lvlIvadp2ldWxebcedd3HCcZdOu5/sy', 'eyJpdiI6IjYwUStINjVLWi9PeUczRVpuOXNxYkE9PSIsInZhbHVlIjoiODhkUmhVR0VkREZkclIweW1BL29qUT09IiwibWFjIjoiZTkzMWZjZGEzYzIwNTYwOWRmMTA5MGRjNDcyOTJmMmE0NTM0YzY0ZDBkNDZjMGZmZmIxMmRhODkzOWU4ODE2YiIsInRhZyI6IiJ9', 'opd', 1, NULL, '2026-10-20 23:09:54', '2026-11-23 23:24:55'),
(3, 'Admin SEKRETARIAT DPRD KAB. BANYUMAS', 'opd_setwan', '$2y$12$39P/bMso9c27lCQ6zeJnje8YfxEqrXc27j9nCz51/qb41jwn9pzyi', 'eyJpdiI6Im51Sjg5MFA0MHZoZEhVWGcvckdRYUE9PSIsInZhbHVlIjoiNXVLbnNMTUJZc25ZT3NvWXRKVkNjQT09IiwibWFjIjoiOWNkNzA3NDFiNzdkNDIwNDNlMTcxMzE5MGVhOWRiZjYzNmVmMTFlYzNhNGUwNmYwYjM2OTQ0OTlmNGIxNTgwYSIsInRhZyI6IiJ9', 'opd', 2, NULL, '2026-10-20 23:09:54', '2026-11-23 23:24:56'),
(4, 'Admin INSPEKTORAT DAERAH KABUPATEN BANYUMAS', 'opd_inspektorat', '$2y$12$YPd0i8hszgsQLTTZUhcc9OGCsB0rnqsM5SX4U8sDnP2MB8C8NoXZe', 'eyJpdiI6IitDTjI0U0lvWThuUXp6WEhCUXpnZ1E9PSIsInZhbHVlIjoiQUNGWktQZ0VRUHR5bEpoWDNpRVk1QT09IiwibWFjIjoiMjZhMGMwYzk0ZmUzMWMxMDliZWI1ZjEwOTAxMGQ2YjBiMjU2NWU3NmNjNDkyMmU4ZjBkY2IyYzBjMzJmMWU4ZCIsInRhZyI6IiJ9', 'opd', 3, NULL, '2026-10-20 23:09:55', '2026-11-23 23:24:56'),
(5, 'Admin BADAN KEPEGAWAIAN PENGEMBANGAN SDM KAB. BANYUMAS', 'opd_bkpsdm', '$2y$12$8HGFkByjreugWBKpZGhcren8HZTgIS.65Bd3ozAFyPuuU/gFFltKm', 'eyJpdiI6InYxSTZIazhYeGpVWTNBZitlUitlN3c9PSIsInZhbHVlIjoiMXhnTUxwWnZ4aUMwQ2V4cVpoY3dPQT09IiwibWFjIjoiMjQ1MmVhOGJlZTE2YTNlYjljOWE3ZmEwYWZmYWU5MDM1YjY0MDMyN2MyZjdkNmRmMGUwYmFjN2RjOTc4NTA2NiIsInRhZyI6IiJ9', 'opd', 4, NULL, '2026-10-20 23:09:55', '2026-11-23 23:24:56'),
(6, 'Admin BADAN KESATUAN BANGSA DAN POLITIK KAB. BANYUMAS', 'opd_bakesbangpol', '$2y$12$F/ASxGgrg5JImhl3NY9rrumVZ3/lRKE2BaGD03HbAxVUw9wW0wyhS', 'eyJpdiI6InBYMzkxK0lTY0pNUlNWRHFFTUFER2c9PSIsInZhbHVlIjoiYk1wN3lCTmk0Y200MzlBcm8rQnIrTm1UMVlBWWJJZWJSei9PUDQybkhnWT0iLCJtYWMiOiJmNGY1YTE2MjhhOWZiZDU5NTZkMTYyMTFiNTFiNTEyZGU5ZDQ1MTY5NDMyMjRmOWQ0ZmYyNmY1ZjAyMmQxYTc2IiwidGFnIjoiIn0=', 'opd', 5, NULL, '2026-10-20 23:09:55', '2026-11-23 23:24:57'),
(7, 'Admin BADAN KEUANGAN DAN ASET DAERAH KAB. BANYUMAS', 'opd_bkad', '$2y$12$VJyetm38m67DJO0DJzLU5O9lKSqa.Uuuf7eGo30Ux59qYROj2CYye', 'eyJpdiI6Ik5JYzN0aU1iMTBUUG93TTJmVzNXUWc9PSIsInZhbHVlIjoidXpQY29naHUzTndZUmhhc1pwSmk3Zz09IiwibWFjIjoiYmNmZDkwMmIwMGUwYjRmYmU0ZDQ4NTdmZTgxYjI4MzdhMmFkZTRmZmI5M2RmYzlhNzNhMWNmZWE5ZjliYTVmNiIsInRhZyI6IiJ9', 'opd', 6, NULL, '2026-10-20 23:09:56', '2026-11-23 23:24:57'),
(8, 'Admin BADAN PENANGGULANGAN BENCANA DAERAH KAB. BANYUMAS', 'opd_bpbd', '$2y$12$X4ayjfy4SS.Tj7Iw.2gfL.ThVN3PAa5fcebcbJDfnJQF/hE8yvzjy', 'eyJpdiI6IkZuNE0yaGRoN3hZYWxNc2dBNjZtQ0E9PSIsInZhbHVlIjoiMGZLRmZBZFE0cDJjanpQS0RTaThXUT09IiwibWFjIjoiOTYxMGJmOWJmZmUxOWRmZDA0MGNkOTUzODNlMTI4ZmI3Yjc1ZWRlODNiNjY2ZjhjZmM2ZmRkNDE4YzJiZTMxYyIsInRhZyI6IiJ9', 'opd', 7, NULL, '2026-10-20 23:09:56', '2026-11-23 23:24:57'),
(9, 'Admin BADAN PENDAPATAN DAERAH KAB. BANYUMAS', 'opd_bapenda', '$2y$12$VFZc6Txqd2bEJa07C0eWvODtd58ND/JIRJI/sHDZViPrFTHas5H4q', 'eyJpdiI6InRnZktXcFg0cnJISjZGTmZXaEQzWEE9PSIsInZhbHVlIjoiRDZxRTh4dXB3K1VhQWlKS2VVR000UT09IiwibWFjIjoiYzg2MWI4NTQ4Njc5NWEwYWIyMzk4OGU2MjYxMzUxNWY1MzViZGNkMzgwNWU1NTZkZmY0ZGU4NTQwM2Y3NDZlZCIsInRhZyI6IiJ9', 'opd', 8, NULL, '2026-10-20 23:09:56', '2026-11-23 23:24:58'),
(10, 'Admin BADAN PERENCANAAN PEMBANGUNAN, PENELITIAN DAN PENGEMBANGAN DAERAH KAB. BANYUMAS', 'opd_bappedalitbang', '$2y$12$elKp100YPX9a0uP6j.wIieWPkP9vaJ/fl9Y3eCBL4EVd8WT/vjJVq', 'eyJpdiI6IkxkQ09GVUFESExnK3hicWp6RUgxZmc9PSIsInZhbHVlIjoid09OWGhQTjhoUjJQU0M3OXRFOU9NNiszMXhTekFwYmp5cjNoM3JtbkE0bz0iLCJtYWMiOiI2MDdhZWZmNmRkZGFmYWE0YjY1NWVjNzU2MWEwOWFmOTljYTE0ZDE4ZWQyOWUxZDRhYzg0MWI3ZGFkNDE3ZjE0IiwidGFnIjoiIn0=', 'opd', 9, NULL, '2026-10-20 23:09:57', '2026-11-23 23:24:58'),
(11, 'Admin DINAS ARSIP DAN PERPUSTAKAAN KAB. BANYUMAS', 'opd_dinarpus', '$2y$12$MVYgLspKLo/29hj7vXLl4umJQoAhHZ3vw6KHeI.f9lF/puORNd2U2', 'eyJpdiI6IjczZzh0Y2JxT01Nenl2VUt1THRES1E9PSIsInZhbHVlIjoiTUhlN0hjYzdibTl1QU16aUZmRlhGZz09IiwibWFjIjoiYzJmMDAyMTY1YjYwZGRiYTc0YmIwNzgwNmZmN2U2Y2UwYWUxMGFjMDJjYjA3Y2E4NDgwN2QwNGZhOGU3YTM1NCIsInRhZyI6IiJ9', 'opd', 10, NULL, '2026-10-20 23:09:57', '2026-11-23 23:24:58'),
(12, 'Admin DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL KAB. BANYUMAS', 'opd_dukcapil', '$2y$12$67lRKHHWff5u/NKd5XdtE.OGhdadRUy9bzPbveeZwj4Q8lFhm3KGu', 'eyJpdiI6InR6N3BqVVZoeC9yVFQwYmdTK0pGcnc9PSIsInZhbHVlIjoibjh3R3pPcUp6V3BXeVNPRzRzZUszQT09IiwibWFjIjoiOTY5Y2Q2MmUzNmE1NTRjNjJiNmVhN2FiMmI1ZDJkOThjYTc5NTQ4YzgxOTk4NGFlODliYzk0ZjQ0YjBjYzliMCIsInRhZyI6IiJ9', 'opd', 11, NULL, '2026-10-20 23:09:57', '2026-11-23 23:24:59'),
(13, 'Admin DINAS KESEHATAN KAB. BANYUMAS', 'opd_dinkes', '$2y$12$37wyWfivvJNAxCXR3q.TTulLQjMBib57xNpM3bK8CKqq7UlqbLbsC', 'eyJpdiI6IkpPZnoyQ21oendmZCtMR1M5WVhYZHc9PSIsInZhbHVlIjoib0lId01tM2wzaE82SzQ1VFBmMmx1Zz09IiwibWFjIjoiZDJlYTJhNzdlZjgzNGE3M2FmMTNjOTU3NDZmZDE3NjhjZjNiNmE5NDRhYjI5ZjczYjYxZjAwOTJjNTQ4Njg5YSIsInRhZyI6IiJ9', 'opd', 12, NULL, '2026-10-20 23:09:58', '2026-11-23 23:24:59'),
(14, 'Admin DINAS KOMUNIKASI DAN INFORMATIKA KAB. BANYUMAS', 'opd_dinkominfo', '$2y$12$Ggdc2opnTAvsVkXFy71uDuALUE30QW5rCNrmnbEzpUPQoZBRKAiIO', 'eyJpdiI6Inlra29zblBrdm41ODMySGdYTjVCNEE9PSIsInZhbHVlIjoiNVl3eGVRQVduSm5zaFA2YVY2RDVVdz09IiwibWFjIjoiNmRlNzgwYzZjODY5ZmNlNjYxZTI3YTBhMWU1ZTZiMzAzZTExNThkYmEyNDIzY2NhNTQ2NzViOTQ4NTUwMzBmOSIsInRhZyI6IiJ9', 'opd', 13, NULL, '2026-10-20 23:09:58', '2026-11-23 23:24:59'),
(15, 'Admin DINAS LINGKUNGAN HIDUP KAB. BANYUMAS', 'opd_dlh', '$2y$12$SsOhTqckni8aQ3QpP5n4OOY0bRQS2LpcjfuH2kgnaamNjC93VuLPW', 'eyJpdiI6IlN2RVRMZlFsUkkvd3pTVU1aYXRnY3c9PSIsInZhbHVlIjoidEtsRDZ0UTZNVnZsZG1USHZOZHlyUT09IiwibWFjIjoiNGJhN2YwMTZhNjc0Y2FjZDgzYTI0ZDc2MTAyMDc1OTllOWZmMmI5NTBhMWZhYTg2OTliMWEzMzI3MTY3OWExMSIsInRhZyI6IiJ9', 'opd', 14, NULL, '2026-10-20 23:09:58', '2026-11-23 23:25:00'),
(16, 'Admin DINAS PEKERJAAN UMUM KAB. BANYUMAS', 'opd_dpu', '$2y$12$GVTjp0TgOgQfDongT7pcSu3lHHJvIU7HgwsShjr17fLaX0k/shvVm', 'eyJpdiI6InpLWnZIRkJQUm9Henp0Y3VseUxyWFE9PSIsInZhbHVlIjoib1VGTWNpYWdGN0QwcWc3WGY3blI3UT09IiwibWFjIjoiNDJlYjc0MmIzNTk2NzQ0NTcyM2NiODk0OWQyMTYxZWNjYzVkNDUzN2YwNDMxYTRhZGExNDM1ZjI4NjBiNzg2MyIsInRhZyI6IiJ9', 'opd', 15, NULL, '2026-10-20 23:09:59', '2026-11-23 23:25:00'),
(17, 'Admin DINAS PEMUDA, OLAH RAGA, KEBUDAYAAN DAN PARIWISATA KAB. BANYUMAS', 'opd_dinporabudpar', '$2y$12$hI1josFK7BoY3jlWxP11m.J6y6UVH9TgU9cXVG1/aKJNUa5RjQddm', 'eyJpdiI6Ijl0bS9SS1ljRVNoVHI0M2oyUDhaSVE9PSIsInZhbHVlIjoidE55SVhwcDVrbmhpeDdLQ0J5VmRDdkt0MjVPbHNWRXNGaFNkZEtHWkZKbz0iLCJtYWMiOiIwNjUyNWZhNzNlMWFlY2FlMmFhMWJjOGY5NjhhY2U1MTYyODZkN2EzOTcxNzk1ODU5MTUzYjQyMDFjZTNkOTcwIiwidGFnIjoiIn0=', 'opd', 16, NULL, '2026-10-20 23:09:59', '2026-11-23 23:25:00'),
(18, 'Admin DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU KAB. BANYUMAS', 'opd_dpmptsp', '$2y$12$gRLtb4RjEyDrsIZr8fxbwuMaP9c280JNUd33LMPm4dRk/hxIsGTAW', 'eyJpdiI6IjRaQlFOTnJFL1luSFRvaDM0RzY4alE9PSIsInZhbHVlIjoiNFdOZHVBV04vQ3lnZE5wS1U5cmZoZz09IiwibWFjIjoiZDA3ZTRmOGE2MjZhNzY3ZWYxZDYzYTM4Yzc0YmQ3YzQ4MGZhYjM5OTcyMzBkNzQ4NDA5YTFhZGVjNzY5MWIzMyIsInRhZyI6IiJ9', 'opd', 17, NULL, '2026-10-20 23:09:59', '2026-11-23 23:25:01'),
(19, 'Admin DINAS PENDIDIKAN KAB. BANYUMAS', 'opd_dindik', '$2y$12$lHHL2Gx4m4ZlSVIrYuK.oOmJDmp0cwfaAYBh0YK8PqIQ6q4jodkw2', 'eyJpdiI6Im1ZUGkrU3RraThHYkFEVVN3bXplQXc9PSIsInZhbHVlIjoiMEt2SE9xRWljS1NTeWc2WjZmdEo4QT09IiwibWFjIjoiMjg2ZjZkNmE0MDU4NTE3ZGE4Nzg5NDhlODMxZjcwODY3ZTUzMjg5MDZkYzg2YjdmMmU0OWM3OWE3MTRlNzY5ZCIsInRhZyI6IiJ9', 'opd', 18, NULL, '2026-10-20 23:10:00', '2026-11-23 23:25:01'),
(20, 'Admin DINAS PENGENDALIAN PENDUDUK DAN KB, PP DAN PA KAB. BANYUMAS', 'opd_dppkbp3a', '$2y$12$R6Tz00P7Nl04lzdYJD/HceLEBUoKQE59anODGv7uRKaP8BcPWRDAW', 'eyJpdiI6IjNIa0tEbXdrYjQ1Q0w1am1SZCtmanc9PSIsInZhbHVlIjoiSzFFVXRuaVIreFF5ZWJGKzY1TENMdz09IiwibWFjIjoiYWQxOGFkYTBiM2QyNzhlM2VlYzMzYzRjYzlmMjEwNTgwOGQ0ZmFkYTUwYWQ4ZDhiNzQyMjdlYjgyNzFmZjBiMyIsInRhZyI6IiJ9', 'opd', 19, NULL, '2026-10-20 23:10:00', '2026-11-23 23:25:02'),
(21, 'Admin DINAS PERHUBUNGAN KAB. BANYUMAS', 'opd_dishub', '$2y$12$H/9tCd8yaHqz2mq3/7oSIe9FhKHeWPcI/2x739iaNXIYkxi1F/3wK', 'eyJpdiI6IlBKM3VldlFydDdsZDlnUm5jSnljcmc9PSIsInZhbHVlIjoiWkc0SThYNGpFaGIvTm43RmphZTlhdz09IiwibWFjIjoiNDA5OGJiZDU1ZjhjMzk5YzgzODcwNWQ0ZjIxNzI0MjUzYjBiYjNmMDNmNGZkN2ExMmJmYzRkMDZkYWU0NWYwMyIsInRhZyI6IiJ9', 'opd', 20, NULL, '2026-10-20 23:10:00', '2026-11-23 23:25:02'),
(22, 'Admin DINAS PERIKANAN DAN PETERNAKAN KAB. BANYUMAS', 'opd_dinkannak', '$2y$12$.HGdqhQfysidF6mOCsJ6Nei7eobb7Q6NNtnmAZEnGqiZSyg5ki8ci', 'eyJpdiI6IndEY2ZjRVVkL0NSRExka3ZLb09LbkE9PSIsInZhbHVlIjoiOEtJQ1pVZ3BjTXMzWExHbzNwZnA0UT09IiwibWFjIjoiMDEzNDUzMmFmZDllZTJjY2ViZDEwMmE3ZTM3MzBjYWIwMjZjNGQ2NGIzZDhmMzRlNDNhM2U3NzU1ZGUzOGJhNyIsInRhZyI6IiJ9', 'opd', 21, NULL, '2026-10-20 23:10:01', '2026-11-23 23:25:02'),
(23, 'Admin DINAS PERINDUSTRIAN DAN PERDAGANGAN KAB. BANYUMAS', 'opd_dinperindag', '$2y$12$kWWg8susU3AEg5ZVpqgLHuV7RTtdgTxLtSoVRsb4pzYzgl8x1yEWG', 'eyJpdiI6Ilk2MXBaRXVLSFNEQiszalpQcHlmeEE9PSIsInZhbHVlIjoiT284UFcrOTZFRmxMN2gwbEZaa2F3UT09IiwibWFjIjoiNjA5YzVlYTA1MGJjOTIwYzQyMTQ3NzI3NDllMWE5YzI3ZmMzZDhhZTE0ZDY1MThmODRlOTQ0MzViNmFjYTM4OCIsInRhZyI6IiJ9', 'opd', 22, NULL, '2026-10-20 23:10:01', '2026-11-23 23:25:03'),
(24, 'Admin DINAS PERTANIAN DAN KETAHANAN PANGAN KAB. BANYUMAS', 'opd_dinpertankp', '$2y$12$d4Nzz4IRMg8VH0qLSFcTeOEEDK0paj8DFl79KFRZ7lkLNLIFhSTxm', 'eyJpdiI6Ii9Tbk1kRi9mQ2tGc0c0MkpKSy9Ja3c9PSIsInZhbHVlIjoiS0RLY01hMXY1ckd6YTdjK2tXRlo2dz09IiwibWFjIjoiNWUwOGU3MzM5ZGYzMTI3ZGJkZDhkYWJmNjQwNDNjMGQxZTIyZGI3ODRjYmJkMDIyZTQwMTE0Yzk3NDZiNzcxYyIsInRhZyI6IiJ9', 'opd', 23, NULL, '2026-10-20 23:10:01', '2026-11-23 23:25:03'),
(25, 'Admin DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN KAB. BANYUMAS', 'opd_dinperkim', '$2y$12$z0AjiQDntEibU4ngSadnfejbWneh0.FSNNyBHw4DLRCVJ1lc6GF96', 'eyJpdiI6IlJoMlRVQ09LRldwMlVhNkZrclVmUHc9PSIsInZhbHVlIjoiUXU2T1NvMUl5NldRa0F2a2Rzb3kvQT09IiwibWFjIjoiN2I5NzdhNjNhYzU1MTc1NTY5OGRiOTJjZTg2MjdhYTY4NjM2NGE3OGYyZTZkY2I3YmJiODliMmQxNzU4MjhiNyIsInRhZyI6IiJ9', 'opd', 24, NULL, '2026-10-20 23:10:02', '2026-11-23 23:25:03'),
(26, 'Admin DINAS SOSIAL DAN PEMBERDAYAAN MASYARAKAT DAN DESA KAB. BANYUMAS', 'opd_dinsospermasdes', '$2y$12$RovZ8cxrI083KwSklNS80.LPLDpsJ.ev.aVoDxGTm7Awbc7Y4YdUO', 'eyJpdiI6IlVyNEFHOG9xTTB2ZlREZ3NhNGNPcXc9PSIsInZhbHVlIjoiWVRxUzczaE1KUTYvOUhMS3V1QXd3dDNORWd4Tk5zK2pFNm5kSmJnckJoVT0iLCJtYWMiOiI2ZTE2MDE2M2RkNDZmYmQxYzQ1MmJjMjg3YjI2NDYzMTcxMTZhZGY4NzBmYzY3ODMyYzhjOGUxNGE1OWViMGU1IiwidGFnIjoiIn0=', 'opd', 25, NULL, '2026-10-20 23:10:02', '2026-11-23 23:25:04'),
(27, 'Admin DINAS TENAGA KERJA, KOPERASI DAN USAHA KECIL DAN MENENGAH KAB. BANYUMAS', 'opd_dinnakerkopukm', '$2y$12$8Ms1ZONetnTW.VfhFReQOO/TQFGtwhBpT9aKbqVrXvvJJTgJNsq.6', 'eyJpdiI6IlV6T0xEeGhGNkc5UnFwU3NaaWFoSkE9PSIsInZhbHVlIjoiRzRNZUFFVlJDNVN1eHhQaVNQaElaMlh5VzZBWlh4RzRjcFVlcERYbEE0WT0iLCJtYWMiOiIxZTFmZDdhMDgxZjI2NDkyMzExMjZjMTVkM2E1NTc4MDE1MmY5Y2I2ZmY4YTg5M2U2MmNlZWU4ZTg5ZTk2YjQ2IiwidGFnIjoiIn0=', 'opd', 26, NULL, '2026-10-20 23:10:02', '2026-11-23 23:25:04'),
(28, 'Admin SATUAN POLISI PAMONG PRAJA KAB. BANYUMAS', 'opd_satpolpp', '$2y$12$CHtF7y2qhpBX9QuII8fq4eV2G8D5GxwN81QWVrXz8WrA5mAP3dMHu', 'eyJpdiI6IlkyZTNycDhld2FQMWt5NlYwMmtxclE9PSIsInZhbHVlIjoiTFluMWpLRkdGazRMY1RGLytLaUhKQT09IiwibWFjIjoiNWM4Nzg0Y2U3MzcxMTdmNzRkYmI3Y2E2ODRjMjIxMDQ3ZjJjMDIxYjE1ZWM4OTAzNmZlNzlhMGQ2Yjk3ZjZiZiIsInRhZyI6IiJ9', 'opd', 27, NULL, '2026-10-20 23:10:02', '2026-11-23 23:25:04'),
(29, 'Admin RUMAH SAKIT UMUM DAERAH AJIBARANG', 'opd_rsud_ajibarang', '$2y$12$3XsKSfsHxJZ3.LLcoPMUyOpYm.9fr0elhFSCHmD6j1HfDc8nMVk/u', 'eyJpdiI6ImtsekhXQmJ4WVlJSkZtNERxZ3c5MVE9PSIsInZhbHVlIjoiN3N6d1c5UndWbFhWUlBaQTFwQkZ5MjZmL0pLVHlFSWphdTQrekg4anFrWT0iLCJtYWMiOiI4OTE1ZGZhODM5MWZhZTVlNzkyY2ExNmUzN2FmYjZkMDVkZDcxZGY0NTBhNDgxYTQ4NmU0YThiYmE4NmE5NjE1IiwidGFnIjoiIn0=', 'opd', 28, NULL, '2026-10-20 23:10:03', '2026-11-23 23:25:05'),
(30, 'Admin RUMAH SAKIT UMUM DAERAH BANYUMAS', 'opd_rsud_bms', '$2y$12$VFHQA2a1rdIqZJ0dDzA1lOxBB0MIzIAbMg/kQ5ueuu4hOeMMmX7nO', 'eyJpdiI6ImlUc1cyMit6QmVHQStJNXhlQUJMaUE9PSIsInZhbHVlIjoiVzRTTlo5NEhZaHM2ZVF5UTdhbjZSUT09IiwibWFjIjoiYWQ1MzhlYmZlZDI1MWZmNzVlYzMwNWNiZGExMTAwNjQ2Y2I4NGNiNTc3MWU5MTM0MTRkNGRjYWE0N2UzN2M4ZiIsInRhZyI6IiJ9', 'opd', 29, NULL, '2026-10-20 23:10:03', '2026-11-23 23:25:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcements_created_by_foreign` (`created_by`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_period_id_foreign` (`period_id`);

--
-- Indexes for table `compliance_notifications`
--
ALTER TABLE `compliance_notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `opd_cat_notif_unique` (`opd_id`,`category_id`,`type`),
  ADD KEY `compliance_notifications_category_id_foreign` (`category_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `indicators`
--
ALTER TABLE `indicators`
  ADD PRIMARY KEY (`id`),
  ADD KEY `indicators_category_id_foreign` (`category_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_slug_unique` (`slug`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `opds`
--
ALTER TABLE `opds`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `opds_kode_opd_unique` (`kode_opd`);

--
-- Indexes for table `opd_posts`
--
ALTER TABLE `opd_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `opd_posts_opd_id_foreign` (`opd_id`);

--
-- Indexes for table `periods`
--
ALTER TABLE `periods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `periods_year_unique` (`year`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `submissions_opd_id_indicator_id_unique` (`opd_id`,`indicator_id`),
  ADD KEY `submissions_category_id_foreign` (`category_id`),
  ADD KEY `submissions_indicator_id_foreign` (`indicator_id`),
  ADD KEY `submissions_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_opd_id_foreign` (`opd_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `compliance_notifications`
--
ALTER TABLE `compliance_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `indicators`
--
ALTER TABLE `indicators`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=436;

--
-- AUTO_INCREMENT for table `opds`
--
ALTER TABLE `opds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `opd_posts`
--
ALTER TABLE `opd_posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `periods`
--
ALTER TABLE `periods`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `compliance_notifications`
--
ALTER TABLE `compliance_notifications`
  ADD CONSTRAINT `compliance_notifications_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compliance_notifications_opd_id_foreign` FOREIGN KEY (`opd_id`) REFERENCES `opds` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `indicators`
--
ALTER TABLE `indicators`
  ADD CONSTRAINT `indicators_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `opd_posts`
--
ALTER TABLE `opd_posts`
  ADD CONSTRAINT `opd_posts_opd_id_foreign` FOREIGN KEY (`opd_id`) REFERENCES `opds` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_indicator_id_foreign` FOREIGN KEY (`indicator_id`) REFERENCES `indicators` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_opd_id_foreign` FOREIGN KEY (`opd_id`) REFERENCES `opds` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_opd_id_foreign` FOREIGN KEY (`opd_id`) REFERENCES `opds` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
