-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2026 at 04:35 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aras_slb`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil`
--

CREATE TABLE `hasil` (
  `id` int(11) NOT NULL,
  `pegawai_id` int(11) DEFAULT NULL,
  `nilai_akhir` double DEFAULT NULL,
  `ranking` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil`
--

INSERT INTO `hasil` (`id`, `pegawai_id`, `nilai_akhir`, `ranking`) VALUES
(1, 2, 0.036389528754352, 1),
(2, 3, 0.029938974546361, 14),
(3, 4, 0.028893211711541, 19),
(4, 5, 0.026469786797997, 29),
(5, 6, 0.029769698335651, 16),
(6, 7, 0.024932445456603, 32),
(7, 8, 0.024854702815211, 33),
(8, 9, 0.025842569381722, 31),
(9, 10, 0.033297093409595, 4),
(10, 11, 0.03323948270469, 5),
(11, 12, 0.031132557382418, 13),
(12, 13, 0.027366173684684, 25),
(13, 14, 0.031369087229212, 8),
(14, 15, 0.034860022224845, 3),
(15, 16, 0.028962944144095, 18),
(16, 17, 0.026545497332093, 28),
(17, 18, 0.031242190780927, 10),
(18, 19, 0.031155686079278, 12),
(19, 20, 0.027627287881968, 24),
(20, 21, 0.029553892445751, 17),
(21, 22, 0.026624317153354, 27),
(22, 23, 0.031469436003293, 7),
(23, 24, 0.026373820834148, 30),
(24, 25, 0.029773762550242, 15),
(25, 26, 0.022858365818874, 34),
(26, 27, 0.02829642954629, 21),
(27, 28, 0.028667353779855, 20),
(28, 29, 0.035036145295705, 2),
(29, 30, 0.031178346248997, 11),
(30, 31, 0.031297769378537, 9),
(31, 32, 0.028022848694065, 22),
(32, 33, 0.031937822050323, 6),
(33, 34, 0.027769173945505, 23),
(34, 35, 0.02725157560182, 26);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL,
  `nama_kriteria` varchar(100) DEFAULT NULL,
  `bobot` double DEFAULT NULL,
  `tipe` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama_kriteria`, `bobot`, `tipe`) VALUES
(1, 'Kedisiplinan', 0.18, 'benefit'),
(2, 'Tanggung Jawab', 0.17, 'benefit'),
(3, 'Kerja Sama', 0.15, 'benefit'),
(4, 'Pelayanan terhadap Peserta Didik Berkebutuhan Khusus', 0.18, 'benefit'),
(5, 'Kehadiran', 0.12, 'benefit'),
(6, 'Etika Kerja', 0.1, 'benefit'),
(7, 'Jumlah Pelanggaran Disiplin', 0.05, 'cost'),
(8, 'Ketidakhadiran Tanpa Keterangan', 0.05, 'cost');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nip`, `nama`, `jabatan`) VALUES
(1, '196708131992031009', 'ATANG SUPRIATNA, S.Pd., M.Si', 'Kepala Sekolah'),
(2, '198610012032211007', 'HATIF MAULANI SHIDIQ, S.E., S.Pd', 'Guru'),
(3, '198805242023212030', 'YUNI MEILANI, S.Pd', 'Guru'),
(4, '199210262024212021', 'AAS NURASYIAH, S.Pd', 'Guru'),
(5, '199701182024212028', 'TIKA NURFARIN, S.Pd', 'Guru'),
(6, '199006112024212026', 'DEWI ASRI JUNAR, M.Pd', 'Guru'),
(7, '199301042024212026', 'RESNI, S.Pd', 'Guru'),
(8, '199206162024212026', 'ANIKAH SORAYA, S.Pd', 'Guru'),
(9, '198510082024211009', 'HENDI ICHWANUDIN, H., S.Pd', 'Guru'),
(10, '199002052024212023', 'FENI HERMAYANTI, S.Pd', 'Guru'),
(11, '198212162024211006', 'DERI MAULANA, S.Pd', 'Guru'),
(12, '19922022024212024', 'LULU ULFA ALFINI, S.Pd', 'Guru'),
(13, '197109032024212003', 'WAHYUNI, S.Pd', 'Guru'),
(14, '198711162024212009', 'EMA NURHAMI SUKIRNA, S.Pd', 'Guru'),
(15, '197009012024211001', 'ASEP HENDRA GUNAWAN, S.Pd', 'Guru'),
(16, '1839769670300002', 'MOCHAMED REZHA, S.Pd', 'Guru'),
(17, '1445767672110003', 'HENDI NUGRAHA, S.Pd', 'Guru'),
(18, '2163778679130003', 'FARID SETYARACHMAN, S.Pd', 'Guru'),
(19, NULL, 'ELLIE ROSILAWATI RUSTIKA, S.Pd', 'Guru'),
(20, NULL, 'YUSTIADI YUSUP, S.Pd', 'Guru'),
(21, NULL, 'ANGGI NOWIAWATI, S.Pd', 'Guru'),
(22, NULL, 'RUBEN GUNTAR PRATAMA, S.H', 'Tata Usaha'),
(23, NULL, 'LULU RATNA DEWI, S.M', 'Tata Usaha'),
(24, NULL, 'ISMAIL MACHDAR', 'Tata Usaha'),
(25, NULL, 'RYEKA SUKMA AGUSTIN, S.Ak', 'Tata Usaha'),
(26, NULL, 'ENDAH WAHYUNINGSIH', 'Tata Usaha'),
(27, NULL, 'SHARAH DILLA AINNAYA', 'Tata Usaha'),
(28, NULL, 'HANIFAH NURAENI AWALIAH', 'Tata Usaha'),
(29, NULL, 'RUDI SOFYAN, S.Kom', 'Tata Usaha'),
(30, NULL, 'NOVIA FITRIANI SURYADI', 'Tata Usaha'),
(31, NULL, 'AHMAD NURAHMAN, S.Pd', 'Tata Usaha'),
(32, NULL, 'IWAN RUSWANDI', 'Tenaga Kebersihan'),
(33, NULL, 'DERI FIRDAUS', 'Tenaga Keamanan'),
(34, NULL, 'MUCHAMAD BUDIYANTO', 'Tenaga Keamanan'),
(35, NULL, 'SUHENDRANTO', 'Tenaga Keamanan');

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id` int(11) NOT NULL,
  `pegawai_id` int(11) DEFAULT NULL,
  `kriteria_id` int(11) DEFAULT NULL,
  `nilai` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id`, `pegawai_id`, `kriteria_id`, `nilai`) VALUES
(1, 2, 1, 5),
(2, 2, 2, 5),
(3, 2, 3, 5),
(4, 2, 4, 5),
(5, 2, 5, 3),
(6, 2, 6, 5),
(7, 2, 7, 1),
(8, 2, 8, 1),
(9, 3, 1, 5),
(10, 3, 2, 3),
(11, 3, 3, 5),
(12, 3, 4, 4),
(13, 3, 5, 3),
(14, 3, 6, 5),
(15, 3, 7, 2),
(16, 3, 8, 2),
(17, 4, 1, 4),
(18, 4, 2, 4),
(19, 4, 3, 3),
(20, 4, 4, 4),
(21, 4, 5, 3),
(22, 4, 6, 3),
(23, 4, 7, 1),
(24, 4, 8, 1),
(25, 5, 1, 5),
(26, 5, 2, 4),
(27, 5, 3, 5),
(28, 5, 4, 3),
(29, 5, 5, 3),
(30, 5, 6, 4),
(31, 5, 7, 0),
(32, 5, 8, 0),
(33, 6, 1, 3),
(34, 6, 2, 3),
(35, 6, 3, 5),
(36, 6, 4, 3),
(37, 6, 5, 5),
(38, 6, 6, 4),
(39, 6, 7, 1),
(40, 6, 8, 1),
(41, 7, 1, 3),
(42, 7, 2, 3),
(43, 7, 3, 3),
(44, 7, 4, 4),
(45, 7, 5, 5),
(46, 7, 6, 4),
(47, 7, 7, 0),
(48, 7, 8, 2),
(49, 8, 1, 4),
(50, 8, 2, 3),
(51, 8, 3, 4),
(52, 8, 4, 3),
(53, 8, 5, 3),
(54, 8, 6, 5),
(55, 8, 7, 0),
(56, 8, 8, 2),
(57, 9, 1, 4),
(58, 9, 2, 5),
(59, 9, 3, 3),
(60, 9, 4, 3),
(61, 9, 5, 4),
(62, 9, 6, 5),
(63, 9, 7, 0),
(64, 9, 8, 0),
(65, 10, 1, 5),
(66, 10, 2, 5),
(67, 10, 3, 3),
(68, 10, 4, 4),
(69, 10, 5, 5),
(70, 10, 6, 5),
(71, 10, 7, 2),
(72, 10, 8, 1),
(73, 11, 1, 5),
(74, 11, 2, 4),
(75, 11, 3, 4),
(76, 11, 4, 5),
(77, 11, 5, 5),
(78, 11, 6, 5),
(79, 11, 7, 2),
(80, 11, 8, 2),
(81, 12, 1, 3),
(82, 12, 2, 5),
(83, 12, 3, 4),
(84, 12, 4, 4),
(85, 12, 5, 5),
(86, 12, 6, 4),
(87, 12, 7, 2),
(88, 12, 8, 1),
(89, 13, 1, 3),
(90, 13, 2, 4),
(91, 13, 3, 4),
(92, 13, 4, 3),
(93, 13, 5, 3),
(94, 13, 6, 3),
(95, 13, 7, 1),
(96, 13, 8, 1),
(97, 14, 1, 4),
(98, 14, 2, 4),
(99, 14, 3, 5),
(100, 14, 4, 3),
(101, 14, 5, 4),
(102, 14, 6, 4),
(103, 14, 7, 1),
(104, 14, 8, 1),
(105, 15, 1, 5),
(106, 15, 2, 5),
(107, 15, 3, 5),
(108, 15, 4, 5),
(109, 15, 5, 5),
(110, 15, 6, 4),
(111, 15, 7, 2),
(112, 15, 8, 2),
(113, 16, 1, 5),
(114, 16, 2, 4),
(115, 16, 3, 3),
(116, 16, 4, 3),
(117, 16, 5, 3),
(118, 16, 6, 5),
(119, 16, 7, 1),
(120, 16, 8, 2),
(121, 17, 1, 4),
(122, 17, 2, 4),
(123, 17, 3, 4),
(124, 17, 4, 3),
(125, 17, 5, 5),
(126, 17, 6, 3),
(127, 17, 7, 2),
(128, 17, 8, 0),
(129, 18, 1, 5),
(130, 18, 2, 4),
(131, 18, 3, 5),
(132, 18, 4, 5),
(133, 18, 5, 3),
(134, 18, 6, 5),
(135, 18, 7, 2),
(136, 18, 8, 0),
(137, 19, 1, 4),
(138, 19, 2, 4),
(139, 19, 3, 3),
(140, 19, 4, 5),
(141, 19, 5, 4),
(142, 19, 6, 3),
(143, 19, 7, 1),
(144, 19, 8, 1),
(145, 20, 1, 5),
(146, 20, 2, 4),
(147, 20, 3, 4),
(148, 20, 4, 3),
(149, 20, 5, 4),
(150, 20, 6, 4),
(151, 20, 7, 2),
(152, 20, 8, 0),
(153, 21, 1, 4),
(154, 21, 2, 4),
(155, 21, 3, 4),
(156, 21, 4, 4),
(157, 21, 5, 4),
(158, 21, 6, 3),
(159, 21, 7, 2),
(160, 21, 8, 1),
(161, 22, 1, 3),
(162, 22, 2, 4),
(163, 22, 3, 4),
(164, 22, 4, 5),
(165, 22, 5, 5),
(166, 22, 6, 3),
(167, 22, 7, 0),
(168, 22, 8, 0),
(169, 23, 1, 5),
(170, 23, 2, 3),
(171, 23, 3, 4),
(172, 23, 4, 4),
(173, 23, 5, 3),
(174, 23, 6, 5),
(175, 23, 7, 1),
(176, 23, 8, 1),
(177, 24, 1, 5),
(178, 24, 2, 3),
(179, 24, 3, 3),
(180, 24, 4, 4),
(181, 24, 5, 3),
(182, 24, 6, 3),
(183, 24, 7, 1),
(184, 24, 8, 0),
(185, 25, 1, 3),
(186, 25, 2, 3),
(187, 25, 3, 5),
(188, 25, 4, 5),
(189, 25, 5, 5),
(190, 25, 6, 4),
(191, 25, 7, 0),
(192, 25, 8, 1),
(193, 26, 1, 4),
(194, 26, 2, 3),
(195, 26, 3, 4),
(196, 26, 4, 3),
(197, 26, 5, 3),
(198, 26, 6, 4),
(199, 26, 7, 0),
(200, 26, 8, 0),
(201, 27, 1, 3),
(202, 27, 2, 5),
(203, 27, 3, 4),
(204, 27, 4, 4),
(205, 27, 5, 4),
(206, 27, 6, 3),
(207, 27, 7, 1),
(208, 27, 8, 0),
(209, 28, 1, 5),
(210, 28, 2, 5),
(211, 28, 3, 3),
(212, 28, 4, 4),
(213, 28, 5, 5),
(214, 28, 6, 4),
(215, 28, 7, 0),
(216, 28, 8, 0),
(217, 29, 1, 5),
(218, 29, 2, 5),
(219, 29, 3, 5),
(220, 29, 4, 4),
(221, 29, 5, 3),
(222, 29, 6, 5),
(223, 29, 7, 1),
(224, 29, 8, 1),
(225, 30, 1, 4),
(226, 30, 2, 4),
(227, 30, 3, 5),
(228, 30, 4, 5),
(229, 30, 5, 3),
(230, 30, 6, 5),
(231, 30, 7, 0),
(232, 30, 8, 1),
(233, 31, 1, 5),
(234, 31, 2, 5),
(235, 31, 3, 4),
(236, 31, 4, 3),
(237, 31, 5, 3),
(238, 31, 6, 5),
(239, 31, 7, 1),
(240, 31, 8, 2),
(241, 32, 1, 3),
(242, 32, 2, 3),
(243, 32, 3, 5),
(244, 32, 4, 4),
(245, 32, 5, 3),
(246, 32, 6, 4),
(247, 32, 7, 1),
(248, 32, 8, 2),
(249, 33, 1, 5),
(250, 33, 2, 5),
(251, 33, 3, 3),
(252, 33, 4, 4),
(253, 33, 5, 5),
(254, 33, 6, 3),
(255, 33, 7, 1),
(256, 33, 8, 2),
(257, 34, 1, 3),
(258, 34, 2, 5),
(259, 34, 3, 3),
(260, 34, 4, 4),
(261, 34, 5, 4),
(262, 34, 6, 4),
(263, 34, 7, 0),
(264, 34, 8, 1),
(265, 35, 1, 3),
(266, 35, 2, 4),
(267, 35, 3, 3),
(268, 35, 4, 4),
(269, 35, 5, 4),
(270, 35, 6, 5),
(271, 35, 7, 0),
(272, 35, 8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=273;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
