-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 08:25 AM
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
-- Database: `car_image_management_02_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `vin` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `title`, `vin`, `price`, `status`, `description`, `created_at`, `updated_at`) VALUES
(2, 'jsdfd', '1233', 2399474.00, 'Active', 'kkjdkjf', '2025-08-24 07:39:07', '2025-08-24 07:39:07'),
(3, 'kjkdjf', '789', 65637727.00, 'Active', 'jjhsdkfkdsj', '2025-08-24 07:42:27', '2025-08-24 07:42:27'),
(4, 'kdjf', '123', 25164.00, 'Active', 'kdjfkdj', '2025-08-24 23:40:14', '2025-08-24 23:40:14');

-- --------------------------------------------------------

--
-- Table structure for table `car_photos`
--

CREATE TABLE `car_photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `car_id` bigint(20) UNSIGNED NOT NULL,
  `path` varchar(255) NOT NULL,
  `position` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_photos`
--

INSERT INTO `car_photos` (`id`, `car_id`, `path`, `position`, `created_at`, `updated_at`) VALUES
(9, 2, 'cars/oVCcx1SQChHLsEBJ3kyDXwH4zB9hXa6vLdRhfNdh.jpg', 1, '2025-08-24 09:21:34', '2025-08-24 09:21:34'),
(10, 2, 'cars/n3t1ZcuUFofozVYYZyKaphTX05kTgdPC8MkN2XLR.jpg', 2, '2025-08-24 09:21:34', '2025-08-24 09:21:34'),
(11, 2, 'cars/3mxKABMKbkjLIvR13dR8mcHxywplAaFp4Bho9UZx.jpg', 3, '2025-08-24 09:21:34', '2025-08-24 09:21:34'),
(12, 2, 'cars/mykoWxQPeiR8HCDnPpAlbzqZE3KrBIVKEOXEK7XT.jpg', 4, '2025-08-24 09:21:59', '2025-08-24 09:21:59'),
(13, 2, 'cars/jJoPRJjtlhuFzSlArZyBDvVB0W9M6uck12WQVBpO.jpg', 5, '2025-08-24 09:21:59', '2025-08-24 09:21:59'),
(14, 2, 'cars/RCTtS8srA7dAJunrDTlDwaPpPyR68F7qwQyba88v.jpg', 6, '2025-08-24 09:21:59', '2025-08-24 09:21:59'),
(24, 4, 'cars/4/2LN8FZXsGOAlYd7LvHlZKGMlmWy14rIpcp7LGnHb.jpg', 9, '2025-08-24 23:40:14', '2025-08-24 23:40:14'),
(28, 4, 'cars/XZ793xspK7jIzprYubzB23gTzsaqTUuzjweGtTo8.jpg', 2, '2025-08-24 23:51:08', '2025-08-24 23:51:08'),
(29, 4, 'cars/33VKoPXzbeGeP2QvKs1bGdhGFQQYbmeNOstNIpM4.jpg', 3, '2025-08-24 23:51:08', '2025-08-24 23:51:08'),
(30, 4, 'cars/8dNqeCyKLL1ohiwnKM2cpLKNl8D036T12ezYmTkI.jpg', 4, '2025-08-24 23:51:08', '2025-08-24 23:51:08'),
(34, 4, 'cars/Mj7n9DUbnTs9cQJMo5VSDol33ua6wmCHKGzSZ9Sl.jpg', 5, '2025-08-24 23:51:40', '2025-08-24 23:51:40'),
(35, 4, 'cars/a5azEcQkt5N3dkKNX3AeKwkkNuwjWv9Yn7qb8pvh.jpg', 6, '2025-08-24 23:51:40', '2025-08-24 23:51:40'),
(36, 4, 'cars/eO5PyT8SXaXsK8jqwMlrbrXPwxw0u4EsTh39CVIP.jpg', 7, '2025-08-24 23:51:40', '2025-08-24 23:51:40'),
(37, 4, 'cars/oZBg6UBhkGOgsBD07FC0mugAHqQA6iUp5AfdRhsh.jpg', 8, '2025-08-24 23:51:40', '2025-08-24 23:51:40'),
(38, 3, 'cars/FzwYfKJuOI9bl4NAN6DcIwy03wWEozIdmLfypuDf.jpg', 4, '2025-08-25 00:18:56', '2025-08-25 00:18:56'),
(41, 3, 'cars/EfWPuZf6YkDn2puLJWLIOeh38oC0VdyWxsVRqJsz.jpg', 7, '2025-08-25 00:18:56', '2025-08-25 00:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_24_125456_create_cars_table', 1),
(6, '2025_08_24_125520_create_car_photos_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cars_vin_unique` (`vin`);

--
-- Indexes for table `car_photos`
--
ALTER TABLE `car_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_photos_car_id_foreign` (`car_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `car_photos`
--
ALTER TABLE `car_photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `car_photos`
--
ALTER TABLE `car_photos`
  ADD CONSTRAINT `car_photos_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
