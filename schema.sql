-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for simeckdb
CREATE DATABASE IF NOT EXISTS `simeckdb` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `simeckdb`;

-- Dumping structure for table simeckdb.artistdocuments
CREATE TABLE IF NOT EXISTS `artistdocuments` (
  `owner` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `uploadID` int unsigned NOT NULL AUTO_INCREMENT,
  `filepath` varchar(200) DEFAULT NULL,
  `uploaded_by` varchar(20) DEFAULT NULL,
  `upload_time` datetime DEFAULT NULL,
  KEY `uploadID` (`uploadID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.artistdocuments: ~3 rows (approximately)
INSERT IGNORE INTO `artistdocuments` (`owner`, `uploadID`, `filepath`, `uploaded_by`, `upload_time`) VALUES
	('artist', 1, '/files/Corporate/ArtistDocuments/User, Artist/br.png', 'admin', '2026-05-13 08:45:10'),
	('admin', 6, '/files/Corporate/ArtistDocuments/User, Admin/br.png', 'admin', '2026-05-14 14:39:38'),
	('rsimon', 11, '/files/Corporate/ArtistDocuments/Simon, Randy/Randy K-1.pdf', 'admin', '2026-05-24 22:27:51'),
	('admin', 12, '/files/Corporate/ArtistDocuments/User, Admin/00884400999368_UPC-A_SST1.png', 'admin', '2026-08-09 22:36:51');

-- Dumping structure for table simeckdb.artists
CREATE TABLE IF NOT EXISTS `artists` (
  `username` varchar(50) DEFAULT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `nickname` varchar(50) DEFAULT NULL,
  `password` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '$2a$12$b71ierxJ8hDzzupwl48SG.vkbb6An4rjsXDyMflBUnEOD2Uaxr5Xy',
  `userID` int unsigned NOT NULL AUTO_INCREMENT,
  `active` int unsigned NOT NULL DEFAULT '1',
  `role` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'artist',
  `secondary_roles` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `project_assignments` varchar(100) DEFAULT NULL,
  `theme` varchar(20) NOT NULL DEFAULT 'dark-boo',
  `timezone` varchar(40) DEFAULT NULL,
  `availability` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '0|0|0|0|0|0|0',
  `availability_this_week` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '0|0|0|0|0|0|0',
  `log_rows_per_page` int unsigned NOT NULL DEFAULT '50',
  `phone_country_code` varchar(300) NOT NULL DEFAULT '1',
  `phone_number` varchar(300) DEFAULT NULL,
  `receive_texts` int unsigned NOT NULL DEFAULT '0',
  `bgvid_visibility` int unsigned DEFAULT '1',
  `enjoy_the_view_visibility` int unsigned DEFAULT '1',
  KEY `userID` (`userID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.artists: ~3 rows (approximately)
INSERT IGNORE INTO `artists` (`username`, `firstname`, `lastname`, `nickname`, `password`, `userID`, `active`, `role`, `secondary_roles`, `project_assignments`, `theme`, `timezone`, `availability`, `availability_this_week`, `log_rows_per_page`, `phone_country_code`, `phone_number`, `receive_texts`, `bgvid_visibility`, `enjoy_the_view_visibility`) VALUES
	('admin', 'Admin', 'User', 'Ran-Dizzle', '$2a$12$rSzqF0RxkfAFejcj87Y3t.KtZvw5LygSKVaQ5/DHbn/p6MlvdYcoi', 1, 1, 'admin', '', 'C03,C05', 'dark-boo', 'America/Phoenix', '0|0|15728640|15728640|15728640|0|4398045462528', '0|0|15728640|15728640|15728640|0|4394018930688', 50, '1', '4806950059', 0, 1, 1),
	('artist', 'Artist', 'User', NULL, '$2a$12$rSzqF0RxkfAFejcj87Y3t.KtZvw5LygSKVaQ5/DHbn/p6MlvdYcoi', 2, 1, 'artist', '', ',P00,C05,C03', 'dark-boo', 'UTC', '0|17179607040|268173312|0|0|0|0', '0|0|0|0|0|0|0', 50, '1', NULL, 0, 1, 1),
	('rsimon', 'Randy', 'Simon', NULL, '$2a$12$rSzqF0RxkfAFejcj87Y3t.KtZvw5LygSKVaQ5/DHbn/p6MlvdYcoi', 3, 1, 'artist', '', ',P00,P01,C05,C03', 'dark-boo', 'UTC', '0|0|0|0|0|0|0', '0|0|0|0|0|0|0', 50, '1', NULL, 0, 1, 1),
	('fbar', 'Foo', 'Bar', NULL, '$2a$12$b71ierxJ8hDzzupwl48SG.vkbb6An4rjsXDyMflBUnEOD2Uaxr5Xy', 4, 1, 'artist', '', NULL, 'dark-boo', NULL, '0|0|0|0|0|0|0', '0|0|0|0|0|0|0', 50, '1', NULL, 0, 1, 1);

-- Dumping structure for table simeckdb.clientdocuments
CREATE TABLE IF NOT EXISTS `clientdocuments` (
  `owner` varchar(70) DEFAULT NULL,
  `uploadID` int NOT NULL AUTO_INCREMENT,
  `filepath` varchar(200) DEFAULT NULL,
  `uploaded_by` varchar(20) DEFAULT NULL,
  `upload_time` datetime DEFAULT NULL,
  KEY `uploadID` (`uploadID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.clientdocuments: ~0 rows (approximately)
INSERT IGNORE INTO `clientdocuments` (`owner`, `uploadID`, `filepath`, `uploaded_by`, `upload_time`) VALUES
	('client', 1, '/files/Corporate/ClientDocuments/User, Client/Butters.png', 'admin', '2026-05-28 21:43:07'),
	('client', 2, '/files/Corporate/ClientDocuments/User, Client/00884400999368_UPC-A_SST1.png', 'admin', '2026-08-09 22:36:58');

-- Dumping structure for table simeckdb.clients
CREATE TABLE IF NOT EXISTS `clients` (
  `username` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `password` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '$2a$12$ptYB7ciliHwMH7VtkyYu5.nUDVVqo.9rVBmxVB/PtRmkCAFH6Qipq',
  `project_assignments` varchar(100) DEFAULT NULL,
  `active` int unsigned DEFAULT '1',
  `outstandingBalance` decimal(20,2) DEFAULT '0.00',
  `point_of_contact` varchar(20) DEFAULT NULL,
  `theme` varchar(20) DEFAULT 'dark-boo',
  `lock_overrides` int DEFAULT NULL,
  `timezone` varchar(40) DEFAULT 'UTC',
  `availability` varchar(120) DEFAULT '0|0|0|0|0|0|0',
  `phone_country_code` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '+1',
  `phone_number` varchar(300) DEFAULT NULL,
  `receive_texts` int unsigned NOT NULL DEFAULT '0',
  `bgvid_visibility` int unsigned DEFAULT '1',
  `enjoy_the_view_visibility` int unsigned DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.clients: ~3 rows (approximately)
INSERT IGNORE INTO `clients` (`username`, `firstname`, `lastname`, `password`, `project_assignments`, `active`, `outstandingBalance`, `point_of_contact`, `theme`, `lock_overrides`, `timezone`, `availability`, `phone_country_code`, `phone_number`, `receive_texts`, `bgvid_visibility`, `enjoy_the_view_visibility`) VALUES
	('client', 'Client', 'User', '$2a$12$rSzqF0RxkfAFejcj87Y3t.KtZvw5LygSKVaQ5/DHbn/p6MlvdYcoi', 'C02,C01', 1, 0.00, 'admin', 'dark-boo', 0, 'UTC', '0|0|0|0|0|0|0', '+1', '4806950059', 1, 1, 1),
	('seansimonanimation@gmail.com', 'Randy', 'Simon', '$2a$12$rSzqF0RxkfAFejcj87Y3t.KtZvw5LygSKVaQ5/DHbn/p6MlvdYcoi', 'C01', 0, 0.00, 'rsimon', 'dark-boo', 10, 'UTC', '0|0|0|0|0|0|0', '+1', NULL, 0, 1, 1),
	('test', 'Test ', 'Client 2', '$2a$12$rSzqF0RxkfAFejcj87Y3t.KtZvw5LygSKVaQ5/DHbn/p6MlvdYcoi', 'C01', 0, 0.00, 'rsimon', 'dark-boo', 6, 'UTC', '0|0|0|0|0|0|0', '+1', NULL, 0, 1, 1);

-- Dumping structure for table simeckdb.daysoff
CREATE TABLE IF NOT EXISTS `daysoff` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date_off_start` date DEFAULT NULL,
  `date_off_end` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.daysoff: ~1 rows (approximately)

-- Dumping structure for table simeckdb.filecomments
CREATE TABLE IF NOT EXISTS `filecomments` (
  `owner` varchar(50) DEFAULT NULL,
  `comment_time` datetime DEFAULT NULL,
  `parent_file_url` varchar(300) DEFAULT NULL,
  `comment_order` int DEFAULT NULL,
  `comment_content` longtext
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.filecomments: ~31 rows (approximately)
INSERT IGNORE INTO `filecomments` (`owner`, `comment_time`, `parent_file_url`, `comment_order`, `comment_content`) VALUES
	('client', '2026-05-24 15:02:51', '/files/Projects/clientProjects/C01_SetSail/clientUpload/simeck-logopng.png', 1, 'It\'s Simeck\'s logo.'),
	('admin', '2026-05-25 17:02:25', '/files/Projects/clientProjects/C01_SetSail', 1, 'Test Comment!'),
	('admin', '2026-05-25 18:53:52', '/files/Projects/clientProjects/C01_SetSail', 1, 'Testing my limits!'),
	('admin', '2026-05-25 18:56:52', '/files/Projects/internal/P01_C City', 1, 'Test!'),
	('admin', '2026-05-25 19:00:33', '/files/Projects/internal/P01_C City', 2, 'Test!'),
	('client', '2026-05-27 11:41:24', '/files/Projects/clientProjects/C01_SetSail', 2, 'Me too!'),
	('client', '2026-05-27 11:44:33', '/files/Projects/clientProjects/C01_SetSail', 3, 'Me Three!'),
	('client', '2026-05-27 11:46:47', '/files/Projects/clientProjects/C01_SetSail', 4, 'Me four!'),
	('client', '2026-05-27 11:55:16', '/files/Projects/clientProjects/C01_SetSail', 5, 'Me five!'),
	('client', '2026-05-27 13:10:39', '/files/Projects/clientProjects/C01_SetSail', 6, 'test'),
	('client', '2026-05-27 13:12:12', '/files/Projects/clientProjects/C01_SetSail', 7, 'test'),
	('client', '2026-05-27 13:15:08', '/files/Projects/clientProjects/C01_SetSail', 8, 'test'),
	('admin', '2026-05-27 13:15:48', '/files/Projects/clientProjects/C01_SetSail', 9, 'test'),
	('admin', '2026-05-27 14:28:47', '/files/Projects/clientProjects/C01_SetSail', 10, 'Ruh Roh!'),
	('admin', '2026-05-27 14:29:00', '/files/Projects/clientProjects/C01_SetSail', 11, 'Ruh Roh!'),
	('admin', '2026-05-27 14:31:28', '/files/Projects/clientProjects/C01_SetSail', 12, 'Ruh Roh!'),
	('admin', '2026-05-27 14:32:02', '/files/Projects/clientProjects/C01_SetSail', 13, 'Ruh Roh!'),
	('client', '2026-05-27 15:10:55', '/files/Projects/clientProjects/C01_SetSail//clientUpload/Butters.png', 1, 'asdsada'),
	('client', '2026-05-27 15:11:14', '/files/Projects/clientProjects/C01_SetSail//clientUpload/simeck-logopng.png', 1, 'asdasd'),
	('client', '2026-05-27 15:11:44', '/files/Projects/clientProjects/C01_SetSail//clientUpload/simeck-logopng.png', 2, 'asd'),
	('client', '2026-05-27 15:22:05', '/files/Projects/clientProjects/C01_SetSail//clientUpload/simeck-logopng.png', 3, 'asd'),
	('admin', '2026-05-27 15:51:34', '/files/Projects/clientProjects/C01_SetSail/clientUpload/Butters.png', 1, 'Comment!'),
	('admin', '2026-05-29 11:40:39', '/files/Dropboxes/User%2C%20Admin/new/IMG_20240820_175126467.jpg', 1, 'It\'s Butters!'),
	('admin', '2026-05-29 12:20:39', '/files/Projects/clientProjects/C01_SetSail/clientUpload/garfina.jpg', 1, 'Kitty!'),
	('admin', '2026-06-01 11:31:58', '/files/Projects/clientProjects/C01_SetSail/clientUpload/Butters.png', 2, 'Comment!'),
	('admin', '2026-06-01 11:32:00', '/files/Projects/clientProjects/C01_SetSail/clientUpload/Butters.png', 3, 'Comment!'),
	('admin', '2026-06-01 11:33:49', '/files/Projects/clientProjects/C01_SetSail/clientUpload/Butters.png', 4, 'derp!'),
	('admin', '2026-06-02 11:19:37', '/files/Projects/clientProjects/C01_SetSail/clientUpload/Dragon%20Ball%20Z%20-%20Ova%2001B%20-%20Plan%20To%20Eradicate%20The%20Saiyans%2C%20Part%202%20Of%202%20(1993%20Dvdrip%20-%20480P%20Jap%20Audio).mp4', 1, 'derp'),
	('admin', '2026-06-02 11:25:42', '/files/Projects/clientProjects/C01_SetSail/clientUpload/CHU_WEBSITE.png', 1, 'Chu!'),
	('admin', '2026-06-10 16:44:17', '/files/Projects/internal/P01_C City', 3, 'derp'),
	('admin', '2026-06-12 11:41:22', '/files/Dropboxes/User%2C%20Admin/new/IMG_20240820_175126467.jpg', 2, 'Yeah it is!');

-- Dumping structure for table simeckdb.lockedfiles
CREATE TABLE IF NOT EXISTS `lockedfiles` (
  `lockid` int NOT NULL AUTO_INCREMENT,
  `filepath` varchar(300) DEFAULT NULL,
  `locktime` datetime DEFAULT NULL,
  `assetlock` int DEFAULT '1',
  `commentlock` int DEFAULT '1',
  `deliverable` int NOT NULL DEFAULT '0',
  KEY `lockid` (`lockid`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.lockedfiles: ~10 rows (approximately)
INSERT IGNORE INTO `lockedfiles` (`lockid`, `filepath`, `locktime`, `assetlock`, `commentlock`, `deliverable`) VALUES
	(4, '/files/Projects/clientProjects/C01_SetSail/clientUpload/simeck-logopng.png', '2026-05-27 15:54:53', 1, 1, 0),
	(6, '/files/Projects/clientProjects/C01_SetSail/clientUpload/garfina.jpg', '2026-05-27 16:27:05', 1, 1, 1),
	(12, '/files/Projects/clientProjects/C01_SetSail/clientUpload/Butters.png', '2026-06-01 11:31:31', 1, 0, 1),
	(16, '/files/Dropboxes/User%2C%20Admin/new/IMG_20240820_175126467.jpg', '2026-06-13 13:05:41', 1, 1, 0),
	(17, '/files/Corporate/ClientDocuments/User%2C%20Client/Butters.png', '2026-06-13 13:06:32', 1, 1, 0),
	(18, '/files/Projects/clientProjects/C01_SetSail/clientUpload/CHU_WEBSITE.png', '2026-06-13 13:07:07', 1, 1, 0),
	(23, '/files/Projects/Projects/clientProjects/C01_SetSail/clientUpload/Enamel Pin Wine Glass.PNG', '2026-06-13 13:54:26', 1, 1, 0),
	(24, '/files/Projects/My Dropbox/new/IMG_20240820_175126467.jpg', '2026-06-18 12:06:56', 1, 1, 0),
	(25, '/files/Projects/clientProjects/C02_Client_Project_02/thingus1 copy 1.png', '2026-06-20 17:21:20', 0, 0, 1),
	(29, '/files/Projects/clientProjects/C01_SetSail/clientUpload/Override_target.png', '2026-07-19 10:19:28', 1, 1, 0);

-- Dumping structure for table simeckdb.logs
CREATE TABLE IF NOT EXISTS `logs` (
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `time` datetime DEFAULT NULL,
  `user_action` varchar(500) DEFAULT NULL,
  `ip_address` varchar(20) DEFAULT NULL,
  `extra_data` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `project_target` varchar(10) DEFAULT 'system',
  `impersonated_by` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.logs: ~324 rows (approximately)
INSERT IGNORE INTO `logs` (`username`, `time`, `user_action`, `ip_address`, `extra_data`, `project_target`, `impersonated_by`) VALUES
	('na', '2026-05-11 14:52:00', 'nothing', '0.0.0.0', NULL, 'system', NULL),
	('admin', '2026-06-03 12:16:33', 'Started impersonation', '127.0.0.1', 'admin started impersonating artist \'rsimon\'.', 'System', NULL),

-- Dumping structure for table simeckdb.projects
CREATE TABLE IF NOT EXISTS `projects` (
  `pid` varchar(5) DEFAULT NULL,
  `project_name` varchar(50) DEFAULT NULL,
`codename` varchar(50) DEFAULT NULL, 
  `active` int DEFAULT '1' COMMENT 'Inactive projects need to be zipped',
  `active_path` varchar(200) DEFAULT NULL COMMENT 'from site root',
  `inactive_zip_path` varchar(200) DEFAULT NULL,
  `transitioning` int DEFAULT '0',
  `type` varchar(10) DEFAULT NULL COMMENT 'internal or client',
  `description` varchar(500) DEFAULT NULL COMMENT 'A short project description',
  `leader` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL COMMENT 'Who is the project lead?',
  `size_on_disk` int DEFAULT NULL COMMENT 'Hopefully auto-calculated.',
  `security_level` varchar(20) NOT NULL DEFAULT 'standard' COMMENT 'standard or restricted — controls whether unassigned artists can browse the project'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.projects: ~5 rows (approximately)
INSERT IGNORE INTO `projects` (`pid`, `project_name`, `active`, `active_path`, `inactive_zip_path`, `transitioning`, `type`, `description`, `leader`, `size_on_disk`, `security_level`) VALUES
	('C01', 'Set Sail', 1, '/files/Projects/clientProjects/C01_SetSail', '/files/Projects/clientProjects/archive/C01_SetSail.zip', 0, 'client', 'A simple sample client project', 'client', 320459671, 'standard'),
	('P00', 'Shaolin Monk', 1, '/files/Projects/internal/P00_ShaolinMonk', '/files/Projects/internal/archive/P00_ShaolinMonk.zip', 0, 'internal', 'Simeck\'s first project.', 'admin', 20189575, 'standard'),
	('P01', 'C City', 1, '/files/Projects/internal/P01_C City', '/files/Projects/internal/archive/P01_CCity.zip', 0, 'internal', 'A tragic tale set in a dying world.', 'admin', 1345373, 'standard'),
	('C02', 'Client Project 02', 1, '/files/Projects/clientProjects/C02_Client_Project_02', '/files/Projects/clientProjects/archive/C02_Client_Project_02.zip', 0, 'client', 'derp!', 'client', 1949968, 'standard'),
	('P02', 'test1', 1, '/files/Projects/internal/P02_test1', '/files/Projects/internal/archive/P02_test1.zip', 0, 'internal', 'test1', NULL, 0, 'restricted');

-- Dumping structure for table simeckdb.secondary_roles
CREATE TABLE IF NOT EXISTS `secondary_roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) DEFAULT NULL,
  `display_name` varchar(100) DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.secondary_roles: ~3 rows (approximately)
INSERT IGNORE INTO `secondary_roles` (`id`, `role_name`, `display_name`) VALUES
	(1, 'butters', 'Butters'),
	(2, 'marketing', 'Marketing');

-- Dumping structure for table simeckdb.shortlinks
CREATE TABLE IF NOT EXISTS `shortlinks` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `download_token` varchar(400) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `expiry` datetime NOT NULL,
  `download_count` bigint unsigned NOT NULL DEFAULT (0),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.shortlinks: ~16 rows (approximately)
INSERT IGNORE INTO `shortlinks` (`id`, `download_token`, `expiry`, `download_count`) VALUES
-- Dumping structure for table simeckdb.timeclockshifts
CREATE TABLE IF NOT EXISTS `timeclockshifts` (
  `user` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `shift_id` int unsigned NOT NULL AUTO_INCREMENT,
  `time_in` datetime DEFAULT NULL,
  `time_out` datetime DEFAULT NULL,
  `shift_comments` varchar(1000) DEFAULT '',
  KEY `shift_id` (`shift_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.timeclockshifts: ~16 rows (approximately)
INSERT IGNORE INTO `timeclockshifts` (`user`, `shift_id`, `time_in`, `time_out`, `shift_comments`) VALUES
	('artist', 4, '2026-05-11 19:10:06', '2026-05-13 08:08:00', ''),
	('admin', 2, '2026-05-11 21:10:00', '2026-05-12 08:08:02', ''),
	('admin', 3, '2026-05-11 19:10:06', '2026-05-12 08:08:02', ''),
	('artist', 1, '2026-05-11 19:10:06', '2026-05-12 07:32:00', ''),
	('admin', 5, '2026-05-11 19:10:06', '2026-05-12 13:48:03', ''),
	('admin', 8, '2026-05-12 14:36:21', '2026-05-12 14:44:00', ''),
	('admin', 9, '2026-05-26 13:59:36', '2026-05-26 13:59:39', ''),
	('admin', 10, '2026-05-28 12:30:41', '2026-05-28 00:39:00', 'This one needs help!'),
	('admin', 11, '2026-05-28 12:39:50', '2026-05-28 12:39:56', ''),


-- Dumping structure for table simeckdb.vendordocuments
CREATE TABLE IF NOT EXISTS `vendordocuments` (
  `owner` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `uploadID` int NOT NULL AUTO_INCREMENT,
  `upload_type` varchar(50) NOT NULL DEFAULT '',
  `filepath` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `uploaded_by` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `upload_time` datetime DEFAULT (now()),
  KEY `uploadID` (`uploadID`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table simeckdb.vendordocuments: ~3 rows (approximately)
INSERT IGNORE INTO `vendordocuments` (`owner`, `uploadID`, `upload_type`, `filepath`, `uploaded_by`, `upload_time`) VALUES

-- Dumping structure for table simeckdb.vendors
CREATE TABLE IF NOT EXISTS `vendors` (
  `vendor_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `company_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `vendor_poc_firstname` varchar(200) NOT NULL DEFAULT '',
  `vendor_poc_lastname` varchar(200) NOT NULL DEFAULT '',
  `password` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '$2a$12$kZyA0/Fch25QUavNdPXkQ.m1JAKkjXNLhXFf3Ln3IIMlzqYMTrNl6',
  `project_assignments` varchar(100) NOT NULL DEFAULT '',
  `active` int unsigned NOT NULL DEFAULT (1),
  `point_of_contact` varchar(50) DEFAULT '',
  `theme` varchar(50) DEFAULT 'dark-boo',
  `timezone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'UTC',
  `availability` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '0|0|0|0|0|0|0',
  `phone_country_code` int DEFAULT '1',
  `phone_number` varchar(50) DEFAULT NULL,
  `receive_texts` int unsigned DEFAULT '0',
  `bgvid_visibility` int DEFAULT '0',
  `enjoy_the_view_visibility` int unsigned DEFAULT '1',
  `secondary_role` varchar(100) DEFAULT NULL,
  KEY `vendor_id` (`vendor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simeckdb.vendors: ~1 rows (approximately)
INSERT IGNORE INTO `vendors` (`vendor_id`, `username`, `company_name`, `vendor_poc_firstname`, `vendor_poc_lastname`, `password`, `project_assignments`, `active`, `point_of_contact`, `theme`, `timezone`, `availability`, `phone_country_code`, `phone_number`, `receive_texts`, `bgvid_visibility`, `enjoy_the_view_visibility`, `secondary_role`) VALUES
	(1, 'NiceFunnyGames', 'Nice Funny Games', 'Ivan', 'Unknown', '$2a$12$kZyA0/Fch25QUavNdPXkQ.m1JAKkjXNLhXFf3Ln3IIMlzqYMTrNl6', 'P00', 1, 'admin', 'dark-boo', 'UTC', '0|0|0|0|0|0|0', 1, NULL, 0, 1, 1, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
