-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 06:24 AM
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
-- Database: `news_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `advertisements`
--

CREATE TABLE `advertisements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(500) NOT NULL,
  `click_url` varchar(500) DEFAULT NULL,
  `position` enum('article_sidebar','banner_top','banner_bottom','content_inline') DEFAULT 'article_sidebar',
  `status` enum('active','inactive') DEFAULT 'active',
  `click_count` int(11) DEFAULT 0,
  `view_count` int(11) DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `archived_articles`
--

CREATE TABLE `archived_articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL,
  `archived_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `article_tags`
--

CREATE TABLE `article_tags` (
  `article_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
  `event_type` enum('event','holiday') DEFAULT 'event'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `featured_media`
--

CREATE TABLE `featured_media` (
  `id` int(11) NOT NULL,
  `url` varchar(512) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `featured_media`
--

INSERT INTO `featured_media` (`id`, `url`, `title`, `description`, `created_at`) VALUES
(8, '<iframe src=\"https://www.facebook.com/plugins/video.php?height=314&href=https%3A%2F%2Fwww.facebook.com%2FKFiveZambales%2Fvideos%2F1365589055210332%2F&show_text=false&width=560&t=0\" width=\"560\" height=\"314\" style=\"border:none;overflow:hidden\" scrolling=\"no\" frameborder=\"0\" allowfullscreen=\"true\" allow=\"autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share\" allowFullScreen=\"true\"></iframe>', '11 MBPS - July 16, 2025 | Hosted by Aileen Cuevas-Sanchez', '', '2025-07-16 04:19:07');

-- --------------------------------------------------------

--
-- Table structure for table `holiday_sync_log`
--

CREATE TABLE `holiday_sync_log` (
  `id` int(11) NOT NULL,
  `sync_date` datetime NOT NULL DEFAULT current_timestamp(),
  `holidays_synced` int(11) DEFAULT 0,
  `errors_count` int(11) DEFAULT 0,
  `status` enum('success','partial','failed') DEFAULT 'success',
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `live_updates`
--

CREATE TABLE `live_updates` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `live_updates`
--

INSERT INTO `live_updates` (`id`, `message`, `created_at`) VALUES
(1, 'Urgent: City council meeting at 5 PM today.', '2025-06-25 09:47:23'),
(2, 'Traffic update: Main street closed for repairs.', '2025-06-25 09:47:23');

-- --------------------------------------------------------

--
-- Table structure for table `philippine_holidays`
--

CREATE TABLE `philippine_holidays` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `type` enum('regular','special_non_working','special_working') DEFAULT 'regular',
  `description` text DEFAULT NULL,
  `is_recurring` tinyint(1) DEFAULT 0,
  `month_day` varchar(10) DEFAULT NULL,
  `source` varchar(50) DEFAULT NULL COMMENT 'api, prediction, manual, nager_api',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `philippine_holidays`
--

INSERT INTO `philippine_holidays` (`id`, `name`, `date`, `type`, `description`, `is_recurring`, `month_day`, `source`, `created_at`, `updated_at`) VALUES
(1, 'New Year\'s Day', '2024-01-01', 'regular', 'First day of the year', 1, '01-01', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(2, 'Chinese New Year', '2024-02-10', 'special_non_working', 'Lunar New Year celebration', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(3, 'EDSA People Power Revolution Anniversary', '2024-02-25', 'special_non_working', 'Anniversary of the 1986 EDSA Revolution', 1, '02-25', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(4, 'Maundy Thursday', '2024-03-28', 'regular', 'Thursday before Easter Sunday', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(5, 'Good Friday', '2024-03-29', 'regular', 'Friday before Easter Sunday', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(6, 'Black Saturday', '2024-03-30', 'special_non_working', 'Saturday before Easter Sunday', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(7, 'Araw ng Kagitingan (Day of Valor)', '2024-04-09', 'regular', 'Commemoration of the fall of Bataan', 1, '04-09', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(8, 'Eid al-Fitr', '2024-04-10', 'special_non_working', 'End of Ramadan', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(9, 'Labor Day', '2024-05-01', 'regular', 'International Workers\' Day', 1, '05-01', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(10, 'Independence Day', '2024-06-12', 'regular', 'Philippine Independence Day', 1, '06-12', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(11, 'Ninoy Aquino Day', '2024-08-21', 'special_non_working', 'Death anniversary of Benigno Aquino Jr.', 1, '08-21', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(12, 'National Heroes Day', '2024-08-26', 'regular', 'Last Monday of August', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(13, 'All Saints\' Day', '2024-11-01', 'special_non_working', 'Christian holiday honoring all saints', 1, '11-01', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(14, 'Bonifacio Day', '2024-11-30', 'regular', 'Birth anniversary of Andres Bonifacio', 1, '11-30', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(15, 'Feast of the Immaculate Conception', '2024-12-08', 'special_non_working', 'Catholic feast day', 1, '12-08', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(16, 'Christmas Eve', '2024-12-24', 'special_non_working', 'Day before Christmas', 1, '12-24', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(17, 'Christmas Day', '2024-12-25', 'regular', 'Celebration of the birth of Jesus Christ', 1, '12-25', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(18, 'Rizal Day', '2024-12-30', 'regular', 'Death anniversary of Dr. Jose Rizal', 1, '12-30', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(19, 'New Year\'s Eve', '2024-12-31', 'special_non_working', 'Last day of the year', 1, '12-31', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(20, 'New Year\'s Day', '2025-01-01', 'regular', 'First day of the year', 1, '01-01', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(21, 'Chinese New Year', '2025-01-29', 'special_non_working', 'Lunar New Year celebration', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(22, 'EDSA People Power Revolution Anniversary', '2025-02-25', 'special_non_working', 'Anniversary of the 1986 EDSA Revolution', 1, '02-25', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(23, 'Araw ng Kagitingan (Day of Valor)', '2025-04-09', 'regular', 'Commemoration of the fall of Bataan', 1, '04-09', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(24, 'Maundy Thursday', '2025-04-17', 'regular', 'Thursday before Easter Sunday', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(26, 'Black Saturday', '2025-04-19', 'special_non_working', 'Saturday before Easter Sunday', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(27, 'Labor Day', '2025-05-01', 'regular', 'International Workers\' Day', 1, '05-01', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(28, 'Independence Day', '2025-06-12', 'regular', 'Philippine Independence Day', 1, '06-12', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(29, 'Ninoy Aquino Day', '2025-08-21', 'special_non_working', 'Death anniversary of Benigno Aquino Jr.', 1, '08-21', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(30, 'National Heroes Day', '2025-08-25', 'regular', 'Last Monday of August', 0, NULL, 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(31, 'All Saints\' Day', '2025-11-01', 'special_non_working', 'Christian holiday honoring all saints', 1, '11-01', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(32, 'Bonifacio Day', '2025-11-30', 'regular', 'Birth anniversary of Andres Bonifacio', 1, '11-30', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(34, 'Christmas Eve', '2025-12-24', 'special_non_working', 'Day before Christmas', 1, '12-24', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(35, 'Christmas Day', '2025-12-25', 'regular', 'Celebration of the birth of Jesus Christ', 1, '12-25', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(36, 'Rizal Day', '2025-12-30', 'regular', 'Death anniversary of Dr. Jose Rizal', 1, '12-30', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(37, 'New Year\'s Eve', '2025-12-31', 'special_non_working', 'Last day of the year', 1, '12-31', 'manual', '2025-07-01 11:54:47', '2025-07-01 11:54:47'),
(38, 'Feast of Ramadhan', '2025-04-01', 'regular', 'Eid’l Fitr', 1, '04-01', 'nager_api', '2025-07-01 11:55:17', '2025-07-01 11:55:17'),
(39, 'Day of Valor', '2025-04-09', 'regular', 'Araw ng Kagitingan', 1, '04-09', 'nager_api', '2025-07-01 11:55:17', '2025-07-01 11:55:17'),
(41, 'Midterm Elections', '2025-05-12', 'regular', 'Halalan 2025', 1, '05-12', 'nager_api', '2025-07-01 11:55:17', '2025-07-01 11:55:17'),
(42, 'Feast of Sacrifice', '2025-06-06', 'regular', 'Eid\'l Adha', 1, '06-06', 'nager_api', '2025-07-01 11:55:17', '2025-07-01 11:55:17'),
(43, 'All Saints\' Day Eve', '2025-10-31', 'regular', 'All Saints\' Day Eve', 1, '10-31', 'nager_api', '2025-07-01 11:55:17', '2025-07-01 11:55:17'),
(44, 'Feast of the Immaculate Conception of Mary', '2025-12-08', 'regular', 'Kapistahan ng Immaculada Concepcion', 1, '12-08', 'nager_api', '2025-07-01 11:55:17', '2025-07-01 11:55:17'),
(47, 'Good Friday', '2025-04-18', 'regular', 'Friday before Easter Sunday', 0, '', 'prediction', '2025-07-01 11:55:17', '2025-07-01 12:25:06'),
(49, 'New Year\'s Day', '2026-01-01', 'regular', 'Bagong Taon', 1, '01-01', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(50, 'Chinese New Year', '2026-01-29', 'regular', 'Chinese New Year', 1, '01-29', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(51, 'Good Friday', '2026-04-03', 'regular', 'Biyernes Santo', 1, '04-03', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(52, 'Holy Saturday', '2026-04-04', 'regular', 'Sabado de Gloria', 1, '04-04', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(53, 'Day of Valor', '2026-04-09', 'regular', 'Araw ng Kagitingan', 1, '04-09', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(54, 'Maundy Thursday', '2026-04-17', 'regular', 'Huwebes Santo', 1, '04-17', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(55, 'Labor Day', '2026-05-01', 'regular', 'Araw ng Paggawa', 1, '05-01', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(56, 'Independence Day', '2026-06-12', 'regular', 'Araw ng Kalayaan', 1, '06-12', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(57, 'Ninoy Aquino Day', '2026-08-21', 'regular', 'Araw ng Kamatayan ni Senador Benigno Simeon \"Ninoy\" Aquino Jr.', 1, '08-21', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(58, 'National Heroes Day', '2026-08-31', 'regular', 'Araw ng mga Bayani', 1, '08-31', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(59, 'All Saints\' Day Eve', '2026-10-31', 'regular', 'All Saints\' Day Eve', 1, '10-31', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(60, 'All Saints\' Day', '2026-11-01', 'regular', 'Araw ng mga Santo', 1, '11-01', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(61, 'Bonifacio Day', '2026-11-30', 'regular', 'Araw ni Gat Andres Bonifacio', 1, '11-30', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(63, 'Christmas Eve', '2026-12-24', 'regular', 'Christmas Eve', 1, '12-24', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(64, 'Christmas Day', '2026-12-25', 'regular', 'Araw ng Pasko', 1, '12-25', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(65, 'Rizal Day', '2026-12-30', 'regular', 'Araw ng Kamatayan ni Dr. Jose Rizal', 1, '12-30', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(66, 'Last Day of The Year', '2026-12-31', 'regular', 'Huling Araw ng Taon', 1, '12-31', 'nager_api', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(67, 'EDSA People Power Revolution Anniversary', '2026-02-25', 'special_non_working', 'EDSA People Power Revolution Anniversary', 1, '02-25', 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(68, 'Araw ng Kagitingan (Day of Valor)', '2026-04-09', 'regular', 'Araw ng Kagitingan (Day of Valor)', 1, '04-09', 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(69, 'Feast of the Immaculate Conception', '2026-12-08', 'special_non_working', 'Feast of the Immaculate Conception', 1, '12-08', 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(70, 'New Year\'s Eve', '2026-12-31', 'special_non_working', 'New Year\'s Eve', 1, '12-31', 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(71, 'Maundy Thursday', '2026-04-01', 'regular', 'Thursday before Easter Sunday', 0, NULL, 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(72, 'Good Friday', '2026-04-02', 'regular', 'Friday before Easter Sunday', 0, NULL, 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17'),
(73, 'Black Saturday', '2026-04-03', 'special_non_working', 'Saturday before Easter Sunday', 0, NULL, 'prediction', '2025-07-01 12:41:17', '2025-07-01 12:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `program_schedule`
--

CREATE TABLE `program_schedule` (
  `id` int(11) NOT NULL,
  `program_name` varchar(100) NOT NULL,
  `day_of_week` varchar(10) NOT NULL,
  `time_slot` varchar(50) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT 'Tune in for the latest updates.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_schedule`
--

INSERT INTO `program_schedule` (`id`, `program_name`, `day_of_week`, `time_slot`, `image_path`, `description`) VALUES
(36, '11 MBPS', 'Monday', '11:00 AM - 01:00 PM', 'uploads/programs/686cb5c3e1c9c_11-mbps.jpg', 'Tune in for the latest updates.'),
(37, '11 MBPS', 'Tuesday', '11:00 AM - 01:00 PM', 'uploads/programs/686cb5c3e1c9c_11-mbps.jpg', 'Tune in for the latest updates.'),
(38, '11 MBPS', 'Wednesday', '11:00 AM - 01:00 PM', 'uploads/programs/686cb5c3e1c9c_11-mbps.jpg', 'Tune in for the latest updates.'),
(39, '11 MBPS', 'Thursday', '11:00 AM - 01:00 PM', 'uploads/programs/686cb5c3e1c9c_11-mbps.jpg', 'Tune in for the latest updates.'),
(40, '11 MBPS', 'Friday', '11:00 AM - 01:00 PM', 'uploads/programs/686cb5c3e1c9c_11-mbps.jpg', 'Tune in for the latest updates.'),
(46, 'El Castigador', 'Monday', '4:30 PM - 6:00 PM', 'uploads/programs/686cbba5d917c_el-castigador.jpg', 'Tune in for the latest updates.'),
(47, 'El Castigador', 'Tuesday', '4:30 PM - 6:00 PM', 'uploads/programs/686cbba5d917c_el-castigador.jpg', 'Tune in for the latest updates.'),
(48, 'El Castigador', 'Wednesday', '4:30 PM - 6:00 PM', 'uploads/programs/686cbba5d917c_el-castigador.jpg', 'Tune in for the latest updates.'),
(49, 'El Castigador', 'Thursday', '4:30 PM - 6:00 PM', 'uploads/programs/686cbba5d917c_el-castigador.jpg', 'Tune in for the latest updates.'),
(50, 'El Castigador', 'Friday', '4:30 PM - 6:00 PM', 'uploads/programs/686cbba5d917c_el-castigador.jpg', 'Tune in for the latest updates.'),
(51, 'FORO DE LOS PUEBLOS', 'Monday', '06:30 AM - 09:00 AM', 'uploads/programs/686cbbf33b4a8_foro-de-los-pueblos.jpg', 'Tune in for the latest updates.'),
(52, 'FORO DE LOS PUEBLOS', 'Tuesday', '06:30 AM - 09:00 AM', 'uploads/programs/686cbbf33b4a8_foro-de-los-pueblos.jpg', 'Tune in for the latest updates.'),
(53, 'FORO DE LOS PUEBLOS', 'Wednesday', '06:30 AM - 09:00 AM', 'uploads/programs/686cbbf33b4a8_foro-de-los-pueblos.jpg', 'Tune in for the latest updates.'),
(54, 'FORO DE LOS PUEBLOS', 'Thursday', '06:30 AM - 09:00 AM', 'uploads/programs/686cbbf33b4a8_foro-de-los-pueblos.jpg', 'Tune in for the latest updates.'),
(55, 'FORO DE LOS PUEBLOS', 'Friday', '06:30 AM - 09:00 AM', 'uploads/programs/686cbbf33b4a8_foro-de-los-pueblos.jpg', 'Tune in for the latest updates.'),
(61, 'DTX 500 MORNING NEWSCAST', 'Monday', '06:00 AM - 06:30 AM', 'uploads/programs/686cbc4829aba_dtx-500-morning-newscast.jpg', 'Tune in for the latest updates.'),
(62, 'DTX 500 MORNING NEWSCAST', 'Tuesday', '06:00 AM - 06:30 AM', 'uploads/programs/686cbc4829aba_dtx-500-morning-newscast.jpg', 'Tune in for the latest updates.'),
(63, 'DTX 500 MORNING NEWSCAST', 'Wednesday', '06:00 AM - 06:30 AM', 'uploads/programs/686cbc4829aba_dtx-500-morning-newscast.jpg', 'Tune in for the latest updates.'),
(64, 'DTX 500 MORNING NEWSCAST', 'Thursday', '06:00 AM - 06:30 AM', 'uploads/programs/686cbc4829aba_dtx-500-morning-newscast.jpg', 'Tune in for the latest updates.'),
(65, 'DTX 500 MORNING NEWSCAST', 'Friday', '06:00 AM - 06:30 AM', 'uploads/programs/686cbc4829aba_dtx-500-morning-newscast.jpg', 'Tune in for the latest updates.'),
(81, 'Balitang K5 sa Umaga', 'Monday', '4:30 AM - 6:00 AM', 'uploads/programs/686cb5e757f74_balitang-k5-sa-umaga.jpg', 'Tune in for the latest updates.'),
(82, 'Balitang K5 sa Umaga', 'Tuesday', '4:30 AM - 6:00 AM', 'uploads/programs/686cb5e757f74_balitang-k5-sa-umaga.jpg', 'Tune in for the latest updates.'),
(83, 'Balitang K5 sa Umaga', 'Wednesday', '4:30 AM - 6:00 AM', 'uploads/programs/686cb5e757f74_balitang-k5-sa-umaga.jpg', 'Tune in for the latest updates.'),
(84, 'Balitang K5 sa Umaga', 'Thursday', '4:30 AM - 6:00 AM', 'uploads/programs/686cb5e757f74_balitang-k5-sa-umaga.jpg', 'Tune in for the latest updates.'),
(85, 'Balitang K5 sa Umaga', 'Friday', '4:30 AM - 6:00 AM', 'uploads/programs/686cb5e757f74_balitang-k5-sa-umaga.jpg', 'Tune in for the latest updates.'),
(86, 'HITBACK', 'Sunday', '1:00 PM - 04:00 PM', 'uploads/program_images/68706fb32089c_placeholder.png', 'Tune in for the latest updates.'),
(87, 'D3BIO EVENING NEWSCAST', 'Monday', '06:00 PM - 06:30 PM', 'uploads/program_images/68737e453d4b9_D3BioEveningNewscast.jpg', 'Tune in for the latest updates.'),
(88, 'D3BIO EVENING NEWSCAST', 'Tuesday', '06:00 PM - 06:30 PM', 'uploads/program_images/68737e453d4b9_D3BioEveningNewscast.jpg', 'Tune in for the latest updates.'),
(89, 'D3BIO EVENING NEWSCAST', 'Wednesday', '06:00 PM - 06:30 PM', 'uploads/program_images/68737e453d4b9_D3BioEveningNewscast.jpg', 'Tune in for the latest updates.'),
(90, 'D3BIO EVENING NEWSCAST', 'Thursday', '06:00 PM - 06:30 PM', 'uploads/program_images/68737e453d4b9_D3BioEveningNewscast.jpg', 'Tune in for the latest updates.'),
(91, 'D3BIO EVENING NEWSCAST', 'Friday', '06:00 PM - 06:30 PM', 'uploads/program_images/68737e453d4b9_D3BioEveningNewscast.jpg', 'Tune in for the latest updates.');

-- --------------------------------------------------------

--
-- Table structure for table `station_members`
--

CREATE TABLE `station_members` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `program` varchar(150) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `station_members`
--

INSERT INTO `station_members` (`id`, `name`, `position`, `program`, `image_url`, `created_at`) VALUES
(1, 'Ms. Aileen Cuevas-Sanchez', 'Station Manager', '', '', '2025-07-11 14:42:53');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_description`, `created_at`, `updated_at`) VALUES
('contact_email', 'info@k5newsradio.com', 'Primary contact email address', '2025-07-10 04:04:31', '2025-07-14 06:16:11'),
('facebook_url', 'https://www.facebook.com/p/887-K5-News-FM-Olongapo-100091770458025/', 'Facebook page URL', '2025-07-10 04:04:31', '2025-07-15 03:53:36'),
('holiday_api_country', 'PH', 'Country code for holiday API requests', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('holiday_api_key', '', 'API key for the holiday service', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('instagram_url', 'https://instagram.com/k5newsradio', 'Instagram profile URL', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('radio_station_name', 'K5 News Radio 88.7 FM', 'Name displayed in audio players', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('radio_stream_type', 'audio/mpeg', 'MIME type of the audio stream', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('radio_stream_url', 'https://stream.k5newsradio.com/live', 'URL of the live audio stream', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('site_description', 'Your Source for News and Information', 'Short description of the website', '2025-07-10 04:04:31', '2025-07-14 06:16:11'),
('site_name', 'K5 News FM 88.7 Olongapo', 'Main website title/name', '2025-07-10 04:04:31', '2025-07-15 06:23:49'),
('station_address', '123 Rizal Avenue, Olongapo City', 'Physical address of the station', '2025-07-10 04:04:31', '2025-07-14 06:16:11'),
('station_phone', '(047) 224-5678', 'Station phone number', '2025-07-10 04:04:31', '2025-07-14 06:16:11'),
('tiktok_url', 'https://tiktok.com/@k5newsradio', 'TikTok profile URL', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('timezone', 'Asia/Manila', 'Default timezone for date/time display', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('twitter_url', 'https://twitter.com/k5newsradio', 'Twitter profile URL', '2025-07-10 04:04:31', '2025-07-10 04:04:31'),
('youtube_url', 'https://youtube.com/k5newsradio', 'YouTube channel URL', '2025-07-10 04:04:31', '2025-07-10 04:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`) VALUES
(5, 'Culture'),
(7, 'local'),
(6, 'national'),
(1, 'Politics'),
(8, 'regional'),
(2, 'Sports'),
(4, 'Technology'),
(3, 'Weather');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$wHk6v1n6K2QwQn8QwQn8QeQn8QwQn8QwQn8QwQn8QwQn8QwQn8Qe'),
(2, 'admin2', '$2y$10$Db56EcUtlJfSbhW5jnL/uegXYeOYCI42n4wt5bZEa2pnjFgvE9Oua'),
(7, 'k5admin', '$2y$10$eBRiS6gcdED.9kh8xyfGeOA5/ZKuw3L2CpPST91KAasxSdpdyBF8y');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advertisements`
--
ALTER TABLE `advertisements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `archived_articles`
--
ALTER TABLE `archived_articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article_tags`
--
ALTER TABLE `article_tags`
  ADD PRIMARY KEY (`article_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_event_date` (`event_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `featured_media`
--
ALTER TABLE `featured_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `holiday_sync_log`
--
ALTER TABLE `holiday_sync_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `live_updates`
--
ALTER TABLE `live_updates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `philippine_holidays`
--
ALTER TABLE `philippine_holidays`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_holiday_date` (`date`),
  ADD KEY `idx_holiday_type` (`type`),
  ADD KEY `idx_month_day` (`month_day`),
  ADD KEY `idx_source` (`source`);

--
-- Indexes for table `program_schedule`
--
ALTER TABLE `program_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `station_members`
--
ALTER TABLE `station_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advertisements`
--
ALTER TABLE `advertisements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `featured_media`
--
ALTER TABLE `featured_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `holiday_sync_log`
--
ALTER TABLE `holiday_sync_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `live_updates`
--
ALTER TABLE `live_updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `philippine_holidays`
--
ALTER TABLE `philippine_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `program_schedule`
--
ALTER TABLE `program_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `station_members`
--
ALTER TABLE `station_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `article_tags`
--
ALTER TABLE `article_tags`
  ADD CONSTRAINT `article_tags_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
