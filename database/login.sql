-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 25, 2026 at 07:27 AM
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
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-dashboard_akuntansi_2026-07-23', 'a:7:{s:15:\"rencanaDireview\";i:2;s:17:\"penggunaanSelesai\";i:1;s:16:\"totalPengeluaran\";s:15:\"2601990000.0000\";s:12:\"statusLabels\";a:1:{i:0;s:9:\"Disetujui\";}s:10:\"statusData\";a:1:{i:0;i:2;}s:14:\"rencanaTerbaru\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:18:\"App\\Models\\Rencana\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"rencana\";s:13:\"\0*\0primaryKey\";s:10:\"rencana_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:10:\"rencana_id\";i:78;s:7:\"no_nota\";s:16:\"RNC-20260723-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-23 15:32:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-23 15:32:00\";s:12:\"jumlah_porsi\";i:3000;s:7:\"user_id\";i:1;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-23 15:33:21\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-23 15:32:42\";}s:11:\"\0*\0original\";a:11:{s:10:\"rencana_id\";i:78;s:7:\"no_nota\";s:16:\"RNC-20260723-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-23 15:32:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-23 15:32:00\";s:12:\"jumlah_porsi\";i:3000;s:7:\"user_id\";i:1;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-23 15:33:21\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-23 15:32:42\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:7:\"user_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:7:\"user_id\";i:1;s:4:\"nama\";s:15:\"Admin Akuntansi\";s:8:\"username\";s:9:\"akuntansi\";s:8:\"password\";s:60:\"$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO\";s:4:\"role\";s:9:\"akuntansi\";s:5:\"aktif\";i:1;s:10:\"created_at\";s:19:\"2026-03-26 22:38:49\";s:10:\"updated_at\";s:19:\"2026-07-23 15:25:03\";}s:11:\"\0*\0original\";a:8:{s:7:\"user_id\";i:1;s:4:\"nama\";s:15:\"Admin Akuntansi\";s:8:\"username\";s:9:\"akuntansi\";s:8:\"password\";s:60:\"$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO\";s:4:\"role\";s:9:\"akuntansi\";s:5:\"aktif\";i:1;s:10:\"created_at\";s:19:\"2026-03-26 22:38:49\";s:10:\"updated_at\";s:19:\"2026-07-23 15:25:03\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:1:{i:0;s:8:\"password\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:4:\"nama\";i:1;s:8:\"username\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:5:\"aktif\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:13:\"tanggal_mulai\";i:1;s:15:\"tanggal_selesai\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"no_nota\";i:4;s:7:\"user_id\";i:5;s:6:\"status\";i:6;s:11:\"approved_by\";i:7;s:11:\"approved_at\";i:8;s:16:\"catatan_approval\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:18:\"App\\Models\\Rencana\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"rencana\";s:13:\"\0*\0primaryKey\";s:10:\"rencana_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:10:\"rencana_id\";i:77;s:7:\"no_nota\";s:16:\"RNC-20260720-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-20 17:19:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-20 17:19:00\";s:12:\"jumlah_porsi\";i:2100;s:7:\"user_id\";i:4;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-20 17:21:39\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-20 17:20:22\";}s:11:\"\0*\0original\";a:11:{s:10:\"rencana_id\";i:77;s:7:\"no_nota\";s:16:\"RNC-20260720-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-20 17:19:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-20 17:19:00\";s:12:\"jumlah_porsi\";i:2100;s:7:\"user_id\";i:4;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-20 17:21:39\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-20 17:20:22\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:7:\"user_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:7:\"user_id\";i:4;s:4:\"nama\";s:11:\"Nira Ihsani\";s:8:\"username\";s:4:\"nira\";s:8:\"password\";s:60:\"$2y$12$YflDP/NG4ngw8fFPipC6cuozy9OopycHkvim6c3ad/gFWl/3OhhVm\";s:4:\"role\";s:9:\"akuntansi\";s:5:\"aktif\";i:0;s:10:\"created_at\";s:19:\"2026-06-30 22:35:03\";s:10:\"updated_at\";s:19:\"2026-07-23 15:25:07\";}s:11:\"\0*\0original\";a:8:{s:7:\"user_id\";i:4;s:4:\"nama\";s:11:\"Nira Ihsani\";s:8:\"username\";s:4:\"nira\";s:8:\"password\";s:60:\"$2y$12$YflDP/NG4ngw8fFPipC6cuozy9OopycHkvim6c3ad/gFWl/3OhhVm\";s:4:\"role\";s:9:\"akuntansi\";s:5:\"aktif\";i:0;s:10:\"created_at\";s:19:\"2026-06-30 22:35:03\";s:10:\"updated_at\";s:19:\"2026-07-23 15:25:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:1:{i:0;s:8:\"password\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:4:\"nama\";i:1;s:8:\"username\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:5:\"aktif\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:13:\"tanggal_mulai\";i:1;s:15:\"tanggal_selesai\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"no_nota\";i:4;s:7:\"user_id\";i:5;s:6:\"status\";i:6;s:11:\"approved_by\";i:7;s:11:\"approved_at\";i:8;s:16:\"catatan_approval\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:17:\"penggunaanTerbaru\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:21:\"App\\Models\\Penggunaan\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"penggunaan\";s:13:\"\0*\0primaryKey\";s:13:\"penggunaan_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:13:\"penggunaan_id\";i:99;s:18:\"tanggal_penggunaan\";s:19:\"2026-07-20 17:36:00\";s:16:\"jenis_penggunaan\";s:9:\"pemorsian\";s:12:\"jumlah_porsi\";i:2100;s:7:\"user_id\";i:2;s:6:\"status\";s:7:\"selesai\";s:12:\"completed_at\";s:19:\"2026-07-20 17:36:28\";s:10:\"created_at\";s:19:\"2026-07-20 17:36:20\";}s:11:\"\0*\0original\";a:8:{s:13:\"penggunaan_id\";i:99;s:18:\"tanggal_penggunaan\";s:19:\"2026-07-20 17:36:00\";s:16:\"jenis_penggunaan\";s:9:\"pemorsian\";s:12:\"jumlah_porsi\";i:2100;s:7:\"user_id\";i:2;s:6:\"status\";s:7:\"selesai\";s:12:\"completed_at\";s:19:\"2026-07-20 17:36:28\";s:10:\"created_at\";s:19:\"2026-07-20 17:36:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:7:\"user_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:7:\"user_id\";i:2;s:4:\"nama\";s:14:\"Admin Logistik\";s:8:\"username\";s:8:\"logistik\";s:8:\"password\";s:60:\"$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO\";s:4:\"role\";s:8:\"logistik\";s:5:\"aktif\";i:1;s:10:\"created_at\";s:19:\"2026-03-26 22:38:49\";s:10:\"updated_at\";s:19:\"2026-06-10 21:04:04\";}s:11:\"\0*\0original\";a:8:{s:7:\"user_id\";i:2;s:4:\"nama\";s:14:\"Admin Logistik\";s:8:\"username\";s:8:\"logistik\";s:8:\"password\";s:60:\"$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO\";s:4:\"role\";s:8:\"logistik\";s:5:\"aktif\";i:1;s:10:\"created_at\";s:19:\"2026-03-26 22:38:49\";s:10:\"updated_at\";s:19:\"2026-06-10 21:04:04\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:1:{i:0;s:8:\"password\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:4:\"nama\";i:1;s:8:\"username\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:5:\"aktif\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:18:\"tanggal_penggunaan\";i:1;s:16:\"jenis_penggunaan\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"user_id\";i:4;s:6:\"status\";i:5;s:12:\"completed_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}', 1784796337),
('laravel-cache-dashboard_logistik_2026-07-23', 'a:8:{s:15:\"rencanaDireview\";i:1;s:17:\"penerimaanHariIni\";i:0;s:17:\"penggunaanHariIni\";i:0;s:15:\"penggunaanAktif\";i:1;s:17:\"penggunaanSelesai\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:11:\"rencanaSiap\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:18:\"App\\Models\\Rencana\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"rencana\";s:13:\"\0*\0primaryKey\";s:10:\"rencana_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:10:\"rencana_id\";i:78;s:7:\"no_nota\";s:16:\"RNC-20260723-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-23 15:32:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-23 15:32:00\";s:12:\"jumlah_porsi\";i:3000;s:7:\"user_id\";i:1;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-23 15:33:21\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-23 15:32:42\";}s:11:\"\0*\0original\";a:11:{s:10:\"rencana_id\";i:78;s:7:\"no_nota\";s:16:\"RNC-20260723-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-23 15:32:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-23 15:32:00\";s:12:\"jumlah_porsi\";i:3000;s:7:\"user_id\";i:1;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-23 15:33:21\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-23 15:32:42\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:13:\"tanggal_mulai\";i:1;s:15:\"tanggal_selesai\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"no_nota\";i:4;s:7:\"user_id\";i:5;s:6:\"status\";i:6;s:11:\"approved_by\";i:7;s:11:\"approved_at\";i:8;s:16:\"catatan_approval\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:18:\"App\\Models\\Rencana\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"rencana\";s:13:\"\0*\0primaryKey\";s:10:\"rencana_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:10:\"rencana_id\";i:77;s:7:\"no_nota\";s:16:\"RNC-20260720-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-20 17:19:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-20 17:19:00\";s:12:\"jumlah_porsi\";i:2100;s:7:\"user_id\";i:4;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-20 17:21:39\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-20 17:20:22\";}s:11:\"\0*\0original\";a:11:{s:10:\"rencana_id\";i:77;s:7:\"no_nota\";s:16:\"RNC-20260720-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-20 17:19:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-20 17:19:00\";s:12:\"jumlah_porsi\";i:2100;s:7:\"user_id\";i:4;s:6:\"status\";s:9:\"disetujui\";s:11:\"approved_by\";i:1;s:11:\"approved_at\";s:19:\"2026-07-20 17:21:39\";s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-20 17:20:22\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:13:\"tanggal_mulai\";i:1;s:15:\"tanggal_selesai\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"no_nota\";i:4;s:7:\"user_id\";i:5;s:6:\"status\";i:6;s:11:\"approved_by\";i:7;s:11:\"approved_at\";i:8;s:16:\"catatan_approval\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:11:\"jenisLabels\";a:2:{i:0;s:5:\"Racik\";i:1;s:9:\"Pemorsian\";}s:9:\"jenisData\";a:2:{i:0;i:1;i:1;i:1;}}', 1784796454),
('laravel-cache-dashboard_penggunaan_chart_2026-07-23', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:21:\"App\\Models\\Penggunaan\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"penggunaan\";s:13:\"\0*\0primaryKey\";s:13:\"penggunaan_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:7:\"tanggal\";s:10:\"2026-07-20\";s:5:\"total\";i:2;}s:11:\"\0*\0original\";a:2:{s:7:\"tanggal\";s:10:\"2026-07-20\";s:5:\"total\";i:2;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:6:{i:0;s:18:\"tanggal_penggunaan\";i:1;s:16:\"jenis_penggunaan\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"user_id\";i:4;s:6:\"status\";i:5;s:12:\"completed_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1784796337),
('laravel-cache-dashboard_pimpinan_2026-07-23', 'a:6:{s:15:\"rencanaMenunggu\";i:1;s:17:\"penggunaanHariIni\";i:0;s:13:\"rencanaReview\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:18:\"App\\Models\\Rencana\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"rencana\";s:13:\"\0*\0primaryKey\";s:10:\"rencana_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:10:\"rencana_id\";i:78;s:7:\"no_nota\";s:16:\"RNC-20260723-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-23 15:32:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-23 15:32:00\";s:12:\"jumlah_porsi\";i:3000;s:7:\"user_id\";i:1;s:6:\"status\";s:8:\"menunggu\";s:11:\"approved_by\";N;s:11:\"approved_at\";N;s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-23 15:32:42\";}s:11:\"\0*\0original\";a:11:{s:10:\"rencana_id\";i:78;s:7:\"no_nota\";s:16:\"RNC-20260723-001\";s:13:\"tanggal_mulai\";s:19:\"2026-07-23 15:32:00\";s:15:\"tanggal_selesai\";s:19:\"2026-07-23 15:32:00\";s:12:\"jumlah_porsi\";i:3000;s:7:\"user_id\";i:1;s:6:\"status\";s:8:\"menunggu\";s:11:\"approved_by\";N;s:11:\"approved_at\";N;s:16:\"catatan_approval\";N;s:10:\"created_at\";s:19:\"2026-07-23 15:32:42\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:4:\"user\";O:15:\"App\\Models\\User\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:5:\"users\";s:13:\"\0*\0primaryKey\";s:7:\"user_id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:7:\"user_id\";i:1;s:4:\"nama\";s:15:\"Admin Akuntansi\";s:8:\"username\";s:9:\"akuntansi\";s:8:\"password\";s:60:\"$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO\";s:4:\"role\";s:9:\"akuntansi\";s:5:\"aktif\";i:1;s:10:\"created_at\";s:19:\"2026-03-26 22:38:49\";s:10:\"updated_at\";s:19:\"2026-07-23 15:25:03\";}s:11:\"\0*\0original\";a:8:{s:7:\"user_id\";i:1;s:4:\"nama\";s:15:\"Admin Akuntansi\";s:8:\"username\";s:9:\"akuntansi\";s:8:\"password\";s:60:\"$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO\";s:4:\"role\";s:9:\"akuntansi\";s:5:\"aktif\";i:1;s:10:\"created_at\";s:19:\"2026-03-26 22:38:49\";s:10:\"updated_at\";s:19:\"2026-07-23 15:25:03\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:1:{i:0;s:8:\"password\";}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:4:\"nama\";i:1;s:8:\"username\";i:2;s:8:\"password\";i:3;s:4:\"role\";i:4;s:5:\"aktif\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:13:\"tanggal_mulai\";i:1;s:15:\"tanggal_selesai\";i:2;s:12:\"jumlah_porsi\";i:3;s:7:\"no_nota\";i:4;s:7:\"user_id\";i:5;s:6:\"status\";i:6;s:11:\"approved_by\";i:7;s:11:\"approved_at\";i:8;s:16:\"catatan_approval\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:17:\"penerimaanHariIni\";i:0;s:15:\"penggunaanAktif\";i:1;s:12:\"totalRencana\";i:2;}', 1784795886),
('laravel-cache-dashboard_stok_menipis_2026-07-23', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1784796337),
('laravel-cache-stok_13', 'd:0;', 1784796342),
('laravel-cache-stok_15', 'd:0;', 1784795477),
('laravel-cache-stok_16', 'd:0;', 1784795024),
('laravel-cache-stok_18', 'd:0;', 1784795478),
('laravel-cache-stok_19', 'd:0;', 1784795477),
('laravel-cache-stok_2', 'd:0;', 1784796342),
('laravel-cache-stok_21', 'd:0;', 1784795024),
('laravel-cache-stok_22', 'd:1100;', 1784795477),
('laravel-cache-stok_23', 'd:0;', 1784796342),
('laravel-cache-stok_24', 'd:0;', 1784796342),
('laravel-cache-stok_25', 'd:0;', 1784795477),
('laravel-cache-stok_26', 'd:0;', 1784795478),
('laravel-cache-stok_27', 'd:0;', 1784795024),
('laravel-cache-stok_28', 'd:0;', 1784795478),
('laravel-cache-stok_3', 'd:0;', 1784796342),
('laravel-cache-stok_31', 'd:0;', 1784795477),
('laravel-cache-stok_32', 'd:0;', 1784795478),
('laravel-cache-stok_35', 'd:0;', 1784795478),
('laravel-cache-stok_36', 'd:0;', 1784795477),
('laravel-cache-stok_37', 'd:0;', 1784796342),
('laravel-cache-stok_38', 'd:8000;', 1784796342),
('laravel-cache-stok_8', 'd:0;', 1784795477);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(9, 'Garam', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-05-01 10:15:33', 0, 1),
(10, 'Gulaku', 'berulang', 'makanan', 'basah', 10, NULL, '2026-05-01 10:22:07', 0, 4),
(12, 'Jinten', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-05-01 13:55:07', 0, 2),
(13, 'Sabun Cuci piring', 'berulang', 'operasional', 'kering', 10, NULL, '2026-05-07 04:29:08', 1, 4),
(14, 'Jamur', 'berulang', 'makanan', 'kering', 10, NULL, '2026-05-12 07:49:29', 0, 4),
(17, 'Alpukat', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-01 11:11:21', 0, 1),
(20, 'es krim', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-07 12:53:00', 0, 1),
(22, 'Jamur Enoki', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-06-12 17:46:03', 0, 1),
(23, 'Sedotan', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-06-13 08:15:54', 1, 1),
(24, 'Masako', 'berulang', 'makanan', 'kering', 10, NULL, '2026-06-15 04:28:08', 1, 1),
(33, 'Paprica', 'sekali_pakai', 'makanan', 'basah', 10, NULL, '2026-07-02 04:01:38', 0, 1),
(37, 'Laptop', 'berulang', 'operasional', 'kering', 10, NULL, '2026-07-20 10:17:31', 1, 4),
(38, 'Timun', 'sekali_pakai', 'makanan', 'kering', 10, NULL, '2026-07-20 10:29:47', 1, 1);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`notifikasi_id`, `user_id`, `role_target`, `judul`, `pesan`, `tipe`, `sudah_dibaca`, `created_at`) VALUES
(1, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-17 08:29:05'),
(2, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-17 08:31:08'),
(3, 1, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260617-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-06-17 08:32:36'),
(4, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260617-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-06-17 08:32:36'),
(5, 1, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-002 perlu direvisi. Catatan: Beliin es krim 1 truk aja ya', 'error', 1, '2026-06-17 08:36:31'),
(6, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260617-002 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-17 08:37:33'),
(7, 1, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260617-002 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-06-17 08:38:05'),
(8, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260617-002 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-06-17 08:38:05'),
(9, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-17 09:47:01'),
(10, 1, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-003 perlu direvisi. Catatan: siappp', 'error', 1, '2026-06-17 09:49:44'),
(11, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260617-003 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-17 09:50:08'),
(12, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-20 02:28:40'),
(13, 1, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-003 perlu direvisi. Catatan: Bissmillah kamu bisaaaaaa Niraaaaaa aku yakin kamu bisaaaa aaamiiiin', 'error', 1, '2026-06-21 04:50:57'),
(14, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-06-25 06:25:30'),
(15, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260625-001 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-25 06:27:07'),
(16, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260617-003 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-25 06:30:10'),
(17, 1, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260625-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-06-25 06:42:05'),
(18, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260625-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-06-25 06:42:05'),
(19, 1, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260617-003 perlu direvisi. Catatan: Itsss Itu bahan di cek lagi', 'error', 1, '2026-06-25 06:43:34'),
(20, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260617-003 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-06-27 07:29:22'),
(21, 3, NULL, 'âœ… Penerimaan Barang Selesai', 'Penerimaan dari rencana RNC-20260617-001 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-06-30 14:29:12'),
(22, NULL, 'all', 'âš ï¸ Stok Menipis: Masako', 'Stok Masako tinggal 2.00 kg (batas minimum 10%: 13.00 kg). Segera lakukan pemesanan!', 'warning', 1, '2026-06-30 14:29:12'),
(23, NULL, 'all', 'ðŸš¨ Stok HABIS: Kangkung', 'Stok Kangkung sudah HABIS (0.00 pcs). SEGERA pesan sekarang juga!', 'error', 1, '2026-06-30 14:29:12'),
(24, NULL, 'all', 'ðŸš¨ Stok HABIS: kayu', 'Stok kayu sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-06-30 14:29:12'),
(25, NULL, 'all', 'ðŸ“‹ Penggunaan Hari Ini Selesai', 'Penggunaan bahan untuk tanggal 26/06/2026 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-06-30 18:06:15'),
(26, NULL, 'all', 'ðŸš¨ Stok HABIS: Medical Checkup', 'Stok Medical Checkup sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-06-30 18:06:15'),
(27, 4, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260620-001 perlu direvisi. Catatan: Semangat Teruss sampai akhir, kamu hebat sangat hebat\r\nI Love Youuu sayangku', 'error', 1, '2026-07-02 03:26:18'),
(28, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260617-003 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-02 03:45:37'),
(29, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260617-003 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-02 03:45:37'),
(30, 3, NULL, 'âœ… Penerimaan Barang Selesai', 'Penerimaan dari rencana RNC-20260615-001 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-03 16:10:52'),
(31, NULL, 'all', 'âš ï¸ Stok Menipis: Masako', 'Stok Masako tinggal 2.00 kg (batas minimum 10%: 13.00 kg). Segera lakukan pemesanan!', 'warning', 1, '2026-07-03 16:10:52'),
(32, NULL, 'all', 'ðŸš¨ Stok HABIS: Kangkung', 'Stok Kangkung sudah HABIS (0.00 pcs). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-03 16:10:52'),
(33, NULL, 'all', 'ðŸš¨ Stok HABIS: kayu', 'Stok kayu sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-03 16:10:52'),
(34, NULL, 'all', 'ðŸš¨ Stok HABIS: Medical Checkup', 'Stok Medical Checkup sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-03 16:10:52'),
(35, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-07-09 07:24:23'),
(36, 4, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260709-001 perlu direvisi. Catatan: okeii', 'error', 1, '2026-07-09 07:27:00'),
(37, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260709-001 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-07-09 07:27:39'),
(38, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260709-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-09 07:28:04'),
(39, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260709-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-09 07:28:04'),
(40, 3, NULL, 'âœ… Penerimaan Barang Selesai', 'Penerimaan dari rencana RNC-20260617-003 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-09 07:38:38'),
(41, NULL, 'all', 'âš ï¸ Stok Menipis: Masako', 'Stok Masako tinggal 2.00 kg (batas minimum 10%: 13.00 kg). Segera lakukan pemesanan!', 'warning', 1, '2026-07-09 07:38:38'),
(42, NULL, 'all', 'ðŸš¨ Stok HABIS: kayu', 'Stok kayu sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-09 07:38:38'),
(43, NULL, 'all', 'ðŸš¨ Stok HABIS: Medical Checkup', 'Stok Medical Checkup sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-09 07:38:38'),
(44, NULL, 'all', 'ðŸ“‹ Penggunaan Hari Ini Selesai', 'Penggunaan bahan untuk tanggal 09/07/2026 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-09 07:45:51'),
(45, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-07-09 08:00:32'),
(46, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260709-002 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-09 08:02:01'),
(47, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260709-002 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-09 08:02:01'),
(48, NULL, 'all', 'ðŸ“‹ Penggunaan Hari Ini Selesai', 'Penggunaan bahan untuk tanggal 09/07/2026 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-09 08:09:03'),
(49, 3, NULL, 'âœ… Penerimaan Barang Selesai', 'Penerimaan dari rencana RNC-20260709-002 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-13 10:22:22'),
(50, NULL, 'all', 'âš ï¸ Stok Menipis: Masako', 'Stok Masako tinggal 1.00 kg (batas minimum 10%: 13.00 kg). Segera lakukan pemesanan!', 'warning', 1, '2026-07-13 10:22:22'),
(51, NULL, 'all', 'ðŸš¨ Stok HABIS: kayu', 'Stok kayu sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-13 10:22:22'),
(52, NULL, 'all', 'ðŸš¨ Stok HABIS: Medical Checkup', 'Stok Medical Checkup sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-13 10:22:22'),
(53, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260620-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-13 10:32:28'),
(54, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260620-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-13 10:32:28'),
(55, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor  telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-07-17 01:53:08'),
(56, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-07-17 01:54:58'),
(57, 4, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260717-001 perlu direvisi. Catatan: Ya Allah mudahkanlah dan tolonglah ya Allah Aamiin Alhamdulillah', 'error', 1, '2026-07-17 01:57:54'),
(58, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-07-18 12:08:12'),
(59, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260718-001 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-07-18 12:10:21'),
(60, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260718-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-18 12:12:20'),
(61, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260718-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-18 12:12:20'),
(62, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260717-001 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-07-18 12:14:05'),
(63, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260717-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-18 12:14:29'),
(64, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260717-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-18 12:14:29'),
(65, 3, NULL, 'âœ… Penerimaan Barang Selesai', 'Penerimaan dari rencana RNC-20260718-001 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-18 12:34:14'),
(66, NULL, 'all', 'âš ï¸ Stok Menipis: Masako', 'Stok Masako tinggal 1.00 kg (batas minimum 10%: 13.00 kg). Segera lakukan pemesanan!', 'warning', 1, '2026-07-18 12:34:14'),
(67, NULL, 'all', 'ðŸš¨ Stok HABIS: kayu', 'Stok kayu sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-18 12:34:14'),
(68, NULL, 'all', 'ðŸš¨ Stok HABIS: Medical Checkup', 'Stok Medical Checkup sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-18 12:34:14'),
(69, NULL, 'all', 'ðŸ“‹ Penggunaan Hari Ini Selesai', 'Penggunaan bahan untuk tanggal 18/07/2026 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-18 12:38:41'),
(70, NULL, 'all', 'ðŸš¨ Stok HABIS: Flower', 'Stok Flower sudah HABIS (0.00 Iket). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-18 12:38:41'),
(71, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 1, '2026-07-20 10:20:22'),
(72, 4, NULL, 'âš ï¸ Rencana Perlu Revisi', 'Rencana nomor RNC-20260720-001 perlu direvisi. Catatan: Oke', 'error', 1, '2026-07-20 10:21:09'),
(73, 3, NULL, 'ðŸ”„ Rencana Direvisi', 'Rencana nomor RNC-20260720-001 telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.', 'warning', 1, '2026-07-20 10:21:24'),
(74, 4, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260720-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 1, '2026-07-20 10:21:39'),
(75, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260720-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 1, '2026-07-20 10:21:39'),
(76, 5, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260720-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 0, '2026-07-20 10:21:39'),
(77, 3, NULL, 'âœ… Penerimaan Barang Selesai', 'Penerimaan dari rencana RNC-20260720-001 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-20 10:32:14'),
(78, NULL, 'all', 'ðŸš¨ Stok HABIS: Sarung Tangan', 'Stok Sarung Tangan sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(79, NULL, 'all', 'ðŸš¨ Stok HABIS: Minyak Goreng', 'Stok Minyak Goreng sudah HABIS (0.00 liter). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(80, NULL, 'all', 'ðŸš¨ Stok HABIS: Sabun Cuci piring', 'Stok Sabun Cuci piring sudah HABIS (0.00 pcs). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(81, NULL, 'all', 'ðŸš¨ Stok HABIS: Masako', 'Stok Masako sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(82, NULL, 'all', 'ðŸš¨ Stok HABIS: Kangkung', 'Stok Kangkung sudah HABIS (0.00 pcs). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(83, NULL, 'all', 'ðŸš¨ Stok HABIS: kayu', 'Stok kayu sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(84, NULL, 'all', 'ðŸš¨ Stok HABIS: Medical Checkup', 'Stok Medical Checkup sudah HABIS (0.00 kg). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(85, NULL, 'all', 'ðŸš¨ Stok HABIS: Flower', 'Stok Flower sudah HABIS (0.00 Iket). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(86, NULL, 'all', 'ðŸš¨ Stok HABIS: Laptop', 'Stok Laptop sudah HABIS (0.00 pcs). SEGERA pesan sekarang juga!', 'error', 1, '2026-07-20 10:32:14'),
(87, NULL, 'all', 'ðŸ“‹ Penggunaan Hari Ini Selesai', 'Penggunaan bahan untuk tanggal 20/07/2026 telah SELESAI dan tidak bisa diedit lagi.', 'success', 1, '2026-07-20 10:36:28'),
(88, 3, NULL, 'ðŸ“‹ Rencana Baru Masuk', 'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.', 'warning', 0, '2026-07-23 08:32:42'),
(89, 1, NULL, 'âœ… Rencana Disetujui', 'Rencana nomor RNC-20260723-001 telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.', 'success', 0, '2026-07-23 08:33:21'),
(90, 2, NULL, 'ðŸ“¦ Rencana Disetujui - Siap Diterima', 'Rencana nomor RNC-20260723-001 telah disetujui. Silakan cek menu \"Pilih Rencana\" untuk melakukan penerimaan barang.', 'info', 0, '2026-07-23 08:33:21');

-- --------------------------------------------------------

--
-- Table structure for table `penerimaan`
--

CREATE TABLE `penerimaan` (
  `penerimaan_id` bigint UNSIGNED NOT NULL,
  `rencana_id` bigint UNSIGNED NOT NULL,
  `tanggal_penerimaan` datetime NOT NULL,
  `nomor_nota` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'draft',
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `foto_nota` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penerimaan`
--

INSERT INTO `penerimaan` (`penerimaan_id`, `rencana_id`, `tanggal_penerimaan`, `nomor_nota`, `status`, `user_id`, `created_at`, `foto_nota`) VALUES
(92, 77, '2026-07-20 17:19:00', 'RNC-20260720-001', 'selesai', 2, '2026-07-20 10:30:55', '[\"penerimaan\\/nota\\/bRFwJ2XedDifWzGbV0tZebz7VDY2bU3uh9uogBNT.png\",\"penerimaan\\/nota\\/EXys9xkKwb2mmqqXnjtuPxQi53wr1ELuWdgQ8RjQ.png\"]');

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
  `foto_baik` text,
  `foto_rusak` text,
  `foto_timbangan` text,
  `keterangan` varchar(100) DEFAULT NULL,
  `supplier_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penerimaan_detail`
--

INSERT INTO `penerimaan_detail` (`penerimaan_detail_id`, `penerimaan_id`, `master_bahan_id`, `jumlah_rencana`, `jumlah_datang`, `jumlah_baik`, `jumlah_rusak`, `harga_satuan`, `foto_baik`, `foto_rusak`, `foto_timbangan`, `keterangan`, `supplier_id`) VALUES
(186, 92, 22, '2000.00', '2000.00', '2000.00', '0.00', '900999.00', 'penerimaan/baik/3XlvyVMVoyNM2URd8g6DiMRrI0sINavUFzYxEyIp.jpg', 'penerimaan/rusak/F5Hllhbg0FY3nByc1kXG1UXSrjXWru5sJSJoGa1n.jpg', NULL, NULL, 2),
(187, 92, 38, '0.00', '8000.00', '8000.00', '0.00', '99999.00', 'penerimaan/baik/p1GWnotGcPu8mXQcHAur6d3SSRHDZlD8LG8ZQGPM.jpg', NULL, 'penerimaan/timbangan/7fl5Ukol7mAoTgwmiWxqQitMekk2onZRl65YCkcy.jpg', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan`
--

CREATE TABLE `penggunaan` (
  `penggunaan_id` bigint UNSIGNED NOT NULL,
  `tanggal_penggunaan` datetime NOT NULL,
  `jenis_penggunaan` enum('racik','kitchen','pemorsian','operasional') NOT NULL,
  `jumlah_porsi` int DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('proses','selesai') DEFAULT 'proses',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penggunaan`
--

INSERT INTO `penggunaan` (`penggunaan_id`, `tanggal_penggunaan`, `jenis_penggunaan`, `jumlah_porsi`, `user_id`, `status`, `completed_at`, `created_at`) VALUES
(97, '2026-07-21 18:33:00', 'racik', 2100, 2, 'proses', NULL, '2026-07-20 10:33:37'),
(99, '2026-07-20 17:36:00', 'pemorsian', 2100, 2, 'selesai', '2026-07-20 10:36:28', '2026-07-20 10:36:20');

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
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penggunaan_detail`
--

INSERT INTO `penggunaan_detail` (`penggunaan_detail_id`, `penggunaan_id`, `master_bahan_id`, `jumlah_digunakan`, `jumlah_retur`, `parent_detail_id`, `is_inherited`, `keterangan`) VALUES
(296, 97, 22, '900.00', '9.00', NULL, 0, NULL),
(299, 99, 22, '891.00', '0.00', 297, 1, NULL),
(300, 99, 22, '810.00', '0.00', 298, 1, NULL);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rencana`
--

INSERT INTO `rencana` (`rencana_id`, `no_nota`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_porsi`, `user_id`, `status`, `approved_by`, `approved_at`, `catatan_approval`, `created_at`) VALUES
(77, 'RNC-20260720-001', '2026-07-20 17:19:00', '2026-07-20 17:19:00', 2100, 4, 'disetujui', 1, '2026-07-20 10:21:39', NULL, '2026-07-20 10:20:22'),
(78, 'RNC-20260723-001', '2026-07-23 15:32:00', '2026-07-23 15:32:00', 3000, 1, 'disetujui', 1, '2026-07-23 08:33:21', NULL, '2026-07-23 08:32:42');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rencana_detail`
--

INSERT INTO `rencana_detail` (`rencana_detail_id`, `rencana_id`, `master_bahan_id`, `supplier_id`, `jumlah_rencana`, `harga`, `satuan_id`) VALUES
(222, 77, 22, 2, '2000.00', '900999.00', 4),
(223, 78, 24, 1, '99.00', '3000.00', 4);

-- --------------------------------------------------------

--
-- Table structure for table `satuan`
--

CREATE TABLE `satuan` (
  `satuan_id` bigint NOT NULL,
  `nama_satuan` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `satuan`
--

INSERT INTO `satuan` (`satuan_id`, `nama_satuan`, `is_active`) VALUES
(1, 'kg', 1),
(2, 'gram', 1),
(3, 'liter', 0),
(4, 'pcs', 1);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` bigint UNSIGNED NOT NULL,
  `nama_supplier` varchar(50) NOT NULL,
  `jenis_supplier` varchar(100) DEFAULT NULL,
  `kontak` varchar(30) DEFAULT NULL,
  `alamat` varchar(100) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `nama_supplier`, `jenis_supplier`, `kontak`, `alamat`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Nira Mulya', 'Lainnya', '08123456789', 'Cilacap', 1, '2026-03-26 15:38:59', '2026-07-23 08:31:12'),
(2, 'Berkah Rizqi', 'Sembako', '08234567890', 'Cilacap', 1, '2026-03-26 15:38:59', '2026-03-26 15:38:59'),
(3, 'Falah Sembako', 'Minyak & Beras', '08345678901', 'Cilacap', 1, '2026-03-26 15:38:59', '2026-03-26 15:38:59'),
(4, 'Artie Barokah', 'Lainnya', '08123456789', 'Jl Beo barat', 0, '2026-06-30 14:28:19', '2026-07-18 12:03:49');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `username`, `password`, `role`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Admin Akuntansi', 'akuntansi', '$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO', 'akuntansi', 1, '2026-03-26 15:38:49', '2026-07-23 08:25:03'),
(2, 'Admin Logistik', 'logistik', '$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO', 'logistik', 1, '2026-03-26 15:38:49', '2026-06-10 14:04:04'),
(3, 'Pimpinan', 'pimpinan', '$2y$12$QzV/Hj8Td1jh.n8pqS9Vsu.B35ypnc8z/189FqWKWtDzuYT/esbcO', 'pimpinan', 1, '2026-03-26 15:38:49', '2026-06-10 14:04:04'),
(4, 'Nira Ihsani', 'nira', '$2y$12$YflDP/NG4ngw8fFPipC6cuozy9OopycHkvim6c3ad/gFWl/3OhhVm', 'akuntansi', 0, '2026-06-30 15:35:03', '2026-07-23 08:25:07'),
(5, 'Arya', 'oke', '$2y$12$e3r92I.tMjl6a4y3LD2lnems23YxYR62dTE6MiIm6t.fM9AtlFJam', 'logistik', 0, '2026-07-18 12:28:04', '2026-07-23 08:25:11'),
(6, 'Arkoni', 'arkoni', '$2y$12$UiMbz9m2SXWKqDHvKd9Py.sz02ar81wmNva4KS3LmD8ebi9GHmyfu', 'akuntansi', 0, '2026-07-20 10:26:16', '2026-07-20 10:26:16');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_stok_lengkap`
-- (See below for the actual view)
--
CREATE TABLE `view_stok_lengkap` (
`master_bahan_id` bigint unsigned
,`nama_bahan` varchar(50)
,`stok_akhir` decimal(33,2)
,`stok_min_persen` int
);

-- --------------------------------------------------------

--
-- Structure for view `view_stok_lengkap`
--
DROP TABLE IF EXISTS `view_stok_lengkap`;

CREATE VIEW `view_stok_lengkap`  AS SELECT `mb`.`master_bahan_id` AS `master_bahan_id`, `mb`.`nama_bahan` AS `nama_bahan`, `mb`.`stok_min_persen` AS `stok_min_persen`, (coalesce(`p`.`total_masuk`,0) - coalesce(`u`.`total_keluar`,0)) AS `stok_akhir` FROM ((`master_bahan` `mb` left join (select `penerimaan_detail`.`master_bahan_id` AS `master_bahan_id`,sum(`penerimaan_detail`.`jumlah_baik`) AS `total_masuk` from `penerimaan_detail` group by `penerimaan_detail`.`master_bahan_id`) `p` on((`p`.`master_bahan_id` = `mb`.`master_bahan_id`))) left join (select `penggunaan_detail`.`master_bahan_id` AS `master_bahan_id`,sum(`penggunaan_detail`.`jumlah_digunakan`) AS `total_keluar` from `penggunaan_detail` where (`penggunaan_detail`.`is_inherited` = 0) group by `penggunaan_detail`.`master_bahan_id`) `u` on((`u`.`master_bahan_id` = `mb`.`master_bahan_id`)))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `master_bahan`
--
ALTER TABLE `master_bahan`
  ADD PRIMARY KEY (`master_bahan_id`),
  ADD KEY `created_by` (`user_id`),
  ADD KEY `fk_satuan` (`satuan_id`),
  ADD KEY `idx_master_bahan_active_kategori` (`is_active`,`kategori`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`notifikasi_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_notifikasi_role_read` (`role_target`,`sudah_dibaca`,`created_at`);

--
-- Indexes for table `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD PRIMARY KEY (`penerimaan_id`),
  ADD KEY `rencana_id` (`rencana_id`),
  ADD KEY `dibuat_oleh` (`user_id`),
  ADD KEY `idx_penerimaan_status_created` (`status`,`created_at`),
  ADD KEY `idx_penerimaan_tanggal` (`tanggal_penerimaan`);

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
  ADD KEY `dicatat_oleh` (`user_id`),
  ADD KEY `idx_penggunaan_status_created` (`status`,`created_at`),
  ADD KEY `idx_penggunaan_jenis` (`jenis_penggunaan`),
  ADD KEY `idx_penggunaan_completed_at` (`completed_at`);

--
-- Indexes for table `penggunaan_detail`
--
ALTER TABLE `penggunaan_detail`
  ADD PRIMARY KEY (`penggunaan_detail_id`),
  ADD KEY `penggunaan_id` (`penggunaan_id`),
  ADD KEY `master_bahan_id` (`master_bahan_id`),
  ADD KEY `idx_penggunaan_detail_inherited_bahan` (`is_inherited`,`master_bahan_id`);

--
-- Indexes for table `rencana`
--
ALTER TABLE `rencana`
  ADD PRIMARY KEY (`rencana_id`),
  ADD KEY `dibuat_oleh` (`user_id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_rencana_status_created` (`status`,`created_at`),
  ADD KEY `idx_rencana_approved_at` (`approved_at`);

--
-- Indexes for table `rencana_detail`
--
ALTER TABLE `rencana_detail`
  ADD PRIMARY KEY (`rencana_detail_id`),
  ADD KEY `rencana_id` (`rencana_id`),
  ADD KEY `master_bahan_id` (`master_bahan_id`),
  ADD KEY `supplier_id` (`supplier_id`);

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
  MODIFY `master_bahan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `notifikasi_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `penerimaan`
--
ALTER TABLE `penerimaan`
  MODIFY `penerimaan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `penerimaan_detail`
--
ALTER TABLE `penerimaan_detail`
  MODIFY `penerimaan_detail_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=188;

--
-- AUTO_INCREMENT for table `penggunaan`
--
ALTER TABLE `penggunaan`
  MODIFY `penggunaan_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `penggunaan_detail`
--
ALTER TABLE `penggunaan_detail`
  MODIFY `penggunaan_detail_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT for table `rencana`
--
ALTER TABLE `rencana`
  MODIFY `rencana_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `rencana_detail`
--
ALTER TABLE `rencana_detail`
  MODIFY `rencana_detail_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT for table `satuan`
--
ALTER TABLE `satuan`
  MODIFY `satuan_id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplier_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


