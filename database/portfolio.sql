-- phpMyAdmin SQL Dump
-- Tietokanta: portfolio

-- Jos tietokanta on jo luotu hostingin hallintapaneelista, poista CREATE DATABASE- ja USE-rivit
-- ja valitse oma tietokanta phpMyAdminissa ennen tuontia.
CREATE DATABASE IF NOT EXISTS `portfolio`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `portfolio`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

 /*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
 /*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
 /*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
 /*!40101 SET NAMES utf8mb4 */;

--
-- Taulun `yhteydenotot` rakenne
--

CREATE TABLE IF NOT EXISTS `yhteydenotot` (
    `id` int NOT NULL AUTO_INCREMENT,
    `nimi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `viesti` text COLLATE utf8mb4_unicode_ci NOT NULL,
    `luotu` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
