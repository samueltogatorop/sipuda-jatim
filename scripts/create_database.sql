-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Okt 2025 pada 05.51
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
-- Database: `create_database`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `document_templates`
--

CREATE TABLE `document_templates` (
  `id` int(11) NOT NULL,
  `kib_type` enum('B','C & D','E','F','Persediaan') NOT NULL,
  `sub_type` enum('kendaraan','selain_kendaraan','') DEFAULT '',
  `document_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `document_templates`
--

INSERT INTO `document_templates` (`id`, `kib_type`, `sub_type`, `document_name`, `description`, `file_path`, `file_size`, `uploaded_by`, `status`, `created_at`, `updated_at`) VALUES
(58, 'B', 'kendaraan', 'Lampiran Daftar Barang', '', '../templates/template_1758515720_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 04:35:20', '2025-09-22 04:35:20'),
(59, 'B', 'selain_kendaraan', 'Lampiran Daftar Barang', '', '../templates/template_1758515818_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 04:36:58', '2025-09-22 04:36:58'),
(60, '', '', 'Lampiran Daftar Barang', '', '../templates/template_1758515844_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 04:37:24', '2025-09-22 04:37:24'),
(61, 'E', '', 'Lampiran Daftar Barang', '', '../templates/template_1758515855_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 04:37:35', '2025-09-22 04:37:35'),
(62, 'F', '', 'Lampiran Daftar Barang', '', '../templates/template_1758515865_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 04:37:45', '2025-09-22 04:37:45'),
(63, 'C & D', '', 'Lampiran Daftar Barang', '', '../templates/template_1758526677_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 07:37:57', '2025-09-22 07:37:57'),
(64, 'Persediaan', '', 'Lampiran Daftar Barang', '', '../templates/template_1758527433_Lampiran_Daftar_Barang.xlsx', 72093, 1, 'aktif', '2025-09-22 07:50:33', '2025-09-22 07:50:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_usulan`
--

CREATE TABLE `dokumen_usulan` (
  `id` int(11) NOT NULL,
  `usulan_id` int(11) NOT NULL,
  `nama_dokumen` varchar(200) NOT NULL,
  `jenis_dokumen` enum('ba_pengecekan','lampiran_barang','dokumentasi','dok_pendukung','surat_pernyataan','stnk','bpkb','ba_kematian','penaksiran_dishub','pemeriksaan_alat_besar','pemeriksaan_kominfo') NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `status_validasi` enum('belum_divalidasi','sesuai','tidak_sesuai') DEFAULT 'belum_divalidasi',
  `catatan_validasi` text DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen_usulan`
--

INSERT INTO `dokumen_usulan` (`id`, `usulan_id`, `nama_dokumen`, `jenis_dokumen`, `file_path`, `file_size`, `status_validasi`, `catatan_validasi`, `uploaded_at`) VALUES
(199, 55, 'Berita Acara Pengecekan BMD', 'ba_pengecekan', 'uploads/1759734329_surat_persetujuan_USL_007_2025.pdf', NULL, 'tidak_sesuai', 'Sesuaikan Template SIMAS', '2025-10-06 07:05:29'),
(200, 55, 'Lampiran Daftar Barang', 'lampiran_barang', 'uploads/1759734329_1759729267_b8dfb5e1_SKPD 2025 (1).xlsx', NULL, 'sesuai', '', '2025-10-06 07:05:29'),
(201, 55, 'Dokumentasi Fisik', 'dokumentasi', 'uploads/1759734329_1759732324_e421480c_ChatGPT Image 2 Okt 2025, 15.11.11.png', NULL, 'tidak_sesuai', '', '2025-10-06 07:05:29'),
(202, 56, 'Berita Acara Pengecekan BMD', 'ba_pengecekan', 'uploads/1759734514_surat_persetujuan_USL_007_2025.pdf', NULL, 'tidak_sesuai', 'Sesuaikan Template SIMAS', '2025-10-06 07:08:34'),
(203, 56, 'Lampiran Daftar Barang', 'lampiran_barang', 'uploads/1759734514_1759729267_b8dfb5e1_SKPD 2025.xlsx', NULL, 'tidak_sesuai', '', '2025-10-06 07:08:34'),
(204, 56, 'Dokumentasi Fisik', 'dokumentasi', 'uploads/1759734515_1759732324_e421480c_ChatGPT Image 2 Okt 2025, 15.11.11.png', NULL, 'sesuai', '', '2025-10-06 07:08:35'),
(205, 56, 'Dokumen Pendukung', 'dok_pendukung', 'uploads/1759734515_Fungsi dan Prosedur.docx', NULL, 'tidak_sesuai', '', '2025-10-06 07:08:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_aset`
--

CREATE TABLE `jenis_aset` (
  `id` int(11) NOT NULL,
  `kode_jenis` varchar(10) NOT NULL,
  `nama_jenis` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenis_aset`
--

INSERT INTO `jenis_aset` (`id`, `kode_jenis`, `nama_jenis`, `deskripsi`, `status`) VALUES
(1, 'B', 'KIB B Peralatan & Mesin', 'Kendaraan Bermotor & Selain Kendaraan Bermotor', 'aktif'),
(2, 'C & D', 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi', 'Bangunan, Jalan, Jembatan dan Irigasi', 'aktif'),
(3, 'E', 'KIB E Hewan Ternak Mati', 'Hewan ternak yang telah mati', 'aktif'),
(4, 'F', 'KIB F KDP & ATB', 'Konstruksi Dalam Pengerjaan dan Aset Tetap Lainnya', 'aktif'),
(5, 'Persediaan', 'Persediaan', 'Obat-obatan dan barang medis yang dapat habis pakai dan kedaluwarsa', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aktivitas` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aktivitas`, `deskripsi`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'Login', 'Superadmin berhasil login ke sistem', '192.168.1.100', NULL, '2025-08-20 04:09:34'),
(2, 2, 'Login', 'Admin berhasil login ke sistem', '192.168.1.101', NULL, '2025-08-20 04:09:34'),
(3, 1, 'Tambah SKPD', 'Menambahkan data SKPD baru: Dinas Sosial', '192.168.1.100', NULL, '2025-08-20 04:09:34'),
(4, 2, 'Verifikasi Usulan', 'Memverifikasi usulan penghapusan USL/002/2024', '192.168.1.101', NULL, '2025-08-20 04:09:34'),
(5, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 15 dengan status: diterima', NULL, NULL, '2025-09-02 03:20:19'),
(6, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 28 dengan status: diterima', NULL, NULL, '2025-09-02 03:21:44'),
(7, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 28 dengan status: diterima', NULL, NULL, '2025-09-02 03:22:17'),
(8, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 27 dengan status: diterima', NULL, NULL, '2025-09-02 04:40:11'),
(9, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 16 dengan status: diterima', NULL, NULL, '2025-09-02 05:07:38'),
(10, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 16 dengan status: diterima', NULL, NULL, '2025-09-08 02:16:40'),
(11, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 24 dengan status: diterima', NULL, NULL, '2025-09-08 02:16:59'),
(12, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 26 dengan status: diterima', NULL, NULL, '2025-09-08 02:17:14'),
(13, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 41 dengan status: diterima', NULL, NULL, '2025-09-17 02:34:19'),
(14, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 46 dengan status: revisi', NULL, NULL, '2025-09-22 04:38:39'),
(15, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 46 dengan status: revisi', NULL, NULL, '2025-09-22 04:39:16'),
(16, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 45 dengan status: diterima', NULL, NULL, '2025-09-22 04:40:20'),
(17, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 44 dengan status: diterima', NULL, NULL, '2025-09-22 04:40:50'),
(18, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 42 dengan status: diterima', NULL, NULL, '2025-09-22 04:44:09'),
(19, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 42 dengan status: diterima', NULL, NULL, '2025-09-22 04:46:26'),
(20, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 45 dengan status: revisi', NULL, NULL, '2025-09-24 01:32:17'),
(21, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 45 dengan status: revisi', NULL, NULL, '2025-09-24 04:46:22'),
(22, 4, 'Upload Dokumen Revisi', 'Upload dokumen revisi untuk usulan ID: 45', NULL, NULL, '2025-09-24 07:58:27'),
(23, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 46 dengan status: sedang_proses_validasi', NULL, NULL, '2025-09-24 08:02:58'),
(24, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 42 dengan status: revisi', NULL, NULL, '2025-09-24 08:10:43'),
(25, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 42 dengan status: sedang_proses_validasi', NULL, NULL, '2025-09-24 08:16:08'),
(26, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 46 dengan status: revisi', NULL, NULL, '2025-09-24 08:16:45'),
(27, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 42 dengan status: revisi', NULL, NULL, '2025-09-24 08:18:42'),
(28, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 47 dengan status: revisi', NULL, NULL, '2025-10-05 17:21:25'),
(29, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 48 dengan status: sedang_proses_validasi', NULL, NULL, '2025-10-05 17:22:24'),
(30, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 48 dengan status: revisi', NULL, NULL, '2025-10-05 17:23:08'),
(31, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 47 dengan status: revisi', NULL, NULL, '2025-10-05 17:24:36'),
(32, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 49 dengan status: revisi', NULL, NULL, '2025-10-05 17:49:28'),
(33, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 48 dengan status: revisi', NULL, NULL, '2025-10-06 03:09:14'),
(34, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 47 dengan status: revisi', NULL, NULL, '2025-10-06 03:09:44'),
(35, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 50 dengan status: revisi', NULL, NULL, '2025-10-06 03:41:45'),
(36, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 51 dengan status: revisi', NULL, NULL, '2025-10-06 03:42:58'),
(37, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 52 dengan status: sedang_proses_validasi', NULL, NULL, '2025-10-06 03:43:25'),
(38, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 52 dengan status: revisi', NULL, NULL, '2025-10-06 03:43:39'),
(39, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 53 dengan status: sedang_proses_validasi', NULL, NULL, '2025-10-06 03:44:19'),
(40, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 53 dengan status: revisi', NULL, NULL, '2025-10-06 03:46:01'),
(41, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 53 dengan status: revisi', NULL, NULL, '2025-10-06 04:46:36'),
(42, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 50 dengan status: revisi', NULL, NULL, '2025-10-06 04:46:59'),
(43, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 51 dengan status: revisi', NULL, NULL, '2025-10-06 04:47:08'),
(44, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 52 dengan status: revisi', NULL, NULL, '2025-10-06 04:47:19'),
(45, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 47 dengan status: revisi', NULL, NULL, '2025-10-06 04:47:37'),
(46, 4, 'Upload Dokumen Revisi', 'Upload dokumen revisi untuk usulan ID: 47 - Status diubah ke \'Sedang Proses Validasi\'', NULL, NULL, '2025-10-06 05:41:07'),
(47, 1, 'Usulan Kembali ke Validasi', 'Usulan ID: 47 telah direvisi dan dikembalikan ke proses validasi oleh user ID: 4', NULL, NULL, '2025-10-06 05:41:07'),
(48, 4, 'Upload Dokumen Revisi', 'Upload dokumen revisi untuk usulan ID: 53 - Status diubah ke \'Sedang Proses Validasi\'', NULL, NULL, '2025-10-06 06:32:06'),
(49, 1, 'Usulan Kembali ke Validasi', 'Usulan ID: 53 telah direvisi dan dikembalikan ke proses validasi oleh user ID: 4', NULL, NULL, '2025-10-06 06:32:06'),
(50, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 53 dengan status: diterima', NULL, NULL, '2025-10-06 06:34:03'),
(51, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 55 dengan status: revisi', NULL, NULL, '2025-10-06 07:06:21'),
(52, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 56 dengan status: revisi', NULL, NULL, '2025-10-06 07:09:53'),
(53, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 56 dengan status: diterima', NULL, NULL, '2025-10-06 16:17:55'),
(54, 2, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 55 dengan status: diterima', NULL, NULL, '2025-10-06 17:39:06'),
(55, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 55 dengan status: revisi', NULL, NULL, '2025-10-07 01:50:18'),
(56, 1, 'Verifikasi Usulan', 'Admin memverifikasi usulan ID: 56 dengan status: revisi', NULL, NULL, '2025-10-07 01:50:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tipe` enum('info','peringatan','penting') DEFAULT 'info',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tipe`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Panduan Penggunaan Sistem SIPUDA', 'Silakan pelajari panduan penggunaan sistem SIPUDA JATIM sebelum melakukan input data usulan penghapusan aset.', 'info', 'aktif', 1, '2025-08-20 04:09:34', '2025-08-20 04:09:34'),
(2, 'Batas Waktu Usulan Penghapusan Q1 2024', 'Batas waktu pengajuan usulan penghapusan aset untuk kuartal 1 tahun 2024 adalah tanggal 31 Maret 2024.', 'peringatan', 'aktif', 1, '2025-08-20 04:09:34', '2025-08-20 04:09:34'),
(3, 'Pemeliharaan Sistem Terjadwal', 'Sistem akan mengalami pemeliharaan pada hari Minggu, 28 Januari 2024 pukul 02.00 - 06.00 WIB.', 'penting', 'aktif', 1, '2025-08-20 04:09:34', '2025-08-20 04:09:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `skpd`
--

CREATE TABLE `skpd` (
  `id` int(11) NOT NULL,
  `kode_skpd` varchar(20) NOT NULL,
  `nama_skpd` varchar(200) NOT NULL,
  `jenis_skpd` enum('sekretariat/badan/biro','dinas','instansi_pelayanan') NOT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `skpd`
--

INSERT INTO `skpd` (`id`, `kode_skpd`, `nama_skpd`, `jenis_skpd`, `alamat`, `status`, `created_at`) VALUES
(1, '0101-030401', 'Sekretariat DPRD', 'sekretariat/badan/biro', 'Jl. Indrapura No.1, Krembangan Sel., Kec. Krembangan, Surabaya, Jawa Timur 60175', 'aktif', '2025-08-21 07:21:34'),
(2, '0301-031401', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan I Madiun', 'sekretariat/badan/biro', 'Jl. Pahlawan No.31, Madiun Lor, Kec. Manguharjo, Kota Madiun, Jawa Timur 63122', 'aktif', '2025-08-21 08:21:30'),
(3, '0302-031402', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan II Bojonegoro', 'sekretariat/badan/biro', 'Jl. Pahlawan No.5, Kepatihan, Kec. Bojonegoro, Kabupaten Bojonegoro, Jawa Timur 62111', 'aktif', '2025-08-21 08:23:09'),
(4, '0303-031403', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan III Malang', 'sekretariat/badan/biro', 'Jl. Simpang Ijen No.2, Oro-oro Dowo, Kec. Klojen, Kota Malang, Jawa Timur 65119', 'aktif', '2025-08-21 08:24:34'),
(5, '0304-031404', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan IV Pamekasan', 'sekretariat/badan/biro', 'Jalan Slamet Riyadi No.1, Rw. 08, Barurambat Kota, Kec. Pamekasan, Kabupaten Pamekasan, Jawa Timur 69313', 'aktif', '2025-08-21 08:25:53'),
(6, '0305-031405', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan V Jember', 'sekretariat/badan/biro', 'Jl. Kalimantan Tegalgubot No.42, Krajan Timur, Sumbersari, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68121', 'aktif', '2025-08-25 10:27:56'),
(7, '0401-030309', 'Biro Umum', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110A, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60174', 'aktif', '2025-08-25 10:27:56'),
(8, '0405-030304', 'Biro Hukum', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60174', 'aktif', '2025-08-25 10:27:56'),
(9, '0407-030307', 'Biro Administrasi Pembangunan', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60175', 'aktif', '2025-08-25 10:27:56'),
(10, '0408-030303', 'Biro Kesejahteraan Rakyat', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60176', 'aktif', '2025-08-25 10:27:56'),
(11, '0409-030305', 'Biro Perekonomian', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60174', 'aktif', '2025-08-25 10:27:56'),
(12, '0410-030302', 'Biro Pemerintahan dan Otonomi Daerah', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60175', 'aktif', '2025-08-25 10:27:56'),
(13, '0411-030310', 'Biro Administrasi Pimpinan', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60176', 'aktif', '2025-08-25 10:27:56'),
(14, '0412-030308', 'Biro Organisasi', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110 Lt. 4, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60174', 'aktif', '2025-08-25 10:27:56'),
(15, '0413-030306', 'Biro Pengadaan Barang dan Jasa', 'sekretariat/badan/biro', 'Jl. Pahlawan No.110 Lt. 3 dan Lt. 6, Krembangan Sel., Kec. Krembangan, Surabaya, Jawa Timur 60175', 'aktif', '2025-08-25 10:27:56'),
(16, '0501-010301', 'Dinas Pekerjaan Umum Bina Marga', 'dinas', 'Jl. Gayung Kebonsari No.567, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:27:56'),
(17, '0502-010303', 'Dinas Perumahan Rakyat, Kawasan Permukiman dan Cipta Karya', 'dinas', 'Jl. Gayung Kebonsari No.59, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:27:56'),
(18, '0503-010302', 'Dinas Pekerjaan Umum Sumber Daya Air', 'dinas', 'Jl. Gayung Kebonsari No.59, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:27:56'),
(19, '0601-011501', 'Dinas Perhubungan', 'dinas', 'Frontage Road Jl. Ahmad Yani No.268, Menanggal, Kec. Gayungan, Surabaya, Jawa Timur 60234', 'aktif', '2025-08-25 10:27:56'),
(20, '0701-010201', 'Dinas Kesehatan', 'dinas', 'Jl. Jemur Handayani No.1, Ketintang, Kec. Gayungan, Surabaya, Jawa Timur 60131', 'aktif', '2025-08-25 10:27:56'),
(21, '0702-010203', 'Rumah Sakit Umum Dr. Saiful Anwar Malang', 'instansi_pelayanan', 'Jl. Jaksa Agung Suprapto No.2, Klojen, Kec. Klojen, Kota Malang, Jawa Timur 65112', 'aktif', '2025-08-25 10:27:56'),
(22, '0703-010204', 'Rumah Sakit Umum Dr. Soedomo Madiun', 'instansi_pelayanan', 'Jl. Dr. Soetomo No.39, Kartoharjo, Kec. Kartoharjo, Kota Madiun, Jawa Timur 65117', 'aktif', '2025-08-25 10:27:56'),
(23, '0704-010205', 'Rumah Sakit Umum Haji Surabaya', 'instansi_pelayanan', 'Jl. Manyar Kertoadi, Klampis Ngasem, Kec. Sukolilo, Surabaya, Jawa Timur 60116', 'aktif', '2025-08-25 10:27:56'),
(24, '0705-010202', 'Rumah Sakit Umum Dr. Soetomo Surabaya', 'instansi_pelayanan', 'Jl. Prof. DR. Moestopo No.6-8, Airlangga, Kec. Gubeng, Surabaya, Jawa Timur 60286', 'aktif', '2025-08-25 10:27:56'),
(25, '0706-010206', 'Rumah Sakit Jiwa Menur Surabaya', 'instansi_pelayanan', 'Jl. Raya Menur No.120, Kertajaya, Kec. Gubeng, Surabaya, Jawa Timur 60282', 'aktif', '2025-08-25 10:27:56'),
(26, '0707-010210', 'Rumah Sakit Umum Daha Husada Kediri', 'instansi_pelayanan', 'Jl. Veteran No.48, Mojoroto, Kec. Mojoroto, Kota Kediri, Jawa Timur 64112', 'aktif', '2025-08-25 10:43:52'),
(27, '0708-010211', 'Rumah Sakit Umum Sumberglagah Mojokerto', 'instansi_pelayanan', 'Dusun Sumberglagah Pacet, Ngasem, Tanjunkengono, Kec. Pacet, Kabupaten Mojokerto, Jawa Timur 61374', 'aktif', '2025-08-25 10:43:52'),
(28, '0709-010209', 'Rumah Sakit Umum Dungus Madiun', 'instansi_pelayanan', 'Jl. Raya Dungus, Ngebrah, Kec. Wungu, Kabupaten Madiun, Jawa Timur 63181', 'aktif', '2025-08-25 10:43:52'),
(29, '0710-010207', 'Rumah Sakit Umum Karsa Husada Batu', 'instansi_pelayanan', 'Jl. Ahmad Yani No.11-13, Ngaglik, Kec. Batu, Kota Batu, Jawa Timur 65311', 'aktif', '2025-08-25 10:43:52'),
(30, '0711-010208', 'Rumah Sakit Paru Jember', 'instansi_pelayanan', 'Jl. Nusa Indah No.28, Krajan, Jemberlor, Kec. Patrang, Kabupaten Jember, Jawa Timur 68118', 'aktif', '2025-08-25 10:43:52'),
(31, '0712-010213', 'Rumah Sakit Umum Husada Prima Surabaya', 'instansi_pelayanan', 'Jl. Karang Tembok No.39, Pegirian, Kec. Semampir, Surabaya, Jawa Timur 60153', 'aktif', '2025-08-25 10:43:52'),
(32, '0713-010214', 'Rumah Sakit Umum Mohammad Noer Pamekasan', 'instansi_pelayanan', 'Jl. Bonorogo No.17, Taman, Lawangan Daya, Kec. Pademawu, Kabupaten Pamekasan, Jawa Timur 69323', 'aktif', '2025-08-25 10:43:52'),
(33, '0714-010215', 'Rumah Sakit Paru Mangunharjo Madiun', 'instansi_pelayanan', 'Jl. Yos Sudarso No.108-112, Madiun Lor, Kec. Manguharjo, Kota Madiun, Jawa Timur 63122', 'aktif', '2025-08-25 10:43:52'),
(34, '0715-010212', 'Rumah Sakit Mata Masyarakat Jawa Timur', 'instansi_pelayanan', 'Jl. Ketintang Baru Sel. I No.1, Ketintang, Kec. Gayungan, Surabaya, Jawa Timur 60232', 'aktif', '2025-08-25 10:43:52'),
(35, '0718-010216', 'Pelatihan Kesehatan Masyarakat Murnajati', 'instansi_pelayanan', 'Jl. Argo Tunggal No.1, Krajan, Ketindan, Kec. Lawang, Kabupaten Malang, Jawa Timur 65214', 'aktif', '2025-08-25 10:43:52'),
(36, '0801-010101', 'Dinas Pendidikan', 'dinas', 'Jl. Genteng Kali No.33, Genteng, Kec. Genteng, Surabaya, Jawa Timur 60275', 'aktif', '2025-08-25 10:43:52'),
(37, '0802-011901', 'Dinas Kepemudaan dan Olahraga', 'dinas', 'Jl. Kayoon No.56, Embong Kalasin, Kec. Genteng, Surabaya, Jawa Timur 60271', 'aktif', '2025-08-25 10:43:52'),
(38, '0901-010601', 'Dinas Sosial', 'dinas', 'Jl. Gayung Kebonsari No.56b, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:43:52'),
(39, '0902-011301', 'Dinas Pemberdayaan Masyarakat dan Desa', 'dinas', 'Jl. Ahmad Yani No.152C, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:43:52'),
(40, '0903-010801', 'Dinas Pemberdayaan Perempuan, Perlindungan Anak, dan Kependudukan', 'dinas', 'Jl. Jagir Wonokromo No.358, Sidosermo, Kec. Wonocolo, Surabaya, Jawa Timur 60244', 'aktif', '2025-08-25 10:43:52'),
(41, '1001-010701', 'Dinas Tenaga Kerja dan Transmigrasi', 'dinas', 'Jl. Dukuh Menanggal Sel. No.124-126, Dukuh Menanggal, Kec. Gayungan, Surabaya, Jawa Timur 60234', 'aktif', '2025-08-25 10:43:52'),
(42, '1101-010901', 'Dinas Pertanian dan Ketahanan Pangan', 'dinas', 'Jl. Ahmad Yani No.152, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:43:52'),
(43, '1102-020301', 'Dinas Perkebunan', 'dinas', 'Jl. Gayung Kebonsari No.171, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:43:52'),
(44, '1103-020401', 'Dinas Kehutanan', 'dinas', 'Jl. Raya By pass Juanda No.5, Manyar, Sedati Agung, Kec. Sedati, Kabupaten Sidoarjo, Jawa Timur 61253', 'aktif', '2025-08-25 10:43:52'),
(45, '1104-020101', 'Dinas Kelautan dan Perikanan', 'dinas', 'Jl. Ahmad Yani No.152-B, RW.02, Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 10:43:52'),
(46, '1105-020302', 'Dinas Peternakan', 'dinas', 'Jl. Ahmad Yani No.202, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 09:01:54'),
(47, '1201-020701', 'Dinas Perindustrian dan Perdagangan', 'dinas', 'Jl. Siwalankerto Utara II No.42, Siwalankerto, Kec. Wonocolo, Surabaya, Jawa Timur 60236', 'aktif', '2025-08-25 09:01:54'),
(48, '1202-011701', 'Dinas Koperasi, Usaha Kecil dan Menengah', 'dinas', 'Jl. Tunjungan No.1-3, Genteng, Kec. Genteng, Surabaya, Jawa Timur 60275', 'aktif', '2025-08-25 09:01:54'),
(49, '1203-020501', 'Dinas Energi dan Sumber Daya Mineral', 'dinas', 'Jl. Tidar No.123, Petemon, Kec. Sawahan, Surabaya, Jawa Timur 60252', 'aktif', '2025-08-25 09:01:54'),
(50, '1204-011801', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'dinas', 'Jl. Pahlawan No.116, Krembangan Sel., Kec. Krembangan, Surabaya, Jawa Timur 60175', 'aktif', '2025-08-25 09:01:54'),
(51, '1301-030701', 'Badan Pendapatan Daerah', 'sekretariat/badan/biro', 'Jl. Manyar Kertoarjo No.1, Manyar Sabrangan, Kec. Mulyorejo, Surabaya, Jawa Timur 60116', 'aktif', '2025-08-25 09:01:54'),
(52, '1302-030702', 'Badan Pengelola Keuangan dan Aset Daerah', 'sekretariat/badan/biro', 'Jl. Johar No.19-21, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60174', 'aktif', '2025-08-25 09:01:54'),
(53, '1401-030501', 'Inspektorat', 'instansi_pelayanan', 'Jl. Raya Bandara Juanda No.8, Dusun Pager, Sawotratap, Kec. Gedangan, Kabupaten Sidoarjo, Jawa Timur 61254', 'aktif', '2025-08-25 09:01:54'),
(54, '1501-030601', 'Badan Perencanaan Pembangunan Daerah', 'sekretariat/badan/biro', 'Jl. Pahlawan No.102-108, Alun-alun Contong, Kec. Bubutan, Surabaya, Jawa Timur 60174', 'aktif', '2025-08-25 09:01:54'),
(55, '1502-031001', 'Badan Penelitian dan Pengembangan', 'sekretariat/badan/biro', 'Jl. Gayung Kebonsari No.56, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 09:01:54'),
(56, '1601-011101', 'Dinas Lingkungan Hidup', 'dinas', 'Jl. Wisata Menanggal No.38, Dukuh Menanggal, Kec. Gayungan, Surabaya, Jawa Timur 60294', 'aktif', '2025-08-25 09:01:54'),
(57, '1701-012201', 'Dinas Kebudayaan dan Pariwisata', 'dinas', 'Jl. Wisata Menanggal, Dukuh Menanggal, Kec. Gayungan, Surabaya, Jawa Timur 60294', 'aktif', '2025-08-25 09:01:54'),
(58, '1801-031201', 'Badan Kesatuan Bangsa dan Politik', 'sekretariat/badan/biro', 'Jl. Putat Indah Kelurahan No.1, Putat Gede, Kec. Sukomanunggal, Surabaya, Jawa Timur 60189', 'aktif', '2025-08-25 09:01:54'),
(59, '1802-010501', 'Satuan Polisi Pamong Praja', 'instansi_pelayanan', 'Jl. Jagir Wonokromo No.352, Sidosermo, Kec. Wonocolo, Surabaya, Jawa Timur 60244', 'aktif', '2025-08-25 09:01:54'),
(60, '1803-031301', 'Badan Penanggulangan Bencana Daerah', 'sekretariat/badan/biro', 'Jl. Letjend. S. Parman No.55, Krajan Kulon, Waru, Kec. Waru, Kabupaten Sidoarjo, Jawa Timur 61256', 'aktif', '2025-08-25 09:01:54'),
(61, '1901-030901', 'Badan Pengembangan Sumber Daya Manusia', 'sekretariat/badan/biro', 'Jl. Balongsari Tama, Gadel, Kec. Tandes, Surabaya, Jawa Timur 60186', 'aktif', '2025-08-25 09:01:54'),
(62, '1902-030801', 'Badan Kepegawaian Daerah', 'sekretariat/badan/biro', 'Jl. Jemur Andayani No.1, Siwalankerto, Kec. Wonocolo, Surabaya, Jawa Timur 60237', 'aktif', '2025-08-25 09:01:54'),
(63, '2001-031101', 'Badan Penghubung Daerah', 'sekretariat/badan/biro', 'Jl. Pasuruan No.16-20, RT.12/RW.5, Menteng, Central Jakarta City, Jakarta 10310', 'aktif', '2025-08-25 09:01:54'),
(64, '2101-011601', 'Dinas Komunikasi dan Informatika', 'dinas', 'Jl. Ahmad Yani No.242-244, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235', 'aktif', '2025-08-25 09:01:54'),
(65, '2103-012301', 'Dinas Perpustakaan dan Kearsipan', 'dinas', 'Jl. Menur Pumpungan No.32, Menur Pumpungan, Kec. Sukolilo, Surabaya, Jawa Timur 60118', 'aktif', '2025-08-25 09:01:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','user') NOT NULL DEFAULT 'user',
  `skpd` varchar(100) DEFAULT NULL,
  `status` enum('aktif','nonaktif','active','inactive') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `skpd`, `status`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', 'BPKAD Provinsi Jawa Timur', 'aktif', '2025-08-20 04:09:34', '2025-08-20 04:09:34'),
(2, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'BPKAD Provinsi Jawa Timur', 'aktif', '2025-08-20 04:09:34', '2025-08-20 04:09:34'),
(4, 'Jatim030401', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Sekretariat DPRD', 'aktif', '2025-08-21 07:21:35', '2025-08-21 07:46:07'),
(5, 'Jatim031401', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan I Madiun', 'aktif', '2025-08-21 08:21:30', '2025-08-21 08:21:30'),
(6, 'Jatim031402', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan II Bojonegoro', 'aktif', '2025-08-21 08:23:09', '2025-08-21 08:23:09'),
(7, 'Jatim031403', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan III Malang', 'aktif', '2025-08-21 08:24:34', '2025-08-21 08:24:34'),
(8, 'Jatim031404', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan IV Pamekasan', 'aktif', '2025-08-21 08:25:53', '2025-08-21 08:25:53'),
(9, 'Jatim031405', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Koordinasi Wilayah Pemerintahan dan Pembangunan V Jember', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(10, 'Jatim030309', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Umum', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(11, 'Jatim030304', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Hukum', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(12, 'Jatim030307', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Administrasi Pembangunan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(13, 'Jatim030303', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Kesejahteraan Rakyat', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(14, 'Jatim030305', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Perekonomian', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(15, 'Jatim030302', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Pemerintahan dan Otonomi Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(16, 'Jatim030310', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Administrasi Pimpinan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(17, 'Jatim030308', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Organisasi', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(18, 'Jatim030306', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Biro Pengadaan Barang dan Jasa', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(19, 'Jatim010301', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Pekerjaan Umum Bina Marga', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(20, 'Jatim010303', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Perumahan Rakyat, Kawasan Permukiman dan Cipta Karya', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(21, 'Jatim010302', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Pekerjaan Umum Sumber Daya Air', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(22, 'Jatim011501', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Perhubungan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(23, 'Jatim010201', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Kesehatan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(24, 'Jatim010203', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Dr. Saiful Anwar Malang', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(25, 'Jatim010204', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Dr. Soedomo Madiun', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(26, 'Jatim010205', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Haji Surabaya', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(27, 'Jatim010202', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Dr. Soetomo Surabaya', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(28, 'Jatim010206', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Jiwa Menur Surabaya', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(29, 'Jatim010210', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Daha Husada Kediri', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(30, 'Jatim010211', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Sumberglagah Mojokerto', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(31, 'Jatim010209', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Dungus Madiun', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(32, 'Jatim010207', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Karsa Husada Batu', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(33, 'Jatim010208', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Paru Jember', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(34, 'Jatim010213', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Husada Prima Surabaya', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(35, 'Jatim010214', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Umum Mohammad Noer Pamekasan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(36, 'Jatim010215', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Paru Mangunharjo Madiun', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(37, 'Jatim010212', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Rumah Sakit Mata Masyarakat Jawa Timur', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(38, 'Jatim010216', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Pelatihan Kesehatan Masyarakat Murnajati', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(39, 'Jatim010101', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Pendidikan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(40, 'Jatim011901', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Kepemudaan dan Olahraga', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(41, 'Jatim010601', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Sosial', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(42, 'Jatim011301', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Pemberdayaan Masyarakat dan Desa', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(43, 'Jatim010801', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Pemberdayaan Perempuan, Perlindungan Anak, dan Kependudukan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(44, 'Jatim010701', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Tenaga Kerja dan Transmigrasi', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(45, 'Jatim010901', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Pertanian dan Ketahanan Pangan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(46, 'Jatim020301', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Perkebunan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(47, 'Jatim020401', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Kehutanan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(48, 'Jatim020101', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Kelautan dan Perikanan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(49, 'Jatim020302', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Peternakan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(50, 'Jatim020701', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Perindustrian dan Perdagangan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(51, 'Jatim011701', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Koperasi, Usaha Kecil dan Menengah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(52, 'Jatim020501', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Energi dan Sumber Daya Mineral', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(53, 'Jatim011801', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(54, 'Jatim030701', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Pendapatan Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(55, 'Jatim030702', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Pengelola Keuangan dan Aset Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(56, 'Jatim030501', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Inspektorat', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(57, 'Jatim030601', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Perencanaan Pembangunan Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(58, 'Jatim031001', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Penelitian dan Pengembangan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(59, 'Jatim011101', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Lingkungan Hidup', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(60, 'Jatim012201', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Kebudayaan dan Pariwisata', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(61, 'Jatim031201', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Kesatuan Bangsa dan Politik', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(62, 'Jatim010501', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Satuan Polisi Pamong Praja', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(63, 'Jatim031301', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Penanggulangan Bencana Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(64, 'Jatim030901', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Pengembangan Sumber Daya Manusia', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(65, 'Jatim030801', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Kepegawaian Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(66, 'Jatim031101', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Badan Penghubung Daerah', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(67, 'Jatim011601', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Komunikasi dan Informatika', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00'),
(68, 'Jatim012301', '$2y$10$I5Ng4AFAhCtnWSYITF9Cde2CW23.KlZniP61TxqAV5TD5ZLnJFPiK', 'user', 'Dinas Perpustakaan dan Kearsipan', 'aktif', '2025-08-25 10:48:00', '2025-08-25 10:48:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_active` timestamp NULL DEFAULT NULL,
  `device_info` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `session_type` enum('web','mobile','api') NOT NULL DEFAULT 'web',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `session_token`, `expires_at`, `last_active`, `device_info`, `ip_address`, `user_agent`, `is_active`, `session_type`, `created_at`) VALUES
(1, 1, 'a596a817a5c6b67139066bbcbf685fd643e3826e3fa6a48f066e933ae5b9d322', '2025-09-08 07:15:37', '2025-09-08 07:03:23', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-08 07:03:23'),
(2, 4, '8e81ef47a9da726af0e9e57aaf876d72be04c1399b4f5e6ac86b9a8afc95885a', '2025-09-09 01:28:38', '2025-09-08 07:16:16', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-08 07:16:16'),
(3, 4, 'f59f6aa9b888f40fdea8e27b667f5c614fe2386fd69be8dff3b5673583207142', '2025-09-09 02:52:30', '2025-09-09 01:46:58', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 01:46:58'),
(4, 4, '426f7083144110b9a2bfddd98521d150c05eeb606fa937d0665bf76368f88319', '2025-09-09 03:21:30', '2025-09-09 02:53:11', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 02:53:11'),
(5, 1, 'e654a94185b8c025509e2a6e315413753dc69cca10dde33edf93a795d04e279b', '2025-09-09 04:03:46', '2025-09-09 03:21:37', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 03:21:37'),
(6, 4, '6c5c43418b7427eedb22a24703c5885d2cea3d66c67801389e6c39e56bb126bc', '2025-09-09 04:05:13', '2025-09-09 04:04:08', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 04:04:08'),
(7, 1, '899d29d88b29b9316bf9d2efa3d5f039bc40d2b06f6335ae6af26afd4cfbbbc6', '2025-09-09 04:27:03', '2025-09-09 04:05:21', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 04:05:21'),
(8, 4, '2beda418bb19b426eecc051afe79d12f9ff4b83578f64aa643e7f4a7a8cc8936', '2025-09-09 04:35:25', '2025-09-09 04:27:12', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 04:27:12'),
(9, 1, '39dfb0b6e5432f2aa415728a40b3a92d0825b7d26bd76559f1f470bb43813bd4', '2025-09-09 04:40:46', '2025-09-09 04:35:37', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 04:35:37'),
(10, 4, 'ce07ec8e409ea573938784b45f6f79a1183ea338c67377602360bf260e35a570', '2025-09-09 04:59:56', '2025-09-09 04:40:51', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 04:40:51'),
(11, 1, '9d90233927fcb5eccceb0cb194e4b6c93179df942a233fe412c038696e785603', '2025-09-09 19:26:58', '2025-09-09 05:00:01', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 05:00:01'),
(12, 4, 'b9cabeb9e52c990e0c6f65907adc9ebf9a1102f442950956877d1e8aaa8d1cd1', '2025-09-09 20:20:22', '2025-09-09 19:27:02', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 19:27:02'),
(13, 1, 'df2ea96d04ae932bc129f37ae42e0a2714357b8f38fc450e68c2bbf16c977b1f', '2025-09-09 20:25:11', '2025-09-09 20:20:28', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 20:20:28'),
(14, 1, '9704fa2146905787ffe71a296d2ce21526b4c101dbe39928eaed6a68d2bba769', '2025-09-09 20:45:48', '2025-09-09 20:25:14', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 20:25:14'),
(15, 2, 'db34fbdaf353f2a8942f96e13216664dba4469bd7740a3366af64e3904a8a790', '2025-09-09 20:46:30', '2025-09-09 20:45:52', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 20:45:52'),
(16, 1, '14d4549c300a052273b5654e6415361f741c2777051e8160b8537f0f2f777f0e', '2025-09-10 02:07:39', '2025-09-09 20:46:34', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-09 20:46:34'),
(17, 4, '7334750d2343d98dea6da56332f77b8de5ac34255f22b691051a22409c9c3491', '2025-09-15 02:05:19', '2025-09-10 02:07:45', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 0, 'web', '2025-09-10 02:07:45'),
(18, 4, 'ad6f7e878a87f43881223716dc5c62b782f204133a1623ba1c4c9942f3c87b29', '2025-09-15 02:05:45', '2025-09-15 02:05:19', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-15 02:05:19'),
(19, 4, '9974baacc08021d525e519290fccf0164b0c7449bbd9faacb94f55ae62a23c2f', '2025-09-15 02:06:40', '2025-09-15 02:06:34', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-15 02:06:34'),
(20, 1, '2c448a2f14daf08d4ed2b0da0a12e05295b2fcb726bb8d59f4f4b27b782392df', '2025-09-15 02:08:24', '2025-09-15 02:06:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-15 02:06:43'),
(21, 4, 'cad17d598707d6f69d95f7ee4c9106f80b12b0e79ab8298b5be501ddfc2af770', '2025-09-16 05:57:39', '2025-09-15 02:08:27', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-15 02:08:27'),
(22, 1, 'cad6df99487ed71e2cde72b14fe613b775727a4a57ec1c864c1067bfe3864106', '2025-09-16 06:23:50', '2025-09-16 05:57:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 05:57:43'),
(23, 4, '804f0b6cb61cf6eb3a11c4101a90463743f423ac5a7825fbd0611d7ef155d35a', '2025-09-16 07:33:44', '2025-09-16 06:23:54', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 06:23:54'),
(24, 2, 'd79ad5df1b0103914014769fcb204b213b7bc803c996bdaf227dd5efee9d79fb', '2025-09-16 08:00:24', '2025-09-16 07:33:48', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 07:33:48'),
(25, 4, '687af7820a1f4bdc23c01e69310501d9e532a80502fbc89732f36441551f69d5', '2025-09-16 08:01:37', '2025-09-16 08:00:28', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 08:00:28'),
(26, 2, '357dd541d3dacf41016a2afc2b8fc800f8d4dddd3ed34b12950f66d17e7d697e', '2025-09-16 08:21:29', '2025-09-16 08:01:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 08:01:43'),
(27, 4, 'a2e095d1111e95ab9922ba54675fc4b5c9364bf5a50a8b1ea0ed99ffabd6a95b', '2025-09-16 08:22:12', '2025-09-16 08:21:33', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 08:21:33'),
(28, 2, '80a0527ad20cd62065095939b4308a583cdb987fd38169dd805e2c0f8b2b7f6d', '2025-09-17 02:28:45', '2025-09-16 08:22:17', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-16 08:22:17'),
(29, 4, 'f113d55e929848e7000a110d55e49724d21257fccde74de8b288ce51def25eb3', '2025-09-17 02:33:00', '2025-09-17 02:28:53', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-17 02:28:53'),
(30, 2, 'b0f3b3c2fe4d2f49bc6fbcfed89df320872c38c383fec9ebafda1caf79a06255', '2025-09-17 02:34:38', '2025-09-17 02:33:07', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-17 02:33:07'),
(31, 4, '7242045bde7f97f8b29164799652946071a8e85e461e2d58f9e6859c28907be8', '2025-09-22 03:43:54', '2025-09-17 02:34:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-17 02:34:43'),
(32, 4, 'cea19d0b9916eac708c0f426b21899e5817e40f49b180b9491258c7f667521fc', '2025-09-22 04:17:26', '2025-09-22 03:43:55', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 03:43:55'),
(33, 1, 'fc0b1242fd2d5f1776d34fa3330ddc7317df43c5044adc5bebbbb7c72d9fd43c', '2025-09-22 04:21:26', '2025-09-22 04:17:30', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:17:30'),
(34, 4, '63c603b197612258e941b553b774cc4b10f16504d24e20bf24683bfaf2665187', '2025-09-22 04:22:06', '2025-09-22 04:21:31', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:21:31'),
(35, 1, 'c1060e8f3df076d5228d0f77aaa0af9849290eccabc43d3bfebfa2b88e9a4b2d', '2025-09-22 04:23:06', '2025-09-22 04:22:10', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:22:10'),
(36, 4, 'ba3d34fa6f1b75c76c896ad94e70768d62ef5734f6cced46c77cbf70fa3729b8', '2025-09-22 04:23:39', '2025-09-22 04:23:10', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:23:10'),
(37, 1, '6cf938c862009538ff39a1316b81070a9dd1c222031690fcb232d4b8596acaa8', '2025-09-22 04:40:57', '2025-09-22 04:23:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:23:43'),
(38, 4, 'a336dd867fa86d5afa0ea991f783333be6a4ddeb6ec334f62bbbbe0dddd77373', '2025-09-22 04:43:08', '2025-09-22 04:41:07', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:41:07'),
(39, 1, '89be3e9f45cc626638ac87331f3299d383e05375a53ecac8b9dfd90a66f2d28f', '2025-09-22 04:44:15', '2025-09-22 04:43:14', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:43:14'),
(40, 4, '987fda531038bfbd2eeab5aa913aa6a8fb19a7c3b26f5bc3d27edeedf977ee11', '2025-09-22 04:45:27', '2025-09-22 04:44:18', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:44:18'),
(41, 1, 'd1908aaa44d79e656d689f60c2bc4713fb240524008393838c04261108c13ff8', '2025-09-22 04:46:38', '2025-09-22 04:45:31', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:45:31'),
(42, 4, '2dfbcf519de34f9e0a05c75ea4fb6871a39a3d25d8b64e41bcfb38453ef3e7fe', '2025-09-22 07:22:25', '2025-09-22 04:46:41', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 04:46:41'),
(43, 1, 'c8ecadfa822c9e8a6750294a863da3cb70ce508d796e393bf6221ac649d3141e', '2025-09-22 07:39:45', '2025-09-22 07:22:29', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 07:22:29'),
(44, 4, 'e1209289819d8c946a6f4ec741c4f541781d6beaed6934e6a2c4c03c476acb52', '2025-09-22 07:50:09', '2025-09-22 07:39:49', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 07:39:49'),
(45, 1, '37255f425d7ecd170a46027d8cb6219bace3a11d27fd04f63477f0ac4b1c5cdc', '2025-09-22 07:50:41', '2025-09-22 07:50:12', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 07:50:12'),
(46, 4, 'e1f4e09b2f5d4c0ecac0441cbde64401c099b057f904176cb7a4853cd6a14df8', '2025-09-23 02:20:46', '2025-09-22 07:50:46', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-22 07:50:46'),
(47, 1, '3310c550e6c57c1a52ccb44566732b457cd5820ce9e5d8626c0fbf84c00a7b47', '2025-09-23 02:22:00', '2025-09-23 02:20:51', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-23 02:20:51'),
(48, 4, '6ca0177552e0d641a6d3a3b753f79ea9d816f98812914a20b1db8059cbb4ff4e', '2025-09-24 01:30:48', '2025-09-23 02:22:03', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-23 02:22:03'),
(49, 1, '7a6cbf78d87c99fda2a8c5e19c2df4e6a44c8c97de43381c7e461c893b0c4428', '2025-09-24 01:32:22', '2025-09-24 01:30:53', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 01:30:53'),
(50, 4, 'abe95ec20ab3df98150f6eee40ff90f8efc62db8b430d45ae8c12f7e4ced2cc5', '2025-09-24 04:46:01', '2025-09-24 01:32:26', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 01:32:26'),
(51, 1, '10d5a0381058cebd222e4f26832dd5f8858c6baba9f8970d581f463cd85de440', '2025-09-24 04:46:28', '2025-09-24 04:46:05', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 04:46:05'),
(52, 4, '99a7601afb625a4c270a99302383639f63385b288014e446319d339fd6e38e01', '2025-09-24 08:02:23', '2025-09-24 04:46:31', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 04:46:31'),
(53, 1, 'd0a55b35dd6b7212a6e61aad144be9becf076b619069126915529a6290ad1248', '2025-09-24 08:11:01', '2025-09-24 08:02:28', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 08:02:28'),
(54, 4, 'a2492d914ad362d974275def8e92b561857f6106dada0a426a09781ac07ee320', '2025-09-24 08:15:46', '2025-09-24 08:11:05', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 08:11:05'),
(55, 1, '96b6d4796fda297f6ee5ce65c83d972b3c9273bb0683324cb8dd6f2c681c1a02', '2025-09-24 08:17:18', '2025-09-24 08:15:50', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 08:15:50'),
(56, 4, 'f664405cb8df70cca3bb14d01b7dffd632bd3ab390cc5f306ebd15f2b8fd300b', '2025-09-24 08:18:10', '2025-09-24 08:17:22', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 08:17:22'),
(57, 1, '369aea7b4aff1ee5415c14f809dd2949b4b82424451abe331065a40ed1592722', '2025-09-24 08:18:46', '2025-09-24 08:18:21', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 08:18:21'),
(58, 4, '533d8923f5c5c5c8be59fa26f6877919a024114c8d48e0343dba6257fb1b73ac', '2025-10-05 16:58:42', '2025-09-24 08:18:49', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-09-24 08:18:49'),
(59, 1, '0dce8852d19fbf9f2d9a97d77255ccbe4fbb4cd7ee99a68ab9ac8747af8d8b75', '2025-10-05 17:22:30', '2025-10-05 16:58:48', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 16:58:48'),
(60, 4, '2ce8bc87a1b51ad44ade7f8591f9dca11d59db063f6265e663a85f89d42a6dd4', '2025-10-05 17:22:54', '2025-10-05 17:22:38', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:22:38'),
(61, 1, '0ee385565a94cfc8727e3481d6221157ddc1b1a102c3f14f2408154ed5337a07', '2025-10-05 17:23:47', '2025-10-05 17:22:59', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:22:59'),
(62, 4, '8a21dec9583593812b0e8d13d068b17519a669c45714d37800a408e6638ea518', '2025-10-05 17:24:11', '2025-10-05 17:23:52', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:23:52'),
(63, 1, '8426de520f06b549485038b1ffbe406b43461754abc3e5408d7f2bf92452bad1', '2025-10-05 17:24:42', '2025-10-05 17:24:15', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:24:15'),
(64, 4, '79ca3622563e083aaf9deeeb1586810f856030ce0b2c6507689c4b5ff550b561', '2025-10-05 17:48:51', '2025-10-05 17:24:46', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:24:46'),
(65, 2, '390cf0b6da1e54d5cd126dc4f4ebf62e27e3bb31c1c7aa7fbdc0089fcbbd613a', '2025-10-05 17:49:34', '2025-10-05 17:48:56', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:48:56'),
(66, 4, '6ef6ab355795cc73ebe734c570021ea00ae96e9aec799d82d80c11f43aa71633', '2025-10-06 01:52:12', '2025-10-05 17:49:39', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-05 17:49:39'),
(67, 4, 'ff48fadeb5ac443d426dfd10a07dfdf3e3cf53a9a653faea3ad80f1187cb527a', '2025-10-06 03:07:57', '2025-10-06 01:54:11', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 01:54:11'),
(68, 1, '0f7a2f29e53efb0d9a5d189b5f595288c4f691e2d1d9a03641b9095499cf152d', '2025-10-06 03:09:51', '2025-10-06 03:08:03', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:08:03'),
(69, 1, '76330fe2a7dac4fe75a3242e524a6ce128b0271f386c7e9ab5ffacc8e421356d', '2025-10-06 03:10:04', '2025-10-06 03:09:58', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:09:58'),
(70, 4, 'a6bd7cbb034be75fe4f28a78d68873f2a93b7a5fd3935f5ebcabfe7d5c22c5bb', '2025-10-06 03:30:50', '2025-10-06 03:10:08', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:10:08'),
(71, 2, '82072f4f997de0df6f499b3a84ca8cd6eaaa5b7aa90a40a3f3e66a8572c56fce', '2025-10-06 03:31:46', '2025-10-06 03:30:54', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:30:54'),
(72, 1, '3371f838eb423fffef5b50d36a2c2bb5be87c626e82bf722d69fa0f1dec51acd', '2025-10-06 03:31:58', '2025-10-06 03:31:49', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:31:49'),
(73, 2, 'b95e9d95ce45ab03c28137506716ef578a1d5f982ca9094ec0ce57a78038c142', '2025-10-06 03:44:28', '2025-10-06 03:32:04', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:32:04'),
(74, 1, 'c0743359ab12ff64e6c5eed193f9b9d133c0587dbac842ae61e9f84c5fc31758', '2025-10-06 03:46:08', '2025-10-06 03:44:36', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:44:36'),
(75, 2, '3b7a00fabb6bd7e705375a58107ce01fa2652b0886812790aa6e302b7530e90c', '2025-10-06 04:17:51', '2025-10-06 03:46:11', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 03:46:11'),
(76, 4, '2d39d07227d0114bdc5a40502fcb33a594688cb1bf059494648976313e5fc409', '2025-10-06 04:46:09', '2025-10-06 04:17:58', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 04:17:58'),
(77, 1, '2b1db89a9ee5843bde0857e0583fee482552292c520c4104c7bf90f22b201fed', '2025-10-06 04:52:30', '2025-10-06 04:46:14', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 04:46:14'),
(78, 4, '370272c8db65bd723aa35a423c4adc47e19b1f6375511da5601e3dfaea78d5da', '2025-10-06 05:41:40', '2025-10-06 04:52:36', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 04:52:36'),
(79, 2, 'bde20083dee50fb06d39982cec820fe483913de37c1a0ee365415bec8bbb40be', '2025-10-06 05:42:56', '2025-10-06 05:41:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 05:41:43'),
(80, 1, '9eae822ca69853edb6886ca199e713c4bf6a8a06f4dbafeca6f3823c75d0b2ed', '2025-10-06 05:44:39', '2025-10-06 05:43:00', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 05:43:00'),
(81, 4, 'f3827d046284839c12756685d2803de3795a7353dd7d54afce13ecd38062e756', '2025-10-06 06:33:00', '2025-10-06 05:51:27', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 05:51:27'),
(82, 1, 'efd69a13e7c7069dd7001db94e3aabf91d7fe68251d7d70e5da77bbaa18aa081', '2025-10-06 06:35:30', '2025-10-06 06:33:04', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 06:33:04'),
(83, 4, 'cf1dcad89ba49af3979adcc3807a30195f396247a9088179a1d8151a7cdbf44e', '2025-10-06 06:50:42', '2025-10-06 06:35:34', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 06:35:34'),
(84, 4, 'b00797edfd90b5c5aa51c64e0a32c9a60a4bfdce6b21c88e9a5d90eac59c8011', '2025-10-06 07:05:39', '2025-10-06 06:52:08', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 06:52:08'),
(85, 1, '8072a4762f310157e50ce3ead050980df669c9079fd99444bbbecd426b74c6f5', '2025-10-06 07:06:27', '2025-10-06 07:05:44', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:05:44'),
(86, 4, '9212c15298ff5aaecc826da578453e282c968e70c42425c70f8b1f02b50650a2', '2025-10-06 07:06:57', '2025-10-06 07:06:30', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:06:30'),
(87, 11, 'c67f4aa0c5326b051f6db90484fe8df5b1b270f761bc3c7eba97d89c27d3e338', '2025-10-06 07:08:39', '2025-10-06 07:08:01', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:08:01'),
(88, 1, 'cd789c431b8ca91135be0d8e48d355dfc1555781f0e1e981b30d5f56f0e119f7', '2025-10-06 07:08:48', '2025-10-06 07:08:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:08:43'),
(89, 2, '39da59069b0a590dab56887173df0c1b4fb04b8d005f0b3ef25300c786d672ba', '2025-10-06 07:10:01', '2025-10-06 07:08:53', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:08:53'),
(90, 11, 'f77e01c0d7c1054fe4cc484b2453577e37e7472a65459af2915e4112ce6cab91', '2025-10-06 07:21:19', '2025-10-06 07:10:07', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:10:07'),
(91, 20, '24e50980bd6e4912831d5347b9633befedd4a9398377fa96cc1230083453e413', '2025-10-06 07:36:33', '2025-10-06 07:21:24', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:21:24'),
(92, 20, '44056c97503c4fc55e0fc31c22663019c3151c54201b0ccd4b7fd2e0b29c9077', '2025-10-06 08:06:50', '2025-10-06 07:36:36', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 07:36:36'),
(93, 1, '9cd3412c71d495f510cbd9cad629a34c1a49b273064db4a0e35ac4eb536df0c7', '2025-10-06 08:23:57', '2025-10-06 08:06:55', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 08:06:55'),
(94, 2, '493a4792b224dd18e336666a1c4fdd1a3a4ec360e14659d6495e6f959559a9e8', '2025-10-06 16:24:59', '2025-10-06 08:24:01', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 08:24:01'),
(95, 1, '6f3fe5d6bf15330734c0d35b4cabfd728f9edd937983a480aae50a655619fddd', '2025-10-06 16:25:25', '2025-10-06 16:25:03', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 16:25:03'),
(96, 2, '98f70b51d3e44e2d905911b58f199ed40c6f5d6c0e647157e98c732b125a8061', '2025-10-06 17:38:09', '2025-10-06 16:25:29', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 16:25:29'),
(97, 1, '6411cc6fd8e9f7711aac4b2a4d720b7ec718cbf21889f0b1f3a5d989aaa25c8b', '2025-10-06 17:38:36', '2025-10-06 17:38:13', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 17:38:13'),
(98, 2, '9206421c976a7da4b5454a483f6a0824863ea71aa85a82ca7066a4445ab2571f', '2025-10-06 17:39:16', '2025-10-06 17:38:40', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 17:38:40'),
(99, 1, '1f7f0e9004c548ae5a2a22113921b26f6d183313b5b3a52bc8e8a055e5cad9da', '2025-10-06 17:40:09', '2025-10-06 17:39:19', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 17:39:19'),
(100, 20, '30c1dfdfcef6ec0c95de7ca66b8ac8d5051960880d47db49fccbc7b4ae4138fb', '2025-10-07 01:45:55', '2025-10-06 17:40:13', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-06 17:40:13'),
(101, 4, '6ac54067c75a21e80d10b69035c81197dfbda864cd5d0f22c3032abba5f390d7', '2025-10-07 01:49:01', '2025-10-07 01:46:02', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 01:46:02'),
(102, 1, '3a0aba2e548f06e182a2aec3012f4bad90bac36087bf2c0f4d0825c83db5b40d', '2025-10-07 02:18:36', '2025-10-07 01:49:15', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 01:49:15'),
(103, 4, '8e68d587cbd843c767f9a5efffe12f14b23fd79e12216612d184174e5b17670e', '2025-10-07 02:54:51', '2025-10-07 02:18:43', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 02:18:43'),
(104, 20, 'ec86c77af7cef96e5744895be74c4260e56613d963f26e0de057682643b86807', '2025-10-07 04:05:40', '2025-10-07 02:54:56', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 02:54:56'),
(105, 4, 'e2770ac891dcf6cf76f5fa0599d8e2b1a52e701226c8c28bfafd47a15a1ff215', '2025-10-07 04:05:55', '2025-10-07 04:05:44', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 04:05:44'),
(106, 20, 'ce29dfda81ce5b9287d2b564c48803a0b4211802ab26835af0c47e644294581e', '2025-10-07 06:16:26', '2025-10-07 04:06:00', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 04:06:00'),
(107, 11, 'b0a69a619cb63008fff4c491c075397fed3c00d83b44dcbeba8751871c16dec0', '2025-10-07 06:17:18', '2025-10-07 06:16:34', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 06:16:34'),
(108, 11, '402df9eabf4c60b31fec6e829da85e82df12fb716c66b7bc65d2a63879bfc01b', '2025-10-07 06:17:24', '2025-10-07 06:17:21', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 06:17:21'),
(109, 4, '270d624a3b4404230df98d603bff647f831539123740acb46596522d8de9bb53', '2025-10-07 06:17:35', '2025-10-07 06:17:27', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 0, 'web', '2025-10-07 06:17:27'),
(110, 20, '14742d387346190b113e46034519052e3b830feeb39e1b5a09af157c0f8e5ed7', '2025-10-07 09:17:38', '2025-10-07 06:17:38', 'Web Browser', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 1, 'web', '2025-10-07 06:17:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `usulan_penghapusan`
--

CREATE TABLE `usulan_penghapusan` (
  `id` int(11) NOT NULL,
  `nomor_usulan` varchar(50) NOT NULL,
  `skpd_id` int(11) NOT NULL,
  `jenis_aset_id` varchar(10) DEFAULT NULL,
  `tanggal_usulan` date NOT NULL,
  `status_usulan` enum('sedang_proses_validasi','diterima','revisi') DEFAULT 'sedang_proses_validasi',
  `admin_verifikator` int(11) DEFAULT NULL,
  `tanggal_verifikasi` date DEFAULT NULL,
  `catatan_verifikasi` text DEFAULT NULL,
  `nomor_surat_verifikasi` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `sub_jenis_aset` varchar(50) DEFAULT NULL,
  `nilai_perolehan` decimal(15,2) DEFAULT 0.00,
  `alasan_penghapusan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `usulan_penghapusan`
--

INSERT INTO `usulan_penghapusan` (`id`, `nomor_usulan`, `skpd_id`, `jenis_aset_id`, `tanggal_usulan`, `status_usulan`, `admin_verifikator`, `tanggal_verifikasi`, `catatan_verifikasi`, `nomor_surat_verifikasi`, `created_at`, `updated_at`, `sub_jenis_aset`, `nilai_perolehan`, `alasan_penghapusan`) VALUES
(55, 'USL/001/2025', 1, 'C & D', '2025-10-06', 'revisi', 1, '2025-10-07', NULL, NULL, '2025-10-06 07:05:29', '2025-10-07 01:50:18', NULL, 0.00, NULL),
(56, 'USL/002/2025', 8, 'C & D', '2025-10-06', 'revisi', 1, '2025-10-07', NULL, NULL, '2025-10-06 07:08:34', '2025-10-07 01:50:55', NULL, 0.00, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `document_templates`
--
ALTER TABLE `document_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`),
  ADD KEY `kib_type` (`kib_type`),
  ADD KEY `sub_type` (`sub_type`);

--
-- Indeks untuk tabel `dokumen_usulan`
--
ALTER TABLE `dokumen_usulan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usulan_id` (`usulan_id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `skpd`
--
ALTER TABLE `skpd`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_skpd` (`kode_skpd`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_user_active` (`user_id`,`is_active`),
  ADD KEY `idx_expires_at` (`expires_at`),
  ADD KEY `idx_last_active` (`last_active`);

--
-- Indeks untuk tabel `usulan_penghapusan`
--
ALTER TABLE `usulan_penghapusan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_usulan` (`nomor_usulan`),
  ADD KEY `skpd_id` (`skpd_id`),
  ADD KEY `jenis_aset_id` (`jenis_aset_id`),
  ADD KEY `admin_verifikator` (`admin_verifikator`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `document_templates`
--
ALTER TABLE `document_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT untuk tabel `dokumen_usulan`
--
ALTER TABLE `dokumen_usulan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=206;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `skpd`
--
ALTER TABLE `skpd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT untuk tabel `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT untuk tabel `usulan_penghapusan`
--
ALTER TABLE `usulan_penghapusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `document_templates`
--
ALTER TABLE `document_templates`
  ADD CONSTRAINT `document_templates_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
