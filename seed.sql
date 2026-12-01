-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 01, 2026 at 01:16 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pharmacy_portal_db`
--
CREATE DATABASE IF NOT EXISTS `pharmacy_portal_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pharmacy_portal_db`;

--
-- Dumping data for table `Inventory`
--

INSERT INTO `Inventory` (`inventoryId`, `medicationId`, `quantityAvailable`, `lastUpdated`) VALUES
(1, 1, 90, '2026-11-30 23:51:05'),
(2, 2, 50, '2026-11-30 11:47:43'),
(3, 3, 8, '2026-11-30 11:47:43'),
(4, 4, 75, '2026-11-30 11:47:43'),
(5, 5, 5, '2026-11-30 11:47:43');

--
-- Dumping data for table `Medications`
--

INSERT INTO `Medications` (`medicationId`, `medicationName`, `dosage`, `manufacturer`, `price`) VALUES
(1, 'Tylenol', '500mg', 'Kenvue', 0.50),
(2, 'Advil', '200mg', 'Haleon', 0.75),
(3, 'Ozempic', '0.5mg', 'Novo Nordisk', 250.00),
(4, 'Lipitor', '20mg', 'Pfizer', 2.00),
(5, 'Zyrtec', '10mg', 'Kenvue', 1.00);

--
-- Dumping data for table `Prescriptions`
--

INSERT INTO `Prescriptions` (`prescriptionId`, `userId`, `medicationId`, `prescribedDate`, `dosageInstructions`, `quantity`, `refillCount`) VALUES
(1, 1, 1, '2026-11-20', 'Take as needed for pain', 30, 1),
(2, 2, 2, '2026-11-21', 'Take with food', 20, 2),
(3, 3, 3, '2026-11-22', 'Inject as prescribed', 1, 0),
(4, 4, 4, '2026-11-23', 'Take once daily as prescribed', 30, 2),
(5, 1, 5, '2026-11-24', 'Take as directed for allergies', 15, 1),
(6, 7, 1, '2026-11-30', 'Take as directed', 10, 0);

--
-- Dumping data for table `Sales`
--

INSERT INTO `Sales` (`saleId`, `prescriptionId`, `saleDate`, `quantitySold`, `saleAmount`) VALUES
(1, 1, '2026-11-25 00:00:00', 10, 5.00),
(2, 2, '2026-11-25 00:00:00', 5, 3.75),
(3, 3, '2026-11-26 00:00:00', 1, 250.00),
(4, 4, '2026-11-27 00:00:00', 10, 20.00),
(5, 5, '2026-11-28 00:00:00', 5, 5.00),
(6, 1, '2026-11-30 06:51:22', 5, 2.50),
(7, 1, '2026-11-30 18:51:05', 5, 2.50);

--
-- Dumping data for table `Users`
--

INSERT INTO `Users` (`userId`, `userName`, `contactInfo`, `userType`) VALUES
(1, 'Aissatou Diallo', 'aissatou.diallo@example.com', 'patient'),
(2, 'Mamadou Bah', 'mamadou@example.com', 'patient'),
(3, 'Fatou Ndiaye', 'fatou@example.com', 'patient'),
(4, 'Ibrahima Barry', 'ibrahima@example.com', 'patient'),
(5, 'Mariama Sow', 'mariama@example.com', 'pharmacist'),
(6, 'Khadija Camara', 'khadija@example.com', 'patient'),
(7, 'Aminata Barry', 'aminata@example.com', 'patient');
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
