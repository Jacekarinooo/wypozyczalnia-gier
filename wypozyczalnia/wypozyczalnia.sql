-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Lis 27, 2025 at 02:27 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wypozyczalnia`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `egzemplarz`
--

CREATE TABLE `egzemplarz` (
  `id_egzemplarz` bigint(20) UNSIGNED NOT NULL,
  `id_gra` int(11) DEFAULT NULL,
  `id_platforma` int(11) DEFAULT NULL,
  `nr_inwentarzowy` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `egzemplarz`
--

INSERT INTO `egzemplarz` (`id_egzemplarz`, `id_gra`, `id_platforma`, `nr_inwentarzowy`) VALUES
(1, 1, 3, 'PS/001'),
(2, 2, 5, 'XB/001'),
(3, 3, 6, 'PS/002'),
(4, 3, 3, 'PS/003'),
(5, 4, 1, 'PC/001'),
(6, 5, 4, 'NX/001'),
(7, 5, 7, 'NX/002'),
(8, 7, 6, 'PC/002'),
(9, 8, 8, 'XB/002'),
(10, 10, 10, 'NX/003');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `gra`
--

CREATE TABLE `gra` (
  `id_gra` bigint(20) UNSIGNED NOT NULL,
  `tytul` varchar(200) NOT NULL,
  `wydawca` varchar(100) DEFAULT NULL,
  `rok_wydania` int(11) DEFAULT NULL,
  `cena_dzienna` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gra`
--

INSERT INTO `gra` (`id_gra`, `tytul`, `wydawca`, `rok_wydania`, `cena_dzienna`) VALUES
(1, 'Wiedzmin 3: Dziki Gon', 'CD Projekt RED', 2015, 8.50),
(2, 'EA Sports FC 26', 'EA Sports', 2025, 5.00),
(3, 'God of War: Ragnarok', 'Sony Interactive', 2022, 10.00),
(4, 'Red Dead Redemption 2', 'Rockstar Games', 2018, 10.00),
(5, 'Mario Kart 8 Deluxe', 'Nintendo', 2017, 15.00),
(6, 'The Last of Us: Part II', 'Sony Interactive', 2020, 12.00),
(7, 'Cyberpunk 2077', 'CD Projekt RED', 2020, 12.50),
(8, 'Grand Theft Auto V', 'Rockstar Games', 2013, 3.50),
(9, 'Elden Ring', 'Bandai Namco', 2022, 17.00),
(10, 'Minecraft', 'Mojang', 2011, 2.00);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `klient`
--

CREATE TABLE `klient` (
  `id_klient` bigint(20) UNSIGNED NOT NULL,
  `imie` varchar(50) NOT NULL,
  `nazwisko` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefon` varchar(9) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klient`
--

INSERT INTO `klient` (`id_klient`, `imie`, `nazwisko`, `email`, `telefon`) VALUES
(1, 'Jan', 'Kowalski', 'jan.kowalski@email.pl', '049573948'),
(2, 'Anna', 'Nowak', 'anna.nowak@email.pl', '583296830'),
(3, 'Piotr', 'Wojcicki', 'piotr.wojcicki@email.pl', '104968305'),
(4, 'Maria', 'Wasyl', 'maria.wasyl@email.pl', '593860271'),
(5, 'Krzysztof', 'Konicki', 'krzysztof.konicki@email.pl', '558205729'),
(6, 'Tomasz', 'Zalewski', 'tomasz.zalewski@email.pl', '559385038'),
(7, 'Jan', 'Nowak', 'jan.nowak@email.pl', '948305948'),
(8, 'Magdalena', 'Mazur', 'magdalena.mazur@email.pl', '493048201'),
(9, 'Aleksandra', 'Niemen', 'aleksandra.niemen@email.pl', '039004829'),
(10, 'Marcin', 'Kowalski', 'marcin.kowalski@email.pl', '593820391');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `platforma`
--

CREATE TABLE `platforma` (
  `id_platforma` bigint(20) UNSIGNED NOT NULL,
  `nazwa` varchar(50) NOT NULL,
  `producent` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platforma`
--

INSERT INTO `platforma` (`id_platforma`, `nazwa`, `producent`) VALUES
(1, 'PC', 'Microsoft'),
(2, 'Xbox One', 'Microsoft'),
(3, 'PlayStation 4', 'Sony'),
(4, 'Switch', 'Nintendo'),
(5, 'Xbox Series X/S', 'Microsoft'),
(6, 'PlayStation 5', 'Sony'),
(7, 'Switch 2', 'Nintendo'),
(8, 'Xbox 360', 'Microsoft'),
(9, 'PlayStation 3', 'Sony'),
(10, 'Wii U', 'Nintendo');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `platnosc`
--

CREATE TABLE `platnosc` (
  `id_platnosc` bigint(20) UNSIGNED NOT NULL,
  `id_wypozyczenie` int(11) DEFAULT NULL,
  `kwota` decimal(10,2) DEFAULT NULL,
  `data_platnosci` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platnosc`
--

INSERT INTO `platnosc` (`id_platnosc`, `id_wypozyczenie`, `kwota`, `data_platnosci`) VALUES
(1, 1, 60.00, '2025-10-05'),
(2, 2, 60.00, '2025-10-14'),
(3, 3, 40.00, '2025-11-04'),
(4, 4, 25.00, '2025-11-10'),
(5, 6, 70.00, '2025-11-22'),
(6, 7, 25.00, '2025-11-27'),
(7, 9, 150.00, '2025-10-25'),
(8, 10, 14.00, '2025-11-05');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `wypozyczenie`
--

CREATE TABLE `wypozyczenie` (
  `id_wypozyczenie` bigint(20) UNSIGNED NOT NULL,
  `id_klient` int(11) DEFAULT NULL,
  `id_egzemplarz` int(11) DEFAULT NULL,
  `data_wypozyczenia` date NOT NULL,
  `data_planowanego_zwrotu` date DEFAULT NULL,
  `data_zwrotu` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wypozyczenie`
--

INSERT INTO `wypozyczenie` (`id_wypozyczenie`, `id_klient`, `id_egzemplarz`, `data_wypozyczenia`, `data_planowanego_zwrotu`, `data_zwrotu`) VALUES
(1, 1, 7, '2025-10-01', '2025-10-05', '2025-10-05'),
(2, 2, 5, '2025-10-10', '2025-10-12', '2025-10-14'),
(3, 3, 4, '2025-11-01', '2025-11-03', '2025-11-04'),
(4, 4, 2, '2025-11-05', '2025-11-10', '2025-11-10'),
(5, 5, 1, '2025-11-20', '2025-11-25', NULL),
(6, 6, 3, '2025-11-15', '2025-11-22', '2025-11-22'),
(7, 7, 8, '2025-11-25', '2025-11-27', '2025-11-27'),
(8, 8, 10, '2025-11-26', '2025-12-05', NULL),
(9, 9, 6, '2025-10-15', '2025-10-25', '2025-10-25'),
(10, 10, 9, '2025-11-01', '2025-11-05', '2025-11-05');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `egzemplarz`
--
ALTER TABLE `egzemplarz`
  ADD PRIMARY KEY (`id_egzemplarz`),
  ADD UNIQUE KEY `nr_inwentarzowy` (`nr_inwentarzowy`);

--
-- Indeksy dla tabeli `gra`
--
ALTER TABLE `gra`
  ADD PRIMARY KEY (`id_gra`);

--
-- Indeksy dla tabeli `klient`
--
ALTER TABLE `klient`
  ADD PRIMARY KEY (`id_klient`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeksy dla tabeli `platforma`
--
ALTER TABLE `platforma`
  ADD PRIMARY KEY (`id_platforma`),
  ADD UNIQUE KEY `nazwa` (`nazwa`);

--
-- Indeksy dla tabeli `platnosc`
--
ALTER TABLE `platnosc`
  ADD PRIMARY KEY (`id_platnosc`);

--
-- Indeksy dla tabeli `wypozyczenie`
--
ALTER TABLE `wypozyczenie`
  ADD PRIMARY KEY (`id_wypozyczenie`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `egzemplarz`
--
ALTER TABLE `egzemplarz`
  MODIFY `id_egzemplarz` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `gra`
--
ALTER TABLE `gra`
  MODIFY `id_gra` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `klient`
--
ALTER TABLE `klient`
  MODIFY `id_klient` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `platforma`
--
ALTER TABLE `platforma`
  MODIFY `id_platforma` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `platnosc`
--
ALTER TABLE `platnosc`
  MODIFY `id_platnosc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `wypozyczenie`
--
ALTER TABLE `wypozyczenie`
  MODIFY `id_wypozyczenie` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `haslo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
