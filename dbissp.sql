-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2024 at 08:28 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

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

-- --------------------------------------------------------

--
-- Table structure for table `annual_budget`
--

CREATE TABLE `annual_budget` (
  `annual_budgetID` int(11) NOT NULL,
  `current_annual_budget` bigint(20) NOT NULL,
  `other_source_fund` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `annual_budjet`
--

CREATE TABLE `annual_budjet` (
  `annual_budgetID` int(10) UNSIGNED NOT NULL,
  `current_annual_budget` bigint(20) NOT NULL,
  `other_source_fund` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_trail`
--

CREATE TABLE `audit_trail` (
  `log_id` int(11) NOT NULL COMMENT 'Unique row identifier',
  `log_usr_name` int(11) NOT NULL COMMENT 'User full name',
  `log_usr_id` int(11) NOT NULL COMMENT 'User idnetification',
  `log_action` int(11) NOT NULL COMMENT 'User action identifier: 0 - Created; 1 - Added; 2 - Updated; 3 - Deleted',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conceptual_framework_diagram`
--

CREATE TABLE `conceptual_framework_diagram` (
  `con_frame_diagram_id` int(11) NOT NULL,
  `conceptual_diagram` longtext NOT NULL,
  `conceptual_descript` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conceptual_framework_diagram`
--

INSERT INTO `conceptual_framework_diagram` (`con_frame_diagram_id`, `conceptual_diagram`, `conceptual_descript`) VALUES
(1, 'test.png', 'this is a test'),
(2, 'test.png', 'This is a test123'),
(3, 'test.png', 'This is @ test'),
(4, '3278529.jpg', 'Dadsadasd'),
(5, '3278529.jpg', 'Dad sdasdad');

-- --------------------------------------------------------

--
-- Table structure for table `conceptual_network_layout`
--

CREATE TABLE `conceptual_network_layout` (
  `con_net_layoutID` int(11) NOT NULL,
  `network_layout` longtext NOT NULL,
  `network_descript` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conceptual_network_layout`
--

INSERT INTO `conceptual_network_layout` (`con_net_layoutID`, `network_layout`, `network_descript`) VALUES
(1, '3278529.jpg', 'Example'),
(2, '3278529.jpg', 'Example3232'),
(4, '3278529.jpg', 'Dasda sdasd'),
(5, '3278529.jpg', 'Aasdasd');

-- --------------------------------------------------------

--
-- Table structure for table `cross_agency`
--

CREATE TABLE `cross_agency` (
  `cross_agency_ID` int(11) NOT NULL,
  `cross_name` varchar(255) NOT NULL,
  `cross_objectives` varchar(255) NOT NULL,
  `cross_from` date NOT NULL,
  `cross_to` date NOT NULL,
  `cross_lead` varchar(255) NOT NULL,
  `cross_implementing` varchar(255) NOT NULL,
  `funding_source_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cross_deliverables`
--

CREATE TABLE `cross_deliverables` (
  `cross_deliverablesID` int(11) NOT NULL,
  `cross_deliverables` varchar(255) NOT NULL,
  `cross_agency_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `frontline_services`
--

CREATE TABLE `frontline_services` (
  `serviceID` int(11) NOT NULL,
  `serviceTitle` varchar(255) NOT NULL,
  `serviceDescription` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `functional_interface`
--

CREATE TABLE `functional_interface` (
  `chart_id` bigint(20) UNSIGNED NOT NULL,
  `chart_name` longtext NOT NULL,
  `chart_description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `funding_source`
--

CREATE TABLE `funding_source` (
  `funding_source_ID` int(11) NOT NULL,
  `funding_code` varchar(255) NOT NULL,
  `funding_source` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `funding_source`
--

INSERT INTO `funding_source` (`funding_source_ID`, `funding_code`, `funding_source`) VALUES
(1, '432342', 'Example');

-- --------------------------------------------------------

--
-- Table structure for table `ict_structure`
--

CREATE TABLE `ict_structure` (
  `ict_structure_id` int(11) NOT NULL,
  `exist_ict` longtext NOT NULL,
  `proposed_ict` longtext NOT NULL,
  `placement_ict` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `information_system`
--

CREATE TABLE `information_system` (
  `information_system_id` int(11) NOT NULL,
  `name_info_system` varchar(255) NOT NULL,
  `name_sub_system` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `status` varchar(255) NOT NULL,
  `dev_strategy` varchar(255) NOT NULL,
  `com_scheme` varchar(255) NOT NULL,
  `internal_user` varchar(255) NOT NULL,
  `external_user` varchar(255) NOT NULL,
  `owners` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `information_system`
--

INSERT INTO `information_system` (`information_system_id`, `name_info_system`, `name_sub_system`, `description`, `status`, `dev_strategy`, `com_scheme`, `internal_user`, `external_user`, `owners`) VALUES
(5, 'RANK 1', '', 'Example', 'For Enhancement', 'In-house', '', 'PERSONNEL', 'TAXPAYERS', 'Information System Group'),
(7, 'sample', '', 'sample', 'For Enhancement', 'Outsourced', '', 'sample', 'sample', 'sample');

-- --------------------------------------------------------

--
-- Table structure for table `internal_ict`
--

CREATE TABLE `internal_ict` (
  `internal_ictID` int(11) NOT NULL,
  `internal_name` varchar(255) NOT NULL,
  `internal_objectives` varchar(255) NOT NULL,
  `internal_from` date NOT NULL,
  `internal_to` date NOT NULL,
  `funding_source_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internal_ict`
--

INSERT INTO `internal_ict` (`internal_ictID`, `internal_name`, `internal_objectives`, `internal_from`, `internal_to`, `funding_source_ID`) VALUES
(23, 'sample2', 'sample2', '2024-01-01', '2025-01-01', 1);

-- --------------------------------------------------------

--
-- Table structure for table `internal_ict_deliverables`
--

CREATE TABLE `internal_ict_deliverables` (
  `deliverables_id` int(11) NOT NULL,
  `deliverables` varchar(255) NOT NULL,
  `internal_ictID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internal_ict_deliverables`
--

INSERT INTO `internal_ict_deliverables` (`deliverables_id`, `deliverables`, `internal_ictID`) VALUES
(1, 'Example1', 5),
(2, 'Example2', 5),
(3, 'dasdasads', 6),
(4, 'dasdasads', 6),
(5, 'dsadsa', 7),
(6, 'asdasd', 7),
(7, 'Example', 8),
(8, 'Example2', 8),
(9, 'Example', 9),
(10, 'Example', 10),
(11, 'Example', 11),
(12, 'Example', 12),
(13, 'aaaa', 13),
(14, 'asasasasa', 14),
(17, 'ris', 17),
(18, 'rizzz', 18),
(19, 'asasasas', 19),
(20, 'aaaa', 23),
(21, 'aaaa', 24),
(22, 'qw', 25),
(23, 'aaaa', 26);

-- --------------------------------------------------------

--
-- Table structure for table `is_planner`
--

CREATE TABLE `is_planner` (
  `is_planner_id` int(11) NOT NULL,
  `nameIsPlanner` varchar(255) NOT NULL,
  `emailAdd` varchar(255) NOT NULL,
  `plantillaPosition` varchar(255) NOT NULL,
  `contactNum` varchar(255) NOT NULL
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
(31, 'test', 'test@gmail.com', 'test', '09123456789'),
(32, 'Example', 'emailexample@gmail.com', 'Position Example', '097392813727'),
(33, 'aa', 'aa', 'aa', 'aa'),
(34, 'bb', 'bb', 'bb', 'bb'),
(35, 'aaa', 'aaa@gmail.com', 'aaa', 'aaa');

-- --------------------------------------------------------

--
-- Table structure for table `is_strategy_database`
--

CREATE TABLE `is_strategy_database` (
  `databaseID` int(11) NOT NULL,
  `information_id` int(11) NOT NULL,
  `dbname` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `info_system_serve` varchar(255) NOT NULL,
  `data_archiving` varchar(255) NOT NULL,
  `users` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `is_strategy_database`
--

INSERT INTO `is_strategy_database` (`databaseID`, `information_id`, `dbname`, `status`, `info_system_serve`, `data_archiving`, `users`, `owner`) VALUES
(2, 5, 'dsads', 'For Enhancement', 'aaaa', 'adssadasas', 'PERSONNEL | TAXPAYERS', 'Information System Group'),
(6, 7, 'aaa', 'For Enhancement', 'describe', 'sasasa', 'sample | sample', 'sample');

-- --------------------------------------------------------

--
-- Table structure for table `item_type`
--

CREATE TABLE `item_type` (
  `item_ID` int(11) NOT NULL,
  `item_types` varchar(255) NOT NULL,
  `ict_proj_office_prod` varchar(255) NOT NULL,
  `co_mooe` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `library_agency`
--

CREATE TABLE `library_agency` (
  `agency_id` int(10) UNSIGNED NOT NULL,
  `agency_code` varchar(255) NOT NULL,
  `agency_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `major_final_input`
--

CREATE TABLE `major_final_input` (
  `majorInputID` int(11) NOT NULL,
  `majorDescription` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `major_final_input`
--

INSERT INTO `major_final_input` (`majorInputID`, `majorDescription`) VALUES
(1, 'First Input'),
(2, 'Second Input'),
(3, 'Third Input'),
(4, ''),
(5, ''),
(6, ''),
(7, ''),
(8, ''),
(9, '123'),
(10, '456'),
(11, '789'),
(12, 'Example lang po'),
(13, 'Wehh di nga?'),
(14, 'Are you crazy?'),
(15, 'Example123'),
(16, 'Example456'),
(17, 'Example789'),
(18, 'example3444'),
(19, 'example113344'),
(20, '123Example'),
(21, 'aa'),
(22, 'qqq'),
(23, 'zzz'),
(24, 'aaa'),
(25, 'aa');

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
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2023_06_07_082359_create_annual_budget_table', 1),
(3, '2023_06_07_082359_create_annual_budjet_table', 1),
(4, '2023_06_07_082359_create_audit_trail_table', 1),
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
(31, '2023_07_18_133827_create_tbl_vision_mission_statement', 4),
(32, '2023_06_07_082359_create_conceptual_network_layout_table', 5),
(34, '2024_01_05_024557_create_performance_measurement_framework', 6),
(35, '2024_02_26_055054_create_functional_interface_chart', 7),
(36, '2024_02_27_011753_create_functional_interface', 8),
(37, '2024_02_27_071718_drop_functional_interface_chart', 9);

-- --------------------------------------------------------

--
-- Table structure for table `organizational_structure`
--

CREATE TABLE `organizational_structure` (
  `org_structure_id` int(11) NOT NULL,
  `numEmployees` int(11) NOT NULL,
  `orgChart` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `performance_measurement_framework`
--

CREATE TABLE `performance_measurement_framework` (
  `pmf_id` int(11) NOT NULL,
  `hierarchy_targeted` varchar(255) NOT NULL,
  `ovi` varchar(255) NOT NULL,
  `baseline_data` varchar(255) NOT NULL,
  `targets` varchar(255) NOT NULL,
  `data_collection_method` varchar(255) NOT NULL,
  `res_collect_data` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `performance_measurement_framework`
--

INSERT INTO `performance_measurement_framework` (`pmf_id`, `hierarchy_targeted`, `ovi`, `baseline_data`, `targets`, `data_collection_method`, `res_collect_data`) VALUES
(123, 'ye', 'ye', 'ye', 'ye', 'ye', 'ye'),
(124, 'maybe', 'maybe', 'maybe', 'maybe', 'maybe', 'maybe'),
(125, 'no', 'no', 'no', 'no', 'no', 'no'),
(132, 'dd', 'dd', 'dd', 'dd', 'dd', 'dd'),
(133, 'ee', 'ee', 'ee', 'ee', 'ee', 'ee');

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
('oFoV0ZzEP6TpbwQSmobLh2Rkh5qANeis2Rt4qqRe', 24, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZXdOM3M3cUFsMmduMDZTNUI1UEtPdVh5SlI0cU85RDJLaU45cmZoTiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXJ0LW9uZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI0O3M6MjE6InBhc3N3b3JkX2hhc2hfc2FuY3R1bSI7czo2MDoiJDJ5JDEwJDMyRFp2SDRuaW05WkJhazRZbWxTdnUuamZULy40cFpuSTU0dW1hemxCRklIMkZtWlRsNXVDIjt9', 1709018705);

-- --------------------------------------------------------

--
-- Table structure for table `strat_concern`
--

CREATE TABLE `strat_concern` (
  `strat_concern_id` int(11) NOT NULL,
  `major_final_input` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `strat_concern_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `strat_concern`
--

INSERT INTO `strat_concern` (`strat_concern_id`, `major_final_input`, `description`, `strat_concern_type`) VALUES
(1109, 'zzz', 'cc', 'critical'),
(1110, 'zzz', 'cc', 'problem'),
(1111, 'zzz', 'cc', 'intended'),
(1118, 'example3444', 'qq', 'critical'),
(1119, 'example3444', 'er', 'problem'),
(1120, 'example3444', 'er', 'intended');

-- --------------------------------------------------------

--
-- Table structure for table `tblorganization`
--

CREATE TABLE `tblorganization` (
  `org_id` int(10) UNSIGNED NOT NULL COMMENT 'Organization ID. A unique identification of records.',
  `org_name` varchar(255) NOT NULL COMMENT 'Name of agency.',
  `org_acronym` varchar(30) NOT NULL COMMENT 'Short name or acronym.',
  `org_region` varchar(255) NOT NULL COMMENT 'Address of the agency.',
  `org_user` int(11) NOT NULL COMMENT 'ID of of user who has access to organization profile',
  `org_type` int(11) NOT NULL COMMENT 'Indicator of organization: 0 - Agency; 1 - Department'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_profile`
--

CREATE TABLE `tbluser_profile` (
  `usr_id` bigint(20) UNSIGNED NOT NULL,
  `usr_nm_first` varchar(255) NOT NULL,
  `usr_nm_middle` varchar(255) NOT NULL,
  `usr_nm_last` varchar(255) NOT NULL,
  `usr_role` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 - User; 1 - Admin',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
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
(22, 'Sheena', 'D', 'Canega', 0, '2023-11-07 23:57:35', '2023-11-07 23:57:35'),
(23, 'Norlito', 'Pabuya', 'Seña Jr.', 0, '2023-11-15 23:11:03', '2023-11-15 23:11:03'),
(24, 'Maria Clarisse', 'Consebido', 'Macapallag', 0, '2024-02-21 23:22:40', '2024-02-21 23:22:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser_roles`
--

CREATE TABLE `tbluser_roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `role_desc` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ict_structure`
--

CREATE TABLE `tbl_ict_structure` (
  `resource_ict_struct_id` bigint(20) UNSIGNED NOT NULL,
  `exist_ict_diagram` longtext NOT NULL,
  `ict_struct_desc` varchar(255) NOT NULL,
  `proposed_ict_diagram` longtext NOT NULL,
  `proposed_ict_desc` varchar(255) NOT NULL,
  `placement_ict_diagram` longtext NOT NULL,
  `placement_ict_desc` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_ict_structure`
--

INSERT INTO `tbl_ict_structure` (`resource_ict_struct_id`, `exist_ict_diagram`, `ict_struct_desc`, `proposed_ict_diagram`, `proposed_ict_desc`, `placement_ict_diagram`, `placement_ict_desc`, `created_at`, `updated_at`) VALUES
(1, 'test.png', 'sg', 'test.png', 'ef', 'test.png', 'x', '2023-08-30 08:32:56', '2023-08-30 08:32:56'),
(2, 'test.png', '123_', 'test.png', '123_', 'test.png', '123_', '2023-08-31 19:41:36', '2023-08-31 19:41:36'),
(3, '1.jpg', 'asdasd', '1.jpg', 'aasdasd', '1.jpg', 'dsadsaasd', '2023-12-20 19:11:31', '2023-12-20 19:11:31'),
(4, '3278529.jpg', 'dasdsa', '3278529.jpg', 'asdasd', '3278529.jpg', 'ss11', '2024-01-01 23:11:14', '2024-01-01 23:11:14'),
(5, '3278529.jpg', 'Example1', '3278529.jpg', 'Example2', '3278529.jpg', 'Example3', '2024-01-01 23:20:02', '2024-01-01 23:20:02'),
(6, '274465518_718879022609724_4833086767722337642_n.jpg', 'aa', '274465518_718879022609724_4833086767722337642_n.jpg', 'aa', '274465518_718879022609724_4833086767722337642_n.jpg', 'aa', '2024-02-22 21:15:29', '2024-02-22 21:15:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_offices`
--

CREATE TABLE `tbl_library_offices` (
  `off_id` bigint(20) UNSIGNED NOT NULL,
  `offc_code` varchar(255) NOT NULL,
  `offc_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_library_offices`
--

INSERT INTO `tbl_library_offices` (`off_id`, `offc_code`, `offc_name`, `created_at`, `updated_at`) VALUES
(123, '0124', 'DOST', NULL, NULL),
(124, '0123', 'DOST SEI', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_office_users`
--

CREATE TABLE `tbl_library_office_users` (
  `offc_user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `off_id` bigint(20) UNSIGNED NOT NULL,
  `access_lvl` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `fn_name` varchar(255) NOT NULL,
  `md_name` varchar(255) DEFAULT NULL,
  `ln_name` varchar(255) NOT NULL,
  `sx_name` varchar(255) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_library_office_users`
--

INSERT INTO `tbl_library_office_users` (`offc_user_id`, `created_at`, `updated_at`, `off_id`, `access_lvl`, `designation`, `fn_name`, `md_name`, `ln_name`, `sx_name`, `username`, `contact_no`, `email`, `password`) VALUES
(1, '2023-11-29 23:57:58', '2023-11-30 00:23:32', 20, 'Super Admin', 'Letter', 'Jabes', 'Alzona', 'Padilla', NULL, 'japadilla', '09427913723', 'japadilla231@gmail.com', '$2y$10$4JLziElKoq4sfg6DJbxlW.X.aR5od2VvTRe2UrHoaeBe4B5T1JlVS'),
(6, '2023-11-30 00:23:27', '2023-11-30 00:23:42', 20, 'Admin', 'Letter', 'Jabes', NULL, 'Padilla', NULL, 'japadilla', '09427913723', 'japadilla@gmail.com', '$2y$10$JGMDcjUOQt9keGTOfwOmVOFTPg05ierJKnTRoSTYph6Eq76IP4sp6'),
(15, '2024-02-22 21:56:17', '2024-02-22 21:56:17', 123, 'Admin', 'aa', 'aa', NULL, 'aa', NULL, 'mariaclarisse', '09123456789', 'risscm12@gmail.com', '$2y$10$5MY7aGvDNHtHzwQXc/4DFeB3urdB8HjtSOWY8eH/VBwrZXBL80zqa'),
(16, '2024-02-22 21:57:08', '2024-02-22 21:57:08', 123, 'Agency/Office', 'bb', 'bb', NULL, 'bb', NULL, 'admin', '09876543213', 'macapallagclarisse@gmail.com', '$2y$10$wCdpWBfNLb8z7F9qWVREj.oB.xsutBsUjO0sfS7DAa0x2NvEYG4/q');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vision_mission_statement`
--

CREATE TABLE `tbl_vision_mission_statement` (
  `org_id` int(11) NOT NULL,
  `legal_basis` longtext NOT NULL,
  `functions` longtext NOT NULL,
  `mission` longtext NOT NULL,
  `vision` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_vision_mission_statement`
--

INSERT INTO `tbl_vision_mission_statement` (`org_id`, `legal_basis`, `functions`, `mission`, `vision`, `created_at`, `updated_at`) VALUES
(1, 'Example7', 'Example7', 'Example7', 'Example7', '2023-11-16 18:04:31', '2023-11-16 18:04:31'),
(2, 'Example7', 'Example7', 'Example7', 'Example7', '2023-11-16 18:05:42', '2023-11-16 18:05:42'),
(3, 'Example8', 'Example8', 'Example8', 'Example8', '2023-11-16 18:13:44', '2023-11-16 18:13:44'),
(4, 'Example8', 'Example8', 'Example8', 'Example8', '2023-11-16 18:13:56', '2023-11-16 18:13:56'),
(5, 'Example8', 'Example8', 'Example8', 'Example8', '2023-11-16 18:14:58', '2023-11-16 18:14:58'),
(6, 'Example8', 'Example8', 'Example8', 'Example8', '2023-11-16 18:16:33', '2023-11-16 18:16:33'),
(7, 'Example123', 'Example123', 'Example123', 'Example123', '2023-11-16 18:18:04', '2023-11-16 18:18:04'),
(8, 'sda', 'asdasd', 'dasadsads', 'dsa', '2024-01-09 23:56:40', '2024-01-09 23:56:40'),
(9, 'dd', 'dasdas', 'dsadasdsadsa', 'dsaads', '2024-01-09 23:58:23', '2024-01-09 23:58:23');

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
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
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
(22, 'Sheena D Canega', 'smdcanega@gmail.com', NULL, '$2y$10$Es3mu/PdNVSPNZ9Dwutrx.haI7I.dAjffUaqv896s41AzzBTuN9Mq', NULL, NULL, NULL, NULL, NULL, NULL, '2023-11-07 23:57:21', '2023-11-07 23:57:35'),
(23, 'Norlito Pabuya Seña Jr.', 'senanorlitoi@gmail.com', NULL, '$2y$10$GLRUXlwrYt/dq5RD4RGMxudD.sFoOlmWmc1kY3L.fWNeL7wFWE1Bu', NULL, NULL, NULL, 'lZ7vGllKF29ZwZc7NSf4jhD2p0FRcSwK3fyE20MRfZbVj1rzS6Jkoq04XdN3', NULL, NULL, '2023-11-15 23:10:51', '2023-11-15 23:11:03'),
(24, 'Maria Clarisse Consebido Macapallag', 'risscm12@gmail.com', NULL, '$2y$10$32DZvH4nim9ZBak4YmlSvu.jfT/.4pZnI54umazlBFIH2FmZTl5uC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-02-21 23:22:26', '2024-02-21 23:22:40');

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
-- Indexes for table `functional_interface`
--
ALTER TABLE `functional_interface`
  ADD PRIMARY KEY (`chart_id`);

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
-- Indexes for table `performance_measurement_framework`
--
ALTER TABLE `performance_measurement_framework`
  ADD PRIMARY KEY (`pmf_id`);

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
  MODIFY `annual_budgetID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `annual_budjet`
--
ALTER TABLE `annual_budjet`
  MODIFY `annual_budgetID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_trail`
--
ALTER TABLE `audit_trail`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique row identifier';

--
-- AUTO_INCREMENT for table `conceptual_framework_diagram`
--
ALTER TABLE `conceptual_framework_diagram`
  MODIFY `con_frame_diagram_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `conceptual_network_layout`
--
ALTER TABLE `conceptual_network_layout`
  MODIFY `con_net_layoutID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cross_agency`
--
ALTER TABLE `cross_agency`
  MODIFY `cross_agency_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cross_deliverables`
--
ALTER TABLE `cross_deliverables`
  MODIFY `cross_deliverablesID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `frontline_services`
--
ALTER TABLE `frontline_services`
  MODIFY `serviceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `functional_interface`
--
ALTER TABLE `functional_interface`
  MODIFY `chart_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `funding_source`
--
ALTER TABLE `funding_source`
  MODIFY `funding_source_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ict_structure`
--
ALTER TABLE `ict_structure`
  MODIFY `ict_structure_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `information_system`
--
ALTER TABLE `information_system`
  MODIFY `information_system_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `internal_ict`
--
ALTER TABLE `internal_ict`
  MODIFY `internal_ictID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `internal_ict_deliverables`
--
ALTER TABLE `internal_ict_deliverables`
  MODIFY `deliverables_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `is_planner`
--
ALTER TABLE `is_planner`
  MODIFY `is_planner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `is_strategy_database`
--
ALTER TABLE `is_strategy_database`
  MODIFY `databaseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `item_type`
--
ALTER TABLE `item_type`
  MODIFY `item_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `library_agency`
--
ALTER TABLE `library_agency`
  MODIFY `agency_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `major_final_input`
--
ALTER TABLE `major_final_input`
  MODIFY `majorInputID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `organizational_structure`
--
ALTER TABLE `organizational_structure`
  MODIFY `org_structure_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `performance_measurement_framework`
--
ALTER TABLE `performance_measurement_framework`
  MODIFY `pmf_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strat_concern`
--
ALTER TABLE `strat_concern`
  MODIFY `strat_concern_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1121;

--
-- AUTO_INCREMENT for table `tblorganization`
--
ALTER TABLE `tblorganization`
  MODIFY `org_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Organization ID. A unique identification of records.';

--
-- AUTO_INCREMENT for table `tbl_ict_structure`
--
ALTER TABLE `tbl_ict_structure`
  MODIFY `resource_ict_struct_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_library_offices`
--
ALTER TABLE `tbl_library_offices`
  MODIFY `off_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `tbl_library_office_users`
--
ALTER TABLE `tbl_library_office_users`
  MODIFY `offc_user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_vision_mission_statement`
--
ALTER TABLE `tbl_vision_mission_statement`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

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
