-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2026 at 09:59 AM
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
-- Database: `mt23`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `ID` int(11) NOT NULL,
  `puslapis` varchar(255) NOT NULL,
  `kintamasis` varchar(255) NOT NULL,
  `tekstas` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`ID`, `puslapis`, `kintamasis`, `tekstas`) VALUES
(2, 'visi', 'nav1', 'Pagrindinis'),
(3, 'visi', 'nav2', 'Apie mus'),
(4, 'visi', 'nav3', 'Parduotuvė'),
(5, 'visi', 'nav4', 'Kontaktai'),
(7, 'kontaktai', 'header1', 'Susisiekite su mumis'),
(17, 'kontaktai', 'formos_pav', 'Siųsti žinutę'),
(18, 'kontaktai', 'formos1', 'Vardas'),
(19, 'kontaktai', 'formos2', 'El. paštas'),
(20, 'kontaktai', 'formos3', 'Tema'),
(21, 'kontaktai', 'formos4', 'Žinutė'),
(22, 'kontaktai', 'mygtukas', 'Siųsti'),
(24, 'kontaktai', 'title_kon', 'Kontaktai – '),
(25, 'pagrindinis', 'Header1', 'Sveiki atvykę į mūsų įmonę'),
(26, 'pagrindinis', 'Header1_tekstas', 'Profesionalios paslaugos jūsų verslui ir kasdienybei.'),
(27, 'pagrindinis', 'mygtukas', 'Sužinoti daugiau'),
(28, 'pagrindinis', 'Section', 'Mūsų privalumai'),
(29, 'pagrindinis', 'card1', 'Profesionali komanda'),
(30, 'pagrindinis', 'card2', 'Greitas aptarnavimas'),
(31, 'pagrindinis', 'card3', 'Aukšta kokybė'),
(32, 'pagrindinis', 'cardtxt1', 'Kvalifikuoti specialistai pasiruošę padėti jums.'),
(33, 'pagrindinis', 'cardtxt2', 'Visada stengiamės atlikti darbus laiku.'),
(34, 'pagrindinis', 'cardtxt3', 'Kokybė ir pasitikėjimas – mūsų vertybės.'),
(40, 'pagrindinis', 'title_pagr', 'Pagrindinis – '),
(41, 'apie', 'title_apie', 'Apie mus – '),
(42, 'apie', 'header1', 'Apie mus'),
(45, 'parduotuvė', 'title_par', 'Parduotuvė – '),
(46, 'parduotuvė', 'header1', 'Parduotuvė'),
(56, 'parduotuvė', 'mygtukai', 'Į krepšelį'),
(57, 'visi', 'valiuta', '€'),
(58, 'kontaktai', 'mygtukas2', 'Visos žinutės');

-- --------------------------------------------------------

--
-- Table structure for table `forma`
--

CREATE TABLE `forma` (
  `ID` int(11) NOT NULL,
  `vardas` varchar(50) NOT NULL,
  `el_pastas` varchar(50) NOT NULL,
  `tema` varchar(500) NOT NULL,
  `zinute` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forma`
--

INSERT INTO `forma` (`ID`, `vardas`, `el_pastas`, `tema`, `zinute`) VALUES
(44, 'Vardenis', 'pavardenis@gmail.com', 'prastas aptarnavimas', 'Labai prastas aptarnavimas'),
(46, 'Kažkas', 'Kazkas@gmail.com', 'Kažkas Kažkas Kažkas Kažkas', 'Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas Kažkas');

-- --------------------------------------------------------

--
-- Table structure for table `parduotuve`
--

CREATE TABLE `parduotuve` (
  `ID` int(11) NOT NULL,
  `pavadinimas` varchar(200) NOT NULL,
  `aprasas` text NOT NULL,
  `kaina` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `ID` int(11) NOT NULL,
  `raktas` varchar(50) NOT NULL,
  `reiksme` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`ID`, `raktas`, `reiksme`) VALUES
(1, 'kontinf1', '+370556765'),
(2, 'kontinf2', 'Vilniaus g.2, Šiauliai'),
(3, 'kontinf3', 'Vardenis@gmail.com'),
(4, 'kontinf4', 'LT100010342214'),
(9, 'kontipas1', 'Telefonas'),
(10, 'kontipas2', 'Adresas'),
(11, 'kontipas3', 'El.Paštas'),
(12, 'kontipas4', 'VAT kodas'),
(13, 'im_pav', 'Testas Testas Testas'),
(14, 'Teisinė informacija', '© 2026 Įmonė. Visos teisės saugomos'),
(15, 'apie', 'Mūsų įmonė jau daugiau nei 10 metų teikia profesionalias paslaugas įvairioms industrijoms. \r\n            Didžiuojamės savo komanda, kuri nuolat tobulėja ir siekia geriausių rezultatų.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL COMMENT 'vartotojo identifikatorius ID',
  `slaptazodis` varchar(255) NOT NULL COMMENT 'Vartotojo slaptažodis (užhašintas)',
  `pastas` varchar(100) NOT NULL COMMENT 'Vartotojo elektroninis paštas',
  `vardas` varchar(50) NOT NULL COMMENT 'Vartotojo prisijungimo vardas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `slaptazodis`, `pastas`, `vardas`) VALUES
(17, '$2y$10$SasYNkhta1csPnuBIkg8.uWAcqFMfPjaf7399QjGWcriBwnAaciji', 'puslapioadmin@gmail.com', 'admin'),
(18, '$2y$10$X/jMbMIBHLXxTCo84lGoh.dwjoNHLbfi1eD/jhoetYI0I8cS9sNs2', 'administratorius123@gmail.com', 'administratorius');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `forma`
--
ALTER TABLE `forma`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `parduotuve`
--
ALTER TABLE `parduotuve`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pastas` (`pastas`),
  ADD UNIQUE KEY `vardas` (`vardas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `forma`
--
ALTER TABLE `forma`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `parduotuve`
--
ALTER TABLE `parduotuve`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'vartotojo identifikatorius ID', AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
