-- Database Sistem Informasi Pengelolaan Donasi Panti Asuhan
-- Import lewat phpMyAdmin (tab Import) atau: mysql -u root -p < donasi_panti.sql

CREATE DATABASE IF NOT EXISTS `donasi_panti` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `donasi_panti`;

DROP TABLE IF EXISTS `donasi`;
DROP TABLE IF EXISTS `donatur`;
DROP TABLE IF EXISTS `users`;

-- Akun pengurus / admin
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data donatur
CREATE TABLE `donatur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data donasi (uang / barang), satu donatur banyak donasi
CREATE TABLE `donasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_donatur` int NOT NULL,
  `jenis` enum('uang','barang') NOT NULL,
  `tanggal` date NOT NULL,
  `nominal` bigint DEFAULT NULL,
  `metode` varchar(30) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_donatur` (`id_donatur`),
  CONSTRAINT `fk_donasi_donatur` FOREIGN KEY (`id_donatur`) REFERENCES `donatur` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data awal
-- Login: username admin / password admin123 (disimpan dengan md5 seperti di SIAKAD)
INSERT INTO `users` (`id`, `nama`, `username`, `password`) VALUES
(1, 'Pengurus Panti', 'admin', '0192023a7bbd73250516f069df18b500');

INSERT INTO `donatur` (`id`, `nama`, `alamat`, `no_hp`) VALUES
(1, 'Bapak Slamet Riyadi', 'Jl. Gatot Subroto No. 12, Purwokerto', '081234567801'),
(2, 'Ibu Siti Aminah', 'Jl. Overste Isdiman No. 5, Purwokerto', '081234567802'),
(3, 'Toko Sembako Berkah', 'Jl. Pasar Wage No. 21, Purwokerto', '081234567803'),
(4, 'Hamba Allah', 'Purwokerto', '081234567804'),
(5, 'Bapak Ahmad Fauzi', 'Jl. Karangwangkal No. 8, Purwokerto', '081234567805'),
(6, 'Ibu Dewi Lestari', 'Jl. Ahmad Yani No. 44, Purwokerto', '081234567806');

INSERT INTO `donasi` (`id`, `id_donatur`, `jenis`, `tanggal`, `nominal`, `metode`, `nama_barang`, `jumlah`, `satuan`, `keterangan`) VALUES
(1, 1, 'uang',   '2026-11-03', 500000,  'Transfer', NULL, NULL, NULL, 'Untuk kebutuhan makan anak-anak'),
(2, 2, 'uang',   '2026-11-10', 250000,  'Tunai',    NULL, NULL, NULL, NULL),
(3, 3, 'barang', '2026-11-12', NULL, NULL, 'Beras', 50, 'kg', 'Sumbangan sembako bulanan'),
(4, 3, 'barang', '2026-11-12', NULL, NULL, 'Minyak goreng', 12, 'liter', NULL),
(5, 4, 'uang',   '2026-11-18', 1000000, 'QRIS',     NULL, NULL, NULL, 'Infak'),
(6, 5, 'barang', '2026-11-25', NULL, NULL, 'Buku tulis', 60, 'pcs', 'Perlengkapan sekolah'),
(7, 6, 'barang', '2026-11-28', NULL, NULL, 'Pakaian layak pakai', 3, 'dus', NULL),
(8, 1, 'uang',   '2026-12-01', 500000,  'Transfer', NULL, NULL, NULL, 'Donasi rutin bulanan'),
(9, 2, 'uang',   '2026-12-04', 300000,  'E-Wallet', NULL, NULL, NULL, NULL),
(10, 5, 'uang',  '2026-12-05', 750000,  'Tunai',    NULL, NULL, NULL, 'Untuk biaya sekolah'),
(11, 3, 'barang', '2026-12-06', NULL, NULL, 'Mie instan', 10, 'dus', NULL),
(12, 6, 'barang', '2026-12-07', NULL, NULL, 'Tas sekolah', 8, 'pcs', 'Untuk anak kelas 1-3 SD');
