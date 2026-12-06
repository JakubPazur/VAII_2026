-- Adminer 6.2.0 MariaDB 13.0.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `pouzivatelia`;
CREATE TABLE `pouzivatelia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meno` varchar(100) NOT NULL,
  `heslo` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meno` (`meno`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `pouzivatelia` (`id`, `meno`, `heslo`) VALUES
(1,	'test',	'$2y$12$VSuY3q6qDiKtakuZEyh3NeHVvgN.yKwyJS4t8WO0W/Ezo.2j8Q6Mm'),
(2,	'autocare',	'$2y$12$BSR6Zh/p2WfyaVtNsZOWceDpAgMsrk8ozOBUb2ZSvaAMmK.sOF.5S');

DROP TABLE IF EXISTS `servisne_zaznamy`;
CREATE TABLE `servisne_zaznamy` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `datum` date NOT NULL,
  `typ_ukonu` varchar(150) NOT NULL,
  `kilometre` int(11) NOT NULL,
  `cena` decimal(10,2) NOT NULL,
  `vozidlo_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_servisne_vozidlo` (`vozidlo_id`),
  CONSTRAINT `fk_servisne_vozidlo` FOREIGN KEY (`vozidlo_id`) REFERENCES `vozidla` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `servisne_zaznamy` (`id`, `datum`, `typ_ukonu`, `kilometre`, `cena`, `vozidlo_id`) VALUES
(1,	'2026-09-12',	'Výmena oleja',	143000,	120.00,	1);

DROP TABLE IF EXISTS `vozidla`;
CREATE TABLE `vozidla` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `znacka` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `rok_vyroby` int(11) NOT NULL,
  `ecv` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `vozidla` (`id`, `znacka`, `model`, `rok_vyroby`, `ecv`) VALUES
(1,	'Škoda',	'Octavia',	2018,	'CA783BH');

-- 2026-12-06 20:56:51 UTC
