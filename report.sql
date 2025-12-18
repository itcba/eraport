-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Apr 2025 pada 17.48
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
-- Database: `qois_report`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_12_22_053925_create_model_karyawans_table', 1),
(6, '2024_12_22_054136_create_model_devisis_table', 1),
(7, '2024_12_22_054148_create_model_penilaians_table', 1),
(8, '2024_12_22_054204_create_model_bobot_per_levels_table', 1),
(9, '2025_02_26_172253_create_model_periodes_table', 1),
(10, '2025_02_26_172311_create_model_peserta_periodes_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_bobot_per_levels`
--

CREATE TABLE `model_bobot_per_levels` (
  `id` char(36) NOT NULL,
  `level` varchar(255) NOT NULL,
  `sakit` varchar(255) NOT NULL,
  `terlambat` varchar(255) NOT NULL,
  `izin` varchar(255) NOT NULL,
  `alfa` varchar(255) NOT NULL,
  `bobot_kehadiran` varchar(255) NOT NULL,
  `sp1` varchar(255) NOT NULL,
  `sp2` varchar(255) NOT NULL,
  `sp3` varchar(255) NOT NULL,
  `bobot_kedisiplinan` varchar(255) NOT NULL,
  `elearning` varchar(255) NOT NULL,
  `implementasi` varchar(255) NOT NULL,
  `konten` varchar(255) NOT NULL,
  `bobot_kompetensi` varchar(255) NOT NULL,
  `pemenuhan_target_produksi` varchar(255) NOT NULL,
  `plan_vs_real_value_stock_nok` varchar(255) NOT NULL,
  `komplain` varchar(255) NOT NULL,
  `ketepatan_waktu_dan_temuan_audit_closing` varchar(255) NOT NULL,
  `yield_produk_finish_good` varchar(255) NOT NULL,
  `biaya_rp_per_kg` varchar(255) NOT NULL,
  `nilai5r` varchar(255) NOT NULL,
  `bobot_kpi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_bobot_per_levels`
--

INSERT INTO `model_bobot_per_levels` (`id`, `level`, `sakit`, `terlambat`, `izin`, `alfa`, `bobot_kehadiran`, `sp1`, `sp2`, `sp3`, `bobot_kedisiplinan`, `elearning`, `implementasi`, `konten`, `bobot_kompetensi`, `pemenuhan_target_produksi`, `plan_vs_real_value_stock_nok`, `komplain`, `ketepatan_waktu_dan_temuan_audit_closing`, `yield_produk_finish_good`, `biaya_rp_per_kg`, `nilai5r`, `bobot_kpi`, `created_at`, `updated_at`) VALUES
('6aa281c5-9db0-4450-a69f-c6ada0023574', 'Level 10', '20', '25', '25', '30', '40', '60', '80', '100', '30', '35', '35', '30', '30', '30', '20', '20', '10', '10', '0', '10', '100', '2025-03-05 10:25:56', '2025-03-05 10:25:56'),
('718c59aa-0652-4078-bbd5-73cdccdfb016', 'Level 12', '20', '25', '25', '30', '60', '60', '80', '100', '30', '35', '35', '30', '10', '50', '0', '35', '0', '0', '0', '15', '100', '2025-03-05 10:25:56', '2025-03-05 10:25:56'),
('93dbd5a6-110c-448d-b596-1072a2e14381', 'Level 10 L', '20', '25', '25', '30', '40', '60', '80', '100', '30', '35', '35', '30', '30', '35', '0', '20', '15', '15', '0', '15', '100', '2025-03-05 10:25:56', '2025-03-05 10:25:56'),
('a414d7b8-8be9-47bd-82af-e89476e21ccb', 'Level 8', '20', '25', '25', '30', '10', '60', '80', '100', '10', '0', '0', '0', '0', '20', '15', '20', '5', '15', '20', '5', '80', '2025-03-05 10:25:56', '2025-03-05 10:25:56'),
('e0668970-fc6e-4cfb-9f82-61404883abb2', 'Level 11', '20', '25', '25', '30', '50', '60', '80', '100', '30', '35', '35', '30', '20', '40', '0', '30', '0', '15', '0', '15', '100', '2025-03-05 10:25:56', '2025-03-05 10:25:56'),
('e9d4e1e4-e7f0-42d2-bb9d-0a76b0fa6c91', 'Level 9', '20', '25', '25', '30', '15', '60', '80', '100', '15', '0', '0', '0', '0', '20', '10', '20', '10', '10', '20', '10', '70', '2025-03-05 10:25:56', '2025-03-05 10:25:56'),
('fd9bc2e7-8e54-42a3-bdd7-df6881ceaf71', 'Level 7', '20', '25', '25', '30', '5', '60', '80', '100', '5', '0', '0', '0', '0', '20', '15', '20', '0', '15', '20', '10', '90', '2025-03-05 10:25:56', '2025-03-05 10:25:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_devisis`
--

CREATE TABLE `model_devisis` (
  `id` char(36) NOT NULL,
  `name_devisi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_devisis`
--

INSERT INTO `model_devisis` (`id`, `name_devisi`, `created_at`, `updated_at`) VALUES
('2e2164be-508c-4973-9fbb-4414d23e3e5c', 'SPRAYER', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('391f935e-23aa-413d-835b-fcac6cdda3b2', 'BOTOL', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('73207941-6e4a-4a59-9d0c-444137de8ec0', 'MULSA', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('d0c39d02-3cfe-4f40-91e6-1532c912d3be', 'ALL', '2025-03-05 10:24:41', '2025-03-05 10:24:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_karyawans`
--

CREATE TABLE `model_karyawans` (
  `id` char(36) NOT NULL,
  `id_kepala` varchar(255) NOT NULL,
  `name_karyawan` varchar(255) NOT NULL,
  `nip_karyawan` varchar(255) NOT NULL,
  `devisi` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_karyawans`
--

INSERT INTO `model_karyawans` (`id`, `id_kepala`, `name_karyawan`, `nip_karyawan`, `devisi`, `level`, `jabatan`, `status`, `created_at`, `updated_at`) VALUES
('1e27fa32-a18d-44a7-b674-3fa7a4b0cad1', '5352b8a2-9749-426e-979b-4855cf146b2c', '141', 'Karyawan 1', 'd0c39d02-3cfe-4f40-91e6-1532c912d3be', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-04-10 10:13:39', '2025-04-10 10:13:39'),
('29330cad-2159-4a64-be1e-0f964f17b5ce', '5352b8a2-9749-426e-979b-4855cf146b2c', 'Karyawan 2', '132', '391f935e-23aa-413d-835b-fcac6cdda3b2', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-03-05 10:29:17', '2025-03-15 23:29:02'),
('29b22fbe-f790-4eea-b193-22ab42567e7e', '2a7c78d1-97c8-4c91-b0f4-c83c1ea4b8e6', 'Karyawan 3', '123', '2e2164be-508c-4973-9fbb-4414d23e3e5c', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-03-05 10:30:29', '2025-03-05 10:30:29'),
('316ac410-0e6f-4336-85f1-fcbcb7db1e55', '5352b8a2-9749-426e-979b-4855cf146b2c', '142', 'Karyawan 2', 'd0c39d02-3cfe-4f40-91e6-1532c912d3be', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-04-10 10:13:39', '2025-04-10 10:13:39'),
('4b06b6e4-ce63-435e-9e79-28e56123fa31', '2a7c78d1-97c8-4c91-b0f4-c83c1ea4b8e6', 'Karyawan 1 cek', '121', '2e2164be-508c-4973-9fbb-4414d23e3e5c', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-03-05 10:30:02', '2025-03-05 10:30:02'),
('4c8ae310-c474-41d1-881c-137185cceee6', '2a7c78d1-97c8-4c91-b0f4-c83c1ea4b8e6', 'Karyawan 2', '122', '2e2164be-508c-4973-9fbb-4414d23e3e5c', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-03-05 10:30:17', '2025-03-05 10:30:17'),
('7e008e4f-bdb9-46b0-8878-3f2db9d8f908', '5352b8a2-9749-426e-979b-4855cf146b2c', 'Karyawan 1', '131', '391f935e-23aa-413d-835b-fcac6cdda3b2', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-03-05 10:26:37', '2025-03-05 10:26:37'),
('8b4591d7-205a-43ca-b916-cf33cd5adeb5', '5352b8a2-9749-426e-979b-4855cf146b2c', 'Karyawan 3', '133', '391f935e-23aa-413d-835b-fcac6cdda3b2', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-03-05 10:29:42', '2025-03-05 10:29:42'),
('c34b39ef-83d9-4fb4-862a-b224756ef209', '5352b8a2-9749-426e-979b-4855cf146b2c', '143', 'Karyawan 3', 'd0c39d02-3cfe-4f40-91e6-1532c912d3be', '718c59aa-0652-4078-bbd5-73cdccdfb016', '4', '1', '2025-04-10 10:13:39', '2025-04-10 10:13:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_penilaians`
--

CREATE TABLE `model_penilaians` (
  `id` char(36) NOT NULL,
  `id_karyawan` varchar(255) NOT NULL,
  `sakit` varchar(255) NOT NULL,
  `terlambat` varchar(255) NOT NULL,
  `izin` varchar(255) NOT NULL,
  `alfa` varchar(255) NOT NULL,
  `nilai_kehadiran` varchar(255) NOT NULL,
  `sp1` varchar(255) NOT NULL,
  `sp2` varchar(255) NOT NULL,
  `sp3` varchar(255) NOT NULL,
  `nilai_kedisiplinan` varchar(255) NOT NULL,
  `elearning` varchar(255) NOT NULL,
  `training` varchar(255) NOT NULL,
  `konten` varchar(255) NOT NULL,
  `nilai_kompetensi` varchar(255) NOT NULL,
  `nilai3k` varchar(255) NOT NULL,
  `target_produksi` varchar(255) NOT NULL,
  `komplain` varchar(255) NOT NULL,
  `value_stock_nok` varchar(255) NOT NULL,
  `closing_oracle` varchar(255) NOT NULL,
  `yield` varchar(255) NOT NULL,
  `rp_per_kg` varchar(255) NOT NULL,
  `nilai5r` varchar(255) NOT NULL,
  `nilai_kpi` varchar(255) NOT NULL,
  `nilai` varchar(255) NOT NULL,
  `kinerja` varchar(255) NOT NULL,
  `nilai_akhir` varchar(255) NOT NULL,
  `bulan` varchar(255) NOT NULL,
  `tahun` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_penilaians`
--

INSERT INTO `model_penilaians` (`id`, `id_karyawan`, `sakit`, `terlambat`, `izin`, `alfa`, `nilai_kehadiran`, `sp1`, `sp2`, `sp3`, `nilai_kedisiplinan`, `elearning`, `training`, `konten`, `nilai_kompetensi`, `nilai3k`, `target_produksi`, `komplain`, `value_stock_nok`, `closing_oracle`, `yield`, `rp_per_kg`, `nilai5r`, `nilai_kpi`, `nilai`, `kinerja`, `nilai_akhir`, `bulan`, `tahun`, `keterangan`, `created_at`, `updated_at`) VALUES
('06743e28-e87b-42c6-85e9-036c61a684b2', '4c8ae310-c474-41d1-881c-137185cceee6', '0', '0', '0', '0', '60', '0', '0', '0', '30', '0', '0', '0', '0', '90', '0', '0', '0', '0', '0', '0', '0', '0', '45', '0', '38.25', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-17 02:49:13'),
('084bc6e4-8329-4161-abd9-8fd0e3067871', '29b22fbe-f790-4eea-b193-22ab42567e7e', '0', '0', '0', '0', '60', '0', '0', '0', '30', '0', '0', '0', '0', '90', '0', '0', '0', '0', '0', '0', '0', '0', '45', '0', '38.25', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-17 02:50:15'),
('0e2f032d-e379-415a-80a8-bb547c10205c', 'a9fb1153-b5e3-4f6f-b361-b7eadb5894d2', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-16 10:49:43'),
('189acbd3-f3aa-49cb-87fa-fce8c4eea30c', '4c8ae310-c474-41d1-881c-137185cceee6', '1', '1', '1', '1', '0', '1', '0', '0', '12', '9', '9', '0', '0.63', '12.63', '0', '0', '0', '0', '0', '0', '0', '0', '6.315', '0', '5.36775', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-21 09:14:06'),
('2a324451-913b-4f8c-8aab-05555bf9a3b0', '29330cad-2159-4a64-be1e-0f964f17b5ce', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-17 02:48:51'),
('3554f34e-1f53-44ed-92cb-87b2e3489f41', '316ac410-0e6f-4336-85f1-fcbcb7db1e55', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('3cbfad4a-4d9a-4315-9561-fe7e2b0b56c5', '4b06b6e4-ce63-435e-9e79-28e56123fa31', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('3f32c00b-cfcc-443c-83e0-996c7856c94e', '316ac410-0e6f-4336-85f1-fcbcb7db1e55', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-16 10:49:43'),
('453a7e86-883a-4e59-a32c-1f5d90e9adc1', '8b4591d7-205a-43ca-b916-cf33cd5adeb5', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('4ba0a4e1-e3a7-4280-a8ae-f7af62af2131', '7e008e4f-bdb9-46b0-8878-3f2db9d8f908', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('4ee63f49-2ae8-4d3f-ac3e-47abcad87581', '4b06b6e4-ce63-435e-9e79-28e56123fa31', '0', '0', '0', '0', '60', '0', '0', '0', '30', '0', '0', '0', '0', '90', '0', '0', '0', '0', '0', '0', '0', '0', '45', '0', '38.25', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-17 02:51:08'),
('503e8c6c-e03b-4937-bc27-643995f525bd', 'c34b39ef-83d9-4fb4-862a-b224756ef209', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-16 10:49:43'),
('63ebafd9-7f81-489c-abef-b1e6a2ff35bd', '29b22fbe-f790-4eea-b193-22ab42567e7e', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('7d9214e1-c438-47bd-8649-6e61c415a990', '1e27fa32-a18d-44a7-b674-3fa7a4b0cad1', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('83c66823-ade8-4229-841f-6a71a6148055', 'c34b39ef-83d9-4fb4-862a-b224756ef209', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('8c00059c-7645-4e12-bafc-cdda627c458e', '8b4591d7-205a-43ca-b916-cf33cd5adeb5', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-17 02:48:59'),
('a97b8974-e4b5-4443-8545-5bcd8a8e565d', '29330cad-2159-4a64-be1e-0f964f17b5ce', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1', '2025', '-', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('f5db1b26-1679-4bc5-8e11-f345ee52b770', '1e27fa32-a18d-44a7-b674-3fa7a4b0cad1', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-16 10:49:43'),
('faf9fca1-acc8-4417-8d92-11bdc7ac5a1e', '7e008e4f-bdb9-46b0-8878-3f2db9d8f908', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '3', '2025', '-', '2025-04-16 10:49:43', '2025-04-16 10:49:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_periodes`
--

CREATE TABLE `model_periodes` (
  `id` char(36) NOT NULL,
  `tahun` varchar(255) NOT NULL,
  `bulan` varchar(255) NOT NULL,
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_periodes`
--

INSERT INTO `model_periodes` (`id`, `tahun`, `bulan`, `mulai`, `selesai`, `status`, `created_at`, `updated_at`) VALUES
('9d8f43ce-c3f1-4abc-9661-ee6a319b40f9', '2025', '3', '2025-04-17', '2025-04-30', '0', '2025-04-16 10:49:43', '2025-04-17 10:08:46'),
('afac982b-6ff7-4075-8d87-e94b695eec4a', '2025', '1', '2025-04-15', '2025-04-23', '1', '2025-04-17 10:11:41', '2025-04-17 10:11:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_peserta_periodes`
--

CREATE TABLE `model_peserta_periodes` (
  `id` char(36) NOT NULL,
  `id_periode` varchar(255) NOT NULL,
  `id_kepala` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `model_peserta_periodes`
--

INSERT INTO `model_peserta_periodes` (`id`, `id_periode`, `id_kepala`, `status`, `created_at`, `updated_at`) VALUES
('32debcff-f6e2-469d-b606-360298fc793d', '9d8f43ce-c3f1-4abc-9661-ee6a319b40f9', '2a7c78d1-97c8-4c91-b0f4-c83c1ea4b8e6', '0', '2025-04-16 10:49:43', '2025-04-17 10:08:46'),
('3d79384e-b7aa-4339-989c-8bb995461124', 'afac982b-6ff7-4075-8d87-e94b695eec4a', '28d851ce-b1dc-468f-b4f9-3d377175c75b', '1', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('958be4b2-f081-435c-9d0b-e81b0a8f255b', '9d8f43ce-c3f1-4abc-9661-ee6a319b40f9', '28d851ce-b1dc-468f-b4f9-3d377175c75b', '0', '2025-04-16 10:49:43', '2025-04-17 10:08:46'),
('999e26fa-546e-44db-9a6b-e6daf16c0a88', 'afac982b-6ff7-4075-8d87-e94b695eec4a', '6300b672-c230-4f77-93be-61cd27bee8a0', '1', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('a5405029-aa8b-4d44-9382-ffd328bafd9c', '9d8f43ce-c3f1-4abc-9661-ee6a319b40f9', '5352b8a2-9749-426e-979b-4855cf146b2c', '0', '2025-04-16 10:49:43', '2025-04-17 10:08:46'),
('bcf8ad4f-bfa7-40fa-bc01-e79d5c0c9e94', 'afac982b-6ff7-4075-8d87-e94b695eec4a', '2a7c78d1-97c8-4c91-b0f4-c83c1ea4b8e6', '1', '2025-04-17 10:11:41', '2025-04-17 10:11:41'),
('ef762c66-a32c-477e-aa09-51c37e72cc4d', '9d8f43ce-c3f1-4abc-9661-ee6a319b40f9', '6300b672-c230-4f77-93be-61cd27bee8a0', '0', '2025-04-16 10:49:43', '2025-04-17 10:08:46'),
('f30bfb89-0df5-456d-9709-8acc406fdd0a', 'afac982b-6ff7-4075-8d87-e94b695eec4a', '5352b8a2-9749-426e-979b-4855cf146b2c', '1', '2025-04-17 10:11:41', '2025-04-17 10:11:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` char(36) NOT NULL,
  `name_user` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `devisi` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name_user`, `nip`, `email`, `password`, `devisi`, `jabatan`, `status`, `created_at`, `updated_at`) VALUES
('183d7655-b7de-4786-b17f-794d7aa124a3', 'Administrator', '123', 'admin', 'admin', 'd0c39d02-3cfe-4f40-91e6-1532c912d3be', '2', '1', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('28d851ce-b1dc-468f-b4f9-3d377175c75b', 'Kepala ALL', '1234', 'kepala4', 'kepala4', 'd0c39d02-3cfe-4f40-91e6-1532c912d3be', '1', '1', '2025-03-05 10:24:41', '2025-03-05 14:40:27'),
('2a7c78d1-97c8-4c91-b0f4-c83c1ea4b8e6', 'Kepala SPRAYER', '1231', 'kepala1', 'kepala1', '2e2164be-508c-4973-9fbb-4414d23e3e5c', '1', '1', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('5352b8a2-9749-426e-979b-4855cf146b2c', 'Kepala BOTOL', '1232', 'kepala2', 'kepala2', '391f935e-23aa-413d-835b-fcac6cdda3b2', '1', '1', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('6300b672-c230-4f77-93be-61cd27bee8a0', 'Kepala MULSA', '1233', 'kepala3', 'kepala3', '73207941-6e4a-4a59-9d0c-444137de8ec0', '1', '1', '2025-03-05 10:24:41', '2025-03-05 10:24:41'),
('bf6ae525-18a6-442f-9902-0490359a2bd6', 'Super Admin', '321', 'super', 'super', 'd0c39d02-3cfe-4f40-91e6-1532c912d3be', '5', '1', '2025-03-05 10:24:41', '2025-03-05 10:24:41');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_bobot_per_levels`
--
ALTER TABLE `model_bobot_per_levels`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_devisis`
--
ALTER TABLE `model_devisis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_karyawans`
--
ALTER TABLE `model_karyawans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_penilaians`
--
ALTER TABLE `model_penilaians`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_periodes`
--
ALTER TABLE `model_periodes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_peserta_periodes`
--
ALTER TABLE `model_peserta_periodes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
