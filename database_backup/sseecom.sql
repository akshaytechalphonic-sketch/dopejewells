-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 09:13 AM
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
-- Database: `sseecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `street` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state_name` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) NOT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `country_id`, `state_id`, `customer_id`, `full_name`, `phone`, `street`, `city`, `state_name`, `postal_code`, `country_name`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, 33, 2, 'Test Customer', '1234567890', 'Mtero Piller No 5, Laxmi Nugar', 'Delhi', 'NY', '10001', 'USA', 0, '2026-03-19 04:05:21', '2026-03-31 07:40:52'),
(2, 1, 33, 2, 'Test Customer', '1234567890', 'Hn 606, Punjabi Bagh', 'Delhi', 'London', '110065', 'USA', 0, '2026-03-19 04:06:05', '2026-03-31 07:40:40'),
(3, 1, 33, 2, 'Test Customer', '1234567890', 'Rohini', 'New Delhi', 'NY', '10065', 'United States', 0, '2026-03-19 04:15:05', '2026-03-31 07:40:28'),
(4, 1, 33, 2, 'Test Customer', '8888888888', '456 Oak Ave', 'New Delhi', 'London', '110063', 'United Kingdom', 0, '2026-03-19 04:16:19', '2026-03-31 07:40:15'),
(5, 1, 33, 2, 'Test Customer', '9876543210', '456 New St', 'New Delhi', NULL, '110001', NULL, 0, '2026-03-31 07:35:48', '2026-03-31 07:39:40'),
(6, 1, 26, 10, 'Prabhat Choudhary', '9876543212', 'Hn 606, Street No 5, Gautam buddha Nagar', 'Noida', NULL, '201301', NULL, 1, '2026-04-01 06:04:58', '2026-04-01 06:05:04'),
(7, 1, 33, 13, 'Rajesh Singh', '8989894444', 'Hn 606, Street No 5, Mukhajee Nagar', 'New Delhi', NULL, '100067', NULL, 1, '2026-04-03 04:40:25', '2026-04-03 04:40:25');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `created_at`, `updated_at`) VALUES
(2, 'Size', '2026-03-17 06:49:22', '2026-03-17 06:49:22'),
(3, 'Color', '2026-03-17 07:17:08', '2026-03-17 07:17:08'),
(4, 'RAM', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(5, 'Storage', '2026-03-31 07:13:11', '2026-03-31 07:13:11');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_values`
--

CREATE TABLE `attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_values`
--

INSERT INTO `attribute_values` (`id`, `attribute_id`, `value`, `created_at`, `updated_at`) VALUES
(6, 2, 'S', '2026-03-17 06:49:23', '2026-03-17 06:49:23'),
(7, 2, 'M', '2026-03-17 06:49:23', '2026-03-17 06:49:23'),
(8, 2, 'L', '2026-03-17 06:49:23', '2026-03-17 06:49:23'),
(9, 2, 'XL', '2026-03-17 06:49:23', '2026-03-17 06:49:23'),
(10, 3, 'Maroon', '2026-03-17 07:17:08', '2026-03-17 07:17:08'),
(11, 3, 'Black', '2026-03-17 07:17:08', '2026-03-17 07:17:08'),
(12, 3, 'Green', '2026-03-17 07:17:08', '2026-03-17 07:17:08'),
(13, 3, 'Yellow', '2026-03-24 02:10:22', '2026-03-24 02:10:22'),
(14, 3, 'White', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(15, 3, 'Silver', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(16, 3, 'Gold', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(17, 4, '4GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(18, 4, '8GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(19, 4, '16GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(20, 4, '32GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(21, 5, '128GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(22, 5, '256GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(23, 5, '512GB', '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(24, 5, '1TB', '2026-03-31 07:13:11', '2026-03-31 07:13:11');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` varchar(255) DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `changes`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'update_setting', 'Setting', 'site_title', '{\"old\":null,\"new\":\"E Shop\"}', '127.0.0.1', '2026-04-01 03:15:19', '2026-04-01 03:15:19'),
(2, 1, 'update_setting', 'Setting', 'support_email', '{\"old\":\"support@example.com\",\"new\":\"support@eshop.com\"}', '127.0.0.1', '2026-04-01 03:15:19', '2026-04-01 03:15:19'),
(3, 1, 'update_setting', 'Setting', 'site_description', '{\"old\":\"Multi-vendor eCommerce Platform\",\"new\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.\"}', '127.0.0.1', '2026-04-01 03:15:19', '2026-04-01 03:15:19'),
(4, 1, 'update_setting', 'Setting', 'commission_rate', '{\"old\":null,\"new\":\"20\"}', '127.0.0.1', '2026-04-03 01:23:52', '2026-04-03 01:23:52');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `cta_text` varchar(255) DEFAULT NULL,
  `cta_link` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `position` enum('top','middle','sidebar','footer') NOT NULL DEFAULT 'top',
  `device` enum('all','desktop','mobile') NOT NULL DEFAULT 'all',
  `page_type` varchar(255) NOT NULL DEFAULT 'index',
  `page_id` bigint(20) UNSIGNED DEFAULT NULL,
  `start_date` timestamp NULL DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `cta_text`, `cta_link`, `image_path`, `video_path`, `position`, `device`, `page_type`, `page_id`, `start_date`, `end_date`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'The Next Generation of Tech.', 'Experience the perfect blend of performance and design with our latest flagship devices.', 'Shop Collections', '/products', 'media/FcTv5ifCtWTUHgu7zhTZJMeYcK1apyy1vRCrvhn6.jpg', NULL, 'top', 'all', 'index', NULL, NULL, NULL, 0, 1, '2026-03-30 05:34:20', '2026-03-30 05:34:20'),
(2, 'Summer Fashion Sale', 'Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.', 'Explore Fashion', '/category/mens-clothing', 'media/6E21sGsYAHMERnSdZWjSo0zwcHVY3zr4Zv69gxU9.jpg', NULL, 'top', 'all', 'index', NULL, NULL, NULL, 1, 1, '2026-03-30 05:39:49', '2026-03-30 05:39:49'),
(3, 'Home & Garden Makeover', 'Transform your living space into a sanctuary with our exclusive furniture and decor.', 'Shop Now', '/products', 'media/GLpGMH6piPUYIlZCf4mqDVqiZsQ8BRzDkf1fZut3.jpg', NULL, 'top', 'all', 'index', NULL, NULL, NULL, 2, 1, '2026-03-30 05:41:26', '2026-03-30 05:41:26'),
(4, 'The Next Generation of Tech.', 'Experience the perfect blend of performance and design with our latest flagship devices.', 'Shop Collection', '/products', NULL, NULL, 'top', 'all', 'index', NULL, NULL, NULL, 1, 1, '2026-03-30 05:45:23', '2026-03-30 05:45:23'),
(5, 'Summer Fashion Sale', 'Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.', 'Explore Fashion', '/products', NULL, NULL, 'top', 'all', 'index', NULL, NULL, NULL, 2, 1, '2026-03-30 05:45:23', '2026-03-30 05:45:23'),
(6, 'Home & Garden Makeover', 'Transform your living space into a sanctuary with our exclusive furniture and decor.', 'Shop Home', '/products', NULL, NULL, 'top', 'all', 'index', NULL, NULL, NULL, 3, 1, '2026-03-30 05:45:23', '2026-03-30 05:45:23'),
(7, 'Premium Audio gear', 'Elevate your listening experience.', 'Shop Audio', '#', NULL, NULL, 'middle', 'all', 'index', NULL, NULL, NULL, 1, 1, '2026-03-30 05:45:23', '2026-03-30 05:45:23'),
(8, 'The Next Generation of Tech.', 'Experience the perfect blend of performance and design with our latest flagship devices.', 'Shop Collection', '/products', NULL, NULL, 'top', 'all', 'index', NULL, NULL, NULL, 1, 1, '2026-03-30 05:58:14', '2026-03-30 05:58:14'),
(9, 'Summer Fashion Sale', 'Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.', 'Explore Fashion', '/products', NULL, NULL, 'top', 'all', 'index', NULL, NULL, NULL, 2, 1, '2026-03-30 05:58:14', '2026-03-30 05:58:14'),
(10, 'Home & Garden Makeover', 'Transform your living space into a sanctuary with our exclusive furniture and decor.', 'Shop Home', '/products', NULL, NULL, 'top', 'all', 'index', NULL, NULL, NULL, 3, 1, '2026-03-30 05:58:14', '2026-03-30 05:58:14'),
(11, 'Premium Audio gear', 'Elevate your listening experience.', 'Shop Audio', '#', NULL, NULL, 'middle', 'all', 'index', NULL, NULL, NULL, 1, 1, '2026-03-30 05:58:14', '2026-03-30 05:58:14'),
(12, 'Exclusive Mobile Deal', 'This banner is only visible on mobile devices!', 'Grab it Now', '#', NULL, NULL, 'top', 'mobile', 'index', NULL, NULL, NULL, 4, 1, '2026-03-30 05:58:14', '2026-03-30 05:58:14'),
(13, 'Desktop Luxury', 'Only for our desktop users. Experience the wide view.', 'Explore', '#', NULL, NULL, 'top', 'desktop', 'index', NULL, NULL, NULL, 5, 1, '2026-03-30 05:58:14', '2026-03-30 05:58:14');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Health Care', 'health-care', 'Health related', 1, '2026-03-30 03:59:04', '2026-03-30 03:59:04');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','scheduled') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `logo_url`, `created_at`, `updated_at`) VALUES
(1, 'General', NULL, '2026-03-17 07:46:07', '2026-03-17 07:46:07'),
(2, 'Allen Solly', NULL, '2026-03-24 23:31:58', '2026-03-24 23:31:58'),
(3, 'Nike', NULL, '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(4, 'Sony', NULL, '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(5, 'Apple', NULL, '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(6, 'Samsung', NULL, '2026-03-31 07:13:11', '2026-03-31 07:13:11'),
(7, 'Adidas', NULL, '2026-03-31 07:13:11', '2026-03-31 07:13:11');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-app_settings', 'a:7:{s:10:\"site_title\";s:6:\"E Shop\";s:16:\"site_description\";s:245:\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.\";s:13:\"support_email\";s:17:\"support@eshop.com\";s:9:\"mail_host\";s:16:\"smtp.mailtrap.io\";s:9:\"mail_port\";s:4:\"2525\";s:28:\"global_commission_percentage\";s:2:\"10\";s:15:\"commission_rate\";s:2:\"20\";}', 2090559232);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-homepage_data', 'a:3:{s:10:\"categories\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:11:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:1;s:4:\"name\";s:11:\"Electronics\";s:4:\"slug\";s:11:\"electronics\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:30:06\";s:10:\"updated_at\";s:19:\"2026-03-17 11:30:06\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:1;s:4:\"name\";s:11:\"Electronics\";s:4:\"slug\";s:11:\"electronics\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:30:06\";s:10:\"updated_at\";s:19:\"2026-03-17 11:30:06\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:7:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:10;s:4:\"name\";s:7:\"Mobiles\";s:4:\"slug\";s:7:\"mobiles\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:44:58\";s:10:\"updated_at\";s:19:\"2026-03-17 11:44:58\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:10;s:4:\"name\";s:7:\"Mobiles\";s:4:\"slug\";s:7:\"mobiles\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:44:58\";s:10:\"updated_at\";s:19:\"2026-03-17 11:44:58\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:11;s:4:\"name\";s:7:\"Laptops\";s:4:\"slug\";s:7:\"laptops\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:47:45\";s:10:\"updated_at\";s:19:\"2026-03-17 11:47:45\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:11;s:4:\"name\";s:7:\"Laptops\";s:4:\"slug\";s:7:\"laptops\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:47:45\";s:10:\"updated_at\";s:19:\"2026-03-17 11:47:45\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:12;s:4:\"name\";s:3:\"TVs\";s:4:\"slug\";s:3:\"tvs\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:48:14\";s:10:\"updated_at\";s:19:\"2026-03-17 11:48:14\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:12;s:4:\"name\";s:3:\"TVs\";s:4:\"slug\";s:3:\"tvs\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:48:14\";s:10:\"updated_at\";s:19:\"2026-03-17 11:48:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:13;s:4:\"name\";s:7:\"Cameras\";s:4:\"slug\";s:7:\"cameras\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:48:35\";s:10:\"updated_at\";s:19:\"2026-03-17 11:48:45\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:13;s:4:\"name\";s:7:\"Cameras\";s:4:\"slug\";s:7:\"cameras\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:48:35\";s:10:\"updated_at\";s:19:\"2026-03-17 11:48:45\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:16;s:4:\"name\";s:9:\"Kids wear\";s:4:\"slug\";s:9:\"kids-wear\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:50:15\";s:10:\"updated_at\";s:19:\"2026-03-17 11:50:27\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:16;s:4:\"name\";s:9:\"Kids wear\";s:4:\"slug\";s:9:\"kids-wear\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:50:15\";s:10:\"updated_at\";s:19:\"2026-03-17 11:50:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:19;s:4:\"name\";s:23:\"Electronics Accessories\";s:4:\"slug\";s:23:\"electronics-accessories\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:52:37\";s:10:\"updated_at\";s:19:\"2026-03-17 11:54:56\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:19;s:4:\"name\";s:23:\"Electronics Accessories\";s:4:\"slug\";s:23:\"electronics-accessories\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:52:37\";s:10:\"updated_at\";s:19:\"2026-03-17 11:54:56\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:22;s:4:\"name\";s:11:\"Smartphones\";s:4:\"slug\";s:11:\"smartphones\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:22;s:4:\"name\";s:11:\"Smartphones\";s:4:\"slug\";s:11:\"smartphones\";s:18:\"parent_category_id\";i:1;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:2;s:4:\"name\";s:17:\"Fashion & Apparel\";s:4:\"slug\";s:15:\"fashion-apparel\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:31:08\";s:10:\"updated_at\";s:19:\"2026-03-17 11:31:08\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:2;s:4:\"name\";s:17:\"Fashion & Apparel\";s:4:\"slug\";s:15:\"fashion-apparel\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:31:08\";s:10:\"updated_at\";s:19:\"2026-03-17 11:31:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:14;s:4:\"name\";s:16:\"Men’s clothing\";s:4:\"slug\";s:13:\"mens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:23\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:23\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:14;s:4:\"name\";s:16:\"Men’s clothing\";s:4:\"slug\";s:13:\"mens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:23\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:15;s:4:\"name\";s:18:\"Women’s clothing\";s:4:\"slug\";s:15:\"womens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:49\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:49\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:15;s:4:\"name\";s:18:\"Women’s clothing\";s:4:\"slug\";s:15:\"womens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:49\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:49\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:17;s:4:\"name\";s:8:\"Footwear\";s:4:\"slug\";s:8:\"footwear\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:51:10\";s:10:\"updated_at\";s:19:\"2026-03-17 11:51:10\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:17;s:4:\"name\";s:8:\"Footwear\";s:4:\"slug\";s:8:\"footwear\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:51:10\";s:10:\"updated_at\";s:19:\"2026-03-17 11:51:10\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:18;s:4:\"name\";s:19:\"Fashion Accessories\";s:4:\"slug\";s:19:\"fashion-accessories\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:52:10\";s:10:\"updated_at\";s:19:\"2026-03-17 11:52:10\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:18;s:4:\"name\";s:19:\"Fashion Accessories\";s:4:\"slug\";s:19:\"fashion-accessories\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:52:10\";s:10:\"updated_at\";s:19:\"2026-03-17 11:52:10\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:14:\"Home & Kitchen\";s:4:\"slug\";s:12:\"home-kitchen\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:31:27\";s:10:\"updated_at\";s:19:\"2026-03-17 11:31:27\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:14:\"Home & Kitchen\";s:4:\"slug\";s:12:\"home-kitchen\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:31:27\";s:10:\"updated_at\";s:19:\"2026-03-17 11:31:27\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:4;s:4:\"name\";s:22:\"Beauty & Personal Care\";s:4:\"slug\";s:20:\"beauty-personal-care\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:33:02\";s:10:\"updated_at\";s:19:\"2026-03-17 11:33:02\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:4;s:4:\"name\";s:22:\"Beauty & Personal Care\";s:4:\"slug\";s:20:\"beauty-personal-care\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:33:02\";s:10:\"updated_at\";s:19:\"2026-03-17 11:33:02\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:5;s:4:\"name\";s:18:\"Books & Stationery\";s:4:\"slug\";s:16:\"books-stationery\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:34:08\";s:10:\"updated_at\";s:19:\"2026-03-17 11:34:08\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:5;s:4:\"name\";s:18:\"Books & Stationery\";s:4:\"slug\";s:16:\"books-stationery\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:34:08\";s:10:\"updated_at\";s:19:\"2026-03-17 11:34:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:6;s:4:\"name\";s:23:\"Computers & Accessories\";s:4:\"slug\";s:21:\"computers-accessories\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:35:18\";s:10:\"updated_at\";s:19:\"2026-03-17 11:35:18\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:6;s:4:\"name\";s:23:\"Computers & Accessories\";s:4:\"slug\";s:21:\"computers-accessories\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:35:18\";s:10:\"updated_at\";s:19:\"2026-03-17 11:35:18\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:7;s:4:\"name\";s:17:\"Health & Wellness\";s:4:\"slug\";s:15:\"health-wellness\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:36:56\";s:10:\"updated_at\";s:19:\"2026-03-17 11:36:56\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:7;s:4:\"name\";s:17:\"Health & Wellness\";s:4:\"slug\";s:15:\"health-wellness\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:36:56\";s:10:\"updated_at\";s:19:\"2026-03-17 11:36:56\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:16:\"Sports & Fitness\";s:4:\"slug\";s:14:\"sports-fitness\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:37:55\";s:10:\"updated_at\";s:19:\"2026-03-17 11:37:55\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:8;s:4:\"name\";s:16:\"Sports & Fitness\";s:4:\"slug\";s:14:\"sports-fitness\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:37:55\";s:10:\"updated_at\";s:19:\"2026-03-17 11:37:55\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:9;s:4:\"name\";s:20:\"Toys & Baby Products\";s:4:\"slug\";s:18:\"toys-baby-products\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:38:20\";s:10:\"updated_at\";s:19:\"2026-03-17 11:38:20\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:9;s:4:\"name\";s:20:\"Toys & Baby Products\";s:4:\"slug\";s:18:\"toys-baby-products\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:38:20\";s:10:\"updated_at\";s:19:\"2026-03-17 11:38:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:9;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:20;s:4:\"name\";s:8:\"Clothing\";s:4:\"slug\";s:8:\"clothing\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:20;s:4:\"name\";s:8:\"Clothing\";s:4:\"slug\";s:8:\"clothing\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:23;s:4:\"name\";s:5:\"Shoes\";s:4:\"slug\";s:5:\"shoes\";s:18:\"parent_category_id\";i:20;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:23;s:4:\"name\";s:5:\"Shoes\";s:4:\"slug\";s:5:\"shoes\";s:18:\"parent_category_id\";i:20;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:10;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:21;s:4:\"name\";s:13:\"Home & Garden\";s:4:\"slug\";s:11:\"home-garden\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:21;s:4:\"name\";s:13:\"Home & Garden\";s:4:\"slug\";s:11:\"home-garden\";s:18:\"parent_category_id\";N;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-31 12:43:11\";s:10:\"updated_at\";s:19:\"2026-04-01 10:53:15\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:8:\"children\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:16:\"featuredProducts\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:18:\"App\\Models\\Product\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"products\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:24:{s:2:\"id\";i:4;s:4:\"name\";s:22:\"Dimension Test Product\";s:4:\"slug\";s:22:\"dimension-test-product\";s:11:\"description\";s:62:\"<p>This is a test description for dimensions verification.</p>\";s:10:\"base_price\";s:7:\"1000.00\";s:13:\"discount_type\";N;s:14:\"discount_value\";N;s:9:\"vendor_id\";i:1;s:8:\"brand_id\";i:1;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:10;s:10:\"created_at\";s:19:\"2026-03-31 11:56:33\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";s:10:\"hsn_sac_id\";N;s:6:\"uom_id\";N;s:12:\"tax_group_id\";N;s:16:\"is_free_shipping\";i:0;s:15:\"shipping_charge\";s:5:\"50.00\";s:24:\"multiply_shipping_by_qty\";i:0;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;}s:11:\"\0*\0original\";a:24:{s:2:\"id\";i:4;s:4:\"name\";s:22:\"Dimension Test Product\";s:4:\"slug\";s:22:\"dimension-test-product\";s:11:\"description\";s:62:\"<p>This is a test description for dimensions verification.</p>\";s:10:\"base_price\";s:7:\"1000.00\";s:13:\"discount_type\";N;s:14:\"discount_value\";N;s:9:\"vendor_id\";i:1;s:8:\"brand_id\";i:1;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:10;s:10:\"created_at\";s:19:\"2026-03-31 11:56:33\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";s:10:\"hsn_sac_id\";N;s:6:\"uom_id\";N;s:12:\"tax_group_id\";N;s:16:\"is_free_shipping\";i:0;s:15:\"shipping_charge\";s:5:\"50.00\";s:24:\"multiply_shipping_by_qty\";i:0;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:5:\"brand\";O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:7:\"General\";s:8:\"logo_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:16:07\";s:10:\"updated_at\";s:19:\"2026-03-17 13:16:07\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:7:\"General\";s:8:\"logo_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:16:07\";s:10:\"updated_at\";s:19:\"2026-03-17 13:16:07\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:8:\"logo_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:10:\"categories\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:14;s:4:\"name\";s:16:\"Men’s clothing\";s:4:\"slug\";s:13:\"mens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:23\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:14;s:4:\"name\";s:16:\"Men’s clothing\";s:4:\"slug\";s:13:\"mens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:23\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:23\";s:16:\"pivot_product_id\";i:4;s:17:\"pivot_category_id\";i:14;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:5:\"pivot\";O:44:\"Illuminate\\Database\\Eloquent\\Relations\\Pivot\":37:{s:13:\"\0*\0connection\";N;s:8:\"\0*\0table\";s:18:\"product_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:0;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:10:\"product_id\";i:4;s:11:\"category_id\";i:14;}s:11:\"\0*\0original\";a:2:{s:10:\"product_id\";i:4;s:11:\"category_id\";i:14;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}s:11:\"pivotParent\";O:18:\"App\\Models\\Product\":33:{s:13:\"\0*\0connection\";N;s:8:\"\0*\0table\";s:8:\"products\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:0;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:0:{}s:11:\"\0*\0original\";a:0:{}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:21:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:11:\"description\";i:3;s:10:\"base_price\";i:4;s:9:\"vendor_id\";i:5;s:8:\"brand_id\";i:6;s:6:\"status\";i:7;s:13:\"discount_type\";i:8;s:14:\"discount_value\";i:9;s:10:\"hsn_sac_id\";i:10;s:6:\"uom_id\";i:11;s:12:\"tax_group_id\";i:12;s:16:\"is_free_shipping\";i:13;s:15:\"shipping_charge\";i:14;s:24:\"multiply_shipping_by_qty\";i:15;s:6:\"length\";i:16;s:7:\"breadth\";i:17;s:6:\"height\";i:18;s:6:\"weight\";i:19;s:13:\"is_returnable\";i:20;s:18:\"return_window_days\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:12:\"pivotRelated\";O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";N;s:8:\"\0*\0table\";N;s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:0;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:0:{}s:11:\"\0*\0original\";a:0:{}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:13:\"\0*\0foreignKey\";s:10:\"product_id\";s:13:\"\0*\0relatedKey\";s:11:\"category_id\";}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:8:\"variants\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:9;s:10:\"product_id\";i:4;s:3:\"sku\";s:6:\"V1-SKU\";s:5:\"price\";s:7:\"1200.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";s:5:\"15.00\";s:7:\"breadth\";s:4:\"8.00\";s:6:\"height\";s:4:\"4.00\";s:6:\"weight\";s:4:\"2.00\";s:10:\"created_at\";s:19:\"2026-03-31 11:56:33\";s:10:\"updated_at\";s:19:\"2026-03-31 11:56:33\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:9;s:10:\"product_id\";i:4;s:3:\"sku\";s:6:\"V1-SKU\";s:5:\"price\";s:7:\"1200.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";s:5:\"15.00\";s:7:\"breadth\";s:4:\"8.00\";s:6:\"height\";s:4:\"4.00\";s:6:\"weight\";s:4:\"2.00\";s:10:\"created_at\";s:19:\"2026-03-31 11:56:33\";s:10:\"updated_at\";s:19:\"2026-03-31 11:56:33\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:10;s:10:\"product_id\";i:4;s:3:\"sku\";s:6:\"V2-SKU\";s:5:\"price\";s:7:\"1500.00\";s:14:\"stock_quantity\";i:5;s:6:\"length\";s:5:\"25.00\";s:7:\"breadth\";s:5:\"12.00\";s:6:\"height\";s:4:\"6.00\";s:6:\"weight\";s:4:\"3.50\";s:10:\"created_at\";s:19:\"2026-03-31 11:56:33\";s:10:\"updated_at\";s:19:\"2026-03-31 11:56:33\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:10;s:10:\"product_id\";i:4;s:3:\"sku\";s:6:\"V2-SKU\";s:5:\"price\";s:7:\"1500.00\";s:14:\"stock_quantity\";i:5;s:6:\"length\";s:5:\"25.00\";s:7:\"breadth\";s:5:\"12.00\";s:6:\"height\";s:4:\"6.00\";s:6:\"weight\";s:4:\"3.50\";s:10:\"created_at\";s:19:\"2026-03-31 11:56:33\";s:10:\"updated_at\";s:19:\"2026-03-31 11:56:33\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:9:\"galleries\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:6:{i:0;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:23;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/4/sqA9I8W3m3dzUwJ0Y8xu.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:23;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/4/sqA9I8W3m3dzUwJ0Y8xu.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:24;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/4/Kb8molx3SJ41ll9hdg5V.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:24;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/4/Kb8molx3SJ41ll9hdg5V.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:25;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/4/Jm5lSxyF8Lpvwzci9YAj.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:25;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/4/Jm5lSxyF8Lpvwzci9YAj.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:26;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:10;s:9:\"image_url\";s:43:\"uploads/products/4/XgrhZ2V7YzN1MNCrFZ9D.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:26;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:10;s:9:\"image_url\";s:43:\"uploads/products/4/XgrhZ2V7YzN1MNCrFZ9D.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:27;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:10;s:9:\"image_url\";s:43:\"uploads/products/4/YWrRopauZ2yW8xTN42TG.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:27;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:10;s:9:\"image_url\";s:43:\"uploads/products/4/YWrRopauZ2yW8xTN42TG.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:28;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:10;s:9:\"image_url\";s:43:\"uploads/products/4/OPnNvHe9Tiu6SQtQDqB7.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:28;s:10:\"product_id\";i:4;s:18:\"attribute_value_id\";i:10;s:9:\"image_url\";s:43:\"uploads/products/4/OPnNvHe9Tiu6SQtQDqB7.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-04-20 08:04:16\";s:10:\"updated_at\";s:19:\"2026-04-20 08:05:08\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:21:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:11:\"description\";i:3;s:10:\"base_price\";i:4;s:9:\"vendor_id\";i:5;s:8:\"brand_id\";i:6;s:6:\"status\";i:7;s:13:\"discount_type\";i:8;s:14:\"discount_value\";i:9;s:10:\"hsn_sac_id\";i:10;s:6:\"uom_id\";i:11;s:12:\"tax_group_id\";i:12;s:16:\"is_free_shipping\";i:13;s:15:\"shipping_charge\";i:14;s:24:\"multiply_shipping_by_qty\";i:15;s:6:\"length\";i:16;s:7:\"breadth\";i:17;s:6:\"height\";i:18;s:6:\"weight\";i:19;s:13:\"is_returnable\";i:20;s:18:\"return_window_days\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:18:\"App\\Models\\Product\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"products\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:24:{s:2:\"id\";i:3;s:4:\"name\";s:46:\"Men Coffee Brown Solid Two Fold Leather Wallet\";s:4:\"slug\";s:46:\"men-coffee-brown-solid-two-fold-leather-wallet\";s:11:\"description\";s:480:\"<h4><strong>Product Details</strong></h4><p>Coffee Brown solid two fold wallet<br>2 main compartments, 2 slip pockets and non-detachable flap<br>5 card holders,&nbsp; 1 id card holder<br>Warranty: 6 months<br>Warranty provided by brand/manufacturer<br>Comes with a signature&nbsp;Allen Solly box</p><h4><strong>Size &amp; Fit</strong></h4><p>Height: 11 cm<br>Width: 2 cm</p><h4><strong>Material &amp; Care</strong></h4><p>Leather<br>Wipe with a clean, dry cloth to remove dust</p>\";s:10:\"base_price\";s:6:\"649.00\";s:13:\"discount_type\";N;s:14:\"discount_value\";N;s:9:\"vendor_id\";i:10;s:8:\"brand_id\";i:2;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:10;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-04-13 11:59:44\";s:10:\"hsn_sac_id\";N;s:6:\"uom_id\";N;s:12:\"tax_group_id\";N;s:16:\"is_free_shipping\";i:0;s:15:\"shipping_charge\";s:4:\"0.00\";s:24:\"multiply_shipping_by_qty\";i:0;s:6:\"length\";s:4:\"5.00\";s:7:\"breadth\";s:4:\"5.00\";s:6:\"height\";s:4:\"2.00\";s:6:\"weight\";s:4:\"0.90\";}s:11:\"\0*\0original\";a:24:{s:2:\"id\";i:3;s:4:\"name\";s:46:\"Men Coffee Brown Solid Two Fold Leather Wallet\";s:4:\"slug\";s:46:\"men-coffee-brown-solid-two-fold-leather-wallet\";s:11:\"description\";s:480:\"<h4><strong>Product Details</strong></h4><p>Coffee Brown solid two fold wallet<br>2 main compartments, 2 slip pockets and non-detachable flap<br>5 card holders,&nbsp; 1 id card holder<br>Warranty: 6 months<br>Warranty provided by brand/manufacturer<br>Comes with a signature&nbsp;Allen Solly box</p><h4><strong>Size &amp; Fit</strong></h4><p>Height: 11 cm<br>Width: 2 cm</p><h4><strong>Material &amp; Care</strong></h4><p>Leather<br>Wipe with a clean, dry cloth to remove dust</p>\";s:10:\"base_price\";s:6:\"649.00\";s:13:\"discount_type\";N;s:14:\"discount_value\";N;s:9:\"vendor_id\";i:10;s:8:\"brand_id\";i:2;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:10;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-04-13 11:59:44\";s:10:\"hsn_sac_id\";N;s:6:\"uom_id\";N;s:12:\"tax_group_id\";N;s:16:\"is_free_shipping\";i:0;s:15:\"shipping_charge\";s:4:\"0.00\";s:24:\"multiply_shipping_by_qty\";i:0;s:6:\"length\";s:4:\"5.00\";s:7:\"breadth\";s:4:\"5.00\";s:6:\"height\";s:4:\"2.00\";s:6:\"weight\";s:4:\"0.90\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:5:\"brand\";O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:2;s:4:\"name\";s:11:\"Allen Solly\";s:8:\"logo_url\";N;s:10:\"created_at\";s:19:\"2026-03-25 05:01:58\";s:10:\"updated_at\";s:19:\"2026-03-25 05:01:58\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:2;s:4:\"name\";s:11:\"Allen Solly\";s:8:\"logo_url\";N;s:10:\"created_at\";s:19:\"2026-03-25 05:01:58\";s:10:\"updated_at\";s:19:\"2026-03-25 05:01:58\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:8:\"logo_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}s:10:\"categories\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:18;s:4:\"name\";s:19:\"Fashion Accessories\";s:4:\"slug\";s:19:\"fashion-accessories\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:52:10\";s:10:\"updated_at\";s:19:\"2026-03-17 11:52:10\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:18;s:4:\"name\";s:19:\"Fashion Accessories\";s:4:\"slug\";s:19:\"fashion-accessories\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:52:10\";s:10:\"updated_at\";s:19:\"2026-03-17 11:52:10\";s:16:\"pivot_product_id\";i:3;s:17:\"pivot_category_id\";i:18;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:5:\"pivot\";O:44:\"Illuminate\\Database\\Eloquent\\Relations\\Pivot\":37:{s:13:\"\0*\0connection\";N;s:8:\"\0*\0table\";s:18:\"product_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:0;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:10:\"product_id\";i:3;s:11:\"category_id\";i:18;}s:11:\"\0*\0original\";a:2:{s:10:\"product_id\";i:3;s:11:\"category_id\";i:18;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}s:11:\"pivotParent\";r:1460;s:12:\"pivotRelated\";r:1516;s:13:\"\0*\0foreignKey\";s:10:\"product_id\";s:13:\"\0*\0relatedKey\";s:11:\"category_id\";}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:8:\"variants\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:8;s:10:\"product_id\";i:3;s:3:\"sku\";s:13:\"AS-WALLET-001\";s:5:\"price\";s:6:\"649.00\";s:14:\"stock_quantity\";i:50;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:8;s:10:\"product_id\";i:3;s:3:\"sku\";s:13:\"AS-WALLET-001\";s:5:\"price\";s:6:\"649.00\";s:14:\"stock_quantity\";i:50;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:9:\"galleries\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:20;s:10:\"product_id\";i:3;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/3/dlSd3Lln9KdbspQZXZJv.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:20;s:10:\"product_id\";i:3;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/3/dlSd3Lln9KdbspQZXZJv.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:21;s:10:\"product_id\";i:3;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/3/a6PxdjbNSmK3Lmv4OBEI.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:21;s:10:\"product_id\";i:3;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/3/a6PxdjbNSmK3Lmv4OBEI.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:22;s:10:\"product_id\";i:3;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/3/bjgcHGrStT6xHpjzSn6L.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:22;s:10:\"product_id\";i:3;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/3/bjgcHGrStT6xHpjzSn6L.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-25 05:10:30\";s:10:\"updated_at\";s:19:\"2026-03-25 05:10:30\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:21:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:11:\"description\";i:3;s:10:\"base_price\";i:4;s:9:\"vendor_id\";i:5;s:8:\"brand_id\";i:6;s:6:\"status\";i:7;s:13:\"discount_type\";i:8;s:14:\"discount_value\";i:9;s:10:\"hsn_sac_id\";i:10;s:6:\"uom_id\";i:11;s:12:\"tax_group_id\";i:12;s:16:\"is_free_shipping\";i:13;s:15:\"shipping_charge\";i:14;s:24:\"multiply_shipping_by_qty\";i:15;s:6:\"length\";i:16;s:7:\"breadth\";i:17;s:6:\"height\";i:18;s:6:\"weight\";i:19;s:13:\"is_returnable\";i:20;s:18:\"return_window_days\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:18:\"App\\Models\\Product\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"products\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:24:{s:2:\"id\";i:2;s:4:\"name\";s:37:\"Floral Yoke Printed Mirror Work Kurta\";s:4:\"slug\";s:37:\"floral-yoke-printed-mirror-work-kurta\";s:11:\"description\";s:549:\"<h4><strong>Product Details</strong></h4><p>&nbsp;</p><ul><li>Colour: yellow and beige</li><li>Ethnic motifs embroidered</li><li>Round neck</li><li>Three-quarter, regular sleeves</li><li>Straight shape with regular style</li><li>Thread work detail</li><li>Calf length with straight hem</li><li>Machine weave regular viscose rayon</li></ul><p>&nbsp;</p><h4><strong>Size &amp; Fit</strong></h4><p><br>Size worn by the model: M<br>Chest: 30\"<br>Height: 5\'6\"<br>&nbsp;</p><h4><strong>Material &amp; Care</strong></h4><p>Viscose Rayon<br>Machine Wash</p>\";s:10:\"base_price\";s:6:\"499.00\";s:13:\"discount_type\";s:7:\"percent\";s:14:\"discount_value\";s:5:\"10.00\";s:9:\"vendor_id\";i:10;s:8:\"brand_id\";i:1;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:10;s:10:\"created_at\";s:19:\"2026-03-24 07:39:40\";s:10:\"updated_at\";s:19:\"2026-04-16 12:26:21\";s:10:\"hsn_sac_id\";i:1;s:6:\"uom_id\";i:28;s:12:\"tax_group_id\";i:2;s:16:\"is_free_shipping\";i:0;s:15:\"shipping_charge\";s:5:\"50.00\";s:24:\"multiply_shipping_by_qty\";i:1;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;}s:11:\"\0*\0original\";a:24:{s:2:\"id\";i:2;s:4:\"name\";s:37:\"Floral Yoke Printed Mirror Work Kurta\";s:4:\"slug\";s:37:\"floral-yoke-printed-mirror-work-kurta\";s:11:\"description\";s:549:\"<h4><strong>Product Details</strong></h4><p>&nbsp;</p><ul><li>Colour: yellow and beige</li><li>Ethnic motifs embroidered</li><li>Round neck</li><li>Three-quarter, regular sleeves</li><li>Straight shape with regular style</li><li>Thread work detail</li><li>Calf length with straight hem</li><li>Machine weave regular viscose rayon</li></ul><p>&nbsp;</p><h4><strong>Size &amp; Fit</strong></h4><p><br>Size worn by the model: M<br>Chest: 30\"<br>Height: 5\'6\"<br>&nbsp;</p><h4><strong>Material &amp; Care</strong></h4><p>Viscose Rayon<br>Machine Wash</p>\";s:10:\"base_price\";s:6:\"499.00\";s:13:\"discount_type\";s:7:\"percent\";s:14:\"discount_value\";s:5:\"10.00\";s:9:\"vendor_id\";i:10;s:8:\"brand_id\";i:1;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:10;s:10:\"created_at\";s:19:\"2026-03-24 07:39:40\";s:10:\"updated_at\";s:19:\"2026-04-16 12:26:21\";s:10:\"hsn_sac_id\";i:1;s:6:\"uom_id\";i:28;s:12:\"tax_group_id\";i:2;s:16:\"is_free_shipping\";i:0;s:15:\"shipping_charge\";s:5:\"50.00\";s:24:\"multiply_shipping_by_qty\";i:1;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:5:\"brand\";r:1332;s:10:\"categories\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:15;s:4:\"name\";s:18:\"Women’s clothing\";s:4:\"slug\";s:15:\"womens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:49\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:49\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:15;s:4:\"name\";s:18:\"Women’s clothing\";s:4:\"slug\";s:15:\"womens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:49\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:49\";s:16:\"pivot_product_id\";i:2;s:17:\"pivot_category_id\";i:15;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:5:\"pivot\";O:44:\"Illuminate\\Database\\Eloquent\\Relations\\Pivot\":37:{s:13:\"\0*\0connection\";N;s:8:\"\0*\0table\";s:18:\"product_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:0;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:10:\"product_id\";i:2;s:11:\"category_id\";i:15;}s:11:\"\0*\0original\";a:2:{s:10:\"product_id\";i:2;s:11:\"category_id\";i:15;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}s:11:\"pivotParent\";r:1460;s:12:\"pivotRelated\";r:1516;s:13:\"\0*\0foreignKey\";s:10:\"product_id\";s:13:\"\0*\0relatedKey\";s:11:\"category_id\";}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:8:\"variants\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:4;s:10:\"product_id\";i:2;s:3:\"sku\";s:13:\"KURTA-BLACK-S\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:39:40\";s:10:\"updated_at\";s:19:\"2026-03-24 07:39:40\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:4;s:10:\"product_id\";i:2;s:3:\"sku\";s:13:\"KURTA-BLACK-S\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:39:40\";s:10:\"updated_at\";s:19:\"2026-03-24 07:39:40\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:5;s:10:\"product_id\";i:2;s:3:\"sku\";s:13:\"KURTA-BLACK-M\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:5;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:39:40\";s:10:\"updated_at\";s:19:\"2026-03-24 07:39:40\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:5;s:10:\"product_id\";i:2;s:3:\"sku\";s:13:\"KURTA-BLACK-M\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:5;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:39:40\";s:10:\"updated_at\";s:19:\"2026-03-24 07:39:40\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:6;s:10:\"product_id\";i:2;s:3:\"sku\";s:14:\"KURTA-YELLOW-S\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:5;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:42:56\";s:10:\"updated_at\";s:19:\"2026-03-24 07:42:56\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:6;s:10:\"product_id\";i:2;s:3:\"sku\";s:14:\"KURTA-YELLOW-S\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:5;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:42:56\";s:10:\"updated_at\";s:19:\"2026-03-24 07:42:56\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:7;s:10:\"product_id\";i:2;s:3:\"sku\";s:14:\"KURTA-YELLOW-M\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:20;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:42:56\";s:10:\"updated_at\";s:19:\"2026-03-24 07:42:56\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:7;s:10:\"product_id\";i:2;s:3:\"sku\";s:14:\"KURTA-YELLOW-M\";s:5:\"price\";s:6:\"499.00\";s:14:\"stock_quantity\";i:20;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-24 07:42:56\";s:10:\"updated_at\";s:19:\"2026-03-24 07:42:56\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:9:\"galleries\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:6:{i:0;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:14;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/2/abKXWCduMMJKWlQrDRVJ.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:14;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/2/abKXWCduMMJKWlQrDRVJ.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:15;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/2/kXICSmYgOZEmRF1XaBIG.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:15;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/2/kXICSmYgOZEmRF1XaBIG.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:16;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/2/gNk0ObIZE1rwlmUAwhne.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:16;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:11;s:9:\"image_url\";s:43:\"uploads/products/2/gNk0ObIZE1rwlmUAwhne.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:17;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:13;s:9:\"image_url\";s:43:\"uploads/products/2/qsbyctlJl2n3WZ9RQrQV.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:17;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:13;s:9:\"image_url\";s:43:\"uploads/products/2/qsbyctlJl2n3WZ9RQrQV.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:18;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:13;s:9:\"image_url\";s:43:\"uploads/products/2/TW6cFeS7FNczYmwBdX0U.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:18;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:13;s:9:\"image_url\";s:43:\"uploads/products/2/TW6cFeS7FNczYmwBdX0U.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:19;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:13;s:9:\"image_url\";s:43:\"uploads/products/2/Q3s8wyhFvWHHCsJp7LZ6.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:19;s:10:\"product_id\";i:2;s:18:\"attribute_value_id\";i:13;s:9:\"image_url\";s:43:\"uploads/products/2/Q3s8wyhFvWHHCsJp7LZ6.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-24 10:02:14\";s:10:\"updated_at\";s:19:\"2026-03-24 10:05:46\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:21:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:11:\"description\";i:3;s:10:\"base_price\";i:4;s:9:\"vendor_id\";i:5;s:8:\"brand_id\";i:6;s:6:\"status\";i:7;s:13:\"discount_type\";i:8;s:14:\"discount_value\";i:9;s:10:\"hsn_sac_id\";i:10;s:6:\"uom_id\";i:11;s:12:\"tax_group_id\";i:12;s:16:\"is_free_shipping\";i:13;s:15:\"shipping_charge\";i:14;s:24:\"multiply_shipping_by_qty\";i:15;s:6:\"length\";i:16;s:7:\"breadth\";i:17;s:6:\"height\";i:18;s:6:\"weight\";i:19;s:13:\"is_returnable\";i:20;s:18:\"return_window_days\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:18:\"App\\Models\\Product\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"products\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:24:{s:2:\"id\";i:1;s:4:\"name\";s:36:\"Men Solid Henley Neck Cotton T-shirt\";s:4:\"slug\";s:36:\"men-solid-henley-neck-cotton-t-shirt\";s:11:\"description\";s:287:\"<p>White t-shirt for men<br>Self design<br>Regular length<br>V-neck<br>Long sleeves<br>Knitted<br>Zip closure</p><h4><strong>Size &amp; Fit</strong></h4><p>Regular Fit<br>The model (height 6\') is wearing a size M</p><h4><strong>Material &amp; Care</strong></h4><p>Cotton<br>Hand Wash</p>\";s:10:\"base_price\";s:6:\"999.00\";s:13:\"discount_type\";N;s:14:\"discount_value\";N;s:9:\"vendor_id\";i:1;s:8:\"brand_id\";i:1;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"hsn_sac_id\";N;s:6:\"uom_id\";N;s:12:\"tax_group_id\";N;s:16:\"is_free_shipping\";i:1;s:15:\"shipping_charge\";N;s:24:\"multiply_shipping_by_qty\";i:0;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;}s:11:\"\0*\0original\";a:24:{s:2:\"id\";i:1;s:4:\"name\";s:36:\"Men Solid Henley Neck Cotton T-shirt\";s:4:\"slug\";s:36:\"men-solid-henley-neck-cotton-t-shirt\";s:11:\"description\";s:287:\"<p>White t-shirt for men<br>Self design<br>Regular length<br>V-neck<br>Long sleeves<br>Knitted<br>Zip closure</p><h4><strong>Size &amp; Fit</strong></h4><p>Regular Fit<br>The model (height 6\') is wearing a size M</p><h4><strong>Material &amp; Care</strong></h4><p>Cotton<br>Hand Wash</p>\";s:10:\"base_price\";s:6:\"999.00\";s:13:\"discount_type\";N;s:14:\"discount_value\";N;s:9:\"vendor_id\";i:1;s:8:\"brand_id\";i:1;s:6:\"status\";s:6:\"active\";s:13:\"is_returnable\";i:1;s:18:\"return_window_days\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"hsn_sac_id\";N;s:6:\"uom_id\";N;s:12:\"tax_group_id\";N;s:16:\"is_free_shipping\";i:1;s:15:\"shipping_charge\";N;s:24:\"multiply_shipping_by_qty\";i:0;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:4:{s:5:\"brand\";r:1332;s:10:\"categories\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:14;s:4:\"name\";s:16:\"Men’s clothing\";s:4:\"slug\";s:13:\"mens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:23\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:23\";}s:11:\"\0*\0original\";a:9:{s:2:\"id\";i:14;s:4:\"name\";s:16:\"Men’s clothing\";s:4:\"slug\";s:13:\"mens-clothing\";s:18:\"parent_category_id\";i:2;s:9:\"image_url\";N;s:10:\"created_at\";s:19:\"2026-03-17 11:49:23\";s:10:\"updated_at\";s:19:\"2026-03-17 11:49:23\";s:16:\"pivot_product_id\";i:1;s:17:\"pivot_category_id\";i:14;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:1:{s:5:\"pivot\";O:44:\"Illuminate\\Database\\Eloquent\\Relations\\Pivot\":37:{s:13:\"\0*\0connection\";N;s:8:\"\0*\0table\";s:18:\"product_categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:0;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:2:{s:10:\"product_id\";i:1;s:11:\"category_id\";i:14;}s:11:\"\0*\0original\";a:2:{s:10:\"product_id\";i:1;s:11:\"category_id\";i:14;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:0;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}s:11:\"pivotParent\";r:1460;s:12:\"pivotRelated\";r:1516;s:13:\"\0*\0foreignKey\";s:10:\"product_id\";s:13:\"\0*\0relatedKey\";s:11:\"category_id\";}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:18:\"parent_category_id\";i:3;s:9:\"image_url\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:8:\"variants\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:1;s:10:\"product_id\";i:1;s:3:\"sku\";s:15:\"TShirt-Maroon-S\";s:5:\"price\";s:6:\"999.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:1;s:10:\"product_id\";i:1;s:3:\"sku\";s:15:\"TShirt-Maroon-S\";s:5:\"price\";s:6:\"999.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:2;s:10:\"product_id\";i:1;s:3:\"sku\";s:15:\"TShirt-Maroon-M\";s:5:\"price\";s:6:\"999.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:2;s:10:\"product_id\";i:1;s:3:\"sku\";s:15:\"TShirt-Maroon-M\";s:5:\"price\";s:6:\"999.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\ProductVariant\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:16:\"product_variants\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:3;s:10:\"product_id\";i:1;s:3:\"sku\";s:14:\"TShirt-Geen-XL\";s:5:\"price\";s:6:\"999.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:3;s:10:\"product_id\";i:1;s:3:\"sku\";s:14:\"TShirt-Geen-XL\";s:5:\"price\";s:6:\"999.00\";s:14:\"stock_quantity\";i:10;s:6:\"length\";N;s:7:\"breadth\";N;s:6:\"height\";N;s:6:\"weight\";N;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:8:{i:0;s:10:\"product_id\";i:1;s:3:\"sku\";i:2;s:5:\"price\";i:3;s:14:\"stock_quantity\";i:4;s:6:\"length\";i:5;s:7:\"breadth\";i:6;s:6:\"height\";i:7;s:6:\"weight\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:9:\"galleries\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:1;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/Xo4g8k8XsETg8nSwpGbs.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:1;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/Xo4g8k8XsETg8nSwpGbs.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:2;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/jtfjNEDWRWhUPzHMSXgQ.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:2;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/jtfjNEDWRWhUPzHMSXgQ.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:3;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/ccF7PsLFTooIDb2JdNZu.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:3;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/ccF7PsLFTooIDb2JdNZu.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:25:\"App\\Models\\ProductGallery\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:17:\"product_galleries\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:4;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/tMGjq7x4ufhFTl0BxK29.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:4;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";N;s:9:\"image_url\";s:43:\"uploads/products/1/tMGjq7x4ufhFTl0BxK29.jpg\";s:8:\"alt_text\";N;s:10:\"sort_order\";i:0;s:10:\"created_at\";s:19:\"2026-03-17 13:19:20\";s:10:\"updated_at\";s:19:\"2026-03-17 13:19:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:5:{i:0;s:10:\"product_id\";i:1;s:18:\"attribute_value_id\";i:2;s:9:\"image_url\";i:3;s:8:\"alt_text\";i:4;s:10:\"sort_order\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:21:{i:0;s:4:\"name\";i:1;s:4:\"slug\";i:2;s:11:\"description\";i:3;s:10:\"base_price\";i:4;s:9:\"vendor_id\";i:5;s:8:\"brand_id\";i:6;s:6:\"status\";i:7;s:13:\"discount_type\";i:8;s:14:\"discount_value\";i:9;s:10:\"hsn_sac_id\";i:10;s:6:\"uom_id\";i:11;s:12:\"tax_group_id\";i:12;s:16:\"is_free_shipping\";i:13;s:15:\"shipping_charge\";i:14;s:24:\"multiply_shipping_by_qty\";i:15;s:6:\"length\";i:16;s:7:\"breadth\";i:17;s:6:\"height\";i:18;s:6:\"weight\";i:19;s:13:\"is_returnable\";i:20;s:18:\"return_window_days\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:7:\"banners\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{s:3:\"top\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:11:{i:0;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:1;s:5:\"title\";s:28:\"The Next Generation of Tech.\";s:8:\"subtitle\";s:88:\"Experience the perfect blend of performance and design with our latest flagship devices.\";s:8:\"cta_text\";s:16:\"Shop Collections\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";s:50:\"media/FcTv5ifCtWTUHgu7zhTZJMeYcK1apyy1vRCrvhn6.jpg\";s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:0;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:04:20\";s:10:\"updated_at\";s:19:\"2026-03-30 11:04:20\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:1;s:5:\"title\";s:28:\"The Next Generation of Tech.\";s:8:\"subtitle\";s:88:\"Experience the perfect blend of performance and design with our latest flagship devices.\";s:8:\"cta_text\";s:16:\"Shop Collections\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";s:50:\"media/FcTv5ifCtWTUHgu7zhTZJMeYcK1apyy1vRCrvhn6.jpg\";s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:0;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:04:20\";s:10:\"updated_at\";s:19:\"2026-03-30 11:04:20\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:2;s:5:\"title\";s:19:\"Summer Fashion Sale\";s:8:\"subtitle\";s:96:\"Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.\";s:8:\"cta_text\";s:15:\"Explore Fashion\";s:8:\"cta_link\";s:23:\"/category/mens-clothing\";s:10:\"image_path\";s:50:\"media/6E21sGsYAHMERnSdZWjSo0zwcHVY3zr4Zv69gxU9.jpg\";s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:09:49\";s:10:\"updated_at\";s:19:\"2026-03-30 11:09:49\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:2;s:5:\"title\";s:19:\"Summer Fashion Sale\";s:8:\"subtitle\";s:96:\"Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.\";s:8:\"cta_text\";s:15:\"Explore Fashion\";s:8:\"cta_link\";s:23:\"/category/mens-clothing\";s:10:\"image_path\";s:50:\"media/6E21sGsYAHMERnSdZWjSo0zwcHVY3zr4Zv69gxU9.jpg\";s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:09:49\";s:10:\"updated_at\";s:19:\"2026-03-30 11:09:49\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:4;s:5:\"title\";s:28:\"The Next Generation of Tech.\";s:8:\"subtitle\";s:88:\"Experience the perfect blend of performance and design with our latest flagship devices.\";s:8:\"cta_text\";s:15:\"Shop Collection\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:4;s:5:\"title\";s:28:\"The Next Generation of Tech.\";s:8:\"subtitle\";s:88:\"Experience the perfect blend of performance and design with our latest flagship devices.\";s:8:\"cta_text\";s:15:\"Shop Collection\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:8;s:5:\"title\";s:28:\"The Next Generation of Tech.\";s:8:\"subtitle\";s:88:\"Experience the perfect blend of performance and design with our latest flagship devices.\";s:8:\"cta_text\";s:15:\"Shop Collection\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:8;s:5:\"title\";s:28:\"The Next Generation of Tech.\";s:8:\"subtitle\";s:88:\"Experience the perfect blend of performance and design with our latest flagship devices.\";s:8:\"cta_text\";s:15:\"Shop Collection\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:3;s:5:\"title\";s:22:\"Home & Garden Makeover\";s:8:\"subtitle\";s:84:\"Transform your living space into a sanctuary with our exclusive furniture and decor.\";s:8:\"cta_text\";s:8:\"Shop Now\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";s:50:\"media/GLpGMH6piPUYIlZCf4mqDVqiZsQ8BRzDkf1fZut3.jpg\";s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:2;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:11:26\";s:10:\"updated_at\";s:19:\"2026-03-30 11:11:26\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:3;s:5:\"title\";s:22:\"Home & Garden Makeover\";s:8:\"subtitle\";s:84:\"Transform your living space into a sanctuary with our exclusive furniture and decor.\";s:8:\"cta_text\";s:8:\"Shop Now\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";s:50:\"media/GLpGMH6piPUYIlZCf4mqDVqiZsQ8BRzDkf1fZut3.jpg\";s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:2;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:11:26\";s:10:\"updated_at\";s:19:\"2026-03-30 11:11:26\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:5;s:5:\"title\";s:19:\"Summer Fashion Sale\";s:8:\"subtitle\";s:96:\"Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.\";s:8:\"cta_text\";s:15:\"Explore Fashion\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:2;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:5;s:5:\"title\";s:19:\"Summer Fashion Sale\";s:8:\"subtitle\";s:96:\"Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.\";s:8:\"cta_text\";s:15:\"Explore Fashion\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:2;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:9;s:5:\"title\";s:19:\"Summer Fashion Sale\";s:8:\"subtitle\";s:96:\"Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.\";s:8:\"cta_text\";s:15:\"Explore Fashion\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:2;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:9;s:5:\"title\";s:19:\"Summer Fashion Sale\";s:8:\"subtitle\";s:96:\"Upgrade your wardrobe with our premium selection of light and breathable fabrics. Up to 40% off.\";s:8:\"cta_text\";s:15:\"Explore Fashion\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:2;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:6;s:5:\"title\";s:22:\"Home & Garden Makeover\";s:8:\"subtitle\";s:84:\"Transform your living space into a sanctuary with our exclusive furniture and decor.\";s:8:\"cta_text\";s:9:\"Shop Home\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:3;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:6;s:5:\"title\";s:22:\"Home & Garden Makeover\";s:8:\"subtitle\";s:84:\"Transform your living space into a sanctuary with our exclusive furniture and decor.\";s:8:\"cta_text\";s:9:\"Shop Home\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:3;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:10;s:5:\"title\";s:22:\"Home & Garden Makeover\";s:8:\"subtitle\";s:84:\"Transform your living space into a sanctuary with our exclusive furniture and decor.\";s:8:\"cta_text\";s:9:\"Shop Home\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:3;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:10;s:5:\"title\";s:22:\"Home & Garden Makeover\";s:8:\"subtitle\";s:84:\"Transform your living space into a sanctuary with our exclusive furniture and decor.\";s:8:\"cta_text\";s:9:\"Shop Home\";s:8:\"cta_link\";s:9:\"/products\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:3;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:9;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:12;s:5:\"title\";s:21:\"Exclusive Mobile Deal\";s:8:\"subtitle\";s:46:\"This banner is only visible on mobile devices!\";s:8:\"cta_text\";s:11:\"Grab it Now\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:6:\"mobile\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:4;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:12;s:5:\"title\";s:21:\"Exclusive Mobile Deal\";s:8:\"subtitle\";s:46:\"This banner is only visible on mobile devices!\";s:8:\"cta_text\";s:11:\"Grab it Now\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:6:\"mobile\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:4;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:10;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:13;s:5:\"title\";s:14:\"Desktop Luxury\";s:8:\"subtitle\";s:53:\"Only for our desktop users. Experience the wide view.\";s:8:\"cta_text\";s:7:\"Explore\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:7:\"desktop\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:5;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:13;s:5:\"title\";s:14:\"Desktop Luxury\";s:8:\"subtitle\";s:53:\"Only for our desktop users. Experience the wide view.\";s:8:\"cta_text\";s:7:\"Explore\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:3:\"top\";s:6:\"device\";s:7:\"desktop\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:5;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:6:\"middle\";O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:2:{i:0;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:7;s:5:\"title\";s:18:\"Premium Audio gear\";s:8:\"subtitle\";s:34:\"Elevate your listening experience.\";s:8:\"cta_text\";s:10:\"Shop Audio\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:6:\"middle\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:7;s:5:\"title\";s:18:\"Premium Audio gear\";s:8:\"subtitle\";s:34:\"Elevate your listening experience.\";s:8:\"cta_text\";s:10:\"Shop Audio\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:6:\"middle\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:15:23\";s:10:\"updated_at\";s:19:\"2026-03-30 11:15:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:17:{s:2:\"id\";i:11;s:5:\"title\";s:18:\"Premium Audio gear\";s:8:\"subtitle\";s:34:\"Elevate your listening experience.\";s:8:\"cta_text\";s:10:\"Shop Audio\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:6:\"middle\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:11:\"\0*\0original\";a:17:{s:2:\"id\";i:11;s:5:\"title\";s:18:\"Premium Audio gear\";s:8:\"subtitle\";s:34:\"Elevate your listening experience.\";s:8:\"cta_text\";s:10:\"Shop Audio\";s:8:\"cta_link\";s:1:\"#\";s:10:\"image_path\";N;s:10:\"video_path\";N;s:8:\"position\";s:6:\"middle\";s:6:\"device\";s:3:\"all\";s:9:\"page_type\";s:5:\"index\";s:7:\"page_id\";N;s:10:\"start_date\";N;s:8:\"end_date\";N;s:10:\"sort_order\";i:1;s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 11:28:14\";s:10:\"updated_at\";s:19:\"2026-03-30 11:28:14\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:10:\"start_date\";s:8:\"datetime\";s:8:\"end_date\";s:8:\"datetime\";s:6:\"status\";s:7:\"boolean\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:14:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:8:\"cta_text\";i:3;s:8:\"cta_link\";i:4;s:10:\"image_path\";i:5;s:10:\"video_path\";i:6;s:8:\"position\";i:7;s:6:\"device\";i:8;s:9:\"page_type\";i:9;s:7:\"page_id\";i:10;s:10:\"start_date\";i:11;s:8:\"end_date\";i:12;s:10:\"sort_order\";i:13;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}', 1777093335);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `variant_id`, `quantity`, `created_at`, `updated_at`) VALUES
(9, 5, 8, 2, '2026-03-30 07:36:33', '2026-03-30 07:38:44'),
(12, 8, 8, 1, '2026-03-30 23:42:52', '2026-03-30 23:42:52'),
(13, 9, 4, 2, '2026-03-31 04:38:05', '2026-03-31 05:43:49'),
(14, 10, 8, 1, '2026-03-31 06:13:05', '2026-03-31 06:13:05'),
(20, 17, 8, 1, '2026-04-03 01:02:03', '2026-04-03 01:02:03'),
(21, 18, 8, 1, '2026-04-03 01:02:33', '2026-04-03 01:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_category_id`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', 'electronics', NULL, NULL, '2026-03-17 06:00:06', '2026-03-17 06:00:06'),
(2, 'Fashion & Apparel', 'fashion-apparel', NULL, NULL, '2026-03-17 06:01:08', '2026-03-17 06:01:08'),
(3, 'Home & Kitchen', 'home-kitchen', NULL, NULL, '2026-03-17 06:01:27', '2026-03-17 06:01:27'),
(4, 'Beauty & Personal Care', 'beauty-personal-care', NULL, NULL, '2026-03-17 06:03:02', '2026-03-17 06:03:02'),
(5, 'Books & Stationery', 'books-stationery', NULL, NULL, '2026-03-17 06:04:08', '2026-03-17 06:04:08'),
(6, 'Computers & Accessories', 'computers-accessories', NULL, NULL, '2026-03-17 06:05:18', '2026-03-17 06:05:18'),
(7, 'Health & Wellness', 'health-wellness', NULL, NULL, '2026-03-17 06:06:56', '2026-03-17 06:06:56'),
(8, 'Sports & Fitness', 'sports-fitness', NULL, NULL, '2026-03-17 06:07:55', '2026-03-17 06:07:55'),
(9, 'Toys & Baby Products', 'toys-baby-products', NULL, NULL, '2026-03-17 06:08:20', '2026-03-17 06:08:20'),
(10, 'Mobiles', 'mobiles', 1, NULL, '2026-03-17 06:14:58', '2026-03-17 06:14:58'),
(11, 'Laptops', 'laptops', 1, NULL, '2026-03-17 06:17:45', '2026-03-17 06:17:45'),
(12, 'TVs', 'tvs', 1, NULL, '2026-03-17 06:18:14', '2026-03-17 06:18:14'),
(13, 'Cameras', 'cameras', 1, NULL, '2026-03-17 06:18:35', '2026-03-17 06:18:45'),
(14, 'Men’s clothing', 'mens-clothing', 2, NULL, '2026-03-17 06:19:23', '2026-03-17 06:19:23'),
(15, 'Women’s clothing', 'womens-clothing', 2, NULL, '2026-03-17 06:19:49', '2026-03-17 06:19:49'),
(16, 'Kids wear', 'kids-wear', 1, NULL, '2026-03-17 06:20:15', '2026-03-17 06:20:27'),
(17, 'Footwear', 'footwear', 2, NULL, '2026-03-17 06:21:10', '2026-03-17 06:21:10'),
(18, 'Fashion Accessories', 'fashion-accessories', 2, NULL, '2026-03-17 06:22:10', '2026-03-17 06:22:10'),
(19, 'Electronics Accessories', 'electronics-accessories', 1, NULL, '2026-03-17 06:22:37', '2026-03-17 06:24:56'),
(20, 'Clothing', 'clothing', NULL, NULL, '2026-03-31 07:13:11', '2026-04-01 05:23:15'),
(21, 'Home & Garden', 'home-garden', NULL, NULL, '2026-03-31 07:13:11', '2026-04-01 05:23:15'),
(22, 'Smartphones', 'smartphones', 1, NULL, '2026-03-31 07:13:11', '2026-04-01 05:23:15'),
(23, 'Shoes', 'shoes', 20, NULL, '2026-03-31 07:13:11', '2026-04-01 05:23:15');

-- --------------------------------------------------------

--
-- Table structure for table `category_attributes`
--

CREATE TABLE `category_attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_attributes`
--

INSERT INTO `category_attributes` (`id`, `category_id`, `attribute_id`, `created_at`, `updated_at`) VALUES
(1, 14, 2, NULL, NULL),
(2, 14, 3, NULL, NULL),
(3, 15, 2, NULL, NULL),
(4, 15, 3, NULL, NULL),
(5, 22, 4, NULL, NULL),
(6, 22, 5, NULL, NULL),
(7, 11, 4, NULL, NULL),
(8, 11, 5, NULL, NULL),
(9, 23, 2, NULL, NULL),
(10, 23, 3, NULL, NULL),
(11, 20, 2, NULL, NULL),
(12, 20, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `category_attribute_values`
--

CREATE TABLE `category_attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_value_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_attribute_values`
--

INSERT INTO `category_attribute_values` (`id`, `category_id`, `attribute_value_id`, `created_at`, `updated_at`) VALUES
(11, 14, 6, NULL, NULL),
(12, 15, 6, NULL, NULL),
(13, 14, 7, NULL, NULL),
(14, 15, 7, NULL, NULL),
(15, 14, 8, NULL, NULL),
(16, 15, 8, NULL, NULL),
(17, 14, 9, NULL, NULL),
(18, 15, 9, NULL, NULL),
(19, 14, 10, NULL, NULL),
(20, 14, 11, NULL, NULL),
(21, 14, 12, NULL, NULL),
(22, 15, 10, NULL, NULL),
(23, 15, 11, NULL, NULL),
(24, 15, 12, NULL, NULL),
(25, 14, 13, NULL, NULL),
(26, 15, 13, NULL, NULL),
(27, 22, 18, NULL, NULL),
(28, 22, 19, NULL, NULL),
(29, 22, 21, NULL, NULL),
(30, 22, 22, NULL, NULL),
(31, 11, 19, NULL, NULL),
(32, 11, 20, NULL, NULL),
(33, 11, 23, NULL, NULL),
(34, 11, 24, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `category_tag`
--

CREATE TABLE `category_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `iso_code` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_code` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `iso_code`, `name`, `phone_code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'IN', 'India', '+91', 1, '2026-03-31 00:46:09', '2026-03-31 00:46:09');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `password`, `created_at`, `updated_at`) VALUES
(2, 'Test Customer', 'test-customer@example.com', '1234567890', '$2y$12$nD.l58TA2a3dFSXELQ8d9OGnxD7g9lyZ3ujuAJ.D9H5J5kMzKXL1y', '2026-03-19 03:51:08', '2026-03-19 03:51:50'),
(4, 'Guest User k2LVM', 'guest_lEWIymjgz6@example.com', NULL, '$2y$12$5pz6Gao.sge8grXgHMbxNOWeG0cDKV1Fxlthu.TtC2TIlbbo9dN96', '2026-03-30 07:36:33', '2026-03-30 07:36:33'),
(5, 'Guest User Hnss2', 'guest_OgdC8kZOH7@example.com', NULL, '$2y$12$elyu7p5hRJSDBXkIJ/PJ3Om7AM2snswQqemWVdGxacr65zne7ZJ3i', '2026-03-30 23:42:52', '2026-03-30 23:42:52'),
(6, 'Guest User 2jdoP', 'guest_brwDDPyG28@example.com', NULL, '$2y$12$EnxlRaKzvkDVsSAZN0ju1.YCTxU20ZHDyFaI.AwNDRPD5TuOJgWBu', '2026-03-31 04:38:05', '2026-03-31 04:38:05'),
(7, 'Guest User zHlR2', 'guest_XRLIGrqFhd@example.com', NULL, '$2y$12$UkM33rBuDgbqTiRHpo0lVeDZLf4FV/B357cti369uyUCl/Ep.MnWe', '2026-03-31 06:13:05', '2026-03-31 06:13:05'),
(10, 'Prabhat', 'prabhat@gmail.com', NULL, '$2y$12$qa1jEBprplMbc0SEUQBeCelz6cWAWpmF8bwnszyfs0HmSC9wJwv5K', '2026-04-01 06:02:22', '2026-04-01 06:27:05'),
(11, 'Guest User tW17B', 'guest_gi6Q4LYL8s@example.com', NULL, '$2y$12$Tj4nesHM9ALpWO5RRHgese4zLSAWZXB9zeddc7RiwM8a./LFsEsIu', '2026-04-03 01:02:03', '2026-04-03 01:02:03'),
(12, 'Guest User AkmGk', 'guest_BAwYVlCF70@example.com', NULL, '$2y$12$RPwwW7SLZXgsYKBoMNbeKeuN1fAbJVVOur8cFBuiZSDK4SN9nrGKi', '2026-04-03 01:02:33', '2026-04-03 01:02:33'),
(13, 'Rajesh Singh', 'rajeshsingh@gmail.com', NULL, '$2y$12$9lzbEdFoYBEoXy6vLMKx8.7HfRby7pukAvaqkAmMakFr6f2adbHtq', '2026-04-03 04:39:03', '2026-04-03 04:39:03');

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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'This is test question', 'This is test Answer', 0, 1, '2026-03-30 03:17:51', '2026-03-30 03:17:51');

-- --------------------------------------------------------

--
-- Table structure for table `hsn_sacs`
--

CREATE TABLE `hsn_sacs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hsn_sacs`
--

INSERT INTO `hsn_sacs` (`id`, `code`, `description`, `tax_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '12345', 'This test', 18.00, 1, '2026-03-31 04:06:52', '2026-03-31 04:06:52');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `disk` varchar(255) NOT NULL DEFAULT 'public',
  `path` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `extension` varchar(255) DEFAULT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `folder_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `disk`, `path`, `filename`, `extension`, `mime_type`, `size`, `alt_text`, `folder_id`, `created_at`, `updated_at`) VALUES
(2, 'public', 'media/qm9wJWlKutKsLAAbtXfFx0ni2CsCYxIXkVhXG3JH.jpg', 'about us.jpg', 'jpg', 'image/jpeg', 88785, NULL, NULL, '2026-03-30 04:49:38', '2026-03-30 04:49:38'),
(3, 'public', 'media/FcTv5ifCtWTUHgu7zhTZJMeYcK1apyy1vRCrvhn6.jpg', 'Banner1.jpg', 'jpg', 'image/jpeg', 143074, NULL, NULL, '2026-03-30 05:33:03', '2026-03-30 05:33:03'),
(4, 'public', 'media/6E21sGsYAHMERnSdZWjSo0zwcHVY3zr4Zv69gxU9.jpg', 'Banner3.jpg', 'jpg', 'image/jpeg', 108320, NULL, NULL, '2026-03-30 05:39:38', '2026-03-30 05:39:38'),
(5, 'public', 'media/DmUhrDOA0N9ifX3lXgNfO4j01C8Dmk81ZNla3xTW.jpg', 'Banner3.jpg', 'jpg', 'image/jpeg', 108320, NULL, NULL, '2026-03-30 05:40:47', '2026-03-30 05:40:47'),
(6, 'public', 'media/GLpGMH6piPUYIlZCf4mqDVqiZsQ8BRzDkf1fZut3.jpg', 'Banner2.jpg', 'jpg', 'image/jpeg', 184305, NULL, NULL, '2026-03-30 05:41:13', '2026-03-30 05:41:13');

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
(1, '2026_01_01_000010_create_users_table', 1),
(2, '2026_01_01_000011_create_cache_table', 1),
(3, '2026_01_01_000012_create_jobs_table', 1),
(4, '2026_01_01_000020_create_vendors_table', 1),
(5, '2026_01_01_000021_create_brands_table', 1),
(6, '2026_01_01_000022_create_categories_table', 1),
(7, '2026_01_01_000023_create_variant_options_table', 1),
(8, '2026_01_01_000024_create_customers_table', 1),
(9, '2026_01_01_000025_create_promotions_table', 1),
(10, '2026_01_01_000030_create_products_table', 1),
(11, '2026_01_01_000031_create_addresses_table', 1),
(12, '2026_01_01_000032_create_shopping_carts_table', 1),
(13, '2026_01_01_000040_create_product_variants_table', 1),
(14, '2026_01_01_000041_create_product_categories_table', 1),
(15, '2026_01_01_000042_create_product_galleries_table', 1),
(16, '2026_01_01_000043_create_orders_table', 1),
(17, '2026_01_01_000044_create_variant_option_values_table', 1),
(18, '2026_01_01_000050_create_cart_items_table', 1),
(19, '2026_01_01_000051_create_order_items_table', 1),
(20, '2026_01_01_000052_create_payments_table', 1),
(21, '2026_01_01_000053_create_shipments_table', 1),
(22, '2026_01_01_000054_create_order_promotions_table', 1),
(23, '2026_01_01_000055_create_variant_galleries_table', 1),
(24, '2026_01_01_000060_create_product_variant_values_table', 1),
(25, '2026_03_13_061645_create_personal_access_tokens_table', 2),
(26, '2026_03_13_102338_rename_variations_to_attributes_tables', 3),
(27, '2026_03_13_103742_create_category_attributes_table', 4),
(28, '2026_03_13_105144_drop_color_from_product_variants_table', 5),
(29, '2026_03_13_110323_create_category_attribute_values_table', 6),
(30, '2026_03_13_113219_add_image_url_to_categories_table', 7),
(31, '2026_03_13_133320_add_status_to_products_table', 8),
(32, '2026_03_16_054452_update_promotions_tables_for_dynamic_rules', 9),
(33, '2026_03_17_051141_create_wishlists_table', 10),
(34, '2026_03_17_051147_create_wishlist_items_table', 10),
(35, '2026_03_17_081957_add_slug_to_categories_and_products_tables', 11),
(36, '2026_03_17_083644_create_tags_table', 12),
(37, '2026_03_17_083652_create_category_tag_table', 12),
(38, '2026_03_17_083657_create_product_tag_table', 12),
(39, '2026_03_20_055047_add_fields_to_vendors_table', 13),
(40, '2026_03_20_115307_create_vendor_documents_table', 14),
(41, '2026_03_20_115307_update_vendors_for_onboarding', 14),
(42, '2026_03_20_115308_create_stores_table', 14),
(43, '2026_03_20_115308_create_vendor_bank_accounts_table', 14),
(44, '2026_03_20_125911_add_rejection_reason_to_vendors_table', 15),
(45, '2026_03_24_094532_add_attribute_value_id_to_product_galleries_table', 16),
(46, '2026_03_24_094743_create_product_variant_images_table', 16),
(47, '2026_03_24_105151_create_sub_orders_table', 17),
(48, '2026_03_24_105313_add_order_number_to_orders_table', 18),
(49, '2026_03_24_113819_add_indexes_to_orders_tables', 19),
(50, '2026_03_30_080953_create_banners_table', 20),
(51, '2026_03_30_080958_create_blog_categories_table', 20),
(52, '2026_03_30_081002_create_blog_posts_table', 20),
(53, '2026_03_30_081006_create_pages_table', 20),
(54, '2026_03_30_081010_create_sections_table', 20),
(55, '2026_03_30_081014_create_faqs_table', 20),
(56, '2026_03_30_081018_create_media_table', 20),
(57, '2026_03_30_122420_add_fields_to_promotions_table', 21),
(58, '2026_03_30_122936_add_promotion_fields_to_orders_and_sub_orders', 21),
(59, '2026_03_31_060514_create_hsn_sacs_table', 22),
(60, '2026_03_31_060514_create_uoms_table', 22),
(61, '2026_03_31_060515_create_tax_groups_table', 22),
(62, '2026_03_31_060516_create_countries_table', 22),
(63, '2026_03_31_060517_create_states_table', 22),
(64, '2026_03_31_062816_add_gst_code_to_states_table', 23),
(65, '2026_03_31_083423_add_advanced_fields_to_products_table', 24),
(66, '2026_03_31_114553_add_dimensions_to_products_and_variants_tables', 25),
(67, '2026_03_31_124041_update_addresses_table_for_ids', 26),
(68, '2026_03_31_124714_rename_location_columns_in_addresses', 27),
(69, '2026_03_31_130018_make_location_names_nullable_in_addresses', 28),
(70, '2026_03_31_130153_add_contact_fields_to_addresses', 29),
(71, '2026_04_01_061243_create_settings_table', 30),
(72, '2026_04_01_061244_create_payment_gateways_table', 30),
(73, '2026_04_01_061245_create_social_logins_table', 30),
(74, '2026_04_01_061246_create_audit_logs_table', 30),
(75, '2026_04_01_063205_create_rbac_tables', 31),
(76, '2026_04_01_071449_add_payment_fields_to_orders_table', 32),
(77, '2026_04_01_103309_create_wallet_system_tables', 33),
(78, '2026_04_01_103429_add_commission_setting_to_settings_table', 34),
(79, '2026_04_01_115530_rename_password_hash_to_password_in_customers_table', 35),
(80, '2026_04_02_000000_add_return_fields_to_products_table', 36),
(81, '2026_04_02_100000_create_return_reasons_table', 36),
(82, '2026_04_02_110000_create_return_requests_table', 36),
(83, '2026_04_02_110001_create_return_request_items_table', 36),
(84, '2026_04_02_110002_create_return_status_history_table', 36),
(85, '2026_04_02_110003_create_return_shipments_table', 36),
(86, '2026_04_02_110004_create_refund_transactions_table', 36),
(87, '2026_04_02_134812_add_vendor_id_to_return_requests_table', 36),
(88, '2026_04_03_050800_add_status_values_to_return_requests_table', 36),
(89, '2026_04_06_090408_add_status_and_cancelled_at_to_order_items_table', 37),
(90, '2026_04_07_130427_update_status_column_to_enum_in_order_tables', 38),
(91, '2026_04_09_091252_add_cancellation_fields_to_order_items', 39),
(92, '2026_04_10_133239_add_order_item_id_to_shipments_table', 40),
(93, '2026_04_07_103344_add_indexes_to_sub_orders_table', 41),
(94, '2026_04_22_092533_add_breakup_fields_to_order_items', 41);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `shipping_address_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','returned','refunded','completed') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `gateway_order_id` varchar(255) DEFAULT NULL,
  `payment_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_details`)),
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coupon_code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `order_number`, `shipping_address_id`, `status`, `total_amount`, `payment_method`, `gateway_order_id`, `payment_details`, `discount_amount`, `coupon_code`, `created_at`, `updated_at`) VALUES
(1, 2, 'ORD-0JZJ7PQRBE', 1, 'pending', 1497.00, NULL, NULL, NULL, 0.00, NULL, '2026-03-24 05:34:20', '2026-03-24 05:34:20'),
(2, 2, 'ORD-KP1MXMDLWP', 1, 'cancelled', 1498.00, NULL, NULL, NULL, 0.00, NULL, '2026-03-24 05:54:39', '2026-04-10 05:19:28'),
(3, 2, 'ORD-APZ3WTXSN3', 1, 'pending', 570.74, NULL, NULL, NULL, 129.80, 'TESTPROMO20', '2026-03-30 07:51:50', '2026-03-30 07:51:50'),
(6, 2, 'ORD-P64DEMSDJW', 1, 'pending', 998.20, 'cod', NULL, NULL, 0.00, NULL, '2026-04-01 02:46:24', '2026-04-01 02:46:24'),
(8, 2, 'ORD-HRBSY0KVZO', 1, 'cancelled', 499.10, 'cod', NULL, NULL, 0.00, NULL, '2026-04-01 02:54:49', '2026-04-10 05:15:01'),
(10, 2, 'ORD-8RBTVKKGRI', 1, 'processing', 499.10, 'razorpay', 'order_SYAB9UCwQpIQYm', '{\"razorpay_payment_id\":\"pay_SYACYdwBkG4QTt\",\"razorpay_order_id\":\"order_SYAB9UCwQpIQYm\",\"razorpay_signature\":\"54fb79d15662645afb32e31c12da9820d2d1a645f8af51dfac7643d270b7ce6d\"}', 0.00, NULL, '2026-04-01 03:00:34', '2026-04-01 03:02:11'),
(11, 2, 'ORD-PQHV60OQWH', 1, 'pending', 649.00, 'stripe', NULL, NULL, 0.00, NULL, '2026-04-01 03:16:51', '2026-04-01 03:16:51'),
(12, 10, 'ORD-96HLQXRQG4', 6, 'processing', 649.00, 'razorpay', 'order_SYDKMxC8Xe16IS', '{\"razorpay_payment_id\":\"pay_SYDKXl39GEBVPD\",\"razorpay_order_id\":\"order_SYDKMxC8Xe16IS\",\"razorpay_signature\":\"c6f31931a9971aaabde1d481ab9aeacd85e4bc94e8fa685ae99ec774cfb54892\"}', 0.00, NULL, '2026-04-01 06:05:22', '2026-04-01 06:05:49'),
(13, 13, 'ORD-9MYOLZP77F', 7, 'processing', 1927.48, 'razorpay', 'order_SYyzvb3htippdn', '{\"razorpay_payment_id\":\"pay_SYz0PEcaxTpWST\",\"razorpay_order_id\":\"order_SYyzvb3htippdn\",\"razorpay_signature\":\"340c4e41f2d63ce3cda5a89a8a79df4410e8c33d2ea0c3cf695a67b880b05217\"}', 219.62, 'TESTPROMO20', '2026-04-03 04:43:19', '2026-04-03 04:44:02'),
(14, 2, 'ORD-YHFHSNPOV5', 1, 'cancelled', 998.20, 'razorpay', 'order_SblP8KGnxULHsM', '{\"razorpay_payment_id\":\"pay_SblPNwadTTopdo\",\"razorpay_order_id\":\"order_SblP8KGnxULHsM\",\"razorpay_signature\":\"d00fcd3c935a47a87869663861ecd381e5a79e896c20faf624176134445a6990\"}', 0.00, NULL, '2026-04-10 05:22:30', '2026-04-10 05:48:32'),
(17, 13, 'ORD-AIUN2SDK7J', 7, 'delivered', 1647.20, 'cod', NULL, NULL, 0.00, NULL, '2026-04-13 01:33:28', '2026-04-16 04:52:26'),
(18, 13, 'REPL-69E0D6F51DC22', 7, 'delivered', 0.00, NULL, NULL, NULL, 0.00, NULL, '2026-04-16 07:02:53', '2026-04-17 00:14:38'),
(19, 13, 'ORD-BRBSZBW9G1', 7, 'delivered', 1647.20, 'cod', NULL, NULL, 0.00, NULL, '2026-04-16 07:59:29', '2026-04-17 00:56:21'),
(20, 13, 'ORD-IYQYA06VHY', 7, 'pending', 1747.04, 'cod', NULL, NULL, 399.26, 'TESTPROMO20', '2026-04-22 04:10:08', '2026-04-22 04:10:08');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `sub_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','returned','refunded','completed') NOT NULL DEFAULT 'pending',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancelled_by` enum('buyer','admin','vendor') DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `sub_order_id`, `variant_id`, `quantity`, `unit_price`, `discount_amount`, `tax_amount`, `shipping_amount`, `status`, `cancelled_at`, `cancelled_by`, `cancel_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, 2, 499.00, 0.00, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-03-24 05:34:20', '2026-03-24 05:34:20'),
(2, 1, 1, 5, 1, 499.00, 0.00, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-03-24 05:34:20', '2026-03-24 05:34:20'),
(3, 2, 2, 1, 1, 999.00, 0.00, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-03-24 05:54:39', '2026-03-24 05:54:39'),
(4, 2, 3, 6, 1, 499.00, 0.00, 0.00, 0.00, 'cancelled', '2026-04-10 05:19:28', 'vendor', 'Order cancelled by vendor', '2026-03-24 05:54:39', '2026-04-10 05:19:28'),
(5, 3, 4, 8, 1, 649.00, 129.80, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-03-30 07:51:50', '2026-03-30 07:51:50'),
(8, 6, 7, 4, 2, 449.10, 0.00, 0.00, 0.00, 'cancelled', '2026-04-10 04:04:37', 'vendor', 'Order cancelled by vendor', '2026-04-01 02:46:24', '2026-04-10 04:04:37'),
(10, 8, 9, 4, 1, 449.10, 0.00, 0.00, 0.00, 'cancelled', '2026-04-10 05:15:01', 'vendor', 'Order cancelled by vendor', '2026-04-01 02:54:49', '2026-04-10 05:15:01'),
(12, 10, 11, 4, 1, 449.10, 0.00, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-04-01 03:00:35', '2026-04-01 03:00:35'),
(13, 11, 12, 8, 1, 649.00, 0.00, 0.00, 0.00, 'cancelled', '2026-04-10 04:10:13', 'vendor', 'Order cancelled by vendor', '2026-04-01 03:16:51', '2026-04-10 04:10:13'),
(14, 12, 13, 8, 1, 649.00, 0.00, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-04-01 06:05:22', '2026-04-01 06:05:22'),
(15, 13, 14, 8, 1, 649.00, 129.80, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-04-03 04:43:19', '2026-04-03 04:43:19'),
(16, 13, 14, 7, 1, 449.10, 89.82, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-04-03 04:43:19', '2026-04-03 04:43:19'),
(17, 13, 15, 3, 1, 999.00, 0.00, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-04-03 04:43:19', '2026-04-03 04:43:19'),
(18, 14, 16, 4, 1, 449.10, 0.00, 0.00, 0.00, 'cancelled', '2026-04-10 05:48:32', 'vendor', 'Order cancelled by vendor', '2026-04-10 05:22:30', '2026-04-10 05:48:32'),
(19, 14, 16, 6, 1, 449.10, 0.00, 0.00, 0.00, 'cancelled', '2026-04-10 05:48:32', 'vendor', 'Order cancelled by vendor', '2026-04-10 05:22:30', '2026-04-10 05:48:32'),
(26, 17, 19, 8, 1, 649.00, 0.00, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-13 01:33:28', '2026-04-13 04:20:09'),
(27, 17, 19, 6, 1, 449.10, 0.00, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-13 01:33:28', '2026-04-16 01:02:44'),
(28, 17, 19, 5, 1, 449.10, 0.00, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-13 01:33:28', '2026-04-16 04:52:26'),
(29, 18, 20, 5, 1, 0.00, 0.00, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-16 07:02:53', '2026-04-17 00:14:38'),
(30, 19, 21, 8, 1, 649.00, 0.00, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-16 07:59:29', '2026-04-17 00:25:39'),
(31, 19, 21, 4, 1, 449.10, 0.00, 0.00, 0.00, 'cancelled', '2026-04-16 23:40:11', 'vendor', 'Order cancelled by vendor', '2026-04-16 07:59:29', '2026-04-16 23:40:11'),
(32, 19, 21, 7, 1, 449.10, 0.00, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-16 07:59:29', '2026-04-17 00:56:21'),
(33, 20, 22, 4, 1, 449.10, 89.82, 17.11, 50.00, 'pending', NULL, NULL, NULL, '2026-04-22 04:10:08', '2026-04-22 04:10:08'),
(34, 20, 22, 7, 2, 449.10, 179.64, 34.22, 100.00, 'pending', NULL, NULL, NULL, '2026-04-22 04:10:08', '2026-04-22 04:10:08'),
(35, 20, 22, 8, 1, 649.00, 129.80, 0.00, 0.00, 'pending', NULL, NULL, NULL, '2026-04-22 04:10:08', '2026-04-22 04:10:08');

-- --------------------------------------------------------

--
-- Table structure for table `order_promotions`
--

CREATE TABLE `order_promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `promotion_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'about-us', NULL, NULL, 'Learn more about E-Shop, your premium multi-vendor marketplace.', NULL, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47'),
(2, 'Privacy Policy', 'privacy-policy', NULL, NULL, 'Our commitment to protecting your personal information.', NULL, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47'),
(3, 'Return & Refund Policy', 'return-refund-policy', NULL, NULL, 'Hassle-free returns and refunds for all our customers.', NULL, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47'),
(4, 'Frequently Asked Questions', 'faq', NULL, NULL, 'Quick answers to common questions about shipping, payments, and account management.', NULL, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47');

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `method` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `method`, `status`, `amount`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 10, 'razorpay', 'success', 499.10, '2026-04-01 03:02:11', '2026-04-01 03:02:11', '2026-04-01 03:02:11'),
(2, 12, 'razorpay', 'success', 649.00, '2026-04-01 06:05:50', '2026-04-01 06:05:50', '2026-04-01 06:05:50'),
(3, 13, 'razorpay', 'success', 1927.48, '2026-04-03 04:44:02', '2026-04-03 04:44:02', '2026-04-03 04:44:02'),
(4, 14, 'razorpay', 'success', 998.20, '2026-04-10 05:23:00', '2026-04-10 05:23:00', '2026-04-10 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateways`
--

CREATE TABLE `payment_gateways` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `credentials` text DEFAULT NULL,
  `mode` varchar(255) NOT NULL DEFAULT 'sandbox',
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `transaction_fee` decimal(8,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(255) NOT NULL DEFAULT 'INR',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_gateways`
--

INSERT INTO `payment_gateways` (`id`, `name`, `slug`, `credentials`, `mode`, `is_enabled`, `is_default`, `transaction_fee`, `currency`, `created_at`, `updated_at`) VALUES
(1, 'Razorpay', 'razorpay', 'eyJpdiI6IjM1SEk5ZkxBUUFmWENoTENrOWlnaEE9PSIsInZhbHVlIjoiNitBTS8wdkZibzZvVGMxa1dTYlZEcTh3b0VUd256MVAyMDg2Y1M0Y2VCbThNUVg0NjIwV0gyRVVlZFBlYzNGVDAvMk1pWmc1Zm1NZDB0U2kwaHVVZGpGQTdMcmc4cXJxc01vbDFXTVhQdVhpd0tEa3I2aXJnTHUxRmMrMVNybFhYKzliR1BUODhtbitocmlkR2ppeU1nPT0iLCJtYWMiOiIyNDFlNTJjY2JiYjgwOTNjYWQxMjBjNTBhNmIwN2YzMmRhY2YzMTEwYzdmZjJmOTg4MGIwYmJkNzdlZTIyOTIwIiwidGFnIjoiIn0=', 'sandbox', 1, 0, 0.00, 'INR', '2026-04-01 00:53:38', '2026-04-01 03:16:03'),
(2, 'Stripe', 'stripe', 'eyJpdiI6IkF1WEs4TDFPUEIvS3lFd25KaGQ3OVE9PSIsInZhbHVlIjoiWkxKU0FSdHhTNE5ZWlEyRlVnSjFIZ2pjMFFZa0h0K1NKcnp6WWRsZU80K3BHNnFwN3QrbkZmUVJiNDNBSHNiM2ZQWEdRVzRLbmlpc2owcjJna1pYZm1KUEp1MS9VNmswMFZFem51K1ROb2M9IiwibWFjIjoiNmMwMDA3ZTMzMjk1NjUyYzJiYjFkMzVhZDJhNjYwOTA3ZjMxYThkYzZmYjhjMjRkMTJiNmNmYmVjYTJhNDA2NiIsInRhZyI6IiJ9', 'sandbox', 1, 1, 0.00, 'INR', '2026-04-01 00:53:38', '2026-04-01 03:15:51'),
(3, 'PayPal', 'paypal', 'eyJpdiI6ImdDem9KbTIxNHZNU1pYdTJ4c2x0YkE9PSIsInZhbHVlIjoiNDVoQmFyR1UvZDNZa1J2R2cwenhHRERCamZ5bjk4MWk3ODZ6QkwxemxGdEc1TkpkeE9RSFRreWpkdUtSdFdRR1NnVWVaM2JvMGtrOHVwcnQ2UDJhQ3c9PSIsIm1hYyI6ImI5NDNiMmE1ZjY3MDYwNjY4MzkxMzgzZTUyZTFmZWUzMmRjMTczY2E0MDA1NTA5OWI4NDU5ZTVhZjRiYTZhOTMiLCJ0YWciOiIifQ==', 'sandbox', 0, 0, 0.00, 'INR', '2026-04-01 00:53:38', '2026-04-01 03:15:51');

-- --------------------------------------------------------

--
-- Table structure for table `payout_requests`
--

CREATE TABLE `payout_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `bank_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bank_details`)),
  `transaction_number` varchar(255) DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payout_requests`
--

INSERT INTO `payout_requests` (`id`, `vendor_id`, `amount`, `status`, `bank_details`, `transaction_number`, `admin_note`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 10, 500.00, 'rejected', '{\"id\":2,\"vendor_id\":10,\"account_holder_name\":\"Test Seller\",\"account_number\":\"123456789\",\"ifsc_code\":\"TEST0001\",\"upi_id\":\"testseller@upi\",\"created_at\":\"2026-03-23T05:27:37.000000Z\",\"updated_at\":\"2026-03-23T05:27:37.000000Z\"}', NULL, 'Payout will available post return request dedline', '2026-04-01 06:19:44', '2026-04-01 06:18:28', '2026-04-01 06:19:44'),
(2, 10, 584.00, 'paid', '{\"id\":2,\"vendor_id\":10,\"account_holder_name\":\"Test Seller\",\"account_number\":\"123456789\",\"ifsc_code\":\"TEST0001\",\"upi_id\":\"testseller@upi\",\"created_at\":\"2026-03-23T05:27:37.000000Z\",\"updated_at\":\"2026-03-23T05:27:37.000000Z\"}', '1234567', 'Paid against completed order', '2026-04-05 23:21:13', '2026-04-05 23:20:30', '2026-04-05 23:21:13');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `group` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `discount_type` enum('percent','amount') DEFAULT NULL,
  `discount_value` decimal(10,2) DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `is_returnable` tinyint(1) NOT NULL DEFAULT 1,
  `return_window_days` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hsn_sac_id` bigint(20) UNSIGNED DEFAULT NULL,
  `uom_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tax_group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_free_shipping` tinyint(1) NOT NULL DEFAULT 1,
  `shipping_charge` decimal(10,2) DEFAULT NULL,
  `multiply_shipping_by_qty` tinyint(1) NOT NULL DEFAULT 0,
  `length` decimal(10,2) DEFAULT NULL,
  `breadth` decimal(10,2) DEFAULT NULL,
  `height` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `base_price`, `discount_type`, `discount_value`, `vendor_id`, `brand_id`, `status`, `is_returnable`, `return_window_days`, `created_at`, `updated_at`, `hsn_sac_id`, `uom_id`, `tax_group_id`, `is_free_shipping`, `shipping_charge`, `multiply_shipping_by_qty`, `length`, `breadth`, `height`, `weight`) VALUES
(1, 'Men Solid Henley Neck Cotton T-shirt', 'men-solid-henley-neck-cotton-t-shirt', '<p>White t-shirt for men<br>Self design<br>Regular length<br>V-neck<br>Long sleeves<br>Knitted<br>Zip closure</p><h4><strong>Size &amp; Fit</strong></h4><p>Regular Fit<br>The model (height 6\') is wearing a size M</p><h4><strong>Material &amp; Care</strong></h4><p>Cotton<br>Hand Wash</p>', 999.00, NULL, NULL, 1, 1, 'active', 1, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20', NULL, NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL),
(2, 'Floral Yoke Printed Mirror Work Kurta', 'floral-yoke-printed-mirror-work-kurta', '<h4><strong>Product Details</strong></h4><p>&nbsp;</p><ul><li>Colour: yellow and beige</li><li>Ethnic motifs embroidered</li><li>Round neck</li><li>Three-quarter, regular sleeves</li><li>Straight shape with regular style</li><li>Thread work detail</li><li>Calf length with straight hem</li><li>Machine weave regular viscose rayon</li></ul><p>&nbsp;</p><h4><strong>Size &amp; Fit</strong></h4><p><br>Size worn by the model: M<br>Chest: 30\"<br>Height: 5\'6\"<br>&nbsp;</p><h4><strong>Material &amp; Care</strong></h4><p>Viscose Rayon<br>Machine Wash</p>', 499.00, 'percent', 10.00, 10, 1, 'active', 1, 10, '2026-03-24 02:09:40', '2026-04-16 06:56:21', 1, 28, 2, 0, 50.00, 1, NULL, NULL, NULL, NULL),
(3, 'Men Coffee Brown Solid Two Fold Leather Wallet', 'men-coffee-brown-solid-two-fold-leather-wallet', '<h4><strong>Product Details</strong></h4><p>Coffee Brown solid two fold wallet<br>2 main compartments, 2 slip pockets and non-detachable flap<br>5 card holders,&nbsp; 1 id card holder<br>Warranty: 6 months<br>Warranty provided by brand/manufacturer<br>Comes with a signature&nbsp;Allen Solly box</p><h4><strong>Size &amp; Fit</strong></h4><p>Height: 11 cm<br>Width: 2 cm</p><h4><strong>Material &amp; Care</strong></h4><p>Leather<br>Wipe with a clean, dry cloth to remove dust</p>', 649.00, NULL, NULL, 10, 2, 'active', 1, 10, '2026-03-24 23:40:30', '2026-04-13 06:29:44', NULL, NULL, NULL, 0, 0.00, 0, 5.00, 5.00, 2.00, 0.90),
(4, 'Dimension Test Product', 'dimension-test-product', '<p>This is a test description for dimensions verification.</p>', 1000.00, NULL, NULL, 1, 1, 'active', 1, 10, '2026-03-31 06:26:33', '2026-04-20 02:35:08', NULL, NULL, NULL, 0, 50.00, 0, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_values`
--

CREATE TABLE `product_attribute_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_value_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_attribute_values`
--

INSERT INTO `product_attribute_values` (`id`, `variant_id`, `attribute_value_id`, `created_at`, `updated_at`) VALUES
(1, 1, 6, NULL, NULL),
(2, 1, 10, NULL, NULL),
(3, 2, 7, NULL, NULL),
(4, 2, 10, NULL, NULL),
(5, 3, 9, NULL, NULL),
(6, 3, 12, NULL, NULL),
(7, 4, 6, NULL, NULL),
(8, 4, 11, NULL, NULL),
(9, 5, 7, NULL, NULL),
(10, 5, 11, NULL, NULL),
(11, 6, 6, NULL, NULL),
(12, 6, 13, NULL, NULL),
(13, 7, 7, NULL, NULL),
(14, 7, 13, NULL, NULL),
(15, 9, 6, NULL, NULL),
(16, 9, 10, NULL, NULL),
(17, 10, 7, NULL, NULL),
(18, 10, 11, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `product_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 14, NULL, NULL),
(2, 2, 15, NULL, NULL),
(3, 3, 18, NULL, NULL),
(5, 4, 14, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_galleries`
--

CREATE TABLE `product_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_value_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_galleries`
--

INSERT INTO `product_galleries` (`id`, `product_id`, `attribute_value_id`, `image_url`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'uploads/products/1/Xo4g8k8XsETg8nSwpGbs.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(2, 1, NULL, 'uploads/products/1/jtfjNEDWRWhUPzHMSXgQ.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(3, 1, NULL, 'uploads/products/1/ccF7PsLFTooIDb2JdNZu.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(4, 1, NULL, 'uploads/products/1/tMGjq7x4ufhFTl0BxK29.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(14, 2, 11, 'uploads/products/2/abKXWCduMMJKWlQrDRVJ.jpg', NULL, 0, '2026-03-24 04:32:14', '2026-03-24 04:35:46'),
(15, 2, 11, 'uploads/products/2/kXICSmYgOZEmRF1XaBIG.jpg', NULL, 0, '2026-03-24 04:32:14', '2026-03-24 04:35:46'),
(16, 2, 11, 'uploads/products/2/gNk0ObIZE1rwlmUAwhne.jpg', NULL, 0, '2026-03-24 04:32:14', '2026-03-24 04:35:46'),
(17, 2, 13, 'uploads/products/2/qsbyctlJl2n3WZ9RQrQV.jpg', NULL, 0, '2026-03-24 04:32:14', '2026-03-24 04:35:46'),
(18, 2, 13, 'uploads/products/2/TW6cFeS7FNczYmwBdX0U.jpg', NULL, 0, '2026-03-24 04:32:14', '2026-03-24 04:35:46'),
(19, 2, 13, 'uploads/products/2/Q3s8wyhFvWHHCsJp7LZ6.jpg', NULL, 0, '2026-03-24 04:32:14', '2026-03-24 04:35:46'),
(20, 3, NULL, 'uploads/products/3/dlSd3Lln9KdbspQZXZJv.jpg', NULL, 0, '2026-03-24 23:40:30', '2026-03-24 23:40:30'),
(21, 3, NULL, 'uploads/products/3/a6PxdjbNSmK3Lmv4OBEI.jpg', NULL, 0, '2026-03-24 23:40:30', '2026-03-24 23:40:30'),
(22, 3, NULL, 'uploads/products/3/bjgcHGrStT6xHpjzSn6L.jpg', NULL, 0, '2026-03-24 23:40:30', '2026-03-24 23:40:30'),
(23, 4, 11, 'uploads/products/4/sqA9I8W3m3dzUwJ0Y8xu.jpg', NULL, 0, '2026-04-20 02:34:16', '2026-04-20 02:35:08'),
(24, 4, 11, 'uploads/products/4/Kb8molx3SJ41ll9hdg5V.jpg', NULL, 0, '2026-04-20 02:34:16', '2026-04-20 02:35:08'),
(25, 4, 11, 'uploads/products/4/Jm5lSxyF8Lpvwzci9YAj.jpg', NULL, 0, '2026-04-20 02:34:16', '2026-04-20 02:35:08'),
(26, 4, 10, 'uploads/products/4/XgrhZ2V7YzN1MNCrFZ9D.jpg', NULL, 0, '2026-04-20 02:34:16', '2026-04-20 02:35:08'),
(27, 4, 10, 'uploads/products/4/YWrRopauZ2yW8xTN42TG.jpg', NULL, 0, '2026-04-20 02:34:16', '2026-04-20 02:35:08'),
(28, 4, 10, 'uploads/products/4/OPnNvHe9Tiu6SQtQDqB7.jpg', NULL, 0, '2026-04-20 02:34:16', '2026-04-20 02:35:08');

-- --------------------------------------------------------

--
-- Table structure for table `product_tag`
--

CREATE TABLE `product_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_tag`
--

INSERT INTO `product_tag` (`id`, `product_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, NULL),
(2, 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `length` decimal(10,2) DEFAULT NULL,
  `breadth` decimal(10,2) DEFAULT NULL,
  `height` decimal(10,2) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `price`, `stock_quantity`, `length`, `breadth`, `height`, `weight`, `created_at`, `updated_at`) VALUES
(1, 1, 'TShirt-Maroon-S', 999.00, 10, NULL, NULL, NULL, NULL, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(2, 1, 'TShirt-Maroon-M', 999.00, 10, NULL, NULL, NULL, NULL, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(3, 1, 'TShirt-Geen-XL', 999.00, 10, NULL, NULL, NULL, NULL, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(4, 2, 'KURTA-BLACK-S', 499.00, 10, NULL, NULL, NULL, NULL, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(5, 2, 'KURTA-BLACK-M', 499.00, 5, NULL, NULL, NULL, NULL, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(6, 2, 'KURTA-YELLOW-S', 499.00, 5, NULL, NULL, NULL, NULL, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(7, 2, 'KURTA-YELLOW-M', 499.00, 20, NULL, NULL, NULL, NULL, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(8, 3, 'AS-WALLET-001', 649.00, 50, NULL, NULL, NULL, NULL, '2026-03-24 23:40:30', '2026-03-24 23:40:30'),
(9, 4, 'V1-SKU', 1200.00, 10, 15.00, 8.00, 4.00, 2.00, '2026-03-31 06:26:33', '2026-03-31 06:26:33'),
(10, 4, 'V2-SKU', 1500.00, 5, 25.00, 12.00, 6.00, 3.50, '2026-03-31 06:26:33', '2026-03-31 06:26:33');

-- --------------------------------------------------------

--
-- Table structure for table `product_variant_images`
--

CREATE TABLE `product_variant_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `product_gallery_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variant_images`
--

INSERT INTO `product_variant_images` (`id`, `variant_id`, `product_gallery_id`, `created_at`, `updated_at`) VALUES
(1, 4, 14, NULL, NULL),
(2, 4, 15, NULL, NULL),
(3, 4, 16, NULL, NULL),
(4, 5, 14, NULL, NULL),
(5, 5, 15, NULL, NULL),
(6, 5, 16, NULL, NULL),
(7, 6, 17, NULL, NULL),
(8, 6, 18, NULL, NULL),
(9, 6, 19, NULL, NULL),
(10, 7, 17, NULL, NULL),
(11, 7, 18, NULL, NULL),
(12, 7, 19, NULL, NULL),
(13, 9, 26, NULL, NULL),
(14, 9, 27, NULL, NULL),
(15, 9, 28, NULL, NULL),
(16, 10, 23, NULL, NULL),
(17, 10, 24, NULL, NULL),
(18, 10, 25, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `discount_type` varchar(255) NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `valid_from` timestamp NULL DEFAULT NULL,
  `valid_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `usage_limit` int(11) DEFAULT NULL,
  `usage_limit_per_user` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `name`, `description`, `vendor_id`, `code`, `discount_type`, `discount_value`, `valid_from`, `valid_until`, `is_active`, `usage_limit`, `usage_limit_per_user`, `created_at`, `updated_at`) VALUES
(1, 'Test Promo 20', NULL, 10, 'TESTPROMO20', 'percentage', 20.00, '2026-03-30 03:30:00', '2026-04-30 03:30:00', 1, NULL, 1, '2026-03-30 07:33:32', '2026-03-30 07:37:46');

-- --------------------------------------------------------

--
-- Table structure for table `promotion_categories`
--

CREATE TABLE `promotion_categories` (
  `promotion_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotion_products`
--

CREATE TABLE `promotion_products` (
  `promotion_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotion_products`
--

INSERT INTO `promotion_products` (`promotion_id`, `product_id`) VALUES
(1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `promotion_rules`
--

CREATE TABLE `promotion_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `promotion_id` bigint(20) UNSIGNED NOT NULL,
  `rule_type` varchar(255) NOT NULL,
  `configuration` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configuration`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `refund_transactions`
--

CREATE TABLE `refund_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_request_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `mode` enum('wallet','original') NOT NULL DEFAULT 'original',
  `status` enum('pending','processed','failed') NOT NULL DEFAULT 'pending',
  `payment_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_reasons`
--

CREATE TABLE `return_reasons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('return','replacement','both') NOT NULL DEFAULT 'both',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_reasons`
--

INSERT INTO `return_reasons` (`id`, `title`, `type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Defective Product', 'both', 1, '2026-04-06 03:36:06', '2026-04-06 03:36:06'),
(2, 'Wrong Item Received', 'both', 1, '2026-04-06 03:36:06', '2026-04-06 03:36:06'),
(3, 'Quality Not as Expected', 'both', 1, '2026-04-06 03:36:06', '2026-04-06 03:36:06'),
(4, 'Damaged During Transit', 'both', 1, '2026-04-06 03:36:06', '2026-04-06 03:36:06'),
(5, 'No longer needed', 'return', 1, '2026-04-06 03:36:06', '2026-04-06 03:36:06');

-- --------------------------------------------------------

--
-- Table structure for table `return_requests`
--

CREATE TABLE `return_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('return','replacement') NOT NULL,
  `reason_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('requested','approved','rejected','picked','received','completed','refunded','replacement_created') DEFAULT 'requested',
  `refund_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `refund_mode` enum('wallet','original') DEFAULT NULL,
  `pickup_required` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_requests`
--

INSERT INTO `return_requests` (`id`, `order_id`, `order_item_id`, `customer_id`, `vendor_id`, `type`, `reason_id`, `description`, `status`, `refund_amount`, `refund_mode`, `pickup_required`, `created_at`, `updated_at`) VALUES
(1, 17, 26, 13, 10, 'return', 3, 'Quality of the product is not as per expected', 'received', 0.00, NULL, 1, '2026-04-13 06:31:55', '2026-04-16 06:49:14'),
(2, 17, 27, 13, 10, 'return', 1, 'Defective product', 'rejected', 0.00, NULL, 1, '2026-04-16 06:56:39', '2026-04-16 06:58:29'),
(3, 17, 28, 13, 10, 'replacement', 1, 'The product is not as displayed as in catalogue', 'replacement_created', 0.00, NULL, 1, '2026-04-16 07:00:01', '2026-04-16 07:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `return_request_items`
--

CREATE TABLE `return_request_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_request_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_request_items`
--

INSERT INTO `return_request_items` (`id`, `return_request_id`, `product_id`, `variant_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 8, 1, '2026-04-13 06:31:55', '2026-04-13 06:31:55'),
(2, 2, 2, 6, 1, '2026-04-16 06:56:39', '2026-04-16 06:56:39'),
(3, 3, 2, 5, 1, '2026-04-16 07:00:01', '2026-04-16 07:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `return_shipments`
--

CREATE TABLE `return_shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_request_id` bigint(20) UNSIGNED NOT NULL,
  `logistic_type` enum('manual','api') NOT NULL DEFAULT 'manual',
  `courier_name` varchar(255) DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `pickup_date` datetime DEFAULT NULL,
  `delivery_date` datetime DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_shipments`
--

INSERT INTO `return_shipments` (`id`, `return_request_id`, `logistic_type`, `courier_name`, `tracking_number`, `pickup_date`, `delivery_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'manual', 'Pending Assignment', 'RP-69E0D28C4687A', NULL, NULL, 'pending_pickup', '2026-04-16 06:44:04', '2026-04-16 06:44:04'),
(2, 3, 'manual', 'Pending Assignment', 'RP-69E0D6B5106EC', NULL, NULL, 'pending_pickup', '2026-04-16 07:01:49', '2026-04-16 07:01:49');

-- --------------------------------------------------------

--
-- Table structure for table `return_status_history`
--

CREATE TABLE `return_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_request_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `updated_by` enum('admin','vendor','system') NOT NULL DEFAULT 'system',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_status_history`
--

INSERT INTO `return_status_history` (`id`, `return_request_id`, `status`, `updated_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 'requested', 'system', 'Return request created.', '2026-04-13 06:31:55', '2026-04-13 06:31:55'),
(3, 1, 'approved', 'vendor', 'Return request approved.', '2026-04-16 06:44:04', '2026-04-16 06:44:04'),
(4, 1, 'received', 'vendor', 'Return item received at warehouse.', '2026-04-16 06:49:14', '2026-04-16 06:49:14'),
(5, 2, 'requested', 'system', 'Return request created.', '2026-04-16 06:56:39', '2026-04-16 06:56:39'),
(6, 2, 'rejected', 'vendor', 'Invalid reason for return and request', '2026-04-16 06:58:29', '2026-04-16 06:58:29'),
(7, 3, 'requested', 'system', 'Return request created.', '2026-04-16 07:00:01', '2026-04-16 07:00:01'),
(8, 3, 'approved', 'vendor', 'Return request approved.', '2026-04-16 07:01:49', '2026-04-16 07:01:49'),
(9, 3, 'received', 'vendor', 'Return item received at warehouse.', '2026-04-16 07:02:18', '2026-04-16 07:02:18'),
(10, 3, 'qc_passed', 'vendor', 'Quality Check passed. Passed so new order', '2026-04-16 07:02:53', '2026-04-16 07:02:53'),
(11, 3, 'replacement_created', 'system', 'Replacement order #18 created.', '2026-04-16 07:02:53', '2026-04-16 07:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'AppModelsUser'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sectionable_type` varchar(255) NOT NULL,
  `sectionable_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`content`)),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `sectionable_type`, `sectionable_id`, `type`, `content`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(6, 'App\\Models\\Page', 1, 'image_text', '{\"title\":\"Our Mission\",\"body\":\"<p>At E-Shop, we believe in connecting quality sellers with discerning buyers in a seamless, secure environment. Founded in 2024, our platform has grown from a small startup to a leading multi-vendor marketplace.<\\/p><p>We prioritize transparency, innovation, and customer satisfaction above all else. Our team works tirelessly to ensure that every transaction is smooth and every interaction is positive.<\\/p>\",\"image_id\":\"2\",\"image_url\":\"\\/storage\\/media\\/qm9wJWlKutKsLAAbtXfFx0ni2CsCYxIXkVhXG3JH.jpg\",\"side\":\"right\"}', 0, 1, '2026-03-30 04:07:47', '2026-03-30 05:05:14'),
(7, 'App\\Models\\Page', 1, 'cta_banner', '{\"title\":\"Become a Seller Today\",\"btn_text\":\"Join Now\",\"btn_link\":\"\\/register\"}', 1, 1, '2026-03-30 04:07:47', '2026-03-30 04:41:23'),
(8, 'App\\Models\\Page', 2, 'rich_text', '{\"body\":\"<h2>1. Introduction<\\/h2><p>Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal data when you use our website.<\\/p><h2>2. Data Collection<\\/h2><p>We collect information you provide directly to us when you create an account, make a purchase, or contact support. This may include your name, email address, and shipping information.<\\/p><h2>3. How We Use Data<\\/h2><p>We use your data to process orders, provide customer support, and improve our services.<\\/p>\"}', 1, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47'),
(9, 'App\\Models\\Page', 3, 'rich_text', '{\"body\":\"<h2>Easy Returns<\\/h2><p>You have 30 calendar days to return an item from the date you received it. To be eligible for a return, your item must be unused and in the same condition that you received it.<\\/p><h2>Refund Process<\\/h2><p>Once we receive your item, we will inspect it and notify you that we have received your returned item. We will immediately notify you on the status of your refund after inspecting the item.<\\/p>\"}', 1, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47'),
(10, 'App\\Models\\Page', 4, 'faq_accordion', '{\"faqs\":[{\"q\":\"How long does shipping take?\",\"a\":\"Shipping typically takes 3-7 business days depending on your location and the vendor\'s processing time.\"},{\"q\":\"Can I track my order?\",\"a\":\"Yes, once your order is shipped, you will receive a tracking number via email and in your account dashboard.\"},{\"q\":\"What payment methods do you accept?\",\"a\":\"We accept all major credit cards, PayPal, and various digital wallets.\"},{\"q\":\"How do I contact a seller?\",\"a\":\"You can contact sellers through the messaging system in your account dashboard or via the support button on the product page.\"}]}', 1, 1, '2026-03-30 04:07:47', '2026-03-30 04:07:47');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cgazlT4yUgr6u157XxEha1nsBz4I4RgyUz4zCba0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicllpdTVhekhQY1kwMkh3c0tCOG9rekJtWUZiQ0EyMDhWOE15eWRESSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWN0cyI7czo1OiJyb3V0ZSI7czoyMzoiZnJvbnRlbmQucHJvZHVjdHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1777014595);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `group`, `type`, `is_public`, `created_at`, `updated_at`) VALUES
(1, 'site_title', 'E Shop', 'general', 'text', 0, '2026-04-01 00:53:38', '2026-04-01 03:15:19'),
(2, 'site_description', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 'general', 'text', 0, '2026-04-01 00:53:38', '2026-04-01 03:15:19'),
(3, 'support_email', 'support@eshop.com', 'general', 'text', 0, '2026-04-01 00:53:38', '2026-04-01 03:15:19'),
(4, 'mail_host', 'smtp.mailtrap.io', 'email', 'text', 0, '2026-04-01 00:53:38', '2026-04-01 00:53:38'),
(5, 'mail_port', '2525', 'email', 'text', 0, '2026-04-01 00:53:38', '2026-04-01 00:53:38'),
(6, 'global_commission_percentage', '10', 'accounting', 'text', 0, '2026-04-01 05:04:50', '2026-04-01 05:04:50'),
(7, 'commission_rate', '20', 'commission', 'text', 0, '2026-04-03 01:23:52', '2026-04-03 01:23:52');

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `carrier` varchar(255) NOT NULL,
  `tracking_number` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipments`
--

INSERT INTO `shipments` (`id`, `order_id`, `order_item_id`, `carrier`, `tracking_number`, `status`, `shipped_at`, `delivered_at`, `created_at`, `updated_at`) VALUES
(1, 17, 26, 'BlueDart', '1zwe23400045tyx3', 'delivered', '2026-04-13 04:02:19', '2026-04-13 12:01:24', '2026-04-13 04:02:19', '2026-04-13 04:02:19'),
(2, 17, 27, 'Ekart', '78rz00006789fgt', 'delivered', '2026-04-16 00:36:18', '2026-04-16 01:02:44', '2026-04-16 00:36:18', '2026-04-16 01:02:44'),
(3, 17, 28, 'FedEx', 'eruisd123454567', 'delivered', '2026-04-16 04:51:46', '2026-04-16 04:52:26', '2026-04-16 04:51:46', '2026-04-16 04:52:26'),
(4, 18, 29, 'Ekart', '1ADER5678900Pq', 'delivered', '2026-04-16 23:26:24', '2026-04-17 00:14:38', '2026-04-16 23:26:24', '2026-04-17 00:14:38'),
(5, 19, 30, 'Ekart', '56GTR4567000CQD', 'delivered', '2026-04-16 23:38:47', '2026-04-17 00:25:39', '2026-04-16 23:38:47', '2026-04-17 00:25:39'),
(6, 19, 32, 'BlueDart', 'UZ12399900482WQE', 'delivered', '2026-04-17 00:56:06', '2026-04-17 00:56:21', '2026-04-17 00:56:06', '2026-04-17 00:56:21');

-- --------------------------------------------------------

--
-- Table structure for table `shopping_carts`
--

CREATE TABLE `shopping_carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shopping_carts`
--

INSERT INTO `shopping_carts` (`id`, `customer_id`, `created_at`, `updated_at`) VALUES
(5, 4, '2026-03-30 07:36:33', '2026-03-30 07:36:33'),
(8, 5, '2026-03-30 23:42:52', '2026-03-30 23:42:52'),
(9, 6, '2026-03-31 04:38:05', '2026-03-31 04:38:05'),
(10, 7, '2026-03-31 06:13:05', '2026-03-31 06:13:05'),
(17, 11, '2026-04-03 01:02:03', '2026-04-03 01:02:03'),
(18, 12, '2026-04-03 01:02:33', '2026-04-03 01:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `social_logins`
--

CREATE TABLE `social_logins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `client_id` varchar(255) NOT NULL,
  `client_secret` text NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `role_after_login` varchar(255) NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_logins`
--

INSERT INTO `social_logins` (`id`, `provider`, `client_id`, `client_secret`, `is_enabled`, `role_after_login`, `created_at`, `updated_at`) VALUES
(1, 'Google', 'g_123', 'eyJpdiI6IlNoR1YrcEtqcGlYSVhOb3hiVEdvR2c9PSIsInZhbHVlIjoibVlNVHRBZDB5VzgyM3FneVg1SVJFZz09IiwibWFjIjoiZTE3ZTJmZjM5MDgwZWI2MTA2NDdjZDU1YzMxNjhmZGNjYzczY2QxOTdiODJiZjc0YWMzMTNiYjI2MTMxY2IxNCIsInRhZyI6IiJ9', 0, 'customer', '2026-04-01 00:53:38', '2026-04-01 00:53:38'),
(2, 'Facebook', 'f_123', 'eyJpdiI6IjNoMTZQN1VKblZjY01jOE5ENFlCTEE9PSIsInZhbHVlIjoibU5SdW0zQjdPNytuU2V0NGRZejZvQT09IiwibWFjIjoiNjQ2ZTA3MzM2NzgzMzUwMTRmZDU5MGI2ZDNhMGJiMGMxMjQ3ZTQxNzI5MjIzNjg3YTY0NGI0ZDhhOTBjNTA2NCIsInRhZyI6IiJ9', 0, 'customer', '2026-04-01 00:53:38', '2026-04-01 00:53:38');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `gst_code` varchar(5) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `country_id`, `name`, `code`, `gst_code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Andhra Pradesh', 'AP', '37', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:13'),
(2, 1, 'Arunachal Pradesh', 'AR', '12', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(3, 1, 'Assam', 'AS', '18', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(4, 1, 'Bihar', 'BR', '10', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(5, 1, 'Chhattisgarh', 'CT', '22', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(6, 1, 'Goa', 'GA', '30', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(7, 1, 'Gujarat', 'GJ', '24', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(8, 1, 'Haryana', 'HR', '06', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(9, 1, 'Himachal Pradesh', 'HP', '02', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(10, 1, 'Jharkhand', 'JH', '20', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(11, 1, 'Karnataka', 'KA', '29', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(12, 1, 'Kerala', 'KL', '32', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(13, 1, 'Madhya Pradesh', 'MP', '23', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(14, 1, 'Maharashtra', 'MH', '27', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(15, 1, 'Manipur', 'MN', '14', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(16, 1, 'Meghalaya', 'ML', '17', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(17, 1, 'Mizoram', 'MZ', '15', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(18, 1, 'Nagaland', 'NL', '13', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(19, 1, 'Odisha', 'OR', '21', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(20, 1, 'Punjab', 'PB', '03', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(21, 1, 'Rajasthan', 'RJ', '08', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(22, 1, 'Sikkim', 'SK', '11', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(23, 1, 'Tamil Nadu', 'TN', '33', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:13'),
(24, 1, 'Telangana', 'TG', '36', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:13'),
(25, 1, 'Tripura', 'TR', '16', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(26, 1, 'Uttar Pradesh', 'UP', '09', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(27, 1, 'Uttarakhand', 'UT', '05', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(28, 1, 'West Bengal', 'WB', '19', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(29, 1, 'Andaman and Nicobar Islands', 'AN', '35', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:13'),
(30, 1, 'Chandigarh', 'CH', '04', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(31, 1, 'Dadra and Nagar Haveli and Daman and Diu', 'DN', '26', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(32, 1, 'Lakshadweep', 'LD', '31', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(33, 1, 'Delhi', 'DL', '07', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12'),
(34, 1, 'Puducherry', 'PY', '34', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:13'),
(35, 1, 'Ladakh', 'LA', '38', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:13'),
(36, 1, 'Jammu and Kashmir', 'JK', '01', 1, '2026-03-31 00:54:49', '2026-03-31 07:13:12');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `pickup_address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `country` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `vendor_id`, `name`, `slug`, `description`, `logo`, `banner`, `pickup_address`, `city`, `state`, `zip`, `country`, `created_at`, `updated_at`) VALUES
(1, 8, 'Test Store', 'test-store', 'A great shop.', NULL, NULL, '123 Street', 'Mumbai', 'Maharashtra', '400001', 'India', '2026-03-20 07:54:48', '2026-03-20 07:54:48'),
(3, 10, 'Test Store Unique 123', 'test-store-unique-123', 'Best store for testing', NULL, NULL, '123 Test St', 'Testville', 'TestState', '12345', 'TestLand', '2026-03-23 00:00:08', '2026-03-23 00:00:08'),
(4, 12, 'PK Store', 'pk-store', 'This is test description', NULL, NULL, 'test address', 'test City', 'test State', '123456', 'India', '2026-03-23 03:11:50', '2026-03-23 03:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `sub_orders`
--

CREATE TABLE `sub_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `applied_promotions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`applied_promotions`)),
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total` decimal(15,2) NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','returned','refunded','completed') NOT NULL DEFAULT 'pending',
  `tracking_number` varchar(255) DEFAULT NULL,
  `carrier_name` varchar(255) DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_orders`
--

INSERT INTO `sub_orders` (`id`, `order_id`, `vendor_id`, `order_number`, `subtotal`, `discount_amount`, `applied_promotions`, `shipping_cost`, `total`, `status`, `tracking_number`, `carrier_name`, `shipped_at`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 'ORD-0JZJ7PQRBE-V10', 1497.00, 0.00, NULL, 0.00, 1497.00, 'delivered', NULL, NULL, NULL, '2026-03-24 05:34:20', '2026-03-24 05:56:32'),
(2, 2, 1, 'ORD-KP1MXMDLWP-V1', 999.00, 0.00, NULL, 0.00, 999.00, 'cancelled', NULL, NULL, NULL, '2026-03-24 05:54:39', '2026-03-24 05:58:06'),
(3, 2, 10, 'ORD-KP1MXMDLWP-V10', 499.00, 0.00, NULL, 0.00, 499.00, 'cancelled', NULL, NULL, NULL, '2026-03-24 05:54:39', '2026-04-10 05:19:28'),
(4, 3, 10, 'ORD-APZ3WTXSN3-V10', 649.00, 129.80, '{\"1\":\"Test Promo 20\"}', 0.00, 519.20, 'pending', NULL, NULL, NULL, '2026-03-30 07:51:50', '2026-03-30 07:51:50'),
(7, 6, 10, 'ORD-P64DEMSDJW-V10', 898.20, 0.00, '[]', 100.00, 998.20, 'pending', NULL, NULL, NULL, '2026-04-01 02:46:24', '2026-04-01 02:46:24'),
(9, 8, 10, 'ORD-HRBSY0KVZO-V10', 449.10, 0.00, '[]', 50.00, 499.10, 'cancelled', NULL, NULL, NULL, '2026-04-01 02:54:49', '2026-04-10 05:15:01'),
(11, 10, 10, 'ORD-8RBTVKKGRI-V10', 449.10, 0.00, '[]', 50.00, 499.10, 'processing', NULL, NULL, NULL, '2026-04-01 03:00:35', '2026-04-01 03:02:11'),
(12, 11, 10, 'ORD-PQHV60OQWH-V10', 649.00, 0.00, '[]', 0.00, 649.00, 'pending', NULL, NULL, NULL, '2026-04-01 03:16:51', '2026-04-01 03:16:51'),
(13, 12, 10, 'ORD-96HLQXRQG4-V10', 649.00, 0.00, '[]', 0.00, 649.00, 'delivered', NULL, NULL, NULL, '2026-04-01 06:05:22', '2026-04-01 06:17:39'),
(14, 13, 10, 'ORD-9MYOLZP77F-V10', 1098.10, 219.62, '{\"1\":\"Test Promo 20\"}', 50.00, 928.48, 'shipped', '1ZQWFRT9990', 'FedX', '2026-04-06 03:45:52', '2026-04-03 04:43:19', '2026-04-06 03:45:52'),
(15, 13, 1, 'ORD-9MYOLZP77F-V1', 999.00, 0.00, '[]', 0.00, 999.00, 'processing', NULL, NULL, NULL, '2026-04-03 04:43:19', '2026-04-03 04:44:02'),
(16, 14, 10, 'ORD-YHFHSNPOV5-V10', 898.20, 0.00, '[]', 100.00, 998.20, 'cancelled', NULL, NULL, NULL, '2026-04-10 05:22:30', '2026-04-10 05:48:32'),
(19, 17, 10, 'ORD-AIUN2SDK7J-V10', 1547.20, 0.00, '[]', 100.00, 1647.20, 'delivered', NULL, NULL, NULL, '2026-04-13 01:33:28', '2026-04-16 04:52:26'),
(20, 18, 10, 'SUB-REPL-69E0D6F51DC22', 0.00, 0.00, NULL, 0.00, 0.00, 'delivered', NULL, NULL, NULL, '2026-04-16 07:02:53', '2026-04-17 00:14:38'),
(21, 19, 10, 'ORD-BRBSZBW9G1-V10', 1547.20, 0.00, '[]', 100.00, 1647.20, 'delivered', NULL, NULL, NULL, '2026-04-16 07:59:29', '2026-04-17 00:56:21'),
(22, 20, 10, 'ORD-IYQYA06VHY-V10', 1996.30, 399.26, '{\"1\":\"Test Promo 20\"}', 150.00, 1747.04, 'pending', NULL, NULL, NULL, '2026-04-22 04:10:08', '2026-04-22 04:10:08');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Featured', 'featured', '2026-03-17 05:51:40', '2026-03-17 05:51:40'),
(2, 'Best Selling', 'best-selling', '2026-03-17 05:52:13', '2026-03-17 05:52:13'),
(3, 'Trending', 'trending', '2026-03-17 05:52:41', '2026-03-17 05:52:41');

-- --------------------------------------------------------

--
-- Table structure for table `tax_groups`
--

CREATE TABLE `tax_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `cgst` decimal(5,2) NOT NULL DEFAULT 0.00,
  `sgst` decimal(5,2) NOT NULL DEFAULT 0.00,
  `igst` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tax_groups`
--

INSERT INTO `tax_groups` (`id`, `name`, `cgst`, `sgst`, `igst`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Exempted', 0.00, 0.00, 0.00, 1, '2026-03-31 03:54:06', '2026-03-31 03:55:11'),
(2, 'GST 5%', 2.50, 2.50, 5.00, 1, '2026-03-31 03:55:54', '2026-03-31 03:55:54'),
(3, 'GST 12%', 6.00, 6.00, 12.00, 1, '2026-03-31 03:56:33', '2026-03-31 03:56:33'),
(4, 'GST 18%', 9.00, 9.00, 18.00, 1, '2026-03-31 03:57:47', '2026-03-31 03:57:47'),
(5, 'GST 28%', 14.00, 14.00, 28.00, 1, '2026-03-31 03:59:11', '2026-03-31 03:59:11');

-- --------------------------------------------------------

--
-- Table structure for table `uoms`
--

CREATE TABLE `uoms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `uoms`
--

INSERT INTO `uoms` (`id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'BAG', 'BAGS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(2, 'BAL', 'BALE', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(3, 'BDL', 'BUNDLES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(4, 'BKL', 'BUCKLES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(5, 'BOU', 'BILLION OF UNITS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(6, 'BOX', 'BOX', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(7, 'BTL', 'BOTTLES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(8, 'BUN', 'BUNCHES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(9, 'CAN', 'CANS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(10, 'CBM', 'CUBIC METERS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(11, 'CCM', 'CUBIC CENTIMETERS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(12, 'CMS', 'CENTIMETERS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(13, 'CTN', 'CARTONS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(14, 'DOZ', 'DOZENS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(15, 'DRM', 'DRUMS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(16, 'GGK', 'GREAT GROSS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(17, 'GMS', 'GRAMS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(18, 'GRS', 'GROSS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(19, 'GYD', 'GROSS YARDS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(20, 'KGS', 'KILOGRAMS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(21, 'KLR', 'KILOLITRE', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(22, 'KME', 'KILOMETRE', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(23, 'MLT', 'MILLILITRE', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(24, 'MTR', 'METERS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(25, 'MTS', 'METRIC TON', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(26, 'NOS', 'NUMBERS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(27, 'PAC', 'PACKS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(28, 'PCS', 'PIECES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(29, 'PRS', 'PAIRS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(30, 'QTL', 'QUINTAL', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(31, 'ROL', 'ROLLS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(32, 'SET', 'SETS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(33, 'SQF', 'SQUARE FEET', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(34, 'SQM', 'SQUARE METERS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(35, 'SQY', 'SQUARE YARDS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(36, 'TBS', 'TABLETS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(37, 'TGM', 'TEN GROSS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(38, 'THD', 'THOUSANDS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(39, 'TON', 'TONNES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(40, 'TUB', 'TUBES', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(41, 'UGS', 'US GALLONS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50'),
(42, 'YDS', 'YARDS', 1, '2026-03-31 01:16:50', '2026-03-31 01:16:50');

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
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', NULL, '$2y$12$tp/WGqS2MU.pLFwcMIh1qeTlL5vvXO34erEXZiX.NYLEoElAswFGi', NULL, '2026-03-13 02:06:51', '2026-03-13 02:06:51');

-- --------------------------------------------------------

--
-- Table structure for table `variant_galleries`
--

CREATE TABLE `variant_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variant_galleries`
--

INSERT INTO `variant_galleries` (`id`, `variant_id`, `image_url`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'uploads/variants/1/NTraZr0phBAUxoUtAdZn.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(2, 2, 'uploads/variants/2/t3C2KIFCuvPx0WTFnqVm.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(3, 3, 'uploads/variants/3/tkHeJ9sJrbznhfrlwgrI.jpg', NULL, 0, '2026-03-17 07:49:20', '2026-03-17 07:49:20'),
(4, 4, 'uploads/variants/4/sYJ063qqRGQZumaOjZ7k.jpg', NULL, 0, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(5, 4, 'uploads/variants/4/jMuIAeiw0MS8Q73SckfO.jpg', NULL, 0, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(6, 4, 'uploads/variants/4/QHoEyNyH6bgnOkFovTa1.jpg', NULL, 0, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(7, 5, 'uploads/variants/5/9GrxFhefNo1FqXabORfb.jpg', NULL, 0, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(8, 5, 'uploads/variants/5/Nq1ewcLcUSNax6yF3K2s.jpg', NULL, 0, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(9, 5, 'uploads/variants/5/15XxHNuA1scOf2Km4Hek.jpg', NULL, 0, '2026-03-24 02:09:40', '2026-03-24 02:09:40'),
(10, 6, 'uploads/variants/6/rrVuKYNQ1oFJ1ePpqlSk.jpg', NULL, 0, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(11, 6, 'uploads/variants/6/upunRcJSQAeQagfz0soa.jpg', NULL, 0, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(12, 6, 'uploads/variants/6/2Wx1ecsxbEg546mOJkh0.jpg', NULL, 0, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(13, 7, 'uploads/variants/7/H76uEY8eWnaJDrMpqgi8.jpg', NULL, 0, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(14, 7, 'uploads/variants/7/5GwRUSPB5hsN8MmbuzlD.jpg', NULL, 0, '2026-03-24 02:12:56', '2026-03-24 02:12:56'),
(15, 7, 'uploads/variants/7/4RZiH1cyYnnlUN6qTdmE.jpg', NULL, 0, '2026-03-24 02:12:56', '2026-03-24 02:12:56');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `business_type` varchar(255) DEFAULT NULL,
  `gst_number` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `onboarding_step` int(11) NOT NULL DEFAULT 1,
  `onboarding_completed_at` timestamp NULL DEFAULT NULL,
  `shop_name` varchar(255) DEFAULT NULL,
  `shop_slug` varchar(255) DEFAULT NULL,
  `shop_description` text DEFAULT NULL,
  `shop_logo` varchar(255) DEFAULT NULL,
  `shop_banner` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `password`, `remember_token`, `phone`, `status`, `rejection_reason`, `business_type`, `gst_number`, `pan_number`, `onboarding_step`, `onboarding_completed_at`, `shop_name`, `shop_slug`, `shop_description`, `shop_logo`, `shop_banner`, `address`, `city`, `state`, `zip`, `country`, `created_at`, `updated_at`) VALUES
(1, 'Vendor Store 1', 'vendor1@example.com', '$2y$12$Ndml1Fq7AZUqL.LJB0UMh.MlfhUq/cgGf6O2OVNErLJaQ.K0bkWOq', NULL, '123-456-0001', 'pending', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 02:06:51', '2026-03-13 02:06:51'),
(2, 'Vendor Store 2', 'vendor2@example.com', '$2y$12$Ndml1Fq7AZUqL.LJB0UMh.MlfhUq/cgGf6O2OVNErLJaQ.K0bkWOq', NULL, '123-456-0002', 'pending', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 02:06:51', '2026-03-13 02:06:51'),
(3, 'Vendor Store 3', 'vendor3@example.com', '$2y$12$Ndml1Fq7AZUqL.LJB0UMh.MlfhUq/cgGf6O2OVNErLJaQ.K0bkWOq', NULL, '123-456-0003', 'pending', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 02:06:51', '2026-03-13 02:06:51'),
(4, 'Vendor Store 4', 'vendor4@example.com', '$2y$12$Ndml1Fq7AZUqL.LJB0UMh.MlfhUq/cgGf6O2OVNErLJaQ.K0bkWOq', NULL, '123-456-0004', 'pending', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 02:06:51', '2026-03-13 02:06:51'),
(5, 'Vendor Store 5', 'vendor5@example.com', '$2y$12$Ndml1Fq7AZUqL.LJB0UMh.MlfhUq/cgGf6O2OVNErLJaQ.K0bkWOq', NULL, '123-456-0005', 'pending', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 02:06:51', '2026-03-13 02:06:51'),
(8, 'Test Seller', 'testseller@example.com', '$2y$12$LDKO4FkUplL7S/NSpV3KtuNIijaFeKcnbWdKFKZVHy7zeyWhvzqBm', NULL, '1234567890', 'rejected', NULL, 'Individual', NULL, 'ABCDE1234F', 6, '2026-03-20 08:16:10', 'Test Shop', 'test-shop', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-20 00:40:00', '2026-03-23 00:40:00'),
(9, 'Test Seller 2', 'testseller2@example.com', '$2y$12$Ndml1Fq7AZUqL.LJB0UMh.MlfhUq/cgGf6O2OVNErLJaQ.K0bkWOq', NULL, '1234567890', 'pending', NULL, NULL, NULL, NULL, 1, NULL, 'Test Shop 2', 'test-shop-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-20 00:46:52', '2026-03-20 00:46:52'),
(10, 'Test Seller', 'testseller_new@example.com', '$2y$12$OlYfyLU.htcfFSS18XUc9OwLzL/5paB0WgXfpIxqTZQBQRTd1tWcS', NULL, '1234567890', 'active', NULL, 'Individual', NULL, 'ABCDE1234F', 7, NULL, 'Test Store', 'test-store', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-22 23:52:25', '2026-03-23 00:19:40'),
(11, 'Reject Me', 'testseller_reject@example.com', '$2y$12$lBX.d2a3.NbticVlDb5U6.VIE.wU9DcewcyDbNVoL7SAS6enwpauu', NULL, '9998887776', 'rejected', 'Missing clear document scans. Please re-upload your PAN card.', NULL, NULL, NULL, 6, NULL, 'Rejection Shop', 'rejection-shop', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-23 00:22:25', '2026-03-23 01:11:37'),
(12, 'Prabhat Kumar', 'pk@gmail.com', '$2y$12$5BMlSRbIj/cMYjxRtjo1C.OttpwwW5Lj15kdxd50iSQTHMJVRH56O', NULL, '9988887799', 'active', 'test rejected reason', 'Individual', '29BBBBB8888A1Z5', 'BBBBE3454F', 7, '2026-03-26 01:11:46', 'PK Stores', 'pk-stores', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-23 03:07:17', '2026-04-17 01:09:25'),
(13, 'Test Vendor 2', 'test_rejection_2@example.com', '$2y$12$/i14evAoFPolP1jUO3hmDOR4UwLWZ1XVCrSFw0dTX8MmOkGaiVbeC', NULL, NULL, 'rejected', 'Verifying success message', 'Individual', NULL, 'XYZDE1234F', 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-23 06:43:42', '2026-03-23 06:56:22'),
(14, 'Vendor One', 'vendor@example.com', '$2y$12$RLbrSCD3bCO2FagddxAB4.HKQAWk9JiN390VIp5K8N4dfhPX2ct8G', NULL, '1234567890', 'pending', NULL, NULL, NULL, NULL, 2, NULL, 'Vendor Shop', 'vendor-shop', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-30 07:02:37', '2026-03-30 07:02:37'),
(15, 'kunal singh', 'kunalsingh@gmail.com', '$2y$12$Tiu0BSTTkahTxti/YejE/OXXGgun68buRtT9vcYcecfhAHVrA..vm', NULL, '9999887766', 'pending', NULL, 'Individual', '2345', 'asdfghjk', 5, NULL, 'Firstmed', 'firstmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-16 02:27:53', '2026-04-16 02:29:17');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_bank_accounts`
--

CREATE TABLE `vendor_bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `account_holder_name` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `ifsc_code` varchar(20) NOT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_bank_accounts`
--

INSERT INTO `vendor_bank_accounts` (`id`, `vendor_id`, `account_holder_name`, `account_number`, `ifsc_code`, `upi_id`, `created_at`, `updated_at`) VALUES
(1, 8, 'Test Seller', '123456789', 'SBIN0001234', NULL, '2026-03-20 07:52:31', '2026-03-20 07:52:31'),
(2, 10, 'Test Seller', '123456789', 'TEST0001', 'testseller@upi', '2026-03-22 23:57:37', '2026-03-22 23:57:37'),
(3, 12, 'PK Store', '9099999880', 'BCI00012', 'pk@upi', '2026-03-23 03:10:40', '2026-03-23 03:10:40'),
(4, 15, 'Kunal Singh', '87654321', 'asdfghj', 'azx@PQR', '2026-04-16 02:29:17', '2026-04-16 02:29:17');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_documents`
--

CREATE TABLE `vendor_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_documents`
--

INSERT INTO `vendor_documents` (`id`, `vendor_id`, `document_type`, `file_path`, `status`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 8, 'id_proof', 'vendor_documents/8/maQubcvtm9uKUSLqbdd8I19Zi3G98keoSBPxF0b9.png', 'rejected', NULL, '2026-03-20 07:51:15', '2026-03-23 00:40:00'),
(2, 12, 'pan_card', 'vendor_documents/12/drlnzZcsiFleRRXZCzpTIBhP1NU0dSxVwA7LJ8G3.png', 'rejected', NULL, '2026-03-23 03:09:30', '2026-03-23 08:13:12'),
(3, 12, 'id_proof', 'vendor_documents/12/wrGOnbAM2rsUiKaBn2gskrKJb5TPPxtrVDuOeTq5.png', 'rejected', NULL, '2026-03-23 03:09:36', '2026-03-23 08:13:12'),
(4, 15, 'pan_card', 'vendor_documents/15/893mi6irwSLdO7NbcQzqg92GPrllhePp9YwnBAxr.jpg', 'pending', NULL, '2026-04-16 02:28:33', '2026-04-16 02:28:33'),
(5, 15, 'id_proof', 'vendor_documents/15/FZoDkmZB1oh33WFC22Q8geopQ5goBozQ9HFKVVPe.jpg', 'pending', NULL, '2026-04-16 02:28:39', '2026-04-16 02:28:39');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `holder_type` varchar(255) NOT NULL,
  `holder_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `pending_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(255) NOT NULL DEFAULT 'INR',
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `holder_type`, `holder_id`, `balance`, `pending_balance`, `currency`, `status`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Vendor', 10, 0.10, 1749.01, 'INR', 'active', '2026-04-01 05:25:20', '2026-04-10 05:23:00'),
(2, 'App\\Models\\Vendor', 1, 0.00, 899.10, 'INR', 'active', '2026-04-03 04:44:03', '2026-04-03 04:44:03');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `wallet_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
  `amount` decimal(15,2) NOT NULL,
  `balance_before` decimal(15,2) NOT NULL,
  `balance_after` decimal(15,2) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `wallet_id`, `type`, `status`, `amount`, `balance_before`, `balance_after`, `reference_type`, `reference_id`, `description`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 'credit', 'completed', 584.10, 0.00, 584.10, 'App\\Models\\SubOrder', 13, 'Earnings for Order #ORD-96HLQXRQG4-V10 (Escrow)', NULL, '2026-04-01 06:05:50', '2026-04-01 06:17:39'),
(2, 1, 'credit', 'pending', 840.63, 584.10, 584.10, 'App\\Models\\SubOrder', 14, 'Earnings for Order #ORD-9MYOLZP77F-V10 (Escrow)', NULL, '2026-04-03 04:44:02', '2026-04-03 04:44:02'),
(3, 2, 'credit', 'pending', 899.10, 0.00, 0.00, 'App\\Models\\SubOrder', 15, 'Earnings for Order #ORD-9MYOLZP77F-V1 (Escrow)', NULL, '2026-04-03 04:44:03', '2026-04-03 04:44:03'),
(4, 1, 'debit', 'completed', 584.00, 584.10, 0.10, 'App\\Models\\PayoutRequest', 2, 'Payout processed - Ref: 1234567', NULL, '2026-04-05 23:21:13', '2026-04-05 23:21:13'),
(5, 1, 'credit', 'pending', 908.38, 0.10, 0.10, 'App\\Models\\SubOrder', 16, 'Earnings for Order #ORD-YHFHSNPOV5-V10 (Escrow)', NULL, '2026-04-10 05:23:00', '2026-04-10 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `customer_id`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-03-19 04:28:01', '2026-03-19 04:28:01');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist_items`
--

CREATE TABLE `wishlist_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `wishlist_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_customer_id_foreign` (`customer_id`),
  ADD KEY `addresses_country_id_foreign` (`country_id`),
  ADD KEY `addresses_state_id_foreign` (`state_id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attribute_values`
--
ALTER TABLE `attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variant_option_values_option_id_foreign` (`attribute_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_categories_slug_unique` (`slug`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  ADD KEY `blog_posts_category_id_foreign` (`category_id`),
  ADD KEY `blog_posts_author_id_foreign` (`author_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_variant_id_foreign` (`variant_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_category_id_foreign` (`parent_category_id`);

--
-- Indexes for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_attributes_category_id_foreign` (`category_id`),
  ADD KEY `category_attributes_attribute_id_foreign` (`attribute_id`);

--
-- Indexes for table `category_attribute_values`
--
ALTER TABLE `category_attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_attribute_values_category_id_foreign` (`category_id`),
  ADD KEY `category_attribute_values_attribute_value_id_foreign` (`attribute_value_id`);

--
-- Indexes for table `category_tag`
--
ALTER TABLE `category_tag`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_tag_category_id_tag_id_unique` (`category_id`,`tag_id`),
  ADD KEY `category_tag_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_iso_code_unique` (`iso_code`),
  ADD KEY `countries_name_index` (`name`),
  ADD KEY `countries_is_active_index` (`is_active`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hsn_sacs`
--
ALTER TABLE `hsn_sacs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hsn_sacs_code_index` (`code`),
  ADD KEY `hsn_sacs_is_active_index` (`is_active`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_reserved_at_available_at_index` (`queue`,`reserved_at`,`available_at`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_shipping_address_id_foreign` (`shipping_address_id`),
  ADD KEY `orders_order_number_index` (`order_number`),
  ADD KEY `orders_customer_id_index` (`customer_id`),
  ADD KEY `orders_created_at_index` (`created_at`),
  ADD KEY `orders_status_index` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_variant_id_foreign` (`variant_id`),
  ADD KEY `order_items_sub_order_id_foreign` (`sub_order_id`),
  ADD KEY `order_items_status_index` (`status`);

--
-- Indexes for table `order_promotions`
--
ALTER TABLE `order_promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_promotions_order_id_foreign` (`order_id`),
  ADD KEY `order_promotions_promotion_id_foreign` (`promotion_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_gateways_slug_unique` (`slug`);

--
-- Indexes for table `payout_requests`
--
ALTER TABLE `payout_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payout_requests_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_vendor_id_foreign` (`vendor_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`),
  ADD KEY `products_hsn_sac_id_foreign` (`hsn_sac_id`),
  ADD KEY `products_uom_id_foreign` (`uom_id`),
  ADD KEY `products_tax_group_id_foreign` (`tax_group_id`);

--
-- Indexes for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variant_values_variant_id_foreign` (`variant_id`),
  ADD KEY `product_variant_values_option_value_id_foreign` (`attribute_value_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_categories_product_id_foreign` (`product_id`),
  ADD KEY `product_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_galleries`
--
ALTER TABLE `product_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_galleries_product_id_foreign` (`product_id`),
  ADD KEY `product_galleries_attribute_value_id_foreign` (`attribute_value_id`);

--
-- Indexes for table `product_tag`
--
ALTER TABLE `product_tag`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_tag_product_id_tag_id_unique` (`product_id`,`tag_id`),
  ADD KEY `product_tag_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_variant_images`
--
ALTER TABLE `product_variant_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variant_images_variant_id_foreign` (`variant_id`),
  ADD KEY `product_variant_images_product_gallery_id_foreign` (`product_gallery_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promotions_code_unique` (`code`),
  ADD KEY `promotions_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `promotion_categories`
--
ALTER TABLE `promotion_categories`
  ADD PRIMARY KEY (`promotion_id`,`category_id`),
  ADD KEY `promotion_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `promotion_products`
--
ALTER TABLE `promotion_products`
  ADD PRIMARY KEY (`promotion_id`,`product_id`),
  ADD KEY `promotion_products_product_id_foreign` (`product_id`);

--
-- Indexes for table `promotion_rules`
--
ALTER TABLE `promotion_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promotion_rules_promotion_id_foreign` (`promotion_id`);

--
-- Indexes for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `refund_transactions_return_request_id_foreign` (`return_request_id`),
  ADD KEY `refund_transactions_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `return_reasons`
--
ALTER TABLE `return_reasons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `return_requests`
--
ALTER TABLE `return_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_requests_order_id_foreign` (`order_id`),
  ADD KEY `return_requests_order_item_id_foreign` (`order_item_id`),
  ADD KEY `return_requests_customer_id_foreign` (`customer_id`),
  ADD KEY `return_requests_reason_id_foreign` (`reason_id`),
  ADD KEY `return_requests_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `return_request_items`
--
ALTER TABLE `return_request_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_request_items_return_request_id_foreign` (`return_request_id`),
  ADD KEY `return_request_items_product_id_foreign` (`product_id`),
  ADD KEY `return_request_items_variant_id_foreign` (`variant_id`);

--
-- Indexes for table `return_shipments`
--
ALTER TABLE `return_shipments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_shipments_return_request_id_foreign` (`return_request_id`);

--
-- Indexes for table `return_status_history`
--
ALTER TABLE `return_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_status_history_return_request_id_foreign` (`return_request_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`role_id`,`user_id`,`user_type`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sections_sectionable_type_sectionable_id_index` (`sectionable_type`,`sectionable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipments_order_id_foreign` (`order_id`),
  ADD KEY `shipments_order_item_id_foreign` (`order_item_id`);

--
-- Indexes for table `shopping_carts`
--
ALTER TABLE `shopping_carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shopping_carts_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `social_logins`
--
ALTER TABLE `social_logins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD KEY `states_country_id_foreign` (`country_id`),
  ADD KEY `states_name_index` (`name`),
  ADD KEY `states_is_active_index` (`is_active`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stores_slug_unique` (`slug`),
  ADD KEY `stores_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `sub_orders`
--
ALTER TABLE `sub_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_orders_order_number_unique` (`order_number`),
  ADD KEY `sub_orders_order_id_foreign` (`order_id`),
  ADD KEY `sub_orders_order_number_index` (`order_number`),
  ADD KEY `sub_orders_vendor_id_index` (`vendor_id`),
  ADD KEY `sub_orders_created_at_index` (`created_at`),
  ADD KEY `sub_orders_status_index` (`status`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_name_unique` (`name`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `tax_groups`
--
ALTER TABLE `tax_groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tax_groups_name_index` (`name`),
  ADD KEY `tax_groups_is_active_index` (`is_active`);

--
-- Indexes for table `uoms`
--
ALTER TABLE `uoms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uoms_code_index` (`code`),
  ADD KEY `uoms_is_active_index` (`is_active`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `variant_galleries`
--
ALTER TABLE `variant_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variant_galleries_variant_id_foreign` (`variant_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_email_unique` (`email`),
  ADD UNIQUE KEY `vendors_shop_slug_unique` (`shop_slug`);

--
-- Indexes for table `vendor_bank_accounts`
--
ALTER TABLE `vendor_bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_bank_accounts_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `vendor_documents`
--
ALTER TABLE `vendor_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_documents_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wallets_holder_type_holder_id_index` (`holder_type`,`holder_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wallet_transactions_wallet_id_foreign` (`wallet_id`),
  ADD KEY `wallet_transactions_reference_type_reference_id_index` (`reference_type`,`reference_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlist_items_wishlist_id_foreign` (`wishlist_id`),
  ADD KEY `wishlist_items_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attribute_values`
--
ALTER TABLE `attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `category_attributes`
--
ALTER TABLE `category_attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `category_attribute_values`
--
ALTER TABLE `category_attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `category_tag`
--
ALTER TABLE `category_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hsn_sacs`
--
ALTER TABLE `hsn_sacs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `order_promotions`
--
ALTER TABLE `order_promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payout_requests`
--
ALTER TABLE `payout_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `product_galleries`
--
ALTER TABLE `product_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `product_tag`
--
ALTER TABLE `product_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `product_variant_images`
--
ALTER TABLE `product_variant_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `promotion_rules`
--
ALTER TABLE `promotion_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `return_reasons`
--
ALTER TABLE `return_reasons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `return_requests`
--
ALTER TABLE `return_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `return_request_items`
--
ALTER TABLE `return_request_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `return_shipments`
--
ALTER TABLE `return_shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `return_status_history`
--
ALTER TABLE `return_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shopping_carts`
--
ALTER TABLE `shopping_carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `social_logins`
--
ALTER TABLE `social_logins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sub_orders`
--
ALTER TABLE `sub_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tax_groups`
--
ALTER TABLE `tax_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `uoms`
--
ALTER TABLE `uoms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `variant_galleries`
--
ALTER TABLE `variant_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `vendor_bank_accounts`
--
ALTER TABLE `vendor_bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vendor_documents`
--
ALTER TABLE `vendor_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `addresses_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attribute_values`
--
ALTER TABLE `attribute_values`
  ADD CONSTRAINT `variant_option_values_option_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `blog_posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `shopping_carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_category_id_foreign` FOREIGN KEY (`parent_category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD CONSTRAINT `category_attributes_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_attributes_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_attribute_values`
--
ALTER TABLE `category_attribute_values`
  ADD CONSTRAINT `category_attribute_values_attribute_value_id_foreign` FOREIGN KEY (`attribute_value_id`) REFERENCES `attribute_values` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_attribute_values_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_tag`
--
ALTER TABLE `category_tag`
  ADD CONSTRAINT `category_tag_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `category_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_shipping_address_id_foreign` FOREIGN KEY (`shipping_address_id`) REFERENCES `addresses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_sub_order_id_foreign` FOREIGN KEY (`sub_order_id`) REFERENCES `sub_orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_promotions`
--
ALTER TABLE `order_promotions`
  ADD CONSTRAINT `order_promotions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_promotions_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payout_requests`
--
ALTER TABLE `payout_requests`
  ADD CONSTRAINT `payout_requests_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_hsn_sac_id_foreign` FOREIGN KEY (`hsn_sac_id`) REFERENCES `hsn_sacs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_tax_group_id_foreign` FOREIGN KEY (`tax_group_id`) REFERENCES `tax_groups` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_uom_id_foreign` FOREIGN KEY (`uom_id`) REFERENCES `uoms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD CONSTRAINT `product_variant_values_option_value_id_foreign` FOREIGN KEY (`attribute_value_id`) REFERENCES `attribute_values` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variant_values_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_categories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_galleries`
--
ALTER TABLE `product_galleries`
  ADD CONSTRAINT `product_galleries_attribute_value_id_foreign` FOREIGN KEY (`attribute_value_id`) REFERENCES `attribute_values` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_galleries_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_tag`
--
ALTER TABLE `product_tag`
  ADD CONSTRAINT `product_tag_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variant_images`
--
ALTER TABLE `product_variant_images`
  ADD CONSTRAINT `product_variant_images_product_gallery_id_foreign` FOREIGN KEY (`product_gallery_id`) REFERENCES `product_galleries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variant_images_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `promotions_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotion_categories`
--
ALTER TABLE `promotion_categories`
  ADD CONSTRAINT `promotion_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promotion_categories_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotion_products`
--
ALTER TABLE `promotion_products`
  ADD CONSTRAINT `promotion_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promotion_products_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotion_rules`
--
ALTER TABLE `promotion_rules`
  ADD CONSTRAINT `promotion_rules_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  ADD CONSTRAINT `refund_transactions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `refund_transactions_return_request_id_foreign` FOREIGN KEY (`return_request_id`) REFERENCES `return_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_requests`
--
ALTER TABLE `return_requests`
  ADD CONSTRAINT `return_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_requests_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_requests_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_requests_reason_id_foreign` FOREIGN KEY (`reason_id`) REFERENCES `return_reasons` (`id`),
  ADD CONSTRAINT `return_requests_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_request_items`
--
ALTER TABLE `return_request_items`
  ADD CONSTRAINT `return_request_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_request_items_return_request_id_foreign` FOREIGN KEY (`return_request_id`) REFERENCES `return_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_request_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_shipments`
--
ALTER TABLE `return_shipments`
  ADD CONSTRAINT `return_shipments_return_request_id_foreign` FOREIGN KEY (`return_request_id`) REFERENCES `return_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_status_history`
--
ALTER TABLE `return_status_history`
  ADD CONSTRAINT `return_status_history_return_request_id_foreign` FOREIGN KEY (`return_request_id`) REFERENCES `return_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shipments_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shopping_carts`
--
ALTER TABLE `shopping_carts`
  ADD CONSTRAINT `shopping_carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `states`
--
ALTER TABLE `states`
  ADD CONSTRAINT `states_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stores`
--
ALTER TABLE `stores`
  ADD CONSTRAINT `stores_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_orders`
--
ALTER TABLE `sub_orders`
  ADD CONSTRAINT `sub_orders_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `variant_galleries`
--
ALTER TABLE `variant_galleries`
  ADD CONSTRAINT `variant_galleries_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_bank_accounts`
--
ALTER TABLE `vendor_bank_accounts`
  ADD CONSTRAINT `vendor_bank_accounts_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_documents`
--
ALTER TABLE `vendor_documents`
  ADD CONSTRAINT `vendor_documents_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `wallet_transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist_items`
--
ALTER TABLE `wishlist_items`
  ADD CONSTRAINT `wishlist_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_items_wishlist_id_foreign` FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
