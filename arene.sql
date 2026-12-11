-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261020.2c66fc86b6
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 06:28 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

CREATE DATABASE IF NOT EXISTS `arene` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `arene`;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arene`
--

-- --------------------------------------------------------

--
-- Table structure for table `personnages`
--
CREATE TABLE `personnages` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL,
  `classe` varchar(20) NOT NULL,
  `pv` int NOT NULL,
  `attaque` int NOT NULL,
  `defense` int NOT NULL,
  `victoires` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `personnages`
--

INSERT INTO `personnages` (`id`, `nom`, `classe`, `pv`, `attaque`, `defense`, `victoires`) VALUES
(1, 'Conan', 'Guerrier', 120, 13, 7, 0),
(2, 'Merlin', 'Mage', 80, 16, 4, 0),
(3, 'Arthur', 'Guerrier', 120, 12, 8, 0),
(4, 'Lancelot', 'Guerrier', 120, 14, 6, 0),
(5, 'Roland', 'Guerrier', 120, 10, 10, 0),
(6, 'Gauvain', 'Guerrier', 120, 11, 9, 0),
(7, 'Morgane', 'Mage', 80, 17, 3, 0),
(8, 'Viviane', 'Mage', 80, 14, 6, 0),
(9, 'Circé', 'Mage', 80, 15, 5, 0),
(10, 'Oberon', 'Mage', 80, 13, 7, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `personnages`
--
ALTER TABLE `personnages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `personnages`
--
ALTER TABLE `personnages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
--
ALTER TABLE `personnages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
