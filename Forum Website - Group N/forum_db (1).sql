-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2025 at 04:21 PM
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
-- Database: `forum_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Boxing', 'Talk about boxing events, fighters, and matches.'),
(2, 'Cricket', 'Discuss cricket tournaments, teams, and players.'),
(3, 'Football', 'All things football — leagues, teams, and transfers.'),
(4, 'Rugby', 'Rugby news, discussions, and world cups.'),
(5, 'Basketball', 'Where dunks meet dynasty.'),
(9, 'Formula1', 'Fast cars, Faster talks, Rev up.');

-- --------------------------------------------------------

--
-- Table structure for table `replies`
--

CREATE TABLE `replies` (
  `id` int(11) NOT NULL,
  `body` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `thread_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `replies`
--

INSERT INTO `replies` (`id`, `body`, `user_id`, `thread_id`, `created_at`) VALUES
(11, 'I wouldn\'t waste my money. Mayweather will just run around the ring for 12 rounds again. Their prime was 10 years ago!', 1, 23, '2025-05-20 14:07:46'),
(12, 'Australia is the dark horse - their all-rounders are perfectly suited for Caribbean pitches where the tournament is being held.', 1, 24, '2025-05-20 14:09:33'),
(13, 'Completely disagree! Look at his stats against top-6 clubs last season. He\'s just in a bad system right now.', 1, 25, '2025-05-20 14:10:10'),
(14, '6 weeks is enough if the player shows remorse. The focus should be on education, not just punishment.', 1, 26, '2025-05-20 14:11:13'),
(15, 'They\'ll decline slowly like Ferrari did after Brawn left. No single person is bigger than a team, but it will hurt.', 1, 27, '2025-05-20 14:11:56'),
(16, 'It would be the perfect send-off! A historic moment for the NBA — father and son on the same court.', 1, 28, '2025-05-20 14:14:24'),
(17, 'Only if Mercedes or Ferrari catch up with major upgrades. Otherwise, Max will cruise again.', 1, 29, '2025-05-20 14:15:28'),
(18, 'Totally unfair! A tie should have gone to another Super Over, not decided by boundary count. NZ deserved better.', 1, 31, '2025-05-20 14:19:18');

-- --------------------------------------------------------

--
-- Table structure for table `threads`
--

CREATE TABLE `threads` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `body` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `threads`
--

INSERT INTO `threads` (`id`, `title`, `body`, `user_id`, `category_id`, `created_at`) VALUES
(23, 'Mayweather vs Pacquiao Rematch Rumors', 'Heard from insider sources that they\'re negotiating a 2025 exhibition match. Would you pay to watch this again after their disappointing 2015 fight?', 1, 1, '2025-05-20 14:07:31'),
(24, 'T20 World Cup Predictions', 'India\'s batting lineup looks unstoppable this year, but can their bowlers handle pressure in knockout matches', 1, 2, '2025-05-20 14:09:22'),
(25, 'Most Overrated Player Right Now?', 'In my opinion, it\'s Rashford. One good season but disappears in big games. Your thoughts?', 1, 3, '2025-05-20 14:09:58'),
(26, 'Should Red Cards Mean Longer Bans?', 'After that dangerous tackle last weekend, I think suspensions should be at least 8 weeks for serious fouls.', 1, 4, '2025-05-20 14:11:01'),
(27, 'Will Newey\'s Departure Hurt Red Bull?', 'The aero genius is leaving after 2024. Can anyone replace his technical brilliance?', 1, 9, '2025-05-20 14:11:46'),
(28, 'Will LeBron Retire After Playing with Bronny', 'LeBron has expressed interest in playing with his son. If they both play for the same team, will that be his final season?', 1, 5, '2025-05-20 14:14:10'),
(29, 'Can Anyone Stop Verstappen in 2025?', 'Red Bull’s dominance continues. Max is winning races with ease, and no other team seems close. Will 2025 be any different?', 1, 9, '2025-05-20 14:15:08'),
(30, 'All Blacks 2023 Performance – Time for a Rebuild?', 'New Zealand looked shaky in the Rugby World Cup. Should the All Blacks start grooming younger players now, or stick with the current core for another cycle?', 1, 4, '2025-05-20 14:16:32'),
(31, 'Was the 2019 World Cup Final Fair?', 'England won the 2019 Cricket World Cup based on boundary count after the Super Over was tied. Many fans, especially from New Zealand, believe this rule was unfair. What’s your opinion?', 1, 2, '2025-05-20 14:19:06'),
(32, 'Is Tyson Fury the Greatest Heavyweight of This Era?', 'Tyson Fury has remained unbeaten and defeated major opponents like Wladimir Klitschko and Deontay Wilder. His movement and boxing IQ are unmatched for a heavyweight. Do you think he tops the list for this generation?', 1, 1, '2025-05-20 14:19:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'malith123', 'malithranathunga18@gmail.com', '$2y$10$4iQ0ogLXA.HLxfF42Dj6V.qBgPErv24ou3hX9KHxycDaYpOnuMz3m', '2025-05-17 11:33:22'),
(4, 'malith', 'malithranathunga@gmail.com', '$2y$10$OohVaP/2MdlRBSuCRi8bH.E/jRUUqFeBkRYnOlrfPO65izZduKLGm', '2025-05-17 11:34:19'),
(5, 'damith123', 'damith@gmail.com', '$2y$10$mX9az/5Yiw/a0pUg1FUagulgcP4Yv7f9yaqdPBkDUNuRNKoPAtNti', '2025-05-17 18:52:57'),
(6, 'naveen123', 'naveen@gmail.com', '$2y$10$Ex3LatAEpKq1nRPIrW9Asu/h.hQV3hZ5dwBwd/Fz3tNyZQzas496.', '2025-05-17 18:54:59'),
(7, 'rgmkranathunga', 'rgmkranathunga@gmail.com', '$2y$10$iiwidotFB.j2CvZ1BrAhiOLXw5Epr4TRb7qzA/dp.IBqKPgimNDku', '2025-05-20 13:54:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `replies`
--
ALTER TABLE `replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `thread_id` (`thread_id`);

--
-- Indexes for table `threads`
--
ALTER TABLE `threads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `replies`
--
ALTER TABLE `replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `threads`
--
ALTER TABLE `threads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `replies`
--
ALTER TABLE `replies`
  ADD CONSTRAINT `replies_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `replies_ibfk_2` FOREIGN KEY (`thread_id`) REFERENCES `threads` (`id`);

--
-- Constraints for table `threads`
--
ALTER TABLE `threads`
  ADD CONSTRAINT `threads_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `threads_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
