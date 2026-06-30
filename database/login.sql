-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 30, 2026 at 12:52 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `login`
--

-- --------------------------------------------------------

--
-- Table structure for table `master_bahan`
--

CREATE TABLE `master_bahan` (
  `master_bahan_id` bigint UNSIGNED NOT NULL,
  `nama_bahan` varchar(50) NOT NULL,
  `kategori` enum('sekali_pakai','berulang') NOT NULL,
  `jenis` enum('makanan','operasional') NOT NULL,
  `lokasi_simpan` enum('basah','kering') NOT NULL,
  `stok_min_persen` int DEFAULT '10',
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  `satuan_id` bigint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `master_bahan`
--

INSERT INTO `master_bahan` (`master_bahan_id`, `nama_bahan`, `kategori`, `jenis`, `lokasi_simpan`, `stok_min_persen`, `user_id`, `created_at`, `is_active`, `satuan_id`) VALUES
(1, 'Ayam Potongk', 'berulang', 'operasional', 'kering', 10, NULL, '2026-03-26 15:39:15', 0, 2),
(2, 'Sarung Tangan', 'berulang', 'operasional', 'kering', 10, NULL, '2026-03-26 15:39:15', 1, 1),
(3, 'Minyak Goreng', 'berulang', 'operasional', 'kering', 10, NULL, '2026-03-26 15:39:15', 1, 3),
(4, 'Wortel', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-03-26 15:39:15', 0, 1),
(5, 'Bawang Merah', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-03-26 15:39:15', 0, 1),
(6, 'Cumi-cumi', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-04-22 08:49:40', 0, 1),
(7, 'Kopi', 'berulang', 'operasional', 'kering', 10, NULL, '2026-04-22 09:19:47', 0, 4),
(8, 'Baskom', 'sekali_pakai', 'operasional', 'kering', 10, NULL, '2026-04-22 10:21:18', 1, 4),
(9, 'Garam', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-05-01 10:15:33', 0, 1),
(10, 'Gulaku', 'berulang', 'makanan', 'basah', 10, NULL, '2026-05-01 10:22:07', 0, 4),
(12, 'Jinten', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-05-01 13:55:07', 0, 2),
(13, 'Sabun Cuci piring', 'berulang', 'operasional', 'kering', 10, NULL, '2026-05-07 04:29:08', 1, 4),
(14, 'Jamur', 'berulang', 'makanan', 'kering', 10, NULL, '2026-05-12 07:49:29', 1, 4),
(15, 'Cabai Ijo', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-05-20 15:23:15', 1, 1),
(16, 'Pepaya', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-05-31 14:35:44', 1, 4),
(17, 'Alpukat', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-01 11:11:21', 0, 1),
(18, 'kepiting', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-06-03 08:19:15', 1, 1),
(19, 'coklat', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-07 10:10:26', 1, 4),
(20, 'es krim', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-07 12:53:00', 0, 1),
(21, 'Silver Queen Almond', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-06-12 17:43:24', 1, 4),
(22, 'Jamur Enoki', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-12 17:46:03', 1, 1),
(23, 'Sedotan', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-06-13 08:15:54', 1, 1),
(24, 'Masako', 'berulang', 'makanan', 'kering', 10, NULL, '2026-06-15 04:28:08', 1, 1),
(25, 'Kangkung', 'berulang', 'operasional', 'kering', 10, NULL, '2026-06-25 06:34:29', 1, 4),
(26, 'kayu', 'berulang', 'operasional', 'kering', 10, NULL, '2026-06-25 06:36:28', 1, 1),
(27, 'Silikon', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-25 12:20:05', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `notifikasi_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `role_target` enum('akuntansi','logistik','pimpinan','all') DEFAULT NULL,
  `judul` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tipe` varchar(50) DEFAULT 'info',
  `sudah_dibaca` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`notifikasi_id`, `user_id`, `role_target`, `judul`, `pesan`, `tipe`, `sudah_dibaca`, `created_at`) VALUES
(1, 3, NULL, '📋 Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-17 08:29:05'),
(2, 3, NULL, '📋 Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-17 08:31:08'),
(3, 1, NULL, '✅ Rencana Disetujui', 'Rencana nomor RNC-20260617-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-06-17 08:32:36'),
(4, 2, NULL, '📦 Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260617-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-06-17 08:32:36'),
(5, 1, NULL, '⚠️ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-002 perlu direvisi. Catatan: Beliin es krim 1 truk aja ya', 'error', 1, '2026-06-17 08:36:31'),
(6, 3, NULL, '🔄 Rencana Direvisi', 'Rencana nomor RNC-20260617-002 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-17 08:37:33'),
(7, 1, NULL, '✅ Rencana Disetujui', 'Rencana nomor RNC-20260617-002 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-06-17 08:38:05'),
(8, 2, NULL, '📦 Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260617-002 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-06-17 08:38:05'),
(9, 3, NULL, '📋 Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-17 09:47:01'),
(10, 1, NULL, '⚠️ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-003 perlu direvisi. Catatan: siappp', 'error', 1, '2026-06-17 09:49:44'),
(11, 3, NULL, '🔄 Rencana Direvisi', 'Rencana nomor RNC-20260617-003 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-17 09:50:08'),
(12, 3, NULL, '📋 Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-20 02:28:40'),
(13, 1, NULL, '⚠️ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-003 perlu direvisi. Catatan: Bissmillah kamu bisaaaaaa Niraaaaaa aku yakin kamu bisaaaa aaamiiiin', 'error', 1, '2026-06-21 04:50:57'),
(14, 3, NULL, '📋 Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-25 06:25:30'),
(15, 3, NULL, '🔄 Rencana Direvisi', 'Rencana nomor RNC-20260625-001 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-25 06:27:07'),
(16, 3, NULL, '🔄 Rencana Direvisi', 'Rencana nomor RNC-20260617-003 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-25 06:30:10'),
(17, 1, NULL, '✅ Rencana Disetujui', 'Rencana nomor RNC-20260625-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-06-25 06:42:05'),
(18, 2, NULL, '📦 Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260625-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-06-25 06:42:05'),
(19, 1, NULL, '⚠️ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-003 perlu direvisi. Catatan: Itsss Itu bahan di cek lagi', 'error', 1, '2026-06-25 06:43:34'),
(20, 3, NULL, '🔄 Rencana Direvisi', 'Rencana nomor RNC-20260617-003 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 0, '2026-06-27 07:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `penerimaan`
--

CREATE TABLE `penerimaan` (
  `penerimaan_id` bigint UNSIGNED NOT NULL,
  `rencana_id` bigint UNSIGNED NOT NULL,
  `tanggal_penerimaan` date NOT NULL,
  `nomor_nota` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'draft',
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `foto_nota` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penerimaan`
--

INSERT INTO `penerimaan` (`penerimaan_id`, `rencana_id`, `tanggal_penerimaan`, `nomor_nota`, `status`, `user_id`, `created_at`, `foto_nota`) VALUES
(1, 1, '2026-03-25', 'NOTA-001', 'diterima', 2, '2026-03-26 15:42:08', NULL),
(3, 1, '2026-04-04', 'MBG-1', 'diterima', NULL, '2026-04-04 15:45:35', NULL),
(4, 1, '2026-04-04', NULL, 'diterima', NULL, '2026-04-04 15:56:24', NULL),
(5, 5, '2026-04-05', NULL, 'diterima', NULL, '2026-04-05 06:40:20', NULL),
(6, 5, '2026-04-06', NULL, 'diterima', NULL, '2026-04-06 10:08:14', NULL),
(7, 5, '2026-04-07', 'AB-1', 'diterima', NULL, '2026-04-07 10:38:04', NULL),
(8, 5, '2026-04-07', NULL, 'diterima', NULL, '2026-04-07 10:45:29', NULL),
(9, 5, '2026-04-09', 'MBG-1', 'diterima', NULL, '2026-04-09 16:34:31', NULL),
(10, 11, '2026-04-10', '789-1', 'diterima', NULL, '2026-04-10 02:31:45', NULL),
(11, 11, '2026-04-10', '1001', 'menunggu', NULL, '2026-04-10 03:23:15', NULL),
(12, 10, '2026-04-10', 'SIKI-1', 'menunggu', NULL, '2026-04-10 04:34:26', NULL),
(13, 11, '2026-04-10', 'MBG-1', 'menunggu', NULL, '2026-04-10 05:38:05', NULL),
(14, 11, '2026-04-10', 'ww01', 'menunggu', NULL, '2026-04-10 05:42:09', 'penerimaan/nota/5NpTnAaBZTeUgSKYAN59uuctd1nTSfUTvGuZ6XgT.jpg'),
(15, 5, '2026-04-10', 'NOTA-2', 'menunggu', NULL, '2026-04-10 09:31:47', 'penerimaan/nota/s0kf4gbWHOVOiVRyH5nGPYQehFcHOSp3HYHokoDw.png'),
(16, 5, '2026-04-10', 'NOTA-4', 'menunggu', NULL, '2026-04-10 09:40:06', 'penerimaan/nota/3ox0eAZoTWPnZLqKgcKYeKaa9owKAzdjGKip1g8o.png'),
(20, 11, '2026-04-10', 'nt-1', 'menunggu', NULL, '2026-04-10 10:00:41', NULL),
(21, 12, '2026-04-11', 'nota-7', 'menunggu', NULL, '2026-04-10 10:13:52', 'penerimaan/nota/b8OWCifGSJToTwukZTDSYgLSwElBvkAEutZgkFc2.png'),
(22, 12, '2026-04-10', 'HAI', 'menunggu', NULL, '2026-04-10 10:19:08', 'penerimaan/nota/c0VoH41NTs592CKw3IRQgldlhW8QsVCTGFLZVcoT.png'),
(23, 12, '2026-04-10', 'IYA', 'menunggu', NULL, '2026-04-10 10:29:51', 'penerimaan/nota/jBr3GExv3BkPq1tpgNHD3mi7hYGhrefzHSBWX2sB.png'),
(24, 13, '2026-04-10', 'BWG-01', 'menunggu', NULL, '2026-04-10 11:23:43', 'penerimaan/nota/JlDsDRxQ8MY98uWC3TGNn05ATY5vH1QeDYcAg2WE.png'),
(25, 14, '2026-04-10', 'NOTA-8', 'menunggu', NULL, '2026-04-10 12:14:52', 'penerimaan/nota/ziTIHlOMP12lbwgY6q2dZCihsxoXJSOxZC84G2Zz.png'),
(26, 15, '2026-04-10', 'MBG-10', 'menunggu', NULL, '2026-04-10 13:07:14', NULL),
(27, 10, '2026-04-10', 'MBG-11', 'menunggu', NULL, '2026-04-10 13:55:35', NULL),
(28, 5, '2026-04-12', 'MBG-12', 'menunggu', NULL, '2026-04-12 15:02:17', 'penerimaan/nota/H05xGcjt6j1pZkfbxlR3OdSlHznji8uP07qiHK5t.png'),
(30, 5, '2026-04-12', 'MBG', 'menunggu', NULL, '2026-04-12 08:06:20', NULL),
(31, 5, '2026-04-12', 'MBG-14', 'menunggu', NULL, '2026-04-12 08:09:44', 'penerimaan/nota/zBU4B80py1yOFLJFSK2WawdcwGkrGgNb17YCI6dR.png'),
(39, 20, '2026-04-16', 'RNC-20260414-001', 'diterima', NULL, '2026-04-15 18:48:36', NULL),
(42, 30, '2026-04-27', 'RNC-20260427-003', 'diterima', NULL, '2026-04-27 09:09:54', NULL),
(43, 29, '2026-04-29', 'RNC-20260427-002', 'diterima', NULL, '2026-04-29 09:38:51', NULL),
(44, 28, '2026-04-30', 'RNC-20260427-001', 'diterima', NULL, '2026-04-29 18:20:02', NULL),
(45, 27, '2026-04-30', 'RNC-20260425-003', 'diterima', NULL, '2026-04-29 20:37:36', NULL),
(46, 25, '2026-04-30', 'RNC-20260425-001', 'diterima', NULL, '2026-04-29 21:03:20', NULL),
(47, 23, '2026-04-30', 'RNC-20260422-003', 'diterima', NULL, '2026-04-29 21:10:23', NULL),
(48, 9, '2026-05-01', NULL, 'diterima', NULL, '2026-05-01 01:17:22', 'penerimaan/nota/JEZyaFBoyGrSnJEhV9Ixd3E7iMJJ0eqW4exZuYpr.png'),
(49, 26, '2026-05-01', 'RNC-20260425-002', 'diterima', NULL, '2026-05-01 01:20:39', 'penerimaan/nota/KxE09I9uvSizH5WNeJ8ryjeyxjImYoWOW2FOveO7.png'),
(50, 21, '2026-05-01', 'RNC-20260422-001', 'diterima', NULL, '2026-05-01 06:56:23', NULL),
(51, 24, '2026-05-01', 'RNC-20260424-001', 'diterima', NULL, '2026-05-01 08:02:07', 'penerimaan/nota/Tet1zDC2mSTgW9e6CWMOzsxBX7Vds1vYQWoZ64sD.png'),
(52, 33, '2026-05-07', 'RNC-20260507-001', 'selesai', NULL, '2026-05-06 21:30:55', 'penerimaan/nota/5JUl1LpGhqTmbPl0VgBfPSqtxI4n0fxu3a6dkXEu.jpg'),
(53, 35, '2026-05-12', 'RNC-20260512-002', 'selesai', NULL, '2026-05-12 00:50:28', 'penerimaan/nota/CjJrtodKA16tsLqPjdoSVjH0UGl7iRdu1CjtJvqs.jpg'),
(54, 32, '2026-05-15', 'RNC-20260501-001', 'selesai', NULL, '2026-05-15 08:29:13', 'penerimaan/nota/uxe22Q3dFOCAQQH31Xqq19XZe0j7yOZ36rDWDgNK.png'),
(55, 53, '2026-05-31', 'RNC-20260531-004', 'selesai', NULL, '2026-05-31 14:47:05', NULL),
(56, 52, '2026-05-31', 'RNC-20260531-003', 'menunggu', NULL, '2026-05-31 16:14:02', '[\"penerimaan\\/nota\\/ikqd5laY2eFpd5fkPj0L6gIjjgcJBy745dbrCrnV.jpg\"]'),
(57, 51, '2026-05-31', 'RNC-20260531-002', 'menunggu', NULL, '2026-05-31 16:20:44', 'penerimaan/nota/I46VqffMRWPqzlR1IYgO4mnVGQxhbAffKqhncVgD.png'),
(58, 49, '2026-06-01', 'RNC-20260530-003', 'menunggu', NULL, '2026-06-01 04:38:09', NULL),
(59, 50, '2026-06-01', 'RNC-20260531-001', 'selesai', NULL, '2026-06-01 07:33:40', 'penerimaan/nota/yAD5ZoVSkImmeIryrvlkC2f2VrWhwjGcKhRJqvNa.jpg'),
(60, 47, '2026-06-01', 'RNC-20260530-001', 'menunggu', NULL, '2026-06-01 10:02:01', 'penerimaan/nota/zjx41SrpV723qNHUCtLTUVK4SQ2ntCV9Pu9EOXR7.png'),
(61, 48, '2026-06-01', 'RNC-20260530-002', 'selesai', NULL, '2026-06-01 10:59:35', '[\"penerimaan\\/nota\\/nlTnDQ7hji6L6XWo720VIBzMSAg7xxAgFedv1pda.png\",\"penerimaan\\/nota\\/xXmf8RjAZIcOn7KQhfGSmcmZX3GXK4Qx4xXxRbTz.png\",\"penerimaan\\/nota\\/yMwPAGVLm7byEEVS2RCuJt1W6hppAFPe279ysjSo.png\"]'),
(62, 46, '2026-06-01', 'RNC-20260529-003', 'menunggu', NULL, '2026-06-01 15:02:55', '[]'),
(63, 45, '2026-06-01', 'RNC-20260529-002', 'menunggu', NULL, '2026-06-01 15:04:19', '[]'),
(64, 36, '2026-06-01', 'RNC-20260520-001', 'menunggu', NULL, '2026-06-01 15:05:43', '[]'),
(65, 44, '2026-06-01', 'RNC-20260529-001', 'selesai', NULL, '2026-06-01 15:08:26', '[]'),
(66, 39, '2026-06-01', 'RNC-20260525-002', 'menunggu', NULL, '2026-06-01 15:23:34', '[]'),
(67, 38, '2026-06-01', 'RNC-20260525-001', 'dicek', NULL, '2026-06-01 15:35:54', '[]'),
(68, 42, '2026-06-01', 'RNC-20260526-003', 'dicek', NULL, '2026-06-01 15:49:32', '[]'),
(69, 54, '2026-06-01', 'RNC-20260601-001', 'selesai', NULL, '2026-06-01 15:59:09', '[\"penerimaan\\/nota\\/mllvbaWoyd5w55cIvNqMNIQPJqXkA2sIbemAyyjS.png\",\"penerimaan\\/nota\\/PjugNSIkISxAhvzo4tEcb5SEOYAi2y6e7Nu8lp8Y.png\",\"penerimaan\\/nota\\/qcUkfm4eIoYWak1HEqwtiIq0WI1oldLIPaEyGuVc.png\",\"penerimaan\\/nota\\/hB4dE3vp8JXnHT31A77igKKSS5gRRG3nMPTAlsl5.png\",\"penerimaan\\/nota\\/Jpr7TcHcPBLI0l83aEj3TgVQGYPwEscaZA8FMvs4.png\"]'),
(70, 55, '2026-06-02', 'RNC-20260602-001', 'selesai', NULL, '2026-06-01 23:58:11', '[\"penerimaan\\/nota\\/YFUBPtHjdAhE9G1YqxKFXKV2q3ct8qu8Cq26KHe7.png\",\"penerimaan\\/nota\\/n7Nhycq0P5HMLSU2kPPpGEzHax3JZOYMrN92Ycch.png\",\"penerimaan\\/nota\\/O1SFPeN3RLp2ieJdwtMF6POTrLZTv6x3TkMCaIKt.png\"]'),
(71, 56, '2026-06-03', 'RNC-20260603-001', 'selesai', NULL, '2026-06-03 08:19:40', '[\"penerimaan\\/nota\\/YtSLepagXbx2eYOauaB6ifkycMtLLnVDAEPHSob8.jpg\"]'),
(72, 57, '2026-06-07', 'RNC-20260607-001', 'selesai', NULL, '2026-06-07 10:12:13', '[]'),
(73, 57, '2026-06-07', 'RNC-20260607-001', 'dicek', NULL, '2026-06-07 10:14:25', '[]'),
(74, 58, '2026-06-07', 'RNC-20260607-002', 'selesai', NULL, '2026-06-07 11:15:01', '[\"penerimaan\\/nota\\/Ia5r51QpE4wsz67XzVkNvX5bIa284XjxzJ0RQqBM.png\"]'),
(75, 59, '2026-06-07', 'RNC-20260607-003', 'selesai', NULL, '2026-06-07 12:54:30', '[\"penerimaan\\/nota\\/9fVR7csvaGBABkeJ15Dol3IfmHrqzTveFpeCUN3J.png\",\"penerimaan\\/nota\\/ualvLOj9E5U0B3OuDNHYFV7bVlW8loR3asz2jR7Q.png\",\"penerimaan\\/nota\\/WuEiZD01xmzd89DeoIRVKxCTXwQXbrygyGUvZ8rv.png\"]'),
(76, 60, '2026-06-13', 'RNC-20260613-001', 'menunggu', NULL, '2026-06-12 17:47:17', '[\"penerimaan\\/nota\\/ruObtY10ulm4qX1actbcScq0qNZq4UZVnxX3U67p.jpg\",\"penerimaan\\/nota\\/E44ccUBLqwVD63p0mOgDBBnMxoneHs2hozjfGgCg.jpg\",\"penerimaan\\/nota\\/aC7Knwp2qmZUjRnqQvdN1hghajwcrYklLqiyEOUl.jpg\"]'),
(77, 60, '2026-06-13', 'RNC-20260613-001', 'selesai', NULL, '2026-06-12 17:47:19', '[\"penerimaan\\/nota\\/1qjVYvgqgxJa3zXdXg0DFloy2tUumanzzE5rfWkL.jpg\",\"penerimaan\\/nota\\/khdZ2CCM7rk21t3l6ojIQWvWDjegE7PqfX07o7dE.jpg\",\"penerimaan\\/nota\\/cE8XVMZ6ktRhLtv6oMFjn4ROiMq8t8jBvMfIhEtZ.jpg\"]'),
(78, 61, '2026-06-13', 'RNC-20260613-002', 'dicek', NULL, '2026-06-13 08:18:20', '[\"penerimaan\\/nota\\/qNd55iHOtSGlGW82qq16fbdQAfQiqkHty2COmUpM.jpg\"]'),
(79, 62, '2026-06-13', 'RNC-20260613-003', 'menunggu', NULL, '2026-06-13 09:35:43', '[]'),
(80, 63, '2026-06-13', 'RNC-20260613-004', 'selesai', NULL, '2026-06-13 09:57:47', '[]'),
(81, 64, '2026-06-15', 'RNC-20260615-001', 'dicek', NULL, '2026-06-15 04:31:10', '[\"penerimaan\\/nota\\/RSEwXtMEn07un8lvic3Eew7xtVBmiZDx9wBMHmhk.jpg\"]'),
(82, 65, '2026-06-25', 'RNC-20260617-001', 'dicek', NULL, '2026-06-25 06:48:35', '[\"penerimaan\\/nota\\/eQa7Has4QTvYqRRe3eDLWH4XthiAaLY9JLhrE9my.jpg\"]');

-- --------------------------------------------------------

--
-- Table structure for table `penerimaan_detail`
--

CREATE TABLE `penerimaan_detail` (
  `penerimaan_detail_id` bigint UNSIGNED NOT NULL,
  `penerimaan_id` bigint UNSIGNED NOT NULL,
  `master_bahan_id` bigint UNSIGNED NOT NULL,
  `jumlah_rencana` decimal(10,2) DEFAULT NULL,
  `jumlah_datang` decimal(10,2) DEFAULT NULL,
  `jumlah_baik` decimal(10,2) DEFAULT NULL,
  `jumlah_rusak` decimal(10,2) DEFAULT NULL,
  `harga_satuan` decimal(12,2) DEFAULT NULL,
  `foto_baik` text DEFAULT NULL,
  `foto_rusak` text DEFAULT NULL,
  `foto_timbangan` text DEFAULT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `supplier_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penerimaan_detail`
--

INSERT INTO `penerimaan_detail` (`penerimaan_detail_id`, `penerimaan_id`, `master_bahan_id`, `jumlah_rencana`, `jumlah_datang`, `jumlah_baik`, `jumlah_rusak`, `harga_satuan`, `foto_baik`, `foto_rusak`, `keterangan`, `supplier_id`) VALUES
(1, 1, 1, '50.00', '50.00', '48.00', '2.00', '35000.00', NULL, NULL, NULL, NULL),
(2, 1, 2, '30.00', '30.00', '30.00', '0.00', '12000.00', NULL, NULL, NULL, NULL),
(3, 1, 3, '10.00', '10.00', '10.00', '0.00', '15000.00', NULL, NULL, NULL, NULL),
(4, 1, 4, '20.00', '20.00', '18.00', '2.00', '8000.00', NULL, NULL, NULL, NULL),
(5, 1, 5, '10.00', '10.00', '10.00', '0.00', '25000.00', NULL, NULL, NULL, NULL),
(8, 3, 1, '50.00', '50.00', '40.00', '8.00', '35000.00', NULL, NULL, NULL, NULL),
(9, 3, 2, '30.00', '30.00', '30.00', '0.00', '12000.00', NULL, NULL, NULL, NULL),
(10, 3, 3, '10.00', '10.00', '10.00', '0.00', '15000.00', NULL, NULL, NULL, NULL),
(11, 3, 5, '10.00', '20.00', '19.00', '1.00', '25000.00', NULL, NULL, NULL, NULL),
(12, 4, 1, '50.00', '50.00', '50.00', '0.00', '35000.00', NULL, NULL, NULL, NULL),
(13, 4, 2, '30.00', '30.00', '30.00', '0.00', '12000.00', NULL, NULL, NULL, NULL),
(14, 4, 3, '10.00', '10.00', '9.00', '1.00', '15000.00', NULL, NULL, NULL, NULL),
(15, 4, 5, '10.00', '7.00', '7.00', '0.00', '25000.00', NULL, NULL, NULL, NULL),
(16, 4, 4, '0.00', '5.00', '5.00', '0.00', '4000.00', NULL, NULL, NULL, NULL),
(17, 5, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', NULL, NULL, 'ok', NULL),
(18, 5, 4, '0.00', '90.00', '90.00', '0.00', '7500.00', NULL, NULL, NULL, NULL),
(19, 6, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', NULL, NULL, NULL, NULL),
(20, 7, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', NULL, NULL, NULL, NULL),
(21, 8, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', NULL, NULL, NULL, NULL),
(22, 8, 1, '0.00', '30.00', '30.00', '0.00', '8000.00', NULL, NULL, NULL, NULL),
(23, 9, 1, '80.00', '80.00', '75.00', '5.00', '9000.00', NULL, NULL, 'ok', NULL),
(24, 9, 3, '0.00', '75.00', '75.00', '0.00', '15000.00', NULL, NULL, NULL, NULL),
(25, 10, 1, '20.00', '20.00', '20.00', '0.00', '9000.00', NULL, NULL, NULL, NULL),
(26, 11, 1, '20.00', '20.00', '20.00', '0.00', '9000.00', 'penerimaan/baik/E9uphZ4mx4TXE1nhnLm9IdjiJKw2RD21xo8W28mF.jpg', 'penerimaan/rusak/ZjTI4weQ0vcHfShbypE14ZxPIokmNatONvrukQeC.jpg', NULL, NULL),
(27, 11, 2, '0.00', '30.00', '30.00', '0.00', '0.00', 'penerimaan/baik/iQRPCmxXwXtNydIdqwAXBpjaq8lyUu8FRWwtKxq2.jpg', NULL, NULL, NULL),
(28, 12, 3, '90.00', '90.00', '82.00', '8.00', '9000.00', NULL, NULL, 'kurnya jam 6', NULL),
(29, 12, 1, '900.00', '900.00', '700.00', '200.00', '10000.00', 'penerimaan/baik/aOeSW7GZDoVE1baJT4XDrVCKxixEyhRZktvVJaHJ.jpg', NULL, NULL, NULL),
(30, 12, 2, '0.00', '40.00', '40.00', '0.00', '15000.00', NULL, NULL, 'tambahan yg kurg', NULL),
(31, 13, 1, '20.00', '18.00', '18.00', '0.00', '9000.00', 'penerimaan/baik/K1pLUZImXWNG8f5F3Ke3GeGfoiQIwqLwdBbv1SQd.jpg', 'penerimaan/rusak/Oy30mgisloVMpqTbnAD6aDLGOdrqUUFhjykUx7Tc.jpg', 'kurang 2', 1),
(32, 14, 1, '20.00', '20.00', '20.00', '0.00', '9000.00', 'penerimaan/baik/0nEF33U6m6F4on3FGSIm66ziVqKzesfXbU00OAn4.png', NULL, NULL, 1),
(33, 14, 2, '0.00', '10.00', '10.00', '0.00', '10000.00', 'penerimaan/baik/ttC52P8in6K6XnG8rb7814MGyg6UBIGyFnziG7xe.png', NULL, NULL, 2),
(34, 15, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', 'penerimaan/baik/1X0PgllyZFXTYS4cGHhZgz8k2BGL7lC3psfbaIJX.png', 'penerimaan/rusak/fsYy20FRt8hH78dctScJIsJv8zTaOz6tRmCDUqY7.png', 'Bissmillah', 1),
(35, 16, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', 'penerimaan/baik/gtBRvJsM5iCXf7hll8w8CllyC0nH1Mz42M6UW5P8.png', 'penerimaan/rusak/O2v4RdglNRt7JKRobomA1vz7D97QYS5H0wlYBLeP.png', NULL, 1),
(36, 16, 4, '0.00', '90.00', '90.00', '0.00', '5000.00', 'penerimaan/baik/2RkAkAivjDctFZyDZgL4wdtgTJ9rEDj58DRKRI8Y.png', 'penerimaan/rusak/5CXVpc69dYWo107eAVZ63Ol02hm9LtInhRekQbpM.png', NULL, 2),
(39, 20, 1, '20.00', '20.00', '20.00', '0.00', '9000.00', 'penerimaan/baik/YFG1zHtaQgcn7TPw8NlhCFU2ChuCV0gHw4xfDCBT.jpg', 'penerimaan/rusak/PABgNTLRLQmE3LLAZ0bbQxkeLqbIl32KCEmRoKh6.png', NULL, 1),
(40, 20, 5, '0.00', '30.00', '29.00', '1.00', '8000.00', NULL, 'penerimaan/rusak/cdmKe0jgkk4As2yMpOd8RiVdOVeYO4ncHqHAeHSA.png', 'tambahan', 2),
(41, 21, 2, '20.00', '20.00', '20.00', '0.00', '30000.00', 'penerimaan/baik/wWcpy8AdM0rdRumujnqOyevj64PSnVUdsvZb94uH.jpg', NULL, 'ok', 1),
(42, 22, 2, '20.00', '20.00', '20.00', '0.00', '30000.00', 'penerimaan/baik/5IhHOA7U8LctEH2vSFJMRdZdqJPgnUzxe4mZu62j.jpg', 'penerimaan/rusak/fzlCyIbZKZMHut5NBZpzA8f57fPPo991LfqyLcrU.jpg', 'ok', 1),
(43, 23, 2, '20.00', '20.00', '20.00', '0.00', '30000.00', NULL, NULL, 'YES', 1),
(44, 24, 3, '40.00', '40.00', '40.00', '0.00', '17000.00', NULL, NULL, NULL, 1),
(45, 24, 1, '50.00', '50.00', '50.00', '0.00', '10000.00', NULL, NULL, NULL, 1),
(46, 25, 2, '100.00', '100.00', '100.00', '0.00', '12000.00', 'penerimaan/baik/F96khUwdbv1xTydsPql0dvkGqbiVyVQqMKpRsw7J.png', 'penerimaan/rusak/mxKcGIGfVJcIqdlU5dMo1BXQVcOHL8ub3LNO2ScJ.png', NULL, 2),
(47, 25, 4, '80.00', '80.00', '80.00', '0.00', '10000.00', NULL, NULL, NULL, 1),
(48, 25, 5, '0.00', '70.00', '65.00', '5.00', '10000.00', NULL, NULL, 'tambhan', 1),
(49, 26, 3, '90.00', '90.00', '90.00', '0.00', '9000.00', 'penerimaan/baik/eSHS5yujZfH3Qf7docgZ9OjPBQ6Cea2EA7sEC0I2.png', NULL, NULL, 2),
(50, 27, 3, '90.00', '90.00', '90.00', '0.00', '9000.00', NULL, NULL, NULL, 2),
(51, 27, 1, '900.00', '900.00', '90.00', '810.00', '10000.00', NULL, NULL, NULL, 1),
(52, 27, 4, '0.00', '70.00', '60.50', '9.50', '7000.00', NULL, NULL, 'ok', 2),
(53, 28, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', 'penerimaan/baik/uZpk8Uc45UHlAebS4OkNNTbRlOGuQkr21iNxVLvJ.png', 'penerimaan/rusak/EZgnoF6gLeDQQus8ijZdkXgTU8mwD3UXLnog0BN2.png', 'Bissmillah', 1),
(54, 30, 1, '80.00', '80.00', '75.00', '5.00', '9000.00', NULL, NULL, NULL, 1),
(55, 31, 1, '80.00', '80.00', '80.00', '0.00', '9000.00', 'penerimaan/baik/W85rrziv9NBJNEsJnB9igqAtA8rDJuitQBxetq3b.webp', NULL, 'Alhamdulillah', 1),
(56, 31, 2, '0.00', '90.00', '90.00', '0.00', '9000.00', 'penerimaan/baik/HIX5sBRE28ebuK3nOowpRCwr2ZqJ47kc15fiMYhV.jpg', NULL, NULL, 2),
(71, 39, 2, '80.00', '80.00', '80.00', '0.00', '80000.00', NULL, NULL, NULL, 2),
(72, 39, 2, '0.00', '35.90', '35.00', '0.90', '7500.00', NULL, NULL, 'retur dikit', 1),
(78, 42, 2, '0.01', '0.01', '0.01', '0.00', '17500.00', NULL, NULL, NULL, 2),
(79, 43, 3, '99.00', '99.00', '99.00', '0.00', '82000.00', NULL, NULL, NULL, 2),
(80, 43, 8, '0.00', '99.00', '99.00', '0.00', '7500.00', NULL, NULL, 'tambahan', 1),
(81, 44, 5, '100.00', '100.00', '97.00', '3.00', '45000.00', NULL, NULL, NULL, 1),
(82, 44, 3, '0.00', '90.00', '90.00', '0.00', '7500.00', NULL, NULL, 'tambahan', 2),
(83, 45, 8, '900.00', '888.00', '888.00', '0.00', '7500.00', NULL, NULL, NULL, 1),
(84, 45, 6, '80.00', '90.00', '90.00', '0.00', '9000.00', NULL, NULL, NULL, 2),
(85, 46, 2, '12.00', '12.00', '12.00', '0.00', '80000.00', 'penerimaan/baik/pVy22lv0GMbformqLsBsBmfkeYtkcOYYEiEqamAJ.jpg', NULL, NULL, 2),
(86, 46, 3, '59.00', '59.00', '59.00', '0.00', '15000.00', 'penerimaan/baik/4dwRBuDbsNF2xbOlIwpfQUG9Z76c7OGhCCDmRWCO.jpg', 'penerimaan/rusak/aw4FfuDb1AkDj90yl3Ps4hHhgq6ClMgQ6EDyf5DN.jpg', '0ok', 1),
(87, 47, 1, '90.00', '90.00', '90.00', '0.00', '9000.00', NULL, NULL, NULL, 1),
(88, 47, 4, '80.00', '80.00', '80.00', '0.00', '15000.00', NULL, NULL, NULL, 3),
(89, 48, 3, '100.00', '95.00', '95.00', '0.00', '13000.00', 'penerimaan/baik/x3Qng8YH3niowmb7CSkoMTehQpRDliwWd54PsmeE.png', NULL, NULL, 1),
(90, 49, 3, '48.00', '48.00', '48.00', '0.00', '50000.00', NULL, NULL, NULL, 2),
(91, 49, 8, '0.00', '89.00', '89.00', '0.00', '14000.00', 'penerimaan/baik/w1dFDn1eRPQAAjyUrhvUSlw5XYzsCx4JruL05rP3.png', NULL, 'bihun oke', 2),
(92, 50, 3, '80.00', '80.00', '80.00', '0.00', '17.50', NULL, NULL, NULL, 1),
(93, 50, 1, '1000.00', '1000.00', '1000.00', '0.00', '7.50', NULL, NULL, NULL, 2),
(94, 50, 12, '0.00', '70.00', '65.00', '5.00', '70.00', 'penerimaan/baik/ZE0vFWwKwSiyB7knSzJjy41l6YsJtnS4YUC6ezV6.png', 'penerimaan/rusak/UM9KxYyEl6mthNVA3yTt8PTJZ00UiGfTPyOM8MfK.png', NULL, 1),
(95, 51, 2, '15.00', '15.00', '15.00', '0.00', '17500.00', 'penerimaan/baik/qFAWgXSyCgktDmXMNYK26DvixJsROsw7SCYvwwFa.png', 'penerimaan/rusak/ovX5qKZu0pq7bMzq4OJ0Izd8CRF9At1Jyuxl2fFR.png', 'OK', 2),
(96, 51, 2, '0.00', '70.00', '70.00', '0.00', '20000.00', NULL, NULL, 'tambahan', 2),
(97, 52, 3, '10.50', '11.00', '11.00', '0.00', '7500.00', 'penerimaan/baik/jPt8Ql0Sqy4OwDtJ0se0SJvWRPMUqy4oRyOkVYZg.jpg', 'penerimaan/rusak/LBWUgjJ3iBM59WM0otEpJ6J1gSpCdJ8L3KaVBZqS.jpg', 'tambah', 2),
(98, 52, 6, '900.00', '900.00', '89.50', '810.50', '9000.00', 'penerimaan/baik/SgHzjXG9OdLME3bKDIulbCGZnlyIwgQztLOZVvFo.jpg', 'penerimaan/rusak/Lcq7V5NggMVvpqGbMFbX63I0ayxVkVswVprowAAV.jpg', NULL, 1),
(99, 52, 13, '0.00', '60.00', '60.00', '0.00', '70000.00', 'penerimaan/baik/AWACqL1gV135nR4hDgwQFSBiMHYnpiGC0jKCklZ4.jpg', NULL, NULL, 2),
(100, 53, 8, '20.00', '20.00', '19.00', '1.00', '5000.00', 'penerimaan/baik/SBLac6VRSkkLgnCUzCcN0OF4dASCkEDE6AoWLniN.jpg', NULL, NULL, 1),
(101, 53, 14, '0.00', '10.00', '10.00', '0.00', '8000.00', NULL, NULL, 'tambhan', 2),
(102, 54, 10, '8.00', '9.00', '9.00', '0.00', '80000.00', 'penerimaan/baik/ew2tl2B1MeI3OmzXGD9qlnIZIcw3ulYQtPmEVnni.png', 'penerimaan/rusak/ZoVuf3fKCd3Yu0jOERpDRQC9QAF2sOFpYp9hd2df.jpg', 'Bissmillah', 1),
(103, 54, 8, '0.00', '90.00', '80.00', '10.00', '20000.00', 'penerimaan/baik/aRg3nqsr7luyORvpqpXh7B29aaSKpei4eYuuKBgs.png', NULL, 'ok', 1),
(104, 55, 15, '45.00', '90.00', '80.00', '10.00', '55555.00', NULL, NULL, NULL, 3),
(105, 55, 10, '9.00', '90.00', '80.00', '10.00', '99000.00', NULL, NULL, NULL, 1),
(106, 56, 15, '90.00', '56.00', '56.00', '0.00', '9000.00', 'penerimaan/baik/8vF78IktTIWpUT7ZLU1445sOsvzAO7zrCDRZ7XCK.jpg', 'penerimaan/rusak/Byoenag966ncPh0x5KLXc5WDdgYYtwdyMKLVVgKN.jpg', NULL, 2),
(107, 57, 5, '8989.00', '66.00', '66.00', '0.00', '17500.00', NULL, NULL, NULL, 2),
(108, 57, 14, '90.00', '66.00', '66.00', '0.00', '8989.00', 'penerimaan/baik/mn59tQABa1xXaHQYtEay0A3fGle7hgZuqDoh9eAz.png', NULL, NULL, 1),
(109, 57, 13, '0.00', '55.00', '55.00', '0.00', '8000.00', NULL, NULL, NULL, 2),
(110, 58, 14, '23.00', '33.00', '33.00', '0.00', '7000.00', NULL, NULL, NULL, 2),
(111, 59, 15, '90.00', '445.00', '445.00', '0.00', '90000.00', NULL, NULL, NULL, 1),
(112, 59, 3, '0.00', '789.00', '789.00', '0.00', '34444.00', NULL, NULL, NULL, 1),
(113, 60, 15, '55.00', '55.00', '55.00', '0.00', '8000.00', NULL, NULL, NULL, 1),
(114, 60, 13, '5567.00', '5567.00', '5567.00', '0.00', '7000.00', NULL, NULL, NULL, 1),
(115, 60, 14, '890.00', '556.00', '556.00', '0.00', '998.00', NULL, NULL, NULL, 2),
(116, 60, 10, '0.00', '334.00', '334.00', '0.00', '6700.00', NULL, NULL, NULL, 2),
(117, 61, 15, '1.00', '66.00', '66.00', '0.00', '17500.00', NULL, NULL, NULL, 2),
(118, 62, 14, '22.00', '22.00', '22.00', '0.00', '10000.00', 'penerimaan/baik/rF4I4LLgy8LcLAPZK64Cm7Pzb8kh1WThjjHY6Tjw.png', 'penerimaan/rusak/M4o334tQIsLRQPcbhdRgoqsY5vFeKg7Bbix7QoiD.png', NULL, 2),
(119, 62, 5, '22.00', '22.00', '22.00', '0.00', '7500.00', 'penerimaan/baik/ym4F6hoZv0apcG3j5y8hc95mxgytpdkm9D2tZROT.png', 'penerimaan/rusak/pDWFTrvpkXWgRdSI7NAryMDPHJmrRwMJ9wsphtEv.png', NULL, 1),
(120, 63, 5, '44.00', '22.00', '22.00', '0.00', '80000.00', NULL, NULL, NULL, 1),
(121, 63, 10, '122.00', '23.00', '23.00', '0.00', '10000.00', NULL, NULL, NULL, 2),
(122, 63, 16, '0.00', '22.00', '22.00', '0.00', '32.00', 'penerimaan/baik/JZxvIgESHnvjnmgDYovG244DZsRaQv86N57Oagbq.jpg', NULL, NULL, 2),
(123, 64, 15, '100.00', '333.00', '333.00', '0.00', '8700.00', 'penerimaan/baik/YV55vNnXP3RbP1qo3R3FmesgAbG43ADWHJE6K6U1.png', NULL, NULL, 2),
(124, 64, 13, '30.00', '333.00', '333.00', '0.00', '15000.00', NULL, 'penerimaan/rusak/NW3EnCnh1oCU6I0Nk5zwpGGwZgacwkeIfFzgGQMt.png', NULL, 1),
(125, 65, 15, '1200.00', '76.00', '76.00', '0.00', '7000.00', 'penerimaan/baik/jUb4YNjRaLypmJzvMIWc9Sv9GMUCBXIkoMP3qMoX.png', 'penerimaan/rusak/UxCAgae1M24xG7PZG8eBU2vgUkatWjCHqrHUVAgw.png', NULL, 2),
(126, 66, 15, '22.00', '22.00', '22.00', '0.00', '7000.00', NULL, NULL, NULL, 1),
(127, 67, 13, '1000.00', '999.00', '999.00', '0.00', '10000.00', 'penerimaan/baik/Nv1si8gMQIibm9bLKcqlIsu6HXjK2JJv28nzbUuy.png', 'penerimaan/rusak/TAAya5pXYC5KYwPlracL1utKCq9Ej0xx3r0kZ0Tf.png', NULL, 3),
(128, 67, 8, '0.00', '67.00', '66.00', '1.00', '8000.00', 'penerimaan/baik/DCJZQmKbbMM4Vhx5fhRBAKlNXpA9pISr89m8Tmoy.jpg', 'penerimaan/rusak/8sJgX9V43Fqu0F4ZmCGBoxu34JVCsfm7FAOaFP8Z.jpg', NULL, 2),
(129, 68, 13, '3.00', '567.00', '565.00', '2.00', '70009.00', NULL, NULL, NULL, 3),
(130, 69, 3, '22.00', '456.00', '456.00', '0.00', '17500.00', NULL, NULL, NULL, 2),
(131, 70, 10, '567.00', '456.00', '456.00', '0.00', '7000.00', NULL, NULL, 'i love you', 2),
(132, 70, 10, NULL, '456.00', '456.00', '0.00', '7000.00', NULL, NULL, 'okeiiii', 2),
(133, 70, 10, NULL, '456.00', '456.00', '0.00', '7000.00', NULL, NULL, 'Bissmillah bisaa', 1),
(134, 70, 16, NULL, '1.00', '0.00', '1.00', '7000.00', NULL, NULL, NULL, 3),
(135, 70, 15, NULL, '9889.00', '9000.00', '889.00', '9000.00', NULL, NULL, NULL, 1),
(136, 70, 10, NULL, '456.00', '456.00', '0.00', '7000.00', NULL, NULL, NULL, 2),
(137, 70, 10, NULL, '456.00', '456.00', '0.00', '7000.00', NULL, NULL, NULL, 2),
(138, 70, 10, NULL, '456.00', '456.00', '0.00', '7000.00', NULL, NULL, NULL, 1),
(139, 70, 16, NULL, '1.00', '0.00', '1.00', '7000.00', NULL, NULL, NULL, 3),
(140, 70, 15, NULL, '9889.00', '9000.00', '889.00', '9000.00', NULL, NULL, NULL, 1),
(141, 70, 3, NULL, '34.00', '34.00', '0.00', '9000.00', NULL, NULL, NULL, 1),
(142, 69, 16, NULL, '800.00', '800.00', '0.00', '8000.00', NULL, NULL, NULL, 2),
(143, 69, 13, NULL, '5644.00', '5644.00', '0.00', '5677.00', NULL, NULL, NULL, 2),
(144, 71, 8, '345.00', '45.00', '45.00', '0.00', '45000.00', NULL, NULL, NULL, 1),
(145, 71, 18, '0.00', '345.00', '345.00', '0.00', '4500.00', NULL, NULL, 'okk', 2),
(146, 72, 15, '678.00', '650.00', '650.00', '0.00', '7500.00', 'penerimaan/baik/twMijgzEuWfpZib2TjJ2vDxXJjqeMOXYj10zF2JU.png', NULL, NULL, 1),
(147, 72, 19, '0.00', '56.00', '50.00', '6.00', '8000.00', 'penerimaan/baik/iY9EpnPVWMifewI6rdxhC5aQEExxmOnMFmiFyK03.png', NULL, NULL, 1),
(148, 73, 15, '678.00', '650.00', '650.00', '0.00', '7500.00', 'penerimaan/baik/CSSdrk7BclN5mRMApcXtY3nVsKRUh6Y5m6t2dTEM.png', NULL, NULL, 1),
(149, 72, 2, NULL, '678.00', '567.00', '111.00', '9000.00', NULL, NULL, NULL, 1),
(150, 72, 2, NULL, '678.00', '678.00', '0.00', '8000.00', NULL, NULL, NULL, 2),
(151, 74, 5, '789.00', '800.00', '750.00', '50.00', '7000.00', 'penerimaan/baik/DIgXn21mhOtrVTErXiAnlxgtSjt8Uk7NBthvrL4Q.png', 'penerimaan/rusak/krPzPQAkPlQxmoQvmFFwHDbZeL7uw7XFYgmcGZXw.png', NULL, 1),
(152, 74, 5, '789.00', '677.00', '677.00', '0.00', '10000.00', 'penerimaan/baik/92rqQpP9K3kfJvv7QKsjQOdXVSlDU4D7DvyvniX1.png', NULL, NULL, 2),
(153, 74, 16, NULL, '567.00', '567.00', '0.00', '8900.00', NULL, NULL, 'tambahan', 3),
(154, 75, 8, '789.00', '800.00', '800.00', '0.00', '8000.00', NULL, NULL, NULL, 2),
(155, 75, 20, '0.00', '909.00', '800.00', '109.00', '8000.00', 'penerimaan/baik/4amc70CMJmnFiWEG2NFEritrDkPrN9jxGgwds0E3.png', NULL, NULL, 1),
(156, 73, 13, NULL, '890.00', '890.00', '0.00', '9000.00', NULL, NULL, NULL, 1),
(157, 76, 21, '100.00', '100.00', '100.00', '0.00', '9000.00', 'penerimaan/baik/y0xtSnnqRyQs2moPkPMoDlJWsV3jfY3fPCmag808.png', NULL, NULL, 3),
(158, 76, 22, '0.00', '200.00', '150.00', '50.00', '9500.00', NULL, NULL, NULL, 1),
(159, 77, 21, '100.00', '100.00', '100.00', '0.00', '9000.00', 'penerimaan/baik/zNnxjXMxTuwKOmn1133zR2TeBv80Mb0jdhJz6jq7.png', NULL, NULL, 3),
(160, 77, 22, '0.00', '200.00', '150.00', '50.00', '9500.00', NULL, NULL, NULL, 1),
(161, 78, 23, '15.00', '15.00', '15.00', '5.00', '5000.00', 'penerimaan/baik/RtN2N2Xf448RLSYvgQ6PoTGv5xnXW6ViKx0kxYzG.jpg', NULL, NULL, 1),
(162, 78, 23, '0.00', '5.00', '5.00', '0.00', '6000.00', NULL, NULL, NULL, 2),
(163, 79, 23, '20.00', '100.00', '0.00', '100.00', '2111.00', NULL, NULL, NULL, 3),
(164, 80, 23, '90.00', '10.00', '10.00', '0.00', '10000.00', NULL, NULL, 'sama', 3),
(165, 80, 23, '0.00', '10.00', '5.00', '5.00', '9500.00', 'penerimaan/baik/5O5WAFspfCKX4deglY1nk11RfsQsfqytqZ5Vv567.jpg', NULL, 'okey', 1),
(166, 81, 24, '10.00', '20.00', '15.00', '5.00', '10000.00', NULL, NULL, NULL, 1),
(167, 81, 24, '0.00', '5.00', '5.00', '0.00', '7000.00', NULL, NULL, NULL, 3),
(168, 81, 24, NULL, '10.00', '10.00', '0.00', '10000.00', NULL, NULL, NULL, 1),
(169, 79, 24, NULL, '100.00', '100.00', '0.00', '3000.00', NULL, NULL, NULL, 1),
(170, 82, 19, '1000.00', '900.00', '900.00', '0.00', '16000.00', 'penerimaan/baik/Bj3VN6AbKXsbHymQl5BN6nlyNDGjDAYZdH1I8081.jpg', 'penerimaan/rusak/LMKICkp49q5EH7aKKd7MMNOgQNBvTuCrT6XM50GF.jpg', 'Bissmillah', 1),
(171, 82, 20, '2000.00', '2100.00', '2000.00', '100.00', '90888.00', 'penerimaan/baik/kYTr6Tap7Y9ZhcgPDKvDlV62SEtPKGauKu7yBZpF.jpg', 'penerimaan/rusak/hyuyLRuRJgzAdtR4pchexFMaPaSXfnFKTUv1y6BE.jpg', NULL, 1),
(172, 82, 13, NULL, '7000.00', '7000.00', '0.00', '70000.00', NULL, NULL, 'baru', 3);

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan`
--

CREATE TABLE `penggunaan` (
  `penggunaan_id` bigint UNSIGNED NOT NULL,
  `tanggal_penggunaan` date NOT NULL,
  `jenis_penggunaan` enum('racik','kitchen','pemorsian','operasional') NOT NULL,
  `jumlah_porsi` int DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('proses','selesai') DEFAULT 'proses',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penggunaan`
--

INSERT INTO `penggunaan` (`penggunaan_id`, `tanggal_penggunaan`, `jenis_penggunaan`, `jumlah_porsi`, `user_id`, `status`, `completed_at`, `created_at`) VALUES
(1, '2026-03-25', 'kitchen', 100, '2', 'proses', NULL, '2026-03-26 15:42:53'),
(2, '2026-05-07', 'racik', 100, NULL, 'proses', NULL, '2026-05-07 08:29:13'),
(3, '2026-05-07', 'racik', NULL, 'Logistik', 'proses', NULL, '2026-05-07 08:40:17'),
(4, '2026-05-07', 'racik', 345, 'Logistik', 'proses', NULL, '2026-05-09 10:10:21'),
(5, '2026-05-07', 'racik', NULL, 'Logistik', 'proses', NULL, '2026-05-09 10:33:01'),
(6, '2026-05-10', 'pemorsian', 2100, 'Logistik', 'proses', NULL, '2026-05-10 08:07:03'),
(7, '2026-05-10', 'kitchen', NULL, 'Logistik', 'proses', NULL, '2026-05-10 08:16:08'),
(8, '2026-05-10', 'kitchen', NULL, 'Logistik', 'proses', NULL, '2026-05-10 09:19:50'),
(9, '2026-05-10', 'pemorsian', NULL, 'Logistik', 'proses', NULL, '2026-05-10 09:21:41'),
(10, '2026-05-11', 'operasional', 50, 'Logistik', 'proses', NULL, '2026-05-11 06:19:21'),
(11, '2026-05-11', 'pemorsian', NULL, 'Logistik', 'proses', NULL, '2026-05-11 06:21:19'),
(12, '2026-05-11', 'racik', 2098, 'Logistik', 'proses', NULL, '2026-05-11 06:22:41'),
(13, '2026-05-11', 'kitchen', 2097, 'Logistik', 'proses', NULL, '2026-05-11 06:24:20'),
(14, '2026-05-12', 'racik', NULL, 'Logistik', 'proses', NULL, '2026-05-12 07:54:26'),
(15, '2026-05-15', 'kitchen', NULL, 'Logistik', 'proses', NULL, '2026-05-15 14:10:31'),
(16, '2026-05-15', 'racik', NULL, 'Logistik', 'proses', NULL, '2026-05-15 15:32:06'),
(17, '2026-05-15', 'racik', 2100, 'Logistik', 'proses', NULL, '2026-05-15 16:03:13'),
(18, '2026-05-15', 'racik', NULL, 'Logistik', 'proses', NULL, '2026-05-15 16:22:25'),
(19, '2026-05-15', 'racik', 2100, 'Logistik', 'proses', NULL, '2026-05-15 16:25:19'),
(20, '2026-05-15', 'kitchen', NULL, 'Logistik', 'proses', NULL, '2026-05-15 16:26:04'),
(21, '2026-05-15', 'pemorsian', 2100, 'Logistik', 'proses', NULL, '2026-05-15 16:26:51'),
(22, '2026-05-15', 'pemorsian', NULL, 'Logistik', 'proses', NULL, '2026-05-15 16:28:05'),
(23, '2026-05-15', 'operasional', 100, 'Logistik', 'proses', NULL, '2026-05-15 16:28:53'),
(24, '2026-05-15', 'kitchen', 197, 'Logistik', 'proses', NULL, '2026-05-15 16:30:23'),
(25, '2026-05-22', 'pemorsian', NULL, 'Logistik', 'proses', NULL, '2026-05-22 13:22:31'),
(26, '2026-05-22', 'pemorsian', 1200, 'Logistik', 'proses', NULL, '2026-05-22 13:23:46'),
(27, '2026-05-22', 'operasional', NULL, 'Logistik', 'proses', NULL, '2026-05-22 13:30:15'),
(28, '2026-05-26', 'racik', 2098, 'Logistik', 'proses', NULL, '2026-05-26 06:42:42'),
(29, '2026-05-26', 'pemorsian', NULL, 'Logistik', 'proses', NULL, '2026-05-26 06:45:15'),
(30, '2026-06-02', 'racik', NULL, 'Logistik', 'proses', NULL, '2026-06-02 04:41:08'),
(31, '2026-06-02', 'kitchen', NULL, 'Staff', 'proses', NULL, '2026-06-02 07:40:34'),
(32, '2026-06-02', 'pemorsian', NULL, 'Staff', 'proses', NULL, '2026-06-02 07:41:20'),
(33, '2026-06-03', 'racik', 243, 'Staff', 'proses', NULL, '2026-06-03 08:30:38'),
(34, '2026-06-03', 'kitchen', 243, 'Staff', 'proses', NULL, '2026-06-03 08:31:40'),
(35, '2026-06-03', 'pemorsian', 243, 'Staff', 'proses', NULL, '2026-06-03 08:32:01'),
(36, '2026-06-03', 'kitchen', 243, 'Staff', 'proses', NULL, '2026-06-03 08:32:34'),
(43, '2026-06-04', 'kitchen', 90, 'Staff', 'proses', NULL, '2026-06-04 15:09:01'),
(44, '2026-06-04', 'pemorsian', 90, 'Staff', 'proses', NULL, '2026-06-04 15:57:02'),
(45, '2026-06-04', 'kitchen', 88, 'Staff', 'proses', NULL, '2026-06-04 15:57:30'),
(46, '2026-06-04', 'pemorsian', 88, 'Staff', 'proses', NULL, '2026-06-04 15:58:03'),
(47, '2026-06-05', 'racik', 9900, 'Staff', 'proses', NULL, '2026-06-05 07:05:52'),
(50, '2026-06-05', 'operasional', 234, 'Staff', 'proses', NULL, '2026-06-05 07:21:58'),
(51, '2026-06-05', 'kitchen', 9900, 'Staff', 'proses', NULL, '2026-06-05 14:58:33'),
(80, '2026-06-13', 'racik', NULL, 'Staff', 'proses', NULL, '2026-06-13 11:17:07'),
(82, '2026-06-15', 'racik', 9999, 'Staff', 'proses', NULL, '2026-06-15 08:29:38'),
(83, '2026-06-15', 'kitchen', 9999, 'Staff', 'proses', NULL, '2026-06-15 16:42:45'),
(85, '2026-06-16', 'pemorsian', 9999, 'Staff', 'selesai', '2026-06-16 08:13:47', '2026-06-16 08:13:19'),
(86, '2026-06-26', 'kitchen', NULL, 'Staff', 'proses', NULL, '2026-06-26 02:47:59');

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan_detail`
--

CREATE TABLE `penggunaan_detail` (
  `penggunaan_detail_id` bigint UNSIGNED NOT NULL,
  `penggunaan_id` bigint UNSIGNED NOT NULL,
  `master_bahan_id` bigint UNSIGNED NOT NULL,
  `jumlah_digunakan` decimal(10,2) NOT NULL,
  `jumlah_retur` decimal(10,2) DEFAULT '0.00',
  `parent_detail_id` bigint UNSIGNED DEFAULT NULL COMMENT 'Link ke bahan dari tahap sebelumnya',
  `is_inherited` tinyint(1) DEFAULT '0' COMMENT '1 = dari tahap sebelumnya, 0 = input manual',
  `keterangan` varchar(100) DEFAULT NULL COMMENT 'Catatan per bahan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penggunaan_detail`
--

INSERT INTO `penggunaan_detail` (`penggunaan_detail_id`, `penggunaan_id`, `master_bahan_id`, `jumlah_digunakan`, `jumlah_retur`, `parent_detail_id`, `is_inherited`, `keterangan`) VALUES
(1, 1, 1, '48.00', '0.00', NULL, 0, NULL),
(2, 1, 2, '25.00', '0.00', NULL, 0, NULL),
(3, 1, 3, '8.00', '0.00', NULL, 0, NULL),
(4, 1, 4, '18.00', '0.00', NULL, 0, NULL),
(5, 1, 5, '8.00', '0.00', NULL, 0, NULL),
(6, 2, 12, '90.00', '0.00', NULL, 0, NULL),
(7, 3, 6, '50.00', '0.50', NULL, 0, NULL),
(8, 4, 13, '10.00', '1.50', NULL, 0, NULL),
(9, 4, 8, '1000.00', '0.00', NULL, 0, NULL),
(10, 5, 2, '50.00', '0.00', NULL, 0, NULL),
(11, 5, 6, '90.00', '0.90', NULL, 0, NULL),
(12, 6, 1, '200.00', '0.00', NULL, 0, NULL),
(13, 7, 6, '30.00', '0.00', NULL, 0, NULL),
(14, 7, 8, '50.00', '0.00', NULL, 0, NULL),
(15, 8, 2, '50.00', '0.00', NULL, 0, NULL),
(16, 8, 6, '10.00', '0.00', NULL, 0, NULL),
(17, 9, 2, '50.00', '0.00', NULL, 0, NULL),
(18, 9, 6, '0.10', '0.00', NULL, 0, NULL),
(19, 10, 13, '10.00', '0.00', NULL, 0, NULL),
(20, 11, 2, '50.00', '0.00', NULL, 0, NULL),
(21, 11, 6, '0.10', '0.00', NULL, 0, NULL),
(22, 11, 13, '5.00', '0.00', NULL, 0, NULL),
(23, 12, 5, '10.00', '0.50', NULL, 0, NULL),
(24, 12, 8, '10.00', '0.00', NULL, 0, NULL),
(25, 13, 5, '10.00', '0.00', NULL, 0, NULL),
(26, 13, 8, '10.00', '0.00', NULL, 0, NULL),
(27, 13, 1, '1200.00', '0.00', NULL, 0, NULL),
(28, 14, 8, '10.00', '1.00', NULL, 0, NULL),
(29, 15, 8, '10.00', '1.00', NULL, 0, NULL),
(30, 15, 3, '80.00', '0.00', NULL, 0, NULL),
(31, 15, 8, '1.00', '0.00', NULL, 0, NULL),
(32, 16, 6, '0.10', '0.00', NULL, 0, NULL),
(33, 16, 8, '10.00', '1.00', NULL, 0, NULL),
(34, 17, 13, '30.00', '1.00', NULL, 0, 'okee'),
(35, 17, 14, '3.00', '1.00', NULL, 0, NULL),
(36, 18, 5, '100.00', '0.00', NULL, 0, NULL),
(37, 18, 14, '7.00', '0.00', NULL, 0, NULL),
(38, 19, 3, '100.00', '0.00', NULL, 0, NULL),
(39, 19, 5, '10.00', '0.00', NULL, 0, NULL),
(40, 20, 3, '100.00', '0.00', NULL, 0, NULL),
(41, 20, 5, '10.00', '0.00', NULL, 0, NULL),
(42, 20, 10, '1.00', '0.00', NULL, 0, NULL),
(43, 21, 3, '100.00', '3.00', NULL, 0, NULL),
(44, 21, 5, '10.00', '0.00', NULL, 0, NULL),
(45, 21, 10, '1.00', '0.00', NULL, 0, NULL),
(46, 21, 6, '0.10', '0.00', NULL, 0, NULL),
(47, 22, 2, '40.00', '0.00', NULL, 0, NULL),
(48, 23, 3, '100.00', '0.00', NULL, 0, NULL),
(49, 23, 8, '19.98', '0.00', NULL, 0, NULL),
(50, 24, 6, '0.20', '0.00', NULL, 0, 'okkkkk'),
(51, 24, 14, '0.50', '0.00', NULL, 0, 'Bissmillah'),
(52, 25, 3, '100.00', '0.00', NULL, 0, NULL),
(53, 25, 5, '10.00', '0.00', NULL, 0, NULL),
(54, 26, 3, '100.00', '0.00', NULL, 0, NULL),
(55, 26, 5, '10.00', '0.00', NULL, 0, NULL),
(56, 26, 10, '1.00', '0.00', NULL, 0, NULL),
(57, 26, 5, '50.00', '90.00', NULL, 0, NULL),
(58, 27, 6, '0.20', '0.00', NULL, 0, 'okkkkk'),
(59, 27, 14, '0.50', '0.00', NULL, 0, 'Bissmillah'),
(60, 27, 10, '2.03', '0.00', NULL, 0, NULL),
(61, 28, 5, '10.00', '1.00', NULL, 0, NULL),
(62, 28, 10, '1.00', '2.00', NULL, 0, NULL),
(63, 29, 5, '10.00', '1.00', NULL, 0, NULL),
(64, 29, 10, '1.00', '0.50', NULL, 0, NULL),
(65, 29, 8, '50.00', '0.00', NULL, 0, NULL),
(66, 30, 16, '78.00', '0.00', NULL, 0, NULL),
(67, 31, 16, '78.00', '0.00', NULL, 0, NULL),
(68, 31, 15, '5.00', '0.00', NULL, 0, NULL),
(69, 31, 16, '40.00', '0.00', NULL, 0, NULL),
(70, 31, 10, '4000.00', '0.00', NULL, 0, NULL),
(71, 32, 16, '78.00', '0.00', NULL, 0, NULL),
(72, 32, 15, '5.00', '0.00', NULL, 0, NULL),
(73, 32, 16, '40.00', '0.00', NULL, 0, NULL),
(74, 32, 10, '4000.00', '75.00', NULL, 0, NULL),
(75, 32, 2, '400.00', '0.00', NULL, 0, NULL),
(76, 33, 8, '678.00', '89.00', NULL, 0, NULL),
(77, 34, 8, '589.00', '0.00', NULL, 0, NULL),
(78, 34, 13, '1234.00', '1000.00', NULL, 0, NULL),
(79, 35, 8, '589.00', '0.00', NULL, 0, NULL),
(80, 35, 13, '234.00', '0.00', NULL, 0, NULL),
(81, 35, 5, '80.00', '0.00', NULL, 0, NULL),
(82, 36, 8, '589.00', '0.00', NULL, 0, NULL),
(83, 36, 5, '10.00', '0.00', NULL, 0, NULL),
(98, 43, 14, '90.00', '0.00', NULL, 0, NULL),
(99, 44, 14, '90.00', '0.00', NULL, 0, NULL),
(100, 44, 13, '89.00', '0.00', NULL, 0, NULL),
(101, 45, 5, '80.00', '0.00', NULL, 0, NULL),
(102, 46, 5, '80.00', '0.00', NULL, 0, NULL),
(103, 46, 13, '9.00', '0.00', NULL, 0, NULL),
(104, 47, 15, '1000.00', '0.00', NULL, 0, NULL),
(105, 47, 3, '400.00', '0.00', NULL, 0, NULL),
(106, 47, 13, '600.00', '0.00', NULL, 0, NULL),
(119, 50, 15, '123.00', '0.00', NULL, 0, NULL),
(120, 50, 14, '97.00', '0.00', NULL, 0, NULL),
(121, 50, 18, '44.98', '0.00', NULL, 0, NULL),
(136, 51, 15, '1000.00', '0.00', NULL, 0, NULL),
(137, 51, 3, '400.00', '0.00', NULL, 0, NULL),
(138, 51, 13, '600.00', '0.00', NULL, 0, NULL),
(139, 51, 3, '82.00', '0.00', NULL, 0, NULL),
(140, 51, 18, '90.00', '0.00', NULL, 0, NULL),
(141, 51, 16, '8.00', '0.00', NULL, 0, NULL),
(206, 80, 23, '30.00', '10.00', NULL, 0, NULL),
(213, 82, 24, '20.00', '5.00', NULL, 0, NULL),
(214, 82, 24, '100.00', '99.00', NULL, 0, NULL),
(215, 82, 24, '1.00', '0.00', NULL, 0, NULL),
(241, 83, 24, '15.00', '10.00', 213, 1, NULL),
(242, 83, 24, '1.00', '0.00', 214, 1, NULL),
(243, 83, 24, '1.00', '1.00', 215, 1, NULL),
(244, 83, 24, '2.00', '1.00', NULL, 0, NULL),
(245, 83, 24, '5.00', '3.00', NULL, 0, NULL),
(251, 85, 24, '5.00', '0.00', 241, 1, NULL),
(252, 85, 24, '1.00', '0.00', 242, 1, NULL),
(253, 85, 24, '1.00', '0.00', 244, 1, NULL),
(254, 85, 24, '2.00', '0.00', 245, 1, NULL),
(255, 85, 23, '3.00', '2.00', NULL, 0, NULL),
(264, 86, 16, '1000.00', '66.00', NULL, 0, NULL),
(265, 86, 22, '100.00', '0.00', NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `rencana`
--

CREATE TABLE `rencana` (
  `rencana_id` bigint UNSIGNED NOT NULL,
  `no_nota` varchar(50) DEFAULT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_selesai` datetime NOT NULL,
  `jumlah_porsi` int NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('draft','menunggu','disetujui','revisi') DEFAULT 'draft',
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `catatan_approval` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rencana`
--

INSERT INTO `rencana` (`rencana_id`, `no_nota`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_porsi`, `user_id`, `status`, `approved_by`, `approved_at`, `catatan_approval`, `created_at`) VALUES
(1, NULL, '2026-03-25 00:00:00', '2026-03-25 00:00:00', 100, 1, 'disetujui', NULL, NULL, NULL, '2026-03-26 15:39:30'),
(5, NULL, '2026-03-27 00:00:00', '2026-03-27 00:00:00', 900, NULL, 'draft', NULL, NULL, NULL, '2026-03-27 15:04:50'),
(6, NULL, '2026-03-27 00:00:00', '2026-03-27 00:00:00', 2100, NULL, 'draft', NULL, NULL, NULL, '2026-03-27 15:41:57'),
(8, NULL, '2026-03-27 00:00:00', '2026-03-27 00:00:00', 2100, NULL, 'menunggu', NULL, NULL, NULL, '2026-03-28 14:51:04'),
(9, NULL, '2026-03-29 00:00:00', '2026-03-29 00:00:00', 1000, NULL, 'disetujui', NULL, NULL, NULL, '2026-03-28 16:19:43'),
(10, NULL, '2026-03-30 00:00:00', '2026-03-30 00:00:00', 2000, NULL, 'disetujui', NULL, NULL, NULL, '2026-03-29 09:27:16'),
(11, NULL, '2026-04-10 00:00:00', '2026-04-10 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-10 02:30:00'),
(12, NULL, '2026-04-11 00:00:00', '2026-04-11 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-10 10:11:51'),
(13, NULL, '2026-04-11 00:00:00', '2026-04-11 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-10 11:22:13'),
(14, NULL, '2026-04-10 00:00:00', '2026-04-10 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-10 12:09:16'),
(15, NULL, '2026-04-10 00:00:00', '2026-04-10 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-10 12:58:06'),
(20, 'RNC-20260414-001', '2026-04-15 00:00:00', '2026-04-15 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-14 04:00:37'),
(21, 'RNC-20260422-001', '2026-04-22 00:00:00', '2026-04-22 00:00:00', 1200, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-22 01:14:55'),
(23, 'RNC-20260422-003', '2026-04-22 00:00:00', '2026-04-22 00:00:00', 900, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-22 03:53:29'),
(24, 'RNC-20260424-001', '2026-04-24 00:00:00', '2026-04-24 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-24 04:52:11'),
(25, 'RNC-20260425-001', '2026-04-25 00:00:00', '2026-04-26 00:00:00', 2000, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-25 00:31:07'),
(26, 'RNC-20260425-002', '2026-04-25 00:00:00', '2026-04-25 00:00:00', 2101, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-25 00:57:27'),
(27, 'RNC-20260425-003', '2026-04-25 00:00:00', '2026-04-26 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-25 01:22:57'),
(28, 'RNC-20260427-001', '2026-04-27 00:00:00', '2026-04-27 00:00:00', 900, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-27 01:47:28'),
(29, 'RNC-20260427-002', '2026-04-27 00:00:00', '2026-04-28 00:00:00', 800, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-27 02:09:02'),
(30, 'RNC-20260427-003', '2026-04-27 00:00:00', '2026-04-28 00:00:00', 1, NULL, 'disetujui', NULL, NULL, NULL, '2026-04-27 08:44:59'),
(32, 'RNC-20260501-001', '2026-05-01 00:00:00', '2026-05-01 00:00:00', 2000, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-01 06:53:00'),
(33, 'RNC-20260507-001', '2026-05-07 00:00:00', '2026-05-07 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-06 21:22:01'),
(35, 'RNC-20260512-002', '2026-05-12 00:00:00', '2026-05-12 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-12 00:45:43'),
(36, 'RNC-20260520-001', '2026-05-20 00:00:00', '2026-05-21 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-20 08:37:03'),
(38, 'RNC-20260525-001', '2026-05-25 00:00:00', '2026-05-26 00:00:00', 10, NULL, 'disetujui', 1, '2026-06-01 15:21:40', 'i love you Nira', '2026-05-25 08:27:01'),
(39, 'RNC-20260525-002', '2026-05-25 00:00:00', '2026-05-26 00:00:00', 2100, NULL, 'disetujui', 1, '2026-06-01 15:21:25', NULL, '2026-05-25 08:40:08'),
(42, 'RNC-20260526-003', '2026-05-26 00:00:00', '2026-05-27 00:00:00', 22, NULL, 'disetujui', 1, '2026-06-01 15:22:39', NULL, '2026-05-26 06:46:53'),
(44, 'RNC-20260529-001', '2026-05-29 00:00:00', '2026-05-29 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-28 21:21:23'),
(45, 'RNC-20260529-002', '2026-05-29 00:00:00', '2026-05-30 00:00:00', 2100, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-28 21:45:27'),
(46, 'RNC-20260529-003', '2026-05-29 00:00:00', '2026-05-30 00:00:00', 222, NULL, 'disetujui', NULL, NULL, NULL, '2026-05-28 21:51:06'),
(47, 'RNC-20260530-001', '2026-05-30 00:00:00', '2026-05-30 00:00:00', 2100, NULL, 'disetujui', 1, '2026-05-30 07:59:44', NULL, '2026-05-30 03:09:58'),
(48, 'RNC-20260530-002', '2026-05-31 15:06:00', '2026-06-01 03:11:00', 78878, NULL, 'disetujui', 1, '2026-05-30 08:12:51', 'klkl okreeiiii itu yg bahb \r\njkjk\r\njjhj\r\nkhkhkhk', '2026-05-30 08:07:15'),
(49, 'RNC-20260530-003', '2026-05-29 22:21:00', '2026-05-31 22:21:00', 987, NULL, 'disetujui', 1, '2026-05-30 08:15:43', NULL, '2026-05-30 08:13:59'),
(50, 'RNC-20260531-001', '2026-05-31 09:03:00', '2026-06-01 09:03:00', 8978, NULL, 'disetujui', 1, '2026-05-31 02:06:55', NULL, '2026-05-31 02:04:25'),
(51, 'RNC-20260531-002', '2026-05-31 13:39:00', '2026-06-01 13:39:00', 787, NULL, 'disetujui', 1, '2026-05-31 06:40:24', NULL, '2026-05-31 06:40:01'),
(52, 'RNC-20260531-003', '2026-05-31 13:40:00', '2026-06-01 13:40:00', 90, NULL, 'disetujui', 1, '2026-05-31 06:45:29', NULL, '2026-05-31 06:41:07'),
(53, 'RNC-20260531-004', '2026-05-31 21:11:00', '2026-06-01 21:11:00', 343, NULL, 'disetujui', 1, '2026-05-31 14:15:38', NULL, '2026-05-31 14:11:50'),
(54, 'RNC-20260601-001', '2026-06-01 22:58:00', '2026-06-02 22:58:00', 21, NULL, 'disetujui', 1, '2026-06-01 15:58:37', NULL, '2026-06-01 15:58:20'),
(55, 'RNC-20260602-001', '2026-06-02 06:54:00', '2026-06-03 06:54:00', 354, NULL, 'disetujui', 1, '2026-06-01 23:56:06', 'i love you', '2026-06-01 23:55:21'),
(56, 'RNC-20260603-001', '2026-06-03 15:10:00', '2026-06-04 15:10:00', 2100, NULL, 'disetujui', 1, '2026-06-03 08:15:02', NULL, '2026-06-03 08:11:25'),
(57, 'RNC-20260607-001', '2026-06-07 16:50:00', '2026-06-08 16:50:00', 900, NULL, 'disetujui', 1, '2026-06-07 09:56:37', NULL, '2026-06-07 09:52:45'),
(58, 'RNC-20260607-002', '2026-06-08 18:01:00', '2026-06-09 18:01:00', 2100, NULL, 'disetujui', 1, '2026-06-07 11:08:37', NULL, '2026-06-07 11:05:00'),
(59, 'RNC-20260607-003', '2026-06-07 19:44:00', '2026-06-08 19:44:00', 2100, NULL, 'disetujui', 1, '2026-06-07 12:48:49', NULL, '2026-06-07 12:45:30'),
(60, 'RNC-20260613-001', '2026-06-13 00:43:00', '2026-06-14 00:43:00', 2222, NULL, 'disetujui', 1, '2026-06-12 17:44:56', NULL, '2026-06-12 17:44:23'),
(61, 'RNC-20260613-002', '2026-06-13 15:16:00', '2026-06-14 15:16:00', 8000, NULL, 'disetujui', 1, '2026-06-13 08:16:46', NULL, '2026-06-13 08:16:24'),
(62, 'RNC-20260613-003', '2026-06-13 16:33:00', '2026-06-14 16:33:00', 7878, NULL, 'disetujui', 1, '2026-06-13 09:54:45', NULL, '2026-06-13 09:33:45'),
(63, 'RNC-20260613-004', '2026-06-13 16:55:00', '2026-06-14 16:55:00', 9090, NULL, 'disetujui', 1, '2026-06-13 09:55:44', NULL, '2026-06-13 09:55:27'),
(64, 'RNC-20260615-001', '2026-06-15 11:28:00', '2026-06-16 11:28:00', 2100, NULL, 'disetujui', 1, '2026-06-15 04:29:17', NULL, '2026-06-15 04:28:56'),
(65, 'RNC-20260617-001', '2026-06-17 15:27:00', '2026-06-18 15:27:00', 1999, NULL, 'disetujui', 1, '2026-06-17 08:32:36', 'okeii', '2026-06-17 08:29:04'),
(66, 'RNC-20260617-002', '2026-06-17 15:30:00', '2026-06-18 15:30:00', 2100, NULL, 'disetujui', 1, '2026-06-17 08:38:05', NULL, '2026-06-17 08:31:08'),
(67, 'RNC-20260617-003', '2026-06-17 16:46:00', '2026-06-18 16:46:00', 8000, NULL, 'menunggu', 1, '2026-06-25 06:43:34', NULL, '2026-06-17 09:47:01'),
(68, 'RNC-20260620-001', '2026-06-20 09:27:00', '2026-06-21 09:27:00', 3000, NULL, 'draft', NULL, NULL, NULL, '2026-06-20 02:28:40'),
(69, 'RNC-20260625-001', '2026-06-25 13:23:00', '2026-06-26 13:23:00', 2000, NULL, 'disetujui', 1, '2026-06-25 06:42:05', 'tambah bahan lain', '2026-06-25 06:25:30');

-- --------------------------------------------------------

--
-- Table structure for table `rencana_detail`
--

CREATE TABLE `rencana_detail` (
  `rencana_detail_id` bigint UNSIGNED NOT NULL,
  `rencana_id` bigint UNSIGNED NOT NULL,
  `master_bahan_id` bigint UNSIGNED NOT NULL,
  `supplier_id` bigint UNSIGNED NOT NULL,
  `jumlah_rencana` decimal(10,2) NOT NULL,
  `harga` decimal(12,2) DEFAULT '0.00',
  `subtotal` decimal(14,2) GENERATED ALWAYS AS ((`jumlah_rencana` * `harga`)) STORED,
  `satuan_id` bigint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rencana_detail`
--

INSERT INTO `rencana_detail` (`rencana_detail_id`, `rencana_id`, `master_bahan_id`, `supplier_id`, `jumlah_rencana`, `harga`, `satuan_id`) VALUES
(11, 6, 5, 2, '100.00', '1000.00', 1),
(14, 8, 1, 1, '90.00', '2000.00', 4),
(15, 8, 2, 1, '10.00', '14000.00', 1),
(16, 8, 4, 1, '80.00', '4000.00', 1),
(21, 9, 3, 1, '100.00', '13500.00', 4),
(23, 10, 3, 2, '90.00', '9000.00', 2),
(24, 10, 1, 1, '900.00', '10000.00', 4),
(25, 1, 1, 1, '50.00', '35000.00', 1),
(26, 1, 2, 3, '30.00', '12000.00', 1),
(27, 1, 3, 3, '10.00', '15000.00', 1),
(28, 1, 5, 1, '10.00', '25000.00', 1),
(29, 5, 1, 1, '80.00', '9000.00', 1),
(30, 11, 1, 1, '20.00', '9000.00', 1),
(31, 12, 2, 1, '20.00', '30000.00', 1),
(33, 13, 3, 1, '40.00', '17000.00', 4),
(34, 13, 1, 1, '50.00', '10000.00', 1),
(36, 14, 2, 2, '100.00', '12000.00', 1),
(37, 14, 4, 1, '80.00', '10000.00', 4),
(38, 15, 3, 2, '90.00', '9000.00', 4),
(59, 20, 2, 2, '80.00', '80000.00', 4),
(61, 21, 3, 1, '80.00', '17500.00', 4),
(62, 21, 1, 2, '1000.00', '7500.00', 4),
(65, 23, 1, 1, '90.00', '9000.00', 4),
(66, 23, 4, 3, '80.00', '15000.00', 1),
(70, 24, 2, 2, '15.00', '17500.00', 1),
(71, 25, 2, 2, '12.00', '80000.00', 4),
(72, 25, 3, 1, '59.00', '15000.00', 4),
(73, 26, 3, 2, '48.00', '88000.00', 4),
(76, 27, 8, 1, '900.00', '7500.00', 4),
(77, 27, 6, 2, '80.00', '9000.00', 2),
(80, 28, 5, 1, '100.00', '45000.00', 1),
(81, 29, 3, 2, '99.00', '80000.00', 2),
(82, 30, 2, 2, '0.01', '17500.00', 1),
(85, 32, 10, 1, '8.00', '80000.00', 4),
(88, 33, 3, 2, '10.50', '7000.00', 2),
(89, 33, 6, 1, '900.00', '9000.00', 1),
(91, 35, 8, 1, '20.00', '5000.00', 1),
(92, 36, 15, 2, '100.00', '8700.00', 2),
(93, 36, 13, 1, '30.00', '15000.00', 4),
(98, 38, 13, 3, '1000.00', '10000.00', 1),
(100, 39, 15, 1, '22.00', '7000.00', 2),
(136, 44, 15, 2, '1200.00', '7000.00', 4),
(141, 45, 5, 1, '44.00', '80000.00', 2),
(142, 45, 10, 2, '122.00', '10000.00', 3),
(143, 46, 14, 2, '22.00', '10000.00', 2),
(144, 46, 5, 1, '22.00', '7500.00', 1),
(149, 47, 15, 1, '55.00', '8000.00', 2),
(150, 47, 13, 1, '5567.00', '7000.00', 1),
(151, 47, 14, 2, '890.00', '998.00', 2),
(153, 48, 15, 2, '1.00', '17500.00', 2),
(156, 49, 14, 2, '23.00', '7000.00', 2),
(158, 50, 15, 1, '90.00', '90000.00', 2),
(159, 51, 5, 2, '8989.00', '17500.00', 3),
(160, 51, 14, 1, '90.00', '8989.00', 2),
(163, 52, 15, 2, '90.00', '9000.00', 2),
(167, 53, 15, 3, '45.00', '55555.00', 2),
(168, 53, 10, 1, '9.00', '99000.00', 2),
(169, 42, 13, 3, '3.00', '70009.00', 4),
(170, 54, 3, 2, '22.00', '17500.00', 3),
(171, 55, 10, 2, '567.00', '7000.00', 1),
(173, 56, 8, 1, '345.00', '45000.00', 2),
(177, 57, 15, 1, '678.00', '7500.00', 2),
(182, 58, 5, 1, '789.00', '7000.00', 1),
(183, 58, 5, 2, '789.00', '10000.00', 3),
(186, 59, 8, 2, '789.00', '8000.00', 2),
(187, 60, 21, 3, '100.00', '9000.00', 4),
(188, 61, 23, 1, '15.00', '5000.00', 4),
(190, 62, 23, 3, '20.00', '2111.00', 4),
(191, 63, 23, 3, '90.00', '10000.00', 2),
(192, 64, 24, 1, '10.00', '10000.00', 1),
(193, 65, 19, 1, '1000.00', '16000.00', 4),
(194, 65, 20, 1, '2000.00', '90888.00', 4),
(196, 66, 20, 2, '3000.00', '8000.00', 1),
(201, 68, 22, 1, '7000.00', '7000.00', 1),
(203, 69, 23, 2, '456.00', '99000.00', 4),
(206, 67, 21, 1, '444.00', '45000.00', 2),
(207, 67, 20, 1, '444.00', '40000.00', 4),
(208, 67, 25, 3, '855.00', '8999.00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `retur`
--

CREATE TABLE `retur` (
  `retur_id` bigint UNSIGNED NOT NULL,
  `penerimaan_detail_id` bigint UNSIGNED NOT NULL,
  `tanggal_retur` date NOT NULL,
  `jumlah_retur` decimal(10,2) NOT NULL,
  `alasan` varchar(100) DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `retur`
--

INSERT INTO `retur` (`retur_id`, `penerimaan_detail_id`, `tanggal_retur`, `jumlah_retur`, `alasan`, `user_id`, `created_at`) VALUES
(1, 1, '2026-03-25', '2.00', 'Ayam rusak', 2, '2026-03-26 15:42:37'),
(2, 4, '2026-03-25', '2.00', 'Wortel busuk', 2, '2026-03-26 15:42:37');

-- --------------------------------------------------------

--
-- Table structure for table `satuan`
--

CREATE TABLE `satuan` (
  `satuan_id` bigint NOT NULL,
  `nama_satuan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `satuan`
--

INSERT INTO `satuan` (`satuan_id`, `nama_satuan`) VALUES
(1, 'kg'),
(2, 'gram'),
(3, 'liter'),
(4, 'pcs');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` bigint UNSIGNED NOT NULL,
  `nama_supplier` varchar(50) NOT NULL,
  `jenis_supplier` varchar(50) DEFAULT NULL,
  `kontak` varchar(30) DEFAULT NULL,
  `alamat` varchar(100) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `nama_supplier`, `jenis_supplier`, `kontak`, `alamat`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Artie Barokah', 'Sayur & Bumbu', '08123456789', 'Cilacap', 1, '2026-03-26 15:38:59', '2026-03-26 15:38:59'),
(2, 'Berkah Rizqi', 'Sembako', '08234567890', 'Cilacap', 1, '2026-03-26 15:38:59', '2026-03-26 15:38:59'),
(3, 'Falah Sembako', 'Minyak & Beras', '08345678901', 'Cilacap', 1, '2026-03-26 15:38:59', '2026-03-26 15:38:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('akuntansi','logistik','pimpinan') NOT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `username`, `password`, `role`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Admin Akuntansi', 'akuntansi', '$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO', 'akuntansi', 1, '2026-03-26 15:38:49', '2026-06-10 14:04:04'),
(2, 'Admin Logistik', 'logistik', '$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO', 'logistik', 1, '2026-03-26 15:38:49', '2026-06-10 14:04:04'),
(3, 'Pimpinan', 'pimpinan', '$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO', 'pimpinan', 1, '2026-03-26 15:38:49', '2026-06-10 14:04:04');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_stok_lengkap`
-- (See below for the actual view)
--
CREATE TABLE `view_stok_lengkap` (
`master_bahan_id` bigint unsigned
,`nama_bahan` varchar(100)
,`stok_akhir` decimal(33,2)
,`stok_min_persen` int
);

-- --------------------------------------------------------

--
-- Structure for view `view_stok_lengkap`
--
DROP TABLE IF EXISTS `view_stok_lengkap`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_stok_lengkap`  AS SELECT `mb`.`master_bahan_id` AS `master_bahan_id`, `mb`.`nama_bahan` AS `nama_bahan`, `mb`.`stok_min_persen` AS `stok_min_persen`, (coalesce(`p`.`total_masuk`,0) - coalesce(`u`.`total_keluar`,0)) AS `stok_akhir` FROM ((`master_bahan` `mb` left join (select `penerimaan_detail`.`master_bahan_id` AS `master_bahan_id`,sum(`penerimaan_detail`.`jumlah_baik`) AS `total_masuk` from `penerimaan_detail` group by `penerimaan_detail`.`master_bahan_id`) `p` on((`p`.`master_bahan_id` = `mb`.`master_bahan_id`))) left join (select `penggunaan_detail`.`master_bahan_id` AS `master_bahan_id`,sum(`penggunaan_detail`.`jumlah_digunakan`) AS `total_keluar` from `penggunaan_detail` where (`penggunaan_detail`.`is_inherited` = 0) group by `penggunaan_detail`.`master_bahan_id`) `u` on((`u`.`master_bahan_id` = `mb`.`master_bahan_id`)))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `master_bahan`
--
ALTER TABLE `master_bahan`
  ADD PRIMARY KEY (`master_bahan_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_satuan` (`satuan_id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`notifikasi_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD PRIMARY KEY (`penerimaan_id`),
  ADD KEY `rencana_id` (`rencana_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `penerimaan_detail`
--
ALTER TABLE `penerimaan_detail`
  ADD PRIMARY KEY (`penerimaan_detail_id`),
  ADD KEY `penerimaan_id` (`penerimaan_id`),
  ADD KEY `master_bahan_id` (`master_bahan_id`);

--
-- Indexes for table `penggunaan`
--
ALTER TABLE `penggunaan`
  ADD PRIMARY KEY (`penggunaan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `penggunaan_detail`
--
ALTER TABLE `penggunaan_detail`
  ADD PRIMARY KEY (`penggunaan_detail_id`),
  ADD KEY `penggunaan_id` (`penggunaan_id`),
  ADD KEY `master_bahan_id` (`master_bahan_id`);

--
-- Indexes for table `rencana`
--
ALTER TABLE `rencana`
  ADD PRIMARY KEY (`rencana_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `rencana_detail`
--
ALTER TABLE `rencana_detail`
  ADD PRIMARY KEY (`rencana_detail_id`),
  ADD KEY `rencana_id` (`rencana_id`),
  ADD KEY `master_bahan_id` (`master_bahan_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `retur`
--
ALTER TABLE `retur`
  ADD PRIMARY KEY (`retur_id`),
  ADD KEY `penerimaan_detail_id` (`penerimaan_detail_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `satuan`
--
ALTER TABLE `satuan`
  ADD PRIMARY KEY (`satuan_id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `master_bahan`
--
ALTER TABLE `master_bahan`
  MODIFY `master_bahan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `notifikasi_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `penerimaan`
--
ALTER TABLE `penerimaan`
  MODIFY `penerimaan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `penerimaan_detail`
--
ALTER TABLE `penerimaan_detail`
  MODIFY `penerimaan_detail_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `penggunaan`
--
ALTER TABLE `penggunaan`
  MODIFY `penggunaan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `penggunaan_detail`
--
ALTER TABLE `penggunaan_detail`
  MODIFY `penggunaan_detail_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=266;

--
-- AUTO_INCREMENT for table `rencana`
--
ALTER TABLE `rencana`
  MODIFY `rencana_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `rencana_detail`
--
ALTER TABLE `rencana_detail`
  MODIFY `rencana_detail_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `retur`
--
ALTER TABLE `retur`
  MODIFY `retur_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `satuan`
--
ALTER TABLE `satuan`
  MODIFY `satuan_id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplier_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `master_bahan`
--
ALTER TABLE `master_bahan`
  ADD CONSTRAINT `fk_satuan` FOREIGN KEY (`satuan_id`) REFERENCES `satuan` (`satuan_id`),
  ADD CONSTRAINT `master_bahan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD CONSTRAINT `penerimaan_ibfk_1` FOREIGN KEY (`rencana_id`) REFERENCES `rencana` (`rencana_id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `penerimaan_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `penerimaan_detail`
--
ALTER TABLE `penerimaan_detail`
  ADD CONSTRAINT `penerimaan_detail_ibfk_1` FOREIGN KEY (`penerimaan_id`) REFERENCES `penerimaan` (`penerimaan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penerimaan_detail_ibfk_2` FOREIGN KEY (`master_bahan_id`) REFERENCES `master_bahan` (`master_bahan_id`) ON DELETE RESTRICT;

--
-- Constraints for table `penggunaan_detail`
--
ALTER TABLE `penggunaan_detail`
  ADD CONSTRAINT `penggunaan_detail_ibfk_1` FOREIGN KEY (`penggunaan_id`) REFERENCES `penggunaan` (`penggunaan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penggunaan_detail_ibfk_2` FOREIGN KEY (`master_bahan_id`) REFERENCES `master_bahan` (`master_bahan_id`) ON DELETE RESTRICT;

--
-- Constraints for table `rencana`
--
ALTER TABLE `rencana`
  ADD CONSTRAINT `rencana_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rencana_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `rencana_detail`
--
ALTER TABLE `rencana_detail`
  ADD CONSTRAINT `rencana_detail_ibfk_1` FOREIGN KEY (`rencana_id`) REFERENCES `rencana` (`rencana_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rencana_detail_ibfk_2` FOREIGN KEY (`master_bahan_id`) REFERENCES `master_bahan` (`master_bahan_id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `rencana_detail_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`) ON DELETE RESTRICT;

--
-- Constraints for table `retur`
--
ALTER TABLE `retur`
  ADD CONSTRAINT `retur_ibfk_1` FOREIGN KEY (`penerimaan_detail_id`) REFERENCES `penerimaan_detail` (`penerimaan_detail_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `retur_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
