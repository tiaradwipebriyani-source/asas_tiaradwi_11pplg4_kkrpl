-- --------------------------------------------------------
-- Database lokal project PPLG
-- File ini merupakan salinan lokal; file jurusan.sql asli tetap dipertahankan.
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `jurusan_tiara`;
USE `jurusan_tiara`;

-- Tabel mata pelajaran dibuat terlebih dahulu karena tbl_guru
-- memiliki foreign key yang mengarah ke tbl_mapel.
CREATE TABLE IF NOT EXISTS `tbl_mapel` (
  `id_mapel` int NOT NULL,
  `nama_mapel` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_turkish_ci DEFAULT NULL,
  `kode_mapel` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_turkish_ci DEFAULT NULL,
  PRIMARY KEY (`id_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_turkish_ci;

CREATE TABLE IF NOT EXISTS `tbl_guru` (
  `id_guru` int NOT NULL,
  `nip` varchar(20) COLLATE utf8mb3_turkish_ci DEFAULT NULL,
  `nama_guru` varchar(100) COLLATE utf8mb3_turkish_ci DEFAULT NULL,
  `id_mapel` int DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb3_turkish_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb3_turkish_ci DEFAULT NULL,
  PRIMARY KEY (`id_guru`),
  KEY `FK_tbl_guru_tbl_mapel` (`id_mapel`),
  CONSTRAINT `FK_tbl_guru_tbl_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `tbl_mapel` (`id_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_turkish_ci;
