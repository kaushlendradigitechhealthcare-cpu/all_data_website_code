-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2026 at 12:41 PM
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
-- Database: `admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `admin_id`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'Admin logged in', '::1', '2026-09-23 12:00:23'),
(2, 1, 'Added testimonial: mohan', '::1', '2026-09-23 12:07:14'),
(3, 1, 'Admin logged out', '::1', '2026-09-23 12:53:44'),
(4, 1, 'Admin logged in', '::1', '2026-09-23 12:53:59'),
(5, 1, 'Deleted testimonial: mohan', '::1', '2026-09-23 13:05:11'),
(6, 1, 'Added gallery image: hero', '::1', '2026-09-23 13:05:42'),
(7, 1, 'Updated gallery image: hero', '::1', '2026-09-23 13:07:24'),
(8, 1, 'Updated gallery image: hero', '::1', '2026-09-23 13:09:51'),
(9, 1, 'Admin logged in', '::1', '2026-09-23 14:03:57'),
(10, 1, 'Admin logged in', '::1', '2026-09-23 16:47:17'),
(11, 1, 'Added service: test', '::1', '2026-09-23 16:47:51'),
(12, 1, 'Deleted service: test', '::1', '2026-09-23 16:59:51'),
(13, 1, 'Added service: test', '::1', '2026-09-23 17:14:57'),
(14, 1, 'Added blog: test', '::1', '2026-09-23 17:16:40'),
(15, 1, 'Admin logged out', '::1', '2026-09-23 17:17:51'),
(16, 1, 'Admin logged in', '::1', '2026-09-23 17:21:42'),
(17, 1, 'Updated blog: test', '::1', '2026-09-23 17:21:54'),
(18, 1, 'Updated blog: test', '::1', '2026-09-23 17:33:28'),
(19, 1, 'Deleted service: test', '::1', '2026-09-23 17:42:04'),
(20, 1, 'Updated blog: test', '::1', '2026-09-23 17:43:35'),
(21, 1, 'Updated blog: test', '::1', '2026-09-23 17:44:29'),
(22, 1, 'Deleted gallery image: hero', '::1', '2026-09-23 17:45:53'),
(23, 1, 'Added gallery image: m', '::1', '2026-09-23 17:46:17'),
(24, 1, 'Updated blog: test', '::1', '2026-09-23 17:54:10'),
(25, 1, 'Admin logged in', '::1', '2026-09-24 10:01:08'),
(26, 1, 'Deleted blog: test', '::1', '2026-09-24 10:02:22'),
(27, 1, 'Deleted gallery image: m', '::1', '2026-09-24 10:02:31'),
(28, 1, 'Added blog: test', '::1', '2026-09-24 10:32:55'),
(29, 1, 'Updated blog: test', '::1', '2026-09-24 10:33:10'),
(30, 1, 'Deleted blog: test', '::1', '2026-09-24 10:36:50'),
(31, 1, 'Added blog: test', '::1', '2026-09-24 10:48:01'),
(32, 1, 'Updated blog: test', '::1', '2026-09-24 10:48:09'),
(33, 1, 'Updated blog: test', '::1', '2026-09-24 10:54:54'),
(34, 1, 'Added service: test', '::1', '2026-09-24 10:55:30'),
(35, 1, 'Added gallery image: test', '::1', '2026-09-24 11:01:58'),
(36, 1, 'Added video: test', '::1', '2026-09-24 11:03:00'),
(37, 1, 'Marked enquiry #1 as read', '::1', '2026-09-24 11:20:06'),
(38, 1, 'Exported enquiries to CSV', '::1', '2026-09-24 11:20:27'),
(39, 1, 'Updated blog: test', '::1', '2026-09-24 11:22:37'),
(40, 1, 'Updated service: test', '::1', '2026-09-24 11:22:55'),
(41, 1, 'Updated service: test', '::1', '2026-09-24 11:24:48'),
(42, 1, 'Updated blog: test', '::1', '2026-09-24 11:25:22'),
(43, 1, 'Updated gallery image: test', '::1', '2026-09-24 11:25:44'),
(44, 1, 'Admin logged in', '::1', '2026-09-24 12:07:08'),
(45, 1, 'Deleted enquiry #1', '::1', '2026-09-24 12:07:17'),
(46, 1, 'Added testimonial: test', '::1', '2026-09-24 12:30:56'),
(47, 1, 'Updated testimonial: test', '::1', '2026-09-24 12:35:11'),
(48, 1, 'Updated testimonial: test', '::1', '2026-09-24 12:35:32'),
(49, 1, 'Updated testimonial: test', '::1', '2026-09-24 12:35:46'),
(50, 1, 'Updated blog: Acute Renal failure Treatment in Delhi and Noida', '::1', '2026-09-24 13:06:02'),
(51, 1, 'Updated blog: Acute Renal failure Treatment in Delhi and Noida', '::1', '2026-09-24 13:06:34'),
(52, 1, 'Updated blog: Acute Renal failure Treatment in Delhi and Noida', '::1', '2026-09-24 13:11:15'),
(53, 1, 'Admin logged in', '::1', '2026-09-24 14:04:20'),
(54, 1, 'Updated blog: Acute Renal failure Treatment in Delhi and Noida', '::1', '2026-09-24 14:04:43'),
(55, 1, 'Updated service: test', '::1', '2026-09-24 14:09:19'),
(56, 1, 'Updated service: test', '::1', '2026-09-24 14:35:03'),
(57, 1, 'Updated service: test', '::1', '2026-09-24 14:35:30'),
(58, 1, 'Updated contact settings', '::1', '2026-09-24 15:21:24'),
(59, 1, 'Deleted enquiry #2', '::1', '2026-09-24 15:22:17'),
(60, 1, 'Deleted enquiry #3', '::1', '2026-09-24 15:22:20'),
(61, 1, 'Updated service: test', '::1', '2026-09-24 15:54:22'),
(62, 1, 'Updated service: test', '::1', '2026-09-24 15:54:50'),
(63, 1, 'Updated service: Kidney Failure', '::1', '2026-09-24 17:04:11'),
(64, 1, 'Added service: Hemodialysis Treatment', '::1', '2026-09-24 17:06:35'),
(65, 1, 'Added service: Peritoneal Dialysis', '::1', '2026-09-24 17:15:13'),
(66, 1, 'Added service: Hypertension Management', '::1', '2026-09-24 17:17:48'),
(67, 1, 'Updated service: Peritoneal Dialysis', '::1', '2026-09-24 17:17:56'),
(68, 1, 'Added service: Critical Care Nephrology', '::1', '2026-09-24 17:19:28'),
(69, 1, 'Added service: Acute Kidney Injury', '::1', '2026-09-24 17:23:57'),
(70, 1, 'Added service: Preventive Nephrology', '::1', '2026-09-24 17:27:52'),
(71, 1, 'Admin logged out', '::1', '2026-09-24 17:34:18'),
(72, 1, 'Admin logged in', '::1', '2026-09-24 17:34:21'),
(73, 1, 'Admin logged in', '::1', '2026-09-25 11:16:26'),
(74, 1, 'Admin logged in', '::1', '2026-09-25 11:54:51'),
(75, 1, 'Admin logged in', '::1', '2026-09-25 12:42:57'),
(76, 1, 'Admin logged in', '::1', '2026-09-25 15:31:43'),
(77, 1, 'Admin logged in', '::1', '2026-09-25 16:57:23'),
(78, 1, 'Admin logged in', '::1', '2026-09-30 16:10:38'),
(79, 1, 'Admin logged out', '::1', '2026-09-30 16:10:57');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `is_2fa_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `failed_attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `email`, `password`, `profile_image`, `remember_token`, `is_2fa_enabled`, `failed_attempts`, `locked_until`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin', 'admin@gmail.com', '$2b$10$1blGQ/PyXOMnw5RWg.zf3.OO99Whkfhg7DezjZ6s9bAUa39Fo5M9K', NULL, NULL, 1, 0, NULL, 'active', NULL, '2026-09-23 10:25:16', '2026-09-23 12:00:15'),
(3, 'Dr. Rohan Kapoor', '', 'admin@nephrocare.com', '$2b$10$mNS5PDi9UJG/dw.CzLjgjumm2ec/qbuL9h8edgEfM7UzH3r96k4hS', NULL, NULL, 1, 0, NULL, 'active', NULL, '2026-09-23 16:34:21', '2026-09-23 16:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `admin_otp`
--

CREATE TABLE `admin_otp` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `purpose` varchar(30) NOT NULL DEFAULT 'login',
  `attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `content` longtext NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `robots_meta` varchar(100) DEFAULT 'index,follow',
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `featured_image`, `short_description`, `content`, `author`, `seo_title`, `seo_description`, `seo_keywords`, `canonical_url`, `robots_meta`, `status`, `admin_id`, `created_at`, `updated_at`) VALUES
(3, 'Acute Renal failure Treatment in Delhi and Noida', 'acute-renal-failure-treatment-in-delhi-and-noida', 'blogs/7e0d5ad74a0cc3cae3751d83e15f3e5f.png', 'Acute renal failure requires proper treatment by the best doctors. If you are also looking for the best acute renal failure treatment in Delhi and Noida, get in touch with Dr. Akash Jain.', '<h1>Acute Renal Failure Treatment in Delhi and Noida with Dr. Akash Jain</h1>\r\n<p>Acute renal failure requires proper treatment by an experienced doctor. If you are looking for acute renal failure treatment in Delhi and Noida, you can consult Dr. Akash Jain for evaluation and appropriate medical care.</p>\r\n<p>Renal failure, also known as acute kidney failure, can occur when the kidneys suddenly lose their ability to filter waste products and excess fluids from the blood. This can cause waste products to build up in the body and may require timely medical attention.</p>\r\n<h2>What Symptoms Should You Look for Before Seeking Acute Renal Failure Treatment in Delhi and Noida?</h2>\r\n<p>Acute kidney failure can cause different symptoms depending on its cause and severity. Some commonly reported signs and symptoms include:</p>\r\n<ul>\r\n<li>Shortness of breath</li>\r\n<li>Fatigue and confusion</li>\r\n<li>Nausea and weakness</li>\r\n<li>Irregular heartbeat</li>\r\n<li>Chest pain or pressure</li>\r\n<li>Decreased urine output</li>\r\n<li>Swelling in the legs, ankles, or feet</li>\r\n<li>Severe cases may lead to serious complications</li>\r\n</ul>\r\n<p>If you experience symptoms that may indicate acute kidney problems, consult a qualified healthcare professional promptly for proper evaluation and treatment.</p>\r\n<h2>Why Choose Dr. Akash Jain for Acute Renal Failure Treatment in Delhi and Noida?</h2>\r\n<p>Dr. Akash Jain has experience in nephrology and kidney transplant care. He provides evaluation and treatment for patients with different kidney conditions and follows an individualized approach based on the patient\'s medical condition.</p>\r\n<p>His areas of clinical expertise include nephrology procedures, kidney biopsy, dialysis-related procedures, insertion procedures, and AV fistula creation.</p>\r\n<p>Every patient has different medical requirements. Therefore, the treatment approach should be based on the patient\'s condition, medical history, diagnostic findings, and the recommendations of the treating specialist.</p>\r\n<h2>Research and Clinical Experience</h2>\r\n<p>Dr. Akash Jain has contributed to research through publications in national and international medical journals. Patients looking for consultation for kidney-related conditions in Noida or Delhi can contact the clinic to schedule an appointment.</p>\r\n<p>To book an appointment with Dr. Akash Jain.</p>\r\n<h2>Frequently Asked Questions</h2>\r\n<h3>What is acute renal failure?</h3>\r\n<p>Acute renal failure, also called acute kidney injury, is a sudden reduction in kidney function that can cause waste products and excess fluid to accumulate in the body.</p>\r\n<h3>What are the common symptoms of acute kidney failure?</h3>\r\n<p>Symptoms may include reduced urine output, swelling, fatigue, nausea, confusion, shortness of breath, and other symptoms depending on the severity and underlying cause.</p>\r\n<h3>When should I consult a doctor?</h3>\r\n<p>If you experience symptoms such as significantly reduced urine output, swelling, breathing difficulty, chest discomfort, or sudden changes in your health, seek medical evaluation promptly.</p>', '', '', '', '', '', 'index,follow', 'published', 1, '2026-09-24 10:48:01', '2026-09-24 14:04:43');

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` enum('unread','read','contacted') NOT NULL DEFAULT 'unread',
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image`, `title`, `alt_text`, `description`, `category`, `status`, `created_at`) VALUES
(3, 'gallery/ba64cb7192c20af3eeab15bf6de1dc3e.png', 'test', '', NULL, '', 'active', '2026-09-24 11:01:58');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `identifier` varchar(190) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `identifier`, `ip_address`, `success`, `created_at`) VALUES
(1, 'shubhmangalamweddings@gmail.com', '::1', 0, '2026-09-23 11:06:25'),
(2, 'shubhmangalamweddings@gmail.com', '::1', 0, '2026-09-23 11:09:46'),
(3, 'shubhmangalamweddings@gmail.com', '::1', 0, '2026-09-23 11:10:16'),
(4, 'admin@gmail.com', '::1', 0, '2026-09-23 11:10:22'),
(5, 'admin@gmail.com', '::1', 0, '2026-09-23 11:10:31'),
(6, 'admin@gmail.com', '::1', 0, '2026-09-23 11:10:36'),
(7, 'admin@gmail.com', '::1', 0, '2026-09-23 11:11:28'),
(8, 'admin@gmail.com', '::1', 0, '2026-09-23 11:11:33'),
(9, 'admin@gmail.com', '::1', 1, '2026-09-23 11:30:38'),
(10, 'shekhara699@gmail.com', '::1', 1, '2026-09-23 11:32:20'),
(11, 'shekhara699@gmail.com', '::1', 1, '2026-09-23 11:38:52'),
(12, 'admin@gmail.com', '::1', 1, '2026-09-23 12:00:23'),
(13, 'admin@gmail.com', '::1', 1, '2026-09-23 12:53:59'),
(14, 'admin@gmail.com', '::1', 1, '2026-09-23 14:03:57'),
(15, 'admin@gmail.com', '::1', 1, '2026-09-23 16:47:17'),
(16, 'admin@gmail.com', '::1', 1, '2026-09-23 17:21:42'),
(17, 'admin@gmail.com', '::1', 1, '2026-09-24 10:01:08'),
(18, 'admin@gmail.com', '::1', 1, '2026-09-24 12:07:08'),
(19, 'admin@gmail.com', '::1', 1, '2026-09-24 14:04:20'),
(20, 'admin@gmail.com', '::1', 1, '2026-09-24 17:34:21'),
(21, 'admin@gmail.com', '::1', 1, '2026-09-25 11:16:26'),
(22, 'admin@gmail.com', '::1', 1, '2026-09-25 11:54:51'),
(23, 'admin@gmail.com', '::1', 1, '2026-09-25 12:42:57'),
(24, 'admin@gmail.com', '::1', 1, '2026-09-25 15:31:43'),
(25, 'admin@gmail.com', '::1', 1, '2026-09-25 16:57:23'),
(26, 'admin@gmail.com', '::1', 1, '2026-09-30 16:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `admin_id`, `code_hash`, `attempts`, `expires_at`, `created_at`) VALUES
(1, 1, '$2y$10$eqBzDRdg5m7dHpaqCiqFyOrn3fQUMLE1tYQdvylKod.8kAwX.WNlO', 0, '2026-09-23 11:40:38', '2026-09-23 11:30:38'),
(2, 1, '$2y$10$7sFhhsNeMBoZkk6U5B4opuZySY68F5B3gP5s//LluuDhVarSCwvLu', 0, '2026-09-23 11:42:20', '2026-09-23 11:32:20'),
(3, 1, '$2y$10$p2wDCR4FWAoZpF.ryWIvc.AJpYD490QTJcbYysFlwqLmJQmil.XKu', 1, '2026-09-23 11:48:52', '2026-09-23 11:38:52');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `image`, `short_description`, `full_description`, `seo_title`, `seo_description`, `seo_keywords`, `canonical_url`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Kidney Failure', 'kidney-failure', 'services/b35dc85ad1b8da7142e54cd392b3854e.jpg', 'Kidney failure, also known as renal failure, occurs when the kidneys lose the ability to filter waste and excess fluids from the blood. This condition can develop suddenly or gradually. Without proper treatment, kidney failure can be life-threatening.', '<h2>Kidney Failure</h2>\r\n<p>Kidney failure, also known as renal failure, occurs when the kidneys lose the ability to filter waste and excess fluids from the blood. This condition can develop suddenly or gradually. Without proper treatment, kidney failure can be life-threatening.</p>\r\n<h3>Types of Kidney Failure</h3>\r\n<ul>\r\n<li><strong>Acute Kidney Failure</strong><br>This is a sudden loss of kidney function. It usually happens within hours or days. Acute kidney failure is often reversible if treated early.</li>\r\n<li><strong>Chronic Kidney Disease (CKD)</strong><br>CKD develops slowly over months or years. It&rsquo;s progressive and often leads to end-stage renal disease (ESRD), where dialysis or a transplant becomes necessary.</li>\r\n</ul>\r\n<h3>Common Causes of Kidney Failure</h3>\r\n<ul>\r\n<li><strong>Diabetes:</strong> Leading cause of CKD worldwide</li>\r\n<li><strong>High blood pressure:</strong> Damages kidney blood vessels over time</li>\r\n<li><strong>Glomerulonephritis:</strong> Inflammation of the kidney&rsquo;s filtering units</li>\r\n<li><strong>Polycystic kidney disease:</strong> A genetic disorder</li>\r\n<li>Repeated urinary infections or obstructions</li>\r\n<li>Drug toxicity or long-term use of certain medications</li>\r\n</ul>\r\n<h3>Early Warning Signs and Symptoms</h3>\r\n<p>Symptoms may not appear until kidney function is severely reduced. Key signs include:</p>\r\n<ul>\r\n<li>Swelling in the legs, ankles, or face</li>\r\n<li>Fatigue and weakness</li>\r\n<li>Decreased urine output</li>\r\n<li>Shortness of breath</li>\r\n<li>Confusion or difficulty concentrating</li>\r\n<li>Nausea and vomiting</li>\r\n<li>Persistent itching</li>\r\n</ul>\r\n<h3>How Kidney Failure Is Diagnosed</h3>\r\n<p>Doctors use several tests to confirm kidney failure:</p>\r\n<ul>\r\n<li>Blood tests (creatinine and urea levels)</li>\r\n<li>Urine tests (protein and waste levels)</li>\r\n<li>Imaging tests (ultrasound or CT scans)</li>\r\n<li>Kidney biopsy in specific cases</li>\r\n</ul>\r\n<h3>Treatment Options for Kidney Failure</h3>\r\n<h4>Medications</h4>\r\n<p>Drugs can manage symptoms and slow disease progression. Common medications include:</p>\r\n<ul>\r\n<li>Blood pressure medicines</li>\r\n<li>Diuretics to remove fluid</li>\r\n<li>Drugs to control potassium, calcium, and phosphorus levels</li>\r\n</ul>\r\n<h4>Dialysis</h4>\r\n<p>Dialysis is necessary when kidney function drops below 10&ndash;15%. Two types:</p>\r\n<ul>\r\n<li><strong>Hemodialysis:</strong> Uses a machine to filter blood</li>\r\n<li><strong>Peritoneal dialysis:</strong> Uses the lining of the abdomen to filter waste</li>\r\n</ul>\r\n<h4>Kidney Transplant</h4>\r\n<p>A transplant is the best long-term option for suitable patients. It restores kidney function and improves quality of life.</p>\r\n<h3>Diet and Lifestyle Management</h3>\r\n<p>Patients must follow a kidney-friendly diet. Key tips:</p>\r\n<ul>\r\n<li>Reduce salt, potassium, and phosphorus</li>\r\n<li>Limit protein intake</li>\r\n<li>Drink fluids as advised</li>\r\n<li>Avoid smoking and alcohol</li>\r\n<li>Exercise regularly to maintain weight and blood pressure</li>\r\n</ul>\r\n<h3>Prevention and Early Intervention</h3>\r\n<p>Preventing kidney failure starts with managing chronic conditions. Regular check-ups, blood pressure control, blood sugar monitoring, and a healthy lifestyle are essential. Early detection can delay or even prevent progression to kidney failure.</p>\r\n<h3>Emotional and Mental Health Support</h3>\r\n<p>Living with kidney failure is challenging. Patients often face anxiety, depression, and fatigue. Support from family, counseling, and patient groups can make a huge difference.</p>', '', '', '', '', 'active', '2026-09-24 10:55:30', '2026-09-24 17:04:11'),
(4, 'Hemodialysis Treatment', 'hemodialysis-treatment', 'services/e951f187afe0523e49815039935fb99a.jpg', 'Hemodialysis is a medical treatment for advanced kidney failure. It removes waste, toxins, and excess fluids from the blood. This process acts as an artificial kidney when the real ones stop working properly.', '<h2>Hemodialysis Treatment</h2>\r\n<p>Hemodialysis is a medical treatment for advanced kidney failure. It removes waste, toxins, and excess fluids from the blood. This process acts as an artificial kidney when the real ones stop working properly. It is often needed when kidney function drops below 10&ndash;15%.</p>\r\n<h3>How Hemodialysis Works</h3>\r\n<p>A machine filters blood through a dialyzer, also known as an artificial kidney. The blood flows through a special filter that removes harmful substances. The clean blood is then returned to the body. This process usually takes about 3 to 5 hours per session.</p>\r\n<h3>Where Is Hemodialysis Performed?</h3>\r\n<p>Hemodialysis can be done at:</p>\r\n<ul>\r\n<li>Dialysis centers (most common)</li>\r\n<li>Hospitals</li>\r\n<li>At home (with proper training and equipment)</li>\r\n</ul>\r\n<p>Most patients require dialysis three times a week.</p>\r\n<h3>Access for Hemodialysis</h3>\r\n<p>Before treatment begins, a vascular access must be created. This allows easy and repeated access to the bloodstream. There are three main types:</p>\r\n<ul>\r\n<li><strong>Arteriovenous (AV) Fistula</strong><br>A connection made between an artery and a vein in the arm. It\'s the most reliable and long-lasting option.</li>\r\n<li><strong>AV Graft</strong><br>A synthetic tube connects the artery and vein. It&rsquo;s used when veins are not suitable for a fistula.</li>\r\n<li><strong>Central Venous Catheter</strong><br>Inserted into a large vein in the neck or chest. Usually used for short-term dialysis.</li>\r\n</ul>\r\n<h3>Who Needs Hemodialysis?</h3>\r\n<p>Patients with end-stage renal disease (ESRD) need dialysis to survive. Causes of ESRD include:</p>\r\n<ul>\r\n<li>Diabetes</li>\r\n<li>High blood pressure</li>\r\n<li>Polycystic kidney disease</li>\r\n<li>Chronic glomerulonephritis</li>\r\n</ul>\r\n<p>If symptoms like swelling, fatigue, nausea, or fluid retention become severe, hemodialysis is recommended.</p>\r\n<h3>Benefits of Hemodialysis</h3>\r\n<ul>\r\n<li>Removes toxins and waste from the body</li>\r\n<li>Controls blood pressure and fluid balance</li>\r\n<li>Improves overall well-being and energy</li>\r\n<li>Helps prevent complications from kidney failure</li>\r\n</ul>\r\n<h3>Risks and Side Effects</h3>\r\n<p>While lifesaving, hemodialysis has some risks:</p>\r\n<ul>\r\n<li>Low blood pressure during or after sessions</li>\r\n<li>Muscle cramps and headaches</li>\r\n<li>Infections at the access site</li>\r\n<li>Fatigue after treatment</li>\r\n<li>Heart-related complications over time</li>\r\n</ul>\r\n<h3>Diet and Lifestyle Adjustments</h3>\r\n<p>Patients on hemodialysis need to follow a strict diet. Key guidelines include:</p>\r\n<ul>\r\n<li>Limiting sodium, potassium, and phosphorus</li>\r\n<li>Controlling fluid intake</li>\r\n<li>Eating high-quality protein</li>\r\n<li>Taking supplements as prescribed</li>\r\n</ul>\r\n<p>Sticking to these guidelines helps improve treatment outcomes.</p>\r\n<h3>Life Expectancy on Hemodialysis</h3>\r\n<p>Life expectancy varies depending on age, health, and treatment adherence. Many patients live 5 to 10 years, and some live 20 years or more with proper care. Staying active, eating right, and attending all sessions is essential.</p>\r\n<h3>Hemodialysis vs. Peritoneal Dialysis</h3>\r\n<p>Hemodialysis filters blood using a machine. Peritoneal dialysis uses the lining of the abdomen and a cleansing fluid. Each method has pros and cons. The best choice depends on a patient&rsquo;s condition and lifestyle.</p>', '', '', '', '', 'active', '2026-09-24 17:06:35', '2026-09-24 17:06:35'),
(5, 'Peritoneal Dialysis', 'peritoneal-dialysis', 'services/bdce57243928f098791adc8018403d57.png', 'Peritoneal dialysis (PD) is a treatment for kidney failure. It uses the lining of your abdomen, called the peritoneum, to filter waste and extra fluid from your blood. Unlike hemodialysis, it doesn’t require a machine or hospital visits. You can do it at home, work, or even while sleeping.', '<h2>Peritoneal Dialysis</h2>\r\n<p>Peritoneal dialysis (PD) is a treatment for kidney failure. It uses the lining of your abdomen, called the peritoneum, to filter waste and extra fluid from your blood. Unlike hemodialysis, it doesn&rsquo;t require a machine or hospital visits. You can do it at home, work, or even while sleeping.</p>\r\n<h3>How Peritoneal Dialysis Works</h3>\r\n<p>A soft tube called a catheter is placed in your abdomen through a minor surgery. A sterile solution called dialysate flows into your belly. This fluid absorbs waste and toxins. After a few hours, the fluid is drained and replaced with fresh dialysate. This cycle is called an exchange.</p>\r\n<h3>Types of Peritoneal Dialysis</h3>\r\n<ul>\r\n<li><strong>Continuous Ambulatory Peritoneal Dialysis (CAPD)</strong><br>Done manually<br>Requires 3&ndash;5 exchanges per day<br>Each exchange takes 30&ndash;40 minutes<br>No machine needed</li>\r\n<li><strong>Automated Peritoneal Dialysis (APD)</strong><br>Uses a machine called a cycler<br>Performed at night while you sleep<br>Exchanges happen automatically<br>Offers more freedom during the day</li>\r\n</ul>\r\n<h3>Who Can Choose Peritoneal Dialysis?</h3>\r\n<p>Peritoneal dialysis suits many patients, especially those:</p>\r\n<ul>\r\n<li>Wanting to dialyze at home</li>\r\n<li>With stable blood pressure</li>\r\n<li>Who are active or employed</li>\r\n<li>Living far from a dialysis center</li>\r\n</ul>\r\n<p>However, it may not be ideal for people with abdominal scars or hernias.</p>\r\n<h3>Benefits of Peritoneal Dialysis</h3>\r\n<ul>\r\n<li>Flexible schedule and independence</li>\r\n<li>Gentler on the body than hemodialysis</li>\r\n<li>No needles involved</li>\r\n<li>Better preservation of remaining kidney function</li>\r\n<li>Fewer diet and fluid restrictions</li>\r\n</ul>\r\n<h3>Risks and Complications</h3>\r\n<p>Like all treatments, PD has potential risks:</p>\r\n<ul>\r\n<li>Peritonitis: Infection of the abdominal lining</li>\r\n<li>Catheter infections</li>\r\n<li>Weight gain from sugar in dialysate</li>\r\n<li>Hernias due to pressure in the abdomen</li>\r\n</ul>\r\n<p>Good hygiene and proper training reduce these risks.</p>\r\n<h3>Lifestyle and Diet Tips for PD Patients</h3>\r\n<ul>\r\n<li>Eat a low-sodium, low-phosphorus diet</li>\r\n<li>Get enough protein to support healing</li>\r\n<li>Monitor fluid intake to avoid swelling</li>\r\n<li>Stay active and maintain a healthy weight</li>\r\n<li>Avoid sugary foods, as dialysate contains glucose</li>\r\n</ul>\r\n<h3>How to Prepare for Peritoneal Dialysis</h3>\r\n<p>Before starting, you&rsquo;ll undergo:</p>\r\n<ul>\r\n<li>A full medical evaluation</li>\r\n<li>Catheter placement surgery</li>\r\n<li>Training to learn how to perform exchanges</li>\r\n</ul>\r\n<p>Support from a care team ensures confidence and safety at home.</p>\r\n<h3>Comparing PD and Hemodialysis</h3>\r\n<div class=\"table-responsive-custom\">\r\n<table class=\"table table-bordered vertical-table\">\r\n<thead>\r\n<tr>\r\n<th>Feature</th>\r\n<th>Peritoneal Dialysis</th>\r\n<th>Hemodialysis</th>\r\n</tr>\r\n</thead>\r\n<tbody>\r\n<tr>\r\n<td>Location</td>\r\n<td>Home or anywhere</td>\r\n<td>Dialysis center/home</td>\r\n</tr>\r\n<tr>\r\n<td>Frequency</td>\r\n<td>Daily</td>\r\n<td>3 times a week</td>\r\n</tr>\r\n<tr>\r\n<td>Equipment</td>\r\n<td>Minimal</td>\r\n<td>Large machine</td>\r\n</tr>\r\n<tr>\r\n<td>Invasiveness</td>\r\n<td>No needles</td>\r\n<td>Needles required</td>\r\n</tr>\r\n<tr>\r\n<td>Flexibility</td>\r\n<td>High</td>\r\n<td>Limited</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n</div>\r\n<h3>How Long Can You Stay on Peritoneal Dialysis?</h3>\r\n<p>Many patients can stay on PD for several years. Eventually, the peritoneum may become less effective. At that point, switching to hemodialysis or getting a transplant is necessary. Regular check-ups help track effectiveness.</p>', '', '', '', '', 'active', '2026-09-24 17:15:13', '2026-09-24 17:17:56'),
(6, 'Hypertension Management', 'hypertension-management', 'services/2f4230f905b9f839d913fafeb8044abf.jpg', 'Hypertension, commonly known as high blood pressure, is a chronic medical condition. It occurs when the pressure of blood against artery walls remains consistently high. Often called the \"silent killer,\" it shows no symptoms until serious damage is done.', '<h2>Hypertension Management</h2>\r\n<p>Hypertension, commonly known as high blood pressure, is a chronic medical condition. It occurs when the pressure of blood against artery walls remains consistently high. Often called the \"silent killer,\" it shows no symptoms until serious damage is done.</p>\r\n<h3>Why Managing Hypertension Matters</h3>\r\n<p>Uncontrolled hypertension increases the risk of heart disease, stroke, kidney damage, and vision loss. Proper management lowers these risks and supports a longer, healthier life.</p>\r\n<h3>Effective Lifestyle Changes for Hypertension Management</h3>\r\n<ol>\r\n<li><strong>Eat a Heart-Healthy Diet</strong>\r\n<ul>\r\n<li>Follow the DASH (Dietary Approaches to Stop Hypertension) diet:</li>\r\n<li>Add more fruits, vegetables, and whole grains</li>\r\n<li>Limit red meat, sugary foods, and saturated fats</li>\r\n<li>Include low-fat dairy, nuts, and legumes</li>\r\n</ul>\r\n</li>\r\n<li><strong>Reduce Salt Intake</strong>\r\n<ul>\r\n<li>Salt (sodium) raises blood pressure. Limit daily intake to less than 1,500 mg.</li>\r\n<li>Avoid processed and packaged foods.</li>\r\n</ul>\r\n</li>\r\n<li><strong>Stay Physically Active</strong>\r\n<ul>\r\n<li>Exercise strengthens the heart and lowers pressure on arteries.</li>\r\n<li>Aim for at least 30 minutes of moderate exercise, 5 days a week.</li>\r\n</ul>\r\n</li>\r\n<li><strong>Maintain a Healthy Weight</strong>\r\n<ul>\r\n<li>Extra weight increases blood pressure.</li>\r\n<li>Losing even 5&ndash;10% of body weight can lead to measurable improvements.</li>\r\n</ul>\r\n</li>\r\n<li><strong>Limit Alcohol Consumption</strong>\r\n<ul>\r\n<li>Excess alcohol raises blood pressure.</li>\r\n<li>Keep it moderate&mdash;1 drink per day for women, 2 for men.</li>\r\n</ul>\r\n</li>\r\n<li><strong>Quit Smoking</strong>\r\n<ul>\r\n<li>Smoking damages blood vessels.</li>\r\n<li>Quitting reduces heart risk and supports overall health.</li>\r\n</ul>\r\n</li>\r\n<li><strong>Manage Stress Effectively</strong>\r\n<ul>\r\n<li>Chronic stress can spike blood pressure.</li>\r\n<li>Try meditation, deep breathing, yoga, or journaling to relax your mind.</li>\r\n</ul>\r\n</li>\r\n</ol>\r\n<h3>Medications for Blood Pressure Control</h3>\r\n<p>Sometimes lifestyle changes aren\'t enough. Doctors may prescribe:</p>\r\n<ul>\r\n<li>Diuretics (remove excess fluid)</li>\r\n<li>ACE Inhibitors (relax blood vessels)</li>\r\n<li>Calcium Channel Blockers (slow the heartbeat)</li>\r\n<li>Beta Blockers (reduce heart workload)</li>\r\n<li>ARBs (block hormone effects on blood vessels)</li>\r\n</ul>\r\n<p>Take all medications exactly as prescribed. Never skip doses.</p>\r\n<h3>Regular Monitoring Is Essential</h3>\r\n<p>Home blood pressure monitors help track changes. Record readings and share them with your doctor. Target blood pressure is below 120/80 mmHg for most people.</p>\r\n<h3>Foods to Avoid</h3>\r\n<ul>\r\n<li>Salty snacks and canned soups</li>\r\n<li>Fast food and fried items</li>\r\n<li>Pickles, sauces, and processed meats</li>\r\n<li>Sugary drinks and baked goods</li>\r\n</ul>\r\n<p>These can spike both blood pressure and cholesterol levels.</p>\r\n<h3>When to Seek Medical Attention</h3>\r\n<p>See a doctor immediately if you experience:</p>\r\n<ul>\r\n<li>Severe headache</li>\r\n<li>Chest pain</li>\r\n<li>Shortness of breath</li>\r\n<li>Blurred vision</li>\r\n<li>Sudden confusion</li>\r\n</ul>\r\n<p>These may signal a hypertensive crisis that needs emergency care.</p>', '', '', '', '', 'active', '2026-09-24 17:17:48', '2026-09-24 17:17:48'),
(7, 'Critical Care Nephrology', 'critical-care-nephrology', 'services/801118d84720566a797b60c99bc947a1.jpg', 'Critical care nephrology is a specialized branch of nephrology focused on managing kidney-related issues in critically ill patients. It plays a vital role in intensive care units (ICUs), where kidney failure is often linked to complex conditions like sepsis, multi-organ failure, or trauma.', '<h2>Critical Care Nephrology</h2>\r\n<p>Critical care nephrology is a specialized branch of nephrology focused on managing kidney-related issues in critically ill patients. It plays a vital role in intensive care units (ICUs), where kidney failure is often linked to complex conditions like sepsis, multi-organ failure, or trauma.</p>\r\n<h3>Why Kidney Function Is Critical in ICU Patients</h3>\r\n<p>The kidneys maintain fluid balance, regulate electrolytes, and remove toxins. When they fail during a critical illness, the body&rsquo;s systems become unstable. Fast intervention is essential to support recovery and avoid fatal complications.</p>\r\n<h3>Common Conditions Managed in Critical Care Nephrology</h3>\r\n<ul>\r\n<li>Acute Kidney Injury (AKI)</li>\r\n<li>Sepsis-associated kidney dysfunction</li>\r\n<li>Rhabdomyolysis-related kidney damage</li>\r\n<li>Electrolyte imbalances</li>\r\n<li>Severe fluid overload</li>\r\n<li>Toxic drug exposure or poisoning</li>\r\n<li>Chronic kidney disease in critical illness</li>\r\n</ul>\r\n<h3>Role of the Nephrologist in the ICU</h3>\r\n<p>A nephrologist collaborates with intensivists, cardiologists, and surgeons to:</p>\r\n<ul>\r\n<li>Evaluate kidney function and monitor changes</li>\r\n<li>Initiate and manage renal replacement therapy (RRT)</li>\r\n<li>Adjust medications to protect kidney health</li>\r\n<li>Balance fluids and electrolytes</li>\r\n<li>Interpret diagnostic tests and imaging</li>\r\n</ul>\r\n<p>Their decisions are crucial for patient stabilization.</p>\r\n<h3>Renal Replacement Therapy (RRT) in Critical Care</h3>\r\n<p>RRT is often needed when the kidneys stop working effectively. Common methods include:</p>\r\n<ol>\r\n<li><strong>Continuous Renal Replacement Therapy (CRRT)</strong><br>Preferred in hemodynamically unstable patients.<br>Gently removes waste and fluid over 24 hours.<br>Common in patients with sepsis or multiple organ dysfunction.</li>\r\n<li><strong>Intermittent Hemodialysis (IHD)</strong><br>Traditional method used when the patient is stable.<br>Removes blood toxins quickly over 3&ndash;4 hours.</li>\r\n<li><strong>Sustained Low-Efficiency Dialysis (SLED)</strong><br>Hybrid of CRRT and IHD.<br>Offers balance between gentle clearance and time efficiency.</li>\r\n</ol>\r\n<h3>Managing Fluid and Electrolyte Imbalances</h3>\r\n<p>In critical illness, fluid overload and electrolyte disturbances are common. Nephrologists adjust:</p>\r\n<ul>\r\n<li>Sodium, potassium, and calcium levels</li>\r\n<li>Acid-base imbalances</li>\r\n<li>IV fluid types and rates</li>\r\n</ul>\r\n<p>Careful management prevents heart, brain, and lung complications.</p>\r\n<h3>AKI in Critical Care: A Common Emergency</h3>\r\n<p>Acute kidney injury affects nearly 50% of ICU patients. Causes include:</p>\r\n<ul>\r\n<li>Sepsis</li>\r\n<li>Low blood pressure</li>\r\n<li>Drug toxicity</li>\r\n<li>Contrast agents from imaging tests</li>\r\n</ul>\r\n<p>Prompt diagnosis and supportive care improve survival.</p>\r\n<h3>Monitoring and Diagnostic Tools</h3>\r\n<ul>\r\n<li>Blood tests for creatinine, urea, and electrolytes</li>\r\n<li>Urine output monitoring</li>\r\n<li>Ultrasound to check kidney structure and blood flow</li>\r\n<li>Biomarkers like NGAL and cystatin C for early detection</li>\r\n</ul>\r\n<h3>Importance of Early Nephrology Involvement</h3>\r\n<p>Studies show that early nephrology consultation reduces ICU mortality. Quick decisions about RRT and kidney protection improve patient outcomes significantly.</p>\r\n<h3>Challenges in Critical Care Nephrology</h3>\r\n<ul>\r\n<li>Limited time for decision-making</li>\r\n<li>Complex drug dosing in kidney failure</li>\r\n<li>Balancing fluid therapy with heart and lung function</li>\r\n<li>Multidisciplinary coordination under pressure</li>\r\n</ul>', '', '', '', '', 'active', '2026-09-24 17:19:28', '2026-09-24 17:19:28'),
(8, 'Acute Kidney Injury', 'acute-kidney-injury', 'services/0172cb766104fe69b1ecd85340fb0e26.jpg', 'Acute Kidney Injury (AKI), also known as acute renal failure, is a sudden and rapid loss of kidney function. It usually occurs within hours or days and leads to a dangerous buildup of waste, fluids, and electrolytes in the body. AKI can be reversible if diagnosed and treated quickly.', '<h2>Acute Kidney Injury</h2>\r\n<p><strong>Acute Kidney Injury (AKI)</strong>, also known as acute renal failure, is a sudden and rapid loss of kidney function. It usually occurs within hours or days and leads to a dangerous buildup of waste, fluids, and electrolytes in the body. AKI can be reversible if diagnosed and treated quickly.</p>\r\n<h3>Causes of Acute Kidney Injury</h3>\r\n<p>AKI is usually classified into three main categories:</p>\r\n<ol>\r\n<li><strong>Pre-Renal Causes (Before the Kidneys)</strong>\r\n<ul>\r\n<li>Severe dehydration</li>\r\n<li>Low blood pressure (hypotension)</li>\r\n<li>Heart failure</li>\r\n<li>Blood loss (trauma or surgery)</li>\r\n<li>Sepsis or shock</li>\r\n</ul>\r\n</li>\r\n<li><strong>Intrinsic Causes (Within the Kidneys)</strong>\r\n<ul>\r\n<li>Acute glomerulonephritis</li>\r\n<li>Infections (such as pyelonephritis)</li>\r\n<li>Nephrotoxic drugs (NSAIDs, antibiotics, contrast agents)</li>\r\n<li>Autoimmune diseases (like lupus)</li>\r\n</ul>\r\n</li>\r\n<li><strong>Post-Renal Causes (After the Kidneys)</strong>\r\n<ul>\r\n<li>Blockage in the urinary tract:</li>\r\n<li>Kidney stones</li>\r\n<li>Enlarged prostate</li>\r\n<li>Tumors</li>\r\n<li>Blood clots in the urinary system</li>\r\n</ul>\r\n</li>\r\n</ol>\r\n<h3>Early Signs and Symptoms of AKI</h3>\r\n<p>Symptoms may vary depending on the severity. Common signs include:</p>\r\n<ul>\r\n<li>Reduced urine output</li>\r\n<li>Swelling in the legs, ankles, or face</li>\r\n<li>Nausea and vomiting</li>\r\n<li>Fatigue and confusion</li>\r\n<li>Shortness of breath</li>\r\n<li>Irregular heartbeat</li>\r\n<li>Chest pain or pressure</li>\r\n</ul>\r\n<h3>How AKI Is Diagnosed</h3>\r\n<p>Doctors perform several tests to confirm AKI:</p>\r\n<ul>\r\n<li>Blood tests: Check creatinine, urea, and potassium levels</li>\r\n<li>Urine tests: Assess output and detect protein or blood</li>\r\n<li>Ultrasound or CT scan: Identify blockages or structural damage</li>\r\n<li>Kidney biopsy: In specific cases for detailed analysis</li>\r\n</ul>\r\n<h3>Risk Factors for Acute Kidney Injury</h3>\r\n<ul>\r\n<li>Advanced age</li>\r\n<li>Diabetes or heart disease</li>\r\n<li>Liver failure</li>\r\n<li>Major surgery</li>\r\n<li>Sepsis or serious infection</li>\r\n<li>Use of nephrotoxic medications</li>\r\n<li>History of kidney disease</li>\r\n</ul>\r\n<h3>Treatment and Management of AKI</h3>\r\n<p>Treatment depends on the underlying cause:</p>\r\n<ol>\r\n<li><strong>Restore Blood Flow and Hydration</strong>\r\n<p>IV fluids are given to treat dehydration and improve circulation to the kidneys.</p>\r\n</li>\r\n<li><strong>Stop Harmful Medications</strong>\r\n<p>Nephrotoxic drugs are discontinued immediately.</p>\r\n</li>\r\n<li><strong>Treat Underlying Conditions</strong>\r\n<p>Infections, sepsis, or heart failure are treated promptly.</p>\r\n</li>\r\n<li><strong>Manage Electrolyte Imbalances</strong>\r\n<p>Potassium, sodium, and acid-base levels are corrected to avoid complications.</p>\r\n</li>\r\n<li><strong>Dialysis</strong>\r\n<p>In severe cases, temporary dialysis is required to remove waste and support the kidneys while they recover.</p>\r\n</li>\r\n</ol>\r\n<h3>Recovery and Prognosis</h3>\r\n<p>Many patients recover fully with early treatment. However, some may develop chronic kidney disease or long-term kidney damage. Monitoring kidney function post-AKI is essential for future health.</p>\r\n<h3>Preventing Acute Kidney Injury</h3>\r\n<ul>\r\n<li>Stay well-hydrated, especially during illness or hot weather</li>\r\n<li>Avoid unnecessary use of NSAIDs and over-the-counter drugs</li>\r\n<li>Control chronic conditions like diabetes and hypertension</li>\r\n<li>Get regular kidney function tests if you are high-risk</li>\r\n<li>Notify your doctor before imaging procedures with contrast dye</li>\r\n</ul>', '', '', '', '', 'active', '2026-09-24 17:23:57', '2026-09-24 17:23:57'),
(9, 'Preventive Nephrology', 'preventive-nephrology', 'services/da4bde3638548a6befaae911db095eec.jpg', 'Preventive nephrology focuses on early detection, risk reduction, and long-term management of kidney disease. The goal is to prevent the onset or slow the progression of chronic kidney disease (CKD) before it becomes severe or leads to kidney failure.', '<h2>Preventive Nephrology</h2>\r\n<p>Preventive nephrology focuses on early detection, risk reduction, and long-term management of kidney disease. The goal is to prevent the onset or slow the progression of chronic kidney disease (CKD) before it becomes severe or leads to kidney failure.</p>\r\n<h3>Why Prevention Is Essential</h3>\r\n<p>Kidney disease often develops silently. Symptoms appear only when significant damage has already occurred. Preventive nephrology identifies risks early, allowing timely intervention to preserve kidney function and avoid complications like dialysis or transplant.</p>\r\n<h3>Key Risk Factors for Kidney Disease</h3>\r\n<ul>\r\n<li>Diabetes</li>\r\n<li>High blood pressure</li>\r\n<li>Heart disease</li>\r\n<li>Family history of kidney disease</li>\r\n<li>Obesity and metabolic syndrome</li>\r\n<li>Frequent use of NSAIDs or painkillers</li>\r\n<li>Smoking and poor diet</li>\r\n</ul>\r\n<p>Understanding these risks helps target prevention strategies effectively.</p>\r\n<h3>Main Goals of Preventive Nephrology</h3>\r\n<ul>\r\n<li>Detect kidney dysfunction early</li>\r\n<li>Slow down disease progression</li>\r\n<li>Prevent complications like anemia, bone disorders, or cardiovascular issues</li>\r\n<li>Delay or avoid dialysis or transplantation</li>\r\n<li>Improve overall quality of life</li>\r\n</ul>\r\n<h3>Who Should See a Preventive Nephrologist?</h3>\r\n<p>You should consider preventive nephrology if you:</p>\r\n<ul>\r\n<li>Have diabetes or high blood pressure</li>\r\n<li>Experience frequent urinary infections</li>\r\n<li>Have a family history of kidney failure</li>\r\n<li>Use medications that may harm kidneys</li>\r\n<li>Are older or part of a high-risk ethnic group</li>\r\n</ul>\r\n<h3>Screening and Early Detection Tools</h3>\r\n<p>Early diagnosis is critical. Key tests include:</p>\r\n<ul>\r\n<li>Blood tests (to check creatinine and estimate eGFR)</li>\r\n<li>Urine tests (to detect protein or blood)</li>\r\n<li>Blood pressure monitoring</li>\r\n<li>Imaging tests (like ultrasound for structural issues)</li>\r\n</ul>\r\n<p>Routine screening helps catch damage before symptoms develop.</p>\r\n<h3>Effective Preventive Strategies</h3>\r\n<ol>\r\n<li><strong>Control Blood Pressure and Blood Sugar</strong><br>Keep blood pressure below 130/80 mmHg and maintain healthy glucose levels. Use medications like ACE inhibitors or ARBs if prescribed.</li>\r\n<li><strong>Eat a Kidney-Friendly Diet</strong><br>Low in sodium, processed foods, and added sugars<br>Rich in fruits, vegetables, whole grains, and lean protein<br>Limited intake of phosphorus and potassium (if advised)</li>\r\n<li><strong>Stay Hydrated, But Not Overhydrated</strong><br>Drink water throughout the day but avoid excessive fluid intake unless directed.</li>\r\n<li><strong>Exercise Regularly</strong><br>Aim for at least 30 minutes of physical activity most days to support heart and kidney health.</li>\r\n<li><strong>Avoid Nephrotoxic Substances</strong><br>Limit over-the-counter painkillers and avoid contrast dyes during imaging unless necessary.</li>\r\n<li><strong>Quit Smoking</strong><br>Smoking narrows blood vessels, reduces kidney blood flow, and accelerates damage.</li>\r\n<li><strong>Manage Weight and Cholesterol</strong><br>Obesity increases risk for diabetes, high blood pressure, and kidney disease.</li>\r\n</ol>\r\n<h3>Patient Education and Support</h3>\r\n<p>Preventive nephrology involves educating patients about lifestyle, diet, medication, and self-monitoring. Empowered patients can take better control of their kidney health and make informed decisions.</p>\r\n<h3>Benefits of Preventive Nephrology</h3>\r\n<ul>\r\n<li>Reduces hospitalizations and health costs</li>\r\n<li>Preserves long-term kidney function</li>\r\n<li>Improves patient outcomes and life expectancy</li>\r\n<li>Delays or avoids dialysis and transplant</li>\r\n<li>Promotes holistic, proactive care</li>\r\n</ul>', '', '', '', '', 'active', '2026-09-24 17:27:52', '2026-09-24 17:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_group` varchar(50) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_group`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'general', 'website_name', 'My Website', '2026-09-23 10:56:22'),
(2, 'general', 'website_logo', '', '2026-09-23 10:25:16'),
(3, 'general', 'favicon', '', '2026-09-23 10:25:16'),
(4, 'general', 'admin_email', 'admin@example.com', '2026-09-23 10:25:16'),
(5, 'general', 'phone', '', '2026-09-23 10:25:16'),
(6, 'general', 'whatsapp_number', '', '2026-09-23 10:25:16'),
(7, 'general', 'address', '', '2026-09-23 10:25:16'),
(8, 'seo', 'site_seo_title', '', '2026-09-23 10:25:16'),
(9, 'seo', 'site_seo_description', '', '2026-09-23 10:25:16'),
(10, 'seo', 'site_seo_keywords', '', '2026-09-23 10:25:16'),
(11, 'seo', 'google_analytics_code', '', '2026-09-23 10:25:16'),
(12, 'seo', 'gsc_verification', '', '2026-09-23 10:25:16'),
(13, 'social', 'facebook', '', '2026-09-23 10:25:16'),
(14, 'social', 'instagram', '', '2026-09-23 10:25:16'),
(15, 'social', 'youtube', '', '2026-09-23 10:25:16'),
(16, 'social', 'linkedin', '', '2026-09-23 10:25:16'),
(17, 'social', 'twitter', '', '2026-09-23 10:25:16'),
(18, 'contact', 'contact_email', '', '2026-09-24 15:21:24'),
(19, 'contact', 'whatsapp_number', '9012265355', '2026-09-24 15:21:24'),
(20, 'contact', 'whatsapp_country_code', '91', '2026-09-24 15:21:24'),
(21, 'contact', 'phone_number', '', '2026-09-24 15:21:24'),
(22, 'contact', 'contact_address', '', '2026-09-24 15:21:24'),
(23, 'email', 'smtp_host', '', '2026-09-23 10:25:16'),
(24, 'email', 'smtp_port', '587', '2026-09-23 10:25:16'),
(25, 'email', 'smtp_username', '', '2026-09-23 10:25:16'),
(26, 'email', 'smtp_password', '', '2026-09-23 10:25:16'),
(27, 'email', 'smtp_encryption', 'tls', '2026-09-23 10:25:16'),
(28, 'email', 'from_name', '', '2026-09-23 10:25:16'),
(29, 'email', 'from_email', '', '2026-09-23 10:25:16'),
(30, 'security', 'otp_expiry_minutes', '10', '2026-09-23 10:25:16'),
(31, 'security', 'session_timeout_minutes', '30', '2026-09-23 10:25:16'),
(32, 'security', '2fa_enabled', '1', '2026-09-23 10:25:16');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `designation` varchar(150) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `content` text NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `designation`, `profile_image`, `rating`, `content`, `status`, `created_at`, `updated_at`) VALUES
(2, 'test', 'frontend', 'testimonials/65261a7738a9d1cda6daf935ce8a92a5.png', 5, 'It is typically a corrupted version of De finibus bonorum et malorum, a 1st-century BC text by the Roman statesman and philosopher Cicero, with words altered, added, and removed to make it nonsensical and improper Latin. The first two words are the truncation of dolorem ipsum (\"pain itself\").', 'active', '2026-09-24 12:30:56', '2026-09-24 12:35:46');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `youtube_url` varchar(255) NOT NULL,
  `youtube_video_id` varchar(50) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `youtube_url`, `youtube_video_id`, `thumbnail`, `seo_title`, `seo_description`, `seo_keywords`, `status`, `created_at`, `updated_at`) VALUES
(1, 'test', '', 'https://www.youtube.com/shorts/v2Z0OpBDPts', 'v2Z0OpBDPts', 'https://img.youtube.com/vi/v2Z0OpBDPts/mqdefault.jpg', '', '', '', 'active', '2026-09-24 11:03:00', '2026-09-24 11:03:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_username` (`username`),
  ADD UNIQUE KEY `uniq_email` (`email`);

--
-- Indexes for table `admin_otp`
--
ALTER TABLE `admin_otp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slug` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `fk_blog_admin` (`admin_id`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_submitted_at` (`submitted_at`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_identifier_time` (`identifier`,`created_at`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slug` (`slug`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_group_key` (`setting_group`,`setting_key`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin_otp`
--
ALTER TABLE `admin_otp`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_log_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admin_otp`
--
ALTER TABLE `admin_otp`
  ADD CONSTRAINT `fk_otp_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `fk_blog_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
