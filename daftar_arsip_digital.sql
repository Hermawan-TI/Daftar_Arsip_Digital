-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 05 Mar 2026 pada 01.28
-- Versi server: 8.4.7
-- Versi PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `daftar_arsip_digital`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('super_admin','admin_arsip') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'admin_arsip',
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`, `email`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$nvU/nwRZxTGbwIDk5ggy2uHMfmBiV3ipKI/bqyqzIOD1EfAI7/cnO', 'Administrator', 'admin@tanjungpinang.go.id', 'super_admin', 'aktif', '2026-01-14 11:13:35', '2026-01-14 06:25:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `arsip_kategori`
--

DROP TABLE IF EXISTS `arsip_kategori`;
CREATE TABLE IF NOT EXISTS `arsip_kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `daftar_arsip_id` int UNSIGNED NOT NULL COMMENT 'ID daftar arsip (foreign key ke tabel daftar_arsip)',
  `kategori_id` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_arsip_id` (`daftar_arsip_id`),
  KEY `idx_kategori_id` (`kategori_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `arsip_kategori`
--

INSERT INTO `arsip_kategori` (`id`, `daftar_arsip_id`, `kategori_id`, `created_at`) VALUES
(2, 13, 5, '2026-02-12 11:08:07'),
(3, 12, 18, '2026-02-12 11:08:07'),
(4, 14, 19, '2026-02-12 04:32:20'),
(5, 14, 21, '2026-02-12 04:32:20'),
(6, 14, 20, '2026-02-12 04:32:20'),
(7, 15, 18, '2026-02-12 04:37:35'),
(8, 16, 22, '2026-02-12 08:21:20'),
(9, 5, 23, '2026-02-13 06:33:41'),
(10, 17, 18, '2026-02-19 07:40:44'),
(11, 18, 13, '2026-02-19 07:43:06'),
(12, 19, 13, '2026-03-02 03:40:09'),
(14, 20, 13, '2026-03-04 08:38:00'),
(15, 21, 13, '2026-03-04 08:39:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_arsip`
--

DROP TABLE IF EXISTS `daftar_arsip`;
CREATE TABLE IF NOT EXISTS `daftar_arsip` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_daftar_arsip` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nomor identifikasi daftar arsip',
  `tahun` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `instansi_id` int DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kata_kunci` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nama_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_file` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran_file` int DEFAULT NULL,
  `status_daftar_arsip` enum('aktif','inaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif' COMMENT 'Status daftar arsip: aktif (ditampilkan di public), inaktif (tidak ditampilkan)',
  `jumlah_akses` int DEFAULT '0',
  `jumlah_download` int DEFAULT '0',
  `uploaded_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `idx_arsip_tahun` (`tahun`),
  KEY `idx_arsip_kategori` (`kategori_id`),
  KEY `idx_arsip_instansi` (`instansi_id`),
  KEY `idx_arsip_status` (`status_daftar_arsip`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel untuk menyimpan data daftar arsip digital statis';

--
-- Dumping data untuk tabel `daftar_arsip`
--

INSERT INTO `daftar_arsip` (`id`, `judul`, `nomor_daftar_arsip`, `tahun`, `kategori_id`, `instansi_id`, `deskripsi`, `kata_kunci`, `nama_file`, `file_path`, `tipe_file`, `ukuran_file`, `status_daftar_arsip`, `jumlah_akses`, `jumlah_download`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(5, 'Daftar Arsip Statis INSPEKTORAT ', '001', '2013', 1, 9, 'INSPEKTORAT', 'INSPEKTORAT,Surat,Keputusan', 'DAS  INSPEKTORAT.pdf', '1770964746_af06a6ff07ea4d3d5eaa.pdf', 'application/pdf', 26526, 'aktif', 80, 1, 1, '2026-01-27 02:10:01', '2026-03-02 03:36:54'),
(12, 'Daftar Arsip Statis Badan Pendapatan Keuangan dan Aset Daerah (BPKAD)', '002', '2009 s.d 2017', 18, 11, '', 'DAFTAR, ARSIP, STATIS, Badan, Pendapatan,Keuangan,Aset, Daerah, BPKAD', 'DAS DPPKAD ok2.pdf', '1770868064_d69dc80c984fc577fe8a.pdf', 'application/pdf', 66237, 'aktif', 3, 0, 1, '2026-02-12 03:47:44', '2026-02-24 01:45:47'),
(13, 'Daftar Arsip Statis Dinas Perdagangan dan Perindustrian Kota Tanjungpinang ', '003', ' 2003 s.d 2017', 5, 10, '', 'Daftar,Arsip,Statis,Dinas,Perdagangan,Perindustrian,Dokumentasi,Kegiatan', 'Juli 24DAS Perindagkop penyelia.pdf', '1770955081_9bc3bdc0c6ef9dbdbb69.pdf', 'application/pdf', 128673, 'aktif', 17, 0, 1, '2026-02-12 03:54:15', '2026-03-02 03:33:34'),
(14, 'Daftar Arsip Statis Kelurahan Sungai Jang Kecamatan Bukit Bestari', '004', '2012 s.d 2016', NULL, 12, '', 'Daftar, Arsip, Statis, Kelurahan, Sungai Jang, Laporan Rencana Kerja, Profil, Monografi,', 'DAS Kec.Bukit Bestari 2024 (1).pdf', '1770954508_0ff83e2bd0fa382b3c38.pdf', 'application/pdf', 10625, 'aktif', 11, 0, 1, '2026-02-12 04:32:20', '2026-02-18 08:36:57'),
(15, 'Daftar Arsip Statis Dinas Kebudayaan dan Pariwisata ', '005', '2019', NULL, 13, '', 'Daftar, Arsip, Statis, Dinas, Kebudayaan,Pariwisata,Photo ', 'Juli 24 DAS Dinas Kebudayaan & Pariwisata.pdf', '1770955135_d6aeec5b98a8799af65e.pdf', 'application/pdf', 39537, 'aktif', 6, 0, 1, '2026-02-12 04:37:35', '2026-02-25 08:07:00'),
(16, 'Daftar Arsip Statis Badan Pelayanan Perizinan Terpadu', '006', '2009 s.d 2017', NULL, 14, '', 'Daftar,Arsip,Statis,Badan, Pelayanan, Perizinan, Terpadu', 'DAS.BP2T SK Walikota vnoksiiip.pdf', '1770884480_17a0d1366052041588f9.pdf', 'application/pdf', 768447, 'aktif', 8, 0, 1, '2026-02-12 08:21:20', '2026-03-03 02:24:31'),
(17, 'DAFTAR ARSIP STATIS DINAS PENDIDIKAN', '007', '2010 s.d. 2014', NULL, 3, '', 'DAFTAR,ARSIP, STATIS, DINAS, PENDIDIKAN,Photo Kegiatan,Foto', 'DAFTAR ARSIP STATIS LOKASI DINAS PENDIDIKAN 2010 SD 2014.pdf', '1771818686_0b2f2d7b9ab2712f4b64.pdf', 'application/pdf', 186703, 'aktif', 9, 0, 1, '2026-02-19 07:40:44', '2026-03-04 08:46:55'),
(21, 'DAFTAR ARSIP STATIS DINAS PENDIDIKAN', '008', '2013', NULL, 3, '', 'DAFTAR,ARSIP, STATIS, DINAS, PENDIDIKAN,Compact Disk,CD,2013', 'DAFTAR ARSIP STATIS LOKASI DINAS PENDIDIKAN 2013.pdf', '1772588349_dbed92125852c363d0e8.pdf', 'application/pdf', 68690, 'aktif', 0, 0, 1, '2026-03-04 08:39:09', '2026-03-04 08:39:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `instansi`
--

DROP TABLE IF EXISTS `instansi`;
CREATE TABLE IF NOT EXISTS `instansi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_instansi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_instansi` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `instansi`
--

INSERT INTO `instansi` (`id`, `nama_instansi`, `kode_instansi`, `alamat`, `telepon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Kantor Perpustakaan dan Kearsipan', 'PERPUS', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(2, 'Sekretariat Daerah', 'SETDA', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(3, 'Dinas Pendidikan', 'DISDIK', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(4, 'Dinas Kesehatan', 'DINKES', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(5, 'Dinas Pekerjaan Umum', 'PUPR', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(6, 'Dinas Perhubungan', 'DISHUB', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(7, 'Dinas Sosial', 'DINSOS', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(8, 'Badan Perencanaan Pembangunan Daerah', 'BAPPEDA', NULL, NULL, 'aktif', '2026-01-14 11:13:37', '2026-01-14 11:13:37'),
(9, 'INSPEKTORAT', '', '', '', 'aktif', '2026-01-27 02:08:55', '2026-01-27 02:08:55'),
(10, 'Dinas perdagangan dan Perindustrian', 'DISDAGPERIN', '', '', 'aktif', '2026-02-09 06:51:24', '2026-02-09 06:52:09'),
(11, 'Badan Pendapatan Keuangan dan Aset Daerah ', 'BPKAD', '', '', 'aktif', '2026-02-12 03:44:27', '2026-02-12 03:44:27'),
(12, 'Kelurahan Sungai Jang Kecamatan Bukit Bestari', 'Kel. Sungai Jang', '', '', 'aktif', '2026-02-12 03:57:20', '2026-02-12 03:57:20'),
(13, 'Dinas Kebudayaan dan Pariwisata ', 'DKP', '', '', 'aktif', '2026-02-12 04:35:32', '2026-02-12 04:35:32'),
(14, 'Badan Pelayanan Perizinan Terpadu', 'BP2T', '', '', 'aktif', '2026-02-12 08:17:50', '2026-03-04 08:37:21'),
(15, 'Dinas Perikanan, Pangan, dan Pertanian', 'DP3', '', '', 'aktif', '2026-03-02 03:42:45', '2026-03-02 03:42:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_kategori` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel untuk menyimpan kategori arsip digital';

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `kode_kategori`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Surat Keputusan', 'SK', 'Surat Keputusan Walikota dan Instansi', 'aktif', '2026-01-14 11:13:37', '2026-02-12 03:05:56'),
(2, 'Surat Edaran', 'SE', 'Surat Edaran Resmi', 'aktif', '2026-01-14 11:13:37', '2026-02-12 03:05:48'),
(3, 'Laporan', 'LAP', 'Laporan Kegiatan dan Keuangan', 'aktif', '2026-01-14 11:13:37', '2026-02-12 03:05:39'),
(4, 'Peraturan Daerah', 'PERDA', 'Peraturan Daerah ', 'aktif', '2026-01-14 11:13:37', '2026-01-27 02:01:23'),
(5, 'Dokumentasi', 'DK', 'Dokumentasi Kegiatan', 'aktif', '2026-01-14 11:13:37', '2026-01-27 02:00:33'),
(10, 'Peraturan Walikota', 'PERWAKO', 'Peraturan Walikota', 'aktif', '2026-01-27 02:01:55', '2026-01-27 02:01:55'),
(11, 'Kearsitekturan PETA', 'PETA', 'Peta ', 'aktif', '2026-01-27 02:03:10', '2026-03-03 02:35:29'),
(12, 'Kearsitekturan Denah', 'Denah', 'Denah', 'aktif', '2026-01-27 02:03:31', '2026-03-03 02:35:38'),
(13, 'Compact Disc', 'CD', 'Compact Disc Kegiata di Lingkungan Pemerintah Kota Tanjungpinang', 'aktif', '2026-01-27 02:04:25', '2026-02-09 06:34:29'),
(18, 'Photo Kegiatan', 'PK', '', 'aktif', '2026-02-12 03:46:00', '2026-02-12 03:46:00'),
(19, 'Laporan Rencana Kerja', 'LPK', '', 'aktif', '2026-02-12 04:09:26', '2026-02-12 04:09:26'),
(20, 'Profil', 'PRF', '', 'aktif', '2026-02-12 04:10:20', '2026-02-12 04:10:20'),
(21, 'Monografi', 'MONO', '', 'aktif', '2026-02-12 04:11:42', '2026-02-12 04:11:42'),
(22, 'PERIZINAN (HO)', 'PER-HO', '', 'aktif', '2026-02-12 08:19:33', '2026-02-12 08:19:33'),
(23, 'KEPUTUSAN DAN PERATURAN WALI KOTA', 'SK & Perwako', '', 'aktif', '2026-02-13 06:33:10', '2026-02-13 06:33:10');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `daftar_arsip`
--
ALTER TABLE `daftar_arsip` ADD FULLTEXT KEY `idx_fulltext` (`judul`,`deskripsi`,`kata_kunci`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
