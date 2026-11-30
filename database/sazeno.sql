-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2026 at 01:51 PM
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
-- Database: `sazeno`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `excerpt`, `content`, `image`, `status`, `created_at`) VALUES
(1, 'مدیریت هزینه در پروژه های ساختمانی', 'cost-management', 'خلاصه مقاله', 'متن کامل مقاله', NULL, 1, '2026-06-25 14:13:14'),
(2, 'افزایش فروش پروژه های ساختمانی', 'sales-growth', 'خلاصه مقاله', 'متن کامل مقاله', NULL, 1, '2026-06-25 14:13:14'),
(3, 'تبلیغات موثر در صنعت ساز و ساخت', 'create-marketing', 'ساز و ساخت خلاصه', 'ساز و ساخت کامل شده', '1782484299_8233.png', 1, '2026-06-25 14:13:14');

-- --------------------------------------------------------

--
-- Table structure for table `consultations`
--

CREATE TABLE `consultations` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','reviewed','done') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `consultations`
--

INSERT INTO `consultations` (`id`, `fullname`, `phone`, `message`, `status`, `created_at`) VALUES
(1, 'طاها روانخواه', '09388290165', 'سلام داپش', 'reviewed', '2026-06-26 11:46:15'),
(2, 'بیلی بیلی', '09916614756', 'سلام بیلیبیلیل', 'done', '2026-06-26 13:17:03');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `title`, `description`, `image`, `status`, `created_at`) VALUES
(1, 'پروژه مسکونی الف', 'تحلیل مالی و توسعه فروش', '', 1, '2026-06-25 14:05:36'),
(2, 'پروژه تجاری ب', 'مدیریت هزینه پروژه', '', 1, '2026-06-25 14:05:36'),
(3, 'پروژه عمرانی ج', 'تبلیغات و توسعه برند', '', 1, '2026-06-25 14:05:36'),
(4, 'مجتمع لوکس تیک', 'درخشش زیبایی در ساختمان', '1782483984_4125.png', 1, '2026-06-25 14:08:39');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `sort_order`, `status`, `created_at`) VALUES
(1, 'تبلیغات تخصصی', 'برنامه ریزی و اجرای کمپین های تبلیغاتی', '📢', 0, 1, '2026-06-25 14:00:09'),
(2, 'بهینه سازی مالی', 'افزایش سودآوری و کاهش هزینه ها', '💰', 0, 1, '2026-06-25 14:00:09'),
(3, 'تحلیل پروژه', 'تحلیل فرصت ها و ریسک های پروژه', '📊', 0, 1, '2026-06-25 14:00:09'),
(4, 'مدیریت هزینه', 'کنترل بودجه و منابع پروژه', '🏗️', 0, 1, '2026-06-25 14:00:09'),
(5, 'توسعه فروش', 'افزایش نرخ تبدیل و فروش', '📈', 0, 1, '2026-06-25 14:00:09'),
(6, 'مشاوره تخصصی', 'ارائه راهکارهای اجرایی', '🎯', 0, 1, '2026-06-25 14:00:09'),
(7, 'هوش مصنوعی مجتمع', 'تحلیل و پیش بینی پروژه با هوشواره', '🐱‍🏍', 0, 1, '2026-06-25 14:03:15');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) DEFAULT NULL,
  `setting_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_title', 'سازه نو'),
(2, 'phone', '09916614756'),
(3, 'email', 'info@sazeno.ir'),
(4, 'address', 'گیلان - رشت'),
(5, 'footer_text', 'تمامی حقوق محفوظ است.'),
(7, 'meta_description', 'راهکارهای تخصصی تبلیغات، بهینه سازی مالی و توسعه پروژه های ساخت و ساز');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `position_name` varchar(255) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `fullname`, `position_name`, `comment`, `status`, `created_at`) VALUES
(1, 'علی رضایی', 'مدیر پروژه', 'همکاری بسیار خوبی داشتیم.', 1, '2026-06-25 14:10:32'),
(2, 'رضا کریمی', 'سرمایه گذار', 'پیشنهادهای تیم بسیار کاربردی بود.', 1, '2026-06-25 14:10:32'),
(3, 'مهدی محمدی', 'کارفرما', 'از نتیجه همکاری رضایت کامل دارم.', 1, '2026-06-25 14:10:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','editor') DEFAULT 'editor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `created_at`) VALUES
(2, 'Administrator', 'admin@sazeno.com', '$2y$10$pLNyzlm..DRaD.dkY6saCuZ2vfoI36fL4gbWh1zMYumcRpsagkRHS', 'admin', '2026-06-26 12:36:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
