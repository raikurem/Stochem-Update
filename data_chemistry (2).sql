-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 04:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `data_chemistry`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `First_Name` varchar(200) NOT NULL,
  `Last_Name` varchar(200) NOT NULL,
  `Age` int(11) NOT NULL,
  `Item_Borrowed` varchar(100) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `quantity_borrowed` int(11) NOT NULL,
  `Date` date NOT NULL,
  `returnDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `ID` int(11) NOT NULL,
  `item` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `condition` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`ID`, `item`, `quantity`, `condition`, `status`) VALUES
(1, 'Electrolysis Apparatus', 2, 'GOOD', 'ACTIVE'),
(2, 'Student Type Glass Part of Hoffman for Electrolysis Apparatus', 5, 'GOOD', 'ACTIVE'),
(3, 'Electronic Balance', 10, 'GOOD', 'ACTIVE'),
(4, 'Electronic Pocket Scale', 15, 'GOOD', 'ACTIVE'),
(5, 'Stopwatch (Digital)', 15, 'GOOD', 'ACTIVE'),
(6, 'Student Organic Chemistry Molecular Model Set', 5, 'GOOD', 'ACTIVE'),
(7, 'Sublevels Orbital of the Atom Models Tools', 10, 'GOOD', 'ACTIVE'),
(8, 'Cork Borers', 10, 'GOOD', 'ACTIVE'),
(9, 'Mortar and Pestle', 20, 'GOOD', 'ACTIVE'),
(10, 'Test Tube Brush', 25, 'GOOD', 'ACTIVE'),
(11, 'Beakers (25ml, 50ml, 100ml, 150ml)', 19, 'GOOD', 'ACTIVE'),
(12, 'Erlenmeyer Flask 250mL', 19, 'GOOD', 'ACTIVE'),
(13, 'Volumetric Flask 250ml', 19, 'GOOD', 'ACTIVE'),
(14, 'Test Tubes', 24, 'GOOD', 'ACTIVE'),
(15, 'Watch Glass', 19, 'GOOD', 'ACTIVE'),
(67, 'Petri Dish', 20, 'GOOD', 'ACTIVE'),
(68, 'Evaporating Dish 75mL', 20, 'GOOD', 'ACTIVE'),
(69, 'Vial (25mL, 50mL)', 20, 'GOOD', 'ACTIVE'),
(70, 'Reagent Bottle (Amber)', 30, 'GOOD', 'ACTIVE'),
(71, '	Reagent Bottle (Transparent Glass, 250 mL)', 35, 'GOOD', 'ACTIVE'),
(72, '	Glass Funnels', 25, 'GOOD', 'ACTIVE'),
(73, '	Wash Bottles', 40, 'GOOD', 'ACTIVE'),
(74, '	Alcohol Thermometer', 15, 'GOOD', 'ACTIVE'),
(75, 'Stirring Rod', 30, 'GOOD', 'ACTIVE'),
(76, 'Bunsen Burner (Glass Type)', 15, 'GOOD', 'ACTIVE'),
(77, 'Alcohol Burner (Glass, 150 mL)', 15, 'GOOD', 'ACTIVE'),
(78, 'Hexagonal Weigh Dishes Set (50 mL)', 20, 'GOOD', 'ACTIVE'),
(79, 'Safety Goggles', 40, 'GOOD', 'ACTIVE'),
(80, '	Hand Gloves for Solvent and Acid', 40, 'GOOD', 'ACTIVE');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
