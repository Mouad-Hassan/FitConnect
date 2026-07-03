-- =============================================================
-- FitConnect - Base de données MySQL
-- Dérivée du MLD : adherent, salle, abonnement, seance
-- =============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Création de la base si elle n'existe pas
CREATE DATABASE IF NOT EXISTS `fitconnect`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `fitconnect`;

-- --------------------------------------------------------
-- Table `salle`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `salle` (
  `id_salle`   VARCHAR(50) NOT NULL,
  `nom_salle`  VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_salle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `salle` (`id_salle`, `nom_salle`) VALUES
  ('S001', 'FitConnect Centre'),
  ('S002', 'FitConnect Agdal'),
  ('S003', 'FitConnect Hay Riad'),
  ('S004', 'FitConnect Temara');

-- --------------------------------------------------------
-- Table `adherent`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `adherent` (
  `id_adherent` VARCHAR(50) NOT NULL,
  `nom`         VARCHAR(100) NOT NULL,
  `prenom`      VARCHAR(100) NOT NULL,
  `email`       VARCHAR(150) NOT NULL UNIQUE,
  `id_salle`    VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_adherent`),
  KEY `fk_adherent_salle` (`id_salle`),
  CONSTRAINT `adherent_ibfk_1`
    FOREIGN KEY (`id_salle`) REFERENCES `salle` (`id_salle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `adherent` (`id_adherent`, `nom`, `prenom`, `email`, `id_salle`) VALUES
  ('A001', 'Hassan',  'Mouad',   'mouad@gmail.com',   'S001'),
  ('A002', 'Benali',  'Yassine', 'yassine@gmail.com', 'S002'),
  ('A003', 'Alaoui',  'Sara',    'sara@gmail.com',    'S003'),
  ('A004', 'Karimi',  'Imane',   'imane@gmail.com',   'S001'),
  ('A005', 'Tazi',    'Omar',    'omar@gmail.com',    'S004');

-- --------------------------------------------------------
-- Table `abonnement`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `abonnement` (
  `id_abonnement`   VARCHAR(50) NOT NULL,
  `type_abonnement` ENUM('mensuel','trimestriel','annuel') NOT NULL,
  `date_debut`      DATE NOT NULL,
  `date_fin`        DATE NOT NULL,
  `id_adherent`     VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_abonnement`),
  UNIQUE KEY `uq_abonnement_adherent` (`id_adherent`),
  CONSTRAINT `abonnement_ibfk_1`
    FOREIGN KEY (`id_adherent`) REFERENCES `adherent` (`id_adherent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `abonnement` (`id_abonnement`, `type_abonnement`, `date_debut`, `date_fin`, `id_adherent`) VALUES
  ('AB001', 'mensuel',      '2026-06-01', '2026-06-30', 'A001'),
  ('AB002', 'trimestriel',  '2026-06-01', '2026-08-31', 'A002'),
  ('AB003', 'annuel',       '2026-06-15', '2027-06-14', 'A003'),
  ('AB004', 'mensuel',      '2026-06-10', '2026-07-09', 'A004'),
  ('AB005', 'annuel',       '2026-06-20', '2027-06-19', 'A005');

-- --------------------------------------------------------
-- Table `seance`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `seance` (
  `id_seance`     VARCHAR(50) NOT NULL,
  `type_activite` VARCHAR(100) NOT NULL,
  `duree`         TIME NOT NULL COMMENT 'format HH:MM:SS',
  `equipement`    VARCHAR(100) DEFAULT NULL COMMENT 'optionnel',
  `id_salle`      VARCHAR(50) NOT NULL,
  `id_adherent`   VARCHAR(50) NOT NULL,
  `date_seance`   DATE NOT NULL DEFAULT (CURDATE()),
  PRIMARY KEY (`id_seance`),
  KEY `fk_seance_salle`    (`id_salle`),
  KEY `fk_seance_adherent` (`id_adherent`),
  CONSTRAINT `seance_ibfk_1`
    FOREIGN KEY (`id_salle`)    REFERENCES `salle`    (`id_salle`),
  CONSTRAINT `seance_ibfk_2`
    FOREIGN KEY (`id_adherent`) REFERENCES `adherent` (`id_adherent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `seance` (`id_seance`, `type_activite`, `duree`, `equipement`, `id_salle`, `id_adherent`, `date_seance`) VALUES
  ('SE001', 'Musculation', '01:00:00', 'Haltères',        'S001', 'A001', '2026-06-10'),
  ('SE002', 'Cardio',      '00:45:00', 'Tapis de course', 'S002', 'A002', '2026-06-12'),
  ('SE003', 'Cyclisme',    '00:50:00', 'Vélo',            'S003', 'A003', '2026-06-18'),
  ('SE004', 'Musculation', '01:15:00', 'Barre olympique', 'S001', 'A004', '2026-06-15'),
  ('SE005', 'Cardio',      '00:30:00', 'Rameur',          'S004', 'A005', '2026-06-22');

COMMIT;
