-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : sdb-86.hosting.stackcp.net
-- Généré le : mer. 22 oct. 2025 à 16:15
-- Version du serveur : 10.11.11-MariaDB-log
-- Version de PHP : 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `db_generalrental-353130300998`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin_profil`
--

CREATE TABLE `admin_profil` (
  `PROFIL_ID` smallint(6) NOT NULL,
  `DESCRIPTION` varchar(80) NOT NULL,
  `GVEH` tinyint(4) NOT NULL DEFAULT 0,
  `GCL` tinyint(4) NOT NULL DEFAULT 0,
  `DEPENSES` tinyint(4) NOT NULL DEFAULT 0,
  `ADMINISTRATION` tinyint(4) NOT NULL DEFAULT 0,
  `LOCATIONS` tinyint(4) NOT NULL DEFAULT 0,
  `TBD` tinyint(4) NOT NULL DEFAULT 0,
  `CHAUFFEURS` tinyint(4) NOT NULL DEFAULT 0,
  `STATUT_ID` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin_profil`
--

INSERT INTO `admin_profil` (`PROFIL_ID`, `DESCRIPTION`, `GVEH`, `GCL`, `DEPENSES`, `ADMINISTRATION`, `LOCATIONS`, `TBD`, `CHAUFFEURS`, `STATUT_ID`) VALUES
(1, 'ADMIN', 1, 1, 1, 1, 1, 1, 1, 1),
(2, 'ASSISTANT', 1, 1, 1, 1, 1, 1, 1, 1),
(3, 'SECRETAIRE', 0, 1, 1, 0, 0, 1, 0, 1),
(4, 'Comptable', 1, 1, 1, 0, 0, 0, 1, 1),
(5, 'Guichetier', 0, 1, 1, 0, 0, 0, 1, 1),
(6, 'CAISSIER', 0, 1, 1, 0, 0, 1, 0, 1),
(7, 'Informaticien', 1, 0, 0, 0, 0, 1, 0, 1),
(8, 'CHARROIR', 1, 0, 0, 0, 1, 0, 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `admin_users`
--

CREATE TABLE `admin_users` (
  `USER_ID` int(11) NOT NULL,
  `PROFIL_ID` smallint(6) NOT NULL,
  `NOM` varchar(60) NOT NULL,
  `PRENOM` varchar(60) NOT NULL,
  `TEL` varchar(20) NOT NULL,
  `USERNAME` varchar(50) NOT NULL,
  `PWD` varchar(80) NOT NULL,
  `STATUT_ID` tinyint(4) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin_users`
--

INSERT INTO `admin_users` (`USER_ID`, `PROFIL_ID`, `NOM`, `PRENOM`, `TEL`, `USERNAME`, `PWD`, `STATUT_ID`, `DATE_INSERTION`) VALUES
(1, 3, 'BAREKENSABE', 'ALEXIS', '79568743', 'alexis@mediabox.bi', '01cfcd4f6b8770febfb40cb906715822', 1, '2024-09-16 13:24:08'),
(2, 1, 'admin', 'admin', '71234567', 'admin@generalrental.bi', '01cfcd4f6b8770febfb40cb906715822', 1, '2024-10-07 19:39:19'),
(3, 1, 'KARORERO', 'RENE FRANCK', '61182000', 'franckkarorero@generalrental.bi', 'cf8c9a0397e127ae88e1baa939050219', 1, '2024-10-10 12:40:46'),
(4, 2, 'MUTONI', 'CLAUDIA', '69979265', 'claudia@generalrental.bi', '827ccb0eea8a706c4c34a16891f84e7b', 1, '2024-10-18 12:47:52'),
(5, 4, 'Niyonzima', 'Eric', '22222222', 'eric@generalrental.bi', '827ccb0eea8a706c4c34a16891f84e7b', 2, '2024-10-18 13:52:14'),
(6, 6, 'Kanyamuneza', 'Nelly', '71203661', 'nelly@generalrental.bi', '827ccb0eea8a706c4c34a16891f84e7b', 1, '2024-10-19 12:06:40'),
(7, 4, 'Karorero', 'Guide', '79234567', 'guide@generalrental.bi', '827ccb0eea8a706c4c34a16891f84e7b', 2, '2024-10-22 07:16:37'),
(8, 2, 'Irankunda', 'Delcie', '62367548', 'delcie@generalrental.bi', '8a455d46f8bbf3abcaa1d7f1da37169f', 2, '2024-10-22 10:44:01'),
(9, 7, 'Ninziza', 'Nesta', '67890543', 'nesta@generalrental.bi', '827ccb0eea8a706c4c34a16891f84e7b', 2, '2024-10-22 10:59:40'),
(10, 2, 'IRANKUNDA', 'Delcie', '62367548', 'delcie@generalrental.bi', '312351bff07989769097660a56395065', 2, '2024-10-22 11:02:18'),
(11, 2, 'AKIMANA', 'KELLY', '68750910', 'kellyakimana1@gmail.com', 'ae074a5692dfb7c26aae5147e52ceb40', 2, '2024-11-09 09:36:20'),
(12, 4, 'TEST', 'TEST', '67898764', 'autoritecdv@burundi.bi', '827ccb0eea8a706c4c34a16891f84e7b', 2, '2025-03-11 10:26:55'),
(13, 2, 'GAKIZA', 'Bernice', '66646017', 'bernice', '9a5ff0a66eea572d03f6a5d137bff65c', 1, '2025-10-09 08:49:21');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `CLIENT_ID` int(11) NOT NULL,
  `TYPE_ID` tinyint(1) NOT NULL,
  `NOM` varchar(100) NOT NULL,
  `PRENOM` varchar(100) DEFAULT NULL,
  `TEL` varchar(20) NOT NULL,
  `EMAIL` varchar(50) DEFAULT NULL,
  `CNI` varchar(40) NOT NULL,
  `NIF` varchar(50) DEFAULT NULL,
  `RC` varchar(50) DEFAULT NULL,
  `ADRESSE` varchar(80) NOT NULL,
  `STATUT_ID` tinyint(1) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`CLIENT_ID`, `TYPE_ID`, `NOM`, `PRENOM`, `TEL`, `EMAIL`, `CNI`, `NIF`, `RC`, `ADRESSE`, `STATUT_ID`, `USER_ID`, `DATE_INSERTION`) VALUES
(1, 2, 'ICAP', '', '22280882', 'amn2219@cumc.columbia.edu', '', '', '', '3rd Floor,SN House,Avenue de la JRR', 1, 3, '2024-10-10 12:58:38'),
(2, 2, 'BICOR VIE & CAPITALISATION', '', '22222222', 'bicor@gmail.com', '531.675/34', '20000', '4000', 'ROHERO', 1, 1, '2024-10-17 15:40:48'),
(3, 2, 'STUDI INTERNATIONAL', '', '22222220', 'studi@gmail.com', '', '2300', '1500', 'ROHERO', 1, 2, '2024-10-17 16:00:16'),
(4, 2, 'PNUD', '', '22222222', 'pnud@gmail.com', '', '3000', '800', 'ROHERO', 1, 2, '2024-10-18 11:24:44'),
(6, 2, 'IRC', '', '22222222', 'irc@gmail.com', '1234/5678', '60000', '900', 'ROHERO', 1, 2, '2024-10-19 12:55:10'),
(7, 2, 'World vision', '', '22222222', 'worldvision@gmail.bi', '', '4600025475', '365', 'ROHERO', 1, 2, '2024-10-22 12:26:46'),
(8, 2, 'Terre des Hommes Burundi', '', '22214776', '', '', NULL, '', 'Q.zeimeth,Route Rumonge N.50', 1, 11, '2024-11-12 11:54:27'),
(9, 1, 'Tramwex ', 'SURL', '+25722253333', 'tramwex1999@gmail.com', '', '', '', 'Boulevard du 1er novembre numero64 A,Q.Asiatique', 1, 11, '2024-11-20 11:33:16'),
(10, 1, 'LIAM HOLDING', 'SPRL', '00000000', '', '', '', '', '37Avenue de la revolution', 1, 11, '2024-11-28 13:40:39'),
(11, 1, 'BUJA ', 'HUB', '71921430', 'info@bujahub.bi', '', '', '', 'Boulevard de la liberte', 1, 11, '2024-12-12 11:08:05'),
(12, 2, 'BIBLIOTHEQUE SANS FRONTIERES', '', '22280190', 'log.bdi@bibliosansfrontieres.org', '', '', '', 'Avenue de la mission numero 16,Rohero', 2, 3, '2025-01-08 17:59:19'),
(13, 2, 'BIBLIOTHEQUE SANS FRONTIERES', '', '22280190', 'log.bdi@bibliosansfrontieres.org', '', '', '', 'Rohero,avenue de la mission numéro 16', 1, 3, '2025-01-15 09:07:16'),
(14, 2, 'Lifenet', '', '22279741', '', '', '', '', '26 Av. Pierre Ngendandumwe, Bujumbura', 1, 11, '2025-01-15 09:33:13'),
(15, 1, 'Bukeyeneza ', 'Anissa Gloria', '79667477', '', '', '', '', 'rohero', 1, 3, '2025-02-06 10:51:30'),
(16, 2, 'O.T.B', '', '22 22 42 48', '', '', '', '', 'Boulevard de l uprona', 1, 3, '2025-03-07 10:09:14');

-- --------------------------------------------------------

--
-- Structure de la table `client_type`
--

CREATE TABLE `client_type` (
  `TYPE_ID` tinyint(1) NOT NULL,
  `DESCRIPTION` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client_type`
--

INSERT INTO `client_type` (`TYPE_ID`, `DESCRIPTION`) VALUES
(1, 'Personne physique'),
(2, 'Personne morale');

-- --------------------------------------------------------

--
-- Structure de la table `location`
--

CREATE TABLE `location` (
  `LOCATION_ID` int(11) NOT NULL,
  `CLIENT_ID` int(11) NOT NULL,
  `MONTANT_AVANCE` float NOT NULL DEFAULT 0,
  `MONTANT_TOTAL` float NOT NULL DEFAULT 0,
  `STATUT_LOC_ID` tinyint(4) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp(),
  `DEVISE` varchar(10) NOT NULL DEFAULT 'FBU',
  `NUM_FACTURE` int(11) NOT NULL DEFAULT 0,
  `NUM_PROF` int(11) NOT NULL DEFAULT 0,
  `WEEKEND_INCLUS` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `location`
--

INSERT INTO `location` (`LOCATION_ID`, `CLIENT_ID`, `MONTANT_AVANCE`, `MONTANT_TOTAL`, `STATUT_LOC_ID`, `USER_ID`, `DATE_INSERTION`, `DEVISE`, `NUM_FACTURE`, `NUM_PROF`, `WEEKEND_INCLUS`) VALUES
(1, 1, 0, 2700000, 7, 2, '2024-10-30 08:00:54', 'FBU', 1039, 1012, 1),
(3, 1, 0, 1200000, 3, 11, '2024-11-11 13:01:04', 'FBU', 989, 335, 1),
(4, 1, 0, 1200000, 3, 11, '2024-11-11 13:12:54', 'FBU', 990, 336, 1),
(5, 1, 0, 2700000, 3, 11, '2024-11-11 13:29:36', 'FBU', 991, 337, 1),
(6, 8, 0, 1000000, 3, 11, '2024-11-12 11:56:39', 'FBU', 992, 338, 1),
(8, 1, 0, 2700000, 3, 11, '2024-11-14 09:40:24', 'FBU', 1001, 340, 1),
(10, 1, 0, 2700000, 3, 11, '2024-11-19 10:42:46', 'FBU', 1004, 342, 1),
(11, 1, 0, 1500000, 3, 3, '2024-11-19 11:34:23', 'FBU', 1002, 343, 1),
(14, 1, 0, 2250000, 3, 11, '2024-11-21 08:11:15', 'FBU', 1005, 346, 1),
(15, 9, 0, 420000, 3, 11, '2024-11-22 14:45:32', 'FBU', 1006, 347, 1),
(16, 9, 0, 280000, 3, 11, '2024-11-22 14:48:23', 'FBU', 1007, 348, 1),
(17, 1, 0, 1500000, 3, 11, '2024-11-25 11:16:44', 'FBU', 1003, 349, 1),
(18, 1, 0, 2700000, 3, 11, '2024-11-27 09:04:03', 'FBU', 1009, 350, 1),
(19, 1, 0, 2250000, 3, 11, '2024-11-27 09:05:15', 'FBU', 1010, 351, 1),
(20, 3, 0, 2400000, 3, 11, '2024-11-28 13:23:50', 'FBU', 1008, 352, 1),
(21, 10, 0, 6000000, 3, 11, '2024-11-28 14:02:35', 'FBU', 1016, 353, 1),
(22, 9, 0, 700000, 3, 11, '2024-12-03 09:06:25', 'FBU', 1017, 354, 1),
(23, 6, 0, 2000000, 3, 11, '2024-12-18 15:15:14', 'FBU', 1014, 355, 1),
(24, 9, 0, 600000, 3, 11, '2024-12-18 15:17:14', 'FBU', 1018, 356, 1),
(25, 9, 0, 280000, 3, 11, '2024-12-19 08:25:27', 'FBU', 1013, 357, 1),
(28, 6, 0, 9800000, 3, 11, '2024-12-24 09:52:19', 'FBU', 1025, 1001, 0),
(30, 9, 0, 560000, 3, 3, '2025-01-08 18:47:02', 'FBU', 1019, 1003, 1),
(31, 13, 0, 2000000, 3, 11, '2025-01-16 13:44:23', 'FBU', 1021, 1004, 1),
(33, 13, 0, 1500000, 3, 11, '2025-01-16 13:53:33', 'FBU', 1022, 1006, 0),
(34, 10, 0, 62400000, 3, 11, '2025-01-21 09:51:23', 'FBU', 1023, 1007, 1),
(35, 3, 0, 2400000, 3, 11, '2025-01-21 15:56:35', 'FBU', 1024, 1008, 1),
(38, 14, 0, 133139000000, 4, 11, '2025-01-23 11:09:19', 'FBU', 1030, 1003, 1),
(45, 14, 0, 2520000, 5, 11, '2025-01-28 11:42:14', 'FBU', 1029, 1004, 1),
(46, 15, 4000000, 5600000, 4, 3, '2025-02-06 11:03:41', 'FBU', 1031, 1005, 1),
(47, 10, 0, 6000000, 5, 3, '2025-02-12 13:12:00', 'FBU', 1033, 1006, 1),
(48, 6, 0, 2500000, 5, 3, '2025-02-15 12:22:18', 'FBU', 1032, 1007, 0),
(49, 6, 0, 2500000, 5, 3, '2025-02-18 08:59:05', 'FBU', 1036, 1008, 0),
(50, 14, 0, 5400000, 4, 3, '2025-02-20 08:10:52', 'FBU', 1034, 1009, 1),
(51, 14, 0, 1080000, 5, 3, '2025-02-24 09:41:19', 'FBU', 1035, 1010, 1),
(52, 6, 0, 2250000, 1, 3, '2025-02-25 11:50:49', 'FBU', 1036, 1011, 1),
(53, 15, 10, 8000, 7, 2, '2025-03-06 04:38:15', 'FBU', 1037, 1011, 1),
(54, 16, 0, 750000, 5, 3, '2025-03-07 10:11:31', 'FBU', 1038, 1012, 0),
(55, 6, 0, 21750000, 4, 3, '2025-03-18 16:06:07', 'FBU', 1040, 1013, 1),
(56, 6, 0, 750000, 5, 3, '2025-03-18 16:12:07', 'FBU', 1041, 1014, 1),
(57, 9, 0, 700000, 5, 3, '2025-03-19 09:53:30', 'FBU', 1042, 1015, 0),
(58, 1, 0, 4500000, 7, 13, '2025-10-15 11:45:32', 'FBU', 1043, 1014, 0),
(59, 1, 0, 4500000, 4, 13, '2025-10-15 12:10:48', 'FBU', 1044, 1014, 0),
(60, 1, 0, 900000, 7, 13, '2025-10-15 12:15:32', 'FBU', 1045, 1015, 0),
(61, 1, 0, 4500000, 4, 13, '2025-10-15 13:17:28', 'FBU', 1046, 1016, 0),
(62, 1, 0, 1200000, 7, 13, '2025-10-20 08:13:29', 'FBU', 1017, 1019, 0),
(63, 1, 0, 1200000, 7, 13, '2025-10-20 08:39:46', 'FBU', 1018, 1020, 0);

-- --------------------------------------------------------

--
-- Structure de la table `location_details`
--

CREATE TABLE `location_details` (
  `LOCATION_DET_ID` int(11) NOT NULL,
  `VEHICULE_ID` int(11) NOT NULL,
  `LOCATION_ID` int(11) NOT NULL,
  `DEBUT` date NOT NULL,
  `FIN` date NOT NULL,
  `DESTINATION` varchar(150) NOT NULL,
  `PRIX` float NOT NULL,
  `STATUT_LOC_ID` tinyint(4) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `location_details`
--

INSERT INTO `location_details` (`LOCATION_DET_ID`, `VEHICULE_ID`, `LOCATION_ID`, `DEBUT`, `FIN`, `DESTINATION`, `PRIX`, `STATUT_LOC_ID`, `DATE_INSERTION`) VALUES
(1, 1, 1, '2024-10-27', '2024-11-01', 'Muyinga', 450000, 3, '2024-10-30 08:00:54'),
(2, 2, 1, '2024-10-28', '2024-10-31', 'Bujumbra-Mairie', 265100, 3, '2024-10-30 08:00:55'),
(3, 3, 1, '2024-10-29', '2024-10-31', 'Bujumbura-Mairie', 265100, 3, '2024-10-30 08:00:55'),
(4, 4, 1, '2024-10-29', '2024-10-31', 'Bujumbura-Mairie', 265100, 3, '2024-10-30 08:00:56'),
(7, 5, 3, '2024-11-04', '2024-11-07', ' BUJUMBURA', 300000, 3, '2024-11-11 13:01:04'),
(8, 3, 4, '2024-11-04', '2024-11-07', ' BUJUMBURA', 300000, 3, '2024-11-11 13:12:55'),
(9, 4, 5, '2024-11-03', '2024-11-08', ' RUYIGI', 450000, 3, '2024-11-11 13:29:36'),
(10, 8, 5, '2024-11-03', '2024-11-08', 'RUYIGI', 450000, 5, '2024-11-11 13:29:37'),
(11, 3, 6, '2024-11-13', '2024-11-14', ' Bujumbura-Rumonge-Bujumbura', 500000, 3, '2024-11-12 11:56:39'),
(13, 8, 8, '2024-11-10', '2024-11-15', ' MAKAMBA-NYANZA LAC', 450000, 3, '2024-11-14 09:40:24'),
(14, 4, 8, '2024-11-10', '2024-11-15', 'BURURI', 450000, 3, '2024-11-14 09:40:24'),
(15, 8, 10, '2024-11-17', '2024-11-22', ' MURAMVYA', 450000, 3, '2024-11-19 10:42:47'),
(16, 6, 11, '2024-11-04', '2024-11-08', 'Bujumbura-Mairie', 300000, 3, '2024-11-19 11:34:23'),
(19, 12, 14, '2024-11-18', '2024-11-22', ' MURAMVYA- GTGA-RUYIGI', 450000, 3, '2024-11-21 08:11:15'),
(20, 3, 15, '2024-11-20', '2024-11-22', ' GITEGA', 140000, 3, '2024-11-22 14:45:33'),
(21, 4, 15, '2024-11-20', '2024-11-23', 'GITEGA-NGOZI-KAYANZA', 140000, 3, '2024-11-22 14:45:33'),
(22, 5, 16, '2024-11-21', '2024-11-22', 'BUJA', 140000, 3, '2024-11-22 14:48:24'),
(23, 14, 17, '2024-11-18', '2024-11-22', ' BUJUMBURA', 300000, 3, '2024-11-25 11:16:44'),
(24, 4, 18, '2024-11-24', '2024-11-29', ' CIBITOKE', 450000, 3, '2024-11-27 09:04:03'),
(25, 19, 19, '2024-11-24', '2024-11-28', ' MWARO', 450000, 3, '2024-11-27 09:05:16'),
(26, 9, 20, '2024-11-17', '2024-12-02', 'BUJUMBURA', 150000, 3, '2024-11-28 13:23:50'),
(27, 3, 21, '2024-11-23', '2024-12-22', ' MATANA', 200000, 3, '2024-11-28 14:02:35'),
(28, 8, 21, '2024-11-23', '2024-12-22', 'MATANA', 200000, 3, '2024-11-28 14:02:35'),
(29, 15, 21, '2024-11-23', '2024-12-22', 'MATANA', 200000, 3, '2024-11-28 14:02:36'),
(30, 16, 21, '2024-11-23', '2024-12-22', 'MATANA', 200000, 3, '2024-11-28 14:02:36'),
(31, 17, 21, '2024-11-23', '2024-12-22', 'MATANA', 200000, 3, '2024-11-28 14:02:37'),
(32, 18, 21, '2024-11-23', '2024-12-22', 'MATANA', 200000, 3, '2024-11-28 14:02:37'),
(33, 4, 22, '2024-12-02', '2024-12-06', ' GITEGA-BURURI', 140000, 3, '2024-12-03 09:06:25'),
(34, 4, 23, '2024-12-18', '2024-12-21', ' MUYINGA', 500000, 3, '2024-12-18 15:15:14'),
(35, 6, 24, '2024-12-17', '2024-12-20', ' RUYIGI-BUJUMBURA', 150000, 3, '2024-12-18 15:17:14'),
(36, 18, 25, '2024-12-21', '2024-12-22', ' BUJUMBURA', 140000, 3, '2024-12-19 08:25:27'),
(39, 5, 28, '2024-11-27', '2024-12-24', ' BUJUMBURA', 350000, 3, '2024-12-24 09:52:19'),
(40, 4, 30, '2024-12-26', '2024-12-29', 'Bubanza ', 140000, 3, '2025-01-08 18:47:02'),
(41, 5, 31, '2025-01-14', '2025-01-17', 'RUMONGE', 500000, 3, '2025-01-16 13:44:23'),
(43, 6, 33, '2025-01-15', '2025-01-17', ' Gitega-Ngozi', 500000, 3, '2025-01-16 13:53:33'),
(44, 3, 34, '2024-12-23', '2025-01-21', ' MATANA', 200000, 1, '2025-01-21 09:51:23'),
(45, 8, 34, '2024-12-23', '2025-01-21', 'MATANA', 200000, 1, '2025-01-21 09:51:23'),
(46, 15, 34, '2024-12-23', '2025-01-21', 'MATANA', 200000, 1, '2025-01-21 09:51:23'),
(47, 17, 34, '2024-12-23', '2025-01-21', 'MATANA', 200000, 1, '2025-01-21 09:51:23'),
(48, 18, 34, '2024-12-23', '2025-01-21', 'MATANA', 200000, 1, '2025-01-21 09:51:23'),
(49, 21, 34, '2024-12-23', '2025-01-21', 'MATANA', 200000, 1, '2025-01-21 09:51:23'),
(50, 6, 35, '2025-01-19', '2025-01-22', 'Bujumbura Mairie', 600000, 3, '2025-01-21 15:56:35'),
(53, 4, 38, '2025-01-14', '0000-00-00', ' Mwaro _Gitega_Rutana', 180000, 3, '2025-01-23 11:09:19'),
(54, 6, 39, '2025-01-24', '2025-01-28', ' test', 450000, 1, '2025-01-25 07:33:40'),
(55, 7, 40, '2025-01-24', '2025-01-28', ' test', 800000, 1, '2025-01-25 07:35:35'),
(56, 8, 41, '2025-01-24', '2025-01-28', ' test', 450000, 1, '2025-01-25 09:17:57'),
(57, 7, 42, '2025-01-24', '2025-01-28', 'test ', 800000, 1, '2025-01-25 12:02:53'),
(58, 7, 43, '2025-01-24', '2025-01-28', ' TEST', 800000, 1, '2025-01-25 12:48:55'),
(59, 7, 44, '2025-01-24', '2025-01-28', ' TEST', 800000, 1, '2025-01-25 12:50:03'),
(60, 4, 45, '2025-01-14', '2025-01-27', ' Mwaro-Gitega-Rutana', 180000, 1, '2025-01-28 11:42:14'),
(61, 6, 46, '2025-02-02', '2025-02-08', ' Buja-Kirundo-Muyinga-karusi-Gitega-Buja-Rumonge-Buja', 800000, 4, '2025-02-06 11:03:41'),
(62, 23, 46, '2025-02-02', '2025-02-08', 'Buja-kirundo-Muyinga-Karusi-Gitega-Buja-Rumonge-Buja', 800000, 1, '2025-02-06 11:03:41'),
(63, 3, 47, '2025-01-22', '2025-02-20', ' Matana', 200000, 1, '2025-02-12 13:12:00'),
(64, 8, 47, '2025-01-22', '2025-02-20', 'Matana', 200000, 1, '2025-02-12 13:12:00'),
(65, 15, 47, '2025-01-22', '2025-02-20', 'Matana', 200000, 1, '2025-02-12 13:12:00'),
(66, 18, 47, '2025-01-22', '2025-02-20', 'Matana', 200000, 1, '2025-02-12 13:12:00'),
(67, 17, 47, '2025-01-22', '2025-02-20', 'Matana', 200000, 1, '2025-02-12 13:12:00'),
(68, 21, 47, '2025-01-22', '2025-02-20', 'Matana', 200000, 1, '2025-02-12 13:12:00'),
(69, 4, 48, '2025-02-10', '2025-02-14', ' Muyinga', 500000, 1, '2025-02-15 12:22:18'),
(70, 4, 49, '2025-02-17', '2025-02-21', ' Muyinga', 500000, 1, '2025-02-18 08:59:05'),
(71, 24, 50, '2025-02-18', '2025-03-19', '      Bujumbura', 180000, 1, '2025-02-20 08:10:52'),
(72, 24, 51, '2025-02-18', '2025-02-23', ' Bujumbura', 180000, 1, '2025-02-24 09:41:19'),
(73, 24, 52, '2025-02-24', '2025-03-01', ' Gitega', 500000, 1, '2025-02-25 11:50:49'),
(74, 4, 52, '2025-02-25', '2025-03-01', 'Muyinga', 500000, 1, '2025-02-25 11:50:49'),
(75, 6, 52, '2025-02-25', '2025-03-01', 'Gitega-Bujumbura', 450000, 1, '2025-02-25 11:50:49'),
(76, 8, 53, '2025-03-24', '2025-03-25', ' ok', 450000, 1, '2025-03-06 04:38:15'),
(77, 6, 53, '2025-03-06', '2025-03-07', ' test', 4000, 1, '2025-03-06 04:38:15'),
(78, 24, 54, '2025-03-04', '2025-03-06', ' KAYANZA-GWEGURA', 250000, 1, '2025-03-07 10:11:31'),
(79, 4, 55, '2025-02-24', '2025-03-01', ' Gitega', 450000, 1, '2025-03-18 16:06:07'),
(80, 6, 55, '2025-02-25', '2025-03-01', 'Bujumbura', 500000, 1, '2025-03-18 16:06:07'),
(81, 24, 55, '2025-02-25', '2025-03-25', 'Muyinga', 750000, 1, '2025-03-18 16:06:07'),
(82, 4, 56, '2025-02-24', '2025-03-01', ' GITEGA', 450000, 1, '2025-03-18 16:12:07'),
(83, 6, 56, '2025-02-25', '2025-03-01', 'BUJUMBURA', 500000, 1, '2025-03-18 16:12:07'),
(84, 24, 56, '2025-02-25', '2025-02-25', 'MUYINGA', 750000, 1, '2025-03-18 16:12:07'),
(85, 6, 57, '2025-03-05', '2025-03-07', ' GITEGA', 140000, 1, '2025-03-19 09:53:30'),
(86, 4, 57, '2025-03-05', '2025-03-07', 'GITEGA', 140000, 1, '2025-03-19 09:53:30'),
(87, 5, 57, '2025-03-10', '2025-03-14', 'NGOZI', 140000, 1, '2025-03-19 09:53:30'),
(88, 23, 58, '2025-10-20', '2025-10-24', ' Bujumbura – Gitega et Gitega- Bujumbura', 900000, 1, '2025-10-15 11:45:32'),
(89, 23, 59, '2025-10-20', '2025-10-24', ' Bujumbura-Gitega-', 900000, 1, '2025-10-15 12:10:48'),
(90, 23, 60, '2025-10-20', '2025-10-20', ' Bujumbura-Gitega', 900000, 1, '2025-10-15 12:15:32'),
(91, 23, 61, '2025-10-20', '2025-10-24', ' Bujumbura-Gitega', 900000, 1, '2025-10-15 13:17:28'),
(92, 23, 62, '2025-10-24', '2025-10-24', 'BUJUMBURA-GITEGA', 1200000, 1, '2025-10-20 08:13:29'),
(93, 23, 63, '2025-10-20', '2025-10-20', ' BUJUMBURA-GITEGA', 1200000, 1, '2025-10-20 08:39:46');

-- --------------------------------------------------------

--
-- Structure de la table `location_historique`
--

CREATE TABLE `location_historique` (
  `LOC_HISTO_ID` int(11) NOT NULL,
  `LOCATION_DET_ID` int(11) NOT NULL,
  `STATUT_LOC_ID` tinyint(4) NOT NULL,
  `MOTIF` text DEFAULT NULL,
  `USER_ID` int(11) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `location_historique`
--

INSERT INTO `location_historique` (`LOC_HISTO_ID`, `LOCATION_DET_ID`, `STATUT_LOC_ID`, `MOTIF`, `USER_ID`, `DATE_INSERTION`) VALUES
(1, 4, 1, NULL, 2, '2024-10-30 08:01:51'),
(2, 4, 1, NULL, 2, '2024-10-30 08:02:35'),
(3, 4, 1, NULL, 2, '2024-10-30 08:08:39'),
(4, 1, 3, NULL, 2, '2024-11-06 09:43:05'),
(5, 2, 3, NULL, 2, '2024-11-06 09:43:21'),
(6, 3, 3, NULL, 3, '2024-11-06 11:20:13'),
(7, 4, 3, NULL, 3, '2024-11-06 11:20:37'),
(8, 2, 3, NULL, 3, '2024-11-06 11:36:42'),
(9, 2, 3, NULL, 3, '2024-11-06 11:37:07'),
(10, 3, 3, NULL, 3, '2024-11-06 11:38:12'),
(11, 4, 3, NULL, 3, '2024-11-06 11:38:45'),
(16, 7, 3, NULL, 11, '2024-11-11 13:09:48'),
(17, 13, 3, NULL, 11, '2024-11-15 12:04:47'),
(18, 8, 3, NULL, 11, '2024-11-15 12:05:34'),
(19, 10, 3, NULL, 11, '2024-11-15 12:06:03'),
(20, 9, 3, NULL, 11, '2024-11-15 12:06:32'),
(21, 15, 1, NULL, 3, '2024-11-20 10:02:59'),
(22, 15, 1, NULL, 3, '2024-11-20 10:09:34'),
(23, 14, 5, NULL, 3, '2024-11-20 10:27:29'),
(24, 13, 5, NULL, 3, '2024-11-20 10:28:01'),
(25, 11, 5, NULL, 11, '2024-11-20 11:59:45'),
(26, 9, 5, NULL, 11, '2024-11-20 12:28:15'),
(27, 10, 5, NULL, 11, '2024-11-20 12:28:39'),
(28, 7, 5, NULL, 11, '2024-11-20 12:29:53'),
(29, 8, 5, NULL, 11, '2024-11-20 12:30:41'),
(30, 1, 5, NULL, 11, '2024-11-20 12:32:10'),
(31, 2, 5, NULL, 11, '2024-11-20 12:32:41'),
(32, 3, 5, NULL, 11, '2024-11-20 12:33:26'),
(33, 4, 5, NULL, 11, '2024-11-20 12:33:50'),
(34, 22, 1, NULL, 11, '2024-11-22 14:50:44'),
(35, 19, 1, NULL, 11, '2024-11-25 11:24:22'),
(36, 19, 3, NULL, 11, '2024-11-25 14:17:41'),
(37, 7, 3, NULL, 11, '2024-11-25 14:20:30'),
(38, 8, 3, NULL, 11, '2024-11-25 14:25:02'),
(39, 9, 3, NULL, 11, '2024-11-25 14:25:43'),
(40, 11, 3, NULL, 11, '2024-11-25 14:26:18'),
(41, 20, 3, NULL, 11, '2024-11-25 14:26:57'),
(42, 23, 3, NULL, 11, '2024-11-27 08:50:20'),
(43, 22, 3, NULL, 11, '2024-11-27 08:56:04'),
(44, 1, 3, NULL, 11, '2024-11-27 08:56:51'),
(45, 2, 3, NULL, 11, '2024-11-27 08:58:25'),
(46, 3, 3, NULL, 11, '2024-11-27 08:58:44'),
(47, 4, 3, NULL, 11, '2024-11-27 08:59:06'),
(48, 13, 3, NULL, 11, '2024-11-27 08:59:27'),
(49, 15, 3, NULL, 11, '2024-11-27 08:59:55'),
(50, 14, 3, NULL, 11, '2024-11-27 09:00:20'),
(51, 16, 3, NULL, 11, '2024-11-27 09:00:46'),
(52, 21, 1, NULL, 11, '2024-11-29 12:33:08'),
(53, 26, 1, NULL, 11, '2024-11-29 15:44:27'),
(54, 25, 3, NULL, 11, '2024-11-30 11:55:07'),
(55, 21, 3, NULL, 11, '2024-12-02 12:13:40'),
(56, 24, 3, NULL, 11, '2024-12-02 12:14:16'),
(57, 22, 3, NULL, 11, '2024-12-02 12:14:54'),
(58, 26, 3, NULL, 11, '2024-12-02 12:16:19'),
(59, 25, 3, NULL, 11, '2024-12-02 12:17:08'),
(60, 33, 1, NULL, 11, '2024-12-04 14:38:56'),
(61, 33, 1, NULL, 11, '2024-12-09 10:51:45'),
(62, 33, 3, NULL, 11, '2024-12-09 12:08:08'),
(63, 33, 3, NULL, 11, '2024-12-13 14:23:21'),
(65, 39, 3, NULL, 11, '2024-12-24 14:56:32'),
(66, 36, 3, NULL, 11, '2024-12-27 11:39:11'),
(67, 40, 5, NULL, 3, '2025-01-08 18:52:25'),
(69, 27, 3, NULL, 11, '2025-01-24 10:37:52'),
(70, 1, 3, NULL, 11, '2025-01-24 10:38:29'),
(71, 33, 3, NULL, 11, '2025-01-24 10:41:53'),
(72, 35, 3, NULL, 11, '2025-01-24 10:44:08'),
(73, 34, 3, NULL, 11, '2025-01-24 10:45:29'),
(74, 39, 3, NULL, 11, '2025-01-24 10:48:06'),
(75, 28, 3, NULL, 11, '2025-01-24 10:52:47'),
(76, 29, 3, NULL, 11, '2025-01-24 10:55:03'),
(77, 30, 3, NULL, 11, '2025-01-24 10:56:27'),
(78, 31, 3, NULL, 11, '2025-01-24 10:58:41'),
(79, 32, 3, NULL, 11, '2025-01-24 11:00:51'),
(80, 40, 3, NULL, 11, '2025-01-24 11:12:07'),
(82, 43, 3, NULL, 11, '2025-01-24 11:22:57'),
(83, 53, 3, NULL, 11, '2025-01-24 14:42:12'),
(84, 50, 3, NULL, 11, '2025-01-27 13:04:29'),
(85, 53, 3, NULL, 11, '2025-01-27 13:05:27'),
(86, 41, 3, NULL, 11, '2025-01-27 13:09:39'),
(87, 53, 3, NULL, 11, '2025-01-27 13:42:15'),
(88, 53, 3, NULL, 11, '2025-01-28 11:37:58'),
(89, 61, 4, NULL, 3, '2025-02-10 17:01:57');

-- --------------------------------------------------------

--
-- Structure de la table `location_traitement`
--

CREATE TABLE `location_traitement` (
  `LOC_TRAIT_ID` int(11) NOT NULL,
  `LOCATION_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `STATUT_LOC_ID` tinyint(4) NOT NULL,
  `NUM` int(11) NOT NULL DEFAULT 0,
  `COMMENTAIRE` text DEFAULT NULL,
  `DATE_INSERTION` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `location_traitement`
--

INSERT INTO `location_traitement` (`LOC_TRAIT_ID`, `LOCATION_ID`, `USER_ID`, `STATUT_LOC_ID`, `NUM`, `COMMENTAIRE`, `DATE_INSERTION`) VALUES
(1, 8, 11, 5, 1001, 'FACTURATION', '2024-11-15 10:52:23'),
(2, 11, 3, 3, 0, '(F2060A)facture mais pas encore paye', '2024-11-19 10:36:23'),
(3, 11, 3, 5, 1002, 'FACTURATION', '2024-11-19 10:40:03'),
(4, 11, 3, 5, 1002, 'FACTURATION', '2024-11-19 10:43:37'),
(5, 14, 11, 5, 1003, 'FACTURATION', '2024-11-25 10:21:26'),
(6, 17, 11, 5, 1003, 'FACTURATION', '2024-11-25 10:27:46'),
(7, 10, 11, 5, 1004, 'FACTURATION', '2024-11-25 10:30:05'),
(8, 14, 11, 5, 1005, 'FACTURATION', '2024-11-25 10:31:51'),
(9, 15, 11, 5, 1006, 'FACTURATION', '2024-11-29 09:58:07'),
(10, 15, 11, 5, 1006, 'FACTURATION', '2024-11-29 10:00:26'),
(11, 16, 11, 5, 1006, 'FACTURATION', '2024-11-29 10:23:38'),
(12, 15, 11, 5, 1006, 'FACTURATION', '2024-11-29 10:25:06'),
(13, 16, 11, 5, 1007, 'FACTURATION', '2024-11-29 10:27:08'),
(14, 15, 11, 5, 1006, 'FACTURATION', '2024-11-29 11:34:48'),
(15, 20, 11, 5, 1008, 'FACTURATION', '2024-11-29 14:46:30'),
(16, 18, 11, 5, 1008, 'FACTURATION', '2024-11-30 10:37:43'),
(17, 19, 11, 5, 1010, 'FACTURATION', '2024-11-30 10:45:03'),
(18, 18, 11, 5, 1009, 'FACTURATION', '2024-11-30 10:52:36'),
(19, 19, 11, 5, 1010, 'FACTURATION', '2024-11-30 10:55:50'),
(20, 1, 2, 4, 0, 'ok', '2024-12-01 12:37:40'),
(21, 1, 2, 3, 0, 'ok', '2024-12-01 12:39:25'),
(22, 22, 11, 5, 1011, 'FACTURATION', '2024-12-04 09:03:31'),
(23, 22, 11, 5, 1012, 'FACTURATION', '2024-12-09 09:53:38'),
(25, 1, 3, 7, 350, 'PROFORMA', '2024-12-10 05:19:05'),
(26, 22, 11, 5, 1012, 'FACTURATION', '2024-12-12 11:43:30'),
(27, 21, 11, 5, 1012, 'FACTURATION', '2024-12-18 14:35:16'),
(28, 25, 11, 5, 1013, 'FACTURATION', '2024-12-19 07:29:45'),
(29, 23, 11, 5, 1014, 'FACTURATION', '2024-12-23 13:55:17'),
(31, 28, 11, 5, 1015, 'FACTURATION', '2024-12-24 08:53:33'),
(32, 21, 11, 5, 1016, 'FACTURATION', '2024-12-26 09:36:18'),
(33, 21, 11, 5, 1016, 'FACTURATION', '2024-12-26 10:16:54'),
(34, 21, 11, 5, 1016, 'FACTURATION', '2024-12-26 10:54:31'),
(35, 28, 3, 7, 1001, 'PROFORMA', '2024-12-27 15:01:08'),
(36, 22, 3, 5, 1017, 'FACTURATION', '2025-01-08 17:22:56'),
(37, 24, 3, 5, 1018, 'FACTURATION', '2025-01-08 17:26:48'),
(38, 30, 3, 5, 1019, 'FACTURATION', '2025-01-08 17:47:31'),
(39, 28, 11, 5, 1020, 'FACTURATION', '2025-01-16 10:42:23'),
(40, 31, 11, 5, 1021, 'FACTURATION', '2025-01-17 12:36:43'),
(41, 33, 11, 5, 1022, 'FACTURATION', '2025-01-17 12:47:03'),
(42, 34, 11, 5, 1023, 'FACTURATION', '2025-01-21 08:58:07'),
(43, 35, 11, 5, 1024, 'FACTURATION', '2025-01-21 14:57:16'),
(44, 28, 11, 5, 1025, 'FACTURATION', '2025-01-23 09:39:10'),
(45, 38, 11, 5, 1026, 'FACTURATION', '2025-01-23 10:11:44'),
(46, 38, 11, 7, 1002, 'PROFORMA', '2025-01-24 08:06:15'),
(47, 38, 11, 5, 1027, 'FACTURATION', '2025-01-24 13:37:59'),
(48, 38, 11, 5, 1025, 'FACTURATION', '2025-01-24 13:44:33'),
(49, 39, 3, 7, 1003, 'PROFORMA', '2025-01-25 06:34:32'),
(50, 40, 3, 7, 1004, 'PROFORMA', '2025-01-25 06:36:07'),
(51, 41, 3, 7, 1005, 'PROFORMA', '2025-01-25 08:18:34'),
(52, 42, 3, 7, 1006, 'PROFORMA', '2025-01-25 11:03:27'),
(53, 43, 3, 7, 1007, 'PROFORMA', '2025-01-25 11:49:19'),
(54, 44, 3, 7, 1008, 'PROFORMA', '2025-01-25 11:50:22'),
(55, 38, 11, 5, 1028, 'FACTURATION', '2025-01-27 09:06:15'),
(56, 38, 11, 5, 1028, 'FACTURATION', '2025-01-27 09:19:30'),
(57, 1, 11, 7, 1009, 'PROFORMA', '2025-01-27 11:38:12'),
(58, 1, 11, 7, 1003, 'PROFORMA', '2025-01-27 11:39:44'),
(59, 38, 11, 7, 1003, 'PROFORMA', '2025-01-27 11:44:30'),
(60, 34, 11, 3, 0, '', '2025-01-27 12:03:21'),
(61, 38, 11, 5, 1028, 'FACTURATION', '2025-01-27 12:20:57'),
(62, 38, 11, 5, 1029, 'FACTURATION', '2025-01-28 10:38:52'),
(63, 38, 11, 5, 1029, 'FACTURATION', '2025-01-28 10:39:04'),
(64, 38, 11, 5, 1030, 'FACTURATION', '2025-01-28 10:40:12'),
(65, 45, 11, 5, 1029, 'FACTURATION', '2025-01-28 10:43:00'),
(66, 1, 3, 7, 1010, 'PROFORMA', '2025-02-01 12:25:38'),
(67, 46, 3, 5, 1031, 'FACTURATION', '2025-02-06 10:15:25'),
(68, 48, 3, 5, 1032, 'FACTURATION', '2025-02-15 11:27:59'),
(69, 47, 3, 5, 1033, 'FACTURATION', '2025-02-20 07:13:23'),
(70, 50, 3, 5, 1034, 'FACTURATION', '2025-02-20 07:17:46'),
(71, 50, 3, 4, 0, 'réduit a 6jours ', '2025-02-24 08:39:35'),
(72, 51, 3, 5, 1035, 'FACTURATION', '2025-02-24 08:41:49'),
(73, 49, 3, 5, 1036, 'FACTURATION', '2025-02-25 10:37:24'),
(74, 53, 2, 5, 1037, 'FACTURATION', '2025-03-06 03:39:38'),
(75, 53, 2, 7, 1011, 'PROFORMA', '2025-03-06 03:41:05'),
(76, 54, 3, 5, 1038, 'FACTURATION', '2025-03-07 09:12:06'),
(77, 1, 2, 5, 1039, 'FACTURATION', '2025-03-13 06:05:45'),
(78, 55, 3, 5, 1040, 'FACTURATION', '2025-03-18 15:07:56'),
(79, 55, 3, 4, 0, '', '2025-03-18 15:12:48'),
(80, 56, 3, 5, 1041, 'FACTURATION', '2025-03-18 15:13:36'),
(81, 57, 3, 3, 0, '', '2025-03-19 08:54:48'),
(82, 57, 3, 5, 1042, 'FACTURATION', '2025-03-19 08:55:38'),
(83, 1, 2, 7, 1012, 'PROFORMA', '2025-03-20 18:03:01'),
(84, 1, 2, 7, 1012, 'PROFORMA', '2025-03-20 18:21:03'),
(85, 58, 13, 7, 1013, 'PROFORMA', '2025-10-15 10:46:08'),
(86, 58, 13, 7, 1014, 'PROFORMA', '2025-10-15 11:11:29'),
(87, 60, 13, 7, 1015, 'PROFORMA', '2025-10-15 11:21:15'),
(88, 61, 13, 7, 1016, 'PROFORMA', '2025-10-15 12:18:02'),
(89, 62, 13, 7, 1017, 'PROFORMA', '2025-10-20 07:14:10'),
(90, 62, 13, 5, 1017, 'FACTURATION', '2025-10-20 07:14:50'),
(91, 62, 13, 7, 1018, 'PROFORMA', '2025-10-20 07:17:11'),
(92, 62, 13, 7, 1019, 'PROFORMA', '2025-10-20 07:19:52'),
(93, 63, 13, 7, 1020, 'PROFORMA', '2025-10-20 07:40:01');

-- --------------------------------------------------------

--
-- Structure de la table `loc_statut`
--

CREATE TABLE `loc_statut` (
  `STATUT_LOC_ID` tinyint(4) NOT NULL,
  `DESCRIPTION` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `loc_statut`
--

INSERT INTO `loc_statut` (`STATUT_LOC_ID`, `DESCRIPTION`) VALUES
(1, 'En attente'),
(2, 'En cours'),
(3, 'Terminée'),
(4, 'Annulée '),
(5, 'Facturée '),
(6, 'Payée'),
(7, 'Proforma');

-- --------------------------------------------------------

--
-- Structure de la table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `logs` varchar(500) NOT NULL,
  `date_time` datetime NOT NULL,
  `username` varchar(60) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_adresse` varchar(50) NOT NULL COMMENT 'adresse ip',
  `operating_system` varchar(100) NOT NULL COMMENT 'se',
  `browser_used` varchar(100) NOT NULL COMMENT 'navigateur'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `statut`
--

CREATE TABLE `statut` (
  `STATUT_ID` tinyint(1) NOT NULL,
  `DESCRIPTION` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `statut`
--

INSERT INTO `statut` (`STATUT_ID`, `DESCRIPTION`) VALUES
(1, 'Actif'),
(2, 'Inactif');

-- --------------------------------------------------------

--
-- Structure de la table `vehicule`
--

CREATE TABLE `vehicule` (
  `VEHICULE_ID` int(11) NOT NULL,
  `MARQUE_ID` tinyint(4) NOT NULL,
  `MODELE_ID` tinyint(4) NOT NULL,
  `PLAQUE` varchar(20) NOT NULL,
  `CONSOMMATION_ID` tinyint(4) NOT NULL,
  `PRIX_JOURNALIER` float NOT NULL,
  `CARTE_ROSE` varchar(100) NOT NULL,
  `CONTTROLE_TECHNIQUE` varchar(100) NOT NULL,
  `ASSURANCE` varchar(100) NOT NULL,
  `REDOVANCE_ROUTIERE` varchar(100) NOT NULL,
  `PHOTO` varchar(80) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `STATUT_ID` tinyint(4) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vehicule`
--

INSERT INTO `vehicule` (`VEHICULE_ID`, `MARQUE_ID`, `MODELE_ID`, `PLAQUE`, `CONSOMMATION_ID`, `PRIX_JOURNALIER`, `CARTE_ROSE`, `CONTTROLE_TECHNIQUE`, `ASSURANCE`, `REDOVANCE_ROUTIERE`, `PHOTO`, `USER_ID`, `STATUT_ID`, `DATE_INSERTION`) VALUES
(1, 1, 2, 'I3104A', 2, 450000, '672f22c934e54_doc.PNG', '672f22c936b5e_doc.PNG', '672f22c937ce3_doc.png', '6721d4709822e_doc.', '6721d4703123f_doc.', 2, 1, '2024-10-30 07:38:40'),
(2, 1, 2, 'L8058A', 2, 450000, '6721d56ac8d5f_doc.pdf', '6721d56ac9baa_doc.pdf', '6721d56aca00c_doc.pdf', '6721d56aca4cf_doc.', '6721d56ac8c25_doc.', 2, 1, '2024-10-30 07:42:50'),
(3, 1, 2, 'L6677A', 2, 450000, '6721d640936f7_doc.pdf', '6721d64094cc5_doc.pdf', '6721d64095231_doc.', '6721d64095291_doc.', '6721d640935c0_doc.', 2, 1, '2024-10-30 07:46:24'),
(4, 1, 2, 'D0979A', 2, 450000, '6721d6caeca94_doc.', '6721d6caecaef_doc.', '6721d6caecb33_doc.', '6721d6caecb6c_doc.', '6721d6caec92c_doc.', 2, 1, '2024-10-30 07:48:42'),
(5, 1, 2, 'D0978A', 2, 450000, '672b44a19dab5_doc.', '672b44a19db10_doc.', '672b44a19db60_doc.', '672b44a19db9a_doc.', '672b44a19d953_doc.', 11, 1, '2024-11-06 11:27:45'),
(6, 1, 3, 'D2342A', 2, 450000, '672b455468ef0_doc.', '672b455468f4a_doc.', '672b455468f9e_doc.', '672b455468fdf_doc.', '672b455468d8a_doc.', 3, 1, '2024-11-06 11:30:44'),
(7, 2, 13, 'E8256A', 2, 800000, '672c862b36dd1_doc.', '672c862b36e1c_doc.', '672c862b36e51_doc.', '672c862b36e7e_doc.', '672c862b36ca5_doc.', 3, 1, '2024-11-07 10:19:39'),
(8, 1, 2, 'I6327A', 2, 450000, '6731f63c071ae_doc.', '6731f63c071f0_doc.', '6731f63c0721e_doc.', '6731f63c07246_doc.', '6731f63c07082_doc.', 11, 1, '2024-11-11 13:19:08'),
(9, 1, 4, 'L8914A', 1, 150000, '673af913092c6_doc.', '673af91309305_doc.', '673af91309357_doc.', '673af91309378_doc.', '673af912e77cf_doc.', 3, 1, '2024-11-18 09:21:39'),
(12, 1, 8, 'E2385A', 1, 450000, '673dbb74e897e_doc.', '673dbb74e89a9_doc.', '673dbb74e89c7_doc.', '673dbb74e89e2_doc.', '673dbb74e8886_doc.', 11, 1, '2024-11-20 11:35:32'),
(13, 1, 2, 'K2987A', 1, 450000, '673dc1c3d5700_doc.', '673dc1c3d5735_doc.', '673dc1c3d5763_doc.', '673dc1c3d5798_doc.', '673dc1c3d560a_doc.', 11, 1, '2024-11-20 12:02:27'),
(14, 1, 8, 'F2060A', 1, 300000, '67444e3c63bdf_doc.', '67444e3c63c14_doc.', '67444e3c63c34_doc.', '67444e3c63c4f_doc.', '67444e3c4867c_doc.', 11, 1, '2024-11-25 11:15:24'),
(15, 1, 2, 'L0174A', 2, 450000, '67486846aafe5_doc.', '67486846ab023_doc.', '67486846ab042_doc.', '67486846ab05d_doc.', '67486846aaecb_doc.', 11, 1, '2024-11-28 13:55:34'),
(16, 1, 2, 'L3714A', 2, 450000, '6748686ff3c3c_doc.', '6748686ff3c68_doc.', '6748686ff3c86_doc.', '6748686ff3ca1_doc.', '6748686ff3b50_doc.', 11, 1, '2024-11-28 13:56:15'),
(17, 1, 2, 'K6529A', 2, 450000, '674868a56addd_doc.', '674868a56ae0d_doc.', '674868a56ae2f_doc.', '674868a56ae4c_doc.', '674868a56acf9_doc.', 11, 1, '2024-11-28 13:57:09'),
(18, 1, 2, 'K4691A', 2, 450000, '674868ca61f9d_doc.', '674868ca61fd3_doc.', '674868ca61ffa_doc.', '674868ca6201b_doc.', '674868ca61ea8_doc.', 11, 1, '2024-11-28 13:57:46'),
(19, 1, 2, 'I2441A', 2, 450000, '674aee2d8a661_doc.', '674aee2d8a692_doc.', '674aee2d8a6b3_doc.', '674aee2d8a6cf_doc.', '674aee2d8a564_doc.', 11, 1, '2024-11-30 11:51:25'),
(20, 1, 2, 'I9778A', 2, 450000, '675ac07568b17_doc.', '675ac07568b42_doc.', '675ac07568b63_doc.', '675ac07568b83_doc.', '675ac07568a6c_doc.', 11, 1, '2024-12-12 11:52:37'),
(21, 1, 2, 'I8283A', 2, 450000, '678f5ca4b249c_doc.', '678f5ca4b24c5_doc.', '678f5ca4b24e5_doc.', '678f5ca4b2503_doc.', '678f5ca4b23f6_doc.', 11, 1, '2025-01-21 09:36:52'),
(22, 1, 8, 'F8833A', 2, 450000, '6791ffa5edfee_doc.', '6791ffa5ee024_doc.', '6791ffa5ee046_doc.', '6791ffa5ee064_doc.', '6791ffa5edf40_doc.', 11, 1, '2025-01-23 09:36:53'),
(23, 1, 2, 'F8008A', 2, 500000, '67a47f5965cf6_doc.', '67a47f5965d1f_doc.', '67a47f5965d40_doc.', '67a47f5965d5f_doc.', '67a47f5965c4c_doc.', 3, 1, '2025-02-06 10:22:33'),
(24, 1, 2, 'L9838A', 2, 800000, '67ac5fb7b2cf7_doc.', '67ac5fb7b2d38_doc.', '67ac5fb7b2d6f_doc.', '67ac5fb7b2d9e_doc.', '67ac5fb7b0099_doc.', 3, 1, '2025-02-12 09:45:43'),
(25, 1, 2, 'M0404A', 2, 500000, '68f8a4d58c7e5_doc.', '68f8a4d58c82a_doc.', '68f8a4d58c849_doc.', '68f8a4d58c86b_doc.', '68f8a4d58c36a_doc.', 13, 1, '2025-10-22 10:33:09');

-- --------------------------------------------------------

--
-- Structure de la table `vehicule_chauffeur`
--

CREATE TABLE `vehicule_chauffeur` (
  `VEH_CHAUFFEUR_ID` int(11) NOT NULL,
  `VEHICULE_ID` int(11) NOT NULL,
  `CHAUFFEUR_ID` int(11) NOT NULL,
  `DATE_ACTION` date NOT NULL,
  `DATE_FIN` date DEFAULT NULL,
  `USER_ID` int(11) NOT NULL,
  `STATUT_ID` tinyint(1) NOT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vehicule_chauffeur`
--

INSERT INTO `vehicule_chauffeur` (`VEH_CHAUFFEUR_ID`, `VEHICULE_ID`, `CHAUFFEUR_ID`, `DATE_ACTION`, `DATE_FIN`, `USER_ID`, `STATUT_ID`, `DATE_INSERTION`) VALUES
(1, 1, 1, '2024-11-09', NULL, 2, 1, '2024-11-09 09:57:47');

-- --------------------------------------------------------

--
-- Structure de la table `veh_chauffeur`
--

CREATE TABLE `veh_chauffeur` (
  `CHAUFFEUR_ID` int(11) NOT NULL,
  `NOM` varchar(50) NOT NULL,
  `PRENOM` varchar(50) NOT NULL,
  `TEL` varchar(50) NOT NULL,
  `EMAIL` varchar(50) DEFAULT NULL,
  `CNI` varchar(50) NOT NULL,
  `PERMIS_CONDUIRE` varchar(50) NOT NULL,
  `DATE_NAISSANCE` date NOT NULL,
  `ADRESSE` text NOT NULL,
  `STATUT_ID` tinyint(1) NOT NULL,
  `USER_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_chauffeur`
--

INSERT INTO `veh_chauffeur` (`CHAUFFEUR_ID`, `NOM`, `PRENOM`, `TEL`, `EMAIL`, `CNI`, `PERMIS_CONDUIRE`, `DATE_NAISSANCE`, `ADRESSE`, `STATUT_ID`, `USER_ID`) VALUES
(1, 'NISHIMWE ', 'ALEX', '65287401', 'nishimwalex4@gmail.com', '531.18.01/005722', 'PNC0080503', '1996-05-10', 'Kin3 avenue gasibe numéro 30', 1, 1),
(2, 'SINARINZI', 'JEROME', '65849810', 'jeromesinarinzi85@gmail.com', '531.1802/12006', 'PNC0025190', '1985-08-17', 'Nyakabiga1,6eme avenue, numéro 21', 1, 1),
(3, 'SENGOGA', 'EMMANUEL', '67946968', '', '0501/54.453', 'PNC0214170', '1982-12-25', 'Nyakabiga2, 5eme avenue, numéro 11', 1, 1),
(4, 'NSHIMIRIMANA', 'FELIX', '61148199', 'felixnshimi95@gmail.com', '0308/53.784', 'PNC0032522', '1988-01-01', 'Cibitoke 8eme avenue numéro 66', 1, 1),
(5, 'ARAKAZA ', 'ARISTIDE', '67171127', 'arakazaaristide20@gmail.com', '0302/82.501', 'PNC0112746', '2000-12-14', 'Mutakura 9eme avenue, numéro 46', 1, 1),
(6, 'RUMURI', 'Aldo Diocres', '66497488', 'rumurialdodiocres@gmail.com', '0000000000', 'pnc0189084', '2000-07-08', 'KINANIRA3', 1, 1),
(7, 'MUNEZERO', 'Olivier', '66321936', '', '0000000', 'PNC0037128', '1990-06-01', 'Musaga,AV19/5', 1, 1),
(8, 'MUKAMARAKIZA', 'Olivier', '79826238', '', '0201/287.960', 'PNC0068417', '1989-01-01', 'KINANIRA', 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `veh_consommation`
--

CREATE TABLE `veh_consommation` (
  `CONSOMMATION_ID` tinyint(4) NOT NULL,
  `DESCRIPTION` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_consommation`
--

INSERT INTO `veh_consommation` (`CONSOMMATION_ID`, `DESCRIPTION`) VALUES
(1, 'Essence'),
(2, 'Diesel');

-- --------------------------------------------------------

--
-- Structure de la table `veh_entretien`
--

CREATE TABLE `veh_entretien` (
  `ENTRETIEN_ID` int(11) NOT NULL,
  `VEHICULE_ID` int(11) DEFAULT NULL,
  `CHAUFFEUR_ID` int(11) DEFAULT NULL,
  `TYPE_ENTRETIEN_ID` tinyint(4) NOT NULL,
  `PRIX` float NOT NULL,
  `DATE_ACTION` date NOT NULL,
  `ECHEANCE` date DEFAULT NULL,
  `KILOMETRAGE_RETOUR` float DEFAULT NULL,
  `UPLOAD_FACTURE` varchar(100) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `STATUT_ID` tinyint(1) NOT NULL DEFAULT 1,
  `COMMENTAIRE` text DEFAULT NULL,
  `DATE_INSERTION` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_entretien`
--

INSERT INTO `veh_entretien` (`ENTRETIEN_ID`, `VEHICULE_ID`, `CHAUFFEUR_ID`, `TYPE_ENTRETIEN_ID`, `PRIX`, `DATE_ACTION`, `ECHEANCE`, `KILOMETRAGE_RETOUR`, `UPLOAD_FACTURE`, `USER_ID`, `STATUT_ID`, `COMMENTAIRE`, `DATE_INSERTION`) VALUES
(1, 3, 0, 8, 270000, '2024-11-05', '0000-00-00', 0, '672b439a5d411_doc.', 3, 1, ' Achat bidon de 20l au marchE noir', '2024-11-06 11:23:22'),
(2, 5, 0, 8, 270000, '2024-11-05', '0000-00-00', 0, '672c7835b4e34_doc.', 3, 1, ' Achat carburant@black market', '2024-11-07 09:20:06'),
(3, 0, 0, 7, 640000, '2024-11-07', '0000-00-00', 0, '672c85542f623_doc.pdf', 3, 1, ' Facture Entretien Camion(bande frein+2filtres a huile+M.o) ', '2024-11-07 10:16:05'),
(4, 7, 0, 5, 640000, '2024-11-05', '0000-00-00', 0, '672c892f262c3_doc.pdf', 3, 1, ' Entretien Camion +Achats(B.freins+2filtres a huile+M.o)   ', '2024-11-07 10:23:55'),
(6, 7, 0, 3, 100000, '2024-10-12', '2025-10-12', 0, '672c8b7e8be1c_doc.', 3, 1, 'Payement d’assurance', '2024-11-07 10:42:22'),
(8, 7, 0, 4, 3600000, '2024-10-17', '0000-00-00', 0, '672c8c980d157_doc.', 3, 1, ' Achats(2 pneus)', '2024-11-07 10:47:04'),
(10, 7, 0, 5, 200000, '2024-10-12', '0000-00-00', 0, '672c8e0d3b11a_doc.', 3, 1, ' Impôt forfaitaire', '2024-11-07 10:53:17'),
(11, 7, 0, 5, 350000, '2024-10-26', '0000-00-00', 0, '672c8e8405558_doc.', 3, 1, 'Achat de Jante', '2024-11-07 10:55:16'),
(14, 2, 0, 3, 40000, '2024-07-28', '2025-07-28', 0, '673322885659a_doc.', 11, 1, 'ASSURANCE', '2024-11-12 10:40:24'),
(15, 2, 0, 2, 120000, '2024-07-31', '2025-07-31', 0, '673322c2a2f40_doc.', 11, 1, ' CONTRÔLE TECHNIQUE ', '2024-11-12 10:41:22'),
(16, 2, 0, 5, 160000, '2024-07-16', '0000-00-00', 0, '673323f3efcc6_doc.', 11, 1, ' Plaquette avant et arrière  ', '2024-11-12 10:46:27'),
(17, 2, 0, 5, 40000, '2024-08-05', '0000-00-00', 0, '67332462d7392_doc.', 11, 1, ' PINCAGE', '2024-11-12 10:48:18'),
(18, 8, 0, 2, 120000, '2024-08-04', '2025-08-04', 0, '6733267ae34f3_doc.', 11, 1, ' Contrôle technique  ', '2024-11-12 10:57:14'),
(19, 8, 0, 3, 40000, '2024-08-28', '2025-08-28', 0, '673326bed4d50_doc.', 11, 1, ' Assurance', '2024-11-12 10:58:22'),
(20, 8, 0, 5, 160000, '2024-07-12', '0000-00-00', 0, '67332827eddf0_doc.', 11, 1, 'Plaquette avant et arrière  ', '2024-11-12 11:04:23'),
(21, 3, 0, 2, 120000, '2024-09-04', '2025-09-04', 0, '67332b8c3db26_doc.', 11, 1, 'Contrôle technique ', '2024-11-12 11:18:52'),
(22, 3, 0, 3, 40000, '2024-08-28', '2025-08-28', 0, '67332bc6556f5_doc.', 11, 1, ' ASSURANCE  ', '2024-11-12 11:19:50'),
(23, 3, 0, 1, 132000, '2024-07-11', '0000-00-00', 202589, '67332c96e71af_doc.', 11, 1, ' VIDANGE ', '2024-11-12 11:23:18'),
(24, 3, 0, 5, 40000, '2024-07-29', '0000-00-00', 0, '67332d1f561fb_doc.', 11, 1, ' PINÇAGE  ', '2024-11-12 11:25:35'),
(25, 3, 0, 5, 150000, '2024-08-03', '0000-00-00', 0, '67332d97b5a9f_doc.', 11, 1, ' Courroi de distribution', '2024-11-12 11:27:35'),
(26, 3, 0, 5, 90000, '2024-09-16', '0000-00-00', 0, '67332ddddb6da_doc.', 11, 1, ' Changement plaquette', '2024-11-12 11:28:45'),
(27, 4, 0, 4, 580000, '2024-07-02', '0000-00-00', 0, '6733302068880_doc.', 11, 1, ' Nouveau pneu', '2024-11-12 11:38:24'),
(28, 4, 0, 2, 120000, '2024-08-28', '2025-08-28', 0, '6733309f55fdb_doc.', 11, 1, ' Contrôle technique', '2024-11-12 11:40:31'),
(29, 4, 0, 3, 40000, '2024-10-10', '2025-10-10', 0, '67333cb5656b3_doc.', 11, 1, ' Assurance', '2024-11-12 12:32:05'),
(30, 4, 0, 5, 40000, '2024-07-19', '0000-00-00', 0, '67333de56ff1f_doc.', 11, 1, ' Changement de filtrage', '2024-11-12 12:37:09'),
(31, 4, 0, 5, 5000, '2024-07-19', '0000-00-00', 0, '6733402419703_doc.', 11, 1, ' Remplacement d’ampoule ', '2024-11-12 12:46:44'),
(32, 8, 0, 1, 132000, '2024-08-05', '0000-00-00', 250888, '673341288055a_doc.', 11, 1, ' Vidange', '2024-11-12 12:51:04'),
(33, 4, 0, 1, 154000, '2024-07-19', '0000-00-00', 326686, '673343c46a7c9_doc.', 11, 1, ' Vidange', '2024-11-12 13:02:12'),
(34, 4, 0, 5, 15000, '2024-08-04', '0000-00-00', 0, '673344547487f_doc.', 11, 1, ' l’huile d’hydraulique  ', '2024-11-12 13:04:36'),
(35, 4, 0, 5, 15000, '2024-08-26', '0000-00-00', 0, '673344b205392_doc.', 11, 1, ' Essuie-Glace', '2024-11-12 13:06:10'),
(36, 4, 0, 5, 15000, '2024-08-26', '0000-00-00', 0, '6733452524901_doc.', 11, 1, ' 1L dhydraulique ', '2024-11-12 13:08:05'),
(37, 4, 0, 5, 80000, '2024-09-16', '0000-00-00', 0, '673345697783f_doc.', 11, 1, ' PLAQUETTE ', '2024-11-12 13:09:13'),
(38, 4, 0, 5, 150000, '2024-09-16', '0000-00-00', 0, '673345bd54c44_doc.', 11, 1, ' Maitre cylindre', '2024-11-12 13:10:37'),
(39, 4, 0, 5, 200000, '2024-09-16', '0000-00-00', 0, '6733474c6a13e_doc.', 11, 1, ' Remplacement mâchoire arrière (cote chauffeur) ', '2024-11-12 13:17:16'),
(40, 4, 0, 5, 7000, '2024-11-09', '0000-00-00', 0, '673348dd7af10_doc.', 11, 1, ' Nettoyage véhicule ', '2024-11-12 13:23:57'),
(41, 4, 0, 5, 1160000, '2024-11-02', '0000-00-00', 0, '6733499d69bf9_doc.', 11, 1, ' Remplacement de deux pneus arrières tout neuf', '2024-11-12 13:27:09'),
(42, 4, 0, 5, 12000, '2024-11-09', '0000-00-00', 0, '67334a27b376c_doc.', 11, 1, ' 1L l’huile hydraulique', '2024-11-12 13:29:27'),
(43, 3, 0, 5, 7000, '2024-11-11', '0000-00-00', 0, '67334b7e41179_doc.', 11, 1, ' Nettoyage du vehicule', '2024-11-12 13:35:10'),
(44, 3, 0, 1, 138000, '2024-11-11', '0000-00-00', 210762, '67334bf31430b_doc.', 11, 1, ' Vidange', '2024-11-12 13:37:07'),
(45, 6, 0, 5, 150000, '2024-08-05', '0000-00-00', 0, '67334ea7c5d66_doc.', 11, 1, ' Maitre cylindre', '2024-11-12 13:48:39'),
(46, 6, 0, 5, 150000, '2024-09-16', '0000-00-00', 0, '67334ee82345b_doc.', 11, 1, ' Maitre cylindre', '2024-11-12 13:49:44'),
(47, 4, 0, 1, 138000, '2024-11-02', '0000-00-00', 327736, '67334f6c71f8f_doc.', 11, 1, ' VIDANGE', '2024-11-12 13:51:56'),
(48, 0, 0, 7, 200000, '2024-11-12', '0000-00-00', 0, '673351ddd80ef_doc.', 11, 1, ' LOYER OCTOBRE 2024 ', '2024-11-12 14:02:21'),
(49, 0, 0, 7, 150000, '2024-11-12', '0000-00-00', 0, '6735b57886714_doc.', 11, 1, ' INTERNET', '2024-11-14 09:31:52'),
(50, 0, 2, 6, 100000, '2024-11-10', '0000-00-00', 0, '6735b90da05c4_doc.', 11, 1, ' FRAIS DE MISSION', '2024-11-14 09:47:09'),
(51, 0, 3, 6, 100000, '2024-11-10', '0000-00-00', 0, '6735b933602ea_doc.', 11, 1, ' FRAIS DE MISSION', '2024-11-14 09:47:47'),
(52, 6, 0, 5, 150000, '2024-08-05', '0000-00-00', 0, '6735ec77813c5_doc.', 11, 1, ' Tête de transmission', '2024-11-14 13:26:31'),
(53, 8, 0, 5, 150000, '2024-11-09', '0000-00-00', 0, '6735ed06a8322_doc.', 11, 1, ' Tête de transmission', '2024-11-14 13:28:54'),
(54, 8, 0, 5, 100000, '2024-11-09', '0000-00-00', 0, '6735ed463ccb8_doc.', 11, 1, ' COULOISION ', '2024-11-14 13:29:58'),
(55, 7, 0, 5, 575000, '2024-11-05', '0000-00-00', 0, '673dbf46add82_doc.', 11, 1, ' L huile moteur diessel', '2024-11-20 11:51:50'),
(56, 4, 0, 5, 149000, '2024-11-09', '0000-00-00', 0, '673dbfb92695d_doc.', 11, 1, ' l’huile moteur diesel', '2024-11-20 11:53:45'),
(57, 3, 0, 5, 149000, '2024-11-11', '0000-00-00', 0, '673dc006bd413_doc.', 11, 1, ' huile  moteur diesel', '2024-11-20 11:55:02'),
(58, 13, 0, 5, 87500, '2024-11-18', '0000-00-00', 0, '673dc24c378f8_doc.', 11, 1, ' Huile moteur  ', '2024-11-20 12:04:44'),
(59, 13, 0, 5, 20000, '2024-11-18', '0000-00-00', 0, '673dc2dfd6b6b_doc.', 11, 1, ' FILTRE', '2024-11-20 12:07:11'),
(60, 3, 0, 5, 10000, '2024-11-15', '0000-00-00', 0, '673efacd187d6_doc.', 11, 1, ' NETTOYAGE (Avec aspirateur) ', '2024-11-21 10:18:05'),
(61, 5, 0, 3, 47558, '2024-11-21', '2025-11-21', 0, '6740364e451f4_doc.', 11, 1, ' ASSURANCE ', '2024-11-22 08:44:14'),
(62, 13, 0, 3, 64183, '2024-11-20', '2025-11-20', 0, '674036ed67bfa_doc.', 11, 1, ' ASSURANCE', '2024-11-22 08:46:53'),
(63, 0, 1, 6, 200000, '2024-11-17', '0000-00-00', 0, '674051fb9e7ff_doc.', 11, 1, 'Frais de mission  ', '2024-11-22 10:42:19'),
(64, 0, 4, 6, 75000, '2024-11-21', '0000-00-00', 0, '674057e472efc_doc.', 3, 1, ' frais de mission 3jrs Tramwex', '2024-11-22 11:07:32'),
(65, 12, 0, 8, 430000, '2024-11-22', '0000-00-00', 0, '674059e35f165_doc.', 3, 1, ' Bidon marche noir a 266.000fbu plus 40l station a 165.000', '2024-11-22 11:16:03'),
(66, 5, 0, 1, 138000, '2024-11-21', '0000-00-00', 318690, '6740854cb3374_doc.', 11, 1, ' Vidange', '2024-11-22 14:21:16'),
(67, 0, 4, 6, 75000, '2024-11-20', '0000-00-00', 0, '6740860fe5960_doc.', 11, 2, ' Avance du salaire', '2024-11-22 14:24:31'),
(68, 0, 3, 6, 100000, '2024-11-17', '0000-00-00', 0, '6740869f8f935_doc.', 11, 1, ' Frais de mission', '2024-11-22 14:26:55'),
(69, 0, 1, 6, 200000, '2024-11-17', '0000-00-00', 0, '674086ee122a4_doc.', 11, 2, ' Frais de mission', '2024-11-22 14:28:14'),
(70, 7, 0, 4, 3600000, '2024-11-17', '0000-00-00', 0, '6740874376c96_doc.', 11, 1, ' Achat de deux pneus', '2024-11-22 14:29:39'),
(71, 0, 7, 6, 50000, '2024-11-21', '0000-00-00', 0, '67408900e8f0e_doc.', 11, 1, ' Frais de mission', '2024-11-22 14:37:04'),
(72, 0, 2, 6, 25000, '2024-11-20', '0000-00-00', 0, '674089469acbb_doc.', 11, 1, ' FRAIS DE MISSION', '2024-11-22 14:38:14'),
(73, 0, 2, 6, 50000, '2024-11-21', '0000-00-00', 0, '674089788a224_doc.', 11, 1, ' Avance du frais de mission ', '2024-11-22 14:39:04'),
(74, 0, 4, 6, 50000, '2024-11-23', '0000-00-00', 0, '6746e3cfbb517_doc.', 11, 1, ' Frais de mission 30jrs', '2024-11-27 10:18:07'),
(75, 0, 3, 6, 50000, '2024-11-23', '0000-00-00', 0, '6746e43b27df7_doc.', 11, 1, ' FRAIS DE MISSION du 30jrs', '2024-11-27 10:19:55'),
(76, 0, 2, 6, 100000, '2024-11-27', '0000-00-00', 0, '6746ede22894c_doc.', 11, 1, 'Frais de mission', '2024-11-27 11:01:06'),
(77, 0, 3, 6, 250000, '2024-11-27', '0000-00-00', 0, '6746f20cc99b5_doc.', 11, 1, ' Avance du frais de mission 30jrs', '2024-11-27 11:18:52'),
(78, 0, 3, 6, 100000, '2024-11-26', '0000-00-00', 0, '6746f3484ee4e_doc.', 11, 1, ' FRAIS DE MISSION(Avance)  30jrs', '2024-11-27 11:24:08'),
(79, 0, 4, 6, 250000, '2024-11-27', '0000-00-00', 0, '6746f4f40842e_doc.', 11, 1, 'Avance (Frais de mission) du 30 jrs', '2024-11-27 11:31:16'),
(80, 3, 0, 5, 10000, '2024-11-23', '0000-00-00', 0, '6746f75b6f609_doc.', 11, 1, ' Carwash+ aspirateur', '2024-11-27 11:41:31'),
(81, 3, 0, 5, 100000, '2024-11-23', '0000-00-00', 0, '6746f7b9caf59_doc.', 11, 1, ' Changement Plaquettes derrière ', '2024-11-27 11:43:05'),
(82, 3, 0, 5, 20000, '2024-11-23', '0000-00-00', 0, '6746f8103b6e4_doc.', 11, 1, ' Main d,oeuvre boika', '2024-11-27 11:44:32'),
(83, 8, 0, 5, 10000, '2024-11-23', '0000-00-00', 0, '6746f88c823ee_doc.', 11, 1, ' Carwash+ aspirateur', '2024-11-27 11:46:36'),
(84, 8, 0, 5, 4000, '2024-11-23', '0000-00-00', 0, '6746f8d2b6dc5_doc.', 11, 1, ' remplacement de deux ampoules de freins', '2024-11-27 11:47:46'),
(85, 8, 0, 1, 150000, '2024-11-23', '0000-00-00', 258149, '67472bdd6245c_doc.', 11, 1, ' Vidange  ', '2024-11-27 15:25:33'),
(86, 0, 8, 6, 1000000, '2024-11-22', '0000-00-00', 0, '67483f8551ffb_doc.', 11, 1, ' SALAIRE pour 500.000\r\nJUSTIFICATION de l’autre 500.000 cfr OLIVIER\r\n', '2024-11-28 11:01:41'),
(87, 0, 1, 6, 100000, '2024-11-28', '0000-00-00', 0, '67485cd0cf9c9_doc.', 11, 1, ' SALAIRE', '2024-11-28 13:06:40'),
(88, 0, 7, 6, 80000, '2024-11-26', '0000-00-00', 0, '6749c67b36e3f_doc.', 11, 1, ' AVANCE SUR SALAIRE', '2024-11-29 14:49:47'),
(89, 9, 0, 8, 80000, '2024-11-30', '0000-00-00', 0, '674afac853df6_doc.', 11, 2, ' CARBURANT', '2024-11-30 12:45:12'),
(90, 0, 7, 6, 125000, '2024-12-02', '0000-00-00', 0, '674d97f94b58b_doc.', 11, 1, ' AVANCE SUR SALAIRE', '2024-12-02 12:20:25'),
(91, 4, 0, 5, 10000, '2024-12-01', '0000-00-00', 0, '674ebc8101866_doc.', 11, 1, ' Nettoyage véhicule  ', '2024-12-03 09:08:33'),
(92, 4, 0, 5, 150000, '2024-11-24', '0000-00-00', 0, '674ebe853571c_doc.', 11, 1, ' Remplacement Tête de transmission (Cote passager) ', '2024-12-03 09:17:09'),
(93, 4, 0, 5, 80000, '2024-11-24', '0000-00-00', 0, '674ebf5753c3d_doc.', 11, 1, ' Remplacement plaquette de devant  ', '2024-12-03 09:20:39'),
(94, 4, 0, 5, 24000, '2024-11-24', '0000-00-00', 0, '674ebfdba92dc_doc.', 11, 1, ' 2Litres hydraulique oïl pour la boite de vitesse', '2024-12-03 09:22:51'),
(95, 0, 2, 6, 125000, '2024-12-04', '0000-00-00', 0, '6752dd1d0d85d_doc.', 11, 1, 'Frais de mission ', '2024-12-06 12:16:45'),
(96, 0, 3, 6, 150000, '2024-12-05', '0000-00-00', 0, '6752dd7d0b913_doc.', 11, 1, ' Avance (Frais de mission) 30jrs', '2024-12-06 12:18:21'),
(97, 8, 0, 5, 18000, '2024-12-05', '0000-00-00', 0, '6752de2609c2a_doc.', 11, 1, ' 2 litres ( l\'huile hydraulique)', '2024-12-06 12:21:10'),
(98, 5, 0, 8, 500000, '2024-12-05', '0000-00-00', 0, '6752eb312b055_doc.', 11, 1, ' CARBURANT', '2024-12-06 13:16:49'),
(99, 8, 0, 5, 200000, '2024-12-06', '0000-00-00', 0, '6752eb7c01b19_doc.', 11, 1, ' Plaquette (avant et arrière)', '2024-12-06 13:18:04'),
(100, 3, 0, 5, 100000, '2024-12-06', '0000-00-00', 0, '6752ebe2bdcc0_doc.', 11, 1, ' Plaquette (avant)', '2024-12-06 13:19:46'),
(101, 6, 0, 3, 254191, '2021-11-26', '2022-11-26', 0, '6752ec6d52282_doc.', 11, 1, ' ASSURANCE', '2024-12-06 13:22:05'),
(102, 3, 0, 3, 94191, '2024-11-26', '2025-11-26', 0, '6752eca280e08_doc.', 11, 1, ' ASSURANCE', '2024-12-06 13:22:58'),
(103, 8, 0, 3, 97368, '2024-11-26', '2025-11-26', 0, '6752ecdc0771d_doc.', 11, 1, ' ASSURANCE', '2024-12-06 13:23:56'),
(104, 0, 0, 7, 200000, '2024-12-06', '0000-00-00', 0, '6752f4288509c_doc.', 11, 1, 'LOYER( Novembre)', '2024-12-06 13:55:04'),
(105, 0, 0, 7, 300000, '2024-12-06', '0000-00-00', 0, '6752f497a5b18_doc.', 11, 1, ' Payement internet du mois d\'Octobre  et Novembre', '2024-12-06 13:56:55'),
(106, 4, 0, 5, 40000, '2024-12-08', '0000-00-00', 0, '6756c1c538cf7_doc.', 11, 1, ' Fixage contre choque par soudure  et Fixage tuyau d’échappement +support  arrière(main œuvre)', '2024-12-09 11:09:09'),
(107, 4, 0, 5, 10000, '2024-12-07', '0000-00-00', 0, '6756c2119147d_doc.', 11, 1, ' NETTOYAGE VEHICULE', '2024-12-09 11:10:25'),
(108, 5, 0, 5, 15000, '2024-12-08', '0000-00-00', 0, '6756c2bf5d5fe_doc.', 11, 1, ' Achat d1 litre d’huile hydraulique ', '2024-12-09 11:13:19'),
(109, 5, 0, 5, 10000, '2024-12-08', '0000-00-00', 0, '6756c307d9d01_doc.', 11, 1, ' NETTOYAGE VEHICULE', '2024-12-09 11:14:31'),
(110, 3, 0, 5, 40000, '2024-12-07', '0000-00-00', 0, '6756c3a0e58b4_doc.', 11, 1, ' Changement de filtre diessel ', '2024-12-09 11:17:04'),
(111, 8, 0, 5, 75000, '2024-12-07', '0000-00-00', 0, '6756c5c78522b_doc.', 11, 1, ' Serrage transition', '2024-12-09 11:26:15'),
(112, 8, 0, 5, 170000, '2024-12-07', '0000-00-00', 0, '6756c68850fbb_doc.', 11, 1, ' Bande a frein cte gauche ', '2024-12-09 11:29:28'),
(113, 8, 0, 5, 150000, '2024-12-07', '0000-00-00', 0, '6756c75222d05_doc.', 11, 1, ' Câble frein a main', '2024-12-09 11:32:50'),
(114, 0, 4, 6, 150000, '2024-12-08', '0000-00-00', 0, '6756d08636c20_doc.', 11, 1, ' FRAIS DE MISSION du 30jrs', '2024-12-09 12:12:06'),
(115, 0, 3, 6, 150000, '2024-12-09', '0000-00-00', 0, '6756d0d1c3aa1_doc.', 11, 2, 'Avance (frais de mission)', '2024-12-09 12:13:21'),
(116, 0, 7, 6, 125000, '2024-12-09', '0000-00-00', 0, '6756d0f87b41c_doc.', 11, 1, ' FRAIS DE MISSION', '2024-12-09 12:14:00'),
(117, 0, 4, 6, 150000, '2024-12-09', '0000-00-00', 0, '6756d11f250c5_doc.', 11, 2, 'Avance  (frais de mission)', '2024-12-09 12:14:39'),
(118, 0, 2, 6, 150000, '2024-12-08', '0000-00-00', 0, '6756d18d20bb7_doc.', 11, 1, 'Frais de mission', '2024-12-09 12:16:29'),
(119, 7, 0, 5, 20000, '2024-12-11', '0000-00-00', 0, '67616cae929ea_doc.', 11, 1, ' GRAISSAGE', '2024-12-17 13:21:02'),
(120, 0, 7, 6, 125000, '2024-12-16', '0000-00-00', 0, '6762b2ee6d00b_doc.', 11, 1, ' FRAIS DE MISSION', '2024-12-18 12:33:02'),
(121, 7, 0, 1, 625000, '2024-12-11', '0000-00-00', 97680, '67651d8bd3dd5_doc.', 11, 1, ' VIDANGE', '2024-12-20 08:32:27'),
(122, 5, 0, 5, 10000, '2024-12-14', '0000-00-00', 0, '676a84dbce5d6_doc.', 11, 1, ' Nettoyage véhicule', '2024-12-24 10:54:35'),
(123, 4, 0, 5, 10000, '2024-12-13', '0000-00-00', 0, '676a8534106d9_doc.', 11, 1, ' Nettoyage véhicule', '2024-12-24 10:56:04'),
(124, 4, 0, 5, 10000, '2024-12-15', '0000-00-00', 0, '676a859995165_doc.', 11, 1, ' Nettoyage véhicule', '2024-12-24 10:57:45'),
(125, 6, 0, 5, 10000, '2024-12-16', '0000-00-00', 0, '676a85cd9b85a_doc.', 11, 1, ' Nettoyage vehicule', '2024-12-24 10:58:37'),
(126, 6, 0, 5, 10000, '2024-12-21', '0000-00-00', 0, '676a85fe1a256_doc.', 11, 1, ' Nettoyage véhicule', '2024-12-24 10:59:26'),
(127, 0, 7, 6, 50000, '2024-12-23', '0000-00-00', 0, '676e5dbff2b75_doc.', 11, 1, ' Frais de mission', '2024-12-27 08:56:47'),
(128, 0, 3, 6, 150000, '2024-12-22', '0000-00-00', 0, '676e5e59e9f1f_doc.', 11, 1, ' Avance (Frais de mission) 30 jrs', '2024-12-27 08:59:21'),
(129, 3, 0, 5, 10000, '2024-12-25', '0000-00-00', 0, '676e605b04f3b_doc.', 11, 1, 'Nettoyage véhicule', '2024-12-27 09:07:55'),
(130, 0, 4, 6, 100000, '2024-12-24', '0000-00-00', 0, '676e63a26687a_doc.', 11, 1, 'Avance frais de mission du 30jrs', '2024-12-27 09:21:54'),
(131, 3, 0, 5, 75000, '2024-12-25', '0000-00-00', 0, '676e6d38d27ed_doc.', 11, 1, ' Serrage et vérification état plaquettes ', '2024-12-27 10:02:48'),
(132, 0, 3, 6, 100000, '2024-12-25', '0000-00-00', 0, '676e9271c7d86_doc.', 11, 1, ' Frais de mission 30jrs', '2024-12-27 12:41:37'),
(133, 0, 4, 6, 200000, '2024-12-27', '0000-00-00', 0, '676e92c286f2b_doc.', 11, 1, ' Frais de mission du 30jrs', '2024-12-27 12:42:58'),
(134, 0, 3, 6, 100000, '2024-12-27', '0000-00-00', 0, '678909e8d2ed8_doc.', 11, 1, ' Salaire de décembre ', '2025-01-16 14:30:17'),
(135, 0, 3, 6, 200000, '2024-12-31', '0000-00-00', 0, '67890c2caffe6_doc.', 11, 1, ' Frais de mission 2e mois liam holding', '2025-01-16 14:39:56'),
(136, 0, 3, 6, 100000, '2025-01-13', '0000-00-00', 0, '6789144debb81_doc.', 11, 1, ' Frais de mission 2e mois liam holding', '2025-01-16 15:14:37'),
(137, 0, 4, 6, 150000, '2025-01-03', '0000-00-00', 0, '678e0cfed0fd8_doc.', 11, 1, ' Salaire de décembre ', '2025-01-20 09:44:46'),
(138, 0, 4, 6, 200000, '2025-01-13', '0000-00-00', 0, '678e0df968dff_doc.', 11, 1, ' Frais de mission 2e mois liam holding', '2025-01-20 09:48:57'),
(139, 4, 0, 3, 93821, '2025-01-17', '2025-07-20', 0, '678e292c1e5dd_doc.', 11, 1, ' ASSURANCE', '2025-01-20 11:45:00'),
(140, 9, 0, 3, 32406, '2025-01-17', '2025-04-18', 0, '678e29d057612_doc.', 11, 1, ' ASSURANCE', '2025-01-20 11:47:44'),
(141, 4, 0, 5, 400000, '2024-12-13', '0000-00-00', 0, '678e3844b4706_doc.', 11, 1, 'Révision turbo \r\nChangement de deux courroies de distribution ', '2025-01-20 12:49:24'),
(142, 4, 0, 5, 40000, '2024-12-17', '0000-00-00', 0, '678e494fdd306_doc.', 11, 1, ' installation spotlight\r\nfixation parapluie', '2025-01-20 14:02:07'),
(143, 4, 0, 5, 5000, '2024-12-29', '0000-00-00', 0, '678e497cd06dc_doc.', 11, 1, ' Réparation pneu', '2025-01-20 14:02:52'),
(144, 4, 0, 5, 15000, '2024-12-29', '0000-00-00', 0, '678e49bb9e4ce_doc.', 11, 1, ' achat 1litre huile hydraulique', '2025-01-20 14:03:55'),
(145, 4, 0, 5, 15000, '2024-12-30', '0000-00-00', 0, '678e49ee9834a_doc.', 11, 1, ' Lavage véhicule', '2025-01-20 14:04:46'),
(146, 3, 0, 1, 138000, '2024-12-31', '0000-00-00', 210762, '678e4a5ef3940_doc.', 11, 1, ' vidange ', '2025-01-20 14:06:38'),
(147, 8, 0, 5, 180000, '2024-12-28', '0000-00-00', 0, '678e4b279c4ac_doc.', 11, 1, ' Disque de frein', '2025-01-20 14:09:59'),
(148, 0, 8, 6, 30000, '2025-01-17', '0000-00-00', 0, '678f5340cd593_doc.', 11, 1, 'le reste du frais de mission', '2025-01-21 08:56:48'),
(149, 0, 3, 6, 100000, '2025-01-20', '0000-00-00', 0, '678f5389b2233_doc.', 11, 1, ' Frais de mission 2e mois liam holding', '2025-01-21 08:58:01'),
(150, 3, 0, 5, 15000, '2024-12-25', '0000-00-00', 0, '678f58a25d174_doc.', 11, 1, 'Nettoyage véhicule', '2025-01-21 09:19:46'),
(151, 3, 0, 5, 75000, '2024-12-25', '0000-00-00', 0, '678f58de3c1cb_doc.', 11, 1, ' Serrage et vérification état plaquette', '2025-01-21 09:20:46'),
(152, 3, 0, 5, 75000, '2024-12-25', '0000-00-00', 0, '678f59d78b641_doc.', 11, 1, ' Serrage et vérification état plaquette', '2025-01-21 09:24:55'),
(153, 8, 0, 5, 100000, '2024-12-28', '0000-00-00', 0, '678f65f52f59f_doc.', 11, 1, ' Plaquette Arriere', '2025-01-21 10:16:37'),
(154, 8, 0, 5, 10000, '2024-12-28', '0000-00-00', 0, '678f6630bf168_doc.', 11, 1, ' L\'huile de frein', '2025-01-21 10:17:36'),
(155, 8, 0, 5, 15000, '2024-12-28', '0000-00-00', 0, '678f68f335427_doc.', 11, 1, ' l\'huile hydraulique  ', '2025-01-21 10:29:23'),
(156, 8, 0, 5, 120000, '2024-12-28', '0000-00-00', 0, '678f695301983_doc.', 11, 1, ' Bande a frein arrière', '2025-01-21 10:30:59'),
(157, 4, 0, 1, 162500, '2025-01-13', '0000-00-00', 336838, '6790e6a183a77_doc.', 11, 1, ' Vidange 6.5L', '2025-01-22 13:37:53'),
(158, 8, 0, 5, 20000, '2024-12-28', '0000-00-00', 0, '6790e7e924319_doc.', 11, 1, ' Gaine ', '2025-01-22 13:43:21'),
(159, 8, 0, 5, 70000, '2024-12-28', '0000-00-00', 0, '6790e81c90ec3_doc.', 11, 1, ' Biellette ', '2025-01-22 13:44:12'),
(160, 8, 0, 5, 15000, '2024-12-27', '0000-00-00', 0, '6790eb521ced7_doc.', 11, 1, 'lavage véhicule ', '2025-01-22 13:57:54'),
(161, 3, 0, 5, 15000, '2025-01-03', '0000-00-00', 0, '6790ec88437da_doc.', 11, 1, ' Lavage véhicule', '2025-01-22 14:03:04'),
(162, 3, 0, 5, 25000, '2025-01-03', '0000-00-00', 0, '6790ecc4e273a_doc.', 11, 1, ' Pincage', '2025-01-22 14:04:04'),
(163, 8, 0, 1, 150000, '2025-01-04', '0000-00-00', 259652, '6790edbe3a7b0_doc.', 11, 1, ' Vidange 6L ', '2025-01-22 14:08:14'),
(164, 3, 0, 5, 15000, '2025-01-06', '0000-00-00', 0, '6790ee72c60ec_doc.', 11, 1, ' Lavage véhicule ', '2025-01-22 14:11:14'),
(165, 8, 0, 5, 12000, '2025-01-14', '0000-00-00', 0, '6790eef005c5c_doc.', 11, 1, ' Huile de freinage 5000\r\nchangement plaquette tout cote avant/ main d\'oeuvre 7000  ', '2025-01-22 14:13:20'),
(166, 8, 0, 5, 100000, '2024-01-14', '0000-00-00', 0, '6790f0408d19e_doc.', 11, 1, ' Plaquette avant   ', '2025-01-22 14:18:56'),
(167, 8, 0, 5, 160000, '2024-12-28', '0000-00-00', 0, '6790f96762d01_doc.', 11, 1, ' Roture pressage', '2025-01-22 14:57:59'),
(168, 8, 0, 5, 160000, '2024-12-28', '0000-00-00', 0, '6790fa2059be6_doc.', 11, 1, ' Roture triangle haut', '2025-01-22 15:01:04'),
(169, 8, 0, 5, 10000, '2024-12-28', '0000-00-00', 0, '6790fa74f1916_doc.', 11, 1, ' couvre ladiateur', '2025-01-22 15:02:28'),
(170, 4, 0, 5, 20000, '2025-01-14', '0000-00-00', 0, '6791f9d0f1f9e_doc.', 11, 1, ' Achat de 2 ampoules', '2025-01-23 09:12:00'),
(171, 3, 0, 4, 20000, '2025-01-22', '0000-00-00', 0, '6791fc7ca9ee5_doc.', 11, 2, ' Essuie glace', '2025-01-23 09:23:24'),
(172, 3, 0, 4, 2500000, '2025-01-22', '0000-00-00', 0, '6791fcbb085e1_doc.', 11, 1, ' Achat de 2 pneus ', '2025-01-23 09:24:27'),
(173, 6, 0, 5, 20000, '2025-01-22', '0000-00-00', 0, '6791fd1e8a141_doc.', 11, 1, ' Essuie glace', '2025-01-23 09:26:06'),
(174, 6, 0, 5, 5000, '0205-01-22', '0000-00-00', 0, '6791fd867531b_doc.', 11, 1, ' ampoule', '2025-01-23 09:27:50'),
(175, 6, 0, 1, 162500, '2025-01-22', '0000-00-00', 336833, '6791fe1fe36d2_doc.', 11, 1, ' Vidange', '2025-01-23 09:30:23'),
(176, 22, 0, 5, 30000, '2025-01-22', '0000-00-00', 0, '6791ff0108730_doc.', 11, 1, ' Filtre ', '2025-01-23 09:34:09'),
(177, 3, 0, 5, 50000, '2025-01-22', '0000-00-00', 0, '67935dea33aa9_doc.', 11, 1, ' Pinçage * carrossage   ', '2025-01-24 10:31:22'),
(178, 3, 0, 5, 25000, '2025-01-22', '0000-00-00', 0, '67935e3bc9a38_doc.', 11, 1, ' Nettoyage véhicule  * moteur ', '2025-01-24 10:32:43'),
(179, 3, 0, 5, 10000, '2025-01-22', '0000-00-00', 0, '67936e9c59e7a_doc.', 11, 1, ' Serrage', '2025-01-24 11:42:36'),
(180, 21, 0, 5, 35000, '2025-01-22', '0000-00-00', 0, '67936f01daf58_doc.', 11, 1, ' Pinçage* serrage', '2025-01-24 11:44:17'),
(181, 0, 3, 6, 100000, '2025-01-28', '0000-00-00', 0, '6799fa4153d29_doc.', 11, 1, ' Frais de mission 2eme mois liam holding', '2025-01-29 10:52:01'),
(182, 4, 0, 5, 100000, '2025-01-29', '0000-00-00', 0, '679a31cb5515e_doc.', 11, 1, ' plaquette arrière ', '2025-01-29 14:48:59'),
(183, 4, 0, 5, 40000, '2025-01-29', '0000-00-00', 0, '679a3226a3896_doc.', 11, 1, ' soufflet transmission ', '2025-01-29 14:50:30'),
(184, 4, 0, 5, 20000, '2025-01-29', '0000-00-00', 0, '679a3284ba333_doc.', 11, 1, ' Bouscule amorti', '2025-01-29 14:52:04'),
(185, 0, 0, 7, 400000, '2025-01-31', '0000-00-00', 0, '679c8dc210803_doc.', 3, 1, ' LOYER JANVIER 2025', '2025-01-31 09:45:54'),
(186, 0, 0, 7, 300000, '2025-01-31', '0000-00-00', 0, '679cda6b3e5bc_doc.', 11, 1, ' INTERNET JANVIER 2025', '2025-01-31 15:12:59'),
(187, 0, 3, 6, 200000, '2025-01-31', '0000-00-00', 0, '679ce0e62f005_doc.', 11, 1, ' Frais de mission 2eme mois liam holding', '2025-01-31 15:40:38'),
(188, 22, 0, 1, 100000, '2025-01-22', '0000-00-00', 129754, '67a0c84d1712b_doc.', 11, 1, ' Vidange 4litres', '2025-02-03 14:44:45'),
(189, 0, 3, 6, 500000, '2025-02-03', '0000-00-00', 0, '67bc587c40550_doc.', 3, 1, ' 50.000 restant sur F.M+ 150.000+300.000Avance sur salaire', '2025-02-24 12:31:08'),
(190, 0, 4, 6, 300, '2025-02-13', '0000-00-00', 0, '67bc59806ec84_doc.', 3, 1, ' 150.000 restant sur F.M+ 150.000 Salaire du mois de janvier', '2025-02-24 12:35:28'),
(191, 0, 3, 6, 100, '2025-02-14', '0000-00-00', 0, '67bc5a7023b11_doc.', 3, 1, ' Avance sur F.M envoyé par Gervais { Lumicash }', '2025-02-24 12:39:28'),
(192, 0, 3, 6, 50, '2025-02-23', '0000-00-00', 0, '67bc5aef5d9b7_doc.', 3, 1, ' F.M au carwash chez Blaise', '2025-02-24 12:41:35'),
(193, 5, 0, 3, 48000, '2025-02-26', '2025-05-26', 0, '67c0293cb9768_doc.', 3, 1, ' Renouvellement assurance', '2025-02-27 09:58:36'),
(194, 5, 0, 5, 120, '2025-02-26', '0000-00-00', 0, '67c02a81d5fa1_doc.', 3, 1, 'Vidange Boite de vitesse 7litres d\'huile hydraulique+ Main doeuvre', '2025-02-27 10:04:01'),
(195, 0, 0, 7, 612000, '2025-02-26', '0000-00-00', 0, '67c02b2014234_doc.', 3, 1, ' Renouvellement Hébergement site web, Certificat SSl, Nom de Domaine', '2025-02-27 10:06:40'),
(196, 0, 3, 6, 50, '2025-03-01', '0000-00-00', 0, '67c6a964cabca_doc.', 3, 1, ' Avance Via Prosper', '2025-03-04 08:19:00'),
(197, 8, 0, 4, 2600000, '2025-03-02', '0000-00-00', 0, '67c6aa3995cb5_doc.', 3, 1, ' Changement 4 pneus from D0979A + Batterie from D0978A ', '2025-03-04 08:22:33'),
(198, 8, 0, 5, 59000, '2025-03-02', '0000-00-00', 0, '67c6abb370327_doc.', 3, 1, ' Attache portière(12.000) +Serrage boulots(25.000)+ Soudure amortisseur(7.000) left side +M.o changement pneus(15.000)', '2025-03-04 08:28:51'),
(199, 7, 0, 5, 120000, '2025-01-03', '0000-00-00', 0, '68e8c86259e9f_doc.', 13, 1, ' filtre a huile', '2025-10-10 09:48:34'),
(200, 7, 0, 5, 700000, '2025-10-03', '0000-00-00', 0, '68e8c89f10799_doc.', 13, 1, ' 2 Jantes', '2025-10-10 09:49:35'),
(201, 7, 0, 5, 500000, '2025-10-03', '0000-00-00', 0, '68e8c8d165c02_doc.', 13, 1, ' contre poid ', '2025-10-10 09:50:25'),
(202, 7, 0, 5, 200000, '2025-10-03', '0000-00-00', 0, '68e8c98e8c0a2_doc.', 13, 1, ' Gougeon x10', '2025-10-10 09:53:34'),
(203, 7, 0, 5, 700000, '2025-02-25', '0000-00-00', 0, '68e8c9e9ace01_doc.', 13, 1, ' Achat de deux jantes', '2025-10-10 09:55:05'),
(204, 7, 0, 5, 700000, '2025-02-25', '0000-00-00', 0, '68e8c9ea9639c_doc.', 13, 1, ' Achat de deux jantes', '2025-10-10 09:55:06'),
(205, 7, 0, 5, 500000, '2025-02-25', '0000-00-00', 0, '68e8ca236509f_doc.', 13, 1, 'contres poids ', '2025-10-10 09:56:03'),
(206, 7, 0, 5, 120000, '2025-02-25', '0000-00-00', 0, '68e8cc861d7ce_doc.', 13, 1, ' Filtre a huile x2', '2025-10-10 10:06:14'),
(207, 7, 0, 5, 200000, '2025-02-25', '0000-00-00', 0, '68e8ccdb8c27e_doc.', 13, 1, ' Gougeons[x10]', '2025-10-10 10:07:39'),
(208, 7, 0, 5, 3660000, '2025-02-25', '0000-00-00', 0, '68e8f7ba8c5de_doc.', 13, 1, ' 2pneus pour 3600000 +M.O DE 60Milles', '2025-10-10 13:10:34'),
(209, 7, 0, 5, 350000, '2025-05-20', '0000-00-00', 0, '68e8f8f6495a3_doc.', 13, 1, ' Achat pompe hydraule cabine de 300milles + Main d\'oeuvre de 50milles', '2025-10-10 13:15:50'),
(210, 7, 0, 5, 1980000, '2025-06-12', '0000-00-00', 0, '68e8fa38a4bfd_doc.', 13, 1, 'Achat de deux contre poids :1200000\r\nAchat Bande Frein :600milles\r\nMain d\'œuvre:180milles', '2025-10-10 13:21:12'),
(211, 7, 0, 5, 1752000, '2025-06-16', '0000-00-00', 0, '68e8fe2c0e660_doc.', 13, 1, ' Achat Clantin :1500000\r\nBourrage:120milles\r\noïl [x2] :32milles\r\nMain d\'œuvre :100milles', '2025-10-10 13:38:04'),
(212, 7, 0, 5, 80000, '2025-07-05', '0000-00-00', 0, '68e8fef3060c9_doc.', 13, 1, ' Boulot de bissilire:60milles\r\nMain d\'œuvre:20milles ', '2025-10-10 13:41:23'),
(213, 7, 0, 5, 20000, '2025-07-10', '0000-00-00', 0, '68e8ff64a0a76_doc.', 13, 1, 'Soudure de jante ', '2025-10-10 13:43:16'),
(214, 7, 0, 5, 150000, '2025-07-11', '0000-00-00', 0, '68e9042a907d6_doc.', 13, 1, ' Cylindre frais moteur', '2025-10-10 14:03:38'),
(215, 7, 0, 5, 120000, '2025-07-12', '0000-00-00', 0, '68e904d2d7f6c_doc.', 13, 1, 'Filtre Oïl(2)', '2025-10-10 14:06:26'),
(216, 7, 0, 5, 1500000, '2025-07-17', '0000-00-00', 0, '68e905dd003b4_doc.', 13, 1, ' Batterie', '2025-10-10 14:10:53'),
(217, 7, 0, 5, 650000, '2025-07-17', '0000-00-00', 0, '68e90627332f6_doc.', 13, 1, ' Huile de moteur ', '2025-10-10 14:12:07'),
(218, 7, 0, 5, 360000, '2025-07-17', '0000-00-00', 0, '68e9068272f79_doc.', 13, 1, ' Achat de 2 Ammortisseurs', '2025-10-10 14:13:38'),
(219, 7, 0, 5, 1000000, '2025-07-17', '0000-00-00', 0, '68e9075c8e7fa_doc.', 13, 1, ' Alternateur', '2025-10-10 14:17:16'),
(220, 7, 0, 5, 350000, '2025-08-04', '0000-00-00', 0, '68e907e91c394_doc.', 13, 1, 'Achat de jante ', '2025-10-10 14:19:37'),
(221, 7, 0, 5, 4000000, '2025-08-28', '0000-00-00', 0, '68e90832c4cf8_doc.', 13, 1, ' Achat de deux pneus ', '2025-10-10 14:20:50'),
(222, 7, 0, 5, 400000, '2025-08-28', '0000-00-00', 0, '68e9086396e27_doc.', 13, 1, ' Achat de jante', '2025-10-10 14:21:39'),
(223, 7, 0, 5, 128000, '2025-09-10', '0000-00-00', 0, '68e90ab09a7cf_doc.', 13, 1, ' Achat d\'une câble accélérateur', '2025-10-10 14:31:28'),
(224, 7, 0, 5, 400000, '2025-09-10', '0000-00-00', 0, '68ef5caea5cab_doc.', 3, 1, ' Achat de jante', '2025-10-15 09:34:54'),
(225, 7, 0, 5, 650000, '2025-09-10', '0000-00-00', 0, '68ef5ce6624cc_doc.', 3, 1, ' Huile moteur', '2025-10-15 09:35:50'),
(226, 7, 0, 7, 500000, '2025-09-17', '0000-00-00', 0, '68ef5d67bb048_doc.', 3, 1, ' Payement de conformité environnemental ', '2025-10-15 09:37:59'),
(227, 0, 0, 7, 340000, '2025-09-17', '0000-00-00', 0, '68ef5db1d24ad_doc.', 3, 1, ' Payement de l\'autorisation de transport', '2025-10-15 09:39:13'),
(228, 0, 0, 7, 660000, '2025-09-17', '0000-00-00', 0, '68ef621407e7d_doc.', 3, 1, ' Forfaitaires des 3 derniers trimestres de l\'année [2024-2025]', '2025-10-15 09:57:56'),
(229, 0, 0, 7, 200000, '2025-09-17', '0000-00-00', 0, '68ef6290b7d83_doc.', 3, 1, ' Forfaitaire du 1 er trimestre de l\'année 2025-2026', '2025-10-15 10:00:00'),
(230, 0, 0, 7, 24000, '2025-09-18', '0000-00-00', 0, '68ef6309d46a0_doc.', 3, 1, 'impression et autre  ', '2025-10-15 10:02:01'),
(231, 7, 0, 5, 171100, '2025-09-24', '0000-00-00', 0, '68ef63648b3d7_doc.', 3, 1, ' Achat du tige d\'accélérateur ', '2025-10-15 10:03:32'),
(232, 0, 0, 7, 142500, '2025-10-10', '0000-00-00', 0, '68ef63da1fd8f_doc.', 3, 1, 'Contrôle technique  ', '2025-10-15 10:05:30'),
(233, 0, 0, 7, 142500, '2025-09-10', '0000-00-00', 0, '68ef665190296_doc.', 13, 1, ' Contrôle technique', '2025-10-15 10:16:01'),
(234, 7, 0, 5, 70000, '2025-10-10', '0000-00-00', 0, '68ef68a7dbd2b_doc.', 13, 1, ' réflecteur de sécurité', '2025-10-15 10:25:59'),
(235, 7, 0, 5, 72000, '2025-10-10', '0000-00-00', 0, '68ef6960d1511_doc.', 13, 1, ' Cable d\'accélérateur', '2025-10-15 10:29:04'),
(236, 7, 0, 3, 90200, '2025-10-14', '2026-04-14', 0, '68ef69cfda36e_doc.', 13, 1, ' Assurance de 6 mois', '2025-10-15 10:30:55'),
(237, 7, 0, 2, 142500, '2025-10-10', '2026-10-10', 0, '68ef6a2f20b0f_doc.', 13, 1, ' Contrôle technique', '2025-10-15 10:32:31'),
(238, 0, 3, 6, 50000, '2025-10-11', '0000-00-00', 0, '68ef73a77811c_doc.', 13, 1, ' Avance sur son salaire', '2025-10-15 11:12:55'),
(239, 0, 3, 6, 200000, '2025-07-07', '0000-00-00', 0, '68f88f0dd9ca8_doc.', 13, 1, 'avance de son salaire ', '2025-10-22 09:00:13'),
(240, 0, 4, 6, 900000, '2025-08-05', '0000-00-00', 0, '68f88f9db42a2_doc.', 13, 1, ' salaire du mois de juillet', '2025-10-22 09:02:37'),
(241, 0, 3, 6, 385000, '2025-08-05', '0000-00-00', 0, '68f88fdc1922d_doc.', 13, 1, ' salaire du mois de juillet', '2025-10-22 09:03:40'),
(242, 5, 0, 4, 130000, '2025-08-13', '0000-00-00', 0, '68f8903117c75_doc.', 13, 1, ' Pneus de reserve', '2025-10-22 09:05:05'),
(243, 5, 0, 5, 6000, '2025-08-13', '0000-00-00', 0, '68f89069a7483_doc.', 13, 1, ' Huile de frein', '2025-10-22 09:06:01'),
(244, 6, 0, 2, 73400, '2025-07-07', '2026-07-07', 0, '68f89b7144c08_doc.', 13, 1, 'Contrôle Technique ', '2025-10-22 09:53:05'),
(245, 6, 0, 5, 250000, '2025-07-05', '0000-00-00', 0, '68f8a33659cb0_doc.', 13, 1, ' Changements des plaquettes avant et arrière', '2025-10-22 10:26:14'),
(246, 5, 0, 1, 132500, '2025-07-09', '0000-00-00', 1300, '68f8a3cc0f583_doc.', 13, 1, ' Vidange', '2025-10-22 10:28:44'),
(247, 25, 0, 1, 172250, '2025-07-21', '0000-00-00', 1400, '68f8a572e86e1_doc.', 13, 1, ' Vidange', '2025-10-22 10:35:46'),
(248, 3, 0, 1, 185500, '2025-07-21', '0000-00-00', 3000, '68f8a5f4b75ed_doc.', 13, 1, ' Vidange', '2025-10-22 10:37:56');

-- --------------------------------------------------------

--
-- Structure de la table `veh_entretien_histo`
--

CREATE TABLE `veh_entretien_histo` (
  `ENTRETIEN_HISTO_ID` int(11) NOT NULL,
  `ENTRETIEN_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `STATUT_ID` tinyint(1) NOT NULL,
  `COMMENTAIRE` text DEFAULT NULL,
  `DATE_INSERTION` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_entretien_histo`
--

INSERT INTO `veh_entretien_histo` (`ENTRETIEN_HISTO_ID`, `ENTRETIEN_ID`, `USER_ID`, `STATUT_ID`, `COMMENTAIRE`, `DATE_INSERTION`) VALUES
(1, 89, 11, 2, 'Changement du statut de depense', '2024-11-30 11:54:51'),
(2, 50, 2, 2, 'Changement du statut de depense', '2024-12-01 12:20:08'),
(3, 50, 2, 1, 'Changement du statut de depense', '2024-12-01 12:20:28'),
(4, 69, 11, 2, 'Changement du statut de depense', '2024-12-09 11:20:10'),
(5, 67, 11, 2, 'Changement du statut de depense', '2024-12-18 11:28:24'),
(6, 117, 11, 2, 'Changement du statut de depense', '2024-12-27 11:45:13'),
(7, 115, 11, 2, 'Changement du statut de depense', '2024-12-27 11:48:35'),
(8, 171, 11, 2, 'Changement du statut de depense', '2025-01-24 09:27:34');

-- --------------------------------------------------------

--
-- Structure de la table `veh_marque`
--

CREATE TABLE `veh_marque` (
  `MARQUE_ID` tinyint(4) NOT NULL,
  `DESCRIPTION` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_marque`
--

INSERT INTO `veh_marque` (`MARQUE_ID`, `DESCRIPTION`) VALUES
(1, 'TOYOTA'),
(2, 'SINOTRUCK'),
(3, 'KIA'),
(4, 'NISSAN');

-- --------------------------------------------------------

--
-- Structure de la table `veh_modele`
--

CREATE TABLE `veh_modele` (
  `MODELE_ID` tinyint(4) NOT NULL,
  `DESCRIPTION` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_modele`
--

INSERT INTO `veh_modele` (`MODELE_ID`, `DESCRIPTION`) VALUES
(1, 'RACTIS'),
(2, 'L/C PRADO-TX'),
(3, 'L/C PRADO-GX'),
(4, 'ALLION'),
(5, 'PORTE'),
(6, 'CARINA TI'),
(7, 'PREMIO'),
(8, 'MINI VAN (VOXY)'),
(9, 'SPORTAGE'),
(10, ' COASTER'),
(11, 'L/C PRADO-TXL'),
(12, 'L/C PRADO-V8'),
(13, 'HOWO'),
(14, 'PROBOX');

-- --------------------------------------------------------

--
-- Structure de la table `veh_statut`
--

CREATE TABLE `veh_statut` (
  `STATUT_ID` tinyint(1) NOT NULL,
  `DESCRIPTION` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_statut`
--

INSERT INTO `veh_statut` (`STATUT_ID`, `DESCRIPTION`) VALUES
(1, 'Disponible'),
(2, 'En location'),
(3, 'Déclassée');

-- --------------------------------------------------------

--
-- Structure de la table `veh_type_entretien`
--

CREATE TABLE `veh_type_entretien` (
  `TYPE_ENTRETIEN_ID` tinyint(4) NOT NULL,
  `DESCRIPTION` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `veh_type_entretien`
--

INSERT INTO `veh_type_entretien` (`TYPE_ENTRETIEN_ID`, `DESCRIPTION`) VALUES
(1, 'Vidange'),
(2, 'Contrôle technique '),
(3, 'Assurance'),
(4, 'Pneumatique'),
(5, 'Réparation ou entretien au garage'),
(6, 'Avance sur salaire'),
(7, 'Autres'),
(8, 'Carburant');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin_profil`
--
ALTER TABLE `admin_profil`
  ADD PRIMARY KEY (`PROFIL_ID`),
  ADD KEY `statutpro` (`STATUT_ID`);

--
-- Index pour la table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`USER_ID`),
  ADD KEY `PROFILE` (`PROFIL_ID`),
  ADD KEY `STATUTUSER` (`STATUT_ID`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`CLIENT_ID`),
  ADD KEY `typeclient` (`TYPE_ID`),
  ADD KEY `statutclient` (`STATUT_ID`),
  ADD KEY `clientuser` (`USER_ID`);

--
-- Index pour la table `client_type`
--
ALTER TABLE `client_type`
  ADD PRIMARY KEY (`TYPE_ID`);

--
-- Index pour la table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`LOCATION_ID`),
  ADD KEY `CLIENTSS` (`CLIENT_ID`),
  ADD KEY `USERLOC` (`USER_ID`),
  ADD KEY `STATUTLOC` (`STATUT_LOC_ID`),
  ADD KEY `NUM_FACTURE` (`NUM_FACTURE`),
  ADD KEY `NUM_PROF` (`NUM_PROF`),
  ADD KEY `WEEKEND_INCLUS` (`WEEKEND_INCLUS`);

--
-- Index pour la table `location_details`
--
ALTER TABLE `location_details`
  ADD PRIMARY KEY (`LOCATION_DET_ID`),
  ADD KEY `VEHICULEID` (`VEHICULE_ID`),
  ADD KEY `IDLOCATION` (`LOCATION_ID`),
  ADD KEY `stloc` (`STATUT_LOC_ID`);

--
-- Index pour la table `location_historique`
--
ALTER TABLE `location_historique`
  ADD PRIMARY KEY (`LOC_HISTO_ID`),
  ADD KEY `LOCSTATUS` (`STATUT_LOC_ID`),
  ADD KEY `LOCATIONID` (`LOCATION_DET_ID`);

--
-- Index pour la table `location_traitement`
--
ALTER TABLE `location_traitement`
  ADD PRIMARY KEY (`LOC_TRAIT_ID`),
  ADD KEY `LOCA` (`LOCATION_ID`),
  ADD KEY `UTIL` (`USER_ID`),
  ADD KEY `LOCSATUS` (`STATUT_LOC_ID`),
  ADD KEY `NUM` (`NUM`);

--
-- Index pour la table `loc_statut`
--
ALTER TABLE `loc_statut`
  ADD PRIMARY KEY (`STATUT_LOC_ID`);

--
-- Index pour la table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `statut`
--
ALTER TABLE `statut`
  ADD PRIMARY KEY (`STATUT_ID`);

--
-- Index pour la table `vehicule`
--
ALTER TABLE `vehicule`
  ADD PRIMARY KEY (`VEHICULE_ID`),
  ADD KEY `MARQUE` (`MARQUE_ID`),
  ADD KEY `MODELE` (`MODELE_ID`),
  ADD KEY `CONSOMATION` (`CONSOMMATION_ID`),
  ADD KEY `USER` (`USER_ID`),
  ADD KEY `STATUTVEH` (`STATUT_ID`);

--
-- Index pour la table `vehicule_chauffeur`
--
ALTER TABLE `vehicule_chauffeur`
  ADD PRIMARY KEY (`VEH_CHAUFFEUR_ID`),
  ADD KEY `VEHICUL` (`VEHICULE_ID`),
  ADD KEY `CHUAUF` (`CHAUFFEUR_ID`),
  ADD KEY `USERAFF` (`USER_ID`),
  ADD KEY `STATUSV` (`STATUT_ID`);

--
-- Index pour la table `veh_chauffeur`
--
ALTER TABLE `veh_chauffeur`
  ADD PRIMARY KEY (`CHAUFFEUR_ID`),
  ADD KEY `USERSAVE` (`USER_ID`),
  ADD KEY `STATUS` (`STATUT_ID`);

--
-- Index pour la table `veh_consommation`
--
ALTER TABLE `veh_consommation`
  ADD PRIMARY KEY (`CONSOMMATION_ID`);

--
-- Index pour la table `veh_entretien`
--
ALTER TABLE `veh_entretien`
  ADD PRIMARY KEY (`ENTRETIEN_ID`),
  ADD KEY `VEHICULEENTR` (`VEHICULE_ID`),
  ADD KEY `TYPENTRETIEN` (`TYPE_ENTRETIEN_ID`),
  ADD KEY `UTILISATEUR` (`USER_ID`),
  ADD KEY `CHAUFFEUR_ID` (`CHAUFFEUR_ID`),
  ADD KEY `STATT` (`STATUT_ID`);

--
-- Index pour la table `veh_entretien_histo`
--
ALTER TABLE `veh_entretien_histo`
  ADD PRIMARY KEY (`ENTRETIEN_HISTO_ID`),
  ADD KEY `ENTRET` (`ENTRETIEN_ID`),
  ADD KEY `USERRS` (`USER_ID`),
  ADD KEY `STATUSS` (`STATUT_ID`);

--
-- Index pour la table `veh_marque`
--
ALTER TABLE `veh_marque`
  ADD PRIMARY KEY (`MARQUE_ID`);

--
-- Index pour la table `veh_modele`
--
ALTER TABLE `veh_modele`
  ADD PRIMARY KEY (`MODELE_ID`);

--
-- Index pour la table `veh_statut`
--
ALTER TABLE `veh_statut`
  ADD PRIMARY KEY (`STATUT_ID`);

--
-- Index pour la table `veh_type_entretien`
--
ALTER TABLE `veh_type_entretien`
  ADD PRIMARY KEY (`TYPE_ENTRETIEN_ID`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin_profil`
--
ALTER TABLE `admin_profil`
  MODIFY `PROFIL_ID` smallint(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `USER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `CLIENT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `client_type`
--
ALTER TABLE `client_type`
  MODIFY `TYPE_ID` tinyint(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `location`
--
ALTER TABLE `location`
  MODIFY `LOCATION_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT pour la table `location_details`
--
ALTER TABLE `location_details`
  MODIFY `LOCATION_DET_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT pour la table `location_historique`
--
ALTER TABLE `location_historique`
  MODIFY `LOC_HISTO_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT pour la table `location_traitement`
--
ALTER TABLE `location_traitement`
  MODIFY `LOC_TRAIT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT pour la table `loc_statut`
--
ALTER TABLE `loc_statut`
  MODIFY `STATUT_LOC_ID` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `statut`
--
ALTER TABLE `statut`
  MODIFY `STATUT_ID` tinyint(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `vehicule`
--
ALTER TABLE `vehicule`
  MODIFY `VEHICULE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `vehicule_chauffeur`
--
ALTER TABLE `vehicule_chauffeur`
  MODIFY `VEH_CHAUFFEUR_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `veh_chauffeur`
--
ALTER TABLE `veh_chauffeur`
  MODIFY `CHAUFFEUR_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `veh_consommation`
--
ALTER TABLE `veh_consommation`
  MODIFY `CONSOMMATION_ID` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `veh_entretien`
--
ALTER TABLE `veh_entretien`
  MODIFY `ENTRETIEN_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=249;

--
-- AUTO_INCREMENT pour la table `veh_entretien_histo`
--
ALTER TABLE `veh_entretien_histo`
  MODIFY `ENTRETIEN_HISTO_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `veh_marque`
--
ALTER TABLE `veh_marque`
  MODIFY `MARQUE_ID` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `veh_modele`
--
ALTER TABLE `veh_modele`
  MODIFY `MODELE_ID` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `veh_statut`
--
ALTER TABLE `veh_statut`
  MODIFY `STATUT_ID` tinyint(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `veh_type_entretien`
--
ALTER TABLE `veh_type_entretien`
  MODIFY `TYPE_ENTRETIEN_ID` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admin_profil`
--
ALTER TABLE `admin_profil`
  ADD CONSTRAINT `statutpro` FOREIGN KEY (`STATUT_ID`) REFERENCES `statut` (`STATUT_ID`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Contraintes pour la table `admin_users`
--
ALTER TABLE `admin_users`
  ADD CONSTRAINT `PROFILE` FOREIGN KEY (`PROFIL_ID`) REFERENCES `admin_profil` (`PROFIL_ID`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `STATUTUSER` FOREIGN KEY (`STATUT_ID`) REFERENCES `statut` (`STATUT_ID`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Contraintes pour la table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `clientuser` FOREIGN KEY (`USER_ID`) REFERENCES `admin_users` (`USER_ID`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `statutclient` FOREIGN KEY (`STATUT_ID`) REFERENCES `statut` (`STATUT_ID`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `typeclient` FOREIGN KEY (`TYPE_ID`) REFERENCES `client_type` (`TYPE_ID`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Contraintes pour la table `location`
--
ALTER TABLE `location`
  ADD CONSTRAINT `CLIENTSS` FOREIGN KEY (`CLIENT_ID`) REFERENCES `client` (`CLIENT_ID`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `STATUTLOC` FOREIGN KEY (`STATUT_LOC_ID`) REFERENCES `loc_statut` (`STATUT_LOC_ID`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `USERLOC` FOREIGN KEY (`USER_ID`) REFERENCES `admin_users` (`USER_ID`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
