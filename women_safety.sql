-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2025 at 05:47 PM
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
-- Database: `women_safety`
--

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `name`, `phone`, `location`, `message`, `created_at`) VALUES
(1, 'Test User', '+911234567890', 'Test Place', 'Test message', '2025-11-16 14:24:36'),
(2, 'Test User', '+911234567890', 'Test Place', 'Test message Sender: Test User. Location: Test Place', '2025-11-16 14:24:51'),
(3, 'pakhi singh', '9368530892', 'near rmz mall', 'I need help. Sender: pakhi singh. Location: near rmz mall', '2025-11-16 14:28:29'),
(4, 'pakhi singh', '9368530892', 'near rmz mall', 'I need help.', '2025-11-16 14:28:36'),
(5, 'pakhi singh', '9368530892', 'near rmz mall', 'I need help. Sender: pakhi singh. Location: near rmz mall', '2025-11-16 14:28:39'),
(6, 'riya', '9368530892', 'https://maps.google.com/?q=13.008896,77.591347', 'I need help. My location: Sender: riya. Location: https://maps.google.com/?q=13.008896,77.591347', '2025-11-16 18:22:39'),
(7, 'aarya', '9368530892', 'https://maps.google.com/?q=13.134165,77.571005', 'I need help. My location: Sender: aarya. Location: https://maps.google.com/?q=13.134165,77.571005', '2025-11-16 18:26:20'),
(8, 'kirti', '9368530892', 'https://www.google.com/maps?q=13.008896%2C77.591347', 'I need help. My location: Sender: kirti. Location: https://www.google.com/maps?q=13.008896%2C77.591347', '2025-11-16 18:31:08'),
(9, 'priya', '9368530892', 'https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', 'I need help. My location: Sender: priya. Location: https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', '2025-11-16 18:37:18'),
(10, 'Unknown', '9557054911', 'https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', 'I need help. My location: Sender: Unknown. Location: https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', '2025-11-16 18:39:15'),
(11, 'poojs', '9557054911', 'https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', 'I need help. My location: Sender: poojs. Location: https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', '2025-11-16 18:43:27'),
(12, 'mahi', '9368530892', 'https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', 'I need help. My location: Sender: mahi. Location: https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347', '2025-11-16 18:54:25'),
(13, 'Unknown', '+91', '13.008896,77.591347', 'I need help. My location: Location: https://www.google.com/maps/search/?api=1&query=13.008896%2C77.591347 Sender: Unknown. Location: 13.008896,77.591347', '2025-11-16 18:56:04'),
(14, 'Unknown', '+91', '13.134509,77.568206', 'I need help. My location: Location: https://www.google.com/maps/search/?api=1&query=13.134509%2C77.568206 Sender: Unknown. Location: 13.134509,77.568206', '2025-11-17 04:06:10'),
(15, 'pakhi', '9368530892', 'rmz mall', 'I need help. My location: rmz mall Sender: pakhi. Location: rmz mall', '2025-11-17 04:07:14'),
(16, 'pakhi', '9368530892', '13.134461,77.567805', 'I need help. My location: nitte college Location: https://www.google.com/maps/search/?api=1&query=13.134461%2C77.567805 Sender: pakhi. Location: 13.134461,77.567805', '2025-11-17 07:37:45'),
(17, 'sanya', '9557054911', '13.134461,77.567805', 'I need help. My location: nitte Location: https://www.google.com/maps/search/?api=1&query=13.134461%2C77.567805 Sender: sanya. Location: 13.134461,77.567805', '2025-11-17 07:39:00'),
(18, 'keerthi', '9557054911', '13.134409,77.567835', 'I need help. My location: nitte Location: https://www.google.com/maps/search/?api=1&query=13.134409%2C77.567835 Sender: keerthi. Location: 13.134409,77.567835', '2025-11-17 07:39:56'),
(19, 'Unknown', '+91', '13.134480,77.567793', 'I need help. My location: Location: https://www.google.com/maps/search/?api=1&query=13.134480%2C77.567793 Sender: Unknown. Location: 13.134480,77.567793', '2025-11-17 07:55:46'),
(20, 'priya L', '9368530892', 'https://maps.google.com/?q=13.134143,77.571017', 'I need help. My location: svc galaxy pg Sender: priya L. Location: https://maps.google.com/?q=13.134143,77.571017', '2025-11-20 03:55:20'),
(21, 'priya L', '9368530892', 'https://maps.google.com/?q=13.134143,77.571017', 'I need help. My location: svc galaxy pg', '2025-11-20 03:55:23'),
(22, 'aarya', '9368530892', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location: svc galaxy pg', '2025-11-20 04:12:06'),
(23, 'aarya', '9368530892', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location: svc galaxy pg', '2025-11-20 04:13:16'),
(24, 'Test User', '+919999999999', 'Test location', 'Test message from PowerShell', '2025-11-20 04:23:29'),
(25, 'pakhi', '9368530892', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location: svc galaxy', '2025-11-20 04:24:04'),
(26, 'Unknown', '+919368530892', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location:', '2025-11-20 04:30:01'),
(27, 'pakhi', '9557054911', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location: bmsit', '2025-11-20 04:58:51'),
(28, 'pakhi', '9557054911', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location: bmsit', '2025-11-20 04:59:07'),
(29, 'pakhi', '9557054911', 'https://maps.google.com/?q=13.071155,77.633946', 'I need help. My location: bmsit', '2025-11-20 05:01:13'),
(30, 'priya', '9557054911', 'https://maps.google.com/?q=13.044941,77.574963', 'I need help. My location: svc pg', '2025-11-21 13:25:28'),
(31, 'priya', '9557054911', 'https://maps.google.com/?q=13.044941,77.574963', 'I need help. My location: svc pg', '2025-11-21 13:25:32'),
(32, 'priya', '9557054911', 'https://maps.google.com/?q=13.044941,77.574963', 'I need help. My location: svc pg', '2025-11-21 13:25:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
