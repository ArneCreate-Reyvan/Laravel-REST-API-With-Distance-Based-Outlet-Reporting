-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 21, 2026 at 11:01 PM
-- Server version: 8.0.30
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brandId` bigint UNSIGNED NOT NULL,
  `brandName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brandId`, `brandName`, `logo`, `banner`, `created_at`, `updated_at`) VALUES
(1, 'Kopi Nusantara', 'logos/kopi-nusantara.png', 'banners/kopi-nusantara.jpg', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(2, 'Burger Lokal', 'logos/burger-lokal.png', 'banners/burger-lokal.jpg', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(3, 'Kopi Nusantara', 'logos/kopi-nusantara.png', 'banners/kopi-nusantara.jpg', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(4, 'Burger Lokal', 'logos/burger-lokal.png', 'banners/burger-lokal.jpg', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(5, 'Kopi Nusantara', 'logos/kopi-nusantara.png', 'banners/kopi-nusantara.jpg', '2026-01-20 05:12:15', '2026-01-20 05:12:15'),
(6, 'Burger Internasional', 'logos/burger-lokal.png', 'banners/burger-lokal.jpg', '2026-01-20 05:12:15', '2026-01-20 07:19:07');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_19_114002_create_brands_table', 1),
(6, '2026_01_19_114003_create_outlets_table', 1),
(7, '2026_01_19_114003_create_products_table', 1),
(8, '2026_01_20_092023_rename_columns_in_outlets_table', 1),
(9, '2026_01_20_092146_rename_columns_in_brands_table', 1),
(10, '2026_01_20_092236_rename_columns_in_products_table', 1),
(11, '2026_01_20_095618_create_places_table', 1),
(12, '2026_01_20_120524_rename_name_to_place_name_in_places_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `outlets`
--

CREATE TABLE `outlets` (
  `outletId` bigint UNSIGNED NOT NULL,
  `brandId` bigint UNSIGNED NOT NULL,
  `outletName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `outlets`
--

INSERT INTO `outlets` (`outletId`, `brandId`, `outletName`, `picture`, `address`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kopi Nusantara - Menteng', 'outlets/kopi-menteng.jpg', 'Menteng, Jakarta Pusat', '-6.19750000', '106.83260000', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(2, 1, 'Kopi Nusantara - Sudirman', 'outlets/kopi-sudirman.jpg', 'Sudirman, Jakarta', '-6.20880000', '106.82290000', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(3, 2, 'Burger Lokal - Kelapa Gading', 'outlets/burger-gading.jpg', 'Kelapa Gading, Jakarta Utara', '-6.15860000', '106.90560000', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(4, 1, 'Kopi Nusantara - Menteng', 'outlets/kopi-menteng.jpg', 'Menteng, Jakarta Pusat', '-6.19750000', '106.83260000', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(5, 1, 'Kopi Nusantara - Sudirman', 'outlets/kopi-sudirman.jpg', 'Sudirman, Jakarta', '-6.20880000', '106.82290000', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(6, 2, 'Burger Lokal - Kelapa Gading', 'outlets/burger-gading.jpg', 'Kelapa Gading, Jakarta Utara', '-6.15860000', '106.90560000', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(7, 1, 'Kopi Nusantara - Menteng', 'outlets/kopi-menteng.jpg', 'Menteng, Jakarta Pusat', '-6.19750000', '106.83260000', '2026-01-20 05:12:15', '2026-01-20 05:12:15'),
(8, 1, 'Kopi Nusantara - Sudirman', 'outlets/kopi-sudirman.jpg', 'Sudirman, Jakarta', '-6.20880000', '106.82290000', '2026-01-20 05:12:15', '2026-01-20 05:12:15'),
(9, 2, 'Burger Lokal - Kelapa Gading', 'outlets/burger-gading.jpg', 'Kelapa Gading, Jakarta Utara', '-6.15860000', '106.90560000', '2026-01-20 05:12:15', '2026-01-20 05:12:15');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `placeId` bigint UNSIGNED NOT NULL,
  `placeName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`placeId`, `placeName`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Monas', '-6.1753920', '106.8271530', 1, '2026-01-20 04:25:26', '2026-01-20 06:28:58'),
(2, 'GBK', '-6.2183350', '106.8022160', 1, '2026-01-20 05:12:15', '2026-01-20 05:13:27'),
(3, 'JIS', '-6.1256920', '106.8605530', 1, '2026-01-20 05:20:26', '2026-01-20 05:20:26');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productId` bigint UNSIGNED NOT NULL,
  `brandId` bigint UNSIGNED NOT NULL,
  `productName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productId`, `brandId`, `productName`, `picture`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kopi Hitam', 'products/kopi-hitam.jpg', '18000.00', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(2, 1, 'Kopi Susu', 'products/kopi-susu.jpg', '22000.00', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(3, 2, 'Cheese Burger', 'products/cheese-burger.jpg', '35000.00', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(4, 2, 'Double Beef Burger', 'products/double-beef.jpg', '45000.00', '2026-01-20 04:25:26', '2026-01-20 04:25:26'),
(5, 1, 'Kopi Hitam', 'products/kopi-hitam.jpg', '18000.00', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(6, 1, 'Kopi Susu', 'products/kopi-susu.jpg', '22000.00', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(7, 2, 'Cheese Burger', 'products/cheese-burger.jpg', '35000.00', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(8, 2, 'Double Beef Burger', 'products/double-beef.jpg', '45000.00', '2026-01-20 05:12:01', '2026-01-20 05:12:01'),
(9, 1, 'Kopi Hitam', 'products/kopi-hitam.jpg', '18000.00', '2026-01-20 05:12:15', '2026-01-20 05:12:15'),
(10, 1, 'Kopi Susu', 'products/kopi-susu.jpg', '22000.00', '2026-01-20 05:12:15', '2026-01-20 05:12:15'),
(11, 2, 'Cheese Burger', 'products/cheese-burger.jpg', '35000.00', '2026-01-20 05:12:15', '2026-01-20 05:12:15'),
(12, 2, 'Double Beef Burger', 'products/double-beef.jpg', '45000.00', '2026-01-20 05:12:15', '2026-01-20 05:12:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brandId`);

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
-- Indexes for table `outlets`
--
ALTER TABLE `outlets`
  ADD PRIMARY KEY (`outletId`),
  ADD KEY `outlets_brandid_foreign` (`brandId`);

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
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`placeId`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productId`),
  ADD KEY `products_brandid_foreign` (`brandId`);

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
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brandId` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `outlets`
--
ALTER TABLE `outlets`
  MODIFY `outletId` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `placeId` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productId` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `outlets`
--
ALTER TABLE `outlets`
  ADD CONSTRAINT `outlets_brandid_foreign` FOREIGN KEY (`brandId`) REFERENCES `brands` (`brandId`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brandid_foreign` FOREIGN KEY (`brandId`) REFERENCES `brands` (`brandId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
