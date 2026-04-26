-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2020 at 05:10 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medicine1`
--

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `id` int(255) NOT NULL,
  `email_id` varchar(255) DEFAULT NULL,
  `med_name` varchar(255) DEFAULT NULL,
  `m_quantity` int(255) DEFAULT NULL,
  `mfg_date` date DEFAULT NULL,
  `exp_date` date DEFAULT NULL,
  `U_status` varchar(255) DEFAULT NULL,
  `donate_date` date DEFAULT current_timestamp(),
  `scl_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`id`, `email_id`, `med_name`, `m_quantity`, `mfg_date`, `exp_date`, `U_status`, `donate_date`, `scl_date`) VALUES
(1, 'poonam@gmail.com', 'Dmol', 23, '2015-01-02', '2021-01-02', 'Donated', '2020-11-23', '2020-11-30'),
(5, 'soni@gmail.com', 'Meperidine', 6, '2005-02-12', '2021-02-01', 'Donated', '2020-11-26', '2020-11-30'),
(9, 'poonam@gmail.com', 'Tylenol', 10, '2016-12-01', '2020-11-28', 'waiting for Ngo', '2020-11-28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_det`
--

CREATE TABLE `login_det` (
  `id` int(255) NOT NULL,
  `f_name` varchar(255) DEFAULT NULL,
  `user_type` varchar(255) DEFAULT NULL,
  `mobile_num` varchar(255) DEFAULT NULL,
  `email_id` varchar(255) DEFAULT NULL,
  `C_pass` varchar(255) DEFAULT NULL,
  `U_add` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login_det`
--

INSERT INTO `login_det` (`id`, `f_name`, `user_type`, `mobile_num`, `email_id`, `C_pass`, `U_add`) VALUES
(1, 'poonam', 'User', '8879841532', 'poonam@gmail.com', '1234', '771,ABC'),
(2, 'seema', 'User', '8907654321', 'seema@gmail.com', '1234', 'xyz'),
(3, 'NGO1', 'NGO', '--', 'ngo1@gmail.com', '1234', '--'),
(4, 'NGO2', 'NGO', '--', 'ngo2@gmail.com', '1234', '--'),
(5, 'Admin', 'admin', '--', 'admin@gmail.com', 'admin1234', '--'),
(7, 'Revati', 'User', '8790654321', 'revati@gmail.com', '1234', '456,Abc'),
(8, 'Navdursti', 'NGO', '--', 'navdursti@gmail.com', '1234', '--'),
(9, 'soni', 'User', '9876543210', 'soni@gmail.com', '1234', 'PQR'),
(10, 'Amol Ngo', 'NGO', '--', 'amolngo@gmail.com', '1234', '--'),
(12, 'Pooja Gupta', 'User', '8879851760', '259guptapooja@gmail.com', '123456', '551,ABC'),
(13, 'Pooja Dubey', 'User', '9136215098', 'poojasdubey70@gmail.com', '1234', 'PQR'),
(14, 'Health Care-1', 'NGO', '--', '32poonamgupta@gmail.com', 'poonam', '--');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `id` int(255) NOT NULL,
  `nemail_id` varchar(255) DEFAULT NULL,
  `med_name` varchar(255) DEFAULT NULL,
  `med_quantity` int(255) DEFAULT NULL,
  `Ngo_name` varchar(255) DEFAULT NULL,
  `till_date` date DEFAULT NULL,
  `U_status` varchar(255) NOT NULL,
  `scl_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`id`, `nemail_id`, `med_name`, `med_quantity`, `Ngo_name`, `till_date`, `U_status`, `scl_date`) VALUES
(12, 'ngo1@gmail.com', 'Dmol', 11, 'NGO1', '2020-12-02', 'Receive', '2020-11-30'),
(14, 'amolngo@gmail.com', 'Meperidine', 5, 'Amol Ngo', '2020-12-02', 'Receive', '2020-11-30'),
(17, 'ngo1@gmail.com', 'Cough Syrup', 7, 'NGO1', '2021-12-05', 'waiting for user', NULL),
(18, 'ngo1@gmail.com', 'Tylenol', 10, 'NGO1', '2020-11-30', 'waiting for User', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_det`
--
ALTER TABLE `login_det`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login_det`
--
ALTER TABLE `login_det`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
