-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2026 at 03:19 AM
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
-- Database: `nyame_tumiso_enterprise`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `timestamp` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `username`, `role`, `action`, `description`, `timestamp`) VALUES
(1, 'TEST_USER', 'admin', 'Test Action', 'Testing log system', '2026-03-18 02:32:36'),
(2, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 02:33:17'),
(3, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 02:34:02'),
(4, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 02:34:13'),
(5, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 02:34:39'),
(6, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 02:37:17'),
(7, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 02:37:20'),
(8, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 02:37:52'),
(9, 'Antwi', 'cashier', 'Login', 'Logged into the system', '2026-03-18 02:38:34'),
(10, 'TestStaff', 'cashier', 'Registration', 'New staff account created (Pending Approval)', '2026-03-18 03:03:18'),
(11, 'Antwi', 'cashier', 'Logout', 'Logged out of the system', '2026-03-18 03:03:32'),
(12, 'TestStaff2', 'cashier', 'Registration', 'New staff account created (Pending Approval)', '2026-03-18 03:06:12'),
(13, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 03:07:29'),
(14, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for TestStaff2', '2026-03-18 03:08:01'),
(15, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 03:08:19'),
(16, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 03:09:54'),
(17, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for TestStaff', '2026-03-18 03:10:18'),
(18, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 03:10:40'),
(19, 'TestStaff3', 'cashier', 'Registration', 'New staff account created (Pending Approval)', '2026-03-18 03:12:31'),
(20, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 03:14:43'),
(21, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for TestStaff3', '2026-03-18 03:15:08'),
(22, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 03:15:20'),
(23, 'a', 'cashier', 'Registration', 'New staff account created (Pending Approval)', '2026-03-18 03:21:55'),
(24, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 03:23:49'),
(25, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for a', '2026-03-18 03:24:36'),
(26, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 03:25:01'),
(27, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 03:34:17'),
(28, 'GROUP3', 'admin', 'Sale', 'Completed Sale #47. Items: Drywall Panel (4x8ft) (x1). Total: 19.00 GHS', '2026-03-18 03:50:42'),
(29, 'GROUP3', 'admin', 'User Creation', 'Admin GROUP3 created account for David with role cashier', '2026-03-18 06:31:25'),
(30, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 06:31:56'),
(31, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 06:32:00'),
(32, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 06:32:39'),
(33, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-18 06:33:20'),
(34, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-18 06:33:28'),
(35, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-18 06:45:17'),
(36, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-18 06:45:22'),
(37, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 06:45:26'),
(38, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for a', '2026-03-18 06:45:42'),
(39, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for TestStaff3', '2026-03-18 06:45:49'),
(40, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for TestStaff2', '2026-03-18 06:46:05'),
(41, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Yaw', '2026-03-18 06:46:17'),
(42, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 06:46:32'),
(43, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 06:46:59'),
(44, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Antwi', '2026-03-18 06:50:15'),
(45, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for Yaw', '2026-03-18 06:50:28'),
(46, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Antwi', '2026-03-18 06:50:56'),
(47, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for David', '2026-03-18 06:51:10'),
(48, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for David', '2026-03-18 06:51:13'),
(49, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for David', '2026-03-18 06:53:01'),
(50, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-18 06:53:18'),
(51, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for TestStaff', '2026-03-18 06:53:46'),
(52, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for TestStaff', '2026-03-18 06:53:53'),
(53, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-18 07:02:26'),
(54, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-18 07:02:33'),
(55, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-18 07:02:39'),
(56, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 07:02:43'),
(57, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-18 07:03:02'),
(58, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-18 07:03:31'),
(59, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-18 07:09:58'),
(60, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for TestStaff', '2026-03-18 07:12:10'),
(61, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for TestStaff', '2026-03-18 07:12:24'),
(62, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-18 07:24:53'),
(63, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-18 07:25:02'),
(64, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-18 07:27:01'),
(65, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Ntiamoah', '2026-03-18 07:28:18'),
(66, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Tony', '2026-03-18 07:28:30'),
(67, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 07:28:49'),
(68, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-18 07:28:55'),
(69, 'Monica', 'cashier', 'Sale', 'Completed Sale #48. Items: Chisel (x3). Total: 75.00 GHS', '2026-03-18 07:29:23'),
(70, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-18 07:29:39'),
(71, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 07:29:44'),
(72, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 07:31:56'),
(73, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-18 07:32:26'),
(74, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-18 11:40:11'),
(75, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 11:44:30'),
(76, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 11:45:14'),
(77, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 11:45:44'),
(78, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Tony', '2026-03-18 11:45:54'),
(79, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Tony', '2026-03-18 11:47:33'),
(80, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Antwi', '2026-03-18 11:47:55'),
(81, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Sandra', '2026-03-18 11:48:00'),
(82, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Allan', '2026-03-18 11:48:05'),
(83, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Jessica', '2026-03-18 11:48:10'),
(84, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 11:54:21'),
(85, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-18 11:55:05'),
(86, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-18 11:55:46'),
(87, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-18 11:55:54'),
(88, 'Monica', 'cashier', 'Sale', 'Completed Sale #49. Items: Drywall Panel (4x8ft) (x2). Total: 38.00 GHS', '2026-03-18 11:57:22'),
(89, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 11:59:32'),
(90, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 12:00:34'),
(91, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-18 13:10:54'),
(92, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-18 13:13:27'),
(93, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for TestStaff', '2026-03-18 13:21:01'),
(94, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 18:02:24'),
(95, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 18:02:31'),
(96, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:02:51'),
(97, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:04:10'),
(98, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:04:35'),
(99, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:05:46'),
(100, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:06:41'),
(101, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:07:05'),
(102, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:07:28'),
(103, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:07:48'),
(104, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:08:23'),
(105, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:08:41'),
(106, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:08:53'),
(107, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:09:13'),
(108, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:09:27'),
(109, 'GROUP3', 'admin', 'Sale', 'Completed Sale #50. Items: Tape Measure (small size) (x3). Total: 90.00 GHS', '2026-03-19 18:10:44'),
(110, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:11:24'),
(111, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:11:24'),
(112, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 18:12:11'),
(113, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 18:13:19'),
(114, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 18:13:22'),
(115, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:13:55'),
(116, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:14:01'),
(117, 'GROUP3', 'admin', 'Restore Product', 'Restored product: Padn (ID: 1022)', '2026-03-19 18:14:24'),
(118, 'GROUP3', 'admin', 'Edit Product', 'Updated product details for: Trowel(2 & 3) (ID: 1021)', '2026-03-19 18:19:59'),
(119, 'GROUP3', 'admin', 'Edit Product', 'Updated product details for: Trowel(6 & 7 inches) (ID: 1018)', '2026-03-19 18:20:27'),
(120, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:20:30'),
(121, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 18:35:50'),
(122, 'GROUP3', 'admin', 'Edit Product', 'Updated product details for: POP fiber (pound) (ID: 1022)', '2026-03-19 19:10:51'),
(123, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 19:24:33'),
(124, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-19 19:24:37'),
(125, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-19 19:37:50'),
(126, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-19 19:37:56'),
(127, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 19:38:01'),
(128, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:17:01'),
(129, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:17:08'),
(130, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:17:14'),
(131, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:17:17'),
(132, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:18:04'),
(133, 'GROUP3', 'admin', 'Stock Update', 'Added 9 units to Drywall Panel (4x8ft)', '2026-03-19 20:18:04'),
(134, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:18:04'),
(135, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:18:31'),
(136, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 20:18:37'),
(137, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 21:01:33'),
(138, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 21:59:51'),
(139, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 21:59:54'),
(140, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 22:03:34'),
(141, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 22:04:04'),
(142, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 22:04:18'),
(143, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 22:04:45'),
(144, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 22:04:56'),
(145, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Sandra', '2026-03-19 22:05:14'),
(146, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for TestStaff', '2026-03-19 22:05:25'),
(147, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 22:05:39'),
(148, 'GROUP3', 'admin', 'Sale', 'Completed Sale #51. Items: Chisel (x1). Total: 25.00 GHS', '2026-03-19 22:11:14'),
(149, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 22:13:05'),
(150, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 22:13:09'),
(151, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 22:14:49'),
(152, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 22:14:52'),
(153, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 22:21:05'),
(154, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 22:21:07'),
(155, 'GROUP3', 'admin', 'Archive Product', 'Archived product: Headpan (ID: 1)', '2026-03-19 22:21:27'),
(156, 'GROUP3', 'admin', 'Restore Product', 'Restored product: Headpan (ID: 1)', '2026-03-19 22:21:35'),
(157, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 22:25:57'),
(158, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-19 22:26:03'),
(159, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-19 22:44:12'),
(160, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-19 22:44:36'),
(161, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-19 22:44:41'),
(162, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-19 22:48:36'),
(163, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-19 22:48:40'),
(164, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 22:49:18'),
(165, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 22:55:56'),
(166, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 22:56:06'),
(167, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 23:15:06'),
(168, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 23:15:12'),
(169, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 23:15:17'),
(170, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 23:15:21'),
(171, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 23:18:44'),
(172, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-19 23:18:54'),
(173, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-19 23:18:58'),
(174, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-19 23:20:41'),
(175, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-19 23:20:46'),
(176, 'Monica', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-20 00:29:05'),
(177, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 00:50:04'),
(178, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:11:28'),
(179, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 01:12:00'),
(180, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:12:03'),
(181, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 01:12:05'),
(182, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-20 01:12:09'),
(183, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 01:22:54'),
(184, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-20 01:22:57'),
(185, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 01:22:59'),
(186, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:23:03'),
(187, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:24:35'),
(188, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 01:25:20'),
(189, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:25:22'),
(190, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 01:25:33'),
(191, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:25:35'),
(192, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:35:34'),
(193, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 01:39:36'),
(194, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:39:39'),
(195, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 01:39:41'),
(196, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 01:40:07'),
(197, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Ntiamoah', '2026-03-20 01:41:07'),
(198, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 01:41:25'),
(199, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 01:41:52'),
(200, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 01:41:59'),
(201, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 01:42:20'),
(202, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 01:42:28'),
(203, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 01:42:32'),
(204, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 01:42:38'),
(205, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 02:14:01'),
(206, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 02:14:04'),
(207, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-20 06:31:29'),
(208, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 06:32:41'),
(209, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 06:32:49'),
(210, 'GROUP3', 'admin', 'Edit Supplier', 'Updated supplier details for: A & G vent (ID: 108)', '2026-03-20 07:25:38'),
(211, 'GROUP3', 'admin', 'Edit Supplier', 'Updated supplier details for: )manbapa company Ltd (ID: 107)', '2026-03-20 07:26:52'),
(212, 'GROUP3', 'admin', 'Edit Supplier', 'Updated supplier details for: Yesu Mo Ventures (ID: 106)', '2026-03-20 07:27:45'),
(213, 'GROUP3', 'admin', 'Bulk Archive Supplier', 'Admin GROUP3 performed bulk archive on 1 supplier(s) (IDs: 115)', '2026-03-20 07:40:12'),
(214, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 115', '2026-03-20 07:44:16'),
(215, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 105', '2026-03-20 07:44:35'),
(216, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 104', '2026-03-20 07:45:19'),
(217, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 104', '2026-03-20 07:45:31'),
(218, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 102', '2026-03-20 07:45:43'),
(219, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 101', '2026-03-20 07:45:52'),
(220, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 1', '2026-03-20 07:46:00'),
(221, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 1', '2026-03-20 07:52:27'),
(222, 'GROUP3', 'admin', 'Archive Supplier', 'Admin GROUP3 archived supplier ID: 115', '2026-03-20 07:53:14'),
(223, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 115', '2026-03-20 07:54:12'),
(224, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 115', '2026-03-20 07:57:28'),
(225, 'GROUP3', 'admin', 'Archive Supplier', 'Admin GROUP3 archived supplier ID: 108', '2026-03-20 07:58:17'),
(226, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 108', '2026-03-20 07:58:27'),
(227, 'GROUP3', 'admin', 'Archive Supplier', 'Admin GROUP3 archived supplier ID: 114', '2026-03-20 07:58:34'),
(228, 'GROUP3', 'admin', 'Restore Supplier', 'Admin GROUP3 restored supplier ID: 114', '2026-03-20 07:58:50'),
(229, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 08:35:29'),
(230, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 08:35:35'),
(231, 'GROUP3', 'admin', 'User Creation', 'Admin GROUP3 created account for King with role cashier', '2026-03-20 08:36:13'),
(232, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 08:36:32'),
(233, 'King', 'cashier', 'Login', 'Logged into the system', '2026-03-20 08:36:41'),
(234, 'King', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 08:37:02'),
(235, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 08:37:09'),
(236, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 08:39:15'),
(237, 'GROUP3', 'admin', 'Sale', 'Completed Sale #52. Items: Cement (x1). Total: 70.00 GHS', '2026-03-20 08:39:53'),
(238, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 08:47:03'),
(239, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 09:13:23'),
(240, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 09:13:54'),
(241, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 09:13:58'),
(242, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Antwi', '2026-03-20 09:14:26'),
(243, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Jessica', '2026-03-20 09:18:02'),
(244, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Antwi', '2026-03-20 09:18:16'),
(245, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for King', '2026-03-20 09:21:45'),
(246, 'GROUP3', 'admin', 'User Approval', 'Admin GROUP3 approved account for Antwi', '2026-03-20 09:21:58'),
(247, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 09:22:45'),
(248, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 09:24:42'),
(249, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 09:24:47'),
(250, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 09:25:15'),
(251, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 09:25:18'),
(252, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 09:31:33'),
(253, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 17:18:39'),
(254, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 17:18:50'),
(255, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 17:20:12'),
(256, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 17:20:24'),
(257, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-20 17:20:44'),
(258, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-20 17:20:48'),
(259, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 18:37:32'),
(260, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-20 18:37:35'),
(261, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-20 18:37:53'),
(262, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-20 18:37:58'),
(263, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 18:45:54'),
(264, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 18:46:26'),
(265, 'GROUP3', 'admin', 'Sale', 'Completed Sale #53. Items: Blanket (x1). Total: 100.00 GHS', '2026-03-20 18:47:19'),
(266, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-20 18:47:44'),
(267, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-20 18:48:52'),
(268, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-22 09:59:22'),
(269, 'GROUP3', 'admin', 'Sale', 'Completed Sale #54. Items: Tape Measure (small size) (x1). Total: 30.00 GHS', '2026-03-22 10:00:59'),
(270, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 10:05:53'),
(271, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 10:06:03'),
(272, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-22 10:07:39'),
(273, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 10:07:41'),
(274, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 10:09:28'),
(275, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 10:33:47'),
(276, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-22 10:34:44'),
(277, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 11:19:28'),
(278, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-22 11:19:39'),
(279, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-22 11:20:20'),
(280, 'GROUP3', 'admin', 'Stock Update', 'Added 6 units to motar', '2026-03-22 11:20:20'),
(281, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-22 11:20:20'),
(282, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-22 11:21:02'),
(283, 'GROUP3', 'admin', 'Stock Update', 'Added 12 units to toma', '2026-03-22 11:21:02'),
(284, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-22 11:21:02'),
(285, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-22 11:43:44'),
(286, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-23 09:43:14'),
(287, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-23 09:43:17'),
(288, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-23 09:53:37'),
(289, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-23 09:53:47'),
(290, 'Antwi', 'cashier', 'Login', 'Logged into the system', '2026-03-23 09:53:57'),
(291, 'Antwi', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-23 09:59:46'),
(292, 'Antwi', 'cashier', 'Sale', 'Completed Sale #55. Items: Blanket (x1). Total: 100.00 GHS', '2026-03-23 10:00:02'),
(293, 'Antwi', 'cashier', 'View Page', 'Viewed Sales History', '2026-03-23 10:01:19'),
(294, 'Antwi', 'cashier', 'Logout', 'Logged out of the system', '2026-03-23 10:01:28'),
(295, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-23 10:01:31'),
(296, 'GROUP3', 'admin', 'User Deletion', 'Admin GROUP3 deleted account for TestStaff', '2026-03-23 10:02:55'),
(297, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-23 10:04:06'),
(298, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-23 15:03:02'),
(299, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-23 15:03:13'),
(300, 'Antwi', 'cashier', 'Login', 'Logged into the system', '2026-03-23 17:32:56'),
(301, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-23 17:39:36'),
(302, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-23 17:52:30'),
(303, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-23 17:52:44'),
(304, 'admin', 'admin', 'Sale', 'Completed Sale #56. Items: Concret Mix(50kg) (x1). Total: 12.50 GHS', '2026-03-23 23:29:42'),
(305, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-24 11:10:40'),
(306, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-24 11:11:11'),
(307, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-24 11:13:02'),
(308, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:14:51'),
(309, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:15:00'),
(310, 'GROUP3', 'admin', 'Sale', 'Completed Sale #57. Items: Cement (x5). Total: 350.00 GHS', '2026-03-24 11:15:35'),
(311, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:18:51'),
(312, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:19:16'),
(313, 'GROUP3', 'admin', 'Stock Update', 'Added 12 units to Cement', '2026-03-24 11:19:16'),
(314, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:19:16'),
(315, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:21:44'),
(316, 'GROUP3', 'admin', 'User Suspension', 'Admin GROUP3 suspended account for Antwi', '2026-03-24 11:23:35'),
(317, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-24 11:25:22'),
(318, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-24 11:29:34'),
(319, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:31:21'),
(320, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:32:30'),
(321, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:47:34'),
(322, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-24 11:51:33'),
(323, 'GROUP3', 'admin', 'Sale', 'Completed Sale #58. Items: Chisel (x4). Total: 100.00 GHS', '2026-03-24 11:54:20'),
(324, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:55:05'),
(325, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 11:56:52'),
(326, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 12:07:17'),
(327, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 12:07:30'),
(328, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 12:13:54'),
(329, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 12:13:57'),
(330, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 12:14:00'),
(331, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 12:14:06'),
(332, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 14:29:23'),
(333, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 14:29:36'),
(334, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 14:29:40'),
(335, 'GROUP3', 'admin', 'Sale', 'Completed Sale #59. Items: Drywall Panel (4x8ft) (x3), Cement (x2). Total: 197.00 GHS', '2026-03-24 14:37:21'),
(336, 'GROUP3', 'admin', 'Sale', 'Completed Sale #60. Items: Drywall Panel (4x8ft) (x2). Total: 38.00 GHS', '2026-03-24 14:37:46'),
(337, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-24 14:45:09'),
(338, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 09:40:39'),
(339, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 09:42:34'),
(340, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 09:43:07'),
(341, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 09:43:23'),
(342, 'GROUP3', 'admin', 'Sale', 'Completed Sale #61. Items: Trowel(6 & 7 inches) (x2). Total: 40.00 GHS', '2026-03-25 09:46:34'),
(343, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 09:48:00'),
(344, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 09:49:30'),
(345, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 09:49:43'),
(346, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 09:50:26'),
(347, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 09:50:45'),
(348, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 09:51:37'),
(349, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 09:51:44'),
(350, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 09:52:28'),
(351, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:01:14'),
(352, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:01:37'),
(353, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:01:53'),
(354, 'GROUP3', 'admin', 'Archive Supplier', 'Admin GROUP3 archived supplier ID: 115', '2026-03-25 10:02:26'),
(355, 'GROUP3', 'admin', 'Archive Supplier', 'Admin GROUP3 archived supplier ID: 115', '2026-03-25 10:02:37'),
(356, 'GROUP3', 'admin', 'Archive Supplier', 'Admin GROUP3 archived supplier ID: 115', '2026-03-25 10:03:06'),
(357, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:04:29'),
(358, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:10:09'),
(359, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:10:33'),
(360, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:15:39'),
(361, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:15:53'),
(362, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:16:48'),
(363, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:17:20'),
(364, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:20:53'),
(365, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:21:05'),
(366, 'GROUP3', 'admin', 'Stock Update', 'Added 5 units to Cement', '2026-03-25 10:21:05'),
(367, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:21:05'),
(368, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:21:31'),
(369, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:23:46'),
(370, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:27:59'),
(371, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:28:13'),
(372, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:29:53'),
(373, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:30:33'),
(374, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:30:46'),
(375, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:31:05'),
(376, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-25 10:36:04'),
(377, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:36:14'),
(378, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:36:46'),
(379, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:36:55'),
(380, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:37:20'),
(381, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:40:52'),
(382, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:42:05'),
(383, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:42:16'),
(384, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:44:01'),
(385, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-25 10:44:06'),
(386, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:44:28'),
(387, 'GROUP3', 'admin', 'View Page', 'Viewed Sales History', '2026-03-25 10:44:45'),
(388, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:44:50'),
(389, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:45:23'),
(390, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-25 10:45:56'),
(391, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:46:00'),
(392, 'Monica', 'cashier', 'Logout', 'Logged out of the system', '2026-03-25 10:47:11'),
(393, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:47:15'),
(394, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:50:19'),
(395, 'Zibo', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:50:33'),
(396, 'Zibo', 'cashier', 'Logout', 'Logged out of the system', '2026-03-25 10:51:09'),
(397, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:51:13'),
(398, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:52:42'),
(399, 'Zibo', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:52:47'),
(400, 'Zibo', 'cashier', 'Logout', 'Logged out of the system', '2026-03-25 10:52:58'),
(401, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 10:53:03'),
(402, 'GROUP3', 'admin', 'Logout', 'Logged out of the system', '2026-03-25 10:53:44'),
(403, 'Zibo', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:53:51'),
(404, 'Zibo', 'cashier', 'Logout', 'Logged out of the system', '2026-03-25 10:54:02'),
(405, 'Monica', 'cashier', 'Login', 'Logged into the system', '2026-03-25 10:54:06'),
(406, 'GROUP3', 'admin', 'Login', 'Logged into the system', '2026-03-25 12:36:01'),
(407, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-26 01:58:21'),
(408, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-26 02:01:25'),
(409, 'GROUP3', 'admin', 'View Page', 'Viewed Stock Management', '2026-03-26 02:09:44');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `product_stock` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `product_price`, `supplier_id`, `is_deleted`, `product_stock`, `created_at`, `is_active`) VALUES
(1000, 'Headpan', 35.00, 103, 0, 12, '2026-03-13 14:39:55', 1),
(1001, 'Concret Mix(50kg)', 12.00, 101, 0, 23, '2026-03-13 14:39:55', 1),
(1002, 'Plywood sheet(1/2\")', 35.00, 101, 1, 33, '2026-03-13 14:39:55', 1),
(1003, 'Woodend Beams(2x4x8ft)', 15.50, 115, 1, 37, '2026-03-13 14:39:55', 1),
(1004, 'Drywall Panel (4x8ft)', 22.00, 115, 1, 0, '2026-03-13 14:39:55', 1),
(1005, 'Insulation Roll (R-13)', 45.00, 103, 0, 53, '2026-03-13 14:39:55', 1),
(1006, 'Rebar(1/2x20ft)', 8.50, 103, 0, 5, '2026-03-13 14:39:55', 1),
(1007, 'Cement(50kg)', 100.00, 104, 1, 32, '2026-03-13 14:39:55', 1),
(1008, 'Blanket', 100.00, 107, 0, 22, '2026-03-13 14:39:55', 1),
(1009, 'PVC Pipes(2\"x10ft)', 14.50, 105, 0, 49, '2026-03-13 14:39:55', 1),
(1010, 'Electrical wiring(50ft)', 32.50, 105, 0, 10, '2026-03-13 14:39:55', 1),
(1011, 'Bricks(standard red)', 1.00, 101, 1, 0, '2026-03-13 14:39:55', 1),
(1012, 'Iron rods ton(14mm,16mm)', 7000.00, 115, 1, 0, '2026-03-13 14:39:55', 1),
(1013, 'Shovel(metal & wood)', 80.00, 103, 0, 5, '2026-03-13 14:39:55', 1),
(1014, 'Chisel', 25.00, 104, 1, 6, '2026-03-13 14:39:55', 1),
(1015, 'Steel plates(3mm)', 180.00, 105, 0, 4, '2026-03-13 14:39:55', 1),
(1016, 'Windows Frames(standard)', 95.00, 101, 1, 0, '2026-03-13 14:39:55', 1),
(1017, 'Floor Tiles(per box)', 40.00, 115, 1, 0, '2026-03-13 14:39:55', 1),
(1018, 'Trowel(6 & 7 inches)', 20.00, 103, 0, 2, '2026-03-13 14:39:55', 1),
(1019, 'Paints(big size)', 200.00, 104, 1, 0, '2026-03-13 14:39:55', 1),
(1020, 'Roofing Nails(full box)', 500.00, 105, 0, 10, '2026-03-13 14:39:55', 1),
(1021, 'Trowel(2 & 3)', 10.00, 103, 0, 49, '2026-03-13 14:39:55', 1),
(1022, 'POP fiber (pound)', 25.00, 105, 0, 0, '2026-03-13 14:39:55', 1),
(1023, 'motar', 12.00, 0, 0, 6, '2026-03-13 14:39:55', 1),
(1024, 'Hammer', 40.00, 115, 0, 22, '2026-03-13 14:39:55', 1),
(1025, 'BLOG', 100.00, 100, 0, 18, '2026-03-13 14:39:55', 1),
(1026, 'Paint Big', 170.00, 113, 0, 17, '2026-03-13 14:39:55', 1),
(1027, 'iron rods 14mm', 100.00, 114, 0, 10, '2026-03-13 14:39:55', 1),
(1028, 'toma', 12.00, 106, 0, 12, '2026-03-13 14:39:55', 1),
(1029, 'Chisel', 25.00, 115, 0, 21, '2026-03-13 14:39:55', 1),
(1030, 'Woodend Beams(2x4x8ft)', 60.00, 103, 0, 10, '2026-03-13 14:39:55', 1),
(1031, 'POP Cement', 85.00, 114, 0, 20, '2026-03-13 14:39:55', 1),
(1032, 'Wall Tiles', 120.00, 107, 0, 8, '2026-03-13 14:39:55', 1),
(1033, 'Drywall Panel (4x8ft)', 19.00, 112, 0, 6, '2026-03-13 14:39:55', 1),
(1034, 'Blanket', 80.00, 101, 1, 16, '2026-03-13 14:39:55', 0),
(1035, 'Cutlass', 40.00, 115, 0, 25, '2026-03-13 14:39:55', 1),
(1036, 'Woodend Beams(2x4x8ft)', 60.00, 105, 1, 10, '2026-03-13 14:39:55', 0),
(1037, 'Tape Measure (small size)', 30.00, 115, 0, 17, '2026-03-16 15:27:10', 1),
(1038, 'Blanket', 80.00, 101, 1, 24, '2026-03-17 03:16:27', 0),
(1039, 'Padlock', 10.00, 115, 0, 10, '2026-03-17 11:31:31', 1),
(1040, 'Cement', 70.00, 111, 0, 15, '2026-03-17 12:24:24', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `sales_date` date DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `sale_date` datetime NOT NULL DEFAULT current_timestamp(),
  `seller` varchar(100) NOT NULL DEFAULT 'Unknown Seller',
  `customer_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sales_id`, `product_id`, `quantity`, `price`, `total`, `sales_date`, `product_name`, `sale_date`, `seller`, `customer_name`) VALUES
(1, 1, 1, 12.00, 12.00, '2026-03-11', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(2, NULL, NULL, NULL, 12.00, '2026-03-11', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(3, NULL, NULL, NULL, 12.00, '2026-03-11', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(4, NULL, NULL, NULL, 24.50, '2026-03-11', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(5, NULL, NULL, NULL, 24.50, '2026-03-11', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(6, NULL, NULL, NULL, 12.50, '2026-03-11', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(7, NULL, NULL, NULL, 307.50, '2026-03-13', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(8, NULL, NULL, NULL, 100.00, '2026-03-13', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(9, NULL, NULL, NULL, 100.00, '2026-03-13', NULL, '2026-03-12 20:15:58', 'Unknown Seller', NULL),
(21, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 05:31:55', 'Unknown Seller', NULL),
(22, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 05:41:19', 'Unknown Seller', NULL),
(23, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 05:57:49', 'Unknown Seller', NULL),
(24, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 05:58:34', 'Unknown Seller', NULL),
(25, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 06:18:56', 'Unknown Seller', NULL),
(26, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 06:45:12', 'Unknown Seller', NULL),
(27, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 06:53:12', 'Unknown Seller', NULL),
(28, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 06:53:39', 'Unknown Seller', NULL),
(29, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 06:58:06', 'Unknown Seller', NULL),
(30, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 00:00:00', 'Unknown Seller', NULL),
(32, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 08:49:59', 'Kingsley', NULL),
(33, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 09:18:31', 'kingsley', 'Zibo'),
(34, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 09:52:07', 'Antwi', 'Walk-in Customer'),
(35, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 10:26:43', 'Antwi', 'Felix'),
(36, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 17:47:22', 'king', 'clement'),
(37, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:38:07', 'Unknown Seller', 'Walk-in Customer'),
(38, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-15 00:53:07', 'Yaw', 'Mr. Donkor'),
(39, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-16 11:32:03', 'kingsley', 'kojo'),
(40, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-16 15:30:57', 'kingsley', 'Allan'),
(41, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-17 03:49:46', 'kingsley', 'zibo'),
(42, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-17 03:58:26', 'kingsley', 'sister Ama'),
(43, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-17 11:38:15', 'kingsley', 'Monica'),
(44, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-18 01:16:23', 'Monica', 'Walk-in Customer'),
(45, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-18 01:45:35', 'Monica', 'Mr. Emma'),
(46, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-18 01:52:58', 'GROUP3', 'Walk-in Customer'),
(47, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-18 03:50:41', 'GROUP3', 'Walk-in Customer'),
(48, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-18 07:29:23', 'Monica', 'Samuel'),
(49, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-18 11:57:22', 'Monica', 'Walk-in Customer'),
(50, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-19 18:10:44', 'GROUP3', 'Mr. Boakye'),
(51, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-19 22:11:14', 'GROUP3', 'Mr Antwi'),
(52, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-20 08:39:53', 'GROUP3', 'Thomas Musah'),
(53, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-20 18:47:19', 'GROUP3', 'Mrs. Nyarko'),
(54, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-22 10:00:59', 'GROUP3', 'Anthony Yeboah'),
(55, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-23 10:00:02', 'Antwi', 'Walk-in Customer'),
(56, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-23 23:29:42', 'admin', 'Walk-in Customer'),
(57, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 11:15:35', 'GROUP3', 'YAW'),
(58, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 11:54:20', 'GROUP3', 'Walk-in Customer'),
(59, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 14:37:21', 'GROUP3', 'mr Antwi'),
(60, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 14:37:46', 'GROUP3', 'john'),
(61, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-25 09:46:34', 'GROUP3', 'Walk-in Customer');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `item_id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`item_id`, `sale_id`, `product_id`, `quantity`, `price`, `total`) VALUES
(1, 2, 1000, 1, 12.00, 12.00),
(2, 3, 1000, 1, 12.00, 12.00),
(3, 4, 1000, 1, 12.00, 12.00),
(4, 4, 1001, 1, 12.50, 12.50),
(5, 5, 1000, 1, 12.00, 12.00),
(6, 5, 1001, 1, 12.50, 12.50),
(7, 6, 1001, 1, 12.50, 12.50),
(8, 7, 1001, 3, 12.50, 37.50),
(9, 7, 1027, 1, 100.00, 100.00),
(10, 7, 1026, 1, 170.00, 170.00),
(11, 8, 1027, 1, 100.00, 100.00),
(12, 9, 1027, 1, 100.00, 100.00),
(13, 21, 1000, 1, 12.00, 12.00),
(14, 22, 1027, 1, 100.00, 100.00),
(15, 22, 1000, 1, 12.00, 12.00),
(16, 22, 1001, 1, 12.50, 12.50),
(17, 23, 1029, 1, 25.00, 25.00),
(18, 24, 1029, 1, 25.00, 25.00),
(19, 25, 1029, 2, 25.00, 50.00),
(20, 25, 1025, 2, 100.00, 200.00),
(21, 25, 1001, 1, 12.50, 12.50),
(22, 25, 1026, 1, 170.00, 170.00),
(23, 26, 1010, 1, 32.50, 32.50),
(24, 26, 1030, 1, 15.50, 15.50),
(25, 27, 1010, 1, 32.50, 32.50),
(26, 28, 1001, 1, 12.50, 12.50),
(27, 29, 1030, 1, 15.50, 15.50),
(28, 32, 1000, 1, 12.00, 12.00),
(29, 32, 1010, 1, 32.50, 32.50),
(30, 33, 1030, 1, 15.50, 15.50),
(31, 33, 1010, 1, 32.50, 32.50),
(32, 34, 1001, 1, 12.50, 12.50),
(33, 34, 1021, 5, 12.00, 60.00),
(34, 35, 1010, 1, 32.50, 32.50),
(35, 36, 1000, 2, 35.00, 70.00),
(36, 36, 1021, 1, 12.00, 12.00),
(37, 37, 1000, 1, 35.00, 35.00),
(38, 38, 1032, 1, 120.00, 120.00),
(39, 39, 1021, 1, 12.00, 12.00),
(40, 39, 1030, 1, 60.00, 60.00),
(41, 40, 1037, 3, 30.00, 90.00),
(42, 41, 1030, 2, 60.00, 120.00),
(43, 42, 1008, 3, 80.00, 240.00),
(44, 43, 1039, 2, 10.00, 20.00),
(45, 44, 1000, 1, 35.00, 35.00),
(46, 45, 1000, 1, 35.00, 35.00),
(47, 46, 1040, 1, 2.00, 2.00),
(48, 47, 1033, 1, 19.00, 19.00),
(49, 48, 1029, 3, 25.00, 75.00),
(50, 49, 1033, 2, 19.00, 38.00),
(51, 50, 1037, 3, 30.00, 90.00),
(52, 51, 1029, 1, 25.00, 25.00),
(53, 52, 1040, 1, 70.00, 70.00),
(54, 53, 1008, 1, 100.00, 100.00),
(55, 54, 1037, 1, 30.00, 30.00),
(56, 55, 1008, 1, 100.00, 100.00),
(57, 56, 1001, 1, 12.50, 12.50),
(58, 57, 1040, 5, 70.00, 350.00),
(59, 58, 1029, 4, 25.00, 100.00),
(60, 59, 1033, 3, 19.00, 57.00),
(61, 59, 1040, 2, 70.00, 140.00),
(62, 60, 1033, 2, 19.00, 38.00),
(63, 61, 1018, 2, 20.00, 40.00);

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock`
--

INSERT INTO `stock` (`id`, `product_id`, `quantity`, `date_added`) VALUES
(1, 1037, 1, '2026-03-16 16:18:30');

-- --------------------------------------------------------

--
-- Table structure for table `stock_entry`
--

CREATE TABLE `stock_entry` (
  `stock_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `old_stock` int(11) DEFAULT NULL,
  `quantity_added` int(11) NOT NULL,
  `new_stock` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_entry`
--

INSERT INTO `stock_entry` (`stock_id`, `product_id`, `old_stock`, `quantity_added`, `new_stock`, `total_amount`, `date_added`, `notes`) VALUES
(1, 1025, 0, 10, 10, 1000.00, '2026-03-03 21:01:30', 'Stock Balanced'),
(2, 1025, 10, 5, 15, 500.00, '2026-03-03 21:14:25', 'Stock Balanced'),
(3, 1026, 0, 8, 8, 1360.00, '2026-03-03 21:26:34', 'Stock Balanced'),
(4, 1027, 0, 10, 10, 1000.00, '2026-03-05 03:18:06', 'Stock Balanced'),
(5, 1000, 0, 12, 12, 144.00, '2026-03-10 20:40:38', 'Stock Balanced'),
(6, 1001, 0, 12, 12, 150.00, '2026-03-11 21:55:57', 'Stock Balanced'),
(7, 1002, 0, 13, 13, 455.00, '2026-03-11 21:56:03', 'Stock Balanced'),
(8, 1010, 0, 10, 10, 325.00, '2026-03-13 01:50:11', 'Stock Balanced'),
(9, 1029, 0, 10, 10, 250.00, '2026-03-13 04:55:49', 'Stock Balanced'),
(10, 1030, 0, 40, 40, 620.00, '2026-03-13 05:23:24', 'Stock Balanced'),
(11, 1002, 13, 20, 33, 700.00, '2026-03-13 06:47:50', 'Stock Balanced'),
(12, 1029, 0, 2, 2, 50.00, '2026-03-13 08:17:51', 'Stock Balanced'),
(13, 1031, 0, 20, 20, 1700.00, '2026-03-13 09:27:44', 'Stock Balanced'),
(14, 1021, 0, 50, 50, 600.00, '2026-03-13 09:29:35', 'Stock Balanced'),
(15, 1020, 0, 10, 10, 5000.00, '2026-03-13 10:04:53', 'Stock Balanced'),
(16, 1008, 0, 10, 10, 1000.00, '2026-03-13 10:08:59', 'Stock Balanced'),
(17, 1032, 0, 8, 8, 800.00, '2026-03-13 13:40:52', 'Stock Balanced'),
(18, 1005, 0, 50, 50, 2250.00, '2026-03-13 13:48:59', 'Stock Balanced'),
(19, 1030, 0, 9, 9, 540.00, '2026-03-13 13:50:48', 'Stock Balanced'),
(20, 1000, 12, 10, 22, 350.00, '2026-03-13 15:16:28', 'Stock Balanced'),
(21, 1007, 0, 32, 32, 3200.00, '2026-03-13 15:35:06', 'Stock Balanced'),
(22, 1001, 12, 15, 27, 187.50, '2026-03-13 15:46:51', 'Stock Balanced'),
(23, 1009, 0, 10, 10, 145.00, '2026-03-15 14:48:11', 'Stock Balanced'),
(24, 1035, 0, 10, 10, 400.00, '2026-03-15 15:21:46', 'Stock Balanced'),
(25, 1035, 10, 10, 20, 400.00, '2026-03-15 15:22:48', 'Stock Balanced'),
(26, 1024, 0, 10, 10, 400.00, '2026-03-15 16:30:55', 'Stock Balanced'),
(27, 1024, 10, 6, 16, 240.00, '2026-03-16 11:45:57', 'Stock Balanced'),
(28, 1024, 16, 3, 19, 120.00, '2026-03-16 12:52:32', 'Stock Balanced'),
(29, 1009, 10, 4, 14, 58.00, '2026-03-16 12:53:51', 'Stock Balanced'),
(30, 1029, 2, 9, 11, 225.00, '2026-03-16 12:54:34', 'Stock Balanced'),
(31, 1029, 11, 9, 20, 225.00, '2026-03-16 12:55:43', 'Stock Balanced'),
(32, 1029, 20, 9, 29, 225.00, '2026-03-16 12:55:49', 'Stock Balanced'),
(33, 1009, 14, 7, 21, 101.50, '2026-03-16 12:57:06', 'Stock Balanced'),
(34, 1009, 21, 7, 28, 101.50, '2026-03-16 12:59:59', 'Stock Balanced'),
(35, 1009, 28, 7, 35, 101.50, '2026-03-16 13:00:06', 'Stock Balanced'),
(36, 1009, 35, 7, 42, 101.50, '2026-03-16 13:00:23', 'Stock Balanced'),
(37, 1009, 42, 7, 49, 101.50, '2026-03-16 13:13:22', 'Stock Balanced'),
(38, 1025, 13, 4, 17, 400.00, '2026-03-16 13:39:43', 'Stock Balanced'),
(39, 1025, 17, 1, 18, 100.00, '2026-03-16 13:41:31', 'Stock Balanced'),
(40, 1024, 19, 3, 22, 120.00, '2026-03-16 13:58:39', 'Stock Balanced'),
(41, 1033, 0, 1, 1, 19.00, '2026-03-16 14:07:45', 'Stock Balanced'),
(42, 1033, 1, 1, 2, 19.00, '2026-03-16 14:08:28', 'Stock Balanced'),
(43, 1033, 2, 1, 3, 19.00, '2026-03-16 14:10:26', 'Stock Balanced'),
(44, 1033, 3, 1, 4, 19.00, '2026-03-16 14:10:54', 'Stock Balanced'),
(45, 1033, 4, 1, 5, 19.00, '2026-03-16 14:11:32', 'Stock Balanced'),
(46, 1037, 0, 20, 20, 600.00, '2026-03-16 15:29:36', 'Stock Balanced'),
(47, 1037, 17, 1, 18, 30.00, '2026-03-16 15:50:28', 'Stock Balanced'),
(48, 1037, 18, 1, 19, 30.00, '2026-03-16 15:52:49', 'Stock Balanced'),
(49, 1037, 19, 1, 20, 30.00, '2026-03-16 15:53:19', 'Stock Balanced'),
(50, 1037, 20, 1, 21, 30.00, '2026-03-16 15:57:17', 'Stock Balanced'),
(51, 1021, 43, 1, 44, 12.00, '2026-03-16 16:43:47', 'Stock Balanced'),
(52, 1021, 44, 1, 45, 12.00, '2026-03-16 16:43:48', 'Stock Balanced'),
(53, 1021, 45, 1, 46, 12.00, '2026-03-16 16:43:49', 'Stock Balanced'),
(54, 1021, 46, 1, 47, 12.00, '2026-03-16 16:43:50', 'Stock Balanced'),
(55, 1021, 47, 1, 48, 12.00, '2026-03-16 16:43:50', 'Stock Balanced'),
(56, 1021, 48, 1, 49, 12.00, '2026-03-16 16:44:06', 'Stock Balanced'),
(57, 1005, 50, 1, 51, 45.00, '2026-03-16 16:45:15', 'Stock Balanced'),
(58, 1005, 51, 1, 52, 45.00, '2026-03-16 16:45:15', 'Stock Balanced'),
(59, 1005, 52, 1, 53, 45.00, '2026-03-16 16:45:16', 'Stock Balanced'),
(60, 1001, 17, 2, 19, 25.00, '2026-03-16 16:47:18', 'Stock Balanced'),
(61, 1006, 0, 1, 1, 8.50, '2026-03-16 16:49:31', 'Stock Balanced'),
(62, 1001, 19, 2, 21, 25.00, '2026-03-16 21:30:25', 'Stock Balanced'),
(63, 1001, 21, 2, 23, 25.00, '2026-03-16 21:43:47', 'Stock Balanced'),
(64, 1000, 10, 5, 15, 50.00, '2026-03-17 00:49:22', 'Stock Balanced'),
(65, 1006, 1, 2, 3, 17.00, '2026-03-17 01:16:55', 'Stock Balanced'),
(66, 1001, 23, 1, 24, 12.50, '2026-03-17 01:17:31', 'Stock Balanced'),
(67, 1015, 0, 2, 2, 360.00, '2026-03-17 01:17:55', 'Stock Balanced'),
(68, 1015, 2, 2, 4, 360.00, '2026-03-17 01:18:10', 'Stock Balanced'),
(69, 1006, 3, 2, 5, 17.00, '2026-03-17 01:23:13', 'Stock Balanced'),
(70, 1035, 20, 5, 25, 200.00, '2026-03-17 01:23:43', 'Stock Balanced'),
(71, 1026, 6, 9, 15, 1530.00, '2026-03-17 01:24:03', 'Stock Balanced'),
(72, 1026, 15, 2, 17, 340.00, '2026-03-17 01:36:08', 'Stock Balanced'),
(73, 1008, 0, 6, 6, 480.00, '2026-03-17 02:46:25', 'Stock Balanced'),
(74, 1008, 10, 1, 11, 100.00, '2026-03-17 03:15:46', 'Stock Balanced'),
(75, 1030, 9, -1, 8, -60.00, '2026-03-17 03:31:26', 'Stock Balanced'),
(76, 1008, 11, 16, 27, 1280.00, '2026-03-17 03:31:26', 'Stock Balanced'),
(77, 1030, 8, 2, 10, 120.00, '2026-03-17 03:48:04', ''),
(78, 1008, 27, -3, 24, 240.00, '2026-03-17 03:58:26', 'Sale (Receipt ID: 42)'),
(79, 1039, 0, 12, 12, 120.00, '2026-03-17 11:34:34', ''),
(80, 1039, 12, -2, 10, 20.00, '2026-03-17 11:38:15', 'Sale (Receipt ID: 43)'),
(81, 1013, 0, 5, 5, 400.00, '2026-03-17 11:54:21', ''),
(82, 1018, 0, 4, 4, 160.00, '2026-03-17 11:55:12', 'low stock'),
(83, 1040, 0, 7, 7, 14.00, '2026-03-17 22:47:38', 'low at stock'),
(84, 1000, 12, 2, 14, 70.00, '2026-03-17 23:48:33', ''),
(85, 1000, 14, -1, 13, 35.00, '2026-03-18 01:16:23', 'Sale (Receipt ID: 44)'),
(86, 1000, 13, -1, 12, 35.00, '2026-03-18 01:45:35', 'Sale (Receipt ID: 45)'),
(87, 1040, 7, -1, 6, 2.00, '2026-03-18 01:52:58', 'Sale (Receipt ID: 46)'),
(88, 1033, 5, -1, 4, 19.00, '2026-03-18 03:50:42', 'Sale (Receipt ID: 47)'),
(89, 1029, 29, -3, 26, 75.00, '2026-03-18 07:29:23', 'Sale (Receipt ID: 48)'),
(90, 1033, 4, -2, 2, 38.00, '2026-03-18 11:57:22', 'Sale (Receipt ID: 49)'),
(91, 1037, 21, -3, 18, 90.00, '2026-03-19 18:10:44', 'Sale (Receipt ID: 50)'),
(92, 1033, 2, 9, 11, 171.00, '2026-03-19 20:18:04', 'low at stock'),
(93, 1029, 26, -1, 25, 25.00, '2026-03-19 22:11:14', 'Sale (Receipt ID: 51)'),
(94, 1040, 6, -1, 5, 70.00, '2026-03-20 08:39:53', 'Sale (Receipt ID: 52)'),
(95, 1008, 24, -1, 23, 100.00, '2026-03-20 18:47:19', 'Sale (Receipt ID: 53)'),
(96, 1037, 18, -1, 17, 30.00, '2026-03-22 10:00:59', 'Sale (Receipt ID: 54)'),
(97, 1023, 0, 6, 6, 72.00, '2026-03-22 11:20:20', 'new stock'),
(98, 1028, 0, 12, 12, 144.00, '2026-03-22 11:21:02', ''),
(99, 1008, 23, -1, 22, 100.00, '2026-03-23 10:00:02', 'Sale (Receipt ID: 55)'),
(100, 1001, 24, -1, 23, 12.50, '2026-03-23 23:29:42', 'Sale (Receipt ID: 56)'),
(101, 1040, 5, -5, 0, 350.00, '2026-03-24 11:15:35', 'Sale (Receipt ID: 57)'),
(102, 1040, 0, 12, 12, 840.00, '2026-03-24 11:19:16', 'low stock'),
(103, 1029, 25, -4, 21, 100.00, '2026-03-24 11:54:20', 'Sale (Receipt ID: 58)'),
(104, 1033, 11, -3, 8, 57.00, '2026-03-24 14:37:21', 'Sale (Receipt ID: 59)'),
(105, 1040, 12, -2, 10, 140.00, '2026-03-24 14:37:21', 'Sale (Receipt ID: 59)'),
(106, 1033, 8, -2, 6, 38.00, '2026-03-24 14:37:46', 'Sale (Receipt ID: 60)'),
(107, 1018, 4, -2, 2, 40.00, '2026-03-25 09:46:34', 'Sale (Receipt ID: 61)'),
(108, 1040, 10, 5, 15, 350.00, '2026-03-25 10:21:05', '');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `supplier_contact` varchar(200) DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `supplier_name`, `supplier_contact`, `is_deleted`, `created_at`) VALUES
(100, 'Kingsley', '02020202', 0, '2026-03-13 14:39:55'),
(101, 'Global Gadgets Incorporation', 'contact@globalgadgets.com', 0, '2026-03-13 14:39:55'),
(103, 'Best Buy Supplies', 'support@bestbuysupplies.com', 0, '2026-03-13 14:39:55'),
(104, 'Electronics Emporium', 'sales@electronicsemp.com', 0, '2026-03-13 14:39:55'),
(105, 'Hardware Haven', 'contact@hardwarehaven.com', 0, '2026-03-13 14:39:55'),
(106, 'Yesu Mo Ventures', '0244588994', 0, '2026-03-13 14:39:55'),
(107, ')manbapa company Ltd', '0243322886', 0, '2026-03-13 14:39:55'),
(108, 'A & G vent', '0566774433', 0, '2026-03-13 14:39:55'),
(109, 'Enoba Vent', '0553229988', 0, '2026-03-13 14:39:55'),
(110, 'Aglov Ent', '0245773388', 0, '2026-03-13 14:39:55'),
(111, 'Q%P company Ltd', '0245332299', 0, '2026-03-13 14:39:55'),
(112, 'Boadu Ventures', '0245773388', 0, '2026-03-13 14:39:55'),
(113, 'Capture Vent...', '0245778994', 0, '2026-03-13 14:39:55'),
(114, 'Barbara Vent', '0245765775', 0, '2026-03-13 14:39:55'),
(115, 'Tech Innovations Ltd', 'amass@gmail.com', 1, '2026-03-13 14:39:55');

-- --------------------------------------------------------

--
-- Table structure for table `system_reports`
--

CREATE TABLE `system_reports` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','replied','resolved') DEFAULT 'pending',
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_read_admin` tinyint(1) DEFAULT 0,
  `is_read_user` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_reports`
--

INSERT INTO `system_reports` (`report_id`, `user_id`, `username`, `subject`, `message`, `status`, `admin_reply`, `created_at`, `updated_at`, `is_read_admin`, `is_read_user`) VALUES
(2, 3, 'Antwi', 'low stock', 'Please boss, good morning, i hope you are doing well? please we have a low stock of headpan and cutlass,,, so kindly bring some this week, thank you boss,', 'resolved', 'Alright do not worry about,, i will make sure to bring some even before next week... Thank you.', '2026-03-17 01:56:12', '2026-03-23 09:57:06', 1, 1),
(3, 3, 'Antwi', 'low stock', 'Please boss, good morning, i hope you are doing well? please we have a low stock of Cement(50kg),,, so kindly bring some this week, thank you boss,', 'resolved', 'Alright, thanks i will do so....', '2026-03-17 02:05:04', '2026-03-23 09:57:06', 1, 1),
(4, 3, 'Antwi', 'Returned Items', 'a  customer returned 10 bgs of cements', 'resolved', 'alright  i will solve that issue when i come to work next week', '2026-03-17 11:44:38', '2026-03-23 09:57:06', 1, 1),
(5, 4, 'Monica', 'system Error', 'i can\'t access the product page please..', 'replied', 'you have access to those pages please.....', '2026-03-20 17:21:49', '2026-03-25 10:34:29', 1, 1),
(6, 4, 'Monica', 'system error', 'i can\'t access the  stock page boss please why?', 'resolved', 'please you don\'t have access to those ....... it is meant for only Admin', '2026-03-20 17:22:49', '2026-03-25 10:34:29', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `system_report_logs`
--

CREATE TABLE `system_report_logs` (
  `log_id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `report_type` varchar(100) DEFAULT NULL,
  `filters` text DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_report_logs`
--

INSERT INTO `system_report_logs` (`log_id`, `username`, `report_type`, `filters`, `timestamp`) VALUES
(1, 'Monica', 'all', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"all\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:39:42'),
(2, 'Monica', 'all', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"all\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:39:46'),
(3, 'Monica', 'all', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"all\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:42:28'),
(4, 'Monica', 'all', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"all\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:43:03'),
(5, 'Monica', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:44:57'),
(6, 'GROUP3', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:49:08'),
(7, 'GROUP3', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 22:49:35'),
(8, 'GROUP3', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-19 23:19:19'),
(9, 'GROUP3', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-20 06:42:24'),
(10, 'GROUP3', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-20 09:13:38'),
(11, 'GROUP3', 'sales_history', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-19\",\"table\":\"sales_history\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-20 09:25:29'),
(12, 'GROUP3', 'stock_entry', '{\"table\":\"stock_entry\"}', '2026-03-24 12:15:07'),
(13, 'GROUP3', 'all', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-24\",\"table\":\"all\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-24 12:17:52'),
(14, 'GROUP3', 'stock_entry', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-24\",\"table\":\"stock_entry\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-24 14:45:26'),
(15, 'GROUP3', 'stock_entry', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-24\",\"table\":\"stock_entry\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-24 14:46:52'),
(16, 'Monica', 'all', '{\"start_date\":\"2026-03-01\",\"end_date\":\"2026-03-25\",\"table\":\"all\",\"cashier_id\":\"\",\"product_id\":\"\",\"supplier_id\":\"\"}', '2026-03-25 10:35:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'user',
  `is_approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `is_approved`) VALUES
(1, 'GROUP3', '$2y$10$4egIBuxyDTo2a7sif1g9OewpDuF9bLO61z4F2i5zft9qJ/VGgd0Me', 'admin', 1),
(3, 'Antwi', '$2y$10$qVI17kxlc5q5Lv4rXU/ZkeKeaxBAQ/hXjDAoDGeOoQYyKSId1u.TG', 'cashier', 0),
(4, 'Monica', '$2y$10$sWpw1K.V/rQR73AmR4X59OTbYxIbFrpESCYsXQyZz.qoIbBwkC/E6', 'cashier', 1),
(5, 'Zibo', '$2y$10$1Nmro2W3o.4p4nfvA6b1HuQEGgOprQGvuPROndfcWRfpO2QE7P0Sy', 'cashier', 1),
(6, 'Sandra', '$2y$10$DIUUYC47f4G3L8k9uqtbJuvEZbvXvDCUUh.BqRT2u02NB7y27tVmy', 'cashier', 1),
(7, 'Jessica', '$2y$10$VKfzsJ9I7qPpjfsaIO0vuu5jxBgecgSOKXAvwqFmDtKaCtZyJT9Ya', 'cashier', 1),
(8, 'Allan', '$2y$10$sdzm/QIBs7fFZwtUlmYiFOtt/lK3YTl3KwD3fhavbZeIB/dKqvl3K', 'cashier', 0),
(9, 'Tony', '$2y$10$3DR34qdUCs5cCiNsTaqGaexn3xzGen9UwFtH/9vLbJlDVEuPZ.O3y', 'cashier', 0),
(10, 'Ntiamoah', '$2y$10$DDWlftPOUnBV6PVNp2rieeQWOAQ.Wu1W1lu60qjPsK8XLoqmodhu6', 'cashier', 1),
(16, 'King', '$2y$10$JhvYsK4gPLt12U7TjtgSyOTBkkIs.i/N.DDjo3gDpd0nNdi6qEG8a', 'cashier', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`),
  ADD KEY `fk_sales_product` (`product_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_entry`
--
ALTER TABLE `stock_entry`
  ADD PRIMARY KEY (`stock_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `system_reports`
--
ALTER TABLE `system_reports`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `system_report_logs`
--
ALTER TABLE `system_report_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=410;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1041;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_entry`
--
ALTER TABLE `stock_entry`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `system_reports`
--
ALTER TABLE `system_reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `system_report_logs`
--
ALTER TABLE `system_report_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`sales_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `stock_entry`
--
ALTER TABLE `stock_entry`
  ADD CONSTRAINT `stock_entry_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
