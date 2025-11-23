-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 12:39 AM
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
-- Database: `productmanagment`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productId` int(10) NOT NULL,
  `productName` varchar(50) NOT NULL,
  `productCategory` varchar(50) NOT NULL,
  `productPrice` int(30) NOT NULL,
  `productExDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productId`, `productName`, `productCategory`, `productPrice`, `productExDate`) VALUES
(22, 'African', 'beer2', 5000, '2025-11-21'),
(1, 'Pur', 'hhh', 5000, '2025-10-30'),
(1, 'Pur', 'hhh', 5000, '2025-10-30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `email` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `passwrod` varchar(100) NOT NULL,
  `confirmPassword` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `name`, `passwrod`, `confirmPassword`) VALUES
('', 'Emmanuel Niyonsaba', '0', '0'),
('emmanuelniyonsaba40@gmail.com', 'Emmanuel Niyonsaba', '0', '0'),
('emmanuelniyonsaba41@gmail.com', 'Emmanuel Niyonsaba', '$2y$10$9sUiCPFELKw/k0S0Acrz..5NIR7WM20D/pyi.kYpW6NwTEzM5eAFm', '$2y$10$9sUiCPFELKw/k0S0Acrz..5NIR7WM20D/pyi.kYpW6NwTEzM5eAFm'),
('emmanuelniyonsaba41@gmail.com', 'Emmanuel Niyonsaba', '$2y$10$mBaB.3MRyaUSlM9dmhuQz.Fn6ylX7PpDIbfeEiWYVdmHdgVGb/37S', '$2y$10$mBaB.3MRyaUSlM9dmhuQz.Fn6ylX7PpDIbfeEiWYVdmHdgVGb/37S');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
