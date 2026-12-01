-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 10:36 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ukk`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahans`
--

CREATE TABLE `bahans` (
  `id_bahan` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama_bahan` varchar(25) NOT NULL,
  `stok` decimal(8,2) NOT NULL,
  `batas_minimum` decimal(8,2) NOT NULL,
  `satuan_dasar` enum('g','ml','pcs') NOT NULL,
  `harga_satuan` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `harga_supplier_diperbarui_pada` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bahans`
--

INSERT INTO `bahans` (`id_bahan`, `kode`, `nama_bahan`, `stok`, `batas_minimum`, `satuan_dasar`, `harga_satuan`, `created_at`, `updated_at`, `harga_supplier_diperbarui_pada`) VALUES
(1, 'BHN-001', 'Biji kopi arabika', 4430.00, 0.00, 'g', 185.40, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(2, 'BHN-002', 'Biji kopi robusta', 2964.00, 0.00, 'g', 116.40, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(3, 'BHN-003', 'Susu UHT', 16190.00, 0.00, 'ml', 18.54, '2026-11-18 20:59:07', '2026-11-29 22:18:14', '2026-10-31 17:00:00'),
(4, 'BHN-004', 'Gula pasir', 4985.00, 0.00, 'g', 16.48, '2026-11-18 20:59:07', '2026-11-29 22:18:14', '2026-10-31 17:00:00'),
(5, 'BHN-005', 'Gula aren cair', 1960.00, 0.00, 'ml', 45.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(6, 'BHN-006', 'Sirup karamel', 1000.00, 0.00, 'ml', 87.55, '2026-11-18 20:59:07', '2026-11-29 22:18:14', '2026-10-31 17:00:00'),
(7, 'BHN-007', 'Cokelat bubuk', 1500.00, 0.00, 'g', 99.75, '2026-11-18 20:59:07', '2026-11-29 22:18:14', '2026-10-31 17:00:00'),
(8, 'BHN-008', 'Matcha bubuk', 500.00, 0.00, 'g', 432.60, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(9, 'BHN-009', 'Teh celup', 99.00, 99.00, 'pcs', 824.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(10, 'BHN-010', 'Lemon', 30.00, 0.00, 'pcs', 3000.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(11, 'BHN-011', 'Es batu', 9352.00, 0.00, 'g', 4.12, '2026-11-18 20:59:07', '2026-11-29 23:12:46', '2026-10-31 17:00:00'),
(12, 'BHN-012', 'Roti tawar', 34.00, 0.00, 'pcs', 1500.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(13, 'BHN-013', 'Keju slice', 46.00, 0.00, 'pcs', 2625.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(14, 'BHN-014', 'Mentega', 980.00, 0.00, 'g', 63.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(15, 'BHN-015', 'Kentang beku', 5000.00, 0.00, 'g', 39.14, '2026-11-18 20:59:07', '2026-11-29 22:18:14', '2026-10-31 17:00:00'),
(16, 'BHN-016', 'Gelas 12 oz', 186.00, 0.00, 'pcs', 436.50, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(17, 'BHN-017', 'Gelas 16 oz', 193.00, 0.00, 'pcs', 550.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(18, 'BHN-018', 'Tutup gelas', 364.00, 0.00, 'pcs', 157.50, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(19, 'BHN-019', 'Sedotan', 294.00, 0.00, 'pcs', 103.00, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00'),
(20, 'BHN-020', 'Whipped cream', 500.00, 0.00, 'ml', 72.10, '2026-11-18 20:59:07', '2026-11-29 23:56:14', '2026-10-31 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6', 'i:2;', 1796043905),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer', 'i:1796043905;', 1796043905);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanans`
--

CREATE TABLE `detail_pesanans` (
  `detail_pesanan` bigint(20) UNSIGNED NOT NULL,
  `id_menu` bigint(20) UNSIGNED NOT NULL,
  `id_pesanan` bigint(20) UNSIGNED NOT NULL,
  `jumlah` decimal(8,2) NOT NULL,
  `harda_jual` decimal(8,2) NOT NULL,
  `subtotal` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pesanans`
--

INSERT INTO `detail_pesanans` (`detail_pesanan`, `id_menu`, `id_pesanan`, `jumlah`, `harda_jual`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 13, 1, 2.00, 22000.00, 44000.00, '2026-11-18 23:26:34', '2026-11-18 23:26:34'),
(2, 8, 2, 1.00, 32000.00, 32000.00, '2026-11-18 23:44:13', '2026-11-18 23:44:13'),
(3, 13, 2, 1.00, 22000.00, 22000.00, '2026-11-18 23:44:13', '2026-11-18 23:44:13'),
(4, 2, 3, 1.00, 22000.00, 22000.00, '2026-11-18 23:49:01', '2026-11-18 23:49:01'),
(5, 2, 4, 1.00, 22000.00, 22000.00, '2026-11-19 00:07:49', '2026-11-19 00:07:49'),
(6, 11, 4, 1.00, 12000.00, 12000.00, '2026-11-19 00:07:49', '2026-11-19 00:07:49'),
(7, 6, 4, 1.00, 26000.00, 26000.00, '2026-11-19 00:07:49', '2026-11-19 00:07:49'),
(8, 6, 6, 1.00, 26000.00, 26000.00, '2026-11-20 19:13:09', '2026-11-20 19:13:09'),
(9, 2, 7, 1.00, 22000.00, 22000.00, '2026-11-20 22:21:28', '2026-11-20 22:21:28'),
(10, 2, 8, 1.00, 22000.00, 22000.00, '2026-11-21 02:18:18', '2026-11-21 02:18:18'),
(11, 13, 9, 1.00, 22000.00, 22000.00, '2026-11-21 03:14:55', '2026-11-21 03:14:55'),
(12, 9, 9, 1.00, 18000.00, 18000.00, '2026-11-21 03:14:55', '2026-11-21 03:14:55'),
(13, 4, 10, 28.00, 28000.00, 784000.00, '2026-11-22 23:55:30', '2026-11-22 23:55:30'),
(14, 5, 11, 1.00, 30000.00, 30000.00, '2026-11-29 00:20:12', '2026-11-29 00:20:12'),
(15, 3, 11, 1.00, 28000.00, 28000.00, '2026-11-29 00:20:12', '2026-11-29 00:20:12');

-- --------------------------------------------------------

--
-- Table structure for table `detail_stok_masuks`
--

CREATE TABLE `detail_stok_masuks` (
  `id_detail_stok` bigint(20) UNSIGNED NOT NULL,
  `id_stok_masuk` bigint(20) UNSIGNED NOT NULL,
  `id_bahan` bigint(20) UNSIGNED NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_stok_masuks`
--

INSERT INTO `detail_stok_masuks` (`id_detail_stok`, `id_stok_masuk`, `id_bahan`, `jumlah`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 12.00, '2026-11-22 11:16:09', '2026-11-22 11:16:17'),
(2, 2, 1, 12.00, '2026-11-22 11:27:26', '2026-11-22 11:27:43'),
(3, 3, 11, 12.00, '2026-11-29 23:12:46', '2026-11-29 23:12:46'),
(4, 4, 16, 15.00, '2026-11-29 23:13:26', '2026-11-29 23:13:26');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id_menu` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) DEFAULT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `harga_jual` decimal(8,2) NOT NULL,
  `status_menu` enum('aktif','nonaktif','habis') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id_menu`, `kode`, `nama_menu`, `harga_jual`, `status_menu`, `created_at`, `updated_at`, `kategori`) VALUES
(1, 'MNU-001', 'Espresso', 18000.00, 'nonaktif', '2026-11-17 23:22:58', '2026-11-18 23:39:05', NULL),
(2, 'MNU-002', 'Americano', 22000.00, 'nonaktif', '2026-11-17 23:22:58', '2026-11-22 23:48:30', NULL),
(3, 'MNU-003', 'Latte', 28000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(4, 'MNU-004', 'Cappuccino', 28000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(5, 'MNU-005', 'Flat White', 30000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(6, 'MNU-006', 'Kopi Susu Gula Aren', 26000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(7, 'MNU-007', 'Mocha', 32000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(8, 'MNU-008', 'Matcha Latte', 32000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(9, 'MNU-009', 'Teh Lemon', 18000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(10, 'MNU-010', 'Cokelat Panas', 26000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(11, 'MNU-011', 'Es Teh Manis', 12000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(12, 'MNU-012', 'Roti Bakar Cokelat', 20000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(13, 'MNU-013', 'Roti Bakar Keju', 22000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL),
(14, 'MNU-014', 'Kentang Goreng', 25000.00, 'aktif', '2026-11-17 23:22:58', '2026-11-17 23:22:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_11_13_052701_create_users_table', 1),
(4, '2026_11_13_082045_create_bahans_table', 1),
(5, '2026_11_15_021203_create_menus_table', 1),
(6, '2026_11_15_022827_create_reseps_table', 1),
(7, '2026_11_15_092545_create_pesanans_table', 1),
(8, '2026_11_15_101529_create_detail_pesanans_table', 1),
(9, '2026_11_15_132741_create_stok_masuks_table', 1),
(10, '2026_11_15_133818_create_detail_stok_masuks_table', 1),
(11, '2026_11_16_021115_create_sessions_table', 1),
(12, '2026_11_17_061927_add_kode_menu_to_menus_table', 1),
(13, '2026_11_17_062745_add_kode_menu_to_reseps_table', 1),
(14, '2026_11_18_222728_add_nama_pemesan_to_pesanans_table', 2),
(15, '2026_11_22_063507_update_status_pesanans_table', 3),
(16, '2026_11_23_050000_add_harga_supplier_timestamp_to_bahans_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `pesanans`
--

CREATE TABLE `pesanans` (
  `id_pesanan` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `nama_pemesan` varchar(100) DEFAULT NULL,
  `nomor_meja` int(11) NOT NULL,
  `metode_bayar` enum('QRIS','Tunai') NOT NULL,
  `status` enum('baru','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'baru',
  `subtotal` decimal(10,2) NOT NULL,
  `biaya_layanan` decimal(10,2) NOT NULL,
  `pajak` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanans`
--

INSERT INTO `pesanans` (`id_pesanan`, `id_user`, `nama_pemesan`, `nomor_meja`, `metode_bayar`, `status`, `subtotal`, `biaya_layanan`, `pajak`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 'adi', 1, 'QRIS', 'selesai', 44000.00, 2200.00, 4620.00, 50820.00, '2026-11-18 23:26:34', '2026-11-21 04:14:22'),
(2, 1, 'adi', 2, 'Tunai', 'dibatalkan', 54000.00, 2700.00, 5670.00, 62370.00, '2026-11-18 23:44:13', '2026-11-21 23:51:27'),
(3, 1, 'add', 9, 'QRIS', 'selesai', 22000.00, 1100.00, 2310.00, 25410.00, '2026-11-18 23:49:01', '2026-11-29 00:20:46'),
(4, 1, 'dd', 2, 'QRIS', 'diproses', 60000.00, 3000.00, 6300.00, 69300.00, '2026-11-19 00:07:49', '2026-11-21 00:13:05'),
(6, 2, 'as', 1, 'Tunai', 'selesai', 26000.00, 1300.00, 2730.00, 30030.00, '2026-11-20 19:13:09', '2026-11-22 01:58:45'),
(7, 2, 'add', 1, 'Tunai', 'selesai', 22000.00, 1100.00, 2310.00, 25410.00, '2026-11-20 22:21:28', '2026-11-21 00:17:31'),
(8, 2, 'ss', 0, 'Tunai', 'dibatalkan', 22000.00, 1100.00, 2310.00, 25410.00, '2026-11-21 02:18:18', '2026-11-21 23:56:19'),
(9, 2, 'asa', 2, 'QRIS', 'dibatalkan', 40000.00, 2000.00, 4200.00, 46200.00, '2026-11-21 03:14:55', '2026-11-22 02:04:42'),
(10, 2, 'adi', 2, 'Tunai', 'diproses', 784000.00, 39200.00, 82320.00, 905520.00, '2026-11-22 23:55:30', '2026-11-22 23:55:59'),
(11, 2, 'dwi', 3, 'QRIS', 'baru', 58000.00, 2900.00, 6090.00, 66990.00, '2026-11-29 00:20:12', '2026-11-29 00:20:12');

-- --------------------------------------------------------

--
-- Table structure for table `reseps`
--

CREATE TABLE `reseps` (
  `id_resep` bigint(20) UNSIGNED NOT NULL,
  `kode_menu` varchar(255) DEFAULT NULL,
  `id_menu` bigint(20) UNSIGNED NOT NULL,
  `id_bahan` bigint(20) UNSIGNED NOT NULL,
  `takaran` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reseps`
--

INSERT INTO `reseps` (`id_resep`, `kode_menu`, `id_menu`, `id_bahan`, `takaran`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 1, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(2, NULL, 1, 16, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(3, NULL, 1, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(4, NULL, 2, 1, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(5, NULL, 2, 11, 120.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(6, NULL, 2, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(7, NULL, 2, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(8, NULL, 2, 19, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(9, NULL, 3, 1, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(10, NULL, 3, 3, 150.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(11, NULL, 3, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(12, NULL, 3, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(13, NULL, 4, 1, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(14, NULL, 4, 3, 120.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(15, NULL, 4, 16, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(16, NULL, 4, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(17, NULL, 5, 1, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(18, NULL, 5, 3, 100.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(19, NULL, 5, 16, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(20, NULL, 5, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(21, NULL, 6, 2, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(22, NULL, 6, 3, 100.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(23, NULL, 6, 5, 20.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(24, NULL, 6, 11, 100.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(25, NULL, 6, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(26, NULL, 6, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(27, NULL, 6, 19, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(28, NULL, 7, 1, 18.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(29, NULL, 7, 3, 120.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(30, NULL, 7, 7, 20.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(31, NULL, 7, 20, 15.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(32, NULL, 7, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(33, NULL, 7, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(34, NULL, 8, 8, 8.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(35, NULL, 8, 3, 150.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(36, NULL, 8, 4, 10.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(37, NULL, 8, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(38, NULL, 8, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(39, NULL, 9, 9, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(40, NULL, 9, 10, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(41, NULL, 9, 4, 15.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(42, NULL, 9, 11, 100.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(43, NULL, 9, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(44, NULL, 9, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(45, NULL, 9, 19, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(46, NULL, 10, 7, 25.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(47, NULL, 10, 3, 180.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(48, NULL, 10, 4, 10.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(49, NULL, 10, 16, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(50, NULL, 10, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(51, NULL, 11, 9, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(52, NULL, 11, 4, 15.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(53, NULL, 11, 11, 100.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(54, NULL, 11, 17, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(55, NULL, 11, 18, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(56, NULL, 11, 19, 1.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(57, NULL, 12, 12, 3.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(58, NULL, 12, 14, 10.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(59, NULL, 12, 7, 15.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(60, NULL, 13, 12, 3.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(61, NULL, 13, 14, 10.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(62, NULL, 13, 13, 2.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45'),
(63, NULL, 14, 15, 200.00, '2026-11-18 20:59:45', '2026-11-18 20:59:45');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('GTq4mo1Xs8975HBZyCkPPB1czi3n4eerEtQrp5Fk', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoianRHUXNnNEs4UkpwS0U4MU5HeFJ4a2loWGp2dHZRRU85UFVDVkVDWCI7czo4OiJmaWxhbWVudCI7YToyOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo0MDoiWnFMa1hhYW81SVJRYjN3dGVUTFBiZXdEdjVkSHhwSHpzazlQZ3R6SyI7fXM6NjoidGFibGVzIjthOjc6e3M6NjQ6IjVjZjc4ODU4YjViZDYzODE5MjYyNDNjZTU2Mjc1YTZmYTZmYzRkMGJmZDk5MTUwOTE2ODJlN2EwYTFkNWMyMzAiO2E6MTp7czo3OiJjb2x1bW5zIjthOjQ6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJuYW1hX21lbnUiO3M6NToibGFiZWwiO3M6NDoiTWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImhhcmdhX2p1YWwiO3M6NToibGFiZWwiO3M6MTA6IkhhcmdhIEp1YWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjM6ImhwcCI7czo1OiJsYWJlbCI7czoxMjoiSFBQIHBlciBNZW51IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo2OiJtYXJnaW4iO3M6NToibGFiZWwiO3M6MTU6Ik1hcmdpbiBwZXIgTWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319fXM6NjQ6IjY1N2NlZmM5NmRkMDEyMjQzMGI2MDFhM2MzMjZjZDhmNzI3YzIzMzE0OWUzODE2NTQxZjcxNTIzYTgyZDliZTAiO2E6MTp7czo3OiJjb2x1bW5zIjthOjM6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJuYW1hX21lbnUiO3M6NToibGFiZWwiO3M6NDoiTWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTQ6Imp1bWxhaF90ZXJqdWFsIjtzOjU6ImxhYmVsIjtzOjE0OiJKdW1sYWggVGVyanVhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTU6InRvdGFsX3Blbmp1YWxhbiI7czo1OiJsYWJlbCI7czoxNToiVG90YWwgUGVuanVhbGFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX19czo2NDoiODVkMTUwZmE4M2Q0M2JlMGE4ZmNiMjU2ZGYzZGI5N2E5ZmMxNDM1ZDY4Zjg0NTczMDdjMGIxNDJmY2E1NmIxMiI7YToxOntzOjc6ImNvbHVtbnMiO2E6ODp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6ImtvZGUiO3M6NToibGFiZWwiO3M6NDoiS29kZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6Im5hbWFfYmFoYW4iO3M6NToibGFiZWwiO3M6MTA6Ik5hbWEgYmFoYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6InN0b2siO3M6NToibGFiZWwiO3M6NDoiU3RvayI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTM6ImJhdGFzX21pbmltdW0iO3M6NToibGFiZWwiO3M6MTM6IkJhdGFzIG1pbmltdW0iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJzYXR1YW5fZGFzYXIiO3M6NToibGFiZWwiO3M6MTI6IlNhdHVhbiBkYXNhciI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6ImhhcmdhX3NhdHVhbiI7czo1OiJsYWJlbCI7czoxMjoiSGFyZ2Egc2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiQ3JlYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidXBkYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiVXBkYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX19czo2NDoiYmVkYmM4ZjUzYmY2ODRmZWU4ZjUzNzZlZGFlNDI0NzZmNDI2Mjk1YTBlN2NjM2VkM2U4ZjgzODUyNzJkNmYxYyI7YToxOntzOjc6ImNvbHVtbnMiO2E6Njp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJpZF9zdG9rX21hc3VrIjtzOjU6ImxhYmVsIjtzOjEzOiJJRCBTdG9rIE1hc3VrIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJ1c2VyLm5hbWUiO3M6NToibGFiZWwiO3M6MTI6IkRpY2F0YXQgT2xlaCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MzU6ImRldGFpbF9zdG9rX21hc3Vrcy5iYWhhbi5uYW1hX2JhaGFuIjtzOjU6ImxhYmVsIjtzOjEwOiJCYWhhbiBCYWt1IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoyNToiZGV0YWlsX3N0b2tfbWFzdWtzLmp1bWxhaCI7czo1OiJsYWJlbCI7czoxMjoiSnVtbGFoIG1hc3VrIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJ0YW5nZ2FsIjtzOjU6ImxhYmVsIjtzOjEzOiJUYW5nZ2FsIE1hc3VrIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJjYXRhdGFuIjtzOjU6ImxhYmVsIjtzOjc6IkNhdGF0YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9fX1zOjY0OiJhYzZmNDEwNTM0NDY5Y2ZmOGNmYjBhYWIwNWM2YmVmZTE0NTg2OWJmYjQ1YzM3M2QxMWFiOGQyYjUzYjMxNTBhIjthOjE6e3M6NzoiY29sdW1ucyI7YTo1OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoia29kZSI7czo1OiJsYWJlbCI7czo0OiJLb2RlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoibmFtYV9iYWhhbiI7czo1OiJsYWJlbCI7czoxMDoiTmFtYSBCYWhhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoic3RvayI7czo1OiJsYWJlbCI7czoxMzoiU3RvayBTYWF0IEluaSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTM6ImJhdGFzX21pbmltdW0iO3M6NToibGFiZWwiO3M6MTM6IkJhdGFzIE1pbmltdW0iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJzYXR1YW5fZGFzYXIiO3M6NToibGFiZWwiO3M6NjoiU2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX19czo2NDoiZDJhYWM3YWNkZWMzOGEyNzMwN2FjZDdmNjFmYjVjNThlYmM5OTVmNWE2MTcyNTVkYmRmNDY1NWRhZDM4YzkzMSI7YToxOntzOjc6ImNvbHVtbnMiO2E6NDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE2OiJiYWhhbi5uYW1hX2JhaGFuIjtzOjU6ImxhYmVsIjtzOjU6IkJhaGFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJ0YWthcmFuIjtzOjU6ImxhYmVsIjtzOjc6IlRha2FyYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fX1zOjY0OiI3YjAxYmY2NDVhYTQwMTRhYjk4ZWZhNmQyYzJiOGUwMjE1YzQ3MmIyZTU0MTFlYjY4ZDNjMjRjMzU2OGM1Y2IxIjthOjE6e3M6NzoiY29sdW1ucyI7YTo1OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToibmFtYV9tZW51IjtzOjU6ImxhYmVsIjtzOjk6Ik5hbWEgbWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImhhcmdhX2p1YWwiO3M6NToibGFiZWwiO3M6MTA6IkhhcmdhIGp1YWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJzdGF0dXNfbWVudSI7czo1OiJsYWJlbCI7czoxMToiU3RhdHVzIG1lbnUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fX19fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vc3VwcGxpZXItcHJpY2VzIjtzOjU6InJvdXRlIjtzOjM2OiJmaWxhbWVudC5hZG1pbi5wYWdlcy5zdXBwbGllci1wcmljZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJlZjNhOWVkMDM4Y2IxMTA2NTkyNDEzM2NjMjZmOWIzM2JjYjU4MjM2ZTI3ZWU2ZGMxOTg1MWVhMmUzNDk5MGM1Ijt9', 1796044734),
('hd5o2PmfpgUuDJ5XTMhINlYzcbAGmZ0DJMhxHQhJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiWVJQbGVLa3RaOUpJanhmdXRkVXhBQ3kwdE03dDl5Y1AzSEpKa1NIMyI7czo4OiJmaWxhbWVudCI7YToyOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo0MDoibm5xTlhDSG1HREgzenh2ZEYyZlhmTlVORWNHdmpSMHpOWWRCZGM4dyI7fXM6NjoidGFibGVzIjthOjc6e3M6NjQ6IjVjZjc4ODU4YjViZDYzODE5MjYyNDNjZTU2Mjc1YTZmYTZmYzRkMGJmZDk5MTUwOTE2ODJlN2EwYTFkNWMyMzAiO2E6MTp7czo3OiJjb2x1bW5zIjthOjQ6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJuYW1hX21lbnUiO3M6NToibGFiZWwiO3M6NDoiTWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImhhcmdhX2p1YWwiO3M6NToibGFiZWwiO3M6MTA6IkhhcmdhIEp1YWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjM6ImhwcCI7czo1OiJsYWJlbCI7czoxMjoiSFBQIHBlciBNZW51IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo2OiJtYXJnaW4iO3M6NToibGFiZWwiO3M6MTU6Ik1hcmdpbiBwZXIgTWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319fXM6NjQ6IjY1N2NlZmM5NmRkMDEyMjQzMGI2MDFhM2MzMjZjZDhmNzI3YzIzMzE0OWUzODE2NTQxZjcxNTIzYTgyZDliZTAiO2E6MTp7czo3OiJjb2x1bW5zIjthOjM6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJuYW1hX21lbnUiO3M6NToibGFiZWwiO3M6NDoiTWVudSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTQ6Imp1bWxhaF90ZXJqdWFsIjtzOjU6ImxhYmVsIjtzOjE0OiJKdW1sYWggVGVyanVhbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTU6InRvdGFsX3Blbmp1YWxhbiI7czo1OiJsYWJlbCI7czoxNToiVG90YWwgUGVuanVhbGFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX19czo2NDoiODVkMTUwZmE4M2Q0M2JlMGE4ZmNiMjU2ZGYzZGI5N2E5ZmMxNDM1ZDY4Zjg0NTczMDdjMGIxNDJmY2E1NmIxMiI7YToxOntzOjc6ImNvbHVtbnMiO2E6ODp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6ImtvZGUiO3M6NToibGFiZWwiO3M6NDoiS29kZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6Im5hbWFfYmFoYW4iO3M6NToibGFiZWwiO3M6MTA6Ik5hbWEgYmFoYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6InN0b2siO3M6NToibGFiZWwiO3M6NDoiU3RvayI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTM6ImJhdGFzX21pbmltdW0iO3M6NToibGFiZWwiO3M6MTM6IkJhdGFzIG1pbmltdW0iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJzYXR1YW5fZGFzYXIiO3M6NToibGFiZWwiO3M6MTI6IlNhdHVhbiBkYXNhciI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6ImhhcmdhX3NhdHVhbiI7czo1OiJsYWJlbCI7czoxMjoiSGFyZ2Egc2F0dWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiQ3JlYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fWk6NzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidXBkYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiVXBkYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX19czo2NDoiN2IwMWJmNjQ1YWE0MDE0YWI5OGVmYTZkMmMyYjhlMDIxNWM0NzJiMmU1NDExZWI2OGQzYzI0YzM1NjhjNWNiMSI7YToxOntzOjc6ImNvbHVtbnMiO2E6NTp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6Im5hbWFfbWVudSI7czo1OiJsYWJlbCI7czo5OiJOYW1hIG1lbnUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJoYXJnYV9qdWFsIjtzOjU6ImxhYmVsIjtzOjEwOiJIYXJnYSBqdWFsIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMToic3RhdHVzX21lbnUiO3M6NToibGFiZWwiO3M6MTE6IlN0YXR1cyBtZW51IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiQ3JlYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoidXBkYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiVXBkYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX19czo2NDoiZDJhYWM3YWNkZWMzOGEyNzMwN2FjZDdmNjFmYjVjNThlYmM5OTVmNWE2MTcyNTVkYmRmNDY1NWRhZDM4YzkzMSI7YToxOntzOjc6ImNvbHVtbnMiO2E6NDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE2OiJiYWhhbi5uYW1hX2JhaGFuIjtzOjU6ImxhYmVsIjtzOjU6IkJhaGFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJ0YWthcmFuIjtzOjU6ImxhYmVsIjtzOjc6IlRha2FyYW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fX1zOjY0OiJiZWRiYzhmNTNiZjY4NGZlZThmNTM3NmVkYWU0MjQ3NmY0MjYyOTVhMGU3Y2MzZWQzZThmODM4NTI3MmQ2ZjFjIjthOjE6e3M6NzoiY29sdW1ucyI7YTo2OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTM6ImlkX3N0b2tfbWFzdWsiO3M6NToibGFiZWwiO3M6MTM6IklEIFN0b2sgTWFzdWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjk6InVzZXIubmFtZSI7czo1OiJsYWJlbCI7czoxMjoiRGljYXRhdCBPbGVoIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czozNToiZGV0YWlsX3N0b2tfbWFzdWtzLmJhaGFuLm5hbWFfYmFoYW4iO3M6NToibGFiZWwiO3M6MTA6IkJhaGFuIEJha3UiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjI1OiJkZXRhaWxfc3Rva19tYXN1a3MuanVtbGFoIjtzOjU6ImxhYmVsIjtzOjEyOiJKdW1sYWggbWFzdWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjc6InRhbmdnYWwiO3M6NToibGFiZWwiO3M6MTM6IlRhbmdnYWwgTWFzdWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjc6ImNhdGF0YW4iO3M6NToibGFiZWwiO3M6NzoiQ2F0YXRhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319fXM6NjQ6ImFjNmY0MTA1MzQ0NjljZmY4Y2ZiMGFhYjA1YzZiZWZlMTQ1ODY5YmZiNDVjMzczZDExYWI4ZDJiNTNiMzE1MGEiO2E6MTp7czo3OiJjb2x1bW5zIjthOjU6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJrb2RlIjtzOjU6ImxhYmVsIjtzOjQ6IktvZGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJuYW1hX2JhaGFuIjtzOjU6ImxhYmVsIjtzOjEwOiJOYW1hIEJhaGFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJzdG9rIjtzOjU6ImxhYmVsIjtzOjEzOiJTdG9rIFNhYXQgSW5pIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMzoiYmF0YXNfbWluaW11bSI7czo1OiJsYWJlbCI7czoxMzoiQmF0YXMgTWluaW11bSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTI6InNhdHVhbl9kYXNhciI7czo1OiJsYWJlbCI7czo2OiJTYXR1YW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9fX19fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vc3VwcGxpZXItcHJpY2VzIjtzOjU6InJvdXRlIjtzOjM2OiJmaWxhbWVudC5hZG1pbi5wYWdlcy5zdXBwbGllci1wcmljZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJlZjNhOWVkMDM4Y2IxMTA2NTkyNDEzM2NjMjZmOWIzM2JjYjU4MjM2ZTI3ZWU2ZGMxOTg1MWVhMmUzNDk5MGM1Ijt9', 1796023198);

-- --------------------------------------------------------

--
-- Table structure for table `stok_masuks`
--

CREATE TABLE `stok_masuks` (
  `id_stok_masuk` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `tanggal` datetime NOT NULL,
  `catatan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok_masuks`
--

INSERT INTO `stok_masuks` (`id_stok_masuk`, `id_user`, `tanggal`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-22 18:15:29', 'tidak ada', '2026-11-22 11:16:09', '2026-11-22 11:16:09'),
(2, 1, '2026-11-22 18:26:53', 'tidak ada', '2026-11-22 11:27:26', '2026-11-22 11:27:26'),
(3, 1, '2026-11-30 06:12:28', '-', '2026-11-29 23:12:46', '2026-11-29 23:12:46'),
(4, 1, '2026-11-30 06:13:02', '-', '2026-11-29 23:13:26', '2026-11-29 23:13:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(25) NOT NULL,
  `role` enum('manajer','kasir','pelanggan') NOT NULL DEFAULT 'kasir',
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nomorHp` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `role`, `email`, `password`, `nomorHp`, `created_at`, `updated_at`) VALUES
(1, 'Manajer', 'manajer', 'manajer@gmail.com', '$2y$12$B34Dt2kUAqiD4/yXtt05ueIvEwUx7gzvGLlZlV0miQd4Svt.XkswS', NULL, '2026-11-17 15:38:14', '2026-11-17 15:47:07'),
(2, 'Kasir 1', 'kasir', 'kasir@gmail.com', '$2y$12$g69NR6Q.RD7GbSr2D70wDuVdt.RXVY9qVPYGPQGYtwCPlL.zFXwoC', NULL, '2026-11-17 15:42:14', '2026-11-18 22:10:40'),
(3, 'adi', 'kasir', 'adi@gmail.com', '$2y$12$dfEIzFfqMcs9QEbsP3Xr3uNolRNQYfzfuLziZt8yHqFaAf8Xh0N8q', NULL, '2026-11-18 21:38:52', '2026-11-18 21:38:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahans`
--
ALTER TABLE `bahans`
  ADD PRIMARY KEY (`id_bahan`);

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
-- Indexes for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  ADD PRIMARY KEY (`detail_pesanan`),
  ADD KEY `detail_pesanans_id_menu_foreign` (`id_menu`);

--
-- Indexes for table `detail_stok_masuks`
--
ALTER TABLE `detail_stok_masuks`
  ADD PRIMARY KEY (`id_detail_stok`),
  ADD KEY `detail_stok_masuks_id_stok_masuk_foreign` (`id_stok_masuk`),
  ADD KEY `detail_stok_masuks_id_bahan_foreign` (`id_bahan`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `pesanans_id_user_foreign` (`id_user`);

--
-- Indexes for table `reseps`
--
ALTER TABLE `reseps`
  ADD PRIMARY KEY (`id_resep`),
  ADD KEY `reseps_id_menu_foreign` (`id_menu`),
  ADD KEY `reseps_id_bahan_foreign` (`id_bahan`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stok_masuks`
--
ALTER TABLE `stok_masuks`
  ADD PRIMARY KEY (`id_stok_masuk`),
  ADD KEY `stok_masuks_id_user_foreign` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nomorhp_unique` (`nomorHp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahans`
--
ALTER TABLE `bahans`
  MODIFY `id_bahan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  MODIFY `detail_pesanan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `detail_stok_masuks`
--
ALTER TABLE `detail_stok_masuks`
  MODIFY `id_detail_stok` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id_menu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pesanans`
--
ALTER TABLE `pesanans`
  MODIFY `id_pesanan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reseps`
--
ALTER TABLE `reseps`
  MODIFY `id_resep` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `stok_masuks`
--
ALTER TABLE `stok_masuks`
  MODIFY `id_stok_masuk` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanans`
--
ALTER TABLE `detail_pesanans`
  ADD CONSTRAINT `detail_pesanans_id_menu_foreign` FOREIGN KEY (`id_menu`) REFERENCES `menus` (`id_menu`);

--
-- Constraints for table `detail_stok_masuks`
--
ALTER TABLE `detail_stok_masuks`
  ADD CONSTRAINT `detail_stok_masuks_id_bahan_foreign` FOREIGN KEY (`id_bahan`) REFERENCES `bahans` (`id_bahan`),
  ADD CONSTRAINT `detail_stok_masuks_id_stok_masuk_foreign` FOREIGN KEY (`id_stok_masuk`) REFERENCES `stok_masuks` (`id_stok_masuk`);

--
-- Constraints for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD CONSTRAINT `pesanans_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);

--
-- Constraints for table `reseps`
--
ALTER TABLE `reseps`
  ADD CONSTRAINT `reseps_id_bahan_foreign` FOREIGN KEY (`id_bahan`) REFERENCES `bahans` (`id_bahan`),
  ADD CONSTRAINT `reseps_id_menu_foreign` FOREIGN KEY (`id_menu`) REFERENCES `menus` (`id_menu`);

--
-- Constraints for table `stok_masuks`
--
ALTER TABLE `stok_masuks`
  ADD CONSTRAINT `stok_masuks_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
