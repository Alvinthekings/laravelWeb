-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 11:26 AM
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
-- Database: `nasugview`
--

-- --------------------------------------------------------

--
-- Table structure for table `businesses`
--

CREATE TABLE `businesses` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `hours` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `businesses`
--

INSERT INTO `businesses` (`id`, `name`, `image_url`, `address`, `category`, `rating`, `phone`, `hours`, `latitude`, `longitude`, `user_id`) VALUES
(8, 'Cora RTW Store', 'business/store.jpg', 'Brgy. 10 Public Market, Nasugbu, Batangas', 'Clothes', 5.0, '0912-345-6789', '9:00 AM – 7:00 PM, Mon–Sun', 14.0709500, 120.6307100, NULL),
(9, 'BernaBeach Resort', 'business/berna.png', 'Brgy. Bucana, Nasugbu, Batangas', 'Resorts', 4.9, '0921-555-1122', '8:00 AM – 9:00 PM, Mon–Sun', 14.0687900, 120.6255900, NULL),
(10, 'Bulalohan sa Kanto', 'business/bulalo.jpg', 'Brgy. 10, Nasugbu, Batangas', 'Restaurants', 4.8, '0933-888-4422', '10:00 AM – 10:00 PM, Mon–Sun', 14.0697300, 120.6382700, NULL),
(11, 'RRJ Boutique', 'business/rrj.jpg', 'J P Laurel St, Nasugbu, Batangas', 'Clothes', 4.7, '0944-777-2233', '9:30 AM – 8:30 PM, Mon–Sat', 14.0705200, 120.6327100, NULL),
(12, 'Golden View Resort', 'business/gold.jpg', 'Brgy. Bucana, Nasugbu, Batangas', 'Resorts', 3.6, '0955-666-3344', '24 Hours', 14.0732500, 120.6253200, NULL),
(13, 'Len Wings', 'business/unli.jpg', 'Brgy. Wawa, Nasugbu, Batangas', 'Restaurants', 3.5, '0966-555-4455', '11:00 AM – 11:00 PM, Mon–Sun', 14.0776800, 120.6245500, NULL),
(14, 'Pendong By Rance', 'business/pendong.jpg', 'Concepcion St, Nasugbu, Batangas', 'Restaurants', 3.6, '0977-444-5566', '10:00 AM – 10:00 PM, Mon–Sun', 14.0701400, 120.6338000, NULL),
(15, 'Koffie Kiosk', 'business/kk.jpg', 'Brgy. Bucana Apacible Blvd.', 'Cafes', 4.0, '09628713104', '2:00 PM - 10:00 PM. Mon-Sun', 14.0687100, 120.6258700, NULL),
(18, 'Croshei Things', '', '', '', 0.0, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category_tags`
--

CREATE TABLE `category_tags` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `tag` varchar(100) NOT NULL,
  `negative_tags` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_tags`
--

INSERT INTO `category_tags` (`id`, `category`, `tag`, `negative_tags`) VALUES
(1, 'Clothes', 'Good Quality', NULL),
(2, 'Clothes', 'Cotton 100%', NULL),
(3, 'Clothes', 'Affordable', NULL),
(4, 'Clothes', 'Trendy', NULL),
(5, 'Clothes', 'Variety of Sizes', NULL),
(6, 'Resorts', 'Nice View', NULL),
(7, 'Resorts', 'Nice Pool', NULL),
(8, 'Resorts', 'Clean Rooms', NULL),
(9, 'Resorts', 'Friendly Staff', NULL),
(10, 'Resorts', 'Good Location', NULL),
(11, 'Restaurants', 'Fresh Food', NULL),
(12, 'Restaurants', 'Friendly Staff', NULL),
(13, 'Restaurants', 'Good Ambience', NULL),
(14, 'Restaurants', 'Affordable', NULL),
(15, 'Restaurants', 'Fast Service', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `negative_tags`
--

CREATE TABLE `negative_tags` (
  `id` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `tag` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `negative_tags`
--

INSERT INTO `negative_tags` (`id`, `category`, `tag`) VALUES
(1, 'Clothes', 'Poor Quality'),
(2, 'Clothes', 'Wrong Size'),
(3, 'Clothes', 'Not Durable'),
(4, 'Clothes', 'Expensive'),
(5, 'Clothes', 'Limited Styles'),
(6, 'Resorts', 'Bad View'),
(7, 'Resorts', 'Dirty Pool'),
(8, 'Resorts', 'Unclean Rooms'),
(9, 'Resorts', 'Rude Staff'),
(10, 'Resorts', 'Noisy Location'),
(11, 'Restaurants', 'Stale Food'),
(12, 'Restaurants', 'Slow Service'),
(13, 'Restaurants', 'Unfriendly Staff'),
(14, 'Restaurants', 'Expensive'),
(15, 'Restaurants', 'Bad Ambience');

-- --------------------------------------------------------

--
-- Table structure for table `performance_logs`
--

CREATE TABLE `performance_logs` (
  `id` int(11) NOT NULL,
  `business_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `business_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `media` longtext DEFAULT NULL,
  `reviews` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `business_id`, `name`, `price`, `category`, `image`, `created_at`, `media`, `reviews`) VALUES
(24, 1, 'Cake', 9977.00, 'Dresses', NULL, '2025-10-14 13:08:08', '[\"uploads\\/1760447288_upload_0.jpg\"]', ''),
(26, 1, 'shei', 1288.00, 'Pants', NULL, '2025-10-15 01:57:50', '[\"uploads\\/1760493470_upload_0.jpg\"]', ''),
(27, 1, 'H', 12.00, 'Dresses', NULL, '2025-10-15 01:58:48', '[\"uploads\\/1760493528_upload_0.jpg\"]', ''),
(28, 1, 'hajsbsjhs', 213.00, 'Pants', NULL, '2025-10-15 05:54:01', '[\"uploads\\/1760507641_upload_0.jpg\"]', ''),
(29, 1, 'gish', 6498.00, 'Dresses', NULL, '2025-10-15 05:55:37', '[\"uploads\\/1760507737_upload_0.mp4\"]', '');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `business_name` varchar(100) DEFAULT NULL,
  `excellent_rating` int(11) DEFAULT NULL,
  `service_rating` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `like_count` int(11) DEFAULT 0,
  `comment_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `username`, `business_name`, `excellent_rating`, `service_rating`, `comment`, `created_at`, `image_path`, `tags`, `like_count`, `comment_count`) VALUES
(2, 'Sheila', 'Cora RTW Store', 2, 3, 'Sikip yung binili ko', '2025-07-23 16:07:28', NULL, NULL, 0, 0),
(9, 'Len', 'Cora RTW Store', 4, 5, 'Very Nice and affordable', '2025-07-23 17:31:06', '6881003aa3db2.jpeg', '[\"Good Quality\"]', 0, 0),
(14, 'Sheila', 'BernaBeach Resort', 5, 5, 'Very Good', '2025-07-27 13:40:52', NULL, NULL, 1, 1),
(17, 'Len', 'BernaBeach Resort', 2, 3, 'Tagal namin naghintay', '2025-07-27 14:09:15', NULL, NULL, 0, 0),
(33, 'Len', 'Len Wings', 5, 5, 'Masarap dito', '2025-09-07 08:53:04', NULL, NULL, 0, 0),
(37, 'Len', 'BernaBeach Resort', 1, 1, 'Noisy', '2025-09-24 16:08:31', NULL, '[\"Bad View\"]', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `review_comments`
--

CREATE TABLE `review_comments` (
  `id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_comments`
--

INSERT INTO `review_comments` (`id`, `review_id`, `username`, `comment`, `created_at`) VALUES
(1, 37, 'Sheila', 'Oo nga', '2025-09-29 13:40:53');

-- --------------------------------------------------------

--
-- Table structure for table `review_likes`
--

CREATE TABLE `review_likes` (
  `id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_likes`
--

INSERT INTO `review_likes` (`id`, `review_id`, `username`, `created_at`) VALUES
(15, 37, 'Sheila', '2025-09-29 14:06:09'),
(29, 33, 'Sheila', '2025-09-29 14:11:17'),
(35, 37, 'Len', '2025-10-04 14:15:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(250) NOT NULL,
  `username` varchar(300) NOT NULL,
  `password` varchar(300) NOT NULL,
  `role` varchar(250) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `image` varchar(250) NOT NULL,
  `business_permit` varchar(255) DEFAULT NULL,
  `mayors_permit` varchar(255) DEFAULT NULL,
  `cover` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password`, `role`, `fname`, `lname`, `image`, `business_permit`, `mayors_permit`, `cover`) VALUES
(4, 'lindsayangcao13@gmail.com\n', 'Len', '$2y$10$EnVWjspCdTAxT.bwfYLY/uEJKMHjz8wM17t/cbuFA9uptCpL/HJwe', 'consumer', 'Lindsay', 'Angcao', 'profiles/Len_profile_1753755031.jpeg', NULL, NULL, 'covers/Len_cover_1752920887.jpeg'),
(7, 'sheilagomez@gmail.com', 'Sheila', '$2y$10$jUQX/r4NGWXehvolg.5yJev84DewrffjFFyQyXSb7Xf6lBUYG9dli', 'consumer', 'Sheila', 'Gomez', 'profiles/sheila.jpg', NULL, NULL, 'covers/post.jpg'),
(18, 'croshei@gmail.com', 'CrosheiThings', '$2y$10$ylx/UoAnUl5zvxbWtu.Tj.bz4OIVdT15AZDqVABcdGVzN0OOeB.f2', 'business_owner', '', '', '', NULL, NULL, ''),
(19, 'shei@gmail.com', 'sheilala', '$2y$10$vkGTXHzfeM/kynzjpqbuPeAa6EYsl/NZuSs/zuh6FgVzs3kjqHAE6', 'business_owner', '', '', '', 'uploads/permits/business_68eb64e976a16.pdf', 'uploads/permits/mayor_68eb64e977ea5.jpeg', ''),
(20, 'sheila@gmail.com', 'sheyla', '$2y$10$.WXnBmcwApr4h794IdfeceXNOoD4tNBacjLo1wytinHSUrRuElQQu', 'consumer', '', '', '', NULL, NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `businesses`
--
ALTER TABLE `businesses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_businesses_user` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_tags`
--
ALTER TABLE `category_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `negative_tags`
--
ALTER TABLE `negative_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `performance_logs`
--
ALTER TABLE `performance_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `business_id` (`business_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `review_comments`
--
ALTER TABLE `review_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `review_id` (`review_id`);

--
-- Indexes for table `review_likes`
--
ALTER TABLE `review_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `review_id` (`review_id`,`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `businesses`
--
ALTER TABLE `businesses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category_tags`
--
ALTER TABLE `category_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `negative_tags`
--
ALTER TABLE `negative_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `performance_logs`
--
ALTER TABLE `performance_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `review_comments`
--
ALTER TABLE `review_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `review_likes`
--
ALTER TABLE `review_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `businesses`
--
ALTER TABLE `businesses`
  ADD CONSTRAINT `fk_businesses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `review_comments`
--
ALTER TABLE `review_comments`
  ADD CONSTRAINT `review_comments_ibfk_1` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
