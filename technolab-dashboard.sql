-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 11 feb 2026 om 11:29
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `technolab-dashboard`
--
CREATE DATABASE IF NOT EXISTS `technolab-dashboard` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `technolab-dashboard`;

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `admins`
--

INSERT INTO `admins` (`id`, `password`) VALUES
(10, 'Technolab'),
(11, 'technoallday');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `scheduled_date` date DEFAULT NULL,
  `finalized_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `session_country`
--

CREATE TABLE `session_country` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `country_name` varchar(100) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `session_ingredients`
--

CREATE TABLE `session_ingredients` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `ingredient_name` varchar(100) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `session_werknemers`
--

CREATE TABLE `session_werknemers` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `werknemer_id` int(10) UNSIGNED NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structuur voor view `v_logbook`
-- (Zie onder voor de actuele view)
--
CREATE TABLE `v_logbook` (
`session_id` int(10) unsigned
,`scheduled_date` date
,`finalized_at` datetime
,`participants` mediumtext
,`country` varchar(100)
,`ingredients` mediumtext
);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `week_planning`
--

CREATE TABLE `week_planning` (
  `id` int(10) UNSIGNED NOT NULL,
  `werknemer_id` int(10) UNSIGNED NOT NULL,
  `weeknummer` int(11) NOT NULL,
  `jaar` int(11) NOT NULL,
  `dag` enum('ma','di','wo','do','vr') NOT NULL,
  `status` enum('Aanwezig','Afwezig','Ziek','Op school','Eefetjes Afwezig') NOT NULL DEFAULT 'Afwezig',
  `tijdelijk_tot` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `week_planning`
--

INSERT INTO `week_planning` (`id`, `werknemer_id`, `weeknummer`, `jaar`, `dag`, `status`, `tijdelijk_tot`) VALUES
(129, 59, 7, 2026, 'wo', 'Aanwezig', NULL),
(130, 61, 7, 2026, 'wo', 'Afwezig', NULL),
(131, 63, 7, 2026, 'wo', 'Afwezig', NULL),
(132, 66, 7, 2026, 'wo', 'Aanwezig', NULL),
(133, 67, 7, 2026, 'wo', 'Aanwezig', NULL),
(134, 68, 7, 2026, 'wo', 'Aanwezig', NULL),
(135, 69, 7, 2026, 'wo', 'Aanwezig', NULL),
(136, 73, 7, 2026, 'wo', 'Afwezig', NULL),
(137, 74, 7, 2026, 'wo', 'Aanwezig', NULL),
(138, 75, 7, 2026, 'wo', 'Aanwezig', NULL),
(139, 76, 7, 2026, 'wo', 'Aanwezig', NULL),
(140, 77, 7, 2026, 'wo', 'Afwezig', NULL),
(141, 78, 7, 2026, 'wo', 'Aanwezig', NULL),
(142, 79, 7, 2026, 'wo', 'Aanwezig', NULL),
(143, 80, 7, 2026, 'wo', 'Afwezig', NULL),
(144, 81, 7, 2026, 'wo', 'Afwezig', NULL),
(145, 83, 7, 2026, 'wo', 'Afwezig', NULL),
(146, 84, 7, 2026, 'wo', 'Aanwezig', NULL),
(147, 85, 7, 2026, 'wo', 'Afwezig', NULL),
(148, 86, 7, 2026, 'wo', 'Aanwezig', NULL),
(149, 87, 7, 2026, 'wo', 'Aanwezig', NULL),
(150, 96, 7, 2026, 'wo', 'Aanwezig', NULL),
(151, 97, 7, 2026, 'wo', 'Afwezig', NULL),
(152, 107, 7, 2026, 'wo', 'Afwezig', NULL),
(153, 113, 7, 2026, 'wo', 'Afwezig', NULL),
(154, 114, 7, 2026, 'wo', 'Aanwezig', NULL),
(155, 115, 7, 2026, 'wo', 'Aanwezig', NULL),
(156, 116, 7, 2026, 'wo', 'Aanwezig', NULL),
(157, 117, 7, 2026, 'wo', 'Aanwezig', NULL),
(158, 118, 7, 2026, 'wo', 'Afwezig', NULL),
(159, 119, 7, 2026, 'wo', 'Aanwezig', NULL),
(160, 59, 7, 2026, 'di', 'Aanwezig', NULL),
(161, 61, 7, 2026, 'di', 'Aanwezig', NULL),
(162, 63, 7, 2026, 'di', 'Aanwezig', NULL),
(163, 66, 7, 2026, 'di', 'Aanwezig', NULL),
(164, 67, 7, 2026, 'di', 'Aanwezig', NULL),
(165, 68, 7, 2026, 'di', 'Aanwezig', NULL),
(166, 69, 7, 2026, 'di', 'Aanwezig', NULL),
(167, 73, 7, 2026, 'di', 'Aanwezig', NULL),
(168, 74, 7, 2026, 'di', 'Aanwezig', NULL),
(169, 75, 7, 2026, 'di', 'Aanwezig', NULL),
(170, 76, 7, 2026, 'di', 'Aanwezig', NULL),
(171, 77, 7, 2026, 'di', 'Aanwezig', NULL),
(172, 78, 7, 2026, 'di', 'Aanwezig', NULL),
(173, 79, 7, 2026, 'di', 'Aanwezig', NULL),
(174, 80, 7, 2026, 'di', 'Aanwezig', NULL),
(175, 81, 7, 2026, 'di', 'Aanwezig', NULL),
(176, 83, 7, 2026, 'di', 'Aanwezig', NULL),
(177, 84, 7, 2026, 'di', 'Aanwezig', NULL),
(178, 85, 7, 2026, 'di', 'Aanwezig', NULL),
(179, 86, 7, 2026, 'di', 'Aanwezig', NULL),
(180, 87, 7, 2026, 'di', 'Aanwezig', NULL),
(181, 96, 7, 2026, 'di', 'Aanwezig', NULL),
(182, 97, 7, 2026, 'di', 'Aanwezig', NULL),
(183, 107, 7, 2026, 'di', 'Aanwezig', NULL),
(184, 113, 7, 2026, 'di', 'Aanwezig', NULL),
(185, 114, 7, 2026, 'di', 'Aanwezig', NULL),
(186, 115, 7, 2026, 'di', 'Aanwezig', NULL),
(187, 116, 7, 2026, 'di', 'Afwezig', NULL),
(188, 117, 7, 2026, 'di', 'Afwezig', NULL),
(189, 118, 7, 2026, 'di', 'Afwezig', NULL),
(190, 119, 7, 2026, 'di', 'Aanwezig', NULL),
(193, 120, 7, 2026, 'wo', 'Aanwezig', NULL),
(194, 121, 7, 2026, 'wo', 'Aanwezig', NULL),
(195, 122, 7, 2026, 'wo', 'Aanwezig', NULL),
(196, 123, 7, 2026, 'wo', 'Aanwezig', NULL),
(197, 124, 7, 2026, 'wo', 'Aanwezig', NULL),
(198, 125, 7, 2026, 'wo', 'Aanwezig', NULL),
(199, 126, 7, 2026, 'wo', 'Aanwezig', NULL),
(200, 127, 7, 2026, 'wo', 'Aanwezig', NULL),
(201, 128, 7, 2026, 'wo', 'Aanwezig', NULL),
(202, 129, 7, 2026, 'wo', 'Aanwezig', NULL),
(203, 130, 7, 2026, 'wo', 'Aanwezig', NULL),
(204, 131, 7, 2026, 'wo', 'Aanwezig', NULL),
(205, 132, 7, 2026, 'wo', 'Afwezig', NULL),
(206, 133, 7, 2026, 'wo', 'Aanwezig', NULL),
(207, 134, 7, 2026, 'wo', 'Aanwezig', NULL),
(208, 135, 7, 2026, 'wo', 'Aanwezig', NULL),
(209, 136, 7, 2026, 'wo', 'Aanwezig', NULL),
(210, 137, 7, 2026, 'wo', 'Aanwezig', NULL),
(211, 138, 7, 2026, 'wo', 'Aanwezig', NULL),
(212, 139, 7, 2026, 'wo', 'Aanwezig', NULL),
(213, 140, 7, 2026, 'wo', 'Afwezig', NULL),
(214, 141, 7, 2026, 'wo', 'Aanwezig', NULL);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `werknemers`
--

CREATE TABLE `werknemers` (
  `id` int(10) UNSIGNED NOT NULL,
  `voornaam` varchar(50) NOT NULL,
  `tussenvoegsel` varchar(20) DEFAULT NULL,
  `achternaam` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `active` tinyint(1) DEFAULT 1,
  `sector` varchar(50) DEFAULT NULL,
  `BHV` tinyint(1) DEFAULT 0,
  `werkdag_ma` tinyint(1) DEFAULT 0,
  `werkdag_di` tinyint(1) DEFAULT 0,
  `werkdag_wo` tinyint(1) DEFAULT 0,
  `werkdag_do` tinyint(1) DEFAULT 0,
  `werkdag_vr` tinyint(1) DEFAULT 0,
  `status` enum('Aanwezig','Afwezig','Ziek','Op school','Eefetjes Afwezig') DEFAULT 'Aanwezig',
  `tijdelijk_tot` datetime DEFAULT NULL,
  `aangemaakt_op` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `werknemers`
--

INSERT INTO `werknemers` (`id`, `voornaam`, `tussenvoegsel`, `achternaam`, `email`, `active`, `sector`, `BHV`, `werkdag_ma`, `werkdag_di`, `werkdag_wo`, `werkdag_do`, `werkdag_vr`, `status`, `tijdelijk_tot`, `aangemaakt_op`) VALUES
(59, 'Amr', '', 'Alhemyari', 'amr@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(61, 'Martijn', '', 'Nuijten', 'martijn@technolableiden.nl', 1, 'TO', 0, 1, 1, 0, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(63, 'Melih', NULL, 'Delibalta', 'melih@technolableiden.nl', 1, 'SW', 0, 1, 1, 0, 0, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(66, 'Melissa', '', 'Julsing', 'melissa@technolableiden.nl', 1, 'Kiem', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(67, 'Birte', '', 'Lutzen', 'birte@technolableiden.nl', 1, 'T&T', 1, 1, 1, 1, 1, 0, 'Eefetjes Afwezig', NULL, '2026-02-11 07:51:15'),
(68, 'Robert', '', 'Commerell', 'robert@technolableiden.nl', 1, 'TK', 1, 0, 1, 1, 1, 1, 'Ziek', NULL, '2026-02-11 07:51:15'),
(69, 'Ben', '', 'Schippers', 'ben@technolableiden.nl', 1, 'TO', 0, 1, 1, 1, 1, 1, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(73, 'Joos', '', 'Fetter', 'joos@technolableiden.nl', 1, 'TK', 0, 1, 1, 0, 1, 1, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(74, 'Pieter', 'van', 'Dijk', 'pieter@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(75, 'Julian', '', 'Verboom', 'julian@technolableiden.nl', 1, 'TK', 0, 1, 1, 1, 1, 0, 'Ziek', NULL, '2026-02-11 07:51:15'),
(76, 'Maartje', '', 'Kapteijn', 'maartje@technolableiden.nl', 1, 'TO', 0, 1, 1, 1, 0, 0, 'Ziek', NULL, '2026-02-11 07:51:15'),
(77, 'Christina', '', 'Burgler', 'christina@technolableiden.nl', 1, 'TK', 0, 1, 1, 0, 1, 0, 'Eefetjes Afwezig', NULL, '2026-02-11 07:51:15'),
(78, 'Katrien', 'von', 'Heijden Kleintjes', 'katrien@technolableiden.nl', 1, 'Kiem', 1, 1, 1, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(79, 'Deveny', '', 'Milic', 'deveny@technolableiden.nl', 1, 'Den Haag', 1, 1, 1, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(80, 'Alide', '', 'Storm van Leeuwen', 'alide@technolableiden.nl', 1, 'Kiem', 0, 1, 1, 0, 1, 1, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(81, 'Maaike', NULL, 'Bakker', 'maaike@technolableiden.nl', 1, 'TeT', 0, 1, 1, 0, 1, 1, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(83, 'Iris', '', 'Richardson', 'iris@technolableiden.nl', 1, 'TO', 1, 0, 1, 0, 1, 1, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(84, 'Stash', NULL, 'van Beek', 'stash@technolableiden.nl', 1, 'TK', 0, 1, 1, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(85, 'Sharon', 'van', 'Ampt', 'sharon@technolableiden.nl', 1, 'TK', 0, 1, 1, 0, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(86, 'Sanne', '', 'Hogesteeger', 'sanne@technolableiden.nl', 1, 'Den Haag', 1, 0, 1, 1, 1, 1, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(87, 'Chantal', '', 'Goes', 'chantal@technolableiden.nl', 1, 'Kiem', 1, 1, 1, 1, 1, 0, 'Eefetjes Afwezig', NULL, '2026-02-11 07:51:15'),
(96, 'Jolien', NULL, 'Werst', 'jolien@technolableiden.nl', 1, 'Meesters', 0, 1, 1, 1, 0, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(97, 'Roos', 'van', 'Leeuwen Ooteman', 'roos@technolableiden.nl', 1, 'TO', 0, 1, 1, 0, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(107, 'Joris', 'de', 'Vos', 'joris@technolableiden.nl', 1, 'VW', 0, 1, 1, 0, 1, 0, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(113, 'Jesse', NULL, 'Schrammeijer', 'Jesse@technolableiden.nl', 1, 'VW', 0, 1, 1, 0, 1, 1, 'Afwezig', NULL, '2026-02-11 07:51:15'),
(114, 'Marouan', NULL, 'Maatoug', 'marouan@technolableiden.nl', 1, 'Kiem', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(115, 'coen', NULL, 'jonker', 'coen@technolableiden.nl', 1, 'Kiem', 0, 1, 1, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(116, 'Feline', '', 'Nuijens', 'feline@technolableiden.nl', 1, 'SW', 0, 0, 0, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(117, 'Lynn', 'de', 'Rooij', 'lynn@technolableiden.nl', 1, 'SW', 0, 0, 0, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(118, 'Elize', 'de', 'Jong', 'elizelucia@technolableiden.nl', 1, 'SW', 0, 0, 0, 0, 1, 1, 'Aanwezig', NULL, '2026-02-11 07:51:15'),
(119, 'Anouar', NULL, 'Ikachoura', 'anouar@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 09:24:31'),
(120, 'Madou', NULL, 'Schellingerhout', 'madou@technolableiden.nl', 1, 'TK', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 09:38:15'),
(121, 'Dafne', NULL, 'Akerboom', 'Dafne@technolableiden.nl', 1, 'Kiem', 0, 1, 1, 1, 0, 1, 'Aanwezig', NULL, '2026-02-11 09:48:22'),
(122, 'Noelle', 'van', 'Deventer', 'noelle@technolableiden.nl', 1, 'T&T', 0, 1, 1, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 09:52:42'),
(123, 'Celine', NULL, 'Zom', 'Celine@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 09:57:43'),
(124, 'Eline', 'van den', 'Berg', 'Eline@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 09:59:31'),
(125, 'Monique', NULL, 'Adegeest', 'Monique@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:00:19'),
(126, 'Rob', NULL, 'Buitelaar', 'rob@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:01:13'),
(127, 'Evi', NULL, 'Dijkstra', 'evi@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:02:01'),
(128, 'Jori', NULL, 'Lamboo', 'jori@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:02:47'),
(129, 'Marina', NULL, 'Sabbadini', 'marina@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:03:42'),
(130, 'Saskia', 'van der', 'Kraan', 'saskia@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:04:26'),
(131, 'Yvonne', 'van', 'Baaren', 'yvonne@technolableiden.nl', 1, 'Meesters', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:05:14'),
(132, 'Michela Li', NULL, 'li', 'Michelali@technolableiden.nl', 1, 'T&T', 0, 1, 1, 0, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:07:21'),
(133, 'Dayaan', '', 'Asarfi', 'dayaan@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:08:16'),
(134, 'Mick', 'van', 'Wazel', 'mick@technolableiden.nl', 1, 'ICT', 0, 0, 0, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:08:57'),
(135, 'Valentino', NULL, 'Bryan Santoso', 'valentino@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:10:03'),
(136, 'Ahmed', NULL, 'Alghurbani', 'ahmed@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:11:16'),
(137, 'Albi', NULL, 'Muja', 'albi@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:12:17'),
(138, 'Bjorn', NULL, 'Meurkes', 'bjorn@technolableiden.nl', 1, 'ICT', 0, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:13:09'),
(139, 'Annaroos', NULL, 'Busser', 'annaroos@technolableiden.nl', 1, 'ICT', 1, 1, 1, 1, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:14:18'),
(140, 'Klee', 'van', 'Hoof', 'klee@technolableiden.nl', 1, 'T&T', 0, 1, 1, 0, 1, 1, 'Aanwezig', NULL, '2026-02-11 10:15:15'),
(141, 'Esmee', 'de', 'Groot', 'esmee@technolableiden.nl', 1, 'T&T', 0, 1, 1, 1, 1, 0, 'Aanwezig', NULL, '2026-02-11 10:16:51');

-- --------------------------------------------------------

--
-- Structuur voor de view `v_logbook`
--
DROP TABLE IF EXISTS `v_logbook`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_logbook`  AS SELECT `s`.`id` AS `session_id`, `s`.`scheduled_date` AS `scheduled_date`, `s`.`finalized_at` AS `finalized_at`, group_concat(distinct concat(`w`.`voornaam`,' ',ifnull(concat(`w`.`tussenvoegsel`,' '),''),`w`.`achternaam`) order by `w`.`voornaam` ASC separator ', ') AS `participants`, `sc`.`country_name` AS `country`, (select group_concat(`si`.`ingredient_name` order by `si`.`ingredient_name` ASC separator ', ') from `session_ingredients` `si` where `si`.`session_id` = `s`.`id`) AS `ingredients` FROM (((`sessions` `s` left join `session_werknemers` `sw` on(`sw`.`session_id` = `s`.`id`)) left join `werknemers` `w` on(`w`.`id` = `sw`.`werknemer_id`)) left join `session_country` `sc` on(`sc`.`session_id` = `s`.`id`)) WHERE `s`.`finalized_at` is not null OR `s`.`scheduled_date` is not null GROUP BY `s`.`id`, `s`.`scheduled_date`, `s`.`finalized_at`, `sc`.`country_name` ;

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `session_country`
--
ALTER TABLE `session_country`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`);

--
-- Indexen voor tabel `session_ingredients`
--
ALTER TABLE `session_ingredients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_si_session` (`session_id`);

--
-- Indexen voor tabel `session_werknemers`
--
ALTER TABLE `session_werknemers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_session_werknemer` (`session_id`,`werknemer_id`),
  ADD KEY `fk_werknemer` (`werknemer_id`);

--
-- Indexen voor tabel `week_planning`
--
ALTER TABLE `week_planning`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniek_planning` (`werknemer_id`,`weeknummer`,`jaar`,`dag`);

--
-- Indexen voor tabel `werknemers`
--
ALTER TABLE `werknemers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT voor een tabel `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT voor een tabel `session_country`
--
ALTER TABLE `session_country`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT voor een tabel `session_ingredients`
--
ALTER TABLE `session_ingredients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT voor een tabel `session_werknemers`
--
ALTER TABLE `session_werknemers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT voor een tabel `week_planning`
--
ALTER TABLE `week_planning`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=215;

--
-- AUTO_INCREMENT voor een tabel `werknemers`
--
ALTER TABLE `werknemers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- Beperkingen voor geëxporteerde tabellen
--

--
-- Beperkingen voor tabel `session_country`
--
ALTER TABLE `session_country`
  ADD CONSTRAINT `fk_sc_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE;

--
-- Beperkingen voor tabel `session_ingredients`
--
ALTER TABLE `session_ingredients`
  ADD CONSTRAINT `fk_si_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE;

--
-- Beperkingen voor tabel `session_werknemers`
--
ALTER TABLE `session_werknemers`
  ADD CONSTRAINT `fk_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_werknemer` FOREIGN KEY (`werknemer_id`) REFERENCES `werknemers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Beperkingen voor tabel `week_planning`
--
ALTER TABLE `week_planning`
  ADD CONSTRAINT `fk_weekplanning_werknemer` FOREIGN KEY (`werknemer_id`) REFERENCES `werknemers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
