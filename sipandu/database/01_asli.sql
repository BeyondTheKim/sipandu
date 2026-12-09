-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2026 at 03:16 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pelaporan_fasilitas_kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id_fasilitas` int NOT NULL,
  `id_lokasi` int NOT NULL,
  `id_jenis` int NOT NULL,
  `kode_fasilitas` varchar(20) NOT NULL,
  `nama_fasilitas` varchar(60) NOT NULL,
  `kondisi` enum('baik','rusak','perbaikan') DEFAULT 'baik',
  `keterangan` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jenis_fasilitas`
--

CREATE TABLE `jenis_fasilitas` (
  `id_jenis` int NOT NULL,
  `nama_jenis` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jenis_fasilitas`
--

INSERT INTO `jenis_fasilitas` (`id_jenis`, `nama_jenis`) VALUES
(1, 'AC'),
(2, 'Proyektor'),
(3, 'Komputer'),
(4, 'Laptop'),
(5, 'Monitor'),
(6, 'Lampu'),
(7, 'Kipas Angin'),
(8, 'Meja'),
(9, 'Kursi'),
(10, 'Pintu'),
(11, 'Jendela'),
(12, 'Stop Kontak'),
(13, 'Kabel Jaringan'),
(14, 'Router'),
(15, 'Switch'),
(16, 'Printer'),
(17, 'CCTV'),
(18, 'Sound System'),
(19, 'Pompa Air'),
(20, 'Kran Air'),
(21, 'Toilet'),
(22, 'Lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_kerusakan`
--

CREATE TABLE `kategori_kerusakan` (
  `id_kategori_kerusakan` int NOT NULL,
  `nama_kerusakan` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori_kerusakan`
--

INSERT INTO `kategori_kerusakan` (`id_kategori_kerusakan`, `nama_kerusakan`) VALUES
(1, 'Kerusakan Elektronik'),
(2, 'Kerusakan Listrik'),
(3, 'Kerusakan Fisik'),
(4, 'Kerusakan Jaringan'),
(5, 'Kerusakan Mekanis'),
(6, 'Kerusakan Sanitasi'),
(7, 'Kerusakan Lainnya');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_lokasi`
--

CREATE TABLE `kategori_lokasi` (
  `id_kategori_lokasi` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori_lokasi`
--

INSERT INTO `kategori_lokasi` (`id_kategori_lokasi`, `nama_kategori`) VALUES
(1, 'Ruang Perkuliahan & Praktikum'),
(2, 'Ruang Pimpinan & Manajemen'),
(3, 'Biro, Lembaga & Administrasi'),
(4, 'Fasilitas Penunjang & Kreativitas'),
(5, 'Fasilitas Umum');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int NOT NULL,
  `id_kategori_lokasi` int NOT NULL,
  `nama_lokasi` varchar(60) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `id_kategori_lokasi`, `nama_lokasi`, `keterangan`) VALUES
(1, 1, 'Lokal 2.1', NULL),
(2, 1, 'Lokal 2.2', NULL),
(3, 1, 'Lokal 2.3', NULL),
(4, 1, 'Lokal 2.4', NULL),
(5, 1, 'Lokal 2.5', NULL),
(6, 1, 'Lokal 3.1', NULL),
(7, 1, 'Lokal 3.2', NULL),
(8, 1, 'Lokal 3.3', NULL),
(9, 1, 'Lokal 3.4', NULL),
(10, 1, 'Lokal 3.5', NULL),
(11, 1, 'Laboratorium Aplikasi', NULL),
(12, 1, 'Laboratorium Jaringan', NULL),
(13, 1, 'Laboratorium Multimedia', NULL),
(14, 1, 'Laboratorium Pemrograman', NULL),
(15, 1, 'Laboratorium Perangkat Keras', NULL),
(16, 1, 'Laboratorium Robotika', NULL),
(17, 1, 'Ruang Peradilan Semu', NULL),
(18, 2, 'Ruang Ketua Yayasan', NULL),
(19, 2, 'Ruang Rektor', NULL),
(20, 2, 'Ruang Wakil Rektor 1', NULL),
(21, 2, 'Sekretaris Rektorat', NULL),
(22, 2, 'Ruang Kaprodi FEB', NULL),
(23, 2, 'Ruang Kaprodi Hukum', NULL),
(24, 2, 'Ruang Kaprodi FILKOM', NULL),
(25, 2, 'Ruang Rapat', NULL),
(26, 3, 'BAAK', NULL),
(27, 3, 'Biro Administrasi Umum dan Keuangan', NULL),
(28, 3, 'Biro Humas dan Kerja Sama', NULL),
(29, 3, 'Badan Pengembangan Mutu dan Kode Etik', NULL),
(30, 3, 'Satuan Pengawas Internal', NULL),
(31, 3, 'Ruang Pusat Penelitian dan Pengabdian Masyarakat', NULL),
(32, 3, 'Logistik dan Sarpras', NULL),
(33, 3, 'Ruang Arsip', NULL),
(34, 4, 'Auditorium', NULL),
(35, 4, 'Aula', NULL),
(36, 4, 'Perpustakaan', NULL),
(37, 4, 'Ruang Podcast', NULL),
(38, 4, 'Klinik dan Bimbingan Konseling', NULL),
(39, 5, 'Masjid', NULL),
(40, 5, 'Toilet', NULL),
(41, 5, 'Parkiran', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `nomor_urut_pengguna`
--

CREATE TABLE `nomor_urut_pengguna` (
  `id` int NOT NULL,
  `nilai` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nomor_urut_pengguna`
--

INSERT INTO `nomor_urut_pengguna` (`id`, `nilai`) VALUES
(1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id_pengaduan` int NOT NULL,
  `kode_pengaduan` varchar(32) DEFAULT NULL,
  `id_pengguna` varchar(10) NOT NULL,
  `id_fasilitas` int NOT NULL,
  `id_kategori_kerusakan` int NOT NULL,
  `id_status` int NOT NULL DEFAULT '1',
  `deskripsi` text NOT NULL,
  `foto` varchar(150) DEFAULT NULL,
  `tanggal_lapor` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Triggers `pengaduan`
--
DELIMITER $$
CREATE TRIGGER `trg_kode_pengaduan` BEFORE INSERT ON `pengaduan` FOR EACH ROW BEGIN

    IF NEW.kode_pengaduan IS NULL
       OR NEW.kode_pengaduan = '' THEN

        SET NEW.kode_pengaduan = CONCAT(
            'PGD-',
            DATE_FORMAT(NOW(), '%y%m%d'),
            '-',
            UPPER(
                SUBSTRING(
                    REPLACE(UUID(), '-', ''),
                    1,
                    8
                )
            )
        );

    END IF;

END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_pengaduan_baru` AFTER INSERT ON `pengaduan` FOR EACH ROW BEGIN

    INSERT INTO riwayat_status (
        id_pengaduan,
        id_status,
        id_pengguna,
        catatan
    )
    VALUES (
        NEW.id_pengaduan,
        NEW.id_status,
        NULL,
        'Pengaduan berhasil dibuat'
    );

END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_update_status` AFTER UPDATE ON `pengaduan` FOR EACH ROW BEGIN

    IF NOT (OLD.id_status <=> NEW.id_status) THEN

        INSERT INTO riwayat_status (
            id_pengaduan,
            id_status,
            id_pengguna,
            catatan
        )
        VALUES (
            NEW.id_pengaduan,
            NEW.id_status,
            @id_pengguna_aktif,
            CONCAT(
                'Status berubah dari ID ',
                OLD.id_status,
                ' menjadi ID ',
                NEW.id_status
            )
        );

    END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` varchar(10) NOT NULL,
  `nama` varchar(60) NOT NULL,
  `email` varchar(50) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('mahasiswa','dosen','tenaga_kependidikan','admin','petugas') NOT NULL DEFAULT 'mahasiswa',
  `tanggal_daftar` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `no_hp`, `password`, `role`, `tanggal_daftar`) VALUES
('P001', 'Difa Juna Lova', 'difa@gmail.com', '081234567890', 'kucingcomel1', 'mahasiswa', '2026-12-06 20:57:19'),
('P002', 'Andi Saputra', 'andi@yahoo.com', '081234567891', 'kucingcomel', 'dosen', '2026-12-06 20:57:19');

--
-- Triggers `pengguna`
--
DELIMITER $$
CREATE TRIGGER `trg_id_pengguna` BEFORE INSERT ON `pengguna` FOR EACH ROW BEGIN

    IF NEW.id_pengguna IS NULL
       OR NEW.id_pengguna = '' THEN

        UPDATE nomor_urut_pengguna
        SET nilai = LAST_INSERT_ID(nilai + 1)
        WHERE id = 1;

        SET NEW.id_pengguna = CONCAT(
            'P',
            LPAD(LAST_INSERT_ID(), 3, '0')
        );

    END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status`
--

CREATE TABLE `riwayat_status` (
  `id_riwayat` int NOT NULL,
  `id_pengaduan` int NOT NULL,
  `id_status` int NOT NULL,
  `id_pengguna` varchar(10) DEFAULT NULL,
  `catatan` varchar(150) DEFAULT NULL,
  `tanggal_perubahan` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `status_pengaduan`
--

CREATE TABLE `status_pengaduan` (
  `id_status` int NOT NULL,
  `nama_status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `status_pengaduan`
--

INSERT INTO `status_pengaduan` (`id_status`, `nama_status`) VALUES
(1, 'Menunggu'),
(2, 'Diverifikasi'),
(3, 'Diproses'),
(4, 'Selesai'),
(5, 'Ditolak');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id_tanggapan` int NOT NULL,
  `id_pengaduan` int NOT NULL,
  `id_pengguna` varchar(10) NOT NULL,
  `isi_tanggapan` text NOT NULL,
  `tanggal_tanggapan` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daftar_fasilitas`
-- (See below for the actual view)
--
CREATE TABLE `v_daftar_fasilitas` (
`id_fasilitas` int
,`kode_fasilitas` varchar(20)
,`nama_fasilitas` varchar(60)
,`nama_jenis` varchar(40)
,`nama_lokasi` varchar(60)
,`nama_kategori` varchar(50)
,`kondisi` enum('baik','rusak','perbaikan')
,`keterangan` varchar(150)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_detail_pengaduan`
-- (See below for the actual view)
--
CREATE TABLE `v_detail_pengaduan` (
`id_pengaduan` int
,`kode_pengaduan` varchar(32)
,`id_pengguna` varchar(10)
,`nama_pelapor` varchar(60)
,`email_pelapor` varchar(50)
,`no_hp_pelapor` varchar(15)
,`nama_fasilitas` varchar(60)
,`nama_jenis` varchar(40)
,`nama_lokasi` varchar(60)
,`nama_kerusakan` varchar(40)
,`deskripsi` text
,`foto` varchar(150)
,`nama_status` varchar(30)
,`tanggal_lapor` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_rekap_pengaduan`
-- (See below for the actual view)
--
CREATE TABLE `v_rekap_pengaduan` (
`id_status` int
,`nama_status` varchar(30)
,`jumlah_pengaduan` bigint
);

-- --------------------------------------------------------

--
-- Structure for view `v_daftar_fasilitas`
--
DROP TABLE IF EXISTS `v_daftar_fasilitas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daftar_fasilitas`  AS SELECT `f`.`id_fasilitas` AS `id_fasilitas`, `f`.`kode_fasilitas` AS `kode_fasilitas`, `f`.`nama_fasilitas` AS `nama_fasilitas`, `jf`.`nama_jenis` AS `nama_jenis`, `l`.`nama_lokasi` AS `nama_lokasi`, `kl`.`nama_kategori` AS `nama_kategori`, `f`.`kondisi` AS `kondisi`, `f`.`keterangan` AS `keterangan` FROM (((`fasilitas` `f` join `jenis_fasilitas` `jf` on((`f`.`id_jenis` = `jf`.`id_jenis`))) join `lokasi` `l` on((`f`.`id_lokasi` = `l`.`id_lokasi`))) join `kategori_lokasi` `kl` on((`l`.`id_kategori_lokasi` = `kl`.`id_kategori_lokasi`)))  ;

-- --------------------------------------------------------

--
-- Structure for view `v_detail_pengaduan`
--
DROP TABLE IF EXISTS `v_detail_pengaduan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_detail_pengaduan`  AS SELECT `p`.`id_pengaduan` AS `id_pengaduan`, `p`.`kode_pengaduan` AS `kode_pengaduan`, `u`.`id_pengguna` AS `id_pengguna`, `u`.`nama` AS `nama_pelapor`, `u`.`email` AS `email_pelapor`, `u`.`no_hp` AS `no_hp_pelapor`, `f`.`nama_fasilitas` AS `nama_fasilitas`, `jf`.`nama_jenis` AS `nama_jenis`, `l`.`nama_lokasi` AS `nama_lokasi`, `kk`.`nama_kerusakan` AS `nama_kerusakan`, `p`.`deskripsi` AS `deskripsi`, `p`.`foto` AS `foto`, `sp`.`nama_status` AS `nama_status`, `p`.`tanggal_lapor` AS `tanggal_lapor` FROM ((((((`pengaduan` `p` join `pengguna` `u` on((`p`.`id_pengguna` = `u`.`id_pengguna`))) join `fasilitas` `f` on((`p`.`id_fasilitas` = `f`.`id_fasilitas`))) join `jenis_fasilitas` `jf` on((`f`.`id_jenis` = `jf`.`id_jenis`))) join `lokasi` `l` on((`f`.`id_lokasi` = `l`.`id_lokasi`))) join `kategori_kerusakan` `kk` on((`p`.`id_kategori_kerusakan` = `kk`.`id_kategori_kerusakan`))) join `status_pengaduan` `sp` on((`p`.`id_status` = `sp`.`id_status`)))  ;

-- --------------------------------------------------------

--
-- Structure for view `v_rekap_pengaduan`
--
DROP TABLE IF EXISTS `v_rekap_pengaduan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_rekap_pengaduan`  AS SELECT `s`.`id_status` AS `id_status`, `s`.`nama_status` AS `nama_status`, count(`p`.`id_pengaduan`) AS `jumlah_pengaduan` FROM (`status_pengaduan` `s` left join `pengaduan` `p` on((`s`.`id_status` = `p`.`id_status`))) GROUP BY `s`.`id_status`, `s`.`nama_status``nama_status`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id_fasilitas`),
  ADD UNIQUE KEY `kode_fasilitas` (`kode_fasilitas`),
  ADD KEY `id_lokasi` (`id_lokasi`),
  ADD KEY `id_jenis` (`id_jenis`);

--
-- Indexes for table `jenis_fasilitas`
--
ALTER TABLE `jenis_fasilitas`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indexes for table `kategori_kerusakan`
--
ALTER TABLE `kategori_kerusakan`
  ADD PRIMARY KEY (`id_kategori_kerusakan`);

--
-- Indexes for table `kategori_lokasi`
--
ALTER TABLE `kategori_lokasi`
  ADD PRIMARY KEY (`id_kategori_lokasi`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`),
  ADD KEY `id_kategori_lokasi` (`id_kategori_lokasi`);

--
-- Indexes for table `nomor_urut_pengguna`
--
ALTER TABLE `nomor_urut_pengguna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`),
  ADD UNIQUE KEY `kode_pengaduan` (`kode_pengaduan`),
  ADD KEY `id_fasilitas` (`id_fasilitas`),
  ADD KEY `id_kategori_kerusakan` (`id_kategori_kerusakan`),
  ADD KEY `id_status` (`id_status`),
  ADD KEY `pengaduan_ibfk_1` (`id_pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_pengaduan` (`id_pengaduan`),
  ADD KEY `id_status` (`id_status`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `status_pengaduan`
--
ALTER TABLE `status_pengaduan`
  ADD PRIMARY KEY (`id_status`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id_tanggapan`),
  ADD KEY `id_pengaduan` (`id_pengaduan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id_fasilitas` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jenis_fasilitas`
--
ALTER TABLE `jenis_fasilitas`
  MODIFY `id_jenis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `kategori_kerusakan`
--
ALTER TABLE `kategori_kerusakan`
  MODIFY `id_kategori_kerusakan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kategori_lokasi`
--
ALTER TABLE `kategori_lokasi`
  MODIFY `id_kategori_lokasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id_lokasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id_pengaduan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  MODIFY `id_riwayat` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `status_pengaduan`
--
ALTER TABLE `status_pengaduan`
  MODIFY `id_status` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id_tanggapan` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD CONSTRAINT `fasilitas_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`),
  ADD CONSTRAINT `fasilitas_ibfk_2` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_fasilitas` (`id_jenis`);

--
-- Constraints for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD CONSTRAINT `lokasi_ibfk_1` FOREIGN KEY (`id_kategori_lokasi`) REFERENCES `kategori_lokasi` (`id_kategori_lokasi`);

--
-- Constraints for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `pengaduan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pengaduan_ibfk_2` FOREIGN KEY (`id_fasilitas`) REFERENCES `fasilitas` (`id_fasilitas`),
  ADD CONSTRAINT `pengaduan_ibfk_3` FOREIGN KEY (`id_kategori_kerusakan`) REFERENCES `kategori_kerusakan` (`id_kategori_kerusakan`),
  ADD CONSTRAINT `pengaduan_ibfk_4` FOREIGN KEY (`id_status`) REFERENCES `status_pengaduan` (`id_status`);

--
-- Constraints for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD CONSTRAINT `riwayat_status_ibfk_1` FOREIGN KEY (`id_pengaduan`) REFERENCES `pengaduan` (`id_pengaduan`),
  ADD CONSTRAINT `riwayat_status_ibfk_2` FOREIGN KEY (`id_status`) REFERENCES `status_pengaduan` (`id_status`),
  ADD CONSTRAINT `riwayat_status_ibfk_3` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL;

--
-- Constraints for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD CONSTRAINT `tanggapan_ibfk_1` FOREIGN KEY (`id_pengaduan`) REFERENCES `pengaduan` (`id_pengaduan`),
  ADD CONSTRAINT `tanggapan_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
