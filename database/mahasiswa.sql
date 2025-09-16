-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 06:29 PM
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
-- Database: `datamahasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `ID_mahasiswa` int(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `telp` char(8) NOT NULL,
  `email` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`ID_mahasiswa`, `nama`, `telp`, `email`, `foto`) VALUES
(1, 'kevin', '08213222', 'test@ciputra.ac.id', 'kevin.jpeg'),
(2, 'exsel', '08234213', 'test2@ciputra.ac.id', 'exsel.jpeg'),
(3, 'brit', '08211311', 'test3@ciputra.ac.id', 'brit.jpeg'),
(4, 'ben', '08465563', 'test4@ciputra.ac.id', 'ben.jpeg'),
(5, 'budi', '08327645', 'test5@ciputra.ac.id', 'budi.jpeg'),
(6, 'susi', '08247684', 'test6@ciputra.ac.id', 'susi.jpeg'),
(7, 'keihan', '08632648', 'test7@ciputra.ac.id', 'keihan.jpeg'),
(8, 'cherryl', '08736457', 'test8@ciputra.ac.id', 'cherryl.jpeg'),
(9, 'gladys', '08234783', 'test9@ciputra.ac.id', 'gladys.jpeg'),
(10, 'stella', '08352457', 'test10@ciputra.ac.id', 'stella.jpeg'),
(11, 'andre', '08237645', 'test11@ciputra.ac.id', 'andre.jpeg'),
(12, 'nina', '08235478', 'test12@ciputra.ac.id', 'nina.jpeg'),
(13, 'rio', '08236789', 'test13@ciputra.ac.id', 'rio.jpeg'),
(14, 'tania', '08238974', 'test14@ciputra.ac.id', 'tania.jpeg'),
(15, 'leo', '08239876', 'test15@ciputra.ac.id', 'leo.jpeg'),
(16, 'maria', '08236743', 'test16@ciputra.ac.id', 'maria.jpeg'),
(17, 'david', '08238912', 'test17@ciputra.ac.id', 'david.jpeg'),
(18, 'carol', '08231234', 'test18@ciputra.ac.id', 'carol.jpeg'),
(19, 'felix', '08235678', 'test19@ciputra.ac.id', 'felix.jpeg'),
(20, 'olivia', '08237891', 'test20@ciputra.ac.id', 'olivia.jpeg');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
