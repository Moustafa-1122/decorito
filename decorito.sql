-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 05, 2024 at 10:40 AM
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
-- Database: `decorito`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` text NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `Password`) VALUES
('Moustafa', 'Moustafa1122'),
('Mahmoud', '$2y$10$BWpmY4d435uB0TF.DM8.UOQmsMarqe04WsTex86tBWMm6TuOxcZ4e');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `Phone` int(11) NOT NULL,
  `Date` date NOT NULL,
  `Time` varchar(40) NOT NULL,
  `userID` int(11) NOT NULL,
  `barberID` int(11) NOT NULL,
  `serviceID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `Phone`, `Date`, `Time`, `userID`, `barberID`, `serviceID`) VALUES
(36, 71898929, '2024-05-20', '11 am to 12 pm', 34, 1, 13),
(37, 1231432, '2024-05-19', '6 pm to 7 pm', 34, 2, 2),
(38, 3373177, '2024-05-21', '2 pm to 3 pm', 34, 3, 2),
(39, 7989899, '2024-05-23', '4 pm to 5 pm', 34, 5, 11),
(40, 1312413, '2024-05-22', '1 pm to 2 pm', 34, 6, 4),
(41, 71788352, '2024-05-20', '2 pm to 3 pm', 34, 1, 1),
(42, 3373177, '2024-05-30', '6 pm to 7 pm', 34, 3, 1),
(43, 71898929, '2024-05-30', '1 pm to 2 pm', 36, 5, 1),
(44, 70788352, '2024-05-20', '10 am to 11 am', 42, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `barber`
--

CREATE TABLE `barber` (
  `barberID` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Age` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `barber`
--

INSERT INTO `barber` (`barberID`, `Name`, `Age`) VALUES
(1, 'Mohammad Mariam', 25),
(2, 'Nizar Al Kaddi', 54),
(3, 'Ahmad Kaddour', 31),
(4, 'Mohammad Nour', 34),
(5, 'Nouh Obeid', 26),
(6, 'Gearge Fahham', 30),
(7, 'Abed Al Haddi', 44),
(8, 'Louey Sallam', 40);

-- --------------------------------------------------------

--
-- Table structure for table `ratingbarber`
--

CREATE TABLE `ratingbarber` (
  `ratingID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `barberID` int(11) NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratingbarber`
--

INSERT INTO `ratingbarber` (`ratingID`, `userID`, `barberID`, `rating`) VALUES
(28, 34, 1, 4),
(36, 34, 1, 3),
(38, 34, 8, 4),
(39, 36, 5, 5),
(40, 42, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `Feedback` varchar(255) NOT NULL,
  `reportID` int(11) NOT NULL,
  `barberID` int(11) DEFAULT NULL,
  `serviceID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`Feedback`, `reportID`, `barberID`, `serviceID`) VALUES
('Bad Barber', 5, 1, 5),
('bad barber', 6, 2, 1),
('ddvdvds', 7, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `Name` text NOT NULL,
  `Cost` int(11) NOT NULL,
  `DateCreated` date NOT NULL,
  `serviceID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`Name`, `Cost`, `DateCreated`, `serviceID`) VALUES
('HairCut(20$)', 20, '2024-05-08', 1),
('shave Bread(10$)', 10, '2024-04-15', 2),
('Hair Wash(5$)', 5, '2024-04-08', 3),
('Hair Styling(5$)', 5, '2024-01-04', 4),
('Massage(20$)', 20, '2024-04-03', 5),
('Mask(15$)', 15, '2024-04-23', 6),
('Gold Water(10$)', 10, '2023-11-09', 7),
('Black Mask(20$)', 20, '2024-05-02', 8),
('Gold Mask(20$)', 20, '2024-05-22', 10),
('Baby Hair Cut(5$)', 5, '2024-04-14', 11),
('HairCut And Wash (25$)', 25, '2024-04-30', 12),
('Hair and Shave Cut(30$)', 30, '2024-04-29', 13);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `FirstName` text NOT NULL,
  `LastName` text NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `FirstName`, `LastName`, `Email`, `Password`) VALUES
(34, 'Moustafa', 'Mariam', 'moustafa1122@gmail.com', '0'),
(36, 'Ahmad', 'Jamal', 'ahmad.jamal@test.com', '0'),
(38, 'bassam', 'mariam', 'bassam@gmail.com', '0'),
(39, 'Ali', 'Baba', 'ali.baba@test.com', '0'),
(40, 'george', 'george', 'george.test@test.com', '$2y$10$MFxoDZ/ohVQvw/YKwn9rgOnCiTZlaMPEP6nTvFsogOlEt8TuHziIG'),
(41, 'bassam', 'mariam', 'bassam1@gmail.com', '$2y$10$LvSEfiC8DcaFSgsYVJ3wxet25WoBfPirf0jvtdFYxzY5GkX7uVPNy'),
(42, 'mahmoud', 'samad', 'mahmoud@gmail.com', '$2y$10$bKWTO.zsDLH/e1T5/PfFMOLM5pUMGEghK5CR2PNSzgbAmjJ76peTO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userID` (`userID`),
  ADD KEY `barberID` (`barberID`),
  ADD KEY `serviceID` (`serviceID`);

--
-- Indexes for table `barber`
--
ALTER TABLE `barber`
  ADD PRIMARY KEY (`barberID`);

--
-- Indexes for table `ratingbarber`
--
ALTER TABLE `ratingbarber`
  ADD PRIMARY KEY (`ratingID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `barberID` (`barberID`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`reportID`),
  ADD KEY `barberID` (`barberID`),
  ADD KEY `serviceID` (`serviceID`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`serviceID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `barber`
--
ALTER TABLE `barber`
  MODIFY `barberID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ratingbarber`
--
ALTER TABLE `ratingbarber`
  MODIFY `ratingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `reportID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `serviceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`barberID`) REFERENCES `barber` (`barberID`),
  ADD CONSTRAINT `appointment_ibfk_3` FOREIGN KEY (`serviceID`) REFERENCES `service` (`serviceID`);

--
-- Constraints for table `ratingbarber`
--
ALTER TABLE `ratingbarber`
  ADD CONSTRAINT `ratingbarber_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `ratingbarber_ibfk_2` FOREIGN KEY (`barberID`) REFERENCES `barber` (`barberID`);

--
-- Constraints for table `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `report_ibfk_1` FOREIGN KEY (`barberID`) REFERENCES `barber` (`barberID`),
  ADD CONSTRAINT `report_ibfk_2` FOREIGN KEY (`serviceID`) REFERENCES `service` (`serviceID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
