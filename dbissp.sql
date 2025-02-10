-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 10, 2025 at 01:44 AM
-- Server version: 8.0.31
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbissp`
--
CREATE DATABASE IF NOT EXISTS `dbissp` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `dbissp`;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('e0NbH9WTHftftWWKXO95fY5VXbLo4uS9SRGQlmT6', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYkd4SkdNV1YxaWxRMThtRkZoWXlWdVR6MmE3QlVFSWJUcUZ4S0Y2OSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nZXQtYWdlbmNpZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MjE6InBhc3N3b3JkX2hhc2hfc2FuY3R1bSI7czo2MDoiJDJ5JDEwJHp2TEpDMFhLRE5TZG9wU2FqWS9YcGVlWlVtdERSdktycGVPLzc4akxtTS5NTUdWWGVMV1p5Ijt9', 1739148438),
('sjX1SC5nbFq0rWJN7fl3GAXVb2f69L0p8AGZL6iB', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZkdsOXlrMGZDbTVOVlUzYTk0RTZHUHE5Mm1USzhGNUNQR1hZR0hiSiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nZXQtbWZvcy83Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCR6dkxKQzBYS0ROU2RvcFNhalkvWHBlZVpVbXREUnZLcnBlTy83OGpMbU0uTU1HVlhlTFdaeSI7czo3OiJwZGZEYXRhIjthOjQ6e3M6NzoicnB0VHlwZSI7czozNDoiSW5mb3JtYXRpb24gU3lzdGVtcyBTdHJhdGVnaWMgUGxhbiI7czo3OiJjeVN0YXJ0IjtpOjIwMjU7czo1OiJjeUVuZCI7aToyMDI2O3M6MTQ6InNlbGVjdGVkQWdlbmN5IjtpOjE7fX0=', 1739151824);

-- --------------------------------------------------------

--
-- Table structure for table `tblagency_fund_sources`
--

DROP TABLE IF EXISTS `tblagency_fund_sources`;
CREATE TABLE IF NOT EXISTS `tblagency_fund_sources` (
  `fnd_ssp_id` int UNSIGNED NOT NULL COMMENT 'Related ISSP ID.',
  `fnd_time` datetime(3) NOT NULL,
  `fnd_source` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Source of fund. [GAA-General Appropiration, GIA-Grant in Aids, OTH-Other funding]',
  `fnd_amount` decimal(14,2) NOT NULL COMMENT 'Total budget amount.',
  PRIMARY KEY (`fnd_ssp_id`,`fnd_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Agency''s total budget according to sources.';

--
-- Dumping data for table `tblagency_fund_sources`
--

INSERT INTO `tblagency_fund_sources` (`fnd_ssp_id`, `fnd_time`, `fnd_source`, `fnd_amount`) VALUES
(6, '2024-12-04 13:25:26.566', '1', '15.00'),
(7, '2025-01-20 14:07:49.821', '1', '15.00');

-- --------------------------------------------------------

--
-- Table structure for table `tblagency_mfos`
--

DROP TABLE IF EXISTS `tblagency_mfos`;
CREATE TABLE IF NOT EXISTS `tblagency_mfos` (
  `mfo_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'MFO (or organizational outcome) ID.',
  `mfo_ssp_id` int UNSIGNED NOT NULL COMMENT 'Related ISSP ID.',
  `mfo_desc` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Description of the MFO/organizational outcome.',
  PRIMARY KEY (`mfo_id`),
  KEY `tblagency_mfos_ibfk_1` (`mfo_ssp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Major Final Outputs or organizational outcome an agency is mandated to deliver in the implementation of programs, activities, and projects.';

--
-- Dumping data for table `tblagency_mfos`
--

INSERT INTO `tblagency_mfos` (`mfo_id`, `mfo_ssp_id`, `mfo_desc`) VALUES
(2, 6, 'fgdgdfdf'),
(3, 7, 'fgdgdfdf'),
(4, 7, 'fgdgdfdf');

-- --------------------------------------------------------

--
-- Table structure for table `tblagency_mfo_concerns`
--

DROP TABLE IF EXISTS `tblagency_mfo_concerns`;
CREATE TABLE IF NOT EXISTS `tblagency_mfo_concerns` (
  `con_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Agency Concern ID.',
  `con_ops_id` int UNSIGNED NOT NULL COMMENT 'Related MFO/organizational operations outcome.',
  `con_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Description of concern/problem.',
  PRIMARY KEY (`con_id`),
  KEY `con_ops_id` (`con_ops_id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Strategic concerns for ICT use. Refers to barriers/obstacles that hinder in the performance of the MFO.';

--
-- Dumping data for table `tblagency_mfo_concerns`
--

INSERT INTO `tblagency_mfo_concerns` (`con_id`, `con_ops_id`, `con_desc`) VALUES
(78, 56, 'fgfg'),
(79, 57, 'fgfg'),
(80, 58, 'dsfgdsfg');

-- --------------------------------------------------------

--
-- Table structure for table `tblagency_mfo_ict_uses`
--

DROP TABLE IF EXISTS `tblagency_mfo_ict_uses`;
CREATE TABLE IF NOT EXISTS `tblagency_mfo_ict_uses` (
  `use_con_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `use_time` datetime(3) NOT NULL,
  `use_desc` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`use_con_id`,`use_time`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblagency_mfo_ict_uses`
--

INSERT INTO `tblagency_mfo_ict_uses` (`use_con_id`, `use_time`, `use_desc`) VALUES
(78, '2024-12-04 13:25:43.846', 'hhg'),
(79, '2025-01-20 14:07:49.838', 'hhg'),
(80, '2025-01-20 14:07:49.936', 'gdsfg');

-- --------------------------------------------------------

--
-- Table structure for table `tblagency_mfo_operations`
--

DROP TABLE IF EXISTS `tblagency_mfo_operations`;
CREATE TABLE IF NOT EXISTS `tblagency_mfo_operations` (
  `ops_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ops_mfo_id` int UNSIGNED NOT NULL,
  `ops_desc` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`ops_id`),
  KEY `tblagency_mfos_operations_ibfk_1` (`ops_mfo_id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblagency_mfo_operations`
--

INSERT INTO `tblagency_mfo_operations` (`ops_id`, `ops_mfo_id`, `ops_desc`) VALUES
(56, 2, 'gghjj'),
(57, 3, 'gghjj'),
(58, 4, 'dsfg');

-- --------------------------------------------------------

--
-- Table structure for table `tblaltered_data`
--

DROP TABLE IF EXISTS `tblaltered_data`;
CREATE TABLE IF NOT EXISTS `tblaltered_data` (
  `alt_id` int NOT NULL AUTO_INCREMENT,
  `alt_ssp_id` int NOT NULL,
  `alt_field` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alt_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `alt_mfo_id` int DEFAULT NULL,
  `alt_ops_id` int DEFAULT NULL,
  `alt_con_id` int DEFAULT NULL,
  `alt_ssp_version` int DEFAULT NULL,
  `alt_fnd_time` datetime(3) DEFAULT NULL,
  `alt_dt_revised` datetime NOT NULL,
  PRIMARY KEY (`alt_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblaudit_trail`
--

DROP TABLE IF EXISTS `tblaudit_trail`;
CREATE TABLE IF NOT EXISTS `tblaudit_trail` (
  `log_id` int NOT NULL AUTO_INCREMENT COMMENT 'Unique row identifier',
  `log_usr_id` int NOT NULL COMMENT 'User idnetification',
  `log_action` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `log_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=576 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblaudit_trail`
--

INSERT INTO `tblaudit_trail` (`log_id`, `log_usr_id`, `log_action`, `log_date`) VALUES
(428, 1, 'Added New Agency/Institution Entry: Food and Nutrition Research Institute', '2024-09-11 08:55:43'),
(429, 1, 'Added New Funding Source Entry: General Administration Account', '2024-09-11 08:56:22'),
(430, 1, 'Added New Funding Source Entry: Externally Funded', '2024-09-11 08:56:47'),
(431, 1, 'Added New Item Category Entry: ICT TRAINING', '2024-09-11 08:58:08'),
(432, 1, 'Added New Item Category Entry: ICT Subscription Expense', '2024-09-11 08:58:39'),
(433, 1, 'Added New Item Category Entry: ICT Software Subscription', '2024-09-11 08:58:51'),
(434, 1, 'Added New Item Category Entry: Communication Expense', '2024-09-11 08:59:28'),
(435, 1, 'Added New Item Category Entry: ICT Repairs and Maintenance', '2024-09-11 08:59:40'),
(436, 1, 'Added New Item Category Entry: PROFESSIONAL SERVICES', '2024-09-11 08:59:49'),
(437, 1, 'Added New Item Category Entry: CONSULTANCY SERVICES', '2024-09-11 08:59:59'),
(438, 1, 'Added New Item Category Entry: ICT MACHINERIES AND EQUIPMENT', '2024-09-11 09:00:10'),
(439, 1, 'Added New Item Category Entry: SEMI-EXPENDABLE ICT MACHINERIES AND EQUIPMENT', '2024-09-11 09:00:19'),
(440, 1, 'Added New ICT Item Entry: Laptop', '2024-09-11 09:01:49'),
(441, 1, 'Added New ICT Item Entry: 65\" 4K Interactive UHD Monitor/ Electronic Board', '2024-09-11 09:02:26'),
(442, 1, 'Added New ICT Item Entry: Rehabilitation and upgrading of DOST Fiber Optic Network and Telephone Infrastructure', '2024-09-11 09:06:21'),
(443, 1, 'Added New ICT Item Entry: SG 19 x 12 mos. x 1 Staff', '2024-09-11 09:07:09'),
(444, 1, 'Added New ICT Item Entry: FIBER OPTIC CABLE', '2024-09-11 09:07:55'),
(445, 1, 'Added New Item Category Entry: PRINTING EQUIPMENT', '2024-09-12 02:41:27'),
(446, 1, 'Added New ICT Item Entry: High-Level Multifunction Printer (Heavy Duty)', '2024-09-12 02:42:19'),
(447, 1, 'Added New ICT Item Entry: Training on IT Project Management', '2024-09-12 02:43:37'),
(448, 1, 'Updated Existing ICT Item Entry: Training on IT Project Management', '2024-09-12 02:43:47'),
(449, 1, 'Added New ICT Item Entry: Cloud Live Site', '2024-09-12 02:44:25'),
(450, 1, 'Added New ICT Item Entry: Secure Socket Layer Subscription (3 Years)', '2024-09-12 02:44:58'),
(451, 1, 'Added New User Account: Pedro Juan P. Dela Cruz III', '2024-09-12 02:46:14'),
(452, 1, 'Added New User Account: Shiela Jeane  Caraan ', '2024-09-12 02:58:11'),
(453, 36, 'Added New Office Entry: Planning and Evaluation Service', '2024-09-12 03:03:52'),
(454, 36, 'Added New Office Entry: Information Technology Division', '2024-09-12 03:04:22'),
(455, 36, 'Added New Office Entry: General Service Division', '2024-09-12 03:04:43'),
(456, 36, 'Added New Office Entry: General Service Division1', '2024-09-12 03:05:08'),
(457, 36, 'Updated Existing Office Entry: Personnel Division', '2024-09-12 03:07:02'),
(458, 36, 'Added New User Account: John  Dela Cruz ', '2024-09-12 03:19:53'),
(459, 36, 'Added New User Account: Gina  Santos ', '2024-09-19 03:00:15'),
(460, 1, 'Updated Existing User Account: John  Dela Cruz ', '2024-09-19 03:09:50'),
(461, 36, 'Updated IS Strategy Record of Agency number:43', '2024-09-19 03:26:23'),
(462, 36, 'Addew New Proposed Database Required Entry: ', '2024-09-19 05:22:24'),
(463, 36, 'Addew New Proposed Proposed IS Entry: ', '2024-09-19 05:23:44'),
(464, 36, 'Addew New Proposed Database Required Entry: ', '2024-09-19 05:25:51'),
(465, 36, 'Addew New Proposed Proposed IS Entry: ', '2024-09-19 05:25:55'),
(466, 36, 'Updated IS Strategy Record of Agency number:43', '2024-09-19 05:25:59'),
(467, 36, 'Addew New Proposed ICT Project Entry: MAXIMIZING THE GAINS FROM INTERNATIONAL COLLABORATIONS', '2024-09-19 05:28:04'),
(468, 36, 'Addew New Proposed ICT Project Entry: DOST SCIENCE AND TECHNOLOGY (S&T) FELLOWS PROGRAM', '2024-09-19 05:29:00'),
(469, 36, 'Addew New Proposed ICT Project Entry: SUPPORT TO THE IMPLEMENTATION OF THE BALIK SCIENTIST PROGRAM (BSP) PURSUANT TO RA NO. 11035 OTHERWISE KNOWN AS THE BALIK SCIENTIST ACT', '2024-09-19 05:29:27'),
(470, 36, 'Addew New Proposed ICT Project Entry: GIA PROJECT: SUPPORT TO THE MANAGEMENT OF DOST-R&D AND GIA PROGRAM', '2024-09-19 05:30:31'),
(471, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:32:12'),
(472, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:33:12'),
(473, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:35:25'),
(474, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:36:13'),
(475, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:37:02'),
(476, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:38:06'),
(477, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:38:48'),
(478, 36, 'Added new Performance Measurement Framework entry', '2024-09-19 05:41:11'),
(479, 36, 'Added new Performance Measurement Framework entry', '2024-09-19 05:41:46'),
(480, 36, 'Added new Performance Measurement Framework entry', '2024-09-19 05:42:26'),
(481, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:43:24'),
(482, 36, 'Addew New Proposed ICT Project Entry: HARMONIZATION OF DOST REGIONAL OFFICES INFORMATION SYSTEMS', '2024-09-19 05:44:02'),
(483, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 05:44:40'),
(484, 36, 'Added new Performance Measurement Framework entry', '2024-09-19 05:44:54'),
(485, 36, 'Added new Resource Requirements entry', '2024-09-19 05:46:26'),
(486, 36, 'Added new Resource Requirements entry', '2024-09-19 05:47:04'),
(487, 36, 'Added new Resource Requirements entry', '2024-09-19 05:47:42'),
(488, 36, 'Updated ISSP record Status to: 2', '2024-09-19 06:08:13'),
(489, 35, 'Updated ISSP record Status to: 5', '2024-09-19 06:10:25'),
(490, 1, 'Updated ISSP record Status to: 3', '2024-09-19 06:11:23'),
(491, 36, 'Updated ISSP record Status to: 2', '2024-09-19 06:12:35'),
(492, 35, 'Updated ISSP record Status to: 5', '2024-09-19 06:13:05'),
(493, 1, 'Updated ISSP record Status to: 3', '2024-09-19 06:13:23'),
(494, 36, 'Updated ISSP record Status to: 2', '2024-09-19 06:15:03'),
(495, 35, 'Updated ISSP record Status to: 5', '2024-09-19 06:15:13'),
(496, 36, 'Addew New Proposed Proposed IS Entry: ', '2024-09-19 06:20:07'),
(497, 36, 'Updated Existing Proposed IS Entry: ', '2024-09-19 06:20:23'),
(498, 36, 'Addew New Proposed Database Required Entry: ', '2024-09-19 06:20:45'),
(499, 36, 'Updated Existing Database Required Entry: ', '2024-09-19 06:20:55'),
(500, 36, 'Addew New Proposed ICT Project Entry: fggdgd', '2024-09-19 06:21:21'),
(501, 36, 'Updated Existing ICT Project Entry: 1111fggdgd', '2024-09-19 06:21:29'),
(502, 36, 'Added new Resource Requirements entry', '2024-09-19 06:21:46'),
(503, 36, 'Deleted a Resource Requirements entry', '2024-09-19 06:22:49'),
(504, 36, 'Added new ICT Project Resource Requirements entry', '2024-09-19 06:23:15'),
(505, 36, 'Updated ICT Project Resource Requirements Record with ID number: 30', '2024-09-19 06:23:24'),
(506, 36, 'Deleted an ICT Project Resource Requirements entry', '2024-09-19 06:23:52'),
(507, 1, 'Added New Agency/Institution Entry: Food and Nutrition Research Institute', '2024-09-23 00:03:07'),
(508, 1, 'Added New Funding Source Entry: General Appropriations Act', '2024-09-23 00:03:44'),
(509, 1, 'Added New Item Category Entry: ICT Software', '2024-09-23 00:03:58'),
(510, 1, 'Added New Item Category Entry: ICT Equipment', '2024-09-23 00:05:01'),
(511, 1, 'Added New ICT Item Entry: Desktop Computer (Highly Technical)', '2024-09-23 00:07:23'),
(512, 1, 'Added New ICT Item Entry: Small Office Projector', '2024-09-23 00:08:47'),
(513, 1, 'Added New Item Category Entry: Printing Equipment', '2024-09-23 00:09:15'),
(514, 1, 'Added New ICT Item Entry: High-Level Multifunction Printer (Heavy Duty)', '2024-09-23 00:10:08'),
(515, 1, 'Added New ICT Item Entry: Wide Format Printer', '2024-09-23 00:11:08'),
(516, 1, 'Added New ICT Item Entry: Barcode/QR Printer', '2024-09-23 00:11:51'),
(517, 1, 'Added New ICT Item Entry: Latest MS Office Package (Perpetual License)', '2024-09-23 00:13:19'),
(518, 1, 'Added New Item Category Entry: ICT Training', '2024-09-23 00:14:01'),
(519, 1, 'Added New ICT Item Entry: Training on IT Project Management', '2024-09-23 00:14:31'),
(520, 1, 'Added New Agency/Institution Entry: Department of Science and Technology- Central Office', '2024-09-23 00:16:02'),
(521, 1, 'Added New User Account: Shiela Jeane J Caraan ', '2024-09-23 00:16:35'),
(522, 1, 'Added New User Account: Renato U. Solidum Jr.', '2024-09-23 00:17:25'),
(523, 1, 'Added New Funding Source Entry: Externally Funded', '2024-09-23 00:28:11'),
(524, 39, 'Addew New Proposed Database Required Entry: ', '2024-09-23 00:35:07'),
(525, 39, 'Addew New Proposed Proposed IS Entry: ', '2024-09-23 00:35:13'),
(526, 39, 'Updated IS Strategy Record of Agency number:45', '2024-09-23 00:35:44'),
(527, 39, 'Updated IS Strategy Record of Agency number:45', '2024-09-23 00:36:22'),
(528, 39, 'Addew New Proposed ICT Project Entry: REHABILITATION OF AN ENTERPRISE-WIDE DOST-CO DATA CENTER', '2024-09-23 00:38:02'),
(529, 39, 'Addew New Proposed ICT Project Entry: OPTIMIZING IT INVESTMENTS TOWARDS A RESPONSIVE AND EFFICIENT DIGITAL WORKPLACE AT DOST', '2024-09-23 00:38:26'),
(530, 39, 'Addew New Proposed ICT Project Entry: HARMONIZATION OF DOST REGIONAL OFFICES INFORMATION SYSTEMS', '2024-09-23 00:38:55'),
(531, 39, 'Addew New Proposed ICT Project Entry: SUPPORT TO THE MANAGEMENT OF DOST-R&D AND GIA PROGRAM', '2024-09-23 00:39:39'),
(532, 39, 'Added New Office Entry: Planning and Evaluation Service', '2024-09-23 00:41:17'),
(533, 39, 'Added New Office Entry: Administrative and Legal Service', '2024-09-23 00:42:02'),
(534, 39, 'Updated Existing Office Entry: Planning and Evaluation Service', '2024-09-23 00:42:17'),
(535, 39, 'Added New Office Entry: Financial and Management Service', '2024-09-23 00:42:49'),
(536, 39, 'Added New Office Entry: Information Technology Division', '2024-09-23 00:43:17'),
(537, 39, 'Added New Office Entry: Policy Development and Planning Division', '2024-09-23 00:44:45'),
(538, 39, 'Added New Office Entry: Program Coordination and Monitoring Division', '2024-09-23 00:45:20'),
(539, 39, 'Added New User Account: Jayson B Florendo ', '2024-09-23 00:46:19'),
(540, 39, 'Added New User Account: Morelle R Pirante ', '2024-09-23 00:47:50'),
(541, 39, 'Added New User Account: Jamel R Lesiguez ', '2024-09-23 00:48:33'),
(542, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:49:31'),
(543, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:49:52'),
(544, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:50:05'),
(545, 39, 'Added new Performance Measurement Framework entry', '2024-09-23 00:51:02'),
(546, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:51:33'),
(547, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:51:48'),
(548, 39, 'Added new Performance Measurement Framework entry', '2024-09-23 00:52:21'),
(549, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:52:41'),
(550, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:52:57'),
(551, 39, 'Added new Performance Measurement Framework entry', '2024-09-23 00:53:32'),
(552, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 00:53:52'),
(553, 39, 'Added new Resource Requirements entry', '2024-09-23 00:54:13'),
(554, 39, 'Added new Resource Requirements entry', '2024-09-23 00:54:24'),
(555, 39, 'Added new Resource Requirements entry', '2024-09-23 00:54:39'),
(556, 39, 'Added new Resource Requirements entry', '2024-09-23 00:54:55'),
(557, 39, 'Added new Resource Requirements entry', '2024-09-23 00:55:24'),
(558, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 01:24:14'),
(559, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 01:24:21'),
(560, 39, 'Added new ICT Project Resource Requirements entry', '2024-09-23 01:24:27'),
(561, 39, 'Added new Performance Measurement Framework entry', '2024-09-23 01:25:23'),
(562, 39, 'Added new Performance Measurement Framework entry', '2024-09-23 01:25:26'),
(563, 39, 'Added new Performance Measurement Framework entry', '2024-09-23 01:25:29'),
(564, 39, 'Deleted a Performance Measurement Framework entry', '2024-09-23 01:25:58'),
(565, 39, 'Updated ISSP record Status to: 2', '2024-09-23 01:29:52'),
(566, 39, 'Updated ISSP record Status to: 2', '2024-09-23 01:30:19'),
(567, 39, 'Updated ISSP record Status to: 2', '2024-09-23 01:33:03'),
(568, 40, 'Updated ISSP record Status to: 5', '2024-09-23 01:33:41'),
(569, 1, 'Added New Agency/Institution Entry: National Academy', '2024-09-30 07:47:18'),
(570, 1, 'Added New Funding Source Entry: GIA', '2024-09-30 07:47:49'),
(571, 1, 'Added New Agency/Institution Entry: National Academy', '2024-09-30 07:48:10'),
(572, 1, 'Added New Item Category Entry: Software Subscription', '2024-09-30 07:48:36'),
(573, 1, 'Added New ICT Item Entry: Zoom Application', '2024-09-30 07:49:48'),
(574, 1, 'Added New User Account: Sarah  Smith ', '2024-09-30 08:01:38'),
(575, 1, 'Added New User Account: Cezar  Pedraza ', '2024-09-30 08:04:38');

-- --------------------------------------------------------

--
-- Table structure for table `tblaudit_trail_logs`
--

DROP TABLE IF EXISTS `tblaudit_trail_logs`;
CREATE TABLE IF NOT EXISTS `tblaudit_trail_logs` (
  `log_id` int NOT NULL AUTO_INCREMENT COMMENT 'Unique row identifier',
  `log_usr_id` int NOT NULL COMMENT 'User identification',
  `log_ssp_id` int DEFAULT NULL COMMENT 'Related ISSP ID',
  `log_agn_id` int DEFAULT NULL,
  `log_action` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Action performed',
  `log_module` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Module name',
  `log_mod_field` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `log_mod_id` varchar(24) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'ID of Affected module',
  `log_new_value` text COLLATE utf8mb4_general_ci COMMENT 'New value of data',
  `log_old_value` text COLLATE utf8mb4_general_ci COMMENT 'old value of data',
  `log_ssp_revision` int DEFAULT NULL,
  `log_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'date & time the changes occured',
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblaudit_trail_logs`
--

INSERT INTO `tblaudit_trail_logs` (`log_id`, `log_usr_id`, `log_ssp_id`, `log_agn_id`, `log_action`, `log_module`, `log_mod_field`, `log_mod_id`, `log_new_value`, `log_old_value`, `log_ssp_revision`, `log_date`) VALUES
(30, 6, NULL, NULL, 'Updated ISSP record Status to: 2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 01:37:10'),
(31, 7, NULL, NULL, 'Updated ISSP record Status to: 5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 01:37:40'),
(32, 1, NULL, NULL, 'Updated ISSP record Status to: 3', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 02:04:00'),
(33, 6, NULL, NULL, 'Updated ISSP record Status to: 2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-06 02:10:22'),
(34, 6, 7, NULL, 'Update', 'Human Resources', 'ssp_prmnt_male', NULL, '16', '15', 1, '2025-02-07 01:24:47'),
(35, 6, NULL, NULL, 'Updated ISSP record Status to: 2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 01:24:52'),
(36, 7, NULL, NULL, 'Updated ISSP record Status to: 5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 03:11:21'),
(37, 1, NULL, NULL, 'Updated ISSP record Status to: 3', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:22:02'),
(38, 6, 7, NULL, 'Update', 'Human Resources', 'ssp_nprmnt_male', NULL, '47', '45', 2, '2025-02-07 07:59:36'),
(39, 6, NULL, NULL, 'Updated ISSP record Status to: 2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:22:53'),
(40, 7, NULL, NULL, 'Updated ISSP record Status to: 5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:24:43'),
(41, 1, NULL, NULL, 'Updated ISSP record Status to: 3', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:25:41'),
(42, 6, 7, NULL, 'Update', 'Human Resources', 'ssp_prmnt_female', NULL, '14', '42', 3, '2025-02-07 08:00:10'),
(43, 6, NULL, NULL, 'Updated ISSP record Status to: 2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:26:39'),
(44, 7, NULL, NULL, 'Updated ISSP record Status to: 5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:26:54'),
(45, 1, NULL, NULL, 'Updated ISSP record Status to: 3', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:58:08'),
(46, 6, NULL, NULL, 'Updated ISSP record Status to: 2', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:58:20'),
(47, 7, NULL, NULL, 'Updated ISSP record Status to: 5', NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-07 07:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `tbldost_agencies`
--

DROP TABLE IF EXISTS `tbldost_agencies`;
CREATE TABLE IF NOT EXISTS `tbldost_agencies` (
  `agn_id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Agency ID.',
  `agn_code` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Agency acronym as code.',
  `agn_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of agency.',
  `agn_head_fname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'First Name of head of agency.',
  `agn_head_mi` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Middle Initial of head of agency.',
  `agn_head_lname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Last Name of head of agency.',
  `agn_head_sfx` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Suffix of head of agency.',
  `agn_cntct_fname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'First Name of agency contact person.',
  `agn_cntct_mi` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Middle Initial of agency contact person.',
  `agn_cntct_lname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Last Name of agency contact person.',
  `agn_cntct_sfx` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Suffix of agency contact person.',
  `agn_cntct_num` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Contact number/s of the contact person',
  `agn_cntct_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Email address of the contact person',
  `agn_website` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Address of website.',
  `agn_group` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Grouping to identify if agency is Central Office (CO), Regional Office (RO), or Attached Agency (AA).',
  `agn_isp_fname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'First Name of agency''s designated IS Planner.',
  `agn_isp_mi` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Middle Initial of agency''s designated IS Planner.',
  `agn_isp_lname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Last Name of agency''s designated IS Planner.',
  `agn_isp_sfx` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Suffix Name of agency''s designated IS Planner.',
  `agn_isp_position` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Position of IS Planner.',
  `agn_isp_office` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Organizational unit of the IS Planner.',
  `agn_isp_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Email address of the IS Planner.',
  `agn_isp_contact` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Contact number/s of the IS Planner.',
  `agn_plantilla` int UNSIGNED NOT NULL COMMENT 'Number of actual plantilla positions.',
  `agn_regional` tinyint UNSIGNED NOT NULL COMMENT 'Number of regional/extension offices',
  `agn_provincial` tinyint UNSIGNED NOT NULL COMMENT 'Number of provincial offices',
  `agn_other_offices` tinyint UNSIGNED NOT NULL COMMENT 'Number of other offices (District, Fields, etc.)',
  `agn_logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `agn_dt_added` date NOT NULL COMMENT 'Date when the record is added',
  `agn_isActive` tinyint NOT NULL DEFAULT '1' COMMENT 'Active = 1 , Inactive = 0',
  PRIMARY KEY (`agn_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Library of all DOST Agencies';

--
-- Dumping data for table `tbldost_agencies`
--

INSERT INTO `tbldost_agencies` (`agn_id`, `agn_code`, `agn_name`, `agn_head_fname`, `agn_head_mi`, `agn_head_lname`, `agn_head_sfx`, `agn_cntct_fname`, `agn_cntct_mi`, `agn_cntct_lname`, `agn_cntct_sfx`, `agn_cntct_num`, `agn_cntct_email`, `agn_website`, `agn_group`, `agn_isp_fname`, `agn_isp_mi`, `agn_isp_lname`, `agn_isp_sfx`, `agn_isp_position`, `agn_isp_office`, `agn_isp_email`, `agn_isp_contact`, `agn_plantilla`, `agn_regional`, `agn_provincial`, `agn_other_offices`, `agn_logo`, `agn_dt_added`, `agn_isActive`) VALUES
(1, 'FNRI', 'Food and Nutrition Research Institute', 'Lucy', 'G.', 'Razanto', NULL, 'Shiela Jeane', 'J.', 'Caraan', NULL, '478784521', 'sjjcaraan@dost.gov.ph', 'http://10.10.10.64/mantisbt/view.php?id=155v', '5', 'Girlie', 'S.', 'Santos', NULL, 'Planning Officer IV', '', 'sjjinahon@gmail.com', '96566', 180, 15, 90, 43, '12.jpg', '2024-12-03', 1),
(2, 'T', 'test', 'ddf', '', 'dsffd', NULL, '', '', '', '', '', '', 'http://10.10.10.64/mantisbt', '2', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 'image (18).png', '2024-12-04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbldost_agency_offices`
--

DROP TABLE IF EXISTS `tbldost_agency_offices`;
CREATE TABLE IF NOT EXISTS `tbldost_agency_offices` (
  `ofc_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Office ID.',
  `ofc_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related Agency ID.',
  `ofc_code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Office Code',
  `ofc_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the office/division/section/unit of the agency.',
  `ofc_head_fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Office head first name',
  `ofc_head_mi` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Office head middle initial',
  `ofc_head_lname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Office head last name',
  `ofc_head_sfx` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Office head suffix name',
  `ofc_ofc_id` int UNSIGNED DEFAULT NULL COMMENT 'Parent Office ID.',
  PRIMARY KEY (`ofc_id`),
  KEY `ofc_agn_id` (`ofc_agn_id`),
  KEY `ofc_ofc_id` (`ofc_ofc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Library of all offices, divisions, sections, and/or units within an agency.';

--
-- Dumping data for table `tbldost_agency_offices`
--

INSERT INTO `tbldost_agency_offices` (`ofc_id`, `ofc_agn_id`, `ofc_code`, `ofc_name`, `ofc_head_fname`, `ofc_head_mi`, `ofc_head_lname`, `ofc_head_sfx`, `ofc_ofc_id`) VALUES
(1, 1, 'ITD', 'Information Technology Division', 'fasffasfsa', 'a.', 'asaasddas', NULL, NULL),
(2, 1, 'PEU', 'Plannning and Evaluation Unit', 'dsfsdv', 'v.', 'sdsdds', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbldost_agency_profiles`
--

DROP TABLE IF EXISTS `tbldost_agency_profiles`;
CREATE TABLE IF NOT EXISTS `tbldost_agency_profiles` (
  `agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related Agency ID',
  `agn_mndt_legal` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Agency mandate (legal basis)',
  `agn_mndt_func` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Agency mandate (functions)',
  `agn_vision` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Vision statement',
  `agn_mission` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Mission statement',
  `agn_func_chart` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the functional interface chart image',
  `agn_org_chart` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the official organizational chart image',
  `agn_ict_orgchart` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the existing ICT Organizational Structure',
  `agn_open` tinyint NOT NULL DEFAULT '0',
  KEY `agn_id` (`agn_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Extended information profile of an agency';

--
-- Dumping data for table `tbldost_agency_profiles`
--

INSERT INTO `tbldost_agency_profiles` (`agn_id`, `agn_mndt_legal`, `agn_mndt_func`, `agn_vision`, `agn_mission`, `agn_func_chart`, `agn_org_chart`, `agn_ict_orgchart`, `agn_open`) VALUES
(1, 'fddf', 'ddf', 'dgddf', 'dfdfgfdf', 'Red Green Illustrated Festive Christmas Happy Holiday Gift Tag.png', 'image (15).png', 'Red Gold Playful Illustrative Christmas Ready to Print Envelope A4.png', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblict_equipment_distributions`
--

DROP TABLE IF EXISTS `tblict_equipment_distributions`;
CREATE TABLE IF NOT EXISTS `tblict_equipment_distributions` (
  `dst_ict_id` int UNSIGNED DEFAULT NULL,
  `dst_year` year NOT NULL,
  `dst_qty` int NOT NULL,
  `dst_cost` decimal(14,2) NOT NULL,
  `dst_res_id` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblict_equipment_distributions`
--

INSERT INTO `tblict_equipment_distributions` (`dst_ict_id`, `dst_year`, `dst_qty`, `dst_cost`, `dst_res_id`) VALUES
(NULL, 2025, 12, '12000000.00', 7),
(NULL, 2025, 1, '160000.00', 8),
(NULL, 2025, 12, '132000.00', 9),
(NULL, 2025, 1, '1000000.00', 10),
(NULL, 2025, 2, '22000.00', 11),
(13, 2025, 54, '54000000.00', NULL),
(14, 2025, 1, '160000.00', NULL),
(15, 2025, 5, '55000.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblict_equipment_services`
--

DROP TABLE IF EXISTS `tblict_equipment_services`;
CREATE TABLE IF NOT EXISTS `tblict_equipment_services` (
  `ict_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Equipment ID.',
  `ict_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related Agency ID.',
  `ict_ofc_id` int UNSIGNED NOT NULL COMMENT 'Related Office ID. Refers to specific office where object/item is needed.',
  `ict_category` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Categorize if Office Productivity (OP), Internal ICT Project (IP), Grant-in-Aid (GA), Cross-Agency ICT Project (CA), or Continuing Cost (CC).',
  `ict_prj_id` int UNSIGNED NOT NULL COMMENT 'Related ICT project if IP or CA.',
  `ict_aclass` tinyint UNSIGNED NOT NULL COMMENT 'Classified into Allotment Class CO (1) or MOOE (2).',
  `ict_itm_id` int UNSIGNED NOT NULL COMMENT 'Related ICT expense item (Object of Expenditures).',
  `ict_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the equipment.',
  PRIMARY KEY (`ict_id`),
  KEY `ict_agn_id` (`ict_agn_id`),
  KEY `ict_prj_id` (`ict_prj_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ICT equipment and services to be deployed (e.g. laptop, printers, etc.) that may categorized per Object of Expenditures and classified into Allotment Class.';

--
-- Dumping data for table `tblict_equipment_services`
--

INSERT INTO `tblict_equipment_services` (`ict_id`, `ict_agn_id`, `ict_ofc_id`, `ict_category`, `ict_prj_id`, `ict_aclass`, `ict_itm_id`, `ict_name`) VALUES
(1, 1, 1, '1', 1, 1, 2, 'ICT Subscription (Cloud Services)'),
(2, 1, 2, '1', 1, 1, 1, 'Internet Subscription Expenses'),
(3, 1, 1, '1', 1, 2, 4, 'UPS 5 KVA'),
(4, 1, 1, '1', 2, 1, 2, 'ICT Subscription (Cloud Services)'),
(5, 1, 1, '1', 2, 1, 3, 'Highly Technical Laptop'),
(6, 1, 2, '1', 2, 2, 7, '40KW Precision Air Conditioner'),
(7, 1, 1, '1', 1, 1, 5, '40KW Precision Air Conditioner'),
(8, 1, 1, '1', 4, 1, 2, 'ICT Subscription (Cloud Services)'),
(9, 1, 1, '1', 7, 1, 1, 'Internet Subscription Expenses'),
(10, 1, 1, '1', 8, 1, 1, 'Internet Subscription Expenses'),
(11, 1, 1, '1', 8, 2, 4, 'UPS 5 KVA'),
(12, 1, 1, '1', 6, 1, 5, '40KW Precision Air Conditioner'),
(13, 1, 1, '1', 1, 1, 1, 'Internet Subscription Expenses'),
(14, 1, 1, '1', 1, 1, 3, 'Highly Technical Laptop'),
(15, 1, 1, '1', 1, 2, 6, 'Latest MS Windows Software');

-- --------------------------------------------------------

--
-- Table structure for table `tblict_org_structure`
--

DROP TABLE IF EXISTS `tblict_org_structure`;
CREATE TABLE IF NOT EXISTS `tblict_org_structure` (
  `org_id` int NOT NULL AUTO_INCREMENT,
  `org_ssp_id` tinyint DEFAULT NULL,
  `org_pos_type` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'permanent/cos',
  `org_position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `org_sg` int DEFAULT NULL,
  `org_no_personnel` int DEFAULT NULL,
  `org_chart_type` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'existing/proposed',
  PRIMARY KEY (`org_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblict_org_structure`
--

INSERT INTO `tblict_org_structure` (`org_id`, `org_ssp_id`, `org_pos_type`, `org_position`, `org_sg`, `org_no_personnel`, `org_chart_type`) VALUES
(1, 6, 'permanent', '7th NNS Anthropometric Team Leader', 15, 47, 'existing'),
(2, 6, 'permanent', 'Academic Tutor', 5, 4, 'existing'),
(3, 6, 'contractual', '2006 NNS Data Encoder', 4, 4, 'existing'),
(4, 6, 'contractual', 'Accountant II', 4, 3, 'existing'),
(5, 6, 'permanent', 'Accountant I', 1, 1, 'proposed'),
(6, 6, 'contractual', 'Academic Tutor', 4, 4, 'proposed'),
(7, 6, 'contractual', 'Accounting Clerk III', 4, 5, 'proposed'),
(8, 6, 'permanent', '7th NNS Data Encoder', 2, 4, 'proposed'),
(9, 6, 'permanent', 'Assistant Electrician', 5, 4, 'existing'),
(10, 6, 'contractual', 'Accountant III', 4, 3, 'existing'),
(11, 6, 'contractual', 'Accounting Clerk I', 4, 3, 'existing'),
(12, 6, 'permanent', 'Accountant II', 1, 2, 'proposed'),
(13, 6, 'contractual', 'Accountant I', 1, 5, 'proposed'),
(14, 6, 'contractual', 'Accountant I', 1, 5, 'proposed'),
(15, 7, 'permanent', '7th NNS Research Assistant', 12, 2, 'existing'),
(16, 7, 'permanent', 'Accounting Clerk I', 15, 15, 'existing'),
(17, 7, 'permanent', 'Administrative Officer IV', 11, 1, 'existing'),
(18, 7, 'contractual', '2006 NNS Data Encoder', 12, 12, 'existing'),
(19, 7, 'contractual', '7th NNS Anthropometric Team Leader', 13, 13, 'existing'),
(20, 7, 'permanent', 'Administrative Aide V', 15, 15, 'proposed'),
(21, 7, 'permanent', 'Administrative Officer I', 16, 16, 'proposed'),
(22, 7, 'contractual', 'Administrative Assistant IV', 17, 17, 'proposed'),
(23, 7, 'contractual', 'Associate Professor 1', 18, 8, 'proposed');

-- --------------------------------------------------------

--
-- Table structure for table `tblict_projects`
--

DROP TABLE IF EXISTS `tblict_projects`;
CREATE TABLE IF NOT EXISTS `tblict_projects` (
  `prj_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Project ID.',
  `prj_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related ISSP ID.',
  `prj_name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name/tile of project.',
  `prj_rank` tinyint UNSIGNED DEFAULT NULL COMMENT 'Ranking priority.',
  `prj_objectives` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Specific objectives.',
  `prj_yr_start` year NOT NULL COMMENT 'Start year of implementation.',
  `prj_yr_end` year NOT NULL COMMENT 'End year of implementation.',
  `prj_deliverables` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'List deliverables (e.g. policies for issuance, trainings to be conducted, covered ISs and DBs identified in Part II-B and II-C, infrastructure, etc.)',
  `prj_lead_agn_id` tinyint UNSIGNED DEFAULT NULL COMMENT 'Agency ID of the lead agency.',
  `prj_implmnt_agncy` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'List of implementing agency IDs separated by tags.',
  `prj_category` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Section in ISSP if ICT project is under Internal (IP), GIA (GA), Cross-Agency (CA).',
  PRIMARY KEY (`prj_id`),
  KEY `prj_agn_id` (`prj_agn_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of all ICT Projects classified into internal, GIA, or cross-agency.';

--
-- Dumping data for table `tblict_projects`
--

INSERT INTO `tblict_projects` (`prj_id`, `prj_agn_id`, `prj_name`, `prj_rank`, `prj_objectives`, `prj_yr_start`, `prj_yr_end`, `prj_deliverables`, `prj_lead_agn_id`, `prj_implmnt_agncy`, `prj_category`) VALUES
(1, 1, 'internal ict project 1', 2, 'dfdfdf', 2025, 2026, '• ddgdfdfdf', 0, '', '1'),
(2, 1, 'internal ict project 2', 1, 'cxxcxvc', 2025, 2027, '• xcxxv', 0, '', '1'),
(3, 1, 'sample project GIA', 0, 'tsadfasdfadsf', 2025, 2025, '• asdfasdfasdf', 0, '', '2'),
(4, 1, 'internal ict project 3', 3, 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et', 2025, 2025, '• Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et', 0, '', '1'),
(5, 1, 'internal ict project 4', 4, 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et', 2025, 2027, '• Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et', 0, '', '1'),
(6, 1, 'fdsf sdsdf sdf sdf sdf sdfs', 5, 'sdf', 2025, 2026, '• sdf', 0, '', '1'),
(7, 1, 'sdgdfg rty 34 dsfgh t435', 6, 'tyghjgh', 2025, 2026, '• jghj', 0, '', '1'),
(8, 1, 'khgjkh g8678 gyu ghjf ghj', 7, 'ghj', 2025, 2028, '• ghjghjgh', 0, '', '1');

-- --------------------------------------------------------

--
-- Table structure for table `tblict_project_measurements`
--

DROP TABLE IF EXISTS `tblict_project_measurements`;
CREATE TABLE IF NOT EXISTS `tblict_project_measurements` (
  `msm_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Performance measurement ID.',
  `msm_prj_id` int UNSIGNED NOT NULL COMMENT 'Related ICT project.',
  `msm_hierarchy` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Cluster hierarchy of outcome or targeted results into Intermediate outcome (IN), Immediate outcome (IM), Outputs (OU).',
  `msm_outcome` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Describe the outcome of the ICT Project.',
  `msm_method` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Data collection method for gathering the required data.',
  `msm_rspnsble` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'The Unit, internal or external to the agency, responsible for collecting the data.',
  PRIMARY KEY (`msm_id`),
  KEY `msm_prj_id` (`msm_prj_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Performance Measurement Framework based on the outcome or result that the agency wants to attain per ICT project.';

--
-- Dumping data for table `tblict_project_measurements`
--

INSERT INTO `tblict_project_measurements` (`msm_id`, `msm_prj_id`, `msm_hierarchy`, `msm_outcome`, `msm_method`, `msm_rspnsble`) VALUES
(1, 1, '1', 'gnfnfg', 'fgfgnfgnfgn', 'fgnfgfgn');

-- --------------------------------------------------------

--
-- Table structure for table `tblict_project_ovis`
--

DROP TABLE IF EXISTS `tblict_project_ovis`;
CREATE TABLE IF NOT EXISTS `tblict_project_ovis` (
  `ovi_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Objectively verifiable indicators (OVI) ID.',
  `ovi_msm_id` int UNSIGNED NOT NULL COMMENT 'Related performance measurement outcome.',
  `ovi_indicator` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Measurable indicators that will prove that the outcomes and outputs mentioned have been achieved.',
  `ovi_baseline` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Corresponding baseline data of the OVI prior to the implementation of the ICT project.',
  `ovi_target` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Enumerate targets of the project for each OVI and using the information in the baseline data.',
  PRIMARY KEY (`ovi_id`),
  KEY `ovi_msm_id` (`ovi_msm_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Objectively verifiable indicators (OVI). List measureable indicators that will prove that the outcomes and outputs have been achieved.';

--
-- Dumping data for table `tblict_project_ovis`
--

INSERT INTO `tblict_project_ovis` (`ovi_id`, `ovi_msm_id`, `ovi_indicator`, `ovi_baseline`, `ovi_target`) VALUES
(1, 1, 'fgngf', 'ggfngnfgn', 'fgnfgnnfg');

-- --------------------------------------------------------

--
-- Table structure for table `tblinfo_systems`
--

DROP TABLE IF EXISTS `tblinfo_systems`;
CREATE TABLE IF NOT EXISTS `tblinfo_systems` (
  `sys_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'IS ID.',
  `sys_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related ISSP.',
  `sys_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the IS.',
  `sys_class` tinyint DEFAULT NULL,
  `sys_rank` tinyint UNSIGNED DEFAULT NULL COMMENT 'Ranking of priority.',
  `sys_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Description of the IS.',
  `sys_yr_start` year NOT NULL COMMENT 'Start year of implementation.',
  `sys_yr_end` year NOT NULL COMMENT 'End year of implementation.',
  `sys_status` tinyint UNSIGNED NOT NULL COMMENT 'identify IS if for development (1)  or for enhancement (2).',
  `sys_strategy` tinyint UNSIGNED NOT NULL COMMENT 'Indicate whether the IS is for in-house development (1), outsourcing (2), a combination of both (3), or ready-made or off-the-\r\nshelf software (4).',
  `sys_scheme` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'State the proposed computing scheme for the IS/SS.',
  `sys_int_user` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'specific office/group/unit within the organization that specifically use the IS.',
  `sys_ext_user` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'All entities that are outside of the organization but make use of the system.',
  `sys_owner` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Organizational unit for which the IS was developed and for which it is accountable for its continuous maintenance and administration.',
  `sys_dbname` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `sys_dbid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sys_parent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Parent IS if the IS is a sub-system.',
  PRIMARY KEY (`sys_id`),
  KEY `sys_agn_id` (`sys_agn_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of all the information systems (ISs) being proposed including its sub-systems.';

--
-- Dumping data for table `tblinfo_systems`
--

INSERT INTO `tblinfo_systems` (`sys_id`, `sys_agn_id`, `sys_name`, `sys_class`, `sys_rank`, `sys_desc`, `sys_yr_start`, `sys_yr_end`, `sys_status`, `sys_strategy`, `sys_scheme`, `sys_int_user`, `sys_ext_user`, `sys_owner`, `sys_dbname`, `sys_dbid`, `sys_parent`) VALUES
(1, 1, 'dfdgdfd', 4, 0, 'fddfdf', 2024, 2026, 2, 2, 'dfdffd', 'dfdfdf', 'dfdfdf', 'dfdfdfdf', '', '1', NULL),
(2, 1, 'dfbf', 3, 0, 'ffbb', 2024, 2026, 2, 1, 'fdbf', 'bffxss', 'ss', 'dgg', '', '1', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblinfo_system_databases`
--

DROP TABLE IF EXISTS `tblinfo_system_databases`;
CREATE TABLE IF NOT EXISTS `tblinfo_system_databases` (
  `db_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Database ID',
  `db_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related Agency ID.',
  `db_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the database.',
  `db_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Description of the database in terms of its purpose and content in general.',
  `db_status` tinyint UNSIGNED NOT NULL COMMENT 'Identify if database is for build-up (1), for conversion (2) or for migration (3).',
  `db_storage` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Identify how or in what form the data is to be stored/preserved.',
  `db_int_user` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Specific office/group/unit within the organization that specifically uses the database.',
  `db_ext_user` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'All entities that are outside of the organization but make use of the database',
  `db_owner` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Organizational unit that will manage the database.',
  `db_infosys` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'Identify the IS that will make use of the database. It may be one or more IS ID enclosed in tags or IS name.',
  `db_yr_start` year NOT NULL,
  `db_yr_end` year NOT NULL,
  PRIMARY KEY (`db_id`),
  KEY `tblinfo_system_databases_ibfk_1` (`db_agn_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of all the databases to be created or enhanced.';

--
-- Dumping data for table `tblinfo_system_databases`
--

INSERT INTO `tblinfo_system_databases` (`db_id`, `db_agn_id`, `db_name`, `db_desc`, `db_status`, `db_storage`, `db_int_user`, `db_ext_user`, `db_owner`, `db_infosys`, `db_yr_start`, `db_yr_end`) VALUES
(1, 1, 'dfdd', 'dddgdf', 2, 'dfdfdf', 'dfddfdf', 'dfdd', 'dfdf', '', 2024, 2026),
(2, 1, 'fbfbf', 'ffbb', 1, 'fg', 'gf', NULL, 'fgg', '', 2024, 2027);

-- --------------------------------------------------------

--
-- Table structure for table `tblissps`
--

DROP TABLE IF EXISTS `tblissps`;
CREATE TABLE IF NOT EXISTS `tblissps` (
  `ssp_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ISSP ID',
  `ssp_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Agency ID. Identify related agency.',
  `ssp_date` date NOT NULL COMMENT 'Date  of the ISSP',
  `ssp_prmnt_male` int UNSIGNED NOT NULL COMMENT 'Total number of permanent male employees',
  `ssp_prmnt_female` int UNSIGNED NOT NULL COMMENT 'Total number of permanent female employees',
  `ssp_cos_male` int UNSIGNED NOT NULL COMMENT 'Total number of contract-of-service (COS) male employees.',
  `ssp_cos_female` int UNSIGNED NOT NULL COMMENT 'Total number of contract-of-service (COS) female employees.',
  `ssp_nprmnt_male` int UNSIGNED NOT NULL COMMENT 'Total number of non-permanent male employees.',
  `ssp_nprmnt_female` int UNSIGNED NOT NULL COMMENT 'Total number of non-permanent female employees.',
  `ssp_revision` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`ssp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Provide main information of the Information System Strategic Plan (ISSP) of an agency.';

--
-- Dumping data for table `tblissps`
--

INSERT INTO `tblissps` (`ssp_id`, `ssp_agn_id`, `ssp_date`, `ssp_prmnt_male`, `ssp_prmnt_female`, `ssp_cos_male`, `ssp_cos_female`, `ssp_nprmnt_male`, `ssp_nprmnt_female`, `ssp_revision`) VALUES
(6, 1, '2024-12-04', 15, 42, 12, 15, 45, 48, NULL),
(7, 1, '2025-01-20', 16, 14, 12, 15, 47, 48, '5-done');

-- --------------------------------------------------------

--
-- Table structure for table `tblissp_cycle_years`
--

DROP TABLE IF EXISTS `tblissp_cycle_years`;
CREATE TABLE IF NOT EXISTS `tblissp_cycle_years` (
  `cyc_id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Cycle Year ID.',
  `cyc_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the cycle year or period of reporting.',
  `cyc_yr_start` year NOT NULL COMMENT 'Starting year of the cycle period.',
  `cyc_yr_end` year NOT NULL COMMENT 'Ending year of the cycle period.',
  `cyc_active` tinyint UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Indicator if reporting period is active (1) or inactive (0).',
  PRIMARY KEY (`cyc_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Define and manage the ISSP''s period of reporting cycle.';

-- --------------------------------------------------------

--
-- Table structure for table `tblissp_diagrams`
--

DROP TABLE IF EXISTS `tblissp_diagrams`;
CREATE TABLE IF NOT EXISTS `tblissp_diagrams` (
  `ssp_id` int UNSIGNED NOT NULL COMMENT 'Related ISSP ID',
  `ssp_ict_situation` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Present ICT situation in terms of mission critical/frontline services.',
  `ssp_isdiagram` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the IS Interface Diagram image (conceptual framework for information systems).',
  `ssp_ntwrklayout` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the proposed network layout image.',
  `ssp_ict_orgchart` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the proposed ICT organizational chart image.',
  `ssp_ict_orgplcmnt` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Directory path to the placement of the proposed ICT organizational structure in the agency organizational chart image.',
  PRIMARY KEY (`ssp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Narratives and diagrams of the ISSP of an agency.';

--
-- Dumping data for table `tblissp_diagrams`
--

INSERT INTO `tblissp_diagrams` (`ssp_id`, `ssp_ict_situation`, `ssp_isdiagram`, `ssp_ntwrklayout`, `ssp_ict_orgchart`, `ssp_ict_orgplcmnt`) VALUES
(6, '<p>d</p>', '12.jpg', '123.jpg', 'qrcode.jpeg', 'qrcode.jpeg'),
(7, '<p>ddgrgdfg dfgdf gdfgdfg</p>', '12.jpg', 'images (2).jfif', 'images (1).jfif', 'DOSTCO_Balde_Gerard_DL.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tblissp_status`
--

DROP TABLE IF EXISTS `tblissp_status`;
CREATE TABLE IF NOT EXISTS `tblissp_status` (
  `sts_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related Agency ID.',
  `sts_ssp_id` int DEFAULT NULL,
  `sts_time` datetime NOT NULL COMMENT 'Date and time the record is created. Served as a secondary key for unique identification of the record.',
  `sts_stage` tinyint UNSIGNED NOT NULL COMMENT 'Status of the ISSP. [0-Preparation, 1-For approval, 2-For Revision, 3-Approved, 4-Submitted, 5-Reviewed, 6-Submitted to DICT, 7-Completed] ',
  `sts_remarks` text COLLATE utf8mb4_general_ci COMMENT 'Remarks, comments, explanations, notes, etc.',
  `sts_usr_id` int DEFAULT NULL,
  PRIMARY KEY (`sts_agn_id`,`sts_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Whole series of past and current reordings of the ISSP status and transactions.';

--
-- Dumping data for table `tblissp_status`
--

INSERT INTO `tblissp_status` (`sts_agn_id`, `sts_ssp_id`, `sts_time`, `sts_stage`, `sts_remarks`, `sts_usr_id`) VALUES
(1, 5, '2024-12-04 10:52:16', 1, '', 6),
(1, 1, '2024-12-04 10:56:45', 1, '', 6),
(1, 0, '2024-12-04 10:57:31', 1, '', 6),
(1, 1, '2024-12-04 11:01:57', 1, '', 6),
(1, 1, '2024-12-04 11:02:22', 1, '', 6),
(1, 1, '2024-12-04 11:02:38', 1, '', 6),
(1, 0, '2024-12-04 11:03:48', 1, '', 6),
(1, 0, '2024-12-04 11:11:07', 1, '', 6),
(1, 0, '2024-12-04 11:11:21', 1, '', 6),
(1, 0, '2024-12-04 11:11:36', 1, '', 6),
(1, 6, '2024-12-04 11:14:19', 1, '', 6),
(1, 6, '2024-12-04 11:15:19', 1, '', 6),
(1, 6, '2024-12-04 13:25:45', 1, '', 6),
(1, 6, '2024-12-04 13:28:29', 1, '', 6),
(1, 0, '2024-12-04 13:29:58', 1, '', 6),
(1, 6, '2024-12-04 13:30:32', 1, '', 6),
(1, 6, '2024-12-04 13:30:45', 1, '', 6),
(1, 6, '2024-12-04 13:32:39', 1, '', 6),
(1, 6, '2024-12-04 13:36:11', 1, '', 6),
(1, 6, '2024-12-06 13:52:19', 1, '', 6),
(1, 6, '2024-12-09 08:57:28', 1, '', 6),
(1, 0, '2024-12-09 09:22:52', 1, '', 6),
(1, 0, '2024-12-11 09:00:07', 1, '', 6),
(1, 0, '2024-12-11 09:00:49', 1, '', 6),
(1, 0, '2024-12-11 09:01:12', 1, '', 6),
(1, 0, '2024-12-11 09:01:25', 1, '', 6),
(1, 0, '2024-12-11 09:01:46', 1, '', 6),
(1, 6, '2024-12-11 09:02:04', 1, '', 6),
(1, 6, '2024-12-11 09:02:19', 1, '', 6),
(1, 6, '2024-12-11 09:02:37', 1, '', 6),
(1, 6, '2024-12-11 09:02:45', 1, '', 6),
(1, 6, '2025-01-03 09:53:43', 1, '', 6),
(1, 6, '2025-01-03 10:30:14', 1, '', 6),
(1, 6, '2025-01-03 10:59:29', 1, '', 6),
(1, 6, '2025-01-10 13:37:08', 1, '', 6),
(1, 6, '2025-01-10 13:38:00', 1, '', 6),
(1, 6, '2025-01-10 13:38:15', 1, '', 6),
(1, 6, '2025-01-10 13:38:38', 1, '', 6),
(1, 6, '2025-01-10 13:38:52', 1, '', 6),
(1, 7, '2025-01-20 14:07:49', 1, '', 6),
(1, 7, '2025-02-06 09:37:10', 2, '', 6),
(1, 7, '2025-02-06 09:37:40', 5, '', 7),
(1, 7, '2025-02-06 10:04:00', 3, 'for revision', 1),
(1, 7, '2025-02-07 09:24:52', 2, '', 6),
(1, 7, '2025-02-07 11:11:21', 5, '', 7),
(1, 7, '2025-02-07 15:22:02', 3, 'may mali pa rin', 1),
(1, 7, '2025-02-07 15:22:53', 2, '', 6),
(1, 7, '2025-02-07 15:24:43', 5, '', 7),
(1, 7, '2025-02-07 15:25:41', 3, 'pahabol', 1),
(1, 7, '2025-02-07 15:26:39', 2, '', 6),
(1, 7, '2025-02-07 15:26:54', 5, '', 7),
(1, 7, '2025-02-07 15:58:08', 3, 'test', 1),
(1, 7, '2025-02-07 15:58:20', 2, '', 6),
(1, 7, '2025-02-07 15:59:21', 5, '', 7);

-- --------------------------------------------------------

--
-- Table structure for table `tblissp_status_list`
--

DROP TABLE IF EXISTS `tblissp_status_list`;
CREATE TABLE IF NOT EXISTS `tblissp_status_list` (
  `stat_id` int UNSIGNED NOT NULL,
  `stat_desc` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`stat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblissp_status_list`
--

INSERT INTO `tblissp_status_list` (`stat_id`, `stat_desc`) VALUES
(1, 'In-preparation'),
(2, 'For Review/Approval'),
(3, 'For Revision'),
(4, 'Approved'),
(5, 'Submitted'),
(6, 'Reviewed'),
(7, 'Submitted to DICT'),
(8, 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `tblobject_items`
--

DROP TABLE IF EXISTS `tblobject_items`;
CREATE TABLE IF NOT EXISTS `tblobject_items` (
  `itm_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Object Item ID.',
  `itm_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the object item.',
  `itm_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'Brief description of the object item.',
  `itm_cost` decimal(14,2) NOT NULL COMMENT 'Unit cost of the object item.',
  `itm_cost_date` date NOT NULL,
  `itm_unit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unit of measurement of the item.',
  `itm_cat_id` tinyint NOT NULL,
  `itm_class` int DEFAULT NULL,
  `itm_itm_id` int UNSIGNED DEFAULT NULL COMMENT 'Parent object item ID',
  PRIMARY KEY (`itm_id`),
  KEY `obj_obj_id` (`itm_itm_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Items under Objects of Expenditures.';

--
-- Dumping data for table `tblobject_items`
--

INSERT INTO `tblobject_items` (`itm_id`, `itm_name`, `itm_desc`, `itm_cost`, `itm_cost_date`, `itm_unit`, `itm_cat_id`, `itm_class`, `itm_itm_id`) VALUES
(1, 'Internet Subscription Expenses', 'Install GFiber Prepaid now for  ,\r\ncomes with free 7 DAYS UNLI FIBER', '1000000.00', '2024-12-03', 'pc', 7, 1, NULL),
(2, 'ICT Subscription (Cloud Services)', 'For optimal performance with Creative Cloud apps, we recommend you keep your computer\'s or mobile device\'s operating system up to date. For desktop apps, Adobe supports our current apps and two previous major versions of each operating system. For web and mobile apps, we support only the current version of the operating system.', '1500000.00', '2024-12-03', 'pc', 5, 1, NULL),
(3, 'Highly Technical Laptop', 'Processor (CPU):\r\n\r\nIntel Core i7 or i9 (12th or 13th Gen) or AMD Ryzen 7 or 9.\r\n8-12 cores, 2.5 GHz or higher.\r\nGraphics Card (GPU):\r\n\r\nNVIDIA GeForce RTX 3060, 3070, or 3080.\r\n6 GB - 16 GB VRAM (for gaming and graphics-heavy tasks).\r\nMemory (RAM):\r\n\r\n16 GB to 32 GB DDR4 or DDR5.\r\nStorage:\r\n\r\n512 GB to 1 TB NVMe SSD.\r\nDisplay:\r\n\r\n15.6-inch FHD (1920 x 1080) or 4K (3840 x 2160) IPS display.\r\n60Hz - 144Hz refresh rate.\r\nBattery:\r\n\r\n50-90 Wh for 6-10 hours of use.\r\nPorts:\r\n\r\nUSB-C, USB-A, HDMI, Ethernet, and headphone jack.\r\nOperating System:\r\n\r\nWindows 11 or macOS (depending on brand).', '160000.00', '2024-12-03', 'pc', 1, 1, NULL),
(4, 'UPS 5 KVA', 'Power Capacity:\r\nRating: 5 KVA (Kilovolt-Ampere), which is equivalent to about 4 kW for most UPS systems (assuming a power factor of 0.8).\r\n2. Input Voltage:\r\nRange: Typically, 160V to 280V (for single-phase systems).\r\nFrequency: 50/60 Hz.\r\n3. Output Voltage:\r\nSingle-phase: 220V ± 5% or 230V ± 5% (depending on region).\r\nThree-phase: 400V (if it\'s a 3-phase UPS).\r\n4. Battery Type:', '40000.00', '2024-12-03', 'pc', 1, 2, NULL),
(5, '40KW Precision Air Conditioner', '1. Cooling Capacity:\r\nRated Cooling Capacity: 40 kW (kilowatts), designed to provide efficient cooling for high-density environments.\r\n2. Cooling Type:\r\nAir-cooled or Water-cooled (depending on system design and installation needs).\r\nChilled water system (in case of water-cooled).\r\nRefrigerant: Often uses R-410A or R-134A refrigerant for efficient heat transfer and environmental compliance.\r\n3. Operating Temperature Range:\r\nAmbient Temperature: Typically between 18°C and 35°C for air-cooled systems.\r\nReturn Air Temperature: Around 18°C to 25°C, depending on the environment and set points.\r\n4. Airflow:\r\nAirflow Volume: Typically **6,000 - 8,000', '1000000.00', '2024-12-03', 'pc', 1, 1, NULL),
(6, 'Latest MS Windows Software', 'System Requirements:\r\nProcessor (CPU):\r\n\r\n1 GHz or faster with at least 2 cores on a compatible 64-bit processor or System on a Chip (SoC).\r\nSupported processors: Intel 8th Gen or newer, AMD Ryzen 2000 series or newer, and ARM-based chips.\r\nRAM:\r\n\r\nMinimum 4 GB of RAM.\r\nStorage:\r\n\r\nMinimum 64 GB or larger storage device (SSD recommended for faster performance).\r\nSystem Firmware:\r\n\r\nUEFI firmware with Secure Boot capability.\r\nTPM (Trusted Platform Module):\r\n\r\nTPM version 2.0 required for enhanced security features.\r\nGraphics:\r\n\r\nDirectX 12 compatible graphics / WDDM 2.x driver.\r\nDisplay:\r\n\r\n9” or larger display with at least HD resolution (720p).\r\nTouchscreen support is optional, but some features require it.\r\nInternet Connection:\r\n\r\nAn internet connection is required for updates and certain features (some editions require internet for activation).', '11000.00', '2024-12-03', 'pc', 6, 2, NULL),
(7, '40KW Precision Air Conditioner', 'gsgssddsg', '10000.00', '2024-12-04', 'pc', 7, 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblresource_requirements`
--

DROP TABLE IF EXISTS `tblresource_requirements`;
CREATE TABLE IF NOT EXISTS `tblresource_requirements` (
  `res_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Equipment ID.',
  `res_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Related Agency ID.',
  `res_ofc_id` int UNSIGNED NOT NULL COMMENT 'Related Office ID. Refers to specific office where object/item is needed.',
  `res_category` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Categorize if Office Productivity (OP), Internal ICT Project (IP), Grant-in-Aid (GA), Cross-Agency ICT Project (CA), or Continuing Cost (CC).',
  `res_classif` int UNSIGNED DEFAULT NULL,
  `res_classif_related` int UNSIGNED DEFAULT NULL,
  `res_aclass` tinyint UNSIGNED NOT NULL COMMENT 'Classified into Allotment Class CO (1) or MOOE (2).',
  `res_itm_id` int UNSIGNED NOT NULL COMMENT 'Related ICT expense item (Object of Expenditures).',
  `res_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Name of the equipment.',
  `res_classif_rel_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `res_ict_ongoing` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`res_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ICT equipment and services to be deployed (e.g. laptop, printers, etc.) that may categorized per Object of Expenditures and classified into Allotment Class.';

--
-- Dumping data for table `tblresource_requirements`
--

INSERT INTO `tblresource_requirements` (`res_id`, `res_agn_id`, `res_ofc_id`, `res_category`, `res_classif`, `res_classif_related`, `res_aclass`, `res_itm_id`, `res_name`, `res_classif_rel_name`, `res_ict_ongoing`) VALUES
(7, 1, 1, '1', NULL, NULL, 1, 5, '40KW Precision Air Conditioner', NULL, NULL),
(8, 1, 1, '1', NULL, NULL, 1, 3, 'Highly Technical Laptop', NULL, NULL),
(9, 1, 1, '1', NULL, NULL, 2, 6, 'Latest MS Windows Software', NULL, NULL),
(10, 1, 1, '2', NULL, NULL, 1, 5, '40KW Precision Air Conditioner', NULL, 'test'),
(11, 1, 1, '2', NULL, NULL, 2, 6, 'Latest MS Windows Software', NULL, 'test1');

-- --------------------------------------------------------

--
-- Table structure for table `tblrevision_history`
--

DROP TABLE IF EXISTS `tblrevision_history`;
CREATE TABLE IF NOT EXISTS `tblrevision_history` (
  `rev_id` int NOT NULL AUTO_INCREMENT,
  `rev_ssp_id` int NOT NULL,
  `rev_no` tinyint NOT NULL,
  `rev_date` date NOT NULL,
  PRIMARY KEY (`rev_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblrevision_history`
--

INSERT INTO `tblrevision_history` (`rev_id`, `rev_ssp_id`, `rev_no`, `rev_date`) VALUES
(4, 7, 3, '2025-02-07'),
(5, 7, 4, '2025-02-07'),
(6, 7, 2, '2025-02-07'),
(7, 7, 5, '2025-02-07');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

DROP TABLE IF EXISTS `tblusers`;
CREATE TABLE IF NOT EXISTS `tblusers` (
  `usr_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'User ID.',
  `usr_level` tinyint UNSIGNED NOT NULL,
  `usr_fname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Name of the user.',
  `usr_lname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `usr_mname` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `usr_sfx` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `usr_agn_id` tinyint UNSIGNED NOT NULL COMMENT 'Agency affiliation.',
  `usr_ofc_id` int DEFAULT NULL,
  `usr_position` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Designation of the user.',
  `usr_contact` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Contact information of the user.',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Email address of the user. Serve as username.',
  `password` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Encrypted password of the user.',
  `usr_photo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Profile photo filename of the user',
  `usr_active` tinyint UNSIGNED NOT NULL DEFAULT '1' COMMENT 'Indicator if the user is active (1) or inactive (0). ',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usr_firstLogin` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0-yes, 1=no',
  PRIMARY KEY (`usr_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of authorized users of the system.';

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`usr_id`, `usr_level`, `usr_fname`, `usr_lname`, `usr_mname`, `usr_sfx`, `usr_agn_id`, `usr_ofc_id`, `usr_position`, `usr_contact`, `email`, `password`, `usr_photo`, `usr_active`, `remember_token`, `created_at`, `updated_at`, `usr_firstLogin`) VALUES
(1, 1, 'Giselle', 'Diosano', 'A.', NULL, 0, NULL, 'System Administrator', '1234-5678', 'admin@gmail.com', '$2y$10$zvLJC0XKDNSdopSajY/XpeeZUmtDRvKrpeO/78jLmM.MMGVXeLWZy', NULL, 1, NULL, '2024-09-11 03:13:08', '2024-09-10 17:51:35', 1),
(7, 2, 'Girlie', 'Santos', 'S.', NULL, 1, NULL, 'Planning Officer IV', '96566', 'sjjinahon@gmail.com', '$2y$10$zvLJC0XKDNSdopSajY/XpeeZUmtDRvKrpeO/78jLmM.MMGVXeLWZy', NULL, 1, NULL, '2024-12-04 09:43:22', '2024-12-04 09:43:23', 1),
(6, 3, 'Shiela Jeane', 'Caraan', 'J.', NULL, 1, NULL, 'Project Technical Specialist III', '478784521', 'sjjcaraan@dost.gov.ph', '$2y$10$zvLJC0XKDNSdopSajY/XpeeZUmtDRvKrpeO/78jLmM.MMGVXeLWZy', NULL, 1, NULL, '2024-12-04 09:42:40', '2024-12-04 09:42:40', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_profile`
--

DROP TABLE IF EXISTS `tbluser_profile`;
CREATE TABLE IF NOT EXISTS `tbluser_profile` (
  `usr_id` bigint UNSIGNED NOT NULL,
  `usr_nm_first` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usr_nm_middle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usr_nm_last` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usr_role` tinyint NOT NULL DEFAULT '0' COMMENT '0 - User; 1 - Admin',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `usr_id` (`usr_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_roles`
--

DROP TABLE IF EXISTS `tbluser_roles`;
CREATE TABLE IF NOT EXISTS `tbluser_roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbluser_roles`
--

INSERT INTO `tbluser_roles` (`role_id`, `role_name`, `role_desc`, `updated_at`, `create_at`) VALUES
(0, 'IT Super Administrator', 'has the overall access on the functions of the system and management of Libraries.', '2024-09-12 02:58:12', '2024-08-15 01:19:20'),
(1, 'ISSP Secretariat', 'The ISSP Secretariat (System Administrator) is responsible for the overall management of the system.', '2024-06-06 07:23:15', '2024-04-22 03:15:08'),
(2, 'IS Planner', 'The IS Planner (Agency Head) has the authority to view and approve submissions from their respective Agency\'s Focal Person.', '2024-06-06 07:23:25', '2024-04-22 03:16:11'),
(3, 'Agency Focal Person', 'Agency Focal Persons are members of the ISSP Technical Working Group in reference to the approved/signed Special Order.', '2024-06-06 07:23:35', '2024-04-22 03:16:19'),
(4, 'Office Focal Person', 'Office Focal Persons have limited access to the system; they can only manage the preparation of their respective office\'s resource requirements and other necessary forms.', '2024-06-06 07:23:46', '2024-04-22 03:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_funding_source`
--

DROP TABLE IF EXISTS `tbl_library_funding_source`;
CREATE TABLE IF NOT EXISTS `tbl_library_funding_source` (
  `fnd_id` int NOT NULL AUTO_INCREMENT,
  `fnd_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fnd_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fnd_datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fnd_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_library_funding_source`
--

INSERT INTO `tbl_library_funding_source` (`fnd_id`, `fnd_code`, `fnd_name`, `fnd_datetime`) VALUES
(1, 'GAA', 'General Appropriations Act', '2024-12-03 07:17:09'),
(2, 'EXT', 'Externally Funded', '2024-12-03 07:17:34');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_is_classifications`
--

DROP TABLE IF EXISTS `tbl_library_is_classifications`;
CREATE TABLE IF NOT EXISTS `tbl_library_is_classifications` (
  `cls_id` tinyint NOT NULL AUTO_INCREMENT,
  `cls_desc` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cls_datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`cls_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_library_is_classifications`
--

INSERT INTO `tbl_library_is_classifications` (`cls_id`, `cls_desc`, `cls_datetime`) VALUES
(1, 'Transaction Processing Systems - TPS', '2024-12-03 07:47:50'),
(2, 'Management Information Systems - MIS', '2024-12-03 07:48:01'),
(3, 'Executive Information Systems - EIS', '2024-12-03 07:48:10'),
(4, 'Knowledge Management Systems - KMS', '2024-12-03 07:48:21');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_item_category`
--

DROP TABLE IF EXISTS `tbl_library_item_category`;
CREATE TABLE IF NOT EXISTS `tbl_library_item_category` (
  `cat_id` tinyint NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cat_datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_library_item_category`
--

INSERT INTO `tbl_library_item_category` (`cat_id`, `cat_name`, `cat_datetime`) VALUES
(1, 'ICT MACHINERIES AND EQUIPMENT', '2024-12-03 07:19:23'),
(2, 'PRINTING EQUIPMENT', '2024-12-03 07:19:40'),
(3, 'ICT SOFTWARE', '2024-12-03 07:19:54'),
(4, 'ICT SUPPLIES AND MATERIALS', '2024-12-03 07:20:10'),
(5, 'SUBSCRIPTION EXPENSES', '2024-12-03 07:20:24'),
(6, 'ICT SOFTWARE SUBSCRIPTION', '2024-12-03 07:20:36'),
(7, 'COMMUNICATION EXPENSES', '2024-12-03 07:20:54'),
(8, 'ICT TRAINING', '2024-12-03 07:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_services_category`
--

DROP TABLE IF EXISTS `tbl_library_services_category`;
CREATE TABLE IF NOT EXISTS `tbl_library_services_category` (
  `type_id` int NOT NULL AUTO_INCREMENT,
  `type_code` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type_datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblagency_fund_sources`
--
ALTER TABLE `tblagency_fund_sources`
  ADD CONSTRAINT `tblagency_fund_sources_ibfk_1` FOREIGN KEY (`fnd_ssp_id`) REFERENCES `tblissps` (`ssp_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblagency_mfos`
--
ALTER TABLE `tblagency_mfos`
  ADD CONSTRAINT `tblagency_mfos_ibfk_1` FOREIGN KEY (`mfo_ssp_id`) REFERENCES `tblissps` (`ssp_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblagency_mfo_concerns`
--
ALTER TABLE `tblagency_mfo_concerns`
  ADD CONSTRAINT `tblagency_mfo_concerns_ibfk_1` FOREIGN KEY (`con_ops_id`) REFERENCES `tblagency_mfo_operations` (`ops_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblagency_mfo_ict_uses`
--
ALTER TABLE `tblagency_mfo_ict_uses`
  ADD CONSTRAINT `tblagency_mfos_ict_uses_ibfk_1` FOREIGN KEY (`use_con_id`) REFERENCES `tblagency_mfo_concerns` (`con_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblagency_mfo_operations`
--
ALTER TABLE `tblagency_mfo_operations`
  ADD CONSTRAINT `tblagency_mfos_operations_ibfk_1` FOREIGN KEY (`ops_mfo_id`) REFERENCES `tblagency_mfos` (`mfo_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbldost_agency_offices`
--
ALTER TABLE `tbldost_agency_offices`
  ADD CONSTRAINT `tbldost_agency_offices_ibfk_1` FOREIGN KEY (`ofc_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbldost_agency_offices_ibfk_2` FOREIGN KEY (`ofc_ofc_id`) REFERENCES `tbldost_agency_offices` (`ofc_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbldost_agency_profiles`
--
ALTER TABLE `tbldost_agency_profiles`
  ADD CONSTRAINT `tbldost_agency_profiles_ibfk_1` FOREIGN KEY (`agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblict_equipment_services`
--
ALTER TABLE `tblict_equipment_services`
  ADD CONSTRAINT `tblict_equipment_services_ibfk_1` FOREIGN KEY (`ict_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblict_equipment_services_ibfk_2` FOREIGN KEY (`ict_prj_id`) REFERENCES `tblict_projects` (`prj_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblict_projects`
--
ALTER TABLE `tblict_projects`
  ADD CONSTRAINT `tblict_projects_ibfk_1` FOREIGN KEY (`prj_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblict_project_measurements`
--
ALTER TABLE `tblict_project_measurements`
  ADD CONSTRAINT `tblict_project_measurements_ibfk_1` FOREIGN KEY (`msm_prj_id`) REFERENCES `tblict_projects` (`prj_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblict_project_ovis`
--
ALTER TABLE `tblict_project_ovis`
  ADD CONSTRAINT `tblict_project_ovis_ibfk_1` FOREIGN KEY (`ovi_msm_id`) REFERENCES `tblict_project_measurements` (`msm_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblinfo_systems`
--
ALTER TABLE `tblinfo_systems`
  ADD CONSTRAINT `tblinfo_systems_ibfk_1` FOREIGN KEY (`sys_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblinfo_system_databases`
--
ALTER TABLE `tblinfo_system_databases`
  ADD CONSTRAINT `tblinfo_system_databases_ibfk_1` FOREIGN KEY (`db_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblissp_diagrams`
--
ALTER TABLE `tblissp_diagrams`
  ADD CONSTRAINT `tblissp_diagrams_ibfk_1` FOREIGN KEY (`ssp_id`) REFERENCES `tblissps` (`ssp_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblobject_items`
--
ALTER TABLE `tblobject_items`
  ADD CONSTRAINT `tblobject_items_ibfk_1` FOREIGN KEY (`itm_itm_id`) REFERENCES `tblobject_items` (`itm_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbluser_profile`
--
ALTER TABLE `tbluser_profile`
  ADD CONSTRAINT `tbluser_profile_ibfk_1` FOREIGN KEY (`usr_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
