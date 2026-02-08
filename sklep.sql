-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sty 15, 2026 at 06:47 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sklep`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `dziennik_aktywnosci`
--

CREATE TABLE `dziennik_aktywnosci` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `typ_akcji` varchar(80) DEFAULT NULL,
  `opis` varchar(255) DEFAULT NULL,
  `TIMESTAMP` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dziennik_aktywnosci`
--

INSERT INTO `dziennik_aktywnosci` (`log_id`, `user_id`, `typ_akcji`, `opis`, `TIMESTAMP`) VALUES
(7, 1, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #2, Kwota: 7.70 zł', '2026-01-14 17:38:25'),
(8, 1, 'Modyfikacja Magazynu', 'Zaktualizowano produkt: Chleb Słonecznikowy (ID: 1). Nowy stan: 2 szt.', '2026-01-14 17:41:01'),
(9, 1, 'Modyfikacja Magazynu', 'Zaktualizowano produkt: Chleb Słonecznikowy (ID: 1). Nowy stan: 48 szt.', '2026-01-14 17:41:10'),
(10, 1, 'Korekta kasy', 'Usunięto pozycję o ID 6 z transakcji #3', '2026-01-14 19:47:54'),
(11, 1, 'Zarządzanie personelem', 'Dodano nowego pracownika: Oliwia Stawicka (Login: oliwia)', '2026-01-14 19:49:37'),
(12, 6, 'Korekta kasy', 'Usunięto pozycję o ID 7 z transakcji #15', '2026-01-15 11:32:57'),
(13, 6, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #15, Kwota: 23.40 zł', '2026-01-15 11:33:02'),
(14, 6, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #16, Kwota: 9.00 zł', '2026-01-15 11:33:14'),
(15, 6, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #17, Kwota: 34.10 zł', '2026-01-15 11:34:02'),
(16, 6, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #22, Kwota: 22.50 zł', '2026-01-15 13:17:05'),
(17, 1, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #25, Kwota: 4.50 zł', '2026-01-15 13:32:22'),
(18, 1, 'Sprzedaż', 'Sprzedaż zakończona. Paragon #26, Kwota: 4.50 zł', '2026-01-15 13:33:12'),
(19, 1, 'Zarządzanie personelem', 'Dodano nowego pracownika: Bartek Szewczyk (Login: Bartek)', '2026-01-15 13:35:27'),
(20, 1, 'Korekta kasy', 'Usunięto pozycję o ID 17 z transakcji #27', '2026-01-15 17:36:39'),
(21, 1, 'Korekta kasy', 'Usunięto pozycję o ID 18 z transakcji #27', '2026-01-15 17:36:40');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `koszyk_online`
--

CREATE TABLE `koszyk_online` (
  `koszyk_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `kiedy_utworzony` timestamp NOT NULL DEFAULT current_timestamp(),
  `metoda_dostawy` enum('odbior_osobisty','wysylka') DEFAULT 'odbior_osobisty',
  `adres_dostawy` text DEFAULT NULL,
  `metoda_platnosci` enum('gotowka','karta') DEFAULT 'gotowka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `koszyk_online`
--

INSERT INTO `koszyk_online` (`koszyk_id`, `user_id`, `status`, `kiedy_utworzony`, `metoda_dostawy`, `adres_dostawy`, `metoda_platnosci`) VALUES
(3, 4, 'Zamówiony', '2026-01-15 09:32:02', 'odbior_osobisty', NULL, 'gotowka'),
(4, 4, 'Zamówiony', '2026-01-15 09:57:45', 'wysylka', 'jasinskiego 32 58-100 świdnica', ''),
(5, 4, 'Zamówiony', '2026-01-15 10:18:25', 'odbior_osobisty', 'Odbiór osobisty', 'karta'),
(6, 4, 'Zamówiony', '2026-01-15 10:35:39', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(7, 7, 'zamkniety', '2026-01-15 11:00:55', 'wysylka', 'DĘBOWA 13/8', 'gotowka'),
(8, 7, 'zamkniety', '2026-01-15 11:11:03', 'wysylka', 'sratatata', 'gotowka'),
(9, 7, 'zamkniety', '2026-01-15 11:11:46', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(10, 7, 'zamkniety', '2026-01-15 11:13:08', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(11, 7, 'zamkniety', '2026-01-15 11:14:04', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(12, 7, 'zamkniety', '2026-01-15 11:14:27', 'wysylka', '3123', 'gotowka'),
(13, 7, 'zamkniety', '2026-01-15 11:15:17', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(14, 7, 'zamkniety', '2026-01-15 11:17:08', 'wysylka', '432124', 'gotowka'),
(15, 7, 'zamkniety', '2026-01-15 11:18:46', 'wysylka', 'Dębowa 13/8', 'gotowka'),
(16, 7, 'zamkniety', '2026-01-15 11:23:21', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(17, 7, 'zamkniety', '2026-01-15 11:26:17', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(18, 7, 'zamkniety', '2026-01-15 11:26:30', 'wysylka', '2342', 'gotowka'),
(19, 7, 'zamkniety', '2026-01-15 11:27:58', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(20, 7, 'zamkniety', '2026-01-15 11:28:25', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(21, 7, 'zamkniety', '2026-01-15 13:20:16', 'wysylka', 'aaa', 'gotowka'),
(22, 7, 'zamkniety', '2026-01-15 13:21:49', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(23, 7, 'zamkniety', '2026-01-15 13:33:25', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(24, 7, 'zamkniety', '2026-01-15 13:33:39', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka'),
(25, 4, 'zamkniety', '2026-01-15 17:43:22', 'odbior_osobisty', 'Odbiór osobisty', 'gotowka');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `pozycje_paragonu`
--

CREATE TABLE `pozycje_paragonu` (
  `pozycja_id` int(11) NOT NULL,
  `produkt_id` int(11) DEFAULT NULL,
  `ilosc` int(11) DEFAULT NULL,
  `id_transakcji` int(11) DEFAULT NULL,
  `cena_jednostkowa_sprzedazy` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pozycje_paragonu`
--

INSERT INTO `pozycje_paragonu` (`pozycja_id`, `produkt_id`, `ilosc`, `id_transakcji`, `cena_jednostkowa_sprzedazy`) VALUES
(3, 1, 1, 1, 4.5),
(4, 1, 1, 2, 4.5),
(5, 2, 1, 2, 3.2),
(8, 3, 3, 15, 7.8),
(9, 1, 2, 16, 4.5),
(10, 3, 1, 17, 7.8),
(11, 1, 3, 17, 4.5),
(12, 2, 4, 17, 3.2),
(13, 1, 4, 22, 4.5),
(14, 1, 1, 22, 4.5),
(15, 1, 1, 25, 4.5),
(16, 1, 1, 26, 4.5),
(19, 1, 2, 27, 4.5);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `produkty`
--

CREATE TABLE `produkty` (
  `produkt_id` int(11) NOT NULL,
  `nazwa` varchar(55) DEFAULT NULL,
  `opis` varchar(255) DEFAULT NULL,
  `kod_kreskowy` char(13) DEFAULT NULL,
  `cena` float DEFAULT NULL,
  `dostepna_ilosc` int(11) DEFAULT NULL,
  `data_waznosci` date DEFAULT NULL,
  `reorder_threshold` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produkty`
--

INSERT INTO `produkty` (`produkt_id`, `nazwa`, `opis`, `kod_kreskowy`, `cena`, `dostepna_ilosc`, `data_waznosci`, `reorder_threshold`) VALUES
(1, 'Chleb Słonecznikowy', 'Świeży chleb z ziarnami słonecznika, 500g', '5901234567890', 4.5, 10, '2024-06-20', 10),
(2, 'Mleko 2%', 'Mleko krowie pasteryzowane, 1L', '5902233445566', 3.2, 83, '2024-07-01', 20),
(3, 'Masło Ekstra', 'Prawdziwe masło 82% tłuszczu, 200g', '5903344556677', 7.8, 31, '2024-06-30', 15),
(4, 'Woda Mineralna', 'Niegazowana woda źródlana, 1.5L', '5904455667788', 1.99, 188, '2025-01-01', 50),
(5, 'Czekolada Mleczna', 'Klasyczna czekolada mleczna, 100g', '5905566778899', 4.99, 40, '2025-12-31', 20);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `produkty_w_koszyku`
--

CREATE TABLE `produkty_w_koszyku` (
  `produkty_id` int(11) NOT NULL,
  `koszyk_id` int(11) DEFAULT NULL,
  `produkt_id` int(11) DEFAULT NULL,
  `ilosc` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produkty_w_koszyku`
--

INSERT INTO `produkty_w_koszyku` (`produkty_id`, `koszyk_id`, `produkt_id`, `ilosc`) VALUES
(2, 3, 5, 2),
(3, 4, 1, 1),
(4, 4, 5, 1),
(5, 4, 3, 1),
(6, 4, 2, 1),
(7, 4, 4, 1),
(8, 5, 1, 1),
(9, 5, 5, 1),
(10, 5, 3, 1),
(11, 5, 2, 1),
(12, 5, 4, 1),
(13, 6, 5, 70),
(14, 6, 1, 1),
(15, 7, 4, 6),
(16, 7, 2, 1),
(17, 7, 3, 5),
(18, 7, 1, 2),
(19, 8, 1, 1),
(20, 8, 5, 1),
(21, 8, 3, 1),
(22, 8, 2, 1),
(23, 8, 4, 1),
(24, 9, 1, 1),
(25, 9, 5, 1),
(26, 9, 3, 1),
(27, 9, 2, 1),
(28, 9, 4, 1),
(29, 10, 1, 1),
(30, 10, 3, 1),
(31, 10, 2, 1),
(32, 10, 4, 1),
(33, 11, 1, 10),
(34, 12, 3, 2),
(35, 13, 1, 2),
(36, 14, 1, 1),
(38, 15, 1, 2),
(39, 15, 3, 4),
(41, 15, 4, 6),
(42, 16, 1, 1),
(43, 16, 5, 4),
(44, 16, 3, 1),
(45, 17, 5, 3),
(46, 18, 5, 3),
(47, 19, 5, 3),
(48, 20, 5, 1),
(50, 21, 3, 25),
(51, 22, 1, 7),
(52, 22, 2, 1),
(53, 22, 4, 1),
(54, 23, 1, 1),
(55, 23, 2, 1),
(56, 24, 2, 4),
(57, 25, 1, 1),
(58, 25, 5, 1),
(59, 25, 3, 1);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `role`
--

CREATE TABLE `role` (
  `rola_id` int(11) NOT NULL,
  `nazwa` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`rola_id`, `nazwa`) VALUES
(1, 'kierownik'),
(2, 'klient'),
(3, 'pracownik');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `transakcje_kasowe`
--

CREATE TABLE `transakcje_kasowe` (
  `transakcja_id` int(11) NOT NULL,
  `id_pracownika` int(11) DEFAULT NULL,
  `data_transakcji` timestamp NOT NULL DEFAULT current_timestamp(),
  `typ_platnosci` varchar(20) DEFAULT NULL,
  `kwota_calkowita` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transakcje_kasowe`
--

INSERT INTO `transakcje_kasowe` (`transakcja_id`, `id_pracownika`, `data_transakcji`, `typ_platnosci`, `kwota_calkowita`) VALUES
(1, 1, '2026-01-14 16:35:32', 'Karta', NULL),
(2, 1, '2026-01-14 17:35:41', 'Gotówka', 7.7),
(5, 6, '2026-01-15 10:46:04', 'Odbiór osobisty', 353.8),
(6, NULL, '2026-01-15 11:09:53', 'BLIK Online', NULL),
(7, NULL, '2026-01-15 11:11:14', 'BLIK Online', NULL),
(8, NULL, '2026-01-15 11:11:52', 'BLIK Online', NULL),
(9, NULL, '2026-01-15 11:13:18', 'BLIK Online', NULL),
(10, NULL, '2026-01-15 11:14:11', 'BLIK Online', NULL),
(11, NULL, '2026-01-15 11:14:32', 'BLIK Online', NULL),
(12, NULL, '2026-01-15 11:17:14', 'BLIK Online', 4.5),
(13, NULL, '2026-01-15 11:22:05', 'BLIK Online', 52.14),
(14, NULL, '2026-01-15 11:26:36', 'BLIK Online', 14.97),
(15, 6, '2026-01-15 11:31:40', 'Karta', 23.4),
(16, 6, '2026-01-15 11:33:06', 'Gotówka', 9),
(17, 6, '2026-01-15 11:33:33', 'Gotówka', 34.1),
(18, 6, '2026-01-15 11:34:14', 'Odbiór osobisty', 22.48),
(19, 6, '2026-01-15 11:38:43', 'Odbiór osobisty', 4.99),
(20, 6, '2026-01-15 11:38:45', 'Odbiór osobisty', 9),
(21, 6, '2026-01-15 11:39:08', 'Odbiór osobisty', 32.26),
(22, 6, '2026-01-15 11:39:19', 'Karta', 22.5),
(23, 6, '2026-01-15 13:17:25', 'Oczekuje', NULL),
(24, NULL, '2026-01-15 13:20:41', 'BLIK Online', 195),
(25, 1, '2026-01-15 13:32:19', 'Gotówka', 4.5),
(26, 1, '2026-01-15 13:33:03', 'Gotówka', 4.5),
(27, 1, '2026-01-15 17:36:03', 'Oczekuje', NULL);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `uzytkownicy`
--

CREATE TABLE `uzytkownicy` (
  `user_id` int(11) NOT NULL,
  `login` varchar(35) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `imie` varchar(20) DEFAULT NULL,
  `nazwisko` varchar(40) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `rola_id` int(11) DEFAULT NULL,
  `numer_telefonu` char(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uzytkownicy`
--

INSERT INTO `uzytkownicy` (`user_id`, `login`, `haslo`, `imie`, `nazwisko`, `email`, `rola_id`, `numer_telefonu`) VALUES
(1, 'Maciek', '$2y$10$BPiE.9R8vOCGNf4GhefZHejTIT2hUhtC.rzhzfXzZHiFsxZWZOIXm', 'Maciej', 'Golebiowski', 'maciek.golebiowski100@gmail.com', 1, '534173646'),
(4, 'Adam', '$2y$10$EkN17PQgRJ1NItc5XYRZFeKmusmtmEfWLKO33MaOPwwzBZ4YA4nfG', 'Adam', 'Biały', 'Adam.bialy@o2.pl', 2, '123456781'),
(6, 'oliwia', '$2y$10$ruSe8.l5rsCaEFvJ7ODyMOOiymP4U5Nx2GKDJD9Oic0ub9JO4ayqG', 'Oliwia', 'Stawicka', 'oli312wiastawicka1@wp.pl', 3, '123456711'),
(7, 'Agnieszka', '$2y$10$U.MbrCIGFKvuwIdi6YqJS.BASxsguUfIi3iTUB.UGmOsBlOygchUq', 'Agnieszka', 'Pompe', 'agae@o2.pl', 2, '668602074');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `zamowienia`
--

CREATE TABLE `zamowienia` (
  `zamowienia_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `koszyk_id` int(11) DEFAULT NULL,
  `data_zamowienia` timestamp NOT NULL DEFAULT current_timestamp(),
  `kwota` float DEFAULT NULL,
  `STATUS` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zamowienia`
--

INSERT INTO `zamowienia` (`zamowienia_id`, `user_id`, `koszyk_id`, `data_zamowienia`, `kwota`, `STATUS`) VALUES
(1, 4, 4, '2026-01-15 10:11:12', 22.48, 'Zrealizowane'),
(2, 4, 5, '2026-01-15 10:18:41', 22.48, 'Odebrane'),
(3, 4, 6, '2026-01-15 10:37:01', 353.8, 'Odebrane'),
(11, 7, 13, '2026-01-15 11:16:55', 9, 'Odebrane'),
(12, 7, 14, '2026-01-15 11:17:14', 4.5, 'Wysłane'),
(13, 7, 15, '2026-01-15 11:22:05', 52.14, 'Wysłane'),
(14, 7, 16, '2026-01-15 11:23:47', 32.26, 'Odebrane'),
(15, 7, 17, '2026-01-15 11:26:22', 14.97, 'Zakończone'),
(16, 7, 18, '2026-01-15 11:26:36', 14.97, 'Wysłane'),
(17, 7, 19, '2026-01-15 11:28:00', 14.97, 'Zakończone'),
(18, 7, 20, '2026-01-15 11:28:28', 4.99, 'Odebrane'),
(19, 7, 21, '2026-01-15 13:20:41', 195, 'Wysłane'),
(20, 7, 22, '2026-01-15 13:22:04', 36.69, 'Zakończone'),
(21, 7, 23, '2026-01-15 13:33:32', 7.7, 'Zakończone'),
(22, 7, 24, '2026-01-15 13:33:42', 12.8, 'Zakończone'),
(23, 4, 25, '2026-01-15 17:43:29', 17.29, 'Anulowane');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `dziennik_aktywnosci`
--
ALTER TABLE `dziennik_aktywnosci`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `koszyk_online`
--
ALTER TABLE `koszyk_online`
  ADD PRIMARY KEY (`koszyk_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeksy dla tabeli `pozycje_paragonu`
--
ALTER TABLE `pozycje_paragonu`
  ADD PRIMARY KEY (`pozycja_id`),
  ADD KEY `produkt_id` (`produkt_id`),
  ADD KEY `id_transakcji` (`id_transakcji`);

--
-- Indeksy dla tabeli `produkty`
--
ALTER TABLE `produkty`
  ADD PRIMARY KEY (`produkt_id`),
  ADD UNIQUE KEY `kod_kreskowy` (`kod_kreskowy`);

--
-- Indeksy dla tabeli `produkty_w_koszyku`
--
ALTER TABLE `produkty_w_koszyku`
  ADD PRIMARY KEY (`produkty_id`),
  ADD KEY `koszyk_id` (`koszyk_id`),
  ADD KEY `produkt_id` (`produkt_id`);

--
-- Indeksy dla tabeli `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`rola_id`);

--
-- Indeksy dla tabeli `transakcje_kasowe`
--
ALTER TABLE `transakcje_kasowe`
  ADD PRIMARY KEY (`transakcja_id`),
  ADD KEY `id_pracownika` (`id_pracownika`);

--
-- Indeksy dla tabeli `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_rola_uzytkownik` (`rola_id`);

--
-- Indeksy dla tabeli `zamowienia`
--
ALTER TABLE `zamowienia`
  ADD PRIMARY KEY (`zamowienia_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `koszyk_id` (`koszyk_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dziennik_aktywnosci`
--
ALTER TABLE `dziennik_aktywnosci`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `koszyk_online`
--
ALTER TABLE `koszyk_online`
  MODIFY `koszyk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `pozycje_paragonu`
--
ALTER TABLE `pozycje_paragonu`
  MODIFY `pozycja_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `produkty`
--
ALTER TABLE `produkty`
  MODIFY `produkt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produkty_w_koszyku`
--
ALTER TABLE `produkty_w_koszyku`
  MODIFY `produkty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `transakcje_kasowe`
--
ALTER TABLE `transakcje_kasowe`
  MODIFY `transakcja_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `zamowienia`
--
ALTER TABLE `zamowienia`
  MODIFY `zamowienia_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dziennik_aktywnosci`
--
ALTER TABLE `dziennik_aktywnosci`
  ADD CONSTRAINT `dziennik_aktywnosci_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `uzytkownicy` (`user_id`);

--
-- Constraints for table `koszyk_online`
--
ALTER TABLE `koszyk_online`
  ADD CONSTRAINT `koszyk_online_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `uzytkownicy` (`user_id`);

--
-- Constraints for table `pozycje_paragonu`
--
ALTER TABLE `pozycje_paragonu`
  ADD CONSTRAINT `pozycje_paragonu_ibfk_1` FOREIGN KEY (`produkt_id`) REFERENCES `produkty` (`produkt_id`),
  ADD CONSTRAINT `pozycje_paragonu_ibfk_2` FOREIGN KEY (`id_transakcji`) REFERENCES `transakcje_kasowe` (`transakcja_id`);

--
-- Constraints for table `produkty_w_koszyku`
--
ALTER TABLE `produkty_w_koszyku`
  ADD CONSTRAINT `produkty_w_koszyku_ibfk_1` FOREIGN KEY (`koszyk_id`) REFERENCES `koszyk_online` (`koszyk_id`),
  ADD CONSTRAINT `produkty_w_koszyku_ibfk_2` FOREIGN KEY (`produkt_id`) REFERENCES `produkty` (`produkt_id`);

--
-- Constraints for table `transakcje_kasowe`
--
ALTER TABLE `transakcje_kasowe`
  ADD CONSTRAINT `transakcje_kasowe_ibfk_1` FOREIGN KEY (`id_pracownika`) REFERENCES `uzytkownicy` (`user_id`);

--
-- Constraints for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD CONSTRAINT `fk_rola_uzytkownik` FOREIGN KEY (`rola_id`) REFERENCES `role` (`rola_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `uzytkownicy_ibfk_1` FOREIGN KEY (`rola_id`) REFERENCES `role` (`rola_id`);

--
-- Constraints for table `zamowienia`
--
ALTER TABLE `zamowienia`
  ADD CONSTRAINT `zamowienia_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `uzytkownicy` (`user_id`),
  ADD CONSTRAINT `zamowienia_ibfk_2` FOREIGN KEY (`koszyk_id`) REFERENCES `koszyk_online` (`koszyk_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
