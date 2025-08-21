-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 21, 2025 at 03:55 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vk_media_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

DROP TABLE IF EXISTS `register`;
CREATE TABLE IF NOT EXISTS `register` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) DEFAULT NULL,
  `mobile` varchar(100) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `address` mediumtext,
  `password` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `fullname`, `mobile`, `email`, `address`, `password`, `date`) VALUES
(1, 'Vansh Malik', '90123889889', 'vansh@gmail.com', 'Bus Stand Baraut 250611', '202cb962ac59075b964b07152d234b70', '2025-01-27'),
(2, 'Vansh', '8755590909', 'vanshmalik@gmail.com', 'Bus Stand Baraut', '202cb962ac59075b964b07152d234b70', '2025-01-28'),
(3, 'Vansh', '9999999999', 'v@gmail.com', 'Bus Stand', '202cb962ac59075b964b07152d234b70', '2025-01-30'),
(4, 'Vansh', '99009090909', 'vanshh@gmail.com', '123', '202cb962ac59075b964b07152d234b70', '2025-01-30'),
(6, 'alert(\"you are hacked\");', '90909090909', 'rohit@gmail.com', '1111bnbnbnb1', '202cb962ac59075b964b07152d234b70', '2025-02-01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
