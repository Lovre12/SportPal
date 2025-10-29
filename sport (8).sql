-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 13, 2024 at 06:43 PM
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
-- Database: `sport`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `senderEmail` varchar(255) NOT NULL,
  `recipientEmail` varchar(255) NOT NULL,
  `messageDate` date NOT NULL,
  `messageTime` time NOT NULL,
  `messageLocation` varchar(255) NOT NULL,
  `messageContent` text NOT NULL,
  `sentAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `senderEmail`, `recipientEmail`, `messageDate`, `messageTime`, `messageLocation`, `messageContent`, `sentAt`) VALUES
(1, 'mate@gmail.com', 'sime@gmail.com', '2024-05-17', '11:07:00', 'Split', 'bring balls', '2024-05-12 09:04:40'),
(2, 'sime@gmail.com', 'mate@gmail.com', '2024-06-27', '18:30:00', 'Split', 'Balls', '2024-06-13 16:26:20');

-- --------------------------------------------------------

--
-- Table structure for table `sportuser`
--

CREATE TABLE `sportuser` (
  `id` int(255) NOT NULL,
  `FirstName` varchar(255) NOT NULL,
  `SurName` varchar(255) NOT NULL,
  `Gender` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `Age` int(255) NOT NULL,
  `Residence` varchar(255) NOT NULL,
  `preferred_sports` varchar(255) NOT NULL,
  `ProfilePicture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sportuser`
--

INSERT INTO `sportuser` (`id`, `FirstName`, `SurName`, `Gender`, `Email`, `pass`, `Age`, `Residence`, `preferred_sports`, `ProfilePicture`) VALUES
(1, 'Mate', 'Matic', 'Male', 'mate@gmail.com', '$2y$10$FdWsN3SSWI7j9cS.u0.ryO04hp/ty0XzVdsjzHVppG1WwEg7PG9Mu', 30, 'Split', 'Tennis', 'images1/deku.jpg'),
(2, 'Sime', 'Simic', 'Male', 'sime@gmail.com', '$2y$10$usb728zKmr9aHgOJPm5.cekDXvfoREIswavn7ZKWl1c0dv79T8MTm', 45, 'Split', 'Tennis', 'images1/iimqdspgqe561.jpg'),
(3, 'Frane', 'Franko', 'Male', 'frane@gmail.com', '$2y$10$zVqS/EHsNXtgL2uQs.o3fOUWn3aXBb.Q8NFFstAM6Fq0AFu/zKKZW', 26, 'Split', 'Tennis', 'images1/maxresdefault.jpg'),
(4, 'David', 'Davic', 'Male', 'david@gmail.com', '$2y$10$5YsPMJgi2Y8D3YA5G7YvaeVeseogMF5xn1Nrfgojv/SLEAemVvtMO', 42, 'Zadar', 'Badminton', 'images1/Screenshot_5.png'),
(5, 'Kate', 'Katic', 'Female', 'kate@gmail.com', '$2y$10$3DUz6PKcYKe3NBSfQEYUIuq0IwUbEsIRf3SZCdYdAH0WHxNNaGrA2', 24, 'Zagreb', 'Football', 'images1/711454109769113.5fdb3d2f6a795.png'),
(6, 'Ana', 'Anic', 'Female', 'ana@gmail.com', '$2y$10$rTKtkI8xH6ad/0G4qk2y.OQGBUl3KEFJ/1SBw36iyHcxo8jo6OvFu', 22, 'Split', 'Football', 'images1/Istanbulls.jpg'),
(7, 'Lovro', 'Lovric', 'Male', 'lovro@gmail.com', '$2y$10$MVI7SQPZxQjRSyLeB5wvSuMKOOweM3QsjA27CKHM/HVUtxWLCNzmG', 30, 'Split', 'Badminton', 'images1/Screenshot_72.png'),
(8, 'Lana', 'Lanic', 'Female', 'lana@gmail.com', '$2y$10$.FiZllWEUqCJpf78ZM2y7u6/YZaIHtu.N.l8gTuqM1f7IloJVe93a', 27, 'Split', 'Tennis', 'images1/Screenshot_29.png'),
(9, 'Luka', 'Lukic', 'Male', 'luka@gmail.com', '$2y$10$IsmiNqdb1m8S5PkMBgFeLOdTtLZFg7TSslPui37P4f31enjWPr/46', 33, 'Split', 'Tennis', 'images1/menu_icon.png'),
(10, 'Fate', 'Fatic', 'Male', 'fate@gmail.com', '$2y$10$xOkhtIejwu11YdMsHYD5.u2ds7xzIuXRRgaAIyUGHVD5H1Vk7UZJu', 34, 'Split', 'Tennis', 'images1/ima.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sportuser`
--
ALTER TABLE `sportuser`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sportuser`
--
ALTER TABLE `sportuser`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
