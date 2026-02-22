-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1
-- Χρόνος δημιουργίας: 30 Ιαν 2026 στις 17:57:08
-- Έκδοση διακομιστή: 10.4.32-MariaDB
-- Έκδοση PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `xeri`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `captured_cards`
--

CREATE TABLE `captured_cards` (
  `game_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `card` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `captured_cards`
--

INSERT INTO `captured_cards` (`game_id`, `player_id`, `card`) VALUES
(1, 2, 'KH'),
(1, 2, 'KS'),
(1, 2, '5S'),
(1, 2, '6H'),
(1, 2, '2H'),
(1, 2, '3C'),
(1, 2, '6C'),
(1, 2, '4H'),
(1, 2, '7C'),
(1, 2, '7D'),
(1, 2, '6S'),
(1, 2, '10D'),
(1, 2, '7H'),
(1, 2, 'QS'),
(1, 2, '8S'),
(1, 2, 'AD'),
(1, 2, '2C'),
(1, 2, '2S'),
(1, 2, '3D'),
(1, 2, '3H'),
(1, 2, '4D'),
(1, 2, '4C'),
(1, 2, '9S'),
(1, 2, '9C'),
(1, 1, '6D'),
(1, 1, 'QH'),
(1, 1, 'QD'),
(1, 1, 'AC'),
(1, 1, 'AH'),
(1, 2, '5C'),
(1, 2, 'KD'),
(1, 2, 'KC'),
(1, 2, '10C'),
(1, 2, '10H'),
(1, 2, '10S'),
(1, 2, 'JC'),
(1, 1, 'QC'),
(1, 1, '8H'),
(1, 1, 'JH'),
(1, 2, 'AS'),
(1, 2, '2D'),
(1, 2, '4S'),
(1, 2, '3S'),
(1, 2, '5H'),
(1, 2, '7S'),
(1, 2, '5D'),
(1, 2, '8D'),
(1, 2, '8C'),
(1, 2, '9D'),
(1, 2, 'JD'),
(1, 2, '9H'),
(1, 2, 'JS'),
(3, 1, '7H'),
(3, 1, '8H'),
(3, 1, 'QS'),
(3, 1, 'AS'),
(3, 1, 'AD'),
(4, 3, '9D'),
(4, 3, '3H'),
(4, 3, '5C'),
(4, 3, 'QH'),
(4, 3, '5H'),
(4, 3, '8C'),
(4, 3, '6S'),
(4, 3, '8H'),
(4, 3, '7S'),
(4, 3, '10H'),
(4, 3, 'QS'),
(4, 3, '4C'),
(4, 3, 'KC'),
(4, 3, 'KS'),
(6, 4, 'AH'),
(6, 4, '10H'),
(6, 4, '5H'),
(6, 4, '7H'),
(6, 4, '5C'),
(6, 4, '5S'),
(6, 1, '6C'),
(6, 1, '2C'),
(6, 1, '6H'),
(6, 1, '2D'),
(6, 1, '7D'),
(6, 1, '3D'),
(6, 1, '7C'),
(6, 1, '10S'),
(6, 1, 'AC'),
(6, 1, 'KC'),
(6, 1, 'JD'),
(6, 4, '3S'),
(6, 4, '9H'),
(6, 4, '9D'),
(6, 4, '8S'),
(6, 4, '8H'),
(6, 4, '4D'),
(6, 4, 'JH'),
(6, 4, '6D'),
(6, 4, 'JC'),
(6, 1, '6S'),
(6, 1, '10D'),
(6, 1, '2H'),
(6, 1, '3C'),
(6, 1, '2S'),
(6, 1, '7S'),
(6, 1, '8C'),
(6, 1, '9S'),
(6, 1, '8D'),
(6, 1, '10C'),
(6, 1, 'AD'),
(6, 1, 'QD'),
(6, 1, 'QC'),
(6, 1, 'QS'),
(6, 1, 'QH'),
(6, 4, '3H'),
(6, 4, '4C'),
(6, 4, '4H'),
(6, 1, '4S'),
(6, 1, '9C'),
(6, 1, '5D'),
(6, 1, 'KS'),
(6, 1, 'KD'),
(6, 4, 'AS'),
(6, 4, 'KH'),
(6, 4, 'JS'),
(8, 5, '3H'),
(8, 5, '7D'),
(8, 5, '3S'),
(8, 5, '2D'),
(8, 5, '4D'),
(8, 5, '2S'),
(8, 5, '7H'),
(8, 5, '7C'),
(8, 5, '8C'),
(8, 5, '5D'),
(8, 5, '7S'),
(8, 5, '5C'),
(8, 5, '10H'),
(8, 5, '10D'),
(8, 1, '10S'),
(8, 1, 'KH'),
(8, 1, 'KC'),
(8, 1, '8D'),
(8, 1, '8S'),
(8, 5, '3C'),
(8, 5, '2H'),
(8, 5, '4S'),
(8, 5, '6D'),
(8, 5, '5H'),
(8, 5, '6S'),
(8, 5, '8H'),
(8, 5, '9D'),
(8, 5, 'AC'),
(8, 5, '2C'),
(8, 5, '4H'),
(8, 5, '5S'),
(8, 5, '9C'),
(8, 5, 'KS'),
(8, 5, 'KD'),
(8, 5, '10C'),
(8, 5, 'JH'),
(8, 1, 'JD'),
(8, 1, 'AH'),
(8, 1, 'JS'),
(8, 1, 'QS'),
(8, 1, 'QC'),
(8, 1, '9S'),
(8, 1, '9H'),
(8, 5, 'QH'),
(8, 5, '3D'),
(8, 5, 'QD'),
(8, 5, '4C'),
(8, 5, 'AS'),
(8, 5, '6C'),
(8, 5, 'AD'),
(8, 5, '6H'),
(8, 5, 'JC');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `deck_cards`
--

CREATE TABLE `deck_cards` (
  `game_id` int(11) NOT NULL,
  `card` varchar(3) NOT NULL,
  `position` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `deck_cards`
--

INSERT INTO `deck_cards` (`game_id`, `card`, `position`) VALUES
(2, '8S', 1),
(2, '2H', 2),
(2, '7D', 3),
(2, '7C', 4),
(2, '4S', 5),
(2, '9H', 6),
(2, '9S', 7),
(2, 'JH', 8),
(2, 'QH', 9),
(2, 'AS', 10),
(2, 'AD', 11),
(2, '7H', 12),
(2, '4H', 13),
(2, 'QD', 14),
(2, 'AH', 15),
(2, '8D', 16),
(2, 'KD', 17),
(2, '6H', 18),
(2, '5H', 19),
(2, '6D', 20),
(2, '9C', 21),
(2, 'QS', 22),
(2, '5D', 23),
(2, 'AC', 24),
(2, '3S', 25),
(2, 'JC', 26),
(2, '9D', 27),
(2, 'JD', 28),
(2, '10S', 29),
(2, '10D', 30),
(2, '3D', 31),
(2, '8H', 32),
(2, '6S', 33),
(2, 'QC', 34),
(2, 'JS', 35),
(2, '5C', 36),
(3, 'AC', 1),
(3, '2S', 2),
(3, '3S', 3),
(3, '10H', 4),
(3, 'KD', 5),
(3, 'KC', 6),
(3, '10C', 7),
(3, 'JD', 8),
(3, 'JS', 9),
(3, '10S', 10),
(3, '3H', 11),
(3, '8C', 12),
(3, '7S', 13),
(3, '9D', 14),
(3, '5H', 15),
(3, '2D', 16),
(3, '4H', 17),
(3, '8S', 18),
(3, '3D', 19),
(3, 'KS', 20),
(3, '6S', 21),
(3, 'QD', 22),
(3, '9S', 23),
(3, '5C', 24),
(3, 'QC', 25),
(3, '4S', 26),
(3, '2C', 27),
(3, '4C', 28),
(3, '6D', 29),
(3, '8D', 30),
(3, '4D', 31),
(3, '5S', 32),
(3, 'QH', 33),
(3, '9H', 34),
(3, 'KH', 35),
(3, '6C', 36),
(4, 'AD', 1),
(4, '8S', 2),
(4, '3S', 3),
(4, 'KH', 4),
(4, '9C', 5),
(4, '2S', 6),
(4, '7D', 7),
(4, '3C', 8),
(4, '2H', 9),
(4, '2D', 10),
(4, '5S', 11),
(4, 'QD', 12),
(4, 'AH', 13),
(4, '5D', 14),
(4, '10D', 15),
(4, '4H', 16),
(4, 'KD', 17),
(4, '6H', 18),
(4, 'JD', 19),
(4, '9H', 20),
(4, '4S', 21),
(4, '6C', 22),
(4, '9S', 23),
(4, 'AC', 24),
(5, '9S', 1),
(5, '3S', 2),
(5, '6D', 3),
(5, 'KH', 4),
(5, '10H', 5),
(5, '8H', 6),
(5, 'AD', 7),
(5, 'QC', 8),
(5, '4D', 9),
(5, '6H', 10),
(5, '7S', 11),
(5, '4H', 12),
(5, '3D', 13),
(5, '7C', 14),
(5, '5D', 15),
(5, '5C', 16),
(5, 'JH', 17),
(5, '4C', 18),
(5, '5S', 19),
(5, '6S', 20),
(5, '9D', 21),
(5, '4S', 22),
(5, '8S', 23),
(5, 'AC', 24),
(5, '2C', 25),
(5, '3H', 26),
(5, '9C', 27),
(5, '7H', 28),
(5, '5H', 29),
(5, 'JC', 30),
(5, 'JS', 31),
(5, 'KD', 32),
(5, '10C', 33),
(5, 'JD', 34),
(5, '9H', 35),
(5, '8D', 36),
(7, '6S', 1),
(7, '6H', 2),
(7, 'QH', 3),
(7, '2D', 4),
(7, '6C', 5),
(7, '7D', 6),
(7, 'AC', 7),
(7, '10H', 8),
(7, '9H', 9),
(7, '3S', 10),
(7, '5C', 11),
(7, '8D', 12),
(7, '2H', 13),
(7, 'QC', 14),
(7, '6D', 15),
(7, 'KD', 16),
(7, '2C', 17),
(7, '5H', 18),
(7, '7H', 19),
(7, '2S', 20),
(7, 'KH', 21),
(7, 'KS', 22),
(7, '4H', 23),
(7, '4D', 24),
(7, '9D', 25),
(7, '5S', 26),
(7, '3C', 27),
(7, '7C', 28),
(7, '10C', 29),
(7, '4S', 30),
(7, '4C', 31),
(7, 'AD', 32),
(7, '10S', 33),
(7, '5D', 34),
(7, 'AS', 35),
(7, 'JH', 36);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `status` enum('waiting','active','finished','cancelled') NOT NULL DEFAULT 'waiting',
  `player1_id` int(11) NOT NULL,
  `player2_id` int(11) DEFAULT NULL,
  `turn_player_id` int(11) DEFAULT NULL,
  `last_capture_player_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `winner_player_id` int(11) DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `end_reason` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `games`
--

INSERT INTO `games` (`id`, `status`, `player1_id`, `player2_id`, `turn_player_id`, `last_capture_player_id`, `created_at`, `winner_player_id`, `ended_at`, `end_reason`) VALUES
(1, 'finished', 1, 2, 1, 2, '2025-12-29 20:42:01', 2, '2025-12-29 22:23:22', NULL),
(2, 'cancelled', 1, 2, 1, NULL, '2025-12-29 22:38:37', NULL, '2025-12-29 22:39:07', 'cancel'),
(3, 'cancelled', 1, 2, 2, 1, '2025-12-29 22:44:15', NULL, '2025-12-29 22:51:04', 'cancel'),
(4, 'cancelled', 1, 3, 1, 3, '2025-12-29 22:53:07', NULL, '2025-12-29 23:20:05', 'cancel'),
(5, 'active', 3, 1, 3, NULL, '2025-12-29 23:29:07', NULL, NULL, NULL),
(6, 'finished', 1, 4, 1, 4, '2026-01-29 15:56:37', 4, '2026-01-29 16:14:13', NULL),
(7, 'cancelled', 2, 4, 2, NULL, '2026-01-29 16:47:01', NULL, '2026-01-29 16:47:51', 'cancel'),
(8, 'finished', 1, 5, 1, 5, '2026-01-29 19:58:14', 1, '2026-01-29 20:15:17', NULL);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `hands`
--

CREATE TABLE `hands` (
  `game_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `card` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `hands`
--

INSERT INTO `hands` (`game_id`, `player_id`, `card`) VALUES
(2, 1, '6C'),
(2, 1, '7S'),
(2, 1, '8C'),
(2, 1, 'KC'),
(2, 1, 'KH'),
(2, 1, 'KS'),
(2, 2, '10C'),
(2, 2, '10H'),
(2, 2, '2D'),
(2, 2, '2S'),
(2, 2, '3H'),
(2, 2, '4C'),
(3, 1, '10D'),
(3, 1, '5D'),
(3, 1, '7D'),
(3, 1, '9C'),
(3, 1, 'JH'),
(3, 2, '2H'),
(3, 2, '3C'),
(3, 2, '6H'),
(3, 2, '7C'),
(3, 2, 'AH'),
(3, 2, 'JC'),
(4, 1, '10S'),
(4, 1, '2C'),
(4, 1, '3D'),
(4, 1, '4D'),
(4, 1, 'JS'),
(4, 1, 'QC'),
(4, 3, '10C'),
(4, 3, '6D'),
(4, 3, '7C'),
(4, 3, '7H'),
(4, 3, '8D'),
(4, 3, 'JH'),
(5, 1, '7D'),
(5, 1, '8C'),
(5, 1, 'AH'),
(5, 1, 'AS'),
(5, 1, 'QH'),
(5, 3, '2D'),
(5, 3, 'KC'),
(5, 3, 'KS'),
(5, 3, 'QD'),
(5, 3, 'QS'),
(7, 2, '3H'),
(7, 2, '7S'),
(7, 2, '8H'),
(7, 2, 'JC'),
(7, 2, 'QD'),
(7, 2, 'QS'),
(7, 4, '3D'),
(7, 4, '9C'),
(7, 4, 'AH'),
(7, 4, 'JD'),
(7, 4, 'JS'),
(7, 4, 'KC');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `players`
--

CREATE TABLE `players` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `token` char(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `players`
--

INSERT INTO `players` (`id`, `name`, `token`, `created_at`) VALUES
(1, 'Giannis', 'dc26cd265f24914', '2025-12-29 20:23:59'),
(2, 'Nikos', '5c1b5f3ce3ec688', '2025-12-29 20:43:27'),
(3, 'Kostas', '7216529e52b08d9', '2025-12-29 22:51:54'),
(4, 'Giorgos', '2Am3eu3VmQJWNFm', '2025-12-30 00:01:59'),
(5, 'Manos', 'WCZLuVKouqN2ptn', '2026-01-29 16:48:27'),
(6, 'Giannis', 'SIckPVQNFDZ28dH', '2026-01-29 17:04:47');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `scores`
--

CREATE TABLE `scores` (
  `game_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `xeri_count` int(11) DEFAULT 0,
  `xeri_jack_count` int(11) DEFAULT 0,
  `total_score` int(11) DEFAULT 0,
  `most_cards_bonus` int(11) DEFAULT 0,
  `has_2S` tinyint(1) DEFAULT 0,
  `has_10D` tinyint(1) DEFAULT 0,
  `figures_10_count` int(11) DEFAULT 0,
  `captured_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `scores`
--

INSERT INTO `scores` (`game_id`, `player_id`, `xeri_count`, `xeri_jack_count`, `total_score`, `most_cards_bonus`, `has_2S`, `has_10D`, `figures_10_count`, `captured_count`) VALUES
(1, 1, 1, 0, 14, 0, 0, 0, 4, 8),
(1, 2, 4, 3, 116, 3, 1, 1, 11, 44),
(2, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(2, 2, 0, 0, 0, 0, 0, 0, 0, 0),
(3, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(3, 2, 0, 0, 0, 0, 0, 0, 0, 0),
(4, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(4, 3, 0, 0, 0, 0, 0, 0, 0, 0),
(5, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(5, 3, 0, 0, 0, 0, 0, 0, 0, 0),
(6, 1, 1, 0, 25, 3, 1, 1, 10, 31),
(6, 4, 1, 2, 55, 0, 0, 0, 5, 21),
(7, 2, 0, 0, 0, 0, 0, 0, 0, 0),
(7, 4, 0, 0, 0, 0, 0, 0, 0, 0),
(8, 1, 3, 0, 37, 0, 0, 0, 7, 12),
(8, 5, 0, 1, 33, 3, 1, 1, 8, 40);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `table_cards`
--

CREATE TABLE `table_cards` (
  `game_id` int(11) NOT NULL,
  `card` varchar(3) NOT NULL,
  `position` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `table_cards`
--

INSERT INTO `table_cards` (`game_id`, `card`, `position`) VALUES
(2, '4D', 1),
(2, '2C', 2),
(2, '3C', 3),
(2, '5S', 4),
(4, 'JC', 1),
(4, 'AS', 2),
(5, '2S', 1),
(5, '2H', 2),
(5, '10S', 3),
(5, '10D', 4),
(5, '3C', 5),
(5, '6C', 6),
(7, '8C', 1),
(7, '10D', 2),
(7, '8S', 3),
(7, '9S', 4);

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `captured_cards`
--
ALTER TABLE `captured_cards`
  ADD KEY `game_id` (`game_id`),
  ADD KEY `player_id` (`player_id`);

--
-- Ευρετήρια για πίνακα `deck_cards`
--
ALTER TABLE `deck_cards`
  ADD PRIMARY KEY (`game_id`,`position`);

--
-- Ευρετήρια για πίνακα `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD KEY `player1_id` (`player1_id`),
  ADD KEY `player2_id` (`player2_id`),
  ADD KEY `turn_player_id` (`turn_player_id`),
  ADD KEY `last_capture_player_id` (`last_capture_player_id`),
  ADD KEY `fk_games_winner` (`winner_player_id`);

--
-- Ευρετήρια για πίνακα `hands`
--
ALTER TABLE `hands`
  ADD PRIMARY KEY (`game_id`,`player_id`,`card`),
  ADD KEY `player_id` (`player_id`);

--
-- Ευρετήρια για πίνακα `players`
--
ALTER TABLE `players`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Ευρετήρια για πίνακα `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`game_id`,`player_id`),
  ADD KEY `player_id` (`player_id`);

--
-- Ευρετήρια για πίνακα `table_cards`
--
ALTER TABLE `table_cards`
  ADD PRIMARY KEY (`game_id`,`position`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT για πίνακα `players`
--
ALTER TABLE `players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Περιορισμοί για άχρηστους πίνακες
--

--
-- Περιορισμοί για πίνακα `captured_cards`
--
ALTER TABLE `captured_cards`
  ADD CONSTRAINT `captured_cards_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `captured_cards_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `deck_cards`
--
ALTER TABLE `deck_cards`
  ADD CONSTRAINT `deck_cards_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `fk_games_winner` FOREIGN KEY (`winner_player_id`) REFERENCES `players` (`id`),
  ADD CONSTRAINT `games_ibfk_1` FOREIGN KEY (`player1_id`) REFERENCES `players` (`id`),
  ADD CONSTRAINT `games_ibfk_2` FOREIGN KEY (`player2_id`) REFERENCES `players` (`id`),
  ADD CONSTRAINT `games_ibfk_3` FOREIGN KEY (`turn_player_id`) REFERENCES `players` (`id`),
  ADD CONSTRAINT `games_ibfk_4` FOREIGN KEY (`last_capture_player_id`) REFERENCES `players` (`id`);

--
-- Περιορισμοί για πίνακα `hands`
--
ALTER TABLE `hands`
  ADD CONSTRAINT `hands_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hands_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scores_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `table_cards`
--
ALTER TABLE `table_cards`
  ADD CONSTRAINT `table_cards_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
