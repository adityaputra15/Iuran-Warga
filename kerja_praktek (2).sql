-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 11:17 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kerja_praktek`
--

-- --------------------------------------------------------

--
-- Table structure for table `agenda`
--

CREATE TABLE `agenda` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `tempat` varchar(200) NOT NULL,
  `status` enum('mendatang','selesai') DEFAULT 'mendatang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `agenda`
--

INSERT INTO `agenda` (`id`, `judul`, `deskripsi`, `tanggal`, `waktu`, `tempat`, `status`) VALUES
(4, 'Rapat Koordinasi Pengurus', 'Evaluasi kinerja pengurus RT periode semester 1', '2026-05-30', '20:00:00', 'Rumah Ketua RT', 'selesai'),
(5, 'kerja bakti', 'kerja bakti di rumah pak RT', '2026-04-23', '19:30:00', 'Balai Warga RT 09', 'mendatang');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `deskripsi`, `foto`) VALUES
(1, 'Rapat Bulanan Mei 2025', 'Rapat koordinasi pengurus RT membahas program kerja semester 2', 'https://picsum.photos/seed/rt09rapat/600/400'),
(2, 'Kerja Bakti Mei 2025', 'Warga bersih-bersih saluran air di RT 09', 'https://picsum.photos/seed/rt09kerja/600/400'),
(3, 'Posyandu Balita', 'Kegiatan posyandu rutin bulanan', 'https://picsum.photos/seed/rt09posyandu/600/400'),
(4, 'Perbaikan Jalan Lingkungan', 'Warga gotong royong perbaikan jalan', 'https://picsum.photos/seed/rt09jalan/600/400'),
(5, 'Perayaan Maulid Nabi', 'Majelis taklim RT 09 mengadakan perayaan Maulid', 'https://picsum.photos/seed/rt09maulid/600/400');

-- --------------------------------------------------------

--
-- Table structure for table `iuran`
--

CREATE TABLE `iuran` (
  `id` int(11) NOT NULL,
  `warga_id` int(11) NOT NULL,
  `bulan` tinyint(4) NOT NULL,
  `tahun` int(11) NOT NULL,
  `nominal` int(11) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `status` enum('lunas','belum') DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `iuran`
--

INSERT INTO `iuran` (`id`, `warga_id`, `bulan`, `tahun`, `nominal`, `tanggal_bayar`, `status`) VALUES
(130, 13, 6, 2026, 50000, '2026-06-01', 'lunas'),
(131, 14, 6, 2026, 50000, '2026-06-01', 'lunas'),
(132, 15, 6, 2026, 50000, '2026-06-02', 'lunas'),
(133, 16, 6, 2026, 50000, '2026-06-02', 'lunas'),
(134, 17, 6, 2026, 50000, '2026-06-03', 'lunas'),
(135, 18, 6, 2026, 50000, '2026-06-03', 'lunas'),
(136, 19, 6, 2026, 50000, '2026-06-04', 'lunas'),
(137, 20, 6, 2026, 50000, '2026-06-04', 'lunas'),
(138, 21, 6, 2026, 50000, '2026-06-05', 'lunas'),
(139, 22, 6, 2026, 50000, '2026-06-05', 'lunas'),
(140, 23, 6, 2026, 50000, '2026-06-06', 'lunas'),
(141, 24, 6, 2026, 50000, '2026-06-07', 'lunas'),
(142, 25, 6, 2026, 50000, '2026-06-08', 'lunas'),
(143, 26, 6, 2026, 50000, '2026-06-09', 'lunas'),
(144, 27, 6, 2026, 50000, '2026-06-10', 'lunas'),
(145, 28, 6, 2026, 50000, '2026-06-10', 'lunas'),
(146, 29, 6, 2026, 50000, '2026-06-11', 'lunas'),
(147, 30, 6, 2026, 50000, '2026-06-12', 'lunas'),
(148, 31, 6, 2026, 50000, '2026-06-13', 'lunas'),
(149, 32, 6, 2026, 50000, '2026-06-14', 'lunas'),
(150, 33, 6, 2026, 50000, '2026-06-15', 'lunas'),
(151, 34, 6, 2026, 50000, '2026-06-15', 'lunas'),
(152, 35, 6, 2026, 50000, '2026-06-16', 'lunas'),
(153, 36, 6, 2026, 50000, '2026-06-17', 'lunas'),
(154, 37, 6, 2026, 50000, NULL, 'belum'),
(155, 38, 6, 2026, 50000, '2026-06-18', 'lunas'),
(156, 39, 6, 2026, 50000, '2026-06-19', 'lunas'),
(157, 40, 6, 2026, 50000, '2026-06-20', 'lunas'),
(158, 41, 6, 2026, 50000, '2026-06-20', 'lunas'),
(159, 42, 6, 2026, 50000, '2026-06-21', 'lunas'),
(160, 43, 6, 2026, 50000, '2026-06-21', 'lunas'),
(161, 44, 6, 2026, 50000, '2026-06-22', 'lunas'),
(162, 45, 6, 2026, 50000, '2026-06-22', 'lunas'),
(163, 46, 6, 2026, 50000, '2026-06-22', 'lunas'),
(164, 47, 6, 2026, 50000, '2026-06-22', 'lunas'),
(165, 48, 6, 2026, 50000, '2026-06-23', 'lunas'),
(166, 49, 6, 2026, 50000, '2026-06-23', 'lunas'),
(167, 50, 6, 2026, 50000, '2026-06-23', 'lunas'),
(168, 51, 6, 2026, 50000, '2026-06-23', 'lunas'),
(169, 52, 6, 2026, 50000, '2026-06-23', 'lunas'),
(170, 53, 6, 2026, 50000, '2026-06-23', 'lunas'),
(171, 54, 6, 2026, 50000, '2026-06-23', 'lunas'),
(172, 55, 6, 2026, 50000, '2026-06-23', 'lunas'),
(173, 56, 6, 2026, 50000, '2026-06-23', 'lunas'),
(174, 57, 6, 2026, 50000, '2026-06-23', 'lunas'),
(175, 58, 6, 2026, 50000, '2026-06-23', 'lunas'),
(176, 59, 6, 2026, 50000, '2026-06-23', 'lunas'),
(177, 60, 6, 2026, 50000, '2026-06-23', 'lunas'),
(178, 61, 6, 2026, 50000, '2026-06-23', 'lunas'),
(179, 62, 6, 2026, 50000, '2026-06-23', 'lunas'),
(180, 63, 6, 2026, 50000, '2026-06-23', 'lunas'),
(181, 64, 6, 2026, 50000, '2026-06-23', 'lunas'),
(182, 65, 6, 2026, 50000, NULL, 'belum'),
(183, 66, 6, 2026, 50000, NULL, 'belum'),
(184, 13, 6, 2025, 50000, NULL, 'belum'),
(185, 14, 6, 2025, 50000, NULL, 'belum'),
(186, 15, 6, 2025, 50000, NULL, 'belum'),
(187, 16, 6, 2025, 50000, NULL, 'belum'),
(188, 17, 6, 2025, 50000, NULL, 'belum'),
(189, 18, 6, 2025, 50000, NULL, 'belum'),
(190, 19, 6, 2025, 50000, NULL, 'belum'),
(191, 20, 6, 2025, 50000, NULL, 'belum'),
(192, 21, 6, 2025, 50000, NULL, 'belum'),
(193, 22, 6, 2025, 50000, NULL, 'belum'),
(194, 23, 6, 2025, 50000, NULL, 'belum'),
(195, 24, 6, 2025, 50000, NULL, 'belum'),
(196, 25, 6, 2025, 50000, NULL, 'belum'),
(197, 26, 6, 2025, 50000, NULL, 'belum'),
(198, 27, 6, 2025, 50000, NULL, 'belum'),
(199, 28, 6, 2025, 50000, NULL, 'belum'),
(200, 29, 6, 2025, 50000, NULL, 'belum'),
(201, 30, 6, 2025, 50000, NULL, 'belum'),
(202, 31, 6, 2025, 50000, NULL, 'belum'),
(203, 32, 6, 2025, 50000, NULL, 'belum'),
(204, 33, 6, 2025, 50000, NULL, 'belum'),
(206, 35, 6, 2025, 50000, NULL, 'belum'),
(207, 36, 6, 2025, 50000, NULL, 'belum'),
(209, 38, 6, 2025, 50000, NULL, 'belum'),
(210, 39, 6, 2025, 50000, NULL, 'belum'),
(211, 40, 6, 2025, 50000, NULL, 'belum'),
(212, 41, 6, 2025, 50000, NULL, 'belum'),
(213, 42, 6, 2025, 50000, NULL, 'belum'),
(214, 43, 6, 2025, 50000, NULL, 'belum'),
(215, 44, 6, 2025, 50000, NULL, 'belum'),
(216, 45, 6, 2025, 50000, NULL, 'belum'),
(217, 46, 6, 2025, 50000, NULL, 'belum'),
(218, 47, 6, 2025, 50000, NULL, 'belum'),
(219, 48, 6, 2025, 50000, NULL, 'belum'),
(220, 49, 6, 2025, 50000, NULL, 'belum'),
(221, 50, 6, 2025, 50000, NULL, 'belum'),
(222, 51, 6, 2025, 50000, NULL, 'belum'),
(223, 52, 6, 2025, 50000, NULL, 'belum'),
(224, 53, 6, 2025, 50000, NULL, 'belum'),
(225, 54, 6, 2025, 50000, NULL, 'belum'),
(226, 55, 6, 2025, 50000, NULL, 'belum'),
(227, 56, 6, 2025, 50000, NULL, 'belum'),
(228, 57, 6, 2025, 50000, NULL, 'belum'),
(229, 58, 6, 2025, 50000, NULL, 'belum'),
(231, 60, 6, 2025, 50000, NULL, 'belum'),
(232, 61, 6, 2025, 50000, NULL, 'belum'),
(233, 62, 6, 2025, 50000, NULL, 'belum'),
(234, 63, 6, 2025, 50000, NULL, 'belum'),
(236, 65, 6, 2025, 50000, NULL, 'belum'),
(237, 66, 6, 2025, 50000, NULL, 'belum');

-- --------------------------------------------------------

--
-- Table structure for table `keuangan`
--

CREATE TABLE `keuangan` (
  `id` int(11) NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `nominal` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `keuangan`
--

INSERT INTO `keuangan` (`id`, `jenis`, `kategori`, `nominal`, `tanggal`, `keterangan`) VALUES
(2, 'pemasukan', 'Sumbangan', 500000, '2026-01-20', 'Sumbangan warga perbaikan jalan'),
(3, 'pengeluaran', 'Alat Kebersihan', 150000, '2026-01-10', 'Sapu, pel, kantong sampah'),
(4, 'pengeluaran', 'Pembangunan', 350000, '2026-01-22', 'Bahan perbaikan saluran air'),
(6, 'pengeluaran', 'Operasional', 75000, '2026-02-05', 'Cetak fotokopi surat RT'),
(7, 'pengeluaran', 'Kegiatan', 400000, '2026-02-17', 'Konsumsi rapat bulanan'),
(9, 'pengeluaran', 'Alat Kebersihan', 120000, '2026-03-08', 'Cairan pewangi dan sabun'),
(10, 'pemasukan', 'Lain-lain', 200000, '2026-03-20', 'Pendapatan sewa tenda'),
(11, 'pengeluaran', 'Pembangunan', 600000, '2026-04-02', 'Cat & peralatan pengecatan pos ronda'),
(14, 'pengeluaran', 'Kegiatan', 250000, '2026-05-10', 'Persiapan kegiatan 17 Agustus'),
(15, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-01', 'Iuran Dwi Santoso (3210012305780001) - Juni 2026'),
(16, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-01', 'Iuran Nurhasanah (3210012305780002) - Juni 2026'),
(17, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-02', 'Iuran Wahyu Hidayat (3174031508790003) - Juni 2026'),
(18, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-02', 'Iuran Sumarni (3204121506910004) - Juni 2026'),
(19, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-03', 'Iuran Mulyono (3204121503850005) - Juni 2026'),
(20, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-03', 'Iuran Siti Aisyah (3326011504880006) - Juni 2026'),
(21, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-04', 'Iuran Parmin (3326011505920007) - Juni 2026'),
(22, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-04', 'Iuran Sartini (3201141501790008) - Juni 2026'),
(23, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-05', 'Iuran Suyatno (3525011502860009) - Juni 2026'),
(24, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-05', 'Iuran Karsiyem (3525011506910010) - Juni 2026'),
(25, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-06', 'Iuran Nurjanah (3207051503830011) - Juni 2026'),
(26, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-07', 'Iuran Agus Widodo (3207051504910012) - Juni 2026'),
(27, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-08', 'Iuran Wartini (3207051503890013) - Juni 2026'),
(28, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-09', 'Iuran Dwi Santoso (3208121505790014) - Juni 2026'),
(29, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-10', 'Iuran Sugiyanti (3208121505810015) - Juni 2026'),
(30, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-10', 'Iuran Joko Purnomo (3201141506870016) - Juni 2026'),
(31, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-11', 'Iuran Sularsih (3201141507920017) - Juni 2026'),
(32, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-12', 'Iuran Hendra Pratama (3201141501880018) - Juni 2026'),
(33, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-13', 'Iuran Surati (3201141503910019) - Juni 2026'),
(34, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-14', 'Iuran Rizky Maulana (3207051505830020) - Juni 2026'),
(35, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-15', 'Iuran Rukayah (3207051505910021) - Juni 2026'),
(36, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-15', 'Iuran Bambang Suryadi (3207051507890022) - Juni 2026'),
(37, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-16', 'Iuran Sugiyanti (3208121503840023) - Juni 2026'),
(38, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-17', 'Iuran Kasmini (3208121505920024) - Juni 2026'),
(41, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-19', 'Iuran Fajar Kurniawan (3174031503920027) - Juni 2026'),
(42, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-20', 'Iuran Lastri (3210011505890028) - Juni 2026'),
(43, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-20', 'Iuran Ahmad Fauzi (3210011504910029) - Juni 2026'),
(44, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-21', 'Iuran Ngatemi (3210011502930030) - Juni 2026'),
(45, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-21', 'Iuran Eko Saputra (3326011503880031) - Juni 2026'),
(46, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-22', 'Iuran Sutinah (3326011505920032) - Juni 2026'),
(47, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-22', 'Iuran Rudi Hermawan (3326011507860033) - Juni 2026'),
(48, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-22', 'Iuran Muyasaroh (3525011508910034) - Juni 2026'),
(49, 'pemasukan', 'Iuran Kas Bulanan', 50000, '2026-06-22', 'Iuran Teguh Wibowo (3525011506890035) - Juni 2026');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `penulis` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tanggal`, `penulis`) VALUES
(1, 'Rapat Bulanan RT 09', 'Diberitahukan kepada seluruh warga RT 09 bahwa rapat bulanan akan dilaksanakan pada hari Sabtu, 14 Juni 2025 pukul 19.30 WIB di Balai Warga. Dimohon hadir tepat waktu. Agenda: Laporan keuangan bulan Mei, pembahasan jadwal kerja bakti, dan rencana perayaan HUT RI.', '2026-06-08', 'Ketua RT'),
(3, 'Pemberitahuan Pemadaman Listrik', 'Berdasarkan informasi dari PLN, akan terjadi pemadaman listrik bergilir pada hari Rabu, 18 Juni 2025 pukul 09.00-14.00 WIB untuk wilayah Petukangan Utara. Mohon persiapan masing-masing.', '2026-06-15', 'Ketua RT');

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

CREATE TABLE `pengurus` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `tugas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengurus`
--

INSERT INTO `pengurus` (`id`, `nama`, `jabatan`, `no_wa`, `tugas`) VALUES
(1, 'Rudi Rustam', 'Ketua RT', '6281513758266', 'Memimpin dan mengkoordinasikan seluruh kegiatan RT'),
(2, 'Bambang Suryanto', 'Wakil Ketua', '6281234567002', 'Mendampingi dan mewakili Ketua RT'),
(3, ' Agus Salim', 'Sekretaris', '6281234567003', 'Mengelola surat-menyurat dan administrasi RT'),
(4, 'Ust Samsudin', 'Bendahara', '6281234567004', 'Mengelola keuangan dan iuran kas RT');

-- --------------------------------------------------------

--
-- Table structure for table `saran`
--

CREATE TABLE `saran` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT '',
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `balasan` text DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `saran`
--

INSERT INTO `saran` (`id`, `nama`, `isi`, `tanggal`, `balasan`) VALUES
(1, 'Warga Blok A', 'Mohon penambahan lampu penerangan jalan di gang 3, sering gelap saat malam hari.', '2026-06-01', 'Terima kasih sarannya. Kami akan usulkan ke kelurahan untuk penambahan lampu.'),
(2, '', 'Jadwal ronda sebaiknya dikirim lewat grup WhatsApp supaya tidak lupa.', '2026-06-05', ''),
(3, 'Ibu Ratna', 'Apakah bisa dibuatkan pos sampah organik dan anorganik di setiap gang?', '2026-06-09', 'Ide bagus, akan kami bahas di rapat bulan ini.'),
(4, 'resi', 'pak saya ada kehilangan motor semalem di rumah nya pak abdul', '2026-04-22', ''),
(5, 'resi', 'pak saya ada kehilangan motor semalem di rumah nya pak abdul', '2026-04-22', ''),
(6, 'resi', 'pak saya ada kehilangan motor semalem di rumah nya pak abdul', '2026-04-22', ''),
(7, 'resi', 'pak saya ada kehilangan motor semalem di rumah nya pak abdul', '2026-04-22', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pengurus','bendahara','warga') NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_kk` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama`, `no_kk`) VALUES
(1, 'pengurus', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengurus', 'Rudi Rustam', NULL),
(3, 'bendahara', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bendahara', 'Sri Wahyuni', NULL),
(4, 'warga', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'warga', 'Dwi Santoso', '3210012305780001');

-- --------------------------------------------------------

--
-- Table structure for table `warga`
--

CREATE TABLE `warga` (
  `id` int(11) NOT NULL,
  `no_kk` varchar(20) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `kepala_keluarga` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `nominal_iuran` int(11) DEFAULT 25000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `warga`
--

INSERT INTO `warga` (`id`, `no_kk`, `nik`, `kepala_keluarga`, `alamat`, `no_hp`, `nominal_iuran`) VALUES
(13, '3210012305780001', '3210010505782341', 'Suparman', 'Jl. Petukangan Utara RT09/01 No. 1', '081234567890', 50000),
(14, '3210012305780002', '3210014602821452', 'Nurhasanah', 'Jl. Petukangan Utara RT09/01 No. 2', '081234567891', 50000),
(15, '3174031508790003', '3174031208798743', 'Wahyu Hidayat', 'Jl. Petukangan Utara RT09/01 No. 3', '081234567892', 50000),
(16, '3204121506910004', '3204121806913214', 'Sumarni', 'Jl. Petukangan Utara RT09/01 No. 4', '081234567893', 50000),
(17, '3204121503850005', '3204125103856575', 'Mulyono', 'Jl. Petukangan Utara RT09/01 No. 5', '081234567894', 50000),
(18, '3326011504880006', '3326010704889216', 'Siti Aisyah', 'Jl. Petukangan Utara RT09/01 No. 6', '081234567895', 50000),
(19, '3326011505920007', '3326014205927337', 'Parmin', 'Jl. Petukangan Utara RT09/01 No. 7', '081234567896', 50000),
(20, '3201141501790008', '3201141501791238', 'Sartini', 'Jl. Petukangan Utara RT09/01 No. 8', '081234567897', 50000),
(21, '3525011502860009', '3525012202864329', 'Suyatno', 'Jl. Petukangan Utara RT09/01 No. 9', '081234567898', 50000),
(22, '3525011506910010', '3525011206912340', 'Karsiyem', 'Jl. Petukangan Utara RT09/01 No. 10', '081234567899', 50000),
(23, '3207051503830011', '3207050903835541', 'Dwi Santoso', 'Jl. Petukangan Utara RT09/01 No. 11', '081234567800', 50000),
(24, '3207051504910012', '3207051804918762', 'Marwiyah', 'Jl. Petukangan Utara RT09/01 No. 12', '081234567801', 50000),
(25, '3207051503890013', '3207054703896573', 'Heru Prasetyo', 'Jl. Petukangan Utara RT09/01 No. 13', '081234567802', 50000),
(26, '3208121505790014', '3208122105791234', 'Nurjanah', 'Jl. Petukangan Utara RT09/01 No. 14', '081234567803', 50000),
(27, '3208121505810015', '3208124205818765', 'Agus Widodo', 'Jl. Petukangan Utara RT09/01 No. 15', '081234567804', 50000),
(28, '3201141506870016', '3201140506872346', 'Wartini', 'Jl. Petukangan Utara RT09/01 No. 16', '081234567805', 50000),
(29, '3201141507920017', '3201144707928767', 'Bambang Suryadi', 'Jl. Petukangan Utara RT09/01 No. 17', '081234567806', 50000),
(30, '3201141501880018', '3201141801881238', 'Sugiyanti', 'Jl. Petukangan Utara RT09/01 No. 18', '081234567807', 50000),
(31, '3201141503910019', '3201145103918769', 'Joko Purnomo', 'Jl. Petukangan Utara RT09/01 No. 19', '081234567808', 50000),
(32, '3207051505830020', '3207052005832340', 'Sularsih', 'Jl. Petukangan Utara RT09/01 No. 20', '081234567809', 50000),
(33, '3207051505910021', '3207054305918761', 'Hendra Pratama', 'Jl. Petukangan Utara RT09/01 No. 21', '081234567810', 50000),
(34, '3207051507890022', '3207051207891232', 'Surati', 'Jl. Petukangan Utara RT09/01 No. 22', '081234567811', 50000),
(35, '3208121503840023', '3208122503848763', 'Rizky Maulana', 'Jl. Petukangan Utara RT09/01 No. 23', '081234567812', 50000),
(36, '3208121505920024', '3208125605921234', 'Rukayah', 'Jl. Petukangan Utara RT09/01 No. 24', '081234567813', 50000),
(37, '3174031502910025', '3174030802918765', 'Andri Setiawan', 'Jl. Petukangan Utara RT09/01 No. 25', '081234567814', 50000),
(38, '3174031506880026', '3174031806881236', 'Kasmini', 'Jl. Petukangan Utara RT09/01 No. 26', '081234567815', 50000),
(39, '3174031503920027', '3174034203928767', 'Fajar Kurniawan', 'Jl. Petukangan Utara RT09/01 No. 27', '081234567816', 50000),
(40, '3210011505890028', '3210011105891238', 'Lastri', 'Jl. Petukangan Utara RT09/01 No. 28', '081234567817', 50000),
(41, '3210011504910029', '3210015104918769', 'Ahmad Fauzi', 'Jl. Petukangan Utara RT09/01 No. 29', '081234567818', 50000),
(42, '3210011502930030', '3210012002931230', 'Ngatemi', 'Jl. Petukangan Utara RT09/01 No. 30', '081234567819', 50000),
(43, '3326011503880031', '3326011403888761', 'Eko Saputra', 'Jl. Petukangan Utara RT09/01 No. 31', '081234567820', 50000),
(44, '3326011505920032', '3326015205921232', 'Sutinah', 'Jl. Petukangan Utara RT09/01 No. 32', '081234567821', 50000),
(45, '3326011507860033', '3326012307868763', 'Rudi Hermawan', 'Jl. Petukangan Utara RT09/01 No. 33', '081234567822', 50000),
(46, '3525011508910034', '3525010508911234', 'Muyasaroh', 'Jl. Petukangan Utara RT09/01 No. 34', '081234567823', 50000),
(47, '3525011506890035', '3525014706898765', 'Teguh Wibowo', 'Jl. Petukangan Utara RT09/01 No. 35', '081234567824', 50000),
(48, '3525011505930036', '3525011805931236', 'Jariyah', 'Jl. Petukangan Utara RT09/01 No. 36', '081234567825', 50000),
(49, '3525011502850037', '3525015302858767', 'Yudi Prasetya', 'Jl. Petukangan Utara RT09/01 No. 37', '081234567826', 50000),
(50, '3525011503880038', '3525011003881238', 'Samini', 'Jl. Petukangan Utara RT09/01 No. 38', '081234567827', 50000),
(51, '3204121507920039', '3204122507928769', 'Darmawan', 'Jl. Petukangan Utara RT09/01 No. 39', '081234567828', 50000),
(52, '3204121505910040', '3204124205911230', 'Painem', 'Jl. Petukangan Utara RT09/01 No. 40', '081234567829', 50000),
(53, '3204121502930041', '3204121802938761', 'Sutrisno', 'Jl. Petukangan Utara RT09/01 No. 41', '081234567830', 50000),
(54, '3207051503890042', '3207050103891232', 'Siti Julaeha', 'Jl. Petukangan Utara RT09/01 No. 42', '081234567831', 50000),
(55, '3207051505920043', '3207054705928763', 'Sugeng', 'Jl. Petukangan Utara RT09/01 No. 43', '081234567832', 50000),
(56, '3207051502910044', '3207051202911234', 'Waginem', 'Jl. Petukangan Utara RT09/01 No. 44', '081234567833', 50000),
(57, '3208121503880045', '3208122503888765', 'Kasman', 'Jl. Petukangan Utara RT09/01 No. 45', '081234567834', 50000),
(58, '3208121505910046', '3208125305911236', 'Nasiyah', 'Jl. Petukangan Utara RT09/01 No. 46', '081234567835', 50000),
(59, '3201141506920047', '3201140806928767', 'Sukirman', 'Jl. Petukangan Utara RT09/01 No. 47', '081234567836', 50000),
(60, '3201141502930048', '3201141802931238', 'Suyatmi', 'Jl. Petukangan Utara RT09/01 No. 48', '081234567837', 50000),
(61, '3201141503910049', '3201145203918769', 'Warsono', 'Jl. Petukangan Utara RT09/01 No. 49', '081234567838', 50000),
(62, '3174031505890050', '3174031105891230', 'Aminah', 'Jl. Petukangan Utara RT09/01 No. 50', '081234567839', 50000),
(63, '3174031506920051', '3174034706928761', 'Satiman', 'Jl. Petukangan Utara RT09/01 No. 51', '081234567840', 50000),
(64, '3174031502910052', '3174032502911232', 'Tukiyem', 'Jl. Petukangan Utara RT09/01 No. 52', '081234567841', 50000),
(65, '3210011505880053', '3210011405888763', 'Gimin', 'Jl. Petukangan Utara RT09/01 No. 53', '081234567842', 50000),
(66, '3210011503920054', '3210015303921234', 'Sumiati', 'Jl. Petukangan Utara RT09/01 No. 54', '081234567843', 50000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `iuran`
--
ALTER TABLE `iuran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_warga_bulan_tahun` (`warga_id`,`bulan`,`tahun`);

--
-- Indexes for table `keuangan`
--
ALTER TABLE `keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saran`
--
ALTER TABLE `saran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_kk` (`no_kk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `iuran`
--
ALTER TABLE `iuran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=239;

--
-- AUTO_INCREMENT for table `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `saran`
--
ALTER TABLE `saran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `warga`
--
ALTER TABLE `warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `iuran`
--
ALTER TABLE `iuran`
  ADD CONSTRAINT `iuran_ibfk_1` FOREIGN KEY (`warga_id`) REFERENCES `warga` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
