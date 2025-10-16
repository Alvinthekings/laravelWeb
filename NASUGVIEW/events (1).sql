-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2025 at 04:38 AM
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
-- Database: `capstone`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `signup_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `certificate_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `mode` enum('On-site','Online') NOT NULL DEFAULT 'On-site',
  `venue` varchar(255) DEFAULT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `resource_speaker` varchar(255) DEFAULT NULL,
  `target_audience` varchar(255) DEFAULT NULL,
  `budget` decimal(12,2) DEFAULT NULL,
  `funding_source` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_code` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `signup_id`, `title`, `certificate_id`, `category`, `mode`, `venue`, `meeting_link`, `start_at`, `end_at`, `resource_speaker`, `target_audience`, `budget`, `funding_source`, `description`, `event_code`, `status`, `created_at`, `updated_at`) VALUES
(3, 3, 'Financial Literacy for MSMEs', NULL, 'Seminar', 'On-site', 'Negosyo Center Nasugbu, Batangas', '', '2025-10-15 23:55:00', '2025-10-18 23:55:00', 'Mr. John Dela Cruz', 'Local Entrepreneurs, Micro Businesses', 15000.00, 'DTI Batangas', 'A seminar on managing finances, savings, and smart investments for small businesses.', 'GBYJA9SJ', 'Implementation', '2025-10-15 07:58:06', '2025-10-15 07:58:06'),
(4, 3, 'Digital Marketing Bootcamp', NULL, 'Workshop', 'Online', NULL, 'https://zoom.us/j/84567832109', '2025-10-15 23:59:00', '2025-10-16 00:00:00', 'Ms. Erika Santos', 'Online Sellers, MSMEs', 8000.00, 'DTI Central Office', 'Learn how to effectively market your business using social media and e-commerce platforms.', 'B9QOZWLO', 'Implementation', '2025-10-15 08:00:52', '2025-10-15 08:00:52'),
(5, 3, 'Product Packaging and Labelling', NULL, 'Training', 'On-site', 'Batangas City Convention Center', '', '2025-10-16 00:07:00', '2025-10-18 00:08:00', 'Engr. Alvin Ramos', 'Food and Craft Producers', 100000.00, 'Negosyo Center', 'Improve your product’s market appeal through effective packaging and compliant labeling.', 'GEIA11RB', 'Implementation', '2025-10-15 08:10:01', '2025-10-15 08:10:01'),
(6, 3, 'Start-up 101 Orientation', NULL, 'Seminar', 'On-site', 'Balayan Negosyo Hub', '', '2025-10-16 00:11:00', '2025-10-30 00:11:00', 'Ms. Lorna Garcia', 'Aspiring Entrepreneurs', 5000.00, 'LGU Balayan', 'Orientation for new business registrants on startup basics and DTI assistance programs.', 'HRNGVXVR', 'Implementation', '2025-10-15 08:12:03', '2025-10-15 08:12:03'),
(7, 3, 'E-Commerce Essentials', NULL, 'Workshop', 'Online', NULL, 'https://meet.google.com/xdb-yqtn-hps', '2025-10-25 00:12:00', '2025-11-06 00:12:00', 'Mr. Carlo Lim', 'Small Business Owners', 7000.00, 'DTI Region IV-A', 'Workshop on setting up online shops, managing orders, and using e-wallets for payments.', 'IKRGXBIW', 'Implementation', '2025-10-15 08:13:33', '2025-10-15 08:13:33'),
(8, 3, 'Branding for Success', NULL, 'Seminar', 'On-site', 'Lipa City Hall Conference Room', '', '2025-10-16 00:14:00', '2025-10-16 00:14:00', 'Ms. Bea Castillo', 'Entrepreneurs, Students', 12000.00, 'Batangas State University', 'Learn the fundamentals of brand building and creating a strong business identity.', 'TOAC3IOT', 'Implementation', '2025-10-15 08:15:35', '2025-10-15 08:15:35'),
(9, 3, 'Food Safety and Handling', NULL, 'Training', 'On-site', 'Taal Cultural Center', '', '2025-10-15 00:56:00', '2025-10-15 00:56:00', 'Ms. Ana Rivera', 'Food Manufacturers', 20000.00, 'DTI GAD Fund', 'A detailed training on proper food handling, sanitation, and safety protocols.', 'D0WQVUNR', 'Implemented', '2025-10-15 08:57:53', '2025-10-16 01:45:05'),
(10, 3, 'Business Continuity Planning', NULL, 'Seminar', 'On-site', 'Rosario Negosyo Center', '', '2025-10-24 01:17:00', '2025-10-31 01:17:00', 'Ms. Clarisse Mendoza', 'MSME Owners', 9000.00, 'DTI Batangas', 'Seminar on developing contingency and crisis management plans for small businesses.', 'CHNJQVKJ', 'Implementation', '2025-10-15 09:17:50', '2025-10-15 09:17:50'),
(11, 3, 'sample', NULL, 'Seminar', 'On-site', 'Rosario Negosyo Center', '', '2025-10-16 02:59:00', '2025-10-24 02:59:00', 'Ms. Clarisse Mendoza', 'MSME Owners', 9000.00, 'DTI Batangas', 'sample', 'ESGHRADY', 'Implementation', '2025-10-15 10:59:51', '2025-10-15 10:59:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `events_signup_id_foreign` (`signup_id`),
  ADD KEY `events_certificate_id_foreign` (`certificate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_certificate_id_foreign` FOREIGN KEY (`certificate_id`) REFERENCES `certificate` (`certificate_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `events_signup_id_foreign` FOREIGN KEY (`signup_id`) REFERENCES `signup` (`signup_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
