-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2024 at 04:40 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `asia_super`
--

-- --------------------------------------------------------

--
-- Table structure for table `careers`
--

CREATE TABLE `careers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `companyName` varchar(255) NOT NULL,
  `jobCategory` varchar(255) DEFAULT NULL,
  `designation` varchar(255) NOT NULL,
  `yachtSize` varchar(255) NOT NULL,
  `yachtType` varchar(255) NOT NULL,
  `duration` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `offeredSalary` varchar(255) NOT NULL,
  `expirationDate` datetime DEFAULT NULL,
  `experience` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `requirements` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `careers`
--

INSERT INTO `careers` (`id`, `title`, `companyName`, `jobCategory`, `designation`, `yachtSize`, `yachtType`, `duration`, `location`, `offeredSalary`, `expirationDate`, `experience`, `gender`, `qualification`, `description`, `requirements`, `created_at`, `updated_at`) VALUES
(1, 'software', '360 Synergytech', NULL, 'Cheif_steward', '85-114m', 'sailing', '5', 'Ohio', '1200', '2024-12-05 00:00:00', '2', 'Female', 'MASTER IN ENGLISH', '<p>test description</p>', '<p>test requiremnt</p>', '2024-12-05 06:16:49', '2024-12-05 06:16:49'),
(2, 'software', '360 Synergytech', NULL, 'Cheif_steward', 'YachtSize: YachtSize: 85-114m', 'sailing', '8', 'Ohio', '1200', '2024-12-03 00:00:00', 'Experience: Experience: 2 Year(s) Year(s)', 'Female', 'Qualifications: Qualifications: MASTER IN ENGLISH', '<p>test description</p>', '<p>test requiremnt</p>', '2024-12-05 06:56:18', '2024-12-05 07:05:20'),
(4, 'test1', '360 Synergytech', NULL, 'Captain', '0-24m', 'motor', '10', 'Ohio', '1200', '2024-12-02 00:00:00', '2', 'Male', 'BS ENGLISH', '<p>as</p>', '<p>sa</p>', '2024-12-05 07:14:48', '2024-12-05 08:24:19');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `imageURL` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `description`, `imageURL`, `created_at`, `updated_at`) VALUES
(1, 'Yacht for sale', 'Sail the Seas of Elegance', 'http://192.168.0.135:8000/assets/images/category/1733405426_Untitled design (1).png', '2024-12-05 08:30:26', '2024-12-05 08:30:26'),
(2, 'Charter Yachts', 'Where Luxury Meets the Horizon', 'http://192.168.0.135:8000/assets/images/category/1733405516_demo.png', '2024-12-05 08:31:56', '2024-12-05 08:31:56');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `enquiry` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `phone`, `subject`, `enquiry`, `created_at`, `updated_at`) VALUES
(1, 'Muhammad Taha', 'tahasheikh682@gmail.com', NULL, 'Custmoization', 'test', '2024-12-05 07:34:29', '2024-12-05 07:34:29');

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
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `imageURL` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `imageURL`, `created_at`, `updated_at`) VALUES
(2, 'http://127.0.0.1:8000/assets/images/gallery/1733394553_gallery_img8.png', '2024-12-05 05:29:13', '2024-12-05 05:29:13'),
(3, 'http://127.0.0.1:8000/assets/images/gallery/1733394553_gallery_img7.png', '2024-12-05 05:29:13', '2024-12-05 05:29:13'),
(4, 'http://127.0.0.1:8000/assets/images/gallery/1733394553_gallery_img6.png', '2024-12-05 05:29:13', '2024-12-05 05:29:13'),
(5, 'http://127.0.0.1:8000/assets/images/gallery/1733394553_gallery_img5.png', '2024-12-05 05:29:13', '2024-12-05 05:29:13'),
(6, 'http://127.0.0.1:8000/assets/images/gallery/1733394553_gallery_img4.png', '2024-12-05 05:29:13', '2024-12-05 05:29:13');

-- --------------------------------------------------------

--
-- Table structure for table `job_submissions`
--

CREATE TABLE `job_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `resumeURL` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(5, '2024_10_21_164746_create_product_table', 1),
(6, '2024_10_21_183004_create_categories_table', 1),
(7, '2024_10_23_123000_create_reach_outs_table', 1),
(8, '2024_10_23_134656_create_galleries_table', 1),
(9, '2024_10_23_141807_create_videos_table', 1),
(10, '2024_10_23_185149_add_category_id_foreign_key_to_products_table', 1),
(11, '2024_10_24_131505_add_thumbnail_for_videos_table', 1),
(12, '2024_11_04_115544_create_jobs_table', 1),
(13, '2024_11_06_153208_create_job_submissions_table', 1),
(14, '2024_11_11_131259_create_recruiting_crews_table', 1),
(15, '2024_11_19_170911_create_properties_table', 1),
(16, '2024_12_05_123303_create_contact_us_table', 2),
(17, '2024_11_19_170919_create_properties_table', 3),
(18, '2024_11_19_171919_create_properties_table', 4);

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
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `categoryID` bigint(20) UNSIGNED DEFAULT NULL,
  `displayedDescription` text DEFAULT NULL,
  `exteriorDesignDescription` text DEFAULT NULL,
  `amenitiesDescription` text DEFAULT NULL,
  `interiorDesignDescription` text DEFAULT NULL,
  `toysAndTendersDescription` text DEFAULT NULL,
  `imageURL` text DEFAULT NULL,
  `price` int(10) UNSIGNED DEFAULT NULL,
  `guests` int(10) UNSIGNED DEFAULT NULL,
  `cabins` int(10) UNSIGNED DEFAULT NULL,
  `crew` int(10) UNSIGNED DEFAULT NULL,
  `year` int(10) UNSIGNED DEFAULT NULL,
  `length` varchar(255) DEFAULT NULL,
  `beam` varchar(255) DEFAULT NULL,
  `draft` varchar(255) DEFAULT NULL,
  `cruisingSpeed` varchar(255) DEFAULT NULL,
  `builder` varchar(255) DEFAULT NULL,
  `navalArchitect` varchar(255) DEFAULT NULL,
  `exteriorDesigner` varchar(255) DEFAULT NULL,
  `interiorDesigner` varchar(255) DEFAULT NULL,
  `hullMaterial` varchar(255) DEFAULT NULL,
  `superstructureMaterial` varchar(255) DEFAULT NULL,
  `grossTonnage` int(10) UNSIGNED DEFAULT NULL,
  `deckMaterial` varchar(255) DEFAULT NULL,
  `hotProduct` int(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `title`, `categoryID`, `displayedDescription`, `exteriorDesignDescription`, `amenitiesDescription`, `interiorDesignDescription`, `toysAndTendersDescription`, `imageURL`, `price`, `guests`, `cabins`, `crew`, `year`, `length`, `beam`, `draft`, `cruisingSpeed`, `builder`, `navalArchitect`, `exteriorDesigner`, `interiorDesigner`, `hullMaterial`, `superstructureMaterial`, `grossTonnage`, `deckMaterial`, `hotProduct`, `created_at`, `updated_at`) VALUES
(3, 'Prod9', 1, 'Hello this is displayedDescription', 'Hello this is exteriorDesignDescription', 'Hello this is amenitiesDescription', 'Hello this is interiorDesignDescription', 'Hello this is toysAndTendersDescription', 'http://192.168.0.135:8000/assets/images/product/1733409563_burgermenu.png,http://192.168.0.135:8000/assets/images/product/1733409563_logo.png', 12345, 25, 2, 1, 2024, 'Hello this is length', 'Hello this is beam', 'Hello this is draft', 'Hello this is cruisingSpeed', 'Hello this is builder', 'Hello this is navalArchitect', 'Hello this is exteriorDesigner', 'Hello this is interiorDesigner', 'Hello this is hullMaterial', 'Hello this is superstructureMaterial', 5, 'Hello this is deckMaterial', 0, '2024-12-05 09:39:23', '2024-12-05 09:39:23'),
(4, 'Prod9', 1, 'Hello this is displayedDescription', 'Hello this is exteriorDesignDescription', 'Hello this is amenitiesDescription', 'Hello this is interiorDesignDescription', 'Hello this is toysAndTendersDescription', 'http://192.168.0.135:8000/assets/images/product/1733409757_burgermenu.png,http://192.168.0.135:8000/assets/images/product/1733409757_logo.png', 12345, 25, 2, 1, 2024, 'Hello this is length', 'Hello this is beam', 'Hello this is draft', 'Hello this is cruisingSpeed', 'Hello this is builder', 'Hello this is navalArchitect', 'Hello this is exteriorDesigner', 'Hello this is interiorDesigner', 'Hello this is hullMaterial', 'Hello this is superstructureMaterial', 5, 'Hello this is deckMaterial', 0, '2024-12-05 09:42:37', '2024-12-05 09:42:37'),
(5, 'Prod10', 1, 'Hello this is displayedDescription', '<p>asd</p>', 'Hello this is amenitiesDescription', 'Hello this is interiorDesignDescription', 'Hello this is toysAndTendersDescription', 'http://192.168.0.135:8000/assets/images/product/1733418810_gallery_img7.png,http://192.168.0.135:8000/assets/images/product/1733418810_gallery_img6.png', 12345, 25, 2, 1, 2024, 'Hello this is length', 'Hello this is beam', 'Hello this is draft', 'Hello this is cruisingSpeed', 'Hello this is builder', 'Hello this is navalArchitect', 'Hello this is exteriorDesigner', 'Hello this is interiorDesigner', 'Hello this is hullMaterial', 'Hello this is superstructureMaterial', 5, 'Hello this is deckMaterial', 1, '2024-12-05 09:43:51', '2024-12-05 12:13:30'),
(6, 'test', 2, '1', '<p>sasasa</p>', '1', '1', '1', 'http://192.168.0.135:8000/assets/images/product/1733410070_gallery_img6.png,http://192.168.0.135:8000/assets/images/product/1733410070_gallery_img5.png,http://192.168.0.135:8000/assets/images/product/1733410070_gallery_img4.png', 12, 1, 1, 1, 1, '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', 1, '1', 1, '2024-12-05 09:47:50', '2024-12-05 09:47:50'),
(7, 'test', 2, '1', '<p>das</p>', '1', '1', '1', 'http://192.168.0.135:8000/assets/images/product/1733410086_gallery_img6.png,http://192.168.0.135:8000/assets/images/product/1733410086_gallery_img5.png,http://192.168.0.135:8000/assets/images/product/1733410086_gallery_img4.png', 12, 1, 1, 1, 1, '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', 1, '1', 1, '2024-12-05 09:48:06', '2024-12-05 09:48:06'),
(8, 'test', 1, '1', '<p>dfsfsddf</p>', '1', '1', '1', 'http://192.168.0.135:8000/assets/images/product/1733412941_gallery_img1.png,http://192.168.0.135:8000/assets/images/product/1733412941_gallery_img8.png,http://192.168.0.135:8000/assets/images/product/1733412941_gallery_img7.png,http://192.168.0.135:8000/assets/images/product/1733412941_gallery_img6.png', 1, 1, 1, 1, 1, '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', 1, '1', 1, '2024-12-05 10:35:41', '2024-12-05 10:35:41'),
(10, 'Prod8', 1, 'Hello this is displayedDescription', '<p>sa</p>', 'Hello this is amenitiesDescription', 'Hello this is interiorDesignDescription', 'Hello this is toysAndTendersDescription', 'http://192.168.0.135:8000/assets/images/product/1733418397_gallery_img1.png,http://192.168.0.135:8000/assets/images/product/1733418397_gallery_img8.png', 12345, 25, 2, 1, 2024, 'Hello this is length', 'Hello this is beam', 'Hello this is draft', 'Hello this is cruisingSpeed', 'Hello this is builder', 'Hello this is navalArchitect', 'Hello this is exteriorDesigner', 'Hello this is interiorDesigner', 'Hello this is hullMaterial', 'Hello this is superstructureMaterial', 5, 'Hello this is deckMaterial', 1, '2024-12-05 12:06:37', '2024-12-05 12:06:37'),
(11, 'taha 1', 1, 'Hello this is displayedDescription', '<p>test description</p>', 'Hello this is amenitiesDescription', 'Hello this is interiorDesignDescription', 'Hello this is toysAndTendersDescription', 'http://192.168.0.135:8000/assets/images/product/1733419636_gallery_img1.png,http://192.168.0.135:8000/assets/images/product/1733419636_gallery_img5.png,http://192.168.0.135:8000/assets/images/product/1733419636_gallery_img3.png', 12345, 25, 2, 1, 2024, 'Hello this is length', 'Hello this is beam', 'Hello this is draft', 'Hello this is cruisingSpeed', 'Hello this is builder', 'Hello this is navalArchitect', 'Hello this is exteriorDesigner', 'Hello this is interiorDesigner', 'Hello this is hullMaterial', 'Hello this is superstructureMaterial', 5, 'Hello this is deckMaterial', 1, '2024-12-05 12:27:16', '2024-12-05 12:27:16'),
(12, 'Prod19', 1, 'Hello this is displayedDescription', '<p>test</p>', 'Hello this is amenitiesDescription', 'Hello this is interiorDesignDescription', 'Hello this is toysAndTendersDescription', 'http://192.168.0.135:8000/assets/images/product/1733419710_gallery_img1.png,http://192.168.0.135:8000/assets/images/product/1733419710_gallery_img4.png', 12345, 25, 2, 1, 2024, 'Hello this is length', 'Hello this is beam', 'Hello this is draft', 'Hello this is cruisingSpeed', 'Hello this is builder', 'Hello this is navalArchitect', 'Hello this is exteriorDesigner', 'Hello this is interiorDesigner', 'Hello this is hullMaterial', 'Hello this is superstructureMaterial', 5, 'Hello this is deckMaterial', 1, '2024-12-05 12:28:30', '2024-12-05 12:28:30');

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `year_built` int(11) DEFAULT NULL,
  `living_area_sqft` int(11) DEFAULT NULL,
  `bedrooms` int(11) DEFAULT NULL,
  `bathrooms` int(11) DEFAULT NULL,
  `no_of_units` int(11) DEFAULT NULL,
  `last_sale_date` date DEFAULT NULL,
  `property_vacant` tinyint(1) NOT NULL DEFAULT 0,
  `mail_vacant` tinyint(1) NOT NULL DEFAULT 0,
  `owner_name` varchar(255) DEFAULT NULL,
  `apn` varchar(255) DEFAULT NULL,
  `owner_type` varchar(255) DEFAULT NULL,
  `ownership_length` varchar(255) DEFAULT NULL,
  `owner_occupied` tinyint(1) NOT NULL DEFAULT 0,
  `skiped_traced` tinyint(1) NOT NULL DEFAULT 0,
  `opt_out` tinyint(1) NOT NULL DEFAULT 0,
  `estimated_rent` varchar(255) DEFAULT NULL,
  `updated_on` timestamp NULL DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `estimated_value` varchar(255) DEFAULT NULL,
  `confidence_score` varchar(255) DEFAULT NULL,
  `estimated_equity` varchar(255) DEFAULT NULL,
  `imageURL` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `year_built`, `living_area_sqft`, `bedrooms`, `bathrooms`, `no_of_units`, `last_sale_date`, `property_vacant`, `mail_vacant`, `owner_name`, `apn`, `owner_type`, `ownership_length`, `owner_occupied`, `skiped_traced`, `opt_out`, `estimated_rent`, `updated_on`, `capacity`, `address`, `estimated_value`, `confidence_score`, `estimated_equity`, `imageURL`, `created_at`, `updated_at`) VALUES
(1, 2005, 1500, 3, 2, 1, '2022-01-01', 0, 0, 'test name', '12345', 'Individual', '10', 0, 0, 0, '1200', '2023-12-31 19:00:00', 2, 'test address', '300000', '120', '120', 'http://192.168.0.135:8000/assets/images/product/1733491248_Untitled design (1).png,http://192.168.0.135:8000/assets/images/product/1733491248_demo.png,http://192.168.0.135:8000/assets/images/product/1733491248_download.jfif', '2024-12-06 08:20:48', '2024-12-06 10:57:26'),
(3, 1122, 1122, 1122, 2, 1, '2022-01-01', 1, 1, 'test name', '12345', 'Individual', '10', 1, 1, 1, '1200', '2023-12-31 19:00:00', 2, 'test address', '120', '120', '120', 'http://192.168.0.135:8000/assets/images/properties/1733757230_Untitled design (1).png,http://192.168.0.135:8000/assets/images/properties/1733757230_demo.png', '2024-12-06 08:46:54', '2024-12-09 10:13:51');

-- --------------------------------------------------------

--
-- Table structure for table `reach_outs`
--

CREATE TABLE `reach_outs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reach_outs`
--

INSERT INTO `reach_outs` (`id`, `address`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(4, '375 Airline Housing Society Lahore', 'tahasheikh682@gmail.com', '03114315611', '2024-12-05 12:30:40', '2024-12-05 12:30:40');

-- --------------------------------------------------------

--
-- Table structure for table `recruiting_crews`
--

CREATE TABLE `recruiting_crews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `positions` longtext NOT NULL,
  `skills` longtext NOT NULL,
  `yachtType` varchar(255) NOT NULL,
  `yachtOperation` varchar(255) NOT NULL,
  `yachtName` varchar(255) NOT NULL,
  `yachtSize` varchar(255) NOT NULL,
  `idealStartDate` datetime NOT NULL,
  `basis` varchar(255) NOT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `preferredTCNOffice` varchar(255) DEFAULT NULL,
  `yourName` varchar(255) NOT NULL,
  `yourEmail` varchar(255) NOT NULL,
  `yourPhone` varchar(255) NOT NULL,
  `yourLocation` varchar(255) DEFAULT NULL,
  `yourMessage` longtext DEFAULT NULL,
  `newsUpdation` tinyint(1) NOT NULL DEFAULT 0,
  `acceptPrivacyPolicy` tinyint(1) NOT NULL DEFAULT 0,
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

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `videoURL` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `careers`
--
ALTER TABLE `careers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact_us_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_submissions`
--
ALTER TABLE `job_submissions`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_categoryid_foreign` (`categoryID`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reach_outs`
--
ALTER TABLE `reach_outs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recruiting_crews`
--
ALTER TABLE `recruiting_crews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `careers`
--
ALTER TABLE `careers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `job_submissions`
--
ALTER TABLE `job_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reach_outs`
--
ALTER TABLE `reach_outs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `recruiting_crews`
--
ALTER TABLE `recruiting_crews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_categoryid_foreign` FOREIGN KEY (`categoryID`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
