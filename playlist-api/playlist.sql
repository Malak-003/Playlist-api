-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Vært: localhost:3306
-- Genereringstid: 27. 02 2026 kl. 11:56:01
-- Serverversion: 5.7.24
-- PHP-version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `playlist`
--

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `artists`
--

CREATE TABLE `artists` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Data dump for tabellen `artists`
--

INSERT INTO `artists` (`id`, `name`) VALUES
(14, 'Prince'),
(15, 'Oasis'),
(16, 'Beabadoobee'),
(17, 'Michael Jackson'),
(18, 'Daft Punk'),
(19, 'Lady Gaga'),
(20, 'Stevie Wonder'),
(21, 'Drake'),
(22, 'David Bowie'),
(23, 'Lauryn Hill'),
(24, 'Queen'),
(25, 'ABBA');

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Data dump for tabellen `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(3, 'Pop'),
(4, 'Rock'),
(5, 'Hip-hop'),
(6, 'R&B'),
(7, 'Jazz'),
(8, 'Electronic'),
(9, 'Country'),
(10, 'Reggae'),
(11, 'Blues'),
(12, 'Metal'),
(13, 'Punk'),
(14, 'Disco'),
(15, 'Funk'),
(16, 'Soul'),
(17, 'Indie'),
(18, 'Alternative'),
(19, 'Classical'),
(20, 'Folk');

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `songs`
--

CREATE TABLE `songs` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `album` varchar(100) NOT NULL,
  `artist` int(11) NOT NULL,
  `duration` varchar(10) NOT NULL,
  `genre` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Data dump for tabellen `songs`
--

INSERT INTO `songs` (`id`, `title`, `album`, `artist`, `duration`, `genre`) VALUES
(2, 'simi', 'fggfg', 24, '3:00', 4),
(3, 'One More Time', 'Discovery ', 18, '5:20', 8),
(4, 'Bohemian Rhapsody', 'A Night at the Opera', 24, '5:55', 4),
(15, 'Instant Crush', 'Random Access Memories', 18, '5:37', 3),
(16, 'Instant Crush', 'Random Access Memories', 18, '5:37', 3);

--
-- Begrænsninger for dumpede tabeller
--

--
-- Indeks for tabel `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id`);

--
-- Indeks for tabel `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Indeks for tabel `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `artist` (`artist`),
  ADD KEY `genre` (`genre`);

--
-- Brug ikke AUTO_INCREMENT for slettede tabeller
--

--
-- Tilføj AUTO_INCREMENT i tabel `artists`
--
ALTER TABLE `artists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Tilføj AUTO_INCREMENT i tabel `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Tilføj AUTO_INCREMENT i tabel `songs`
--
ALTER TABLE `songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Begrænsninger for dumpede tabeller
--

--
-- Begrænsninger for tabel `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_ibfk_1` FOREIGN KEY (`genre`) REFERENCES `genres` (`id`),
  ADD CONSTRAINT `songs_ibfk_2` FOREIGN KEY (`artist`) REFERENCES `artists` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
