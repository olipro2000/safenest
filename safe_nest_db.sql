-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 17, 2026 at 09:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `safe_nest_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(2, 1, 'failed_login', 'Failed login attempt', '::1', '2026-02-17 16:30:06'),
(3, 1, 'failed_login', 'Failed login attempt', '::1', '2026-02-17 16:30:56'),
(4, 1, 'failed_login', 'Failed login attempt', '::1', '2026-02-17 16:59:37'),
(5, 1, 'failed_login', 'Failed login attempt', '::1', '2026-02-17 17:01:26'),
(6, 1, 'failed_login', 'Failed login attempt', '::1', '2026-02-17 17:01:50'),
(7, 1, 'failed_login', 'Failed login attempt', '::1', '2026-02-17 17:02:15'),
(8, 1, 'login', 'User logged in', '::1', '2026-02-17 17:06:10'),
(9, 1, 'export_impact', 'Exported impact metrics to CSV', '::1', '2026-02-17 17:06:29'),
(10, 1, 'add_hero_slide', 'Added hero slide: couple counceling', '::1', '2026-02-17 17:20:05'),
(11, 1, 'add_hero_slide', 'Added hero slide: family trianing', '::1', '2026-02-17 17:23:16'),
(12, 1, 'edit_hero_slide', 'Edited hero slide: family training', '::1', '2026-02-17 17:24:57'),
(13, 1, 'add_blog_post', 'Added blog post: family of olipro is greateful for our help', '::1', '2026-02-17 17:38:56'),
(14, 1, 'edit_blog_post', 'Edited blog post: family of olipro is greateful for our help', '::1', '2026-02-17 17:48:51'),
(15, 1, 'add_blog_post', 'Added blog post: pfeniwepfnef', '::1', '2026-02-17 17:59:56'),
(16, 1, 'delete_blog_post', 'Deleted blog post ID: 3', '::1', '2026-02-17 18:01:11'),
(17, 1, 'add_blog_post', 'Added blog post: family of olipro is greateful for our help', '::1', '2026-02-17 18:01:35'),
(18, 1, 'edit_blog_post', 'Edited blog post: family of olipro is greateful for our help', '::1', '2026-02-17 18:02:17'),
(19, 1, 'add_impact_metric', 'Added impact metric: families', '::1', '2026-02-17 18:03:22'),
(20, 1, 'add_impact_metric', 'Added impact metric: children protection', '::1', '2026-02-17 18:04:01'),
(21, 1, 'add_impact_metric', 'Added impact metric: children protection', '::1', '2026-02-17 18:04:24'),
(22, 1, 'add_impact_metric', 'Added impact metric: therapy', '::1', '2026-02-17 18:04:55'),
(23, 1, 'add_program', 'Added program: children protection', '::1', '2026-02-17 18:11:01'),
(24, 1, 'add_program', 'Added program: family counseling', '::1', '2026-02-17 18:14:15'),
(25, 1, 'add_program', 'Added program: family traing', '::1', '2026-02-17 18:16:02'),
(26, 1, 'add_case', 'Added case: CASE-1771353006', '::1', '2026-02-17 18:30:07'),
(27, 1, 'add_donation', 'Added donation: 10000 RWF', '::1', '2026-02-17 18:33:04'),
(28, 1, 'add_donation', 'Added donation: 200 USD', '::1', '2026-02-17 18:33:53'),
(29, 1, 'add_partner', 'Added partner: olivierprotech', '::1', '2026-02-17 18:42:07'),
(30, 1, 'add_partner', 'Added partner: kumucyo', '::1', '2026-02-17 19:21:05'),
(31, 1, 'add_partner', 'Added partner: sala', '::1', '2026-02-17 19:22:15'),
(32, 1, 'add_partner', 'Added partner: t', '::1', '2026-02-17 19:22:42'),
(33, 1, 'add_partner', 'Added partner: safe nest', '::1', '2026-02-17 19:40:16'),
(34, 1, 'edit_partner', 'Edited partner: safe nest', '::1', '2026-02-17 19:40:26'),
(35, 1, 'edit_page', 'Edited page: About Us', '::1', '2026-02-17 20:21:58'),
(36, 1, 'edit_page', 'Edited page: About Us', '::1', '2026-02-17 20:23:08');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `excerpt` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `author_id` int(11) NOT NULL,
  `is_published` tinyint(1) DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `content`, `excerpt`, `image`, `author_id`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(4, 'pfeniwepfnef', 'dklnvkvlsdv', 'dvksdnd\r\nbv\'nfvk\'fnVpsfvnnnnnndvnd\r\nvknsv kV nvevdnvpvsndkv\r\nsdvknvd\r\nvs\r\ndvv ', '', 'blog_1771351196.png', 1, 1, '2026-02-17 18:59:56', '2026-02-17 17:59:56', '2026-02-17 17:59:56'),
(5, 'family of olipro is greateful for our help', 'm.c', 'we visited our new weds and are happy of our help  ', '', 'blog_1771351295.png', 1, 1, '2026-02-17 19:01:35', '2026-02-17 18:01:35', '2026-02-17 18:02:17');

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `id` int(11) NOT NULL,
  `case_number` varchar(50) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_phone` varchar(20) DEFAULT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `case_type` enum('counseling','child_protection','family_support','other') NOT NULL,
  `status` enum('open','in_progress','closed','follow_up') DEFAULT 'open',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `assigned_to` int(11) DEFAULT NULL,
  `notes_encrypted` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`id`, `case_number`, `client_name`, `client_phone`, `client_email`, `case_type`, `status`, `priority`, `assigned_to`, `notes_encrypted`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'CASE-1771353006', 'olipro', '0798526218', 'irakozeolivier2023@gmail.com', 'child_protection', 'open', 'high', 1, 'SkEvOUh0aVJuc1ExaG0renNIa3VERnpranJIaC92bkd4RDFTMTU2bmFsdVdraEJGdEhxKzF2NDNOb1VTZGlrUUk4aGd3emo2VGRnRHVzK2E2NTQ3WEE9PTo6MRQ0Eq90lYHnpupSLDVh7w==', 1, '2026-02-17 18:30:07', '2026-02-17 18:30:07');

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `name`, `email`, `phone`, `subject`, `message`, `ip_address`, `is_read`, `created_at`) VALUES
(1, 'irakoze olivier', 'irakozeolivier2023@gmail.com', '0798526218', 'donations', 'help me out', '::1', 1, '2026-02-17 18:21:46');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(11) NOT NULL,
  `donor_name` varchar(100) NOT NULL,
  `donor_email` varchar(100) DEFAULT NULL,
  `donor_phone` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'RWF',
  `donation_type` enum('one_time','monthly','annual') DEFAULT 'one_time',
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `donated_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `donor_name`, `donor_email`, `donor_phone`, `amount`, `currency`, `donation_type`, `payment_method`, `reference_number`, `notes`, `donated_at`, `created_at`) VALUES
(4, 'olipro', 'irakozeolivier2023@gmail.com', '0784682945', 10000.00, 'RWF', 'one_time', 'mtn-momo', '0784682945', 'simple', '2026-02-17 19:31:00', '2026-02-17 18:33:04'),
(5, 'dad', 'irakozeolivier2000@gmail.com', '0784682945', 200.00, 'USD', 'one_time', 'mtn-momo', '0784682945', 'friend', '2026-02-17 19:33:00', '2026-02-17 18:33:53');

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link_text` varchar(100) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `title`, `subtitle`, `image`, `link_text`, `link_url`, `display_order`, `is_active`, `created_at`) VALUES
(1, 'couple counceling', '', 'hero_1771348805.png', '', '', 1, 1, '2026-02-17 17:20:05'),
(2, 'family training', '', 'hero_1771348996.png', '', '', 2, 1, '2026-02-17 17:23:16');

-- --------------------------------------------------------

--
-- Table structure for table `impact_metrics`
--

CREATE TABLE `impact_metrics` (
  `id` int(11) NOT NULL,
  `metric_name` varchar(100) NOT NULL,
  `metric_value` int(11) NOT NULL,
  `metric_type` enum('families_helped','children_protected','counseling_sessions','programs_run','other') NOT NULL,
  `description` text DEFAULT NULL,
  `recorded_at` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `impact_metrics`
--

INSERT INTO `impact_metrics` (`id`, `metric_name`, `metric_value`, `metric_type`, `description`, `recorded_at`, `created_at`, `updated_at`) VALUES
(5, 'families', 230, 'families_helped', 'helped out with in the first month', '2026-02-17', '2026-02-17 18:03:22', '2026-02-17 18:03:22'),
(6, 'children protection', 128, 'children_protected', 'children protection', '2026-02-17', '2026-02-17 18:04:01', '2026-02-17 18:04:01'),
(7, 'children protection', 2, 'children_protected', 'vdl', '2026-02-17', '2026-02-17 18:04:24', '2026-02-17 18:04:24'),
(8, 'therapy', 34, 'counseling_sessions', 'fvksvnvs;vns', '2026-02-17', '2026-02-17 18:04:55', '2026-02-17 18:04:55');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `image`, `meta_description`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Home', 'home', '<h1>Welcome to Safe Nest Family</h1><p>Building stronger families in Rwanda.</p>', NULL, NULL, 1, '2026-02-17 16:23:47', '2026-02-17 16:23:47'),
(2, 'About Us', 'about', 'About Safe Nest Family We are dedicated to family counseling and child protection. About Safe Nest Family We are dedicated to family counseling and child protection. About Safe Nest Family We are dedicated to family counseling and child protection. About Safe Nest Family We are dedicated to family counseling and child protection.', 'page_1771359718.jpeg', NULL, 1, '2026-02-17 16:23:47', '2026-02-17 20:23:08');

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `name`, `logo`, `website`, `display_order`, `is_active`, `created_at`) VALUES
(1, 'olivierprotech', 'partner_1771353727.jpg', '', 1, 1, '2026-02-17 18:42:07'),
(2, 'kumucyo', 'partner_1771356065.jpeg', '', 2, 1, '2026-02-17 19:21:05'),
(3, 'sala', 'partner_1771356135.png', '', 3, 1, '2026-02-17 19:22:15'),
(4, 't', 'partner_1771356162.jpg', '', 4, 1, '2026-02-17 19:22:42'),
(5, 'safe nest', 'partner_1771357216.jpeg', '', 1, 1, '2026-02-17 19:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `title`, `slug`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'children protection', 'cp', 'children protection by all means necessary', 'program_1771351861.jpg', 1, '2026-02-17 18:11:01', '2026-02-17 18:11:01'),
(5, 'family counseling', 'fm', 'therapy seccions and other essential help', NULL, 1, '2026-02-17 18:14:15', '2026-02-17 18:14:15'),
(6, 'family traing', 'fm2', 'training families to live in hamony', NULL, 1, '2026-02-17 18:16:01', '2026-02-17 18:16:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('super_admin','admin','counselor','viewer') DEFAULT 'viewer',
  `is_active` tinyint(1) DEFAULT 1,
  `failed_login_attempts` int(11) DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `is_active`, `failed_login_attempts`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@safenest.rw', '$2y$10$3LSUJZqNH24mVIXeEKr/Qu4qtbnbVUofZxuCzTRssIorWVU60ZR3C', 'System Administrator', 'super_admin', 1, 0, '2026-02-17 18:06:10', '2026-02-17 16:23:47', '2026-02-17 17:06:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_published` (`is_published`,`published_at`);

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `case_number` (`case_number`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_case_number` (`case_number`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_assigned_to` (`assigned_to`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_donated_at` (`donated_at`),
  ADD KEY `idx_donor_email` (`donor_email`);

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `impact_metrics`
--
ALTER TABLE `impact_metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_metric_type` (`metric_type`),
  ADD KEY `idx_recorded_at` (`recorded_at`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `impact_metrics`
--
ALTER TABLE `impact_metrics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cases`
--
ALTER TABLE `cases`
  ADD CONSTRAINT `cases_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cases_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
