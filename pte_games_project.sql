-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 05:08 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pte_games_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`) VALUES
(3, 'guess-the-number'),
(2, 'rock-paper-scissors'),
(1, 'tic-tac-toe');

-- --------------------------------------------------------

--
-- Table structure for table `game_results`
--

CREATE TABLE `game_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `result` enum('win','lose','draw') NOT NULL,
  `played_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_results`
--

INSERT INTO `game_results` (`id`, `user_id`, `game_id`, `result`, `played_at`) VALUES
(1, 1, 3, 'lose', '2026-11-30 14:52:07'),
(2, 1, 2, 'draw', '2026-11-30 14:52:13'),
(3, 1, 2, 'lose', '2026-11-30 14:52:21'),
(4, 1, 2, 'lose', '2026-11-30 14:52:23'),
(5, 1, 2, 'draw', '2026-11-30 14:52:25'),
(6, 1, 2, 'win', '2026-11-30 14:52:27'),
(7, 2, 2, 'lose', '2026-11-30 15:00:29'),
(8, 2, 2, 'draw', '2026-11-30 15:00:31'),
(9, 2, 2, 'lose', '2026-11-30 15:00:32'),
(10, 2, 2, 'win', '2026-11-30 15:00:34'),
(11, 2, 3, 'win', '2026-11-30 15:03:07'),
(12, 3, 2, 'draw', '2026-11-30 16:58:58'),
(13, 3, 3, 'win', '2026-11-30 17:00:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_name` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_name`, `password_hash`, `created_at`) VALUES
(1, 'testUser1', '$2y$10$kri/CEi1G3fZ02q/pz3a1uXyJrgFHf2LolJsr82AQRjfFRbi4Xq0S', '2026-11-30 14:48:09'),
(2, 'JohnDoe97', '$2y$10$zqbMnBoSzvILCZt40rE/g.Lnx3WkPHbN.XK29tQa82XlYIN9G0QdO', '2026-11-30 14:58:37'),
(3, 'Douglass', '$2y$10$iMpeCFEuVNtSf2yuYzM52.9W0dQTvAjbfXr9.vDMlTlle1IOgRpLO', '2026-11-30 16:58:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `game_results`
--
ALTER TABLE `game_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_User_Id_User` (`user_id`),
  ADD KEY `FK_Game_Id_Game` (`game_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_name` (`user_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `game_results`
--
ALTER TABLE `game_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `game_results`
--
ALTER TABLE `game_results`
  ADD CONSTRAINT `FK_Game_Id_Game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_User_Id_User` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
