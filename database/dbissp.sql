-- phpMyAdmin SQL Dump
-- version 4.9.5deb2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 09, 2023 at 09:43 AM
-- Server version: 8.0.35-0ubuntu0.20.04.1
-- PHP Version: 8.1.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbissp`
--

-- --------------------------------------------------------

--
-- Table structure for table `annual_budget`
--

CREATE TABLE `annual_budget` (
  `annual_budgetID` int NOT NULL,
  `current_annual_budget` bigint NOT NULL,
  `other_source_fund` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `annual_budjet`
--

CREATE TABLE `annual_budjet` (
  `annual_budgetID` int UNSIGNED NOT NULL,
  `current_annual_budget` bigint NOT NULL,
  `other_source_fund` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_trail`
--

CREATE TABLE `audit_trail` (
  `log_id` int NOT NULL COMMENT 'Unique row identifier',
  `log_usr_name` int NOT NULL COMMENT 'User full name',
  `log_usr_id` int NOT NULL COMMENT 'User idnetification',
  `log_action` int NOT NULL COMMENT 'User action identifier: 0 - Created; 1 - Added; 2 - Updated; 3 - Deleted',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conceptual_framework_diagram`
--

CREATE TABLE `conceptual_framework_diagram` (
  `con_frame_diagram_id` int NOT NULL,
  `conceptual_diagram` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `conceptual_descript` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conceptual_framework_diagram`
--

INSERT INTO `conceptual_framework_diagram` (`con_frame_diagram_id`, `conceptual_diagram`, `conceptual_descript`) VALUES
(1, 'test.png', 'this is a test'),
(2, 'test.png', 'This is a test123'),
(3, 'test.png', 'This is @ test');

-- --------------------------------------------------------

--
-- Table structure for table `conceptual_network_layout`
--

CREATE TABLE `conceptual_network_layout` (
  `con_net_layoutID` int NOT NULL,
  `network_layout` longtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cross_agency`
--

CREATE TABLE `cross_agency` (
  `cross_agency_ID` int NOT NULL,
  `cross_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cross_objectives` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cross_from` date NOT NULL,
  `cross_to` date NOT NULL,
  `cross_lead` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cross_implementing` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `funding_source_ID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cross_deliverables`
--

CREATE TABLE `cross_deliverables` (
  `cross_deliverablesID` int NOT NULL,
  `cross_deliverables` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cross_agency_ID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `frontline_services`
--

CREATE TABLE `frontline_services` (
  `serviceID` int NOT NULL,
  `serviceTitle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serviceDescription` longtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `funding_source`
--

CREATE TABLE `funding_source` (
  `funding_source_ID` int NOT NULL,
  `funding_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `funding_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ict_structure`
--

CREATE TABLE `ict_structure` (
  `ict_structure_id` int NOT NULL,
  `exist_ict` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_ict` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `placement_ict` longtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `information_system`
--

CREATE TABLE `information_system` (
  `information_system_id` int NOT NULL,
  `name_info_system` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_sub_system` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dev_strategy` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `com_scheme` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_user` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `external_user` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owners` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `internal_ict`
--

CREATE TABLE `internal_ict` (
  `internal_ictID` int NOT NULL,
  `internal_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_objectives` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_from` date NOT NULL,
  `internal_to` date NOT NULL,
  `funding_source_ID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `internal_ict_deliverables`
--

CREATE TABLE `internal_ict_deliverables` (
  `deliverables_id` int NOT NULL,
  `deliverables` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_ictID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `is_planner`
--

CREATE TABLE `is_planner` (
  `is_planner_id` int NOT NULL,
  `nameIsPlanner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emailAdd` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plantillaPosition` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contactNum` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `is_planner`
--

INSERT INTO `is_planner` (`is_planner_id`, `nameIsPlanner`, `emailAdd`, `plantillaPosition`, `contactNum`) VALUES
(1, 'General Trias', 'esporasj@gmail.com', 'trest', '0464546171'),
(2, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(3, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(4, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(5, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(6, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(7, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(8, 'cec', 'c', 'c', '4cq4'),
(9, 'cq43', 'c4', 'c4', 'c4'),
(10, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(11, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(12, 'Test', 'Test@gmail.com', 'Test', '09296950Test'),
(13, 'Test', 'Test@gmail.com', 'Test', '09296950Test'),
(14, 'Test', 'Test@gmail.com', 'Test', 'test'),
(15, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(16, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(17, 'v', 'v', 'v', 'v'),
(18, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(19, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(20, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(21, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(22, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(23, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(24, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(25, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(26, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(27, 'test', 'test@gmail.com', 'test', '09123456789'),
(28, 'Test', 'Test@gmail.com', 'Test', '09296436313'),
(29, 'test', 'test@gmail.com', 'test', '09123456789'),
(30, 'C', 'C', 'C', 'C'),
(31, 'test', 'test@gmail.com', 'test', '09123456789');

-- --------------------------------------------------------

--
-- Table structure for table `is_strategy_database`
--

CREATE TABLE `is_strategy_database` (
  `databaseID` int NOT NULL,
  `dbname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `info_system_serve` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_archiving` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `users` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `item_type`
--

CREATE TABLE `item_type` (
  `item_ID` int NOT NULL,
  `item_types` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ict_proj_office_prod` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `co_mooe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `library_agency`
--

CREATE TABLE `library_agency` (
  `agency_id` int UNSIGNED NOT NULL,
  `agency_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `agency_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `major_final_input`
--

CREATE TABLE `major_final_input` (
  `majorInputID` int NOT NULL,
  `majorDescription` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `major_final_input`
--

INSERT INTO `major_final_input` (`majorInputID`, `majorDescription`) VALUES
(1, 'test text'),
(2, 'Enumerate the MFOs as prescribed in the Organizational'),
(3, 'Emphasis should be on the MFOs that are aligned'),
(4, 'Enumerate the MFOs as prescribed in the Organizational'),
(5, 'Emphasis should be on the MFOs that are aligned'),
(6, 'Enumerate the MFOs as prescribed in the Organizational'),
(7, 'Emphasis should be on the MFOs that are aligned'),
(8, 'Enumerate the MFOs as prescribed in the Organizational'),
(9, 'Emphasis should be on the MFOs that are aligned'),
(10, 'Enumerate the MFOs as prescribed in the Organizational'),
(11, 'Emphasis should be on the MFOs that are aligned'),
(12, 'This is a test'),
(13, 'This is a test'),
(14, 'This is a test'),
(15, 'This is a test'),
(16, 'This is a test'),
(17, 'This is a test'),
(18, 'This is a test'),
(19, 'This is a test'),
(20, 'This is a test'),
(21, 'This is a test'),
(22, 'This is a test'),
(23, 'This is a test'),
(24, 'This is a test'),
(25, 'This is a test'),
(26, 'This is a test'),
(27, 'This is a test'),
(28, 'This is a test'),
(29, 'This is a test'),
(30, 'This is a test'),
(31, 'This is a test'),
(32, 'This is a test'),
(33, 'This is a test'),
(34, 'This is a test'),
(35, 'This is a test'),
(36, 'This is a test'),
(37, 'This is a test'),
(38, 'This is a test'),
(39, 'This is a test'),
(40, 'This is a test'),
(41, 'This is a test'),
(42, 'This is a test'),
(43, 'This is a test'),
(44, 'PASSED'),
(45, 'This is a testing'),
(46, 'This is a testing'),
(47, 'This is a testing'),
(48, 'test'),
(49, 'test'),
(50, 'test'),
(51, 'test'),
(52, 'test'),
(53, 'HI'),
(54, 'HI'),
(55, 'HI'),
(56, 'HI'),
(57, 'HI'),
(58, 'HI'),
(59, 'HI'),
(60, 'HI'),
(61, 'HI'),
(62, 'HI'),
(63, 'HI'),
(64, 'HI'),
(65, 'HI'),
(66, 'HI'),
(67, 'HI'),
(68, 'HI'),
(69, 'test'),
(70, 'test'),
(71, 'test'),
(72, 'ih'),
(73, 'ih'),
(74, 'ih'),
(75, 'ih');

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
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2023_06_07_082359_create_annual_budget_table', 1),
(3, '2023_06_07_082359_create_annual_budjet_table', 1),
(4, '2023_06_07_082359_create_audit_trail_table', 1),
(5, '2023_06_07_082359_create_conceptual_network_layout_table', 1),
(6, '2023_06_07_082359_create_failed_jobs_table', 1),
(7, '2023_06_07_082359_create_frontline_services_table', 1),
(8, '2023_06_07_082359_create_funding_source_table', 1),
(9, '2023_06_07_082359_create_ict_structure_table', 1),
(10, '2023_06_07_082359_create_information_system_table', 1),
(11, '2023_06_07_082359_create_is_planner_table', 1),
(12, '2023_06_07_082359_create_is_strategy_database_table', 1),
(13, '2023_06_07_082359_create_item_type_table', 1),
(14, '2023_06_07_082359_create_library_agency_table', 1),
(15, '2023_06_07_082359_create_organizational_structure_table', 1),
(16, '2023_06_07_082359_create_password_reset_tokens_table', 1),
(17, '2023_06_07_082359_create_sessions_table', 2),
(18, '2023_06_07_082359_create_strat_concern_table', 2),
(19, '2023_06_07_082359_create_tblorganization_table', 2),
(20, '2023_06_07_082359_create_tbluser_profile_table', 2),
(21, '2023_06_07_082359_create_tbluser_roles_table', 2),
(22, '2023_06_07_082359_create_users_table', 2),
(23, '2023_06_07_082402_add_foreign_keys_to_tbluser_profile_table', 2),
(24, '2023_06_27_021520_create_major_final_input', 2),
(25, '2023_06_27_021958_create_conceptual_framework_diagram', 2),
(26, '2023_06_30_030858_create_internal_ict', 3),
(27, '2023_07_11_070433_create_tbl_library_offices', 4),
(28, '2023_07_11_082131_create_cross_agency', 4),
(29, '2023_07_11_083215_create_cross_deliverables', 4),
(30, '2023_07_11_125502_create_tbl_ict_structure', 4),
(31, '2023_07_18_133827_create_tbl_vision_mission_statement', 4);

-- --------------------------------------------------------

--
-- Table structure for table `organizational_structure`
--

CREATE TABLE `organizational_structure` (
  `org_structure_id` int NOT NULL,
  `numEmployees` int NOT NULL,
  `orgChart` longtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('adcsantos@dost.gov.ph', '$2y$10$D2ucHE01cSQvKQRw4OxYDuRmbby4k9ynRReI4v2byaaY1EoejLaA.', '2023-11-07 23:13:43'),
('gbarceno@dost.gov.ph', '$2y$10$.Pcrl4eR4JFwBVZVt9wSeeAhoDr/ALjRRfbRd9p1XMfsNiffIGvQC', '2023-08-29 17:02:40');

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
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('vRulhOR6OKxWapSsqzQSpjUhF1fjBE7c9a5NRSCy', 22, '10.10.10.61', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUTVleXJuazBwektBYUFyMzNLOHZJNDZRQ0xVZFV3aTVKaUYzUWYwMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMC4xMC45OS4zOTo4MDgyL3BhcnQtc2l4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjI7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTAkRXMzbXUvUGROVlNQTlo5RHd1dHJ4LmhhSTdJLmRBamZmVWFxdjg5NnM0MUF6ekJUdU45TXEiO30=', 1699493605);

-- --------------------------------------------------------

--
-- Table structure for table `strat_concern`
--

CREATE TABLE `strat_concern` (
  `strat_concern_id` int NOT NULL,
  `major_final_input` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strat_concern_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblorganization`
--

CREATE TABLE `tblorganization` (
  `org_id` int UNSIGNED NOT NULL COMMENT 'Organization ID. A unique identification of records.',
  `org_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Name of agency.',
  `org_acronym` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Short name or acronym.',
  `org_region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Address of the agency.',
  `org_user` int NOT NULL COMMENT 'ID of of user who has access to organization profile',
  `org_type` int NOT NULL COMMENT 'Indicator of organization: 0 - Agency; 1 - Department'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_profile`
--

CREATE TABLE `tbluser_profile` (
  `usr_id` bigint UNSIGNED NOT NULL,
  `usr_nm_first` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usr_nm_middle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usr_nm_last` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usr_role` tinyint NOT NULL DEFAULT '0' COMMENT '0 - User; 1 - Admin',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbluser_profile`
--

INSERT INTO `tbluser_profile` (`usr_id`, `usr_nm_first`, `usr_nm_middle`, `usr_nm_last`, `usr_role`, `updated_at`, `created_at`) VALUES
(2, 'Paul Ahzi', 'Delos Santos', 'Villanueva', 0, '2023-08-08 20:56:52', '2023-08-08 20:56:52'),
(3, 'Bren Erjo', 'Lansangan', 'Buan', 0, '2023-08-07 19:22:14', '2023-08-07 19:22:14'),
(4, 'Angelyn', 'Gerpacio', 'Gilboy', 0, '2023-08-09 21:38:46', '2023-08-09 21:38:46'),
(5, 'Izzy Kean', 'Macavinta', 'Salazar', 0, '2023-08-09 09:58:30', '2023-08-09 09:58:30'),
(6, 'Rose Anne', 'G.', 'Yanuario', 0, '2023-08-07 19:07:49', '2023-08-07 19:07:49'),
(7, 'Sample', 'S', 'Dummy', 0, '2023-08-07 19:07:00', '2023-08-07 19:07:00'),
(8, 'Jonalee Lorie', 'Valmocina', 'Naife', 0, '2023-08-07 19:12:28', '2023-08-07 19:12:28'),
(9, 'Camille Joy', 'Papa', 'Poblete', 0, '2023-08-17 21:55:45', '2023-08-17 21:55:45'),
(10, 'H', 'G', 'Y', 0, '2023-08-21 17:11:57', '2023-08-21 17:11:57'),
(11, 'Rechelle', 'Jaudalso', 'Victorio', 0, '2023-08-21 20:53:24', '2023-08-21 20:53:24'),
(12, 'Javibe', 'M.', 'Esporas', 0, '2023-08-22 07:44:13', '2023-08-22 07:44:13'),
(13, 'Alan Jasper', 'Casacop', 'Pabalan', 0, '2023-08-23 16:41:33', '2023-08-23 16:41:33'),
(14, 'Giselle', 'Arceno', 'Diosana', 0, '2023-08-23 19:23:28', '2023-08-23 19:23:28'),
(15, 'Gino Emmanuel', 'Ramos', 'Santos', 0, '2023-08-26 06:03:02', '2023-08-26 06:03:02'),
(16, 'Louie Carl', 'R', 'Mandapat', 0, '2023-08-28 19:45:36', '2023-08-28 19:45:36'),
(17, 'Aren Dred', 'Canlas', 'Santos', 0, '2023-08-28 21:03:38', '2023-08-28 21:03:38'),
(18, 'Shiela Jeane', 'Jinahon', 'Caraan', 0, '2023-08-29 00:02:31', '2023-08-29 00:02:31'),
(19, 'hi', 'hi', 'hi', 0, '2023-09-01 02:55:16', '2023-09-01 02:55:16'),
(20, 'This123@', 'isa123@', 'Test123@', 0, '2023-09-01 02:50:05', '2023-09-01 02:50:05'),
(21, 'Aren Dred', 'C', 'Santos', 0, '2023-11-07 23:52:56', '2023-11-07 23:52:56'),
(22, 'Sheena', 'D', 'Canega', 0, '2023-11-07 23:57:35', '2023-11-07 23:57:35');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_roles`
--

CREATE TABLE `tbluser_roles` (
  `role_id` int NOT NULL,
  `role_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ict_structure`
--

CREATE TABLE `tbl_ict_structure` (
  `resource_ict_struct_id` bigint UNSIGNED NOT NULL,
  `exist_ict_diagram` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `ict_struct_desc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_ict_diagram` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_ict_desc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `placement_ict_diagram` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `placement_ict_desc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_ict_structure`
--

INSERT INTO `tbl_ict_structure` (`resource_ict_struct_id`, `exist_ict_diagram`, `ict_struct_desc`, `proposed_ict_diagram`, `proposed_ict_desc`, `placement_ict_diagram`, `placement_ict_desc`, `created_at`, `updated_at`) VALUES
(1, 'test.png', 'sg', 'test.png', 'ef', 'test.png', 'x', '2023-08-30 08:32:56', '2023-08-30 08:32:56'),
(2, 'test.png', '123_', 'test.png', '123_', 'test.png', '123_', '2023-08-31 19:41:36', '2023-08-31 19:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_offices`
--

CREATE TABLE `tbl_library_offices` (
  `off_id` bigint UNSIGNED NOT NULL,
  `offc_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `offc_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_library_offices`
--

INSERT INTO `tbl_library_offices` (`off_id`, `offc_code`, `offc_name`, `created_at`, `updated_at`) VALUES
(1, 'wnsba', 'snbdn', NULL, NULL),
(2, '001', 'bldg 1', NULL, NULL),
(3, '002', 'bldg 1 office 2', NULL, NULL),
(4, 'gr', 'hhr', NULL, NULL),
(5, '002', '3r', NULL, NULL),
(6, '002', 'Res', NULL, NULL),
(7, 'v', 'fF', NULL, NULL),
(8, 'test', 'test', NULL, NULL),
(9, 'Test', 'Test', NULL, NULL),
(10, 'Test123', 'test', NULL, NULL),
(11, 'test@', 'test', NULL, NULL),
(12, 'fef', 'Ffe', NULL, NULL),
(13, 'fef', 'Ffe', NULL, NULL),
(14, 'fef', 'Ffe', NULL, NULL),
(15, 'fef', 'Ffe', NULL, NULL),
(16, 'Test', 'test', NULL, NULL),
(17, 'Test', 'Test', NULL, NULL),
(18, 'try', 'try', NULL, NULL),
(19, '234242', 'gfdgdg', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_office_users`
--

CREATE TABLE `tbl_library_office_users` (
  `offc_user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `off_id` bigint UNSIGNED NOT NULL,
  `access_lvl` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fn_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `md_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ln_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sx_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vision_mission_statement`
--

CREATE TABLE `tbl_vision_mission_statement` (
  `org_id` int NOT NULL,
  `legal_basis` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `functions` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `mission` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_vision_mission_statement`
--

INSERT INTO `tbl_vision_mission_statement` (`org_id`, `legal_basis`, `functions`, `mission`, `vision`, `created_at`, `updated_at`) VALUES
(1, '!@#!$', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:10:51', '2023-08-29 03:10:51'),
(2, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:15:49', '2023-08-29 03:15:49'),
(3, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:16:04', '2023-08-29 03:16:04'),
(4, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:16:37', '2023-08-29 03:16:37'),
(5, 'This is a test', 'This is a test', 'This is a test', 'This is a test123', '2023-08-29 03:26:35', '2023-08-29 03:26:35'),
(6, 'This is a test', 'This is a test', 'This is a test', '!@#$%', '2023-08-29 03:26:58', '2023-08-29 03:26:58'),
(7, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:31:48', '2023-08-29 03:31:48'),
(8, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:34:48', '2023-08-29 03:34:48'),
(9, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:40:54', '2023-08-29 03:40:54'),
(10, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:42:30', '2023-08-29 03:42:30'),
(11, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:43:18', '2023-08-29 03:43:18'),
(12, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:43:29', '2023-08-29 03:43:29'),
(13, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:43:38', '2023-08-29 03:43:38'),
(14, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:43:43', '2023-08-29 03:43:43'),
(15, 'This is a test', 'This is a test', 'This is a test', 'This is a test', '2023-08-29 03:44:45', '2023-08-29 03:44:45'),
(16, 'test', 'test', 'test', 'test', '2023-08-31 18:05:13', '2023-08-31 18:05:13'),
(17, 'test', 'test', 'test', 'test', '2023-08-31 18:05:14', '2023-08-31 18:05:14'),
(18, 'test', 'test', 'test', 'test', '2023-08-31 18:05:14', '2023-08-31 18:05:14'),
(19, 'test', 'test', 'test', 'test', '2023-08-31 18:05:15', '2023-08-31 18:05:15');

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
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'John Steven', 'steven.penecitos123@gmail.com', NULL, '$2y$10$umBHlVLc.czASycb85rJb.7nZsLg07lzKNZ3wJJKQJJk9dwmtv7N6', NULL, NULL, NULL, NULL, NULL, NULL, '2023-07-27 20:59:50', '2023-07-27 20:59:50'),
(2, 'Paul Ahzi Delos Santos Villanueva', 'pavillanueva@mail.lodi.dost.gov.ph', NULL, '$2y$10$yNJb06aKsf.gtxPNIYURYOOmWbmxDd.c9TcqqYs7TJTyMy3M/mMx6', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-06 22:24:35', '2023-08-08 20:56:52'),
(3, 'Bren Erjo Lansangan Buan', 'brenbuan207@gmail.com', NULL, '$2y$10$qVwOtrzrmb53YJ7rwaXezOLoU5pmGlI5Q2xvjZrKzL0AuOa12sMcu', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-06 23:36:47', '2023-08-07 19:22:14'),
(4, 'Angelyn Gerpacio Gilboy', 'angelyngilboy29@gmail.com', NULL, '$2y$10$E8n28vb.kyJqbgspKZMYN.Yu5/ZjB0PKFDKkQdUrMvbvwIUauRVUe', NULL, NULL, NULL, 'oFhnMi0vqEPz9JGgVVYQUUNZ5eW8KZ0e7y1Ohb21ChvO0FcGMsCmm4OTyw2O', NULL, NULL, '2023-08-07 01:08:52', '2023-08-09 21:38:46'),
(5, 'Izzy Kean Macavinta Salazar', 'iksalazar@mail.lodi.dost.gov.ph', NULL, '$2y$10$rd1PeQDlJhujwdwBeIePaOAIOOvDuPJu0Ktk4gM0EQj7QD4QSrpnW', NULL, NULL, NULL, 'wOWWQsCDJZh6yfMuuq2GBQ9xoWtXlXRg3rVp1nEu3rbIAwrHPRnIzG4nSqya', NULL, NULL, '2023-08-07 17:58:52', '2023-08-09 09:58:30'),
(6, 'Rose Anne G. Yanuario', 'ragyanuario@dost.gov.ph', NULL, '$2y$10$JL96bKLjiJHYu.kua0iWUOjQTsMWVAgD.OxCvZGajo6mKni4x7zFe', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-07 18:39:45', '2023-08-07 19:07:49'),
(7, 'Sample S Dummy', 'mrpirante@dost.gov.ph', NULL, '$2y$10$kIir3i4Dp0gC3aWZJk6uPeYexx97wFz5Vv8BuDf4rsGw8PtDV5/Ki', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-07 19:01:33', '2023-08-07 19:07:00'),
(8, 'Jonalee Lorie Valmocina Naife', 'jonaleenaife@gmail.com', NULL, '$2y$10$ksBA5UnzvEJXhFGrJyysnOnawpBrG3h3ODESC9HaIw1IH8Rcmj1i.', NULL, NULL, NULL, 'cWwYO5TXO7kD0ztDSvFM8RA47PUp8MMoi0luSV3gZbXKsgaj3DObyKq2PeOZ', NULL, NULL, '2023-08-07 19:11:57', '2023-08-07 19:12:28'),
(9, 'Camille Joy Papa Poblete', 'cjpoblete@mail.lodi.dost.gov.ph', NULL, '$2y$10$t/ZTUp36fZP6xIB5zKoe/uQbYSOhGA/0lZVGm5zvealBxjlvrP.i2', NULL, NULL, NULL, 'SESKi8QHZ2EZNX6gfb7Nb9noxFDz1H5mDHphXi2SDG8ivMeNI1gRptfynlXP', NULL, NULL, '2023-08-17 21:55:28', '2023-08-17 21:55:45'),
(10, 'H G Y', 'rosegrefaldeo01@gmail.com', NULL, '$2y$10$yPh4vtzCQhdA42sZHnF48OFIkLCZoOTBaUQr8/xiaa5eZu100sgaa', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-21 17:11:46', '2023-08-21 17:11:57'),
(11, 'Rechelle Jaudalso Victorio', 'rvictorio@mail.lodi.dost.gov.ph', NULL, '$2y$10$bNkeyt.NEl6c.6k.efTXDutQIGr7zpaQBLMWx7lr/YmVklBm1JKFC', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-21 20:52:11', '2023-08-21 20:53:24'),
(12, 'Javibe M. Esporas', 'javesporas@gmail.com', NULL, '$2y$10$xXugE4tojqu90qKh9aevBOkMjSZ1psyTTaCtpjTJFRiVIciFHcmNS', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-22 07:44:01', '2023-08-22 07:44:13'),
(13, 'Alan Jasper Casacop Pabalan', 'jasperpabalan59@gmail.com', NULL, '$2y$10$1unx6pQtHBjnKdIAg/wETulSLA6I/C6ggOfpeboCmjnhsGhXVeKf.', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-23 16:41:18', '2023-08-23 16:41:33'),
(14, 'Giselle Arceno Diosana', 'garceno@dost.gov.ph', NULL, '$2y$10$SqJGv7l7eYuTLhc70KosluqZ73glEvca8SYJFzIPoQhlL5VVeJKPO', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-23 19:23:08', '2023-08-23 19:23:28'),
(15, 'Gino Emmanuel Ramos Santos', 'ginosantos18.gs@gmail.com', NULL, '$2y$10$MurF9Ak/GrCQtVNgO7u1ouYaEFf.4ittHPFAk/yP6tArgVty7qSBq', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-26 06:02:11', '2023-08-26 06:03:02'),
(16, 'Louie Carl R Mandapat', 'lcrmandapat@dost.gov.ph', NULL, '$2y$10$/w/6Td00GIgEWVswTDDfwei.X7rlgBlIdwEk8Q1a9Val1GdZC0Mga', NULL, NULL, NULL, 'SCf9j7C82iA5cYHzuKgiP71QPhXylUjMq4QNqdT3veIi2RKvamSP5rHzjwmF', NULL, NULL, '2023-08-28 19:45:26', '2023-08-28 19:45:37'),
(17, 'Aren Dred Canlas Santos', '-', NULL, '$2y$10$QqtJkcgfOpiBE02HL6WCjO.MSBAIaAWammQnkpJSGZ4dGnx96cC4y', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-28 21:03:23', '2023-08-28 21:03:38'),
(18, 'Shiela Jeane Jinahon Caraan', 'sjjcaraan@dost.gov.ph', NULL, '$2y$10$vP9K0L9stzGBXHt1u34QGOyqBa.MdMV8GkQ5Vl4dMH9LS7HGxS0a6', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-29 00:02:20', '2023-08-29 00:02:31'),
(19, 'hi hi hi', 'camilletest123@gmail.com', NULL, '$2y$10$tQI4qTQZvj0zIMNuKWHW7eRA65iu/MtLSYuRUrCStuqysAb/omuC.', NULL, NULL, NULL, 'rv71h8bMnHk7FCs1vwdAy0Q5s8cxOQ7IrSVbHcQuXJLSNOBllHJvph3H3tFq', NULL, NULL, '2023-08-31 23:37:33', '2023-09-01 02:55:17'),
(20, 'This123@ isa123@ Test123@', 'camilletest.123@gmail.com', NULL, '$2y$10$afyZCPMDqwH7GRrlOMdw0OaIVYw8/LcFo8jTeGjw5uFfAnEMIW1FO', NULL, NULL, NULL, NULL, NULL, NULL, '2023-09-01 02:27:26', '2023-09-01 02:50:05'),
(21, 'Aren Dred C Santos', 'adcsantos@dost.gov.ph', NULL, '$2y$10$KxEe4j8KPc89pv8MvcM7QeD8nXtcWz3x2T8FvdM8DNt/CfIAQQpPq', NULL, NULL, NULL, NULL, NULL, NULL, '2023-11-07 23:52:47', '2023-11-07 23:52:56'),
(22, 'Sheena D Canega', 'smdcanega@gmail.com', NULL, '$2y$10$Es3mu/PdNVSPNZ9Dwutrx.haI7I.dAjffUaqv896s41AzzBTuN9Mq', NULL, NULL, NULL, NULL, NULL, NULL, '2023-11-07 23:57:21', '2023-11-07 23:57:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `annual_budget`
--
ALTER TABLE `annual_budget`
  ADD PRIMARY KEY (`annual_budgetID`);

--
-- Indexes for table `annual_budjet`
--
ALTER TABLE `annual_budjet`
  ADD PRIMARY KEY (`annual_budgetID`);

--
-- Indexes for table `audit_trail`
--
ALTER TABLE `audit_trail`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `conceptual_framework_diagram`
--
ALTER TABLE `conceptual_framework_diagram`
  ADD PRIMARY KEY (`con_frame_diagram_id`);

--
-- Indexes for table `conceptual_network_layout`
--
ALTER TABLE `conceptual_network_layout`
  ADD PRIMARY KEY (`con_net_layoutID`);

--
-- Indexes for table `cross_agency`
--
ALTER TABLE `cross_agency`
  ADD PRIMARY KEY (`cross_agency_ID`),
  ADD KEY `cross_agency_funding_source_id_foreign` (`funding_source_ID`);

--
-- Indexes for table `cross_deliverables`
--
ALTER TABLE `cross_deliverables`
  ADD PRIMARY KEY (`cross_deliverablesID`),
  ADD KEY `cross_deliverables_cross_agency_id_foreign` (`cross_agency_ID`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `frontline_services`
--
ALTER TABLE `frontline_services`
  ADD PRIMARY KEY (`serviceID`);

--
-- Indexes for table `funding_source`
--
ALTER TABLE `funding_source`
  ADD PRIMARY KEY (`funding_source_ID`);

--
-- Indexes for table `ict_structure`
--
ALTER TABLE `ict_structure`
  ADD PRIMARY KEY (`ict_structure_id`);

--
-- Indexes for table `information_system`
--
ALTER TABLE `information_system`
  ADD PRIMARY KEY (`information_system_id`);

--
-- Indexes for table `internal_ict`
--
ALTER TABLE `internal_ict`
  ADD PRIMARY KEY (`internal_ictID`),
  ADD KEY `internal_ict_funding_source_id_foreign` (`funding_source_ID`);

--
-- Indexes for table `internal_ict_deliverables`
--
ALTER TABLE `internal_ict_deliverables`
  ADD PRIMARY KEY (`deliverables_id`);

--
-- Indexes for table `is_planner`
--
ALTER TABLE `is_planner`
  ADD PRIMARY KEY (`is_planner_id`);

--
-- Indexes for table `is_strategy_database`
--
ALTER TABLE `is_strategy_database`
  ADD PRIMARY KEY (`databaseID`);

--
-- Indexes for table `item_type`
--
ALTER TABLE `item_type`
  ADD PRIMARY KEY (`item_ID`);

--
-- Indexes for table `library_agency`
--
ALTER TABLE `library_agency`
  ADD PRIMARY KEY (`agency_id`);

--
-- Indexes for table `major_final_input`
--
ALTER TABLE `major_final_input`
  ADD PRIMARY KEY (`majorInputID`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organizational_structure`
--
ALTER TABLE `organizational_structure`
  ADD PRIMARY KEY (`org_structure_id`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `strat_concern`
--
ALTER TABLE `strat_concern`
  ADD PRIMARY KEY (`strat_concern_id`);

--
-- Indexes for table `tblorganization`
--
ALTER TABLE `tblorganization`
  ADD PRIMARY KEY (`org_id`);

--
-- Indexes for table `tbluser_profile`
--
ALTER TABLE `tbluser_profile`
  ADD UNIQUE KEY `usr_id` (`usr_id`);

--
-- Indexes for table `tbl_ict_structure`
--
ALTER TABLE `tbl_ict_structure`
  ADD PRIMARY KEY (`resource_ict_struct_id`);

--
-- Indexes for table `tbl_library_offices`
--
ALTER TABLE `tbl_library_offices`
  ADD PRIMARY KEY (`off_id`);

--
-- Indexes for table `tbl_library_office_users`
--
ALTER TABLE `tbl_library_office_users`
  ADD PRIMARY KEY (`offc_user_id`);

--
-- Indexes for table `tbl_vision_mission_statement`
--
ALTER TABLE `tbl_vision_mission_statement`
  ADD PRIMARY KEY (`org_id`);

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
-- AUTO_INCREMENT for table `annual_budget`
--
ALTER TABLE `annual_budget`
  MODIFY `annual_budgetID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `annual_budjet`
--
ALTER TABLE `annual_budjet`
  MODIFY `annual_budgetID` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_trail`
--
ALTER TABLE `audit_trail`
  MODIFY `log_id` int NOT NULL AUTO_INCREMENT COMMENT 'Unique row identifier';

--
-- AUTO_INCREMENT for table `conceptual_framework_diagram`
--
ALTER TABLE `conceptual_framework_diagram`
  MODIFY `con_frame_diagram_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `conceptual_network_layout`
--
ALTER TABLE `conceptual_network_layout`
  MODIFY `con_net_layoutID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cross_agency`
--
ALTER TABLE `cross_agency`
  MODIFY `cross_agency_ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cross_deliverables`
--
ALTER TABLE `cross_deliverables`
  MODIFY `cross_deliverablesID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `frontline_services`
--
ALTER TABLE `frontline_services`
  MODIFY `serviceID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `funding_source`
--
ALTER TABLE `funding_source`
  MODIFY `funding_source_ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ict_structure`
--
ALTER TABLE `ict_structure`
  MODIFY `ict_structure_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `information_system`
--
ALTER TABLE `information_system`
  MODIFY `information_system_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `internal_ict`
--
ALTER TABLE `internal_ict`
  MODIFY `internal_ictID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `internal_ict_deliverables`
--
ALTER TABLE `internal_ict_deliverables`
  MODIFY `deliverables_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `is_planner`
--
ALTER TABLE `is_planner`
  MODIFY `is_planner_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `is_strategy_database`
--
ALTER TABLE `is_strategy_database`
  MODIFY `databaseID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_type`
--
ALTER TABLE `item_type`
  MODIFY `item_ID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `library_agency`
--
ALTER TABLE `library_agency`
  MODIFY `agency_id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `major_final_input`
--
ALTER TABLE `major_final_input`
  MODIFY `majorInputID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `organizational_structure`
--
ALTER TABLE `organizational_structure`
  MODIFY `org_structure_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strat_concern`
--
ALTER TABLE `strat_concern`
  MODIFY `strat_concern_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblorganization`
--
ALTER TABLE `tblorganization`
  MODIFY `org_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Organization ID. A unique identification of records.';

--
-- AUTO_INCREMENT for table `tbl_ict_structure`
--
ALTER TABLE `tbl_ict_structure`
  MODIFY `resource_ict_struct_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_library_offices`
--
ALTER TABLE `tbl_library_offices`
  MODIFY `off_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_library_office_users`
--
ALTER TABLE `tbl_library_office_users`
  MODIFY `offc_user_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_vision_mission_statement`
--
ALTER TABLE `tbl_vision_mission_statement`
  MODIFY `org_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cross_agency`
--
ALTER TABLE `cross_agency`
  ADD CONSTRAINT `cross_agency_funding_source_id_foreign` FOREIGN KEY (`funding_source_ID`) REFERENCES `funding_source` (`funding_source_ID`) ON DELETE CASCADE;

--
-- Constraints for table `cross_deliverables`
--
ALTER TABLE `cross_deliverables`
  ADD CONSTRAINT `cross_deliverables_cross_agency_id_foreign` FOREIGN KEY (`cross_agency_ID`) REFERENCES `cross_agency` (`cross_agency_ID`) ON DELETE CASCADE;

--
-- Constraints for table `internal_ict`
--
ALTER TABLE `internal_ict`
  ADD CONSTRAINT `internal_ict_funding_source_id_foreign` FOREIGN KEY (`funding_source_ID`) REFERENCES `funding_source` (`funding_source_ID`) ON DELETE CASCADE;

--
-- Constraints for table `tbluser_profile`
--
ALTER TABLE `tbluser_profile`
  ADD CONSTRAINT `tbluser_profile_ibfk_1` FOREIGN KEY (`usr_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
