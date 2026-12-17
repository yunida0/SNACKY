-- Database Toko Keripik "SNACKY" (Kelompok 3)
-- Import lewat phpMyAdmin: tab Import > pilih file ini > Go

CREATE DATABASE IF NOT EXISTS `toko_keripik`;
USE `toko_keripik`;

DROP TABLE IF EXISTS `product`;
DROP TABLE IF EXISTS `gallery`;
DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `foto` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
);

-- tabel product (pengganti tabel article)
-- judul -> nama, isi -> berat (berat / type), ditambah kolom harga
CREATE TABLE `product` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `harga` INT(11) NOT NULL DEFAULT 0,
  `berat` VARCHAR(100) NOT NULL,
  `gambar` TEXT NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `gallery` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `gambar` TEXT NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
);

-- akun login: username admin, password 123
INSERT INTO `user` (`username`, `password`, `foto`) VALUES ('admin', '123', '');

INSERT INTO `product` (`nama`, `harga`, `berat`, `gambar`, `tanggal`, `username`) VALUES
('Keripik Kentang', 16000, '250 gr / Original', 'produk-kentang.jpg', '2026-12-10 10:07:00', 'admin'),
('Keripik Nangka', 20000, '250 gr / Manis', 'produk-nangka.jpg', '2026-12-10 10:06:00', 'admin'),
('Keripik Pisang', 15000, '250 gr / Manis', 'produk-pisang.jpg', '2026-12-10 10:05:00', 'admin'),
('Keripik Singkong', 13000, '250 gr / Balado', 'produk-singkong.jpg', '2026-12-10 10:04:00', 'admin'),
('Keripik Tempe', 14000, '250 gr / Original', 'produk-tempe.jpg', '2026-12-10 10:03:00', 'admin'),
('Keripik Jamur', 18000, '250 gr / Gurih', 'produk-jamur.jpg', '2026-12-10 10:02:00', 'admin'),
('Keripik Usus', 17000, '250 gr / Pedas', 'produk-usus.jpg', '2026-12-10 10:01:00', 'admin');

-- gallery: hanya gambar produk (tanpa harga)
INSERT INTO `gallery` (`gambar`, `tanggal`, `username`) VALUES
('galeri-kentang.jpg', '2026-12-10 09:07:00', 'admin'),
('galeri-nangka.jpg', '2026-12-10 09:06:00', 'admin'),
('galeri-pisang.jpg', '2026-12-10 09:05:00', 'admin'),
('galeri-singkong.jpg', '2026-12-10 09:04:00', 'admin'),
('galeri-tempe.jpg', '2026-12-10 09:03:00', 'admin'),
('galeri-jamur.jpg', '2026-12-10 09:02:00', 'admin'),
('galeri-usus.jpg', '2026-12-10 09:01:00', 'admin');
