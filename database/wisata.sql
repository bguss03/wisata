CREATE DATABASE IF NOT EXISTS `json`;
USE `json`;

CREATE TABLE IF NOT EXISTS `wisata` (
  `id_wisata` int(2) NOT NULL AUTO_INCREMENT,
  `kota` varchar(10) NOT NULL,
  `landmark` varchar(100) NOT NULL,
  `tarif` varchar(10) NOT NULL,
  PRIMARY KEY (`id_wisata`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `wisata` (`id_wisata`, `kota`, `landmark`, `tarif`) VALUES
(1, 'SEMARANG', 'LAWANG SEWU', '20000'),
(2, 'YOGYAKARTA', 'PRAMBANAN', '35000'),
(3, 'MAGELANG', 'BOROBUDUR', '45000'),
(4, 'SURAKARTA', 'PGS', 'GRATIS');
