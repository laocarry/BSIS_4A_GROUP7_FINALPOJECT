-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 05:44 AM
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
-- Database: `class6`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `action` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_email`, `action`, `created_at`) VALUES
(1, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-02-04 09:01:58'),
(2, 'Unknown', 'Opened Assignment Modal: fernan, ej', '2026-02-04 09:02:18'),
(3, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Wednesday, 07:00-10:00, lio bo, Room Room102', '2026-02-06 09:33:52'),
(4, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-02 09:53:19'),
(5, 'system', 'Added Section: BSIS 1-A - Course: Bachelor of science in information system', '2026-03-02 23:06:45'),
(6, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-02 23:08:11'),
(7, 'Unknown', 'Updated Assignments: bo, lio - NSTP, NSTP', '2026-03-02 23:08:23'),
(8, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-02 23:08:23'),
(9, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-02 23:08:54'),
(10, 'Unknown', 'Updated Assignments: bo, lio - None', '2026-03-02 23:09:04'),
(11, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-02 23:09:04'),
(12, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-02 23:09:05'),
(13, 'Unknown', 'Updated Assignments: bo, lio - NSTP, NSTP', '2026-03-02 23:09:11'),
(14, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-02 23:09:11'),
(15, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Wednesday, 13:00-16:00, lio bo, Room Room101', '2026-03-02 23:10:04'),
(16, 'system', 'Added Section: BSIS 1-B - Course: Bachelor of science in information system', '2026-03-03 06:44:54'),
(17, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 07:00-10:00, lio bo, Room Room101', '2026-03-07 03:17:39'),
(18, 'system', 'Added schedule for fundamentals, BSIS 1-A, Day Monday, 07:00-10:00, Glenilty GLEN, Room Comlab1', '2026-03-07 03:56:25'),
(19, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 10:00-13:00, lio bo, Room Room101', '2026-03-07 03:57:17'),
(20, 'system', 'Added schedule for sts, BSIS 1-A, Day Monday, 13:00-16:00, Glenilty GLEN, Room Room101', '2026-03-07 03:57:27'),
(21, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 10:00-12:30, lio bo, Room Room101', '2026-03-07 03:57:39'),
(22, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 10:00-13:00, lio bo, Room Room102', '2026-03-07 03:58:01'),
(23, 'system', 'Added schedule for sts, BSIS 1-A, Day Monday, 13:00-16:00, Glenilty GLEN, Room Room102', '2026-03-07 03:58:11'),
(24, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 10:00-13:00, lio bo, Room Room101', '2026-03-07 03:59:04'),
(25, 'system', 'Added schedule for sts, BSIS 1-A, Day Monday, 13:00-16:00, Glenilty GLEN, Room Room101', '2026-03-07 03:59:37'),
(26, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 10:00-13:00, lio bo, Room Room101', '2026-03-07 04:05:28'),
(27, 'system', 'Added schedule for sts, BSIS 1-A, Day Monday, 13:00-16:00, Glenilty GLEN, Room Room101', '2026-03-07 04:05:43'),
(28, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Tuesday, 07:00-10:00, lio bo, Room Room101', '2026-03-09 22:20:07'),
(29, 'system', 'Added schedule for sts, BSIS 1-A, Day Tuesday, 13:00-16:00, Glenilty GLEN, Room Room101', '2026-03-09 22:20:25'),
(30, 'system', 'Added schedule for NSTP, BSIS 1-B, Day Tuesday, 10:00-13:00, Glenilty GLEN, Room Room101', '2026-03-09 22:23:14'),
(0, 'j@gmail.com', 'Added admin: Admin User - 09876543244', '2026-03-20 05:00:58'),
(0, 'j@gmail.com', 'Updated admin: Admin User - 09888123123', '2026-03-20 05:02:15'),
(0, 'j@gmail.com', 'Added instructor: Instructor User - 09876554443', '2026-03-20 05:02:44'),
(0, 'system', 'Added student: Student User - 09982112312', '2026-03-20 05:04:24'),
(0, 'system', 'Deleted student: Grace Mendoza - 09237890123', '2026-03-20 05:04:34'),
(0, 'system', 'Added Section: ASD 1-A - Course: ASD', '2026-03-20 05:09:52'),
(0, 'system', 'Added Section: ASD 1-B - Course: ASD', '2026-03-20 05:11:20'),
(0, 'system', 'Added Section: BSIS 2-A - Course: BS in Information Systems', '2026-03-20 05:12:10'),
(0, 'system', 'Added Section: HRM 1-A - Course: Hotel and Restaurant Management', '2026-03-20 05:14:08'),
(0, 'system', 'Deleted student: Paolo Navarro - 09226789012', '2026-03-20 05:45:28'),
(0, 'system', 'Deleted student: Ryan Flores - 09248901234', '2026-03-20 05:45:33'),
(0, 'system', 'Deleted student: Liza Torres - 09215678901', '2026-03-20 05:45:38'),
(0, 'system', 'Deleted student: Mark Garcia - 09204567890', '2026-03-20 05:45:43'),
(0, 'system', 'Deleted student: Anne Reyes - 09193456789', '2026-03-20 05:45:47'),
(0, 'system', 'Deleted student: John Dela Cruz - 09182345678', '2026-03-20 05:45:52'),
(0, 'system', 'Deleted student: Glen sadas - 123', '2026-03-20 05:46:34'),
(0, 'system', 'Deleted student: Maria Santos - 09171234567', '2026-03-20 05:46:40'),
(0, 'system', 'Deleted student: acibo san - 9123214', '2026-03-20 05:46:47'),
(0, 'system', 'Added student: Student1 User - 09123456785', '2026-03-20 05:49:01'),
(0, 'admin@gmail.com', 'Added admin: Lao Carry - 09129312312', '2026-03-20 06:10:00'),
(0, 'admin@gmail.com', 'Deleted admin: josephcarry lao - 123', '2026-03-20 06:10:16'),
(0, 'admin@gmail.com', 'Deleted instructor: ej fernan - 1293123', '2026-03-20 06:10:19'),
(0, 'admin@gmail.com', 'Deleted admin: Atasha Orejas - 23123', '2026-03-20 06:10:31'),
(0, 'admin@gmail.com', 'Deleted admin: Christian Lucot - 12312', '2026-03-20 06:10:35'),
(0, 'system', 'Added Section: HRM 1-A - Course: Hotel and Restaurant Management', '2026-03-20 06:44:01'),
(0, 'system', 'Added student: Student2 User - 09987868756', '2026-03-20 07:06:52'),
(0, 'system', 'Added student: Student3 User - 99980008876', '2026-03-20 07:07:34'),
(0, 'system', 'Added student: Student4 User - 09987777777', '2026-03-20 07:08:36'),
(0, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-20 07:09:38'),
(0, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-20 07:09:42'),
(0, 'Unknown', 'Updated Assignments: bo, lio - NSTP, STS', '2026-03-20 07:09:56'),
(0, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-20 07:09:56'),
(0, 'system', 'Added student: Student5 User - 99231009123', '2026-03-20 07:10:44'),
(0, 'system', 'Added student: Student6 User - 99820082343', '2026-03-20 07:11:19'),
(0, 'system', 'Added student: Student7 User - 99008876655', '2026-03-20 07:14:15'),
(0, 'system', 'Added student: Student8 User - 09123456781', '2026-03-20 07:14:46'),
(0, 'system', 'Added student: Student9 User - 09123123128', '2026-03-20 07:16:13'),
(0, 'system', 'Updated student: Student9 User - 09123123128', '2026-03-20 07:16:59'),
(0, 'system', 'Added student: Student10 User - 09123456871', '2026-03-20 07:17:28'),
(0, 'system', 'Added student: Student11 User - 88990076212', '2026-03-20 07:18:38'),
(0, 'system', 'Added student: Student12 User - 09123123128', '2026-03-20 07:19:32'),
(0, 'system', 'Added student: Student13 User - 09123456781', '2026-03-20 07:20:12'),
(0, 'system', 'Updated student: Student12 User - 09123123128', '2026-03-20 07:20:49'),
(0, 'system', 'Added student: Student14 User - 09123456781', '2026-03-20 07:21:42'),
(0, 'system', 'Added student: Student15 User - 09900129321', '2026-03-20 07:22:42'),
(0, 'system', 'Updated student: Student14 User - 09123456781', '2026-03-20 07:22:59'),
(0, 'system', 'Added student: Student16 User - 09277123111', '2026-03-20 07:23:44'),
(0, 'system', 'Added student: Student17 User - 00999121121', '2026-03-20 07:24:27'),
(0, 'system', 'Added student: Student18 User - 00991223333', '2026-03-20 07:25:13'),
(0, 'system', 'Added student: Student19 User - 09991231231', '2026-03-20 07:25:59'),
(0, 'system', 'Added student: Student20 User - 00991231231', '2026-03-20 07:26:29'),
(0, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 07:30-10:30, lio bo, Room Room101', '2026-03-20 09:34:43'),
(0, 'system', 'Updated student: Student11 User - 88990076212', '2026-03-21 00:03:06'),
(0, 'system', 'Updated student: Student12 User - 09123123128', '2026-03-21 00:03:17'),
(0, 'system', 'Updated student: Student13 User - 09123456781', '2026-03-21 00:03:31'),
(0, 'system', 'Updated student: Student14 User - 09123456781', '2026-03-21 00:03:44'),
(0, 'system', 'Updated student: Student15 User - 09900129321', '2026-03-21 00:03:55'),
(0, 'system', 'Updated student: Student16 User - 09277123111', '2026-03-21 00:04:17'),
(0, 'system', 'Updated student: Student17 User - 00999121121', '2026-03-21 00:04:29'),
(0, 'system', 'Updated student: Student18 User - 00991223333', '2026-03-21 00:04:39'),
(0, 'system', 'Updated student: Student19 User - 09991231231', '2026-03-21 00:04:51'),
(0, 'system', 'Updated student: Student20 User - 09891231231', '2026-03-21 00:05:07'),
(0, 'admin@gmail.com', 'Updated instructor: Glenilyn Manugid - 09295850994', '2026-03-21 00:07:31'),
(0, 'admin@gmail.com', 'Updated instructor: lio bo - 09234567890', '2026-03-21 00:07:53'),
(0, 'admin@gmail.com', 'Updated instructor: Glenilyn Manugid - 09295850996', '2026-03-21 00:13:54'),
(0, 'admin@gmail.com', 'Updated admin: Carry Lao - 09129312312', '2026-03-21 00:14:42'),
(0, 'system', 'Updated room type to: Science Lab', '2026-03-21 00:17:03'),
(0, 'system', 'Updated room: room103 → Room103', '2026-03-21 00:17:15'),
(0, 'admin@gmail.com', 'Updated admin: Atasha Raine Orejas - 09295850994', '2026-03-21 00:26:33'),
(0, 'admin@gmail.com', 'Deleted admin: Atasha Raine Orejas - 09295850994', '2026-03-21 00:26:40'),
(0, 'admin@gmail.com', 'Added admin: Atasha Raine Orejas - 09295850994', '2026-03-21 00:29:11'),
(0, 'system', 'Added student: Roldan Tayabas - 09198589715', '2026-03-21 00:31:42'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn', '2026-03-21 00:34:02'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn - None', '2026-03-21 00:34:13'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn', '2026-03-21 00:34:13'),
(0, 'Unknown', 'Opened Assignment Modal: User, Instructor', '2026-03-21 00:34:16'),
(0, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-21 00:34:20'),
(0, 'Unknown', 'Updated Assignments: bo, lio - None', '2026-03-21 00:34:29'),
(0, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-21 00:34:29'),
(0, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-21 00:36:56'),
(0, 'Unknown', 'Updated Assignments: bo, lio - None', '2026-03-21 00:37:05'),
(0, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-21 00:37:05'),
(0, 'Unknown', 'Opened Assignment Modal: bo, lio', '2026-03-21 00:37:07'),
(0, 'Unknown', 'Updated Assignments: bo, lio - None', '2026-03-21 00:37:27'),
(0, 'Unknown', 'Updated Assignments: bo, lio', '2026-03-21 00:37:27'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn', '2026-03-21 00:37:30'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn - None', '2026-03-21 00:37:39'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn', '2026-03-21 00:37:39'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn', '2026-03-21 00:37:42'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn - None', '2026-03-21 00:37:59'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn', '2026-03-21 00:37:59'),
(0, 'system', 'Updated student: Roldan Tayabas - 09198589715', '2026-03-21 00:45:05'),
(0, 'atasharaineorejas@gmail.com', 'Added instructor: Glenilyn  Manugid - 09357926080', '2026-03-21 00:56:26'),
(0, 'system', 'Updated course: BS in Information Systems → Bachelor of Science in Information Systems', '2026-03-21 00:58:25'),
(0, 'system', 'Deleted course: BSCS - BS in Computer Science', '2026-03-21 00:58:33'),
(0, 'system', 'Deleted course: ASD - ASD', '2026-03-21 00:58:39'),
(0, 'system', 'Added course: BSAIS - Bachelor of Science in Accounting Information Systems (SY ID: 1)', '2026-03-21 00:59:43'),
(0, 'josephcarry2004@gmail.com', 'Updated instructor: Glenilyn Manugid - 09295850998', '2026-03-21 01:00:30'),
(0, 'system', 'Deleted course: BSCA - BACHGERQEQSD', '2026-03-21 01:00:48'),
(0, 'system', 'Updated course: Bachelor of science in information system → Bachelor of Science in Information Systems', '2026-03-21 01:01:06'),
(0, 'system', 'Added course: BSAIS - Bachelor of Science in Accounting Information Systems (SY ID: 2)', '2026-03-21 01:01:21'),
(0, 'system', 'Added course: HRS - Hotel and Restaurant Services (SY ID: 2)', '2026-03-21 01:01:39'),
(0, 'system', 'Updated course: Hotel and Restaurant Management → Hotel and Restaurant Services', '2026-03-21 01:01:58'),
(0, 'system', 'Deleted student: Student. User - 09982112312', '2026-03-21 03:45:44'),
(0, 'system', 'Deleted student: Student1 User - 09123456785', '2026-03-21 03:45:49'),
(0, 'system', 'Deleted student: Student2 User - 09987868756', '2026-03-21 03:45:52'),
(0, 'system', 'Deleted student: Student3 User - 99980008876', '2026-03-21 03:45:57'),
(0, 'system', 'Deleted student: Student4 User - 09987777777', '2026-03-21 03:46:00'),
(0, 'system', 'Deleted student: Student5 User - 99231009123', '2026-03-21 03:46:04'),
(0, 'system', 'Deleted student: Student6 User - 99820082343', '2026-03-21 03:46:07'),
(0, 'system', 'Deleted student: Student7 User - 99008876655', '2026-03-21 03:46:13'),
(0, 'system', 'Deleted student: Student8 User - 09123456781', '2026-03-21 03:46:17'),
(0, 'system', 'Deleted student: Student9 User - 09123123128', '2026-03-21 03:46:20'),
(0, 'system', 'Deleted student: Student10 User - 09123456871', '2026-03-21 03:46:24'),
(0, 'system', 'Deleted student: Student11 User - 88990076212', '2026-03-21 03:46:28'),
(0, 'system', 'Deleted student: Student12 User - 09123123128', '2026-03-21 03:46:32'),
(0, 'system', 'Deleted student: Student13 User - 09123456781', '2026-03-21 03:46:35'),
(0, 'system', 'Deleted student: Student14 User - 09123456781', '2026-03-21 03:46:38'),
(0, 'system', 'Deleted student: Student15 User - 09900129321', '2026-03-21 03:46:44'),
(0, 'system', 'Deleted student: Student16 User - 09277123111', '2026-03-21 03:46:48'),
(0, 'system', 'Deleted student: Student17 User - 00999121121', '2026-03-21 03:46:52'),
(0, 'system', 'Deleted student: Student18 User - 00991223333', '2026-03-21 03:46:55'),
(0, 'system', 'Deleted student: Student19 User - 09991231231', '2026-03-21 03:46:59'),
(0, 'system', 'Deleted student: Student20 User - 09891231231', '2026-03-21 03:47:03'),
(0, 'system', 'Imported student: Justine Jabulin - 09654505489', '2026-03-21 03:55:27'),
(0, 'system', 'Imported student: Johnrichard Nicolas - 09761080029', '2026-03-21 03:55:31'),
(0, 'system', 'Imported student: John Andrew Mendoza - 09362944099', '2026-03-21 03:55:34'),
(0, 'system', 'Imported student: Christian  Lucot - 09120144307', '2026-03-21 03:55:37'),
(0, 'system', 'Imported student: Ronar Jhon Edquila - 09392704917', '2026-03-21 03:55:40'),
(0, 'system', 'Imported student: Jerrie Jose Asistin - 09366174944', '2026-03-21 03:55:44'),
(0, 'system', 'Imported student: Lio James Bo - 09293625043', '2026-03-21 03:55:47'),
(0, 'system', 'Imported student: E.J Gabriel Fernandez - 09301558555', '2026-03-21 03:55:50'),
(0, 'system', 'Imported student: Jomari Magdalena - 09307259853', '2026-03-21 03:55:53'),
(0, 'system', 'Imported student: Wilson Sedurifa - 09551167255', '2026-03-21 03:55:56'),
(0, 'system', 'Imported student: Mark Clarence Bituin - 09182695800', '2026-03-21 03:56:00'),
(0, 'system', 'Imported student: Rona Shannie Pascual - 09157740490', '2026-03-21 03:56:03'),
(0, 'system', 'Imported student: John Cedric  Geron - 09167537206', '2026-03-21 03:56:06'),
(0, 'system', 'Imported student: Divine Grace Larraquel - 09283664355', '2026-03-21 03:56:09'),
(0, 'system', 'Imported student: Laila-Jane Gutierrez - 09976507926', '2026-03-21 03:56:12'),
(0, 'system', 'Imported student: Maria Concepcion Tabuyan - 09266684748', '2026-03-21 03:56:15'),
(0, 'system', 'Imported student: Alexander John Ungria - 09350571836', '2026-03-21 03:56:18'),
(0, 'system', 'Imported student: Ernest Kyle San Pedro - 09272758236', '2026-03-21 03:56:21'),
(0, 'system', 'Imported student: Crista Shane  De Vera - 09810299627', '2026-03-21 03:56:24'),
(0, 'system', 'Imported student: Rheychristian Benzon - 09958463661', '2026-03-21 03:56:26'),
(0, 'atasharaineorejas@gmail.com', 'Updated admin: Carry Lao - 09129312312', '2026-03-21 03:59:08'),
(0, 'atasharaineorejas@gmail.com', 'Updated admin: Carry Lao - 09129312312', '2026-03-21 04:00:30'),
(0, 'atasharaineorejas@gmail.com', 'Added instructor: Deserie Robles - 09555821510', '2026-03-21 04:10:22'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 04:41:45'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 04:42:00'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Contact Center, Principles of Teaching', '2026-03-21 04:42:41'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-21 04:42:41'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-21 04:42:43'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 04:42:54'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-21 04:43:01'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - Capstone Project 1, Capstone Project 2', '2026-03-21 04:43:11'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-21 04:43:11'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:03'),
(0, 'system', 'Added Section: BSIS 4-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:08'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:11'),
(0, 'system', 'Added Section: BSIS 1-A - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:16'),
(0, 'system', 'Added Section: BSIS 1-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:18'),
(0, 'system', 'Added Section: BSIS 4-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:27'),
(0, 'system', 'Added Section: BSIS 2-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:54'),
(0, 'system', 'Added Section: BSIS 2-A - Course: Bachelor of Science in Information Systems', '2026-03-21 04:44:57'),
(0, 'system', 'Added Section: BSIS 2-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:45:00'),
(0, 'system', 'Added Section: BSIS 3-A - Course: Bachelor of Science in Information Systems', '2026-03-21 04:45:04'),
(0, 'system', 'Added Section: BSIS 3-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:45:06'),
(0, 'system', 'Added Section: BSIS 3-A - Course: Bachelor of Science in Information Systems', '2026-03-21 04:45:09'),
(0, 'system', 'Added Section: BSIS 3-B - Course: Bachelor of Science in Information Systems', '2026-03-21 04:45:12'),
(0, 'system', 'Added Section: BSAIS 1-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:43'),
(0, 'system', 'Added Section: BSAIS 1-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:44'),
(0, 'system', 'Added Section: BSAIS 1-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:46'),
(0, 'system', 'Added Section: BSAIS 1-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:48'),
(0, 'system', 'Added Section: BSAIS 2-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:50'),
(0, 'system', 'Added Section: BSAIS 2-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:53'),
(0, 'system', 'Added Section: BSAIS 2-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:55'),
(0, 'system', 'Added Section: BSAIS 2-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:46:58'),
(0, 'system', 'Added Section: BSAIS 3-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:01'),
(0, 'system', 'Added Section: BSAIS 3-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:03'),
(0, 'system', 'Added Section: BSAIS 3-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:09'),
(0, 'system', 'Added Section: BSAIS 3-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:11'),
(0, 'system', 'Added Section: BSAIS 4-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:13'),
(0, 'system', 'Added Section: BSAIS 4-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:15'),
(0, 'system', 'Added Section: BSAIS 4-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:18'),
(0, 'system', 'Added Section: BSAIS 4-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:47:20'),
(0, 'system', 'Added Section: BSAIS 1-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:07'),
(0, 'system', 'Added Section: BSAIS 1-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:09'),
(0, 'system', 'Added Section: BSAIS 1-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:10'),
(0, 'system', 'Added Section: BSAIS 1-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:11'),
(0, 'system', 'Added Section: BSAIS 2-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:13'),
(0, 'system', 'Added Section: BSAIS 2-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:16'),
(0, 'system', 'Added Section: BSAIS 2-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:19'),
(0, 'system', 'Added Section: BSAIS 2-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:23'),
(0, 'system', 'Added Section: BSAIS 3-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:25'),
(0, 'system', 'Added Section: BSAIS 3-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:27'),
(0, 'system', 'Added Section: BSAIS 3-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:30'),
(0, 'system', 'Added Section: BSAIS 3-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:33'),
(0, 'system', 'Added Section: BSAIS 4-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:35'),
(0, 'system', 'Added Section: BSAIS 4-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:37'),
(0, 'system', 'Added Section: BSAIS 4-A - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:40'),
(0, 'system', 'Added Section: BSAIS 4-B - Course: Bachelor of Science in Accounting Information Systems', '2026-03-21 04:51:41'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 04:52:26'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Capstone Project 1, Capstone Project 2, Contact Center, Internship/OJT/Practicum, Principles of Teaching', '2026-03-21 04:52:35'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-21 04:52:35'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-21 04:52:37'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - Capstone Project 1, Capstone Project 2, Contact Center, Internship/OJT/Practicum, Principles of Teaching', '2026-03-21 04:52:43'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-21 04:52:43'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Thursday, 08:00-11:00, Deserie Robles, Room Room101', '2026-03-21 04:53:43'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Thursday, 11:00-13:00, Glenilyn  Manugid, Room Room102', '2026-03-21 04:54:45'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-11:00, Deserie Robles, Room Room101', '2026-03-21 04:55:51'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Monday, 11:00-14:00, Glenilyn  Manugid, Room Room102', '2026-03-21 04:56:10'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-10:00, Deserie Robles, Room Room101', '2026-03-21 04:59:48'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Monday, 10:00-12:00, Glenilyn  Manugid, Room Room102', '2026-03-21 05:00:11'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-10:00, Deserie Robles, Room Room101', '2026-03-21 05:00:39'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Monday, 10:30-12:30, Glenilyn  Manugid, Room Room102', '2026-03-21 05:01:03'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-10:00, Deserie Robles, Room Room101', '2026-03-21 05:01:32'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 05:03:47'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - fundamentals, NSTP, NSTP, sts', '2026-03-21 05:03:54'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-21 05:03:54'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-11:00, Deserie Robles, Room Room101', '2026-03-21 05:04:11'),
(0, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 08:00-11:00, Glenilyn  Manugid, Room Room101', '2026-03-21 05:04:14'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Monday, 11:00-14:00, Glenilyn  Manugid, Room Room102', '2026-03-21 05:04:27'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-11:00, Deserie Robles, Room Room101', '2026-03-21 05:06:16'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Monday, 12:00-15:00, Glenilyn  Manugid, Room Room102', '2026-03-21 05:06:40'),
(0, 'system', 'Added schedule for fundamentals, BSIS 1-A, Day Monday, 07:00-09:30, Glenilyn  Manugid, Room Comlab1', '2026-03-21 05:09:09'),
(0, 'system', 'Added schedule for NSTP, BSIS 1-A, Day Monday, 08:00-11:00, Glenilyn  Manugid, Room Room101', '2026-03-21 05:10:15'),
(0, 'system', 'Added schedule for fundamentals, BSIS 1-A, Day Monday, 11:00-14:00, Glenilyn  Manugid, Room Comlab1', '2026-03-21 05:10:28'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 05:26:01'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Capstone Project 1, Capstone Project 2, Contact Center, Internship/OJT/Practicum, NSTP, Principles of Teaching, STS', '2026-03-21 05:26:13'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-21 05:26:13'),
(0, 'system', 'Added schedule for STS, BSIS 1-A, Day Monday, 07:00-09:30, Glenilyn  Manugid, Room Room101', '2026-03-21 05:26:57'),
(0, 'system', 'Deleted room type: Laboratory', '2026-03-21 06:00:16'),
(0, 'system', 'Deleted room: Room103', '2026-03-21 06:00:30'),
(0, 'system', 'Deleted room: Room102', '2026-03-21 06:34:04'),
(0, 'system', 'Imported room: Comlab2', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Comlab3', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Comlab4', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Comlab5 - NTT Lab', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Room104', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Room105', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Room106', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Room107', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Room108', '2026-03-21 06:43:19'),
(0, 'system', 'Imported room: Science Laboratory', '2026-03-21 06:43:19'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-21 06:46:28'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Capstone Project 1, Capstone Project 2, Contact Center, Information Systems Planning, Internship/OJT/Practicum , Principles of Teaching, Web Application, Web Development', '2026-03-21 06:46:57'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-21 06:46:57'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-21 06:46:59'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - Capstone Project 1, Information Systems Planning, Web Application, Web Development', '2026-03-21 06:47:20'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-21 06:47:20'),
(0, 'atasharaineorejas@gmail.com', 'Deleted instructor: Instructor User - 09876554443', '2026-03-21 06:47:30'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Monday, 08:00-11:00, Glenilyn  Manugid, Room Room101', '2026-03-21 06:48:05'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Monday, 11:00-14:00, Glenilyn  Manugid, Room Room104', '2026-03-21 06:48:31'),
(0, 'system', 'Added schedule for Web Application, BSIS 4-A, Day Monday, 10:00-13:00, Deserie Robles, Room Comlab1', '2026-03-21 06:49:07'),
(0, 'system', 'Added schedule for Information Systems Planning, BSIS 4-B, Day Tuesday, 08:00-11:00, Deserie Robles, Room Comlab2', '2026-03-21 06:50:33'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-B, Day Tuesday, 11:00-14:00, Glenilyn  Manugid, Room Room105', '2026-03-21 06:51:21'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Wednesday, 12:00-15:00, Glenilyn  Manugid, Room Room104', '2026-03-21 06:52:36'),
(0, 'system', 'Added schedule for Web Development, BSIS 4-A, Day Monday, 13:00-16:00, Deserie Robles, Room Comlab4', '2026-03-23 10:30:43'),
(0, 'atasharaineorejas@gmail.com', 'Deleted admin: Carry Lao - 09129312312', '2026-03-24 06:14:48'),
(0, 'atasharaineorejas@gmail.com', 'Added admin: Carry Lao - 09192312312', '2026-03-24 06:15:12'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-10:00, Deserie Robles, Room Room101', '2026-03-24 07:57:24'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-B, Day Monday, 07:00-10:00, Glenilyn  Manugid, Room Room104', '2026-03-24 07:58:18'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Wednesday, 10:00-13:00, Glenilyn  Manugid, Room Room101', '2026-03-24 07:59:04'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-B, Day Wednesday, 13:00-16:00, Glenilyn  Manugid, Room Room104', '2026-03-24 08:00:15'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-B, Day Monday, 07:00-10:00, Glenilyn  Manugid, Room Room101', '2026-03-24 08:00:58'),
(0, 'system', 'Added schedule for Contact Center, BSIS 4-B, Day Monday, 10:00-13:00, Glenilyn  Manugid, Room Room104', '2026-03-24 08:01:25'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 08:11:03'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 08:11:25'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 08:11:25'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 08:11:27'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 08:11:56'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 08:12:09'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 08:12:09'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 08:12:53'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 08:12:56'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Mathematics in Modern World, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 08:13:20'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 08:13:20'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 08:13:21'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 08:13:35'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 08:13:35'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 08:13:37'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Mathematics in Modern World, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 08:13:50'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 08:13:50'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 08:13:52'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 08:14:00'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 08:14:14'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 08:14:14'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 08:14:20'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request for   (Section ID: 182)', '2026-03-24 09:01:14'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request for (Section Name: BSIS 4-A | Teacher: Glenilyn  Manugid)', '2026-03-24 09:14:36'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:20:58'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 09:21:21'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Outdoor Recreation, Technical Writing', '2026-03-24 09:21:39'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 09:21:39'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:21:41'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 09:21:49'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:22:36'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 09:22:44'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 09:22:44'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 09:22:46'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:22:59'),
(0, 'josephcarry2004@gmail.com', 'Rejected make-up request for (Section Name: BSIS 4-A | Teacher: Glenilyn  Manugid)', '2026-03-24 09:26:27'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:31:43'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 09:32:30'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:32:59'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:33:22'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 09:33:40'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Outdoor Recreation, Technical Writing', '2026-03-24 09:34:05'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 09:34:05'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 09:34:15'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - Outdoor Recreation, Technical Writing', '2026-03-24 09:34:20'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 09:34:20'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 09:34:58'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 09:35:11'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 09:35:11'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 11:28:18'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 11:28:24'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 11:28:24'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 11:28:26'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Capstone Project 1, Capstone Project 2, Contact Center, Information Systems Planning, Internship/OJT/Practicum , Principles of Teaching, Web Application, Web Development', '2026-03-24 11:28:45'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 11:28:45'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-24 11:28:46'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Computer Programming, Computer Programming 2, Data Structure and Algorithm, Ethics, Fundamentals of information System, Mathematics in Modern World, Outdoor Recreation , Panitikan sa mga umuunlad na bansa, Technical Writing, Understanding Oneself', '2026-03-24 11:29:06'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-24 11:29:06'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 11:29:08'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 11:29:19'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 11:29:19'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 11:29:20'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - KOKOFIL, Mathematics in Modern World, Outdoor Recreation, Panitikan sa mga Umuunlad na Bansa, Technical Writing, The Contemporary World', '2026-03-24 11:29:27'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-24 11:29:27'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Monday, 10:00-13:00, Glenilyn  Manugid, Room Room101', '2026-03-24 11:30:07'),
(0, 'system', 'Added schedule for Principles of Teaching, BSIS 4-A, Day Tuesday, 09:00-12:00, Glenilyn  Manugid, Room Room104', '2026-03-24 11:30:45'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-B, Day Wednesday, 08:00-11:00, Glenilyn  Manugid, Room Room105', '2026-03-24 11:31:16'),
(0, 'system', 'Added schedule for Contact Center, BSIS 4-B, Day Thursday, 17:00-20:00, Glenilyn  Manugid, Room Room108', '2026-03-24 11:32:34'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-24 11:32:48'),
(0, 'system', 'Added room type: Gym', '2026-03-25 03:19:39'),
(0, 'system', 'Added room: Room 666', '2026-03-25 03:20:10'),
(0, 'system', 'Added school year: 2027-2028', '2026-03-25 03:21:27'),
(0, 'system', 'Added school year: 2025-2024', '2026-03-25 03:22:06'),
(0, 'system', 'Deleted school year: 2025-2024', '2026-03-25 03:22:16'),
(0, 'system', 'Deleted school year: 2027-2028', '2026-03-25 03:26:00'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-25 03:28:32'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - Capstone Project 1, Internship/OJT/Practicum ', '2026-03-25 03:32:36'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-25 03:32:36'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-25 03:32:39'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-10:00, Deserie Robles, Room Room106', '2026-03-25 03:35:03'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request for (Section Name: BSIS 4-A | Teacher: Glenilyn  Manugid)', '2026-03-25 03:56:22'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request for (Section Name: BSIS 4-A | Teacher: Glenilyn  Manugid)', '2026-03-25 03:56:29'),
(0, 'josephcarry2004@gmail.com', 'Rejected make-up request for (Section Name: BSIS 4-A | Teacher: Glenilyn  Manugid)', '2026-03-25 03:56:35'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request for (Section Name: BSIS 4-A | Teacher: Glenilyn  Manugid)', '2026-03-25 03:56:44'),
(0, 'system', 'Deleted room: Room 666', '2026-03-25 08:00:13'),
(0, 'system', 'Deleted room type: Gym', '2026-03-25 08:11:34'),
(0, 'system', 'Added room type: gym', '2026-03-25 08:12:29'),
(0, 'system', 'Deleted room type: gym', '2026-03-25 08:15:48'),
(0, 'system', 'Added room type: Gym', '2026-03-25 08:25:07'),
(0, 'system', 'Deleted room type: Gym', '2026-03-25 08:31:26'),
(0, 'system', 'Added room type: gym', '2026-03-25 08:37:37'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-25 08:37:58'),
(0, 'system', 'Updated student: Rheychristiann Benzon - 09958463661', '2026-03-25 08:38:14'),
(0, 'system', 'Added Section: BSAIS 1-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 08:38:39'),
(0, 'system', 'Deleted room type: gym', '2026-03-25 08:44:32'),
(0, 'system', 'Updated student: Christian  Lucot - 09120144307', '2026-03-25 08:48:12'),
(0, 'system', 'Added room type: gym', '2026-03-25 08:49:49'),
(0, 'system', 'Deleted room type: gym', '2026-03-25 08:49:52'),
(0, 'josephcarry2004@gmail.com', 'Imported admin: Juan Dela Cruz - 09123456789', '2026-03-25 08:54:48'),
(0, 'josephcarry2004@gmail.com', 'Deleted admin: Juan Dela Cruz - 09123456789', '2026-03-25 09:04:20'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Monday, 10:00-13:00, Glenilyn  Manugid, Room Room101', '2026-03-25 09:45:11'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-B, Day Monday, 07:00-10:00, Glenilyn  Manugid, Room Room101', '2026-03-25 09:47:58'),
(0, 'josephcarry2004@gmail.com', 'Imported admin: Kari Lao - 091234567843', '2026-03-25 10:16:06'),
(0, 'josephcarry2004@gmail.com', 'Deleted admin: Kari Lao - 09123456784', '2026-03-25 10:53:54'),
(0, 'josephcarry2004@gmail.com', 'Imported instructor: Sample Sam - 09876543222', '2026-03-25 10:56:53'),
(0, 'josephcarry2004@gmail.com', 'Deleted instructor: Sample Sam - 09876543222', '2026-03-25 10:57:28'),
(0, 'system', 'Imported student: Sample Sam - 09987654321', '2026-03-25 11:00:02'),
(0, 'system', 'Deleted student: Sample Sam - 09987654321', '2026-03-25 11:01:40'),
(0, 'system', 'Imported room type: Gym', '2026-03-25 11:02:17'),
(0, 'system', 'Deleted room type: Gym', '2026-03-25 11:02:21'),
(0, 'system', 'Deleted room: Science Laboratory', '2026-03-25 11:04:04'),
(0, 'system', 'Imported room: Room99', '2026-03-25 11:04:50'),
(0, 'system', 'Deleted room: Room99', '2026-03-25 11:05:30'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-25 11:07:04'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-25 11:07:19'),
(0, 'system', 'Added Section: BSIS 2-A - Course: Bachelor of Science in Information Systems', '2026-03-25 11:12:01'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-25 11:12:13'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Computer Programming, Computer Programming 2, Data Structure and Algorithm, Ethics, Fundamentals of information System, Fundamentals of information System, Mathematics in Modern World, Outdoor Recreation , Panitikan sa mga umuunlad na bansa, Technical Writing, Understanding Oneself', '2026-03-25 11:12:18'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-03-25 11:12:18'),
(0, 'system', 'Added schedule for Fundamentals of information System, BSIS 2-A, Day Monday, 07:00-09:00, Glenilyn  Manugid, Room Room101', '2026-03-25 11:13:24'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-25 11:13:59'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-25 11:14:59'),
(0, 'josephcarry2004@gmail.com', 'Rejected make-up request (RequestID: 12, InstructorID: 5)', '2026-03-25 11:33:56'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request (RequestID: 13, Instructor:  , Section: 182)', '2026-03-25 11:34:00'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-25 12:34:20'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-25 12:34:56'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-25 12:35:59'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-25 12:36:05'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-25 12:39:16'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-25 12:39:22'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-25 12:39:30'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-25 12:39:33'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-25 12:40:18'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-25 12:40:30'),
(0, 'system', 'Added Section: BSAIS 4-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:06:52'),
(0, 'system', 'Deleted Section: BSAIS 4-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:07:05'),
(0, 'system', 'Added Section: BSAIS 4-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:13:24'),
(0, 'system', 'Added Section: BSAIS 4-D - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:18:21'),
(0, 'system', 'Added Section: BSAIS 4-E - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:18:24'),
(0, 'system', 'Added Section: BSAIS 1-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:18:30'),
(0, 'system', 'Added Section: BSAIS 2-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:18:33'),
(0, 'system', 'Added Section: BSAIS 3-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:18:37'),
(0, 'system', 'Added Section: BSAIS 3-D - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:18:39'),
(0, 'system', 'Deleted Section: BSAIS 1-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:10'),
(0, 'system', 'Deleted Section: BSAIS 1-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:15'),
(0, 'system', 'Deleted Section: BSAIS 4-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:21'),
(0, 'system', 'Deleted Section: BSAIS 4-D - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:28'),
(0, 'system', 'Deleted Section: BSAIS 4-E - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:33'),
(0, 'system', 'Deleted Section: BSAIS 2-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:40'),
(0, 'system', 'Added Section: BSAIS 4-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:19:49'),
(0, 'system', 'Deleted Section: BSAIS 4-C - Course: Bachelor of Science in Accounting Information Systems', '2026-03-25 15:20:07'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-03-25 21:41:58'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Tuesday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-03-26 00:14:58'),
(0, 'josephcarry2004@gmail.com', 'Approved make-up request (RequestID: 14, Instructor:  , Section: 182)', '2026-03-26 00:20:59'),
(0, 'josephcarry2004@gmail.com', 'Rejected make-up request (RequestID: 15, InstructorID: 5)', '2026-03-26 00:21:03'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-26 00:26:29'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-26 00:26:41'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-26 00:27:23'),
(0, 'system', 'Updated course: Required → Required', '2026-03-26 00:37:23'),
(0, 'system', 'Updated course: Required → s', '2026-03-26 00:37:33'),
(0, 'system', 'Deleted course: Requireds - s', '2026-03-26 00:37:37'),
(0, 'system', 'Imported course: Required - Required (SY ID: 1)', '2026-03-26 00:39:28'),
(0, 'system', 'Deleted course: Required - Required', '2026-03-26 00:39:44'),
(0, 'system', 'Added schedule for Capstone Project 2, BSIS 4-A, Day Thursday, 08:00-11:00, Glenilyn  Manugid, Room Room104', '2026-03-26 09:10:57'),
(0, 'Unknown', 'Opened Assignment Modal: Robles, Deserie', '2026-03-26 09:12:40'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie - Capstone Project 1, Capstone Project 2, Information Systems Planning, Internship/OJT/Practicum , Principles of Teaching', '2026-03-26 09:13:01'),
(0, 'Unknown', 'Updated Assignments: Robles, Deserie', '2026-03-26 09:13:01'),
(0, 'system', 'Deleted course: HRS - Hotel and Restaurant Services', '2026-03-30 07:46:38'),
(0, 'josephcarry2004@gmail.com', 'Added admin: lao lao - 99192312312', '2026-04-07 07:16:24'),
(0, 'josephcarry2004@gmail.com', 'Deleted admin: lao lao - 99192312312', '2026-04-07 11:22:25'),
(0, 'josephcarry2004@gmail.com', 'Added admin: Yokai Caryo - 09129312312', '2026-04-07 11:22:55'),
(0, 'josephcarry2004@gmail.com', 'Deleted admin: Atasha Raine Orejas - 09295850994', '2026-04-07 11:23:02'),
(0, 'ADM1234567', 'Deleted admin: Carry Lao - 09192312312', '2026-04-07 11:30:54'),
(0, 'ADM1234567', 'Added instructor: Tashi Ryo - 09888227766', '2026-04-08 04:13:45'),
(0, 'system', 'Added student: Choso Chi - 09988872131', '2026-04-08 04:26:09'),
(0, 'system', 'Deleted student: Rheychristiann Benzon - 09958463661', '2026-04-08 04:40:40'),
(0, 'system', 'Deleted student: Roldan Tayabas - 09198589715', '2026-04-08 04:40:45'),
(0, 'system', 'Deleted student: Justine Jabulin - 09654505489', '2026-04-08 04:40:49'),
(0, 'system', 'Deleted student: Johnrichard Nicolas - 09761080029', '2026-04-08 04:40:53'),
(0, 'system', 'Deleted student: John Andrew Mendoza - 09362944099', '2026-04-08 04:40:57'),
(0, 'system', 'Deleted student: Christian  Lucot - 09120144307', '2026-04-08 04:47:30'),
(0, 'system', 'Deleted student: Ronar Jhon Edquila - 09392704917', '2026-04-08 04:47:34'),
(0, 'system', 'Deleted student: Jerrie Jose Asistin - 09366174944', '2026-04-08 04:47:40'),
(0, 'system', 'Deleted student: Lio James Bo - 09293625043', '2026-04-08 04:47:45'),
(0, 'system', 'Deleted student: E.J Gabriel Fernandez - 09301558555', '2026-04-08 04:47:50'),
(0, 'system', 'Deleted student: Jomari Magdalena - 09307259853', '2026-04-08 04:47:54'),
(0, 'system', 'Deleted student: Wilson Sedurifa - 09551167255', '2026-04-08 04:47:59'),
(0, 'system', 'Deleted student: Mark Clarence Bituin - 09182695800', '2026-04-08 04:48:03'),
(0, 'system', 'Deleted student: Rona Shannie Pascual - 09157740490', '2026-04-08 04:48:07'),
(0, 'system', 'Deleted student: John Cedric  Geron - 09167537206', '2026-04-08 04:48:12');
INSERT INTO `activity_logs` (`id`, `user_email`, `action`, `created_at`) VALUES
(0, 'system', 'Deleted student: Divine Grace Larraquel - 09283664355', '2026-04-08 04:48:16'),
(0, 'system', 'Deleted student: Laila-Jane Gutierrez - 09976507926', '2026-04-08 04:48:20'),
(0, 'system', 'Deleted student: Maria Concepcion Tabuyan - 09266684748', '2026-04-08 04:48:24'),
(0, 'system', 'Deleted student: Alexander John Ungria - 09350571836', '2026-04-08 04:48:28'),
(0, 'system', 'Deleted student: Ernest Kyle San Pedro - 09272758236', '2026-04-08 04:48:32'),
(0, 'system', 'Deleted student: Crista Shane  De Vera - 09810299627', '2026-04-08 04:48:36'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-04-08 04:59:42'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-09:00, Deserie Robles, Room Room101', '2026-04-08 05:00:30'),
(0, 'ADM1234567', 'Deleted instructor: Deserie Robles - 09555821510', '2026-04-08 05:23:07'),
(0, 'ADM1234567', 'Updated admin: Yokai Caryo - ', '2026-04-08 05:40:29'),
(0, 'ADM1234567', 'Updated admin: Yokai Caryo - ', '2026-04-08 05:43:05'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:24:13'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-12 07:24:16'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:24:18'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-12 07:24:23'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:24:28'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-12 07:24:31'),
(0, 'system', 'Activated school year ID: 1', '2026-04-12 07:24:33'),
(0, 'system', 'Deactivated school year ID: 1', '2026-04-12 07:24:37'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:24:41'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-12 07:24:47'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:25:04'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-12 07:25:04'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:25:47'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-12 07:26:00'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:27:25'),
(0, 'system', 'Activated school year ID: 1', '2026-04-12 07:28:47'),
(0, 'system', 'Activated school year ID: 2', '2026-04-12 07:28:50'),
(0, 'system', 'Activated school year ID: 1', '2026-04-12 07:28:53'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Monday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-04-12 07:30:28'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Tuesday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-04-12 07:31:12'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Wednesday, 07:00-08:00, Glenilyn  Manugid, Room Room104', '2026-04-12 07:31:53'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Tuesday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-04-12 07:43:10'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Wednesday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-04-12 07:44:08'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-04-12 08:03:52'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Tuesday, 07:00-08:30, Glenilyn  Manugid, Room Room101', '2026-04-12 08:04:23'),
(0, 'ADM1234567', 'Imported admin: Required Required', '2026-04-12 08:45:49'),
(0, 'ADM1234567', 'Imported instructor: Nyark Bebot', '2026-04-12 09:07:40'),
(0, 'system', 'Imported student: Sample Student', '2026-04-12 09:22:30'),
(0, 'ADM1234567', 'Updated admin: Yokaii Caryo - ', '2026-04-12 09:38:43'),
(0, 'ADM1234567', 'Updated admin: Yokai Caryo - ', '2026-04-12 09:42:49'),
(0, 'ADM1234567', 'Deleted admin: Yokaii Caryo', '2026-04-12 09:42:55'),
(0, 'ADM1234567', 'Deleted instructor: Nyark Bebot', '2026-04-12 09:47:34'),
(0, 'ADM1234568', 'Updated instructor: Tashiii Ryo', '2026-04-12 10:14:00'),
(0, 'ADM1234568', 'Updated instructor: Tashiii Ryo', '2026-04-12 10:14:00'),
(0, 'ADM1234568', 'Updated instructor:  ', '2026-04-12 10:20:26'),
(0, 'ADM1234568', 'Deleted instructor: Tashiii Ryo', '2026-04-12 10:20:26'),
(0, 'ADM1234568', 'Updated instructor:  ', '2026-04-12 10:20:33'),
(0, 'ADM1234568', 'Deleted instructor: Tashiii Ryo', '2026-04-12 10:20:33'),
(0, 'ADM1234568', 'Updated instructor:  ', '2026-04-12 10:23:38'),
(0, 'ADM1234568', 'Deleted instructor: Tashiii Ryo', '2026-04-12 10:23:38'),
(0, 'ADM1234568', 'Updated instructor:  ', '2026-04-12 10:23:43'),
(0, 'ADM1234568', 'Added instructor: 12-1234 sample - laoa', '2026-04-12 10:36:20'),
(0, 'ADM1234568', 'Updated instructor: samples laoa', '2026-04-12 10:36:31'),
(0, 'ADM1234568', 'Deleted instructor: samples laoa', '2026-04-12 10:36:37'),
(0, 'ADM1234568', 'Added instructor: 12-1234 Teacher - Sample', '2026-04-12 10:42:50'),
(0, 'ADM1234568', 'Updated instructor: Teacherr Sample', '2026-04-12 10:45:59'),
(0, 'ADM1234568', 'Updated instructor: Teacher Sample', '2026-04-12 10:47:07'),
(0, 'ADM1234568', 'Updated instructor: Teacherr Sample', '2026-04-12 10:47:31'),
(0, 'ADM1234568', 'Updated instructor: Teacher Sample', '2026-04-12 10:47:57'),
(0, 'ADM1234568', 'Added instructor: 12-3344 Loasdas - l1', '2026-04-12 10:48:22'),
(0, 'ADM1234568', 'Deleted instructor: Loasdas l1', '2026-04-12 10:49:18'),
(0, 'ADM1234568', 'Added instructor: 12-9888 asdas - 0asd9as', '2026-04-12 10:49:42'),
(0, 'ADM1234568', 'Deleted instructor: asdas 0asd9as', '2026-04-12 10:51:44'),
(0, 'ADM1234568', 'Added instructor: 12-1235 asldasj - wse', '2026-04-12 10:52:05'),
(0, 'ADM1234568', 'Deleted instructor: asldasj wse', '2026-04-12 10:52:11'),
(0, 'ADM1234568', 'Imported instructor: Nyark Bebot', '2026-04-12 10:55:08'),
(0, 'ADM1234568', 'Deleted instructor: Nyark Bebot', '2026-04-12 10:55:14'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-12 11:06:29'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-12 11:06:48'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher - Capstone Project 1, Contact Center', '2026-04-12 11:07:02'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher', '2026-04-12 11:07:02'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-12 11:08:06'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher - Capstone Project 1, Capstone Project 2, Contact Center, Information Systems Planning', '2026-04-12 11:08:18'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher', '2026-04-12 11:08:18'),
(0, 'Unknown', 'Opened Assignment Modal: Manugid, Glenilyn ', '2026-04-12 11:09:16'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn  - Capstone Project 1, Capstone Project 2, Contact Center, Information Systems Planning, Internship/OJT/Practicum , Principles of Teaching, Web Application, Web Development', '2026-04-12 11:09:30'),
(0, 'Unknown', 'Updated Assignments: Manugid, Glenilyn ', '2026-04-12 11:09:30'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-12 11:09:33'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher - Capstone Project 1, Capstone Project 2, Contact Center, Information Systems Planning, Internship/OJT/Practicum , Principles of Teaching, Web Application, Web Development', '2026-04-12 11:09:48'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher', '2026-04-12 11:09:48'),
(0, 'system', 'Added schedule for Internship/OJT/Practicum , BSIS 4-A, Day Monday, 09:30-11:30, Teacher Sample, Room Room101', '2026-04-12 11:10:32'),
(0, 'system', 'Imported student: Required Required', '2026-04-12 11:20:37'),
(0, 'system', 'Updated student: Requireds Required - ', '2026-04-12 11:32:46'),
(0, 'system', 'Deleted student: Requireds Required', '2026-04-12 11:32:52'),
(0, 'ADM1234567', 'Deleted admin: JOSEPH LAO', '2026-04-12 13:04:20'),
(0, 'ADM1234568', 'Deleted admin: JOSEPH LAO', '2026-04-12 13:11:42'),
(0, 'ADM1234568', 'Deleted admin: JOSEPH LAO', '2026-04-12 13:16:56'),
(0, 'ADM1234568', 'Added admin: JOSEPH LAO - ', '2026-04-12 13:17:38'),
(0, 'ADM1234568', 'Deleted admin: JOSEPH LAO', '2026-04-12 13:26:04'),
(0, 'ADM1234568', 'Added admin: Kari Law - ', '2026-04-12 13:26:31'),
(0, 'ADM1234568', 'Added admin: JOSEPH LAO - ', '2026-04-12 13:34:38'),
(0, 'ADM1234567', 'Deleted admin: JOSEPH LAO', '2026-04-12 14:01:01'),
(0, 'ADM1234567', 'Added instructor: 12-8764 JOSEPH - LAO', '2026-04-12 14:01:26'),
(0, 'ADM1234567', 'Deleted instructor: JOSEPH LAO', '2026-04-12 14:03:21'),
(0, 'ADM1234567', 'Imported instructor: Nyark Bebot', '2026-04-12 14:04:25'),
(0, 'ADM1234567', 'Deleted instructor: Nyark Bebot', '2026-04-12 14:07:11'),
(0, 'system', 'Added student: JOSEPH LAO - ', '2026-04-12 14:14:53'),
(0, 'system', 'Deleted student: JOSEPH LAO', '2026-04-12 14:15:47'),
(0, 'system', 'Added student: JOSEPH LAO', '2026-04-12 14:16:08'),
(0, 'system', 'Activated school year ID: 2', '2026-04-15 02:38:05'),
(0, 'system', 'Activated school year ID: 1', '2026-04-15 02:38:08'),
(0, 'system', 'Activated school year ID: 2', '2026-04-15 03:07:25'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-15 03:07:29'),
(0, 'system', 'Activated school year ID: 1', '2026-04-15 03:07:32'),
(0, 'system', 'Activated school year ID: 2', '2026-04-15 03:07:45'),
(0, 'system', 'Deactivated school year ID: 2', '2026-04-15 03:08:04'),
(0, 'system', 'Activated school year ID: 1', '2026-04-15 03:08:12'),
(0, 'system', 'Added school year: 2027-2028', '2026-04-15 03:10:53'),
(0, 'system', 'Deactivated school year ID: 1', '2026-04-15 03:11:01'),
(0, 'system', 'Activated school year ID: 1', '2026-04-15 03:11:29'),
(0, 'system', 'Activated school year ID: 5', '2026-04-15 03:38:12'),
(0, 'system', 'Activated school year ID: 1', '2026-04-15 03:39:25'),
(0, 'system', 'Added Section: BSIS 1-C - Course: Bachelor of Science in Information Systems', '2026-04-15 03:40:42'),
(0, 'system', 'Deleted Section: BSIS 1-C - Course: Bachelor of Science in Information Systems', '2026-04-15 03:40:45'),
(0, 'system', 'Added school year: 2019-2020', '2026-04-15 03:43:18'),
(0, 'system', 'Deleted school year: 2019-2020', '2026-04-15 03:43:23'),
(0, 'system', 'Activated school year ID: 5', '2026-04-15 03:58:45'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-15 03:59:30'),
(0, 'system', 'Added Section: BSIS 1-A - Course: Bachelor of Science in Information Systems', '2026-04-15 03:59:32'),
(0, 'system', 'Added Section: BSIS 4-B - Course: Bachelor of Science in Information Systems', '2026-04-15 03:59:41'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-15 03:59:45'),
(0, 'system', 'Added Section: BSIS 4-B - Course: Bachelor of Science in Information Systems', '2026-04-15 03:59:48'),
(0, 'system', 'Added Section: BSIS 1-B - Course: Bachelor of Science in Information Systems', '2026-04-15 04:00:06'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-15 04:04:33'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher - Capstone Project 1', '2026-04-15 04:04:46'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher', '2026-04-15 04:04:46'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-08:30, Teacher Sample, Room Room101', '2026-04-15 04:05:18'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Tuesday, 07:00-08:30, Teacher Sample, Room Room101', '2026-04-15 04:15:54'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-15 04:18:20'),
(0, 'system', 'Activated school year ID: 2', '2026-04-15 04:24:33'),
(0, 'system', 'Activated school year ID: 5', '2026-04-15 04:24:57'),
(0, 'system', 'Added school year: 2028-2029', '2026-04-15 04:25:33'),
(0, 'system', 'Activated school year ID: 7', '2026-04-15 04:26:01'),
(0, 'system', 'Activated school year ID: 1', '2026-04-15 04:29:40'),
(0, 'system', 'Deleted school year: 2028-2029', '2026-04-15 04:29:46'),
(0, 'system', 'Deleted school year: 2025-2026', '2026-04-15 04:30:00'),
(0, 'system', 'Activated school year ID: 2', '2026-04-15 04:30:07'),
(0, 'system', 'Added school year: 2028-2029', '2026-04-15 04:50:06'),
(0, 'system', 'Activated school year ID: 8', '2026-04-15 04:50:26'),
(0, 'system', 'Activated school year ID: 2', '2026-04-15 04:51:15'),
(0, 'system', 'Deleted course: BSAIS - Bachelor of Science in Accounting Information Systems', '2026-04-15 04:51:24'),
(0, 'system', 'Deleted course: BSIS - Bachelor of Science in Information Systems', '2026-04-15 04:51:29'),
(0, 'system', 'Deleted course: BSAIS - Bachelor of Science in Accounting Information Systems', '2026-04-15 04:51:33'),
(0, 'system', 'Deleted course: BSIS - Bachelor of Science in Information Systems', '2026-04-15 04:51:37'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-15 04:53:18'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-15 04:53:33'),
(0, 'system', 'Activated school year ID: 8', '2026-04-15 04:53:52'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-15 04:54:39'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher - Capstone Project 1', '2026-04-15 04:54:49'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher', '2026-04-15 04:54:49'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-15 04:54:59'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-08:30, Teacher Sample, Room Room101', '2026-04-15 04:55:24'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Tuesday, 07:00-08:30, Teacher Sample, Room Room101', '2026-04-15 04:55:44'),
(0, 'system', 'Deleted school year: 2028-2029', '2026-04-15 05:06:56'),
(0, 'system', 'Added school year: 2028-2029', '2026-04-15 05:07:07'),
(0, 'system', 'Activated school year ID: 9', '2026-04-15 05:07:11'),
(0, 'Unknown', 'Opened Assignment Modal: Sample, Teacher', '2026-04-15 05:07:50'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher - Capstone Project 1', '2026-04-15 05:08:02'),
(0, 'Unknown', 'Updated Assignments: Sample, Teacher', '2026-04-15 05:08:02'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-15 05:08:12'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-07:30, Teacher Sample, Room Room101', '2026-04-15 05:08:33'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 07:00-08:30, Teacher Sample, Room Room101', '2026-04-15 05:09:24'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Tuesday, 07:00-08:30, Teacher Sample, Room Room101', '2026-04-15 05:09:41'),
(0, 'system', 'Added schedule for Capstone Project 1, BSIS 4-A, Day Monday, 10:00-11:30, Teacher Sample, Room Room101', '2026-04-15 05:11:58'),
(0, 'system', 'Activated school year ID: 5', '2026-04-15 05:19:08'),
(0, 'system', 'Activated school year ID: 9', '2026-04-15 05:19:12'),
(0, 'system', 'Deleted school year: 2028-2029', '2026-04-15 05:19:40'),
(0, 'system', 'Added school year: 2028-2029', '2026-04-15 05:19:46'),
(0, 'system', 'Activated school year ID: 10', '2026-04-15 05:19:57'),
(0, 'system', 'Updated student: Student User - ', '2026-04-16 09:08:15'),
(0, 'system', 'Updated student: Student User', '2026-04-16 09:09:06'),
(0, 'system', 'Deleted student: Sample Student', '2026-04-16 09:09:15'),
(0, 'system', 'Deleted student: JOSEPH LAO', '2026-04-16 09:09:19'),
(0, 'ADM1234567', 'Updated instructor: Teacher User', '2026-04-16 09:09:36'),
(0, 'ADM1234567', 'Updated admin: Mulong Admin - ', '2026-04-16 09:09:58'),
(0, 'ADM1234567', 'Deleted admin: Yokai Caryo', '2026-04-16 09:10:05'),
(0, 'ADM1234567', 'Updated admin: Mulong Admin - ', '2026-04-16 09:10:16'),
(0, 'system', 'Added Section: BSAIS 4-A - Course: Bachelor of Science in Accounting Information Systems', '2026-04-17 01:45:59'),
(0, 'Unknown', 'Opened Assignment Modal: User, Teacherr', '2026-04-17 01:46:10'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr - KOKOFIL, Outdoor Recreation, Technical Writing', '2026-04-17 01:46:25'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr', '2026-04-17 01:46:25'),
(0, 'Unknown', 'Opened Assignment Modal: User, Teacherr', '2026-04-17 01:46:34'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr - KOKOFIL, Outdoor Recreation, Technical Writing', '2026-04-17 01:46:44'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr', '2026-04-17 01:46:44'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-17 01:47:21'),
(0, 'system', 'Activated school year ID: 5', '2026-04-17 02:02:57'),
(0, 'system', 'Activated school year ID: 10', '2026-04-17 02:03:01'),
(0, 'system', 'Activated school year ID: 2', '2026-04-17 02:03:17'),
(0, 'Unknown', 'Opened Assignment Modal: User, Teacherr', '2026-04-17 02:03:34'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr - Computer Programming, Data Structure and Algorithm, Fundamentals of information System, Mathematics in Modern World', '2026-04-17 02:03:52'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr', '2026-04-17 02:03:52'),
(0, 'system', 'Activated school year ID: 5', '2026-04-17 02:07:12'),
(0, 'system', 'Deleted course: BSAIS - Bachelor of Science in Accounting Information Systems', '2026-04-17 02:07:16'),
(0, 'system', 'Deleted course: BSIS - Bachelor of Science in Information Systems', '2026-04-17 02:07:20'),
(0, 'system', 'Activated school year ID: 2', '2026-04-17 02:08:18'),
(0, 'system', 'Activated school year ID: 5', '2026-04-17 02:14:01'),
(0, 'system', 'Added Section: BSIS 4-A - Course: Bachelor of Science in Information Systems', '2026-04-17 02:28:00'),
(0, 'Unknown', 'Opened Assignment Modal: User, Teacherr', '2026-04-17 03:12:15'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr - Computer Programing', '2026-04-17 03:12:27'),
(0, 'Unknown', 'Updated Assignments: User, Teacherr', '2026-04-17 03:12:27'),
(0, 'system', 'Added schedule for Computer Programing, BSIS 4-A, Day Wednesday, 07:00-08:30, Teacherr User, Room Comlab1', '2026-04-17 03:13:22'),
(0, 'system', 'Added schedule for Computer Programing, BSIS 4-A, Day Thursday, 07:00-08:30, Teacherr User, Room Comlab1', '2026-04-17 03:13:40'),
(0, 'system', 'Activated school year ID: 2', '2026-04-17 03:24:23'),
(0, 'system', 'Activated school year ID: 5', '2026-04-17 03:24:33'),
(0, 'system', 'Deleted course: BSIS - Bachelor of Science in Information Systems', '2026-04-17 03:25:09'),
(0, 'system', 'Deleted course: BSAIS - Bachelor of Science in Accounting Information Systems', '2026-04-17 03:25:13'),
(0, 'system', 'Deleted course: HRS - Hotel and Restaurant Services', '2026-04-17 03:25:16'),
(0, 'system', 'Activated school year ID: 2', '2026-04-17 03:25:41'),
(0, 'system', 'Activated school year ID: 5', '2026-04-17 03:27:55'),
(0, 'system', 'Deleted school year: 2028-2029', '2026-04-17 03:29:58'),
(0, 'system', 'Deleted school year: 2027-2028', '2026-04-17 03:30:04'),
(0, 'system', 'Activated school year ID: 2', '2026-04-17 03:30:09'),
(0, 'system', 'Added school year: 2027-2028', '2026-04-17 03:30:27'),
(0, 'system', 'Activated school year ID: 11', '2026-04-17 03:30:40'),
(0, 'system', 'Deleted course: BSIS - Bachelor of Science in Information Systems', '2026-04-17 03:40:22'),
(0, 'system', 'Deleted course: BSAIS - Bachelor of Science in Accounting Information Systems', '2026-04-17 03:40:26'),
(0, 'system', 'Deleted course: HRS - Hotel and Restaurant Services', '2026-04-17 03:40:29'),
(0, 'system', 'Activated school year ID: 2', '2026-04-17 03:40:40'),
(0, 'system', 'Activated school year ID: 11', '2026-04-17 03:41:06');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` int(11) NOT NULL,
  `admID` varchar(20) NOT NULL,
  `Firstname` varchar(50) NOT NULL,
  `Lastname` varchar(50) NOT NULL,
  `Middlename` varchar(50) DEFAULT NULL,
  `Suffix` char(10) DEFAULT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Photo` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `admID`, `Firstname`, `Lastname`, `Middlename`, `Suffix`, `Email`, `Password`, `Photo`) VALUES
(16, 'ADM1234567', 'Mulong', 'Admin', 'I', '', 'tokyoathena@gmail.com', '$2y$10$QuPyhWun/8UWXNt.LwF8G.ivPbd9OqLG7GZOeJ3TDJJ5YHw/qgwue', 0x75706c6f6164732f363965303962343332636137375f30313433346132332d643730362d346335302d613237332d3638393532626362303530352e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `classschedules`
--

CREATE TABLE `classschedules` (
  `ScheduleID` int(11) NOT NULL,
  `SectionID` int(11) NOT NULL,
  `CurriculumID` int(11) NOT NULL,
  `instructorID` int(11) NOT NULL,
  `RoomID` int(11) DEFAULT NULL,
  `DayOfWeek` varchar(20) NOT NULL,
  `StartTime` time(6) NOT NULL,
  `EndTime` time(6) NOT NULL,
  `IsMakeup` tinyint(1) DEFAULT 0,
  `ExpireAt` datetime DEFAULT NULL,
  `ClassType` enum('Lecture','Activity','Quiz') NOT NULL,
  `IsOnline` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classschedules`
--

INSERT INTO `classschedules` (`ScheduleID`, `SectionID`, `CurriculumID`, `instructorID`, `RoomID`, `DayOfWeek`, `StartTime`, `EndTime`, `IsMakeup`, `ExpireAt`, `ClassType`, `IsOnline`) VALUES
(101, 184, 38, 5, 10, 'Thursday', '08:00:00.000000', '11:00:00.000000', 0, NULL, 'Lecture', 0),
(108, 182, 44, 5, 1, 'Monday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(109, 182, 44, 5, 1, 'Tuesday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(110, 182, 43, 11, 1, 'Monday', '09:30:00.000000', '11:30:00.000000', 0, NULL, 'Lecture', 0),
(111, 239, 77, 11, 1, 'Monday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(112, 239, 77, 11, 1, 'Tuesday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(113, 246, 133, 11, 1, 'Monday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(114, 246, 133, 11, 1, 'Tuesday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(116, 247, 147, 11, 1, 'Monday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(118, 247, 147, 11, 1, 'Monday', '10:00:00.000000', '11:30:00.000000', 0, NULL, 'Lecture', 0),
(119, 250, 171, 11, 3, 'Wednesday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0),
(120, 250, 171, 11, 3, 'Thursday', '07:00:00.000000', '08:30:00.000000', 0, NULL, 'Lecture', 0);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `CourseID` int(11) NOT NULL,
  `SchoolYearID` int(11) NOT NULL,
  `CourseCode` varchar(20) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `NoOfYears` int(11) NOT NULL,
  `NoOfSemesters` int(11) NOT NULL,
  `YearLevelID` int(11) DEFAULT NULL,
  `SemesterID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`CourseID`, `SchoolYearID`, `CourseCode`, `CourseName`, `NoOfYears`, `NoOfSemesters`, `YearLevelID`, `SemesterID`) VALUES
(1, 1, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(9, 2, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(11, 1, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(12, 2, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(13, 2, 'HRS', 'Hotel and Restaurant Services', 6, 2, NULL, NULL),
(25, 7, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(26, 7, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(31, 8, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(32, 8, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(33, 9, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(34, 9, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(35, 10, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(36, 10, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(40, 5, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(41, 5, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(42, 5, 'HRS', 'Hotel and Restaurant Services', 6, 2, NULL, NULL),
(46, 11, 'BSIS', 'Bachelor of Science in Information Systems', 8, 2, NULL, NULL),
(47, 11, 'BSAIS', 'Bachelor of Science in Accounting Information Systems', 8, 2, NULL, NULL),
(48, 11, 'HRS', 'Hotel and Restaurant Services', 6, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `curriculum`
--

CREATE TABLE `curriculum` (
  `CurriculumID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `YearLevelID` int(11) NOT NULL,
  `SemesterID` int(11) NOT NULL,
  `SubjectID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `curriculum`
--

INSERT INTO `curriculum` (`CurriculumID`, `CourseID`, `YearLevelID`, `SemesterID`, `SubjectID`) VALUES
(30, 1, 1, 1, 24),
(32, 1, 8, 1, 26),
(33, 1, 8, 1, 27),
(34, 1, 8, 2, 28),
(35, 1, 8, 2, 29),
(36, 1, 8, 2, 30),
(37, 1, 8, 2, 31),
(38, 1, 8, 2, 32),
(39, 1, 8, 2, 33),
(40, 1, 8, 2, 34),
(41, 1, 8, 2, 35),
(42, 1, 8, 2, 36),
(43, 1, 8, 1, 37),
(44, 1, 8, 1, 38),
(67, 5, 6, 1, 61),
(26, 9, 1, 1, 20),
(27, 9, 1, 1, 21),
(28, 9, 1, 1, 22),
(31, 9, 1, 2, 25),
(45, 9, 1, 1, 39),
(46, 9, 1, 1, 40),
(47, 9, 1, 1, 41),
(48, 9, 1, 1, 42),
(49, 9, 1, 1, 43),
(50, 9, 1, 2, 44),
(51, 9, 1, 2, 45),
(52, 9, 1, 2, 46),
(53, 9, 1, 2, 47),
(54, 9, 1, 2, 48),
(64, 9, 6, 1, 58),
(168, 9, 8, 1, 162),
(169, 9, 8, 1, 163),
(172, 9, 8, 1, 166),
(173, 9, 8, 2, 167),
(55, 11, 1, 1, 49),
(56, 11, 1, 1, 50),
(57, 11, 1, 1, 51),
(58, 11, 1, 2, 52),
(59, 11, 1, 2, 53),
(60, 11, 1, 2, 54),
(70, 23, 8, 2, 64),
(71, 23, 8, 2, 65),
(72, 23, 8, 2, 66),
(73, 23, 8, 2, 67),
(74, 23, 8, 2, 68),
(75, 23, 8, 2, 69),
(76, 23, 8, 1, 70),
(77, 23, 8, 1, 71),
(78, 24, 1, 1, 72),
(79, 24, 1, 1, 73),
(80, 24, 1, 1, 74),
(81, 24, 1, 2, 75),
(82, 24, 1, 2, 76),
(83, 24, 1, 2, 77),
(84, 25, 8, 2, 78),
(85, 25, 8, 2, 79),
(86, 25, 8, 2, 80),
(87, 25, 8, 2, 81),
(88, 25, 8, 2, 82),
(89, 25, 8, 2, 83),
(90, 25, 8, 1, 84),
(91, 25, 8, 1, 85),
(92, 26, 1, 1, 86),
(93, 26, 1, 1, 87),
(94, 26, 1, 1, 88),
(95, 26, 1, 2, 89),
(96, 26, 1, 2, 90),
(97, 26, 1, 2, 91),
(98, 27, 8, 2, 92),
(99, 27, 8, 2, 93),
(100, 27, 8, 2, 94),
(101, 27, 8, 2, 95),
(102, 27, 8, 2, 96),
(103, 27, 8, 2, 97),
(104, 27, 8, 1, 98),
(105, 27, 8, 1, 99),
(106, 28, 1, 1, 100),
(107, 28, 1, 1, 101),
(108, 28, 1, 1, 102),
(109, 28, 1, 2, 103),
(110, 28, 1, 2, 104),
(111, 28, 1, 2, 105),
(112, 29, 8, 2, 106),
(113, 29, 8, 2, 107),
(114, 29, 8, 2, 108),
(115, 29, 8, 2, 109),
(116, 29, 8, 2, 110),
(117, 29, 8, 2, 111),
(118, 29, 8, 1, 112),
(119, 29, 8, 1, 113),
(120, 30, 1, 1, 114),
(121, 30, 1, 1, 115),
(122, 30, 1, 1, 116),
(123, 30, 1, 2, 117),
(124, 30, 1, 2, 118),
(125, 30, 1, 2, 119),
(126, 31, 8, 2, 120),
(127, 31, 8, 2, 121),
(128, 31, 8, 2, 122),
(129, 31, 8, 2, 123),
(130, 31, 8, 2, 124),
(131, 31, 8, 2, 125),
(132, 31, 8, 1, 126),
(133, 31, 8, 1, 127),
(134, 32, 1, 1, 128),
(135, 32, 1, 1, 129),
(136, 32, 1, 1, 130),
(137, 32, 1, 2, 131),
(138, 32, 1, 2, 132),
(139, 32, 1, 2, 133),
(140, 33, 8, 2, 134),
(141, 33, 8, 2, 135),
(142, 33, 8, 2, 136),
(143, 33, 8, 2, 137),
(144, 33, 8, 2, 138),
(145, 33, 8, 2, 139),
(146, 33, 8, 1, 140),
(147, 33, 8, 1, 141),
(148, 34, 1, 1, 142),
(149, 34, 1, 1, 143),
(150, 34, 1, 1, 144),
(151, 34, 1, 2, 145),
(152, 34, 1, 2, 146),
(153, 34, 1, 2, 147),
(154, 35, 8, 2, 148),
(155, 35, 8, 2, 149),
(156, 35, 8, 2, 150),
(157, 35, 8, 2, 151),
(158, 35, 8, 2, 152),
(159, 35, 8, 2, 153),
(160, 35, 8, 1, 154),
(161, 35, 8, 1, 155),
(162, 36, 1, 1, 156),
(163, 36, 1, 1, 157),
(164, 36, 1, 1, 158),
(165, 36, 1, 2, 159),
(166, 36, 1, 2, 160),
(167, 36, 1, 2, 161),
(170, 37, 8, 1, 164),
(171, 37, 8, 1, 165),
(174, 43, 8, 1, 168),
(175, 43, 8, 2, 169),
(176, 46, 8, 1, 170),
(177, 46, 8, 2, 171);

-- --------------------------------------------------------

--
-- Table structure for table `instructor`
--

CREATE TABLE `instructor` (
  `instructorID` int(11) NOT NULL,
  `insID` varchar(20) DEFAULT NULL,
  `Firstname` varchar(50) NOT NULL,
  `Lastname` varchar(50) NOT NULL,
  `Middlename` varchar(50) DEFAULT NULL,
  `Suffix` char(10) DEFAULT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Photo` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor`
--

INSERT INTO `instructor` (`instructorID`, `insID`, `Firstname`, `Lastname`, `Middlename`, `Suffix`, `Email`, `Password`, `Photo`) VALUES
(5, NULL, 'Glenilyn ', 'Manugid', '', '', 'gmanugid@gmail.com', '$2y$10$h4C4v0ISFJU8XQNqyjnBzOaQflFztMqVdt/q2SmCsTd0eG2HmBd5a', ''),
(11, '12-1234', 'Teacherr', 'User', '', '', 'samplee@gmail.com', '$2y$10$dm2sl0ucygm85JgDgghOCeCtRssQdrCfpEcIIqhFyKNCOvybciype', 0x75706c6f6164732f363965306164373662346233315f646f776e6c6f61642e706e67);

-- --------------------------------------------------------

--
-- Table structure for table `makeup_requests`
--

CREATE TABLE `makeup_requests` (
  `RequestID` int(11) NOT NULL,
  `SectionID` int(11) NOT NULL,
  `CurriculumID` int(11) NOT NULL,
  `ClassType` enum('Lecture','Activity','Quiz') NOT NULL,
  `IsOnline` tinyint(1) DEFAULT 0,
  `InstructorID` int(11) NOT NULL,
  `RoomID` int(11) DEFAULT NULL,
  `DayOfWeek` varchar(15) NOT NULL,
  `StartTime` time NOT NULL,
  `EndTime` time NOT NULL,
  `MakeupDate` date NOT NULL,
  `Status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `RequestedBy` int(11) NOT NULL,
  `ReviewedBy` int(11) DEFAULT NULL,
  `ReviewedAt` datetime DEFAULT NULL,
  `Remarks` text DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp(),
  `NotificationSent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `NotificationID` int(11) NOT NULL,
  `InstructorID` int(11) NOT NULL,
  `StudentID` int(11) DEFAULT NULL,
  `Message` text NOT NULL,
  `IsRead` tinyint(1) DEFAULT 0,
  `CreatedAt` datetime DEFAULT current_timestamp(),
  `FilePath` varchar(255) DEFAULT NULL,
  `Response` enum('pending','agree','disagree') DEFAULT 'pending',
  `RespondedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `RoomID` int(11) NOT NULL,
  `RoomName` varchar(50) NOT NULL,
  `RoomTypeID` int(11) NOT NULL,
  `IsArchived` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`RoomID`, `RoomName`, `RoomTypeID`, `IsArchived`) VALUES
(1, 'Room101', 1, 0),
(3, 'Comlab1', 2, 0),
(6, 'Comlab2', 2, 0),
(7, 'Comlab3', 2, 0),
(8, 'Comlab4', 2, 0),
(9, 'Comlab5 - NTT Lab', 2, 0),
(10, 'Room104', 1, 0),
(11, 'Room105', 1, 0),
(12, 'Room106', 1, 0),
(13, 'Room107', 1, 0),
(14, 'Room108', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `roomtypes`
--

CREATE TABLE `roomtypes` (
  `RoomTypeID` int(11) NOT NULL,
  `RoomTypeName` varchar(50) NOT NULL,
  `IsArchived` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roomtypes`
--

INSERT INTO `roomtypes` (`RoomTypeID`, `RoomTypeName`, `IsArchived`) VALUES
(1, 'Lecture Room', 0),
(2, 'Computer Lab', 0),
(5, 'Science Lab', 0);

-- --------------------------------------------------------

--
-- Table structure for table `schoolyears`
--

CREATE TABLE `schoolyears` (
  `SchoolYearID` int(11) NOT NULL,
  `SchoolYearName` varchar(20) NOT NULL,
  `IsActive` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schoolyears`
--

INSERT INTO `schoolyears` (`SchoolYearID`, `SchoolYearName`, `IsActive`) VALUES
(2, '2026-2027', 0),
(11, '2027-2028', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `SectionID` int(11) NOT NULL,
  `SectionName` varchar(50) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `YearLevelID` int(11) NOT NULL,
  `SemesterID` int(11) DEFAULT NULL,
  `SchoolYearID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`SectionID`, `SectionName`, `CourseID`, `YearLevelID`, `SemesterID`, `SchoolYearID`) VALUES
(165, 'BSIS 1-A', 9, 1, 1, 2),
(166, 'BSIS 1-B', 9, 1, 1, 2),
(167, 'BSIS 1-A', 1, 1, 1, 1),
(168, 'BSIS 1-B', 1, 1, 1, 1),
(169, 'BSIS 1-A', 9, 1, 2, 2),
(170, 'BSIS 1-B', 9, 1, 2, 2),
(171, 'ASD 1-A', 4, 1, 1, 1),
(172, 'ASD 1-B', 4, 1, 1, 1),
(173, 'BSIS 2-A', 1, 6, 1, 1),
(174, 'HRM 1-A', 5, 1, 1, 1),
(175, 'HRM 1-A', 5, 1, 2, 1),
(182, 'BSIS 4-A', 1, 8, 1, 1),
(183, 'BSIS 4-B', 1, 8, 1, 1),
(184, 'BSIS 4-A', 1, 8, 2, 1),
(185, 'BSIS 1-A', 1, 1, 2, 1),
(186, 'BSIS 1-B', 1, 1, 2, 1),
(187, 'BSIS 4-B', 1, 8, 2, 1),
(188, 'BSIS 2-B', 1, 6, 1, 1),
(189, 'BSIS 2-A', 1, 6, 2, 1),
(190, 'BSIS 2-B', 1, 6, 2, 1),
(191, 'BSIS 3-A', 1, 7, 1, 1),
(192, 'BSIS 3-B', 1, 7, 1, 1),
(193, 'BSIS 3-A', 1, 7, 2, 1),
(194, 'BSIS 3-B', 1, 7, 2, 1),
(195, 'BSAIS 1-A', 11, 1, 1, 1),
(196, 'BSAIS 1-B', 11, 1, 1, 1),
(197, 'BSAIS 1-A', 11, 1, 2, 1),
(198, 'BSAIS 1-B', 11, 1, 2, 1),
(199, 'BSAIS 2-A', 11, 6, 1, 1),
(200, 'BSAIS 2-B', 11, 6, 1, 1),
(201, 'BSAIS 2-A', 11, 6, 2, 1),
(202, 'BSAIS 2-B', 11, 6, 2, 1),
(203, 'BSAIS 3-A', 11, 7, 1, 1),
(204, 'BSAIS 3-B', 11, 7, 1, 1),
(205, 'BSAIS 3-A', 11, 7, 2, 1),
(206, 'BSAIS 3-B', 11, 7, 2, 1),
(207, 'BSAIS 4-A', 11, 8, 1, 1),
(208, 'BSAIS 4-B', 11, 8, 1, 1),
(209, 'BSAIS 4-A', 11, 8, 2, 1),
(210, 'BSAIS 4-B', 11, 8, 2, 1),
(211, 'BSAIS 1-A', 12, 1, 1, 2),
(212, 'BSAIS 1-B', 12, 1, 1, 2),
(213, 'BSAIS 1-A', 12, 1, 2, 2),
(214, 'BSAIS 1-B', 12, 1, 2, 2),
(215, 'BSAIS 2-A', 12, 6, 1, 2),
(216, 'BSAIS 2-B', 12, 6, 1, 2),
(217, 'BSAIS 2-A', 12, 6, 2, 2),
(218, 'BSAIS 2-B', 12, 6, 2, 2),
(219, 'BSAIS 3-A', 12, 7, 1, 2),
(220, 'BSAIS 3-B', 12, 7, 1, 2),
(221, 'BSAIS 3-A', 12, 7, 2, 2),
(222, 'BSAIS 3-B', 12, 7, 2, 2),
(223, 'BSAIS 4-A', 12, 8, 1, 2),
(224, 'BSAIS 4-B', 12, 8, 1, 2),
(225, 'BSAIS 4-A', 12, 8, 2, 2),
(226, 'BSAIS 4-B', 12, 8, 2, 2),
(228, 'BSIS 2-A', 9, 6, 1, 2),
(235, 'BSAIS 3-C', 12, 7, 1, 2),
(236, 'BSAIS 3-D', 12, 7, 1, 2),
(239, 'BSIS 4-A', 23, 8, 1, 5),
(240, 'BSIS 1-A', 23, 1, 1, 5),
(241, 'BSIS 4-B', 23, 8, 1, 5),
(242, 'BSIS 4-A', 23, 8, 2, 5),
(243, 'BSIS 4-B', 23, 8, 2, 5),
(244, 'BSIS 1-B', 23, 1, 1, 5),
(245, 'BSIS 4-A', 9, 8, 1, 2),
(246, 'BSIS 4-A', 31, 8, 1, 8),
(247, 'BSIS 4-A', 33, 8, 1, 9),
(248, 'BSAIS 4-A', 36, 8, 1, 10),
(249, 'BSIS 4-A', 35, 8, 1, 10),
(250, 'BSIS 4-A', 37, 8, 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `SemesterID` int(11) NOT NULL,
  `SemesterName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`SemesterID`, `SemesterName`) VALUES
(1, '1st Semester'),
(2, '2nd Semester');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `studentID` int(11) NOT NULL,
  `maID` varchar(20) DEFAULT NULL,
  `Firstname` varchar(50) NOT NULL,
  `Lastname` varchar(50) NOT NULL,
  `Middlename` varchar(50) DEFAULT NULL,
  `Suffix` char(10) DEFAULT NULL,
  `Email` varchar(50) NOT NULL,
  `Course` varchar(50) NOT NULL,
  `Section` varchar(50) NOT NULL,
  `Year_lvl` int(11) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Photo` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`studentID`, `maID`, `Firstname`, `Lastname`, `Middlename`, `Suffix`, `Email`, `Course`, `Section`, `Year_lvl`, `Password`, `Photo`) VALUES
(44, 'MA1234567', 'Student', 'User', '', '', 'chos@gmail.com', 'BSIS', 'A', 4, '$2y$10$K4KxFW8jl/40biLTpsdE3eDewjI5JdvBlzxgf1DP4krU7uYMV5DFu', 0x75706c6f6164732f363965306136623137663265615f47656d696e695f47656e6572617465645f496d6167655f377266373567377266373567377266372e706e67);

-- --------------------------------------------------------

--
-- Table structure for table `student_notifications`
--

CREATE TABLE `student_notifications` (
  `NotificationID` int(11) NOT NULL,
  `StudentID` int(11) NOT NULL,
  `CurriculumID` int(11) DEFAULT NULL,
  `InstructorID` int(11) DEFAULT NULL,
  `Message` text NOT NULL,
  `StartTime` time DEFAULT NULL,
  `EndTime` time DEFAULT NULL,
  `DayOfWeek` varchar(10) DEFAULT NULL,
  `IsRead` tinyint(1) DEFAULT 0,
  `Response` enum('agree','disagree') DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `ClassType` enum('Lecture','Activity','Quiz') NOT NULL,
  `IsOnline` tinyint(1) NOT NULL DEFAULT 0,
  `RoomID` int(11) DEFAULT NULL,
  `SectionID` int(11) NOT NULL,
  `MakeupDate` date DEFAULT NULL,
  `IsRequested` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `SubjectID` int(11) NOT NULL,
  `SubjectCode` varchar(20) NOT NULL,
  `SubjectName` varchar(100) NOT NULL,
  `Units` int(11) NOT NULL,
  `RoomTypeID` int(11) NOT NULL,
  `ColorCode` varchar(7) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`SubjectID`, `SubjectCode`, `SubjectName`, `Units`, `RoomTypeID`, `ColorCode`, `CourseID`) VALUES
(166, 'CP1', 'Computer Programming 1', 3, 2, '#53bf2b', 9),
(167, 'CP2', 'Computer Programming 2', 3, 2, '#a32929', 9),
(170, 'CP1', 'Computer Programming 1', 3, 2, '#53bf2b', 46),
(171, 'CP2', 'Computer Programming 2', 3, 2, '#a32929', 46);

-- --------------------------------------------------------

--
-- Table structure for table `sysdiagrams`
--

CREATE TABLE `sysdiagrams` (
  `name` varchar(160) NOT NULL,
  `principal_id` int(11) NOT NULL,
  `diagram_id` int(11) NOT NULL,
  `version` int(11) DEFAULT NULL,
  `definition` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sysdiagrams`
--

INSERT INTO `sysdiagrams` (`name`, `principal_id`, `diagram_id`, `version`, `definition`) VALUES
('Diagram_0', 1, 1, 1, 0xefbfbdefbfbd11e0a1b11aefbfbd000000000000000000000000000000003e000300efbfbdefbfbd090006000000000000000000000002000000010000000000000000100000efbfbd00000001000000efbfbdefbfbdefbfbdefbfbd000000000000000002000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd000000efbfbdefbfbdefbfbdefbfbd0400000005000000060000000700000008000000090000000a0000000b0000000c0000000d0000000e0000000f000000100000001100000012000000130000001400000015000000160000001700000018000000190000001a0000001b0000001c0000001d0000001e0000001f000000200000002100000022000000230000002400000025000000260000002700000028000000290000002a0000002b0000002c0000002d0000002e0000002f000000300000003100000032000000330000003400000035000000360000003700000038000000390000003a0000003b0000003c0000003d0000003e0000003f000000400000004100000042000000430000004400000045000000460000004700000048000000490000004a0000004b0000004c0000004d0000004e0000004f000000500000005100000052000000530000005400000055000000560000005700000058000000590000005a0000005b0000005c0000005d0000005e0000005f000000600000006100000062000000630000006400000065000000660000006700000068000000690000006a0000006b0000006c0000006d0000006e0000006f000000700000007100000072000000730000007400000075000000760000007700000078000000790000007a0000007b0000007c0000007d0000007e0000007f000000efbfbd00000052006f006f007400200045006e00740072007900000000000000000000000000000000000000000000000000000000000000000000000000000000000000000016000500efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd0200000000000000000000000000000000000000000000000000000000000000500befbfbdefbfbd45efbfbd01efbfbd000000efbfbd0500000000000044006400730058004d004c00530074007200650061006d00000000000000000000000000000000000000000000000000000000000000000000000000000000001a000201efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd000000000000000000000000000000000000000000000000000000000000000000000000030000003b1101000000000053006300680065006d00610020005500440056002000440065006600610075006c00740000000000000000000000000000000000000000000000000000000000260002010100000003000000efbfbdefbfbdefbfbdefbfbd000000000000000000000000000000000000000000000000000000000000000000000000000000001600000000000000440053005200450046002d0053004300480045004d0041002d0043004f004e00540045004e0054005300000000000000000000000000000000000000000000002c000201efbfbdefbfbdefbfbdefbfbd04000000efbfbdefbfbdefbfbdefbfbd00000000000000000000000000000000000000000000000000000000000000000000000001000000efbfbd04000000000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbd000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd000000efbfbd000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd3c6464733e3c6469616772616d20666f6e74636c7369643d227b37374432433932442d373737392d313144382d393037302d3030303635423834304439437d22206d6f75736569636f6e636c7369643d227b30424533353230342d384639312d313143452d394445332d3030414130303442423835317d222064656661756c746c61796f75743d224d534444532e52656374696c696e656172222064656661756c746c696e65726f7574653d224d534444532e52656374696c696e656172222076657273696f6e3d223722206e6578746f626a6563743d22343722207363616c653d22313030222070616765627265616b616e63686f72783d2230222070616765627265616b616e63686f72793d2230222070616765627265616b73697a65783d2230222070616765627265616b73697a65793d223022207363726f6c6c6c6566743d222d323230353022207363726f6c6c746f703d223134353931222067726964783d22313530222067726964793d2231353022206d617267696e783d223530303022206d617267696e793d223530303022207a6f6f6d3d2237302220783d2231353835372220793d22313336353322206261636b636f6c6f723d222d32313437343833363433222064656661756c7470657273697374656e63653d223322205072696e74506167654e756d626572734d6f64653d223322205072696e744d617267696e546f703d223022205072696e744d617267696e426f74746f6d3d2236333522205072696e744d617267696e4c6566743d223022205072696e744d617267696e52696768743d223022206d61727175656573656c656374696f6e6d6f64653d223122206d6f757365706f696e7465723d22302220736e6170746f677269643d223122206175746f74797065616e6e6f746174696f6e3d2231222073686f777363726f6c6c626172733d223122207669657770616765627265616b733d22302220646f6e6f74666f726365636f6e6e6563746f7273626568696e647368617065733d223122206261636b70696374757265636c7369643d227b30303030303030302d303030302d303030302d303030302d3030303030303030303030307d223e3c666f6e743e3c646473786d6c6f626a65637473747265616d777261707065722062696e6172793d22303030303038303033303030303030303030303230303030222f3e3c2f666f6e743e3c6d6f75736569636f6e3e3c646473786d6c6f626a65637473747265616d777261707065722062696e6172793d2236633734303030303030303030303030222f3e3c2f6d6f75736569636f6e3e3c2f6469616772616d3e3c6c61796f75746d616e616765723e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d227363685f6c6162656c735f76697369626c65222076616c75653d22302220766172747970653d223131222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746d616e616765723e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22436f757273657322206c6566743d22363435302220746f703d223736353022206c6f676963616c69643d22312220636f6e74726f6c69643d223122206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223735383422206865696768743d223637373922206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22323134333334313230383030303030306130316430303030376231613030303037383536333431323037303030303030313430313030303034333030366630303735303037323030373330303635303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030353030303030303534303030303030326330303030303032633030303030303263303030303030333430303030303030303030303030303030303030303030613031643030303037623161303030303030303030303030326430313030303030393030303030303063303030303030303730303030303031633031303030303634303530303030373430343030303039383033303030303838303430303030326130333030303032653034303030306332303630303030313030343030303063323036303030303865303830303030646330353030303030303030303030303031303030303030366231663030303064383133303030303030303030303030303730303030303030373030303030303032303030303030303230303030303031633031303030303034313030303030303030303030303030313030303030306639316230303030613530623030303030303030303030303034303030303030303430303030303030323030303030303032303030303030316330313030303032653065303030303031303030303030303030303030303066393162303030306433303230303030303030303030303030303030303030303030303030303030303230303030303030323030303030303163303130303030326530653030303030303030303030303030303030303030646334623030303062313231303030303030303030303030303030303030303030643030303030303034303030303030303430303030303031633031303030303265306530303030633231303030303035303061303030303738353633343132303430303030303035383030303030303031303030303030303130303030303030623030303030303030303030303030303130303030303030323030303030303033303030303030303430303030303030353030303030303036303030303030303730303030303030383030303030303039303030303030306130303030303030343030303030303634303036323030366630303030303030383030303030303433303036663030373530303732303037333030363530303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313338302c312c313134302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c343130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c333633302c31322c343239302c31312c323634302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22437572726963756c756d22206c6566743d222d373830302220746f703d223937353022206c6f676963616c69643d22322220636f6e74726f6c69643d223222206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223731333122206865696768743d223535363922206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22323134333334313230383030303030306462316230303030633131353030303037383536333431323037303030303030313430313030303034333030373530303732303037323030363930303633303037353030366330303735303036643030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030353030303030303534303030303030326330303030303032633030303030303263303030303030333430303030303030303030303030303030303030303030646231623030303063313135303030303030303030303030326430313030303030373030303030303063303030303030303730303030303031633031303030303238303530303030623630333030303039383033303030303838303430303030326130333030303032653034303030306332303630303030313030343030303063323036303030303865303830303030646330353030303030303030303030303031303030303030366231663030303036663066303030303030303030303030303530303030303030353030303030303032303030303030303230303030303031633031303030303034313030303030303030303030303030313030303030306639316230303030643930643030303030303030303030303035303030303030303530303030303030323030303030303032303030303030316330313030303032653065303030303031303030303030303030303030303066393162303030306433303230303030303030303030303030303030303030303030303030303030303230303030303030323030303030303163303130303030326530653030303030303030303030303030303030303030646334623030303062313231303030303030303030303030303030303030303030643030303030303034303030303030303430303030303031633031303030303265306530303030633231303030303035303061303030303738353633343132303430303030303035653030303030303031303030303030303130303030303030623030303030303030303030303030303130303030303030323030303030303033303030303030303430303030303030353030303030303036303030303030303730303030303030383030303030303039303030303030306130303030303030343030303030303634303036323030366630303030303030623030303030303433303037353030373230303732303036393030363330303735303036633030373530303664303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c3935302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c343130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c333633302c31322c343239302c31312c323634302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303433303037353030373230303732303036393030363330303735303036633030373530303566303035663030343330303666303037353030373230303733303035663030356630303334303033353030343630303333303033363030333530303434303033333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f437572726963756c755f5f436f7572735f5f343546333635443327206265747765656e2027436f75727365732720616e642027437572726963756c756d2722206c6566743d222d3936392220746f703d22313038343322206c6f676963616c69643d22332220636f6e74726f6c69643d223322206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223737313922206865696768743d2238313522206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e393931373933383631383038362220636f6e74726f6c69643d2234222077696474683d223437383722206865696768743d223333352220736964653d223122206265686176696f723d2233222068696d65747269633d223335353822206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d223439372220793d223131343235222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223122206465737469643d22322220736f75726365617474616368706f696e743d22313434222064657374617474616368706f696e743d2231313122207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d22363435302220793d223131323530222f3e3c706f696e7420783d222d3636392220793d223131323530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030343062396433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d223439372220746f703d22313134323522206c6f676963616c69643d22342220636f6e74726f6c69643d223422206d617374657269643d2233222068696e74313d2230222068696e74323d2230222077696474683d223437383722206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030623331323030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303034333030373530303732303037323030363930303633303037353030366330303735303035663030356630303433303036663030373530303732303037333030356630303566303033343030333530303436303033333030333630303335303034343030333330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22526f6f6d547970657322206c6566743d222d383430302220746f703d22323934303022206c6f676963616c69643d22352220636f6e74726f6c69643d223522206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223736313022206865696768743d223337353422206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223231343333343132303830303030303062613164303030306161306530303030373835363334313230373030303030303134303130303030353230303666303036663030366430303534303037393030373030303635303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303530303030303035343030303030303263303030303030326330303030303032633030303030303334303030303030303030303030303030303030303030306261316430303030616130653030303030303030303030303264303130303030303730303030303030633030303030303037303030303030316330313030303063383035303030303161303430303030393830333030303038383034303030303261303330303030326530343030303063323036303030303130303430303030633230363030303038653038303030306463303530303030303030303030303030313030303030303662316630303030643230383030303030303030303030303032303030303030303230303030303030323030303030303032303030303030316330313030303030343130303030303030303030303030303130303030303066393162303030303038303530303030303030303030303030313030303030303031303030303030303230303030303030323030303030303163303130303030326530653030303030313030303030303030303030303030663931623030303064333032303030303030303030303030303030303030303030303030303030303032303030303030303230303030303031633031303030303265306530303030303030303030303030303030303030306463346230303030623132313030303030303030303030303030303030303030306430303030303030343030303030303034303030303030316330313030303032653065303030306332313030303030353030613030303037383536333431323034303030303030356330303030303030313030303030303031303030303030306230303030303030303030303030303031303030303030303230303030303030333030303030303034303030303030303530303030303030363030303030303037303030303030303830303030303030393030303030303061303030303030303430303030303036343030363230303666303030303030306130303030303035323030366630303666303036643030353430303739303037303030363530303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313438302c312c313035302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c343130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c333633302c31322c343239302c31312c323634302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d2253656d65737465727322206c6566743d222d31373430302220746f703d22313135353022206c6f676963616c69643d22362220636f6e74726f6c69643d223622206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223733383322206865696768743d223337353422206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223231343333343132303830303030303064373163303030306161306530303030373835363334313230373030303030303134303130303030353330303635303036643030363530303733303037343030363530303732303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303530303030303035343030303030303263303030303030326330303030303032633030303030303334303030303030303030303030303030303030303030306437316330303030616130653030303030303030303030303264303130303030303730303030303030633030303030303037303030303030316330313030303034363035303030303161303430303030393830333030303038383034303030303261303330303030326530343030303063323036303030303130303430303030633230363030303038653038303030306463303530303030303030303030303030313030303030303662316630303030643230383030303030303030303030303032303030303030303230303030303030323030303030303032303030303030316330313030303030343130303030303030303030303030303130303030303066393162303030303038303530303030303030303030303030313030303030303031303030303030303230303030303030323030303030303163303130303030326530653030303030313030303030303030303030303030663931623030303064333032303030303030303030303030303030303030303030303030303030303032303030303030303230303030303031633031303030303265306530303030303030303030303030303030303030306463346230303030623132313030303030303030303030303030303030303030306430303030303030343030303030303034303030303030316330313030303032653065303030306332313030303030353030613030303037383536333431323034303030303030356330303030303030313030303030303031303030303030306230303030303030303030303030303031303030303030303230303030303030333030303030303034303030303030303530303030303030363030303030303037303030303030303830303030303030393030303030303061303030303030303430303030303036343030363230303666303030303030306130303030303035333030363530303664303036353030373330303734303036353030373230303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313335302c312c313035302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c343130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c333633302c31322c343239302c31312c323634302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303433303036663030373530303732303037333030363530303733303035663030356630303533303036353030366430303635303037333030373430303635303035663030356630303333303034343030333530303435303033313030343630303434303033323030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f436f75727365735f5f53656d657374655f5f334435453146443227206265747765656e202753656d6573746572732720616e642027436f75727365732722206c6566743d222d31303331372220746f703d22313239343322206c6f676963616c69643d22372220636f6e74726f6c69643d223722206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d22313730363722206865696768743d2238313522206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2235302220636f6e74726f6c69643d2238222077696474683d223530313822206865696768743d223333352220736964653d223122206265686176696f723d2233222068696d65747269633d223832333322206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d343239322220793d223132383430222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223622206465737469643d22312220736f75726365617474616368706f696e743d22313139222064657374617474616368706f696e743d2231373222207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d31303031372220793d223133333530222f3e3c706f696e7420783d22363435302220793d223133333530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030303062376433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d343239322220746f703d22313238343022206c6f676963616c69643d22382220636f6e74726f6c69643d223822206d617374657269643d2237222068696e74313d2230222068696e74323d2230222077696474683d223530313822206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030396131333030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303034333030366630303735303037323030373330303635303037333030356630303566303035333030363530303664303036353030373330303734303036353030356630303566303033333030343430303335303034353030333130303436303034343030333230303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303433303037353030373230303732303036393030363330303735303036633030373530303566303035663030353330303635303036643030363530303733303035663030356630303334303033373030343430303432303034313030343530303334303033353030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f437572726963756c755f5f53656d65735f5f343744424145343527206265747765656e202753656d6573746572732720616e642027437572726963756c756d2722206c6566743d222d31303331372220746f703d22313230343322206c6f676963616c69643d22392220636f6e74726f6c69643d223922206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223238313722206865696768743d2238313522206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234382e343834383438343834383438352220636f6e74726f6c69643d223130222077696474683d223439343022206865696768743d223333352220736964653d223122206265686176696f723d2233222068696d65747269633d223130373422206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d31313333362220793d223131393430222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223622206465737469643d22322220736f75726365617474616368706f696e743d22313037222064657374617474616368706f696e743d2231323622207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d31303031372220793d223132343530222f3e3c706f696e7420783d222d373830302220793d223132343530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030303062616433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d31313333362220746f703d22313139343022206c6f676963616c69643d2231302220636f6e74726f6c69643d22313022206d617374657269643d2239222068696e74313d2230222068696e74323d2230222077696474683d223439343022206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030346331333030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303034333030373530303732303037323030363930303633303037353030366330303735303035663030356630303533303036353030366430303635303037333030356630303566303033343030333730303434303034323030343130303435303033343030333530303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d225375626a6563747322206c6566743d2231303335302220746f703d22313633353022206c6f676963616c69643d2231312220636f6e74726f6c69643d22313122206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223734383422206865696768743d223535363922206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2232313433333431323038303030303030336331643030303063313135303030303738353633343132303730303030303031343031303030303533303037353030363230303661303036353030363330303734303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303035303030303030353430303030303032633030303030303263303030303030326330303030303033343030303030303030303030303030303030303030303033633164303030306331313530303030303030303030303032643031303030303037303030303030306330303030303030373030303030303163303130303030323830353030303037343034303030303938303330303030383830343030303032613033303030303265303430303030633230363030303031303034303030306332303630303030386530383030303064633035303030303030303030303030303130303030303036623166303030303666306630303030303030303030303030353030303030303035303030303030303230303030303030323030303030303163303130303030303431303030303030303030303030303031303030303030663931623030303037313039303030303030303030303030303330303030303030333030303030303032303030303030303230303030303031633031303030303265306530303030303130303030303030303030303030306639316230303030643330323030303030303030303030303030303030303030303030303030303030323030303030303032303030303030316330313030303032653065303030303030303030303030303030303030303064633462303030306231323130303030303030303030303030303030303030303064303030303030303430303030303030343030303030303163303130303030326530653030303063323130303030303530306130303030373835363334313230343030303030303561303030303030303130303030303030313030303030303062303030303030303030303030303030313030303030303032303030303030303330303030303030343030303030303035303030303030303630303030303030373030303030303038303030303030303930303030303030613030303030303034303030303030363430303632303036663030303030303039303030303030353330303735303036323030366130303635303036333030373430303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313134302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c343130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c333633302c31322c343239302c31312c323634302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303533303037353030363230303661303036353030363330303734303037333030356630303566303035323030366630303666303036643030353430303739303035663030356630303334303033333030333130303336303034363030333930303332303033383030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f5375626a656374735f5f526f6f6d54795f5f343331364639323827206265747765656e2027526f6f6d54797065732720616e6420275375626a656374732722206c6566743d222d313039302220746f703d22323039323122206c6f676963616c69643d2231322220636f6e74726f6c69643d22313222206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d22313137343022206865696768743d22313039383722206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e393339303938363630313730352220636f6e74726f6c69643d223133222077696474683d223530313822206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d22313036353722206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d22353738352220793d223237343138222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223522206465737469643d2231312220736f75726365617474616368706f696e743d22313235222064657374617474616368706f696e743d2231363222207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d3739302220793d223331353030222f3e3c706f696e7420783d22353631302220793d223331353030222f3e3c706f696e7420783d22353631302220793d223231333030222f3e3c706f696e7420783d2231303335302220793d223231333030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030343062336433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d22353738352220746f703d22323734313822206c6f676963616c69643d2231332220636f6e74726f6c69643d22313322206d617374657269643d223132222068696e74313d2230222068696e74323d2230222077696474683d223530313822206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030396131333030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303035333030373530303632303036613030363530303633303037343030373330303566303035663030353230303666303036663030366430303534303037393030356630303566303033343030333330303331303033363030343630303339303033323030333830303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303433303037353030373230303732303036393030363330303735303036633030373530303566303035663030353330303735303036323030366130303635303035663030356630303334303033383030343330303436303034343030333230303337303034353030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f437572726963756c755f5f5375626a655f5f343843464432374527206265747765656e20275375626a656374732720616e642027437572726963756c756d2722206c6566743d222d3936392220746f703d22313433323122206c6f676963616c69643d2231342220636f6e74726f6c69643d22313422206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d22313136313922206865696768743d223337383722206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e3937353539373835323631312220636f6e74726f6c69643d223135222077696474683d223437383722206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223730303622206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d22343935372220793d223135373532222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22313122206465737469643d22322220736f75726365617474616368706f696e743d22313134222064657374617474616368706f696e743d2231353722207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d2231303335302220793d223137373030222f3e3c706f696e7420783d22343738322220793d223137373030222f3e3c706f696e7420783d22343738322220793d223134373030222f3e3c706f696e7420783d222d3636392220793d223134373030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030363063396433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d22343935372220746f703d22313537353222206c6f676963616c69643d2231352220636f6e74726f6c69643d22313522206d617374657269643d223134222068696e74313d2230222068696e74323d2230222077696474683d223437383722206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030623331323030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303034333030373530303732303037323030363930303633303037353030366330303735303035663030356630303533303037353030363230303661303036353030356630303566303033343030333830303433303034363030343430303332303033373030343530303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22596561724c6576656c7322206c6566743d222d31383330302220746f703d223637353022206c6f676963616c69643d2231362220636f6e74726f6c69643d22313622206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223733333322206865696768743d223337353422206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22323134333334313230383030303030306135316330303030616130653030303037383536333431323037303030303030313430313030303035393030363530303631303037323030346330303635303037363030363530303663303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030353030303030303534303030303030326330303030303032633030303030303263303030303030333430303030303030303030303030303030303030303030613531633030303061613065303030303030303030303030326430313030303030373030303030303063303030303030303730303030303031633031303030303238303530303030316130343030303039383033303030303838303430303030326130333030303032653034303030306332303630303030313030343030303063323036303030303865303830303030646330353030303030303030303030303031303030303030366231663030303064323038303030303030303030303030303230303030303030323030303030303032303030303030303230303030303031633031303030303034313030303030303030303030303030313030303030306639316230303030303830353030303030303030303030303031303030303030303130303030303030323030303030303032303030303030316330313030303032653065303030303031303030303030303030303030303066393162303030306433303230303030303030303030303030303030303030303030303030303030303230303030303030323030303030303163303130303030326530653030303030303030303030303030303030303030646334623030303062313231303030303030303030303030303030303030303030643030303030303034303030303030303430303030303031633031303030303265306530303030633231303030303035303061303030303738353633343132303430303030303035653030303030303031303030303030303130303030303030623030303030303030303030303030303130303030303030323030303030303033303030303030303430303030303030353030303030303036303030303030303730303030303030383030303030303039303030303030306130303030303030343030303030303634303036323030366630303030303030623030303030303539303036353030363130303732303034633030363530303736303036353030366330303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313035302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c343130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c333633302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c333633302c31322c343239302c31312c323634302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303433303036663030373530303732303037333030363530303733303035663030356630303539303036353030363130303732303034633030363530303736303035663030356630303333303034333030333630303339303034363030343230303339303033393030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f436f75727365735f5f596561724c65765f5f334336394642393927206265747765656e2027596561724c6576656c732720616e642027436f75727365732722206c6566743d222d31313236372220746f703d223732343322206c6f676963616c69643d2231372220636f6e74726f6c69643d22313722206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d22313831363722206865696768743d2238313522206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2236362e323832323235323337343439312220636f6e74726f6c69643d223138222077696474683d223439303222206865696768743d223333352220736964653d223122206265686176696f723d2233222068696d65747269633d22313136343322206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d323537322220793d2237313430222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22313622206465737469643d22312220736f75726365617474616368706f696e743d22313037222064657374617474616368706f696e743d223022207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d31303936372220793d2237363530222f3e3c706f696e7420783d22363630302220793d2237363530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030363063306433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d323537322220746f703d223731343022206c6f676963616c69643d2231382220636f6e74726f6c69643d22313822206d617374657269643d223137222068696e74313d2230222068696e74323d2230222077696474683d223439303222206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030323631333030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303034333030366630303735303037323030373330303635303037333030356630303566303035393030363530303631303037323030346330303635303037363030356630303566303033333030343330303336303033393030343630303432303033393030333930303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030356630303433303037353030373230303732303036393030363330303735303036633030373530303566303035663030353930303635303036313030373230303463303035663030356630303334303033363030343530303337303033383030343130303330303034333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f5f437572726963756c755f5f596561724c5f5f343645373841304327206265747765656e2027596561724c6576656c732720616e642027437572726963756c756d2722206c6566743d222d31313236372220746f703d223834343322206c6f676963616c69643d2231392220636f6e74726f6c69643d22313922206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223337363722206865696768743d223139383722206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2235342e383831343935393737333836342220636f6e74726f6c69643d223230222077696474683d223438303622206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223233393622206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d31343731352220793d223130323235222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22313622206465737469643d22322220736f75726365617474616368706f696e743d22313233222064657374617474616368706f696e743d22393422207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d31303936372220793d2238383530222f3e3c706f696e7420783d222d31303238342220793d2238383530222f3e3c706f696e7420783d222d31303238342220793d223130303530222f3e3c706f696e7420783d222d373830302220793d223130303530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030383063376433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d31343731352220746f703d22313032323522206c6f676963616c69643d2232302220636f6e74726f6c69643d22323022206d617374657269643d223139222068696e74313d2230222068696e74323d2230222077696474683d223438303622206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030633631323030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316530303436303034623030356630303566303034333030373530303732303037323030363930303633303037353030366330303735303035663030356630303539303036353030363130303732303034633030356630303566303033343030333630303435303033373030333830303431303033303030343330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d2241444d494e22206c6566743d222d383730302220746f703d222d3538353022206c6f676963616c69643d2232312220636f6e74726f6c69643d22323122206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223736353622206865696768743d223834333222206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2232313433333431323038303030303030653831643030303066303230303030303738353633343132303730303030303031343031303030303431303034343030346430303439303034653030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303035303030303030353430303030303032633030303030303263303030303030326330303030303033343030303030303030303030303030303030303030303065383164303030306630323030303030303030303030303032643031303030303061303030303030306330303030303030373030303030303163303130303030323830353030303064383034303030303938303330303030383830343030303032613033303030303265303430303030633230363030303031303034303030306332303630303030386530383030303064633035303030303030303030303030303130303030303036353136303030306563313830303030303030303030303030383030303030303038303030303030303230303030303030323030303030303163303130303030666130613030303030303030303030303031303030303030316631323030303031393035303030303030303030303030303130303030303030313030303030303032303030303030303230303030303031633031303030303834303830303030303130303030303030303030303030303166313230303030653530323030303030303030303030303030303030303030303030303030303030323030303030303032303030303030316330313030303038343038303030303030303030303030303030303030303065633265303030303632323230303030303030303030303030303030303030303064303030303030303430303030303030343030303030303163303130303030383430383030303030613061303030303263303630303030373835363334313230343030303030303534303030303030303130303030303030313030303030303062303030303030303030303030303030313030303030303032303030303030303330303030303030343030303030303035303030303030303630303030303030373030303030303038303030303030303930303030303030613030303030303034303030303030363430303632303036663030303030303036303030303030343130303434303034643030343930303465303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313234302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c323831302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323138302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323138302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323138302c31322c323537302c31312c313538302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22494e5354525543544f5222206c6566743d222d3135302220746f703d222d3435303022206c6f676963616c69643d2232322220636f6e74726f6c69643d22323222206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223833313622206865696768743d223733383322206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22323134333334313230383030303030303763323030303030643731633030303037383536333431323037303030303030313430313030303034393030346530303533303035343030353230303535303034333030353430303466303035323030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030353030303030303534303030303030326330303030303032633030303030303263303030303030333430303030303030303030303030303030303030303030376332303030303064373163303030303030303030303030326430313030303030613030303030303063303030303030303730303030303031633031303030303238303530303030643830343030303039383033303030303838303430303030326130333030303032653034303030306332303630303030313030343030303063323036303030303865303830303030646330353030303030303030303030303031303030303030363531363030303065633138303030303030303030303030303830303030303030383030303030303032303030303030303230303030303031633031303030306630306130303030303030303030303030313030303030303166313230303030313930353030303030303030303030303031303030303030303130303030303030323030303030303032303030303030316330313030303038343038303030303031303030303030303030303030303031663132303030306535303230303030303030303030303030303030303030303030303030303030303230303030303030323030303030303163303130303030383430383030303030303030303030303030303030303030656332653030303036323232303030303030303030303030303030303030303030643030303030303034303030303030303430303030303031633031303030303834303830303030306130613030303032633036303030303738353633343132303430303030303035653030303030303031303030303030303130303030303030623030303030303030303030303030303130303030303030323030303030303033303030303030303430303030303030353030303030303036303030303030303730303030303030383030303030303039303030303030306130303030303030343030303030303634303036323030366630303030303030623030303030303439303034653030353330303534303035323030353530303433303035343030346630303532303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313234302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c323830302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323138302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323138302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323138302c31322c323537302c31312c313538302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d2253545544454e5422206c6566743d22383835302220746f703d222d3435303022206c6f676963616c69643d2232332220636f6e74726f6c69643d22323322206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223737323622206865696768743d22313030313922206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22323134333334313230383030303030303265316530303030323332373030303037383536333431323037303030303030313430313030303035333030353430303535303034343030343530303465303035343030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030353030303030303534303030303030326330303030303032633030303030303263303030303030333430303030303030303030303030303030303030303030326531653030303032333237303030303030303030303030326430313030303030643030303030303063303030303030303730303030303031633031303030303238303530303030643830343030303039383033303030303838303430303030326130333030303032653034303030306332303630303030313030343030303063323036303030303865303830303030646330353030303030303030303030303031303030303030343831363030303066333161303030303030303030303030306230303030303030623030303030303032303030303030303230303030303031633031303030306630306130303030303030303030303030313030303030303166313230303030313930353030303030303030303030303031303030303030303130303030303030323030303030303032303030303030316330313030303038343038303030303031303030303030303030303030303031663132303030306535303230303030303030303030303030303030303030303030303030303030303230303030303030323030303030303163303130303030383430383030303030303030303030303030303030303030656332653030303036323232303030303030303030303030303030303030303030643030303030303034303030303030303430303030303031633031303030303834303830303030306130613030303032633036303030303738353633343132303430303030303035383030303030303031303030303030303130303030303030623030303030303030303030303030303130303030303030323030303030303033303030303030303430303030303030353030303030303036303030303030303730303030303030383030303030303039303030303030306130303030303030343030303030303634303036323030366630303030303030383030303030303533303035343030353530303434303034353030346530303534303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313234302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c323830302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323138302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323138302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323138302c31322c323537302c31312c313538302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22557365727322206c6566743d222d393330302220746f703d223336303022206c6f676963616c69643d2232342220636f6e74726f6c69643d22323422206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223832323022206865696768743d223531353022206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2232313433333431323038303030303030316332303030303031653134303030303738353633343132303730303030303031343031303030303535303037333030363530303732303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303035303030303030353430303030303032633030303030303263303030303030326330303030303033343030303030303030303030303030303030303030303031633230303030303165313430303030303030303030303032643031303030303037303030303030306330303030303030373030303030303163303130303030386330353030303035303035303030303938303330303030383830343030303032613033303030303734303430303030633230363030303031303034303030306332303630303030386530383030303064633035303030303030303030303030303130303030303036343138303030303564313130303030303030303030303030343030303030303034303030303030303230303030303030323030303030303163303130303030663430623030303030303030303030303031303030303030383831343030303034653037303030303030303030303030303230303030303030323030303030303032303030303030303230303030303031633031303030306563303930303030303130303030303030303030303030303838313430303030643330323030303030303030303030303030303030303030303030303030303030323030303030303032303030303030316330313030303065633039303030303030303030303030303030303030303032383336303030303162323230303030303030303030303030303030303030303064303030303030303430303030303030343030303030303163303130303030656330393030303062383062303030303361303730303030373835363334313230343030303030303534303030303030303130303030303030313030303030303062303030303030303030303030303030313030303030303032303030303030303330303030303030343030303030303035303030303030303630303030303030373030303030303038303030303030303930303030303030613030303030303034303030303030363430303632303036663030303030303036303030303030353530303733303036353030373230303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313432302c312c313336302c352c313134302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c333036302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323534302c31322c333030302c31312c313835302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22436c6173735363686564756c657322206c6566743d222d313635302220746f703d22313932303022206c6f676963616c69643d2232352220636f6e74726f6c69643d22323522206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223733333722206865696768743d223835373222206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2232313433333431323038303030303030613931633030303037633231303030303738353633343132303730303030303031343031303030303433303036633030363130303733303037333030353330303633303036383030363530303634303037353030366330303635303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303035303030303030353430303030303032633030303030303263303030303030326330303030303033343030303030303030303030303030303030303030303061393163303030303763323130303030303030303030303032643031303030303061303030303030306330303030303030373030303030303163303130303030323830353030303031613034303030303938303330303030383830343030303032613033303030303265303430303030633230363030303031303034303030306332303630303030386530383030303064633035303030303030303030303030303130303030303039633138303030303337313830303030303030303030303030383030303030303038303030303030303230303030303030323030303030303163303130303030323630633030303030303030303030303031303030303030383831343030303031393035303030303030303030303030303130303030303030313030303030303032303030303030303230303030303031633031303030306563303930303030303130303030303030303030303030303838313430303030643330323030303030303030303030303030303030303030303030303030303030323030303030303032303030303030316330313030303065633039303030303030303030303030303030303030303032383336303030303162323230303030303030303030303030303030303030303064303030303030303430303030303030343030303030303163303130303030656330393030303062383062303030303361303730303030373835363334313230343030303030303636303030303030303130303030303030313030303030303062303030303030303030303030303030313030303030303032303030303030303330303030303030343030303030303035303030303030303630303030303030373030303030303038303030303030303930303030303030613030303030303034303030303030363430303632303036663030303030303066303030303030343330303663303036313030373330303733303035333030363330303638303036353030363430303735303036633030363530303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313035302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c333131302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323534302c31322c333030302c31312c313835302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22526f6f6d7322206c6566743d222d31373235302220746f703d22323833353022206c6f676963616c69643d2232362220636f6e74726f6c69643d22323622206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223733333322206865696768743d223531363622206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2232313433333431323038303030303030613531633030303032653134303030303738353633343132303730303030303031343031303030303532303036663030366630303664303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303035303030303030353430303030303032633030303030303263303030303030326330303030303033343030303030303030303030303030303030303030303061353163303030303265313430303030303030303030303032643031303030303037303030303030306330303030303030373030303030303163303130303030323830353030303031613034303030303938303330303030383830343030303032613033303030303265303430303030633230363030303031303034303030306332303630303030386530383030303064633035303030303030303030303030303130303030303039633138303030303465306330303030303030303030303030333030303030303033303030303030303230303030303030323030303030303163303130303030323630633030303030303030303030303031303030303030383831343030303031393035303030303030303030303030303130303030303030313030303030303032303030303030303230303030303031633031303030306563303930303030303130303030303030303030303030303838313430303030643330323030303030303030303030303030303030303030303030303030303030323030303030303032303030303030316330313030303065633039303030303030303030303030303030303030303032383336303030303162323230303030303030303030303030303030303030303064303030303030303430303030303030343030303030303163303130303030656330393030303062383062303030303361303730303030373835363334313230343030303030303534303030303030303130303030303030313030303030303062303030303030303030303030303030313030303030303032303030303030303330303030303030343030303030303035303030303030303630303030303030373030303030303038303030303030303930303030303030613030303030303034303030303030363430303632303036663030303030303036303030303030353230303666303036663030366430303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313035302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c333131302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323534302c31322c333030302c31312c313835302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d2253656374696f6e7322206c6566743d222d31353630302220746f703d22323134353022206c6f676963616c69643d2232372220636f6e74726f6c69643d22323722206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223733333322206865696768743d223439363422206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2232313433333431323038303030303030613531633030303036343133303030303738353633343132303730303030303031343031303030303533303036353030363330303734303036393030366630303665303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303035303030303030353430303030303032633030303030303263303030303030326330303030303033343030303030303030303030303030303030303030303061353163303030303634313330303030303030303030303032643031303030303037303030303030306330303030303030373030303030303163303130303030323830353030303031613034303030303938303330303030383830343030303032613033303030303265303430303030633230363030303031303034303030306332303630303030386530383030303064633035303030303030303030303030303130303030303038323138303030306334306530303030303030303030303030343030303030303034303030303030303230303030303030323030303030303163303130303030316330633030303030303030303030303031303030303030383831343030303031393035303030303030303030303030303130303030303030313030303030303032303030303030303230303030303031633031303030306563303930303030303130303030303030303030303030303838313430303030643330323030303030303030303030303030303030303030303030303030303030323030303030303032303030303030316330313030303065633039303030303030303030303030303030303030303032383336303030303162323230303030303030303030303030303030303030303064303030303030303430303030303030343030303030303163303130303030656330393030303062383062303030303361303730303030373835363334313230343030303030303561303030303030303130303030303030313030303030303062303030303030303030303030303030313030303030303032303030303030303330303030303030343030303030303035303030303030303630303030303030373030303030303038303030303030303930303030303030613030303030303034303030303030363430303632303036663030303030303039303030303030353330303635303036333030373430303639303036663030366530303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313332302c312c313035302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c333130302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323534302c31322c333030302c31312c313835302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c20636f6e74726f6c70726f6769643d227b36323341433037352d324337372d343837332d383833442d3933304234333634423442437d2220746f6f6c7469703d22546561636865725375626a6563747322206c6566743d2231303230302220746f703d22323431353022206c6f676963616c69643d2232382220636f6e74726f6c69643d22323822206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223734383422206865696768743d223433363022206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223022206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2231223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223231343333343132303830303030303033633164303030303038313130303030373835363334313230373030303030303134303130303030353430303635303036313030363330303638303036353030373230303533303037353030363230303661303036353030363330303734303037333030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303030303530303030303035343030303030303263303030303030326330303030303032633030303030303334303030303030303030303030303030303030303030303363316430303030303831313030303030303030303030303264303130303030303730303030303030633030303030303037303030303030316330313030303065363035303030306236303330303030393830333030303038383034303030303261303330303030326530343030303063323036303030303130303430303030633230363030303038653038303030306463303530303030303030303030303030313030303030303963313830303030346530633030303030303030303030303033303030303030303330303030303030323030303030303032303030303030316330313030303033303063303030303030303030303030303130303030303038383134303030303139303530303030303030303030303030313030303030303031303030303030303230303030303030323030303030303163303130303030656330393030303030313030303030303030303030303030383831343030303064333032303030303030303030303030303030303030303030303030303030303032303030303030303230303030303031633031303030306563303930303030303030303030303030303030303030303238333630303030316232323030303030303030303030303030303030303030306430303030303030343030303030303034303030303030316330313030303065633039303030306238306230303030336130373030303037383536333431323034303030303030363830303030303030313030303030303031303030303030306230303030303030303030303030303031303030303030303230303030303030333030303030303034303030303030303530303030303030363030303030303037303030303030303830303030303030393030303030303061303030303030303430303030303036343030363230303666303030303030313030303030303035343030363530303631303036333030363830303635303037323030353330303735303036323030366130303635303036333030373430303733303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a3e3c70726f7065727479206e616d653d224163746976655461626c65566965774d6f6465222076616c75653d22302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a30222076616c75653d22342c302c3238342c302c313531302c312c3935302c352c313037302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a31222076616c75653d22322c302c3238342c302c333132302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a32222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a33222076616c75653d22322c302c3238342c302c323534302220766172747970653d2238222f3e3c70726f7065727479206e616d653d225461626c65566965774d6f64653a34222076616c75653d22342c302c3238342c302c323534302c31322c333030302c31312c313835302220766172747970653d2238222f3e3c2f646473786d6c6f626a3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313736356366333031303030303030363430303632303036663030303030303436303034623030356630303534303036353030363130303633303036383030363530303732303035333030373530303632303036613030363530303633303037343030373330303566303034393030346530303533303035343030353230303535303034333030353430303466303035323030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f546561636865725375626a656374735f494e5354525543544f5227206265747765656e2027494e5354525543544f522720616e642027546561636865725375626a656374732722206c6566743d22373836362220746f703d223232393322206c6f676963616c69643d2232392220636f6e74726f6c69643d22323922206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223236333422206865696768743d22323238333722206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e393934343036353333313639332220636f6e74726f6c69643d223330222077696474683d223437383722206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d22313230343022206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d22333635332220793d223134343635222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22323222206465737469643d2232382220736f75726365617474616368706f696e743d22323033222064657374617474616368706f696e743d2231303422207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d22383136362220793d2232373030222f3e3c706f696e7420783d22383631352220793d2232373030222f3e3c706f696e7420783d22383631352220793d223234373530222f3e3c706f696e7420783d2231303230302220793d223234373530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030343061376433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d22333635332220746f703d22313434363522206c6f676963616c69643d2233302220636f6e74726f6c69643d22333022206d617374657269643d223239222068696e74313d2230222068696e74323d2230222077696474683d223437383722206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2230303032303030306233313230303030346630313030303030333030303030303030303030353030303038303038303030303830303130303030303031353030303130303030303039303031383033383031303030363534363136383666366436313164303034363030346230303566303035343030363530303631303036333030363830303635303037323030353330303735303036323030366130303635303036333030373430303733303035663030343930303465303035333030353430303532303035353030343330303534303034663030353230303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031373635636633303130303030303036343030363230303666303030303030343630303462303035663030353430303635303036313030363330303638303036353030373230303533303037353030363230303661303036353030363330303734303037333030356630303533303037353030363230303661303036353030363330303734303037333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f546561636865725375626a656374735f5375626a6563747327206265747765656e20275375626a656374732720616e642027546561636865725375626a656374732722206c6566743d2231333339332220746f703d22323132323422206c6f676963616c69643d2233312220636f6e74726f6c69643d22333122206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d2238313522206865696768743d223336323622206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e373136323331353535303531312220636f6e74726f6c69643d223332222077696474683d223430313822206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223131303922206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d22393630372220793d223232383631222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22313122206465737469643d2232382220736f75726365617474616368706f696e743d223435222064657374617474616368706f696e743d22343622207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d2231333830302220793d223231393139222f3e3c706f696e7420783d2231333830302220793d223234313530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030633061356433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d22393630372220746f703d22323238363122206c6f676963616c69643d2233322220636f6e74726f6c69643d22333222206d617374657269643d223331222068696e74313d2230222068696e74323d2230222077696474683d223430313822206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030623230663030303034663031303030303033303030303030303030303035303030303830303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631316230303436303034623030356630303534303036353030363130303633303036383030363530303732303035333030373530303632303036613030363530303633303037343030373330303566303035333030373530303632303036613030363530303633303037343030373330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313736356366333031303030303030363430303632303036663030303030303436303034623030356630303433303036633030363130303733303037333030353330303633303036383030363530303634303037353030366330303635303037333030356630303533303036353030363330303734303036393030366630303665303037333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f436c6173735363686564756c65735f53656374696f6e7327206265747765656e202753656374696f6e732720616e642027436c6173735363686564756c65732722206c6566743d222d383536372220746f703d22323131393322206c6f676963616c69643d2233332220636f6e74726f6c69643d22333322206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223732313722206865696768743d2238313522206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2235302e313136303039323830373432352220636f6e74726f6c69643d223334222077696474683d223338323522206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223333313622206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d363836372220793d223231373735222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22323722206465737469643d2232352220736f75726365617474616368706f696e743d223937222064657374617474616368706f696e743d2231323622207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d383236372220793d223231363030222f3e3c706f696e7420783d222d313635302220793d223231363030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030363039666433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d363836372220746f703d22323137373522206c6f676963616c69643d2233342220636f6e74726f6c69643d22333422206d617374657269643d223333222068696e74313d2230222068696e74323d2230222077696474683d223338323522206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2230303032303030306631306530303030346630313030303030333030303030303030303066666666666630303038303030303830303130303030303031353030303130303030303039303031383033383031303030363534363136383666366436313161303034363030346230303566303034333030366330303631303037333030373330303533303036333030363830303635303036343030373530303663303036353030373330303566303035333030363530303633303037343030363930303666303036653030373330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d223031383834623866303130303030303036343030363230303666303030303030343630303462303035663030353230303666303036663030366430303733303035663030353230303666303036663030366430303534303037393030373030303635303037333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f526f6f6d735f526f6f6d547970657327206265747765656e2027526f6f6d54797065732720616e642027526f6f6d732722206c6566743d222d31303231372220746f703d22333130393322206c6f676963616c69643d2233352220636f6e74726f6c69643d22333522206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223231313722206865696768743d2238313522206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2235302e303736323538323631333131362220636f6e74726f6c69643d223336222077696474683d223332323922206865696768743d223333352220736964653d223122206265686176696f723d2233222068696d65747269633d2237353922206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d31303737322220793d223331363735222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223522206465737469643d2232362220736f75726365617474616368706f696e743d22313234222064657374617474616368706f696e743d2231333722207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d383430302220793d223331353030222f3e3c706f696e7420783d222d393931372220793d223331353030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030633061386433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d31303737322220746f703d22333136373522206c6f676963616c69643d2233362220636f6e74726f6c69643d22333622206d617374657269643d223335222068696e74313d2230222068696e74323d2230222077696474683d223332323922206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d223030303230303030396430633030303034663031303030303033303030303030303030306666666666663030303830303030383030313030303030303135303030313030303030303930303138303338303130303036353436313638366636643631313230303436303034623030356630303532303036663030366630303664303037333030356630303532303036663030366630303664303035343030373930303730303036353030373330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313736356366333031303030303030363430303632303036663030303030303436303034623030356630303433303036633030363130303733303037333030353330303633303036383030363530303634303037353030366330303635303037333030356630303532303036663030366630303664303037333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f436c6173735363686564756c65735f526f6f6d7327206265747765656e2027526f6f6d732720616e642027436c6173735363686564756c65732722206c6566743d222d31303231372220746f703d22323432323122206c6f676963616c69643d2233372220636f6e74726f6c69643d22333722206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223838363722206865696768743d223631383722206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e393937303738393237333832312220636f6e74726f6c69643d223338222077696474683d223336353222206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223638333322206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d353830312220793d223237323833222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22323622206465737469643d2232352220736f75726365617474616368706f696e743d22313137222064657374617474616368706f696e743d2231363622207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d393931372220793d223330303030222f3e3c706f696e7420783d222d353937362220793d223330303030222f3e3c706f696e7420783d222d353937362220793d223234363030222f3e3c706f696e7420783d222d313635302220793d223234363030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030653061336433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d353830312220746f703d22323732383322206c6f676963616c69643d2233382220636f6e74726f6c69643d22333822206d617374657269643d223337222068696e74313d2230222068696e74323d2230222077696474683d223336353222206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d2230303032303030303434306530303030346630313030303030333030303030303030303066666666666630303038303030303830303130303030303031353030303130303030303039303031383033383031303030363534363136383666366436313137303034363030346230303566303034333030366330303631303037333030373330303533303036333030363830303635303036343030373530303663303036353030373330303566303035323030366630303666303036643030373330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d22303139396433386530313030303030303634303036323030366630303030303034363030346230303566303034333030366330303631303037333030373330303533303036333030363830303635303036343030373530303663303036353030373330303566303034333030373530303732303037323030363930303633303037353030366330303735303036643030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f436c6173735363686564756c65735f437572726963756c756d27206265747765656e2027437572726963756c756d2720616e642027436c6173735363686564756c65732722206c6566743d222d313837392220746f703d22313436323422206c6f676963616c69643d2233392220636f6e74726f6c69643d22333922206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d2239333722206865696768743d223532373622206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e393837343830313736393436382220636f6e74726f6c69643d223430222077696474683d223432313022206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223230313422206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d353733352220793d223136393830222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223222206465737469643d2232352220736f75726365617474616368706f696e743d223835222064657374617474616368706f696e743d223022207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d313335302220793d223135333139222f3e3c706f696e7420783d222d313335302220793d223138323334222f3e3c706f696e7420783d222d313530302220793d223138323334222f3e3c706f696e7420783d222d313530302220793d223139323030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030303061386433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d353733352220746f703d22313639383022206c6f676963616c69643d2234302220636f6e74726f6c69643d22343022206d617374657269643d223339222068696e74313d2230222068696e74323d2230222077696474683d223432313022206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22303030323030303037323130303030303466303130303030303330303030303030303030666666666666303030383030303038303031303030303030313530303031303030303030393030313830333830313030303635343631363836663664363131633030343630303462303035663030343330303663303036313030373330303733303035333030363330303638303036353030363430303735303036633030363530303733303035663030343330303735303037323030373230303639303036333030373530303663303037353030366430303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d22303139396433386530313030303030303634303036323030366630303030303034363030346230303566303034333030366330303631303037333030373330303533303036333030363830303635303036343030373530303663303036353030373330303566303034393030346530303533303035343030353230303535303034333030353430303466303035323030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f436c6173735363686564756c65735f494e5354525543544f5227206265747765656e2027494e5354525543544f522720616e642027436c6173735363686564756c65732722206c6566743d22333334332220746f703d223231383822206c6f676963616c69643d2234312220636f6e74726f6c69643d22343122206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d2238313522206865696768743d22313737313222206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234392e393933313837303832373038382220636f6e74726f6c69643d223432222077696474683d223436313322206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223831353722206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d313033382220793d223130383732222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22323222206465737469643d2232352220736f75726365617474616368706f696e743d223531222064657374617474616368706f696e743d22373022207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d22333735302220793d2232383833222f3e3c706f696e7420783d22333735302220793d223139323030222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030383061396433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d313033382220746f703d22313038373222206c6f676963616c69643d2234322220636f6e74726f6c69643d22343222206d617374657269643d223431222068696e74313d2230222068696e74323d2230222077696474683d223436313322206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22303030323030303030353132303030303466303130303030303330303030303030303030666666666666303030383030303038303031303030303030313530303031303030303030393030313830333830313030303635343631363836663664363131633030343630303462303035663030343330303663303036313030373330303733303035333030363330303638303036353030363430303735303036633030363530303733303035663030343930303465303035333030353430303532303035353030343330303534303034663030353230303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d22303138333462386630313030303030303634303036323030366630303030303034363030346230303566303035333030363530303633303037343030363930303666303036653030373330303566303034333030366630303735303037323030373330303635303037333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f53656374696f6e735f436f757273657327206265747765656e2027436f75727365732720616e64202753656374696f6e732722206c6566743d222d393037392220746f703d22313338343322206c6f676963616c69643d2234332220636f6e74726f6c69643d22343322206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d22313538323922206865696768743d223833303722206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234372e383830383337333539303938322220636f6e74726f6c69643d223434222077696474683d223238363422206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d22313037303122206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d373233382220793d223133373430222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d223122206465737469643d2232372220736f75726365617474616368706f696e743d22313834222064657374617474616368706f696e743d22393022207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d22363435302220793d223134323530222f3e3c706f696e7420783d222d383730302220793d223134323530222f3e3c706f696e7420783d222d383730302220793d223231343530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030633039636433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d373233382220746f703d22313337343022206c6f676963616c69643d2234342220636f6e74726f6c69643d22343422206d617374657269643d223433222068696e74313d2230222068696e74323d2230222077696474683d223238363422206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22303030323030303033303062303030303466303130303030303330303030303030303030666666666666303030383030303038303031303030303030313530303031303030303030393030313830333830313030303635343631363836663664363131333030343630303462303035663030353330303635303036333030373430303639303036663030366530303733303035663030343330303666303037353030373230303733303036353030373330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d22303137363563663330313030303030303634303036323030366630303030303034363030346230303566303035333030363530303633303037343030363930303666303036653030373330303566303035393030363530303631303037323030346330303635303037363030363530303663303037333030303030302220636f6e74726f6c70726f6769643d224d534444532e506f6c796c696e652e3038302e312220746f6f6c7469703d2252656c6174696f6e736869702027464b5f53656374696f6e735f596561724c6576656c7327206265747765656e2027596561724c6576656c732720616e64202753656374696f6e732722206c6566743d222d31383235372220746f703d223938303922206c6f676963616c69643d2234352220636f6e74726f6c69643d22343522206d617374657269643d2230222068696e74313d2230222068696e74323d2230222077696474683d223730383722206865696768743d22313233343122206e6f726573697a653d223022206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2230222075736564656661756c7469646473686170653d2230222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22302220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2231222076697369626c653d22312220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a3e3c706f6c796c696e6520656e64747970656473743d22302220656e64747970657372633d2232222075736572636f6c6f723d22313537393033323022206c696e657374796c653d223022206c696e6572656e6465723d22302220637573746f6d656e647479706564737469643d22302220637573746f6d656e647479706573726369643d2230222061646f726e7376697369626c653d2231223e3c61646f726e6d656e742070657263656e74706f733d2234372e303135343531393135363134322220636f6e74726f6c69643d223436222077696474683d223332323922206865696768743d223333352220736964653d223022206265686176696f723d2233222068696d65747269633d223831303822206469737466726f6d6c696e653d22313735222073746172746f626a3d22302220783d222d32303039312220793d223137363234222076697369626c653d22302220616c6c6f776f7665726c61703d2231222075736570657263656e743d2231222f3e3c2f706f6c796c696e653e3c2f646473786d6c6f626a3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c636f6e6e6563746f7220736f7572636569643d22313622206465737469643d2232372220736f75726365617474616368706f696e743d2235222064657374617474616368706f696e743d22353222207365676d656e74656469746d6f64653d2230222062656e64706f696e74656469746d6f64653d2230222062656e64706f696e747669736962696c6974793d2230222072656c6174656469643d223022207669727475616c3d2230223e3c706f696e7420783d222d31373835302220793d223130353034222f3e3c706f696e7420783d222d31373835302220793d223137343439222f3e3c706f696e7420783d222d31313535302220793d223137343439222f3e3c706f696e7420783d222d31313535302220793d223231343530222f3e3c2f636f6e6e6563746f723e3c2f646473636f6e74726f6c3e3c646473636f6e74726f6c2073656d616e746963636f6f6b69653d2230313030303030303030303030303030323061366433386563313032303030302220636f6e74726f6c70726f6769643d224d534444532e546578742e3038302e3122206c6566743d222d32303039312220746f703d22313736323422206c6f676963616c69643d2234362220636f6e74726f6c69643d22343622206d617374657269643d223435222068696e74313d2230222068696e74323d2230222077696474683d223332323922206865696768743d2233333522206e6f726573697a653d223122206e6f6d6f76653d223022206e6f64656661756c74617474616368706f696e74733d223122206175746f647261673d2231222075736564656661756c7469646473686170653d2231222073656c65637461626c653d2231222073686f7773656c656374696f6e68616e646c65733d22312220616c6c6f776e756467696e673d223122206973616e6e6f746174696f6e3d22302220646f6e746175746f6c61796f75743d2230222067726f7570636f6c6c61707365643d2230222074616273746f703d2230222076697369626c653d22302220736e6170746f677269643d2230223e3c636f6e74726f6c3e3c646473786d6c6f626a65637473747265616d696e6974777261707065722062696e6172793d22303030323030303039643063303030303466303130303030303330303030303030303030666666666666303030383030303038303031303030303030313530303031303030303030393030313830333830313030303635343631363836663664363131363030343630303462303035663030353330303635303036333030373430303639303036663030366530303733303035663030353930303635303036313030373230303463303036353030373630303635303036633030373330303030303030303030222f3e3c2f636f6e74726f6c3e3c6c61796f75746f626a6563743e3c646473786d6c6f626a2f3e3c2f6c61796f75746f626a6563743e3c73686170652067726f7570736861706569643d2230222067726f75706e6f64653d2230222f3e3c2f646473636f6e74726f6c3e3c2f6464733e0d0a0000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000efbfbdefbfbdefbfbdefbfbd02000000030000000400000005000000060000000700000008000000090000000a0000000b0000000c0000000d0000000e0000000f0000001000000011000000120000001300000014000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd010003000000000000000c0000000b0000004e61efbfbd00000000000000000000000000000000000000000000000000000000000000000000000000000000000000efbfbdefbfbdefbfbd1cefbfbdefbfbd11efbfbd5100efbfbdefbfbd0f57390000020070efbfbdefbfbd45efbfbd01020200001048450000000000000000000000000000000000efbfbd0100004400610074006100200053006f0075007200630065003d004c0041004f005c004d005300530051004c0053004500520056004500520032003000320032003b0049006e0069007400690061006c00200043006100740061006c006f0067003d0063006c006100730073005f007300630068006500640075006c0065003b005000650072007300690073007400200053006500630075007200690074007900200049006e0066006f003d0054007200750065003b0055007300650072002000490044003d00730061003b004d0075006c007400690070006c0065002000410063007400690076006500200052006500730075006c007400200053006500740073003d00460061006c00730065003b0043006f006e006e006500630074002000540069006d0065006f00750074003d00330030003b0045006e00630072007900700074003d00460061006c00730065003b005400720075007300740020005300650072007600650072002000430065007200740069006600690063006100740065003d00460061006c00730065003b004100700070006c00690063006100740069006f006e0020004e0061006d0065003d002200530051004c00200053006500720076006500720020004d0061006e006100670065006d0065006e0074002000530074007500640069006f002200000000efbfbd0500140000004400690061006700720061006d005f0030000000000226002000000054006500610063006800650072005300750062006a006500630074007300000008000000640062006f0000000002260012000000530065006300740069006f006e007300000008000000640062006f000000000226000c00000052006f006f006d007300000008000000640062006f000000000226001e00000043006c006100730073005300630068006500640075006c0065007300000008000000640062006f000000000226000c00000055007300650072007300000008000000640062006f0000000002260010000000530054005500440045004e005400000008000000640062006f000000000226001600000049004e005300540052005500430054004f005200000008000000640062006f000000000226000c000000410044004d0049004e00000008000000640062006f000000000226001600000059006500610072004c006500760065006c007300000008000000640062006f00000000022600120000005300750062006a006500630074007300000008000000640062006f0000000002260014000000530065006d00650073007400650072007300000008000000640062006f000000000226001400000052006f006f006d0054007900700065007300000008000000640062006f000000000226001600000043007500720072006900630075006c0075006d00000008000000640062006f000000000224001000000043006f0075007200730065007300000008000000640062006f00000001000000d68509efbfbdefbfbd6befbfbd45efbfbdefbfbd371664efbfbd327008004e0000007b00310036003300340043004400440037002d0030003800380038002d0034003200450033002d0039004600410032002d004200360044003300320035003600330042003900310044007d00000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000010003000000000000000c0000000b00000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000053006300680065006d00610020005500440056002000440065006600610075006c007400200050006f007300740020005600360000000000000000000000000036000200efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd0000000000000000000000000000000000000000000000000000000000000000000000001500000012000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd0000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd0000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000efbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbdefbfbd00000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000062efbfbd5214);

-- --------------------------------------------------------

--
-- Table structure for table `teachersubjects`
--

CREATE TABLE `teachersubjects` (
  `TeacherSubjectID` int(11) NOT NULL,
  `instructorID` int(11) NOT NULL,
  `SubjectID` int(11) NOT NULL,
  `SchoolYearID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachersubjects`
--

INSERT INTO `teachersubjects` (`TeacherSubjectID`, `instructorID`, `SubjectID`, `SchoolYearID`) VALUES
(183, 5, 38, 1),
(184, 5, 32, 1),
(185, 5, 33, 1),
(186, 5, 35, 1),
(187, 5, 37, 1),
(188, 5, 31, 1),
(189, 5, 34, 1),
(190, 5, 36, 1),
(191, 5, 42, 2),
(192, 5, 47, 2),
(193, 5, 46, 2),
(194, 5, 45, 2),
(195, 5, 39, 2),
(196, 5, 40, 2),
(197, 5, 48, 2),
(198, 5, 41, 2),
(199, 5, 44, 2),
(200, 5, 43, 2),
(205, 6, 38, 1),
(206, 6, 37, 1),
(207, 5, 58, 2),
(208, 6, 32, 1),
(209, 6, 35, 1),
(210, 6, 31, 1),
(211, 11, 38, 1),
(212, 11, 33, 1),
(213, 11, 32, 1),
(214, 11, 35, 1),
(215, 11, 37, 1),
(216, 11, 31, 1),
(217, 11, 34, 1),
(218, 11, 36, 1),
(220, 11, 127, 8),
(221, 11, 141, 9),
(225, 11, 160, 10),
(226, 11, 161, 10),
(227, 11, 159, 10),
(228, 11, 42, 2),
(229, 11, 46, 2),
(230, 11, 58, 2),
(231, 11, 40, 2),
(232, 11, 165, 5);

-- --------------------------------------------------------

--
-- Stand-in structure for view `userloginview`
-- (See below for the actual view)
--
CREATE TABLE `userloginview` (
`Email` varchar(50)
,`Password` varchar(255)
,`Role` varchar(10)
,`UserID` varchar(20)
,`Firstname` varchar(50)
,`Lastname` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `yearlevels`
--

CREATE TABLE `yearlevels` (
  `YearLevelID` int(11) NOT NULL,
  `YearName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `yearlevels`
--

INSERT INTO `yearlevels` (`YearLevelID`, `YearName`) VALUES
(1, '1st Year'),
(6, '2nd Year'),
(7, '3rd Year'),
(8, '4th Year');

-- --------------------------------------------------------

--
-- Structure for view `userloginview`
--
DROP TABLE IF EXISTS `userloginview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `userloginview`  AS SELECT `admin`.`Email` AS `Email`, `admin`.`Password` AS `Password`, 'Admin' AS `Role`, `admin`.`admID` AS `UserID`, `admin`.`Firstname` AS `Firstname`, `admin`.`Lastname` AS `Lastname` FROM `admin`union all select `student`.`Email` AS `Email`,`student`.`Password` AS `Password`,'Student' AS `Role`,`student`.`maID` AS `UserID`,`student`.`Firstname` AS `Firstname`,`student`.`Lastname` AS `Lastname` from `student` union all select `instructor`.`Email` AS `Email`,`instructor`.`Password` AS `Password`,'Instructor' AS `Role`,`instructor`.`insID` AS `UserID`,`instructor`.`Firstname` AS `Firstname`,`instructor`.`Lastname` AS `Lastname` from `instructor`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `admID` (`admID`),
  ADD UNIQUE KEY `admID_2` (`admID`),
  ADD UNIQUE KEY `Firstname` (`Firstname`,`Lastname`,`Middlename`);

--
-- Indexes for table `classschedules`
--
ALTER TABLE `classschedules`
  ADD PRIMARY KEY (`ScheduleID`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `curriculum`
--
ALTER TABLE `curriculum`
  ADD PRIMARY KEY (`CurriculumID`),
  ADD UNIQUE KEY `unique_curriculum` (`CourseID`,`SubjectID`,`YearLevelID`,`SemesterID`);

--
-- Indexes for table `instructor`
--
ALTER TABLE `instructor`
  ADD PRIMARY KEY (`instructorID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Firstname` (`Firstname`,`Lastname`,`Middlename`),
  ADD UNIQUE KEY `insID` (`insID`);

--
-- Indexes for table `makeup_requests`
--
ALTER TABLE `makeup_requests`
  ADD PRIMARY KEY (`RequestID`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`NotificationID`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`RoomID`);

--
-- Indexes for table `roomtypes`
--
ALTER TABLE `roomtypes`
  ADD PRIMARY KEY (`RoomTypeID`);

--
-- Indexes for table `schoolyears`
--
ALTER TABLE `schoolyears`
  ADD PRIMARY KEY (`SchoolYearID`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`SectionID`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`SemesterID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`studentID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Firstname` (`Firstname`,`Lastname`,`Middlename`),
  ADD UNIQUE KEY `maID` (`maID`);

--
-- Indexes for table `student_notifications`
--
ALTER TABLE `student_notifications`
  ADD PRIMARY KEY (`NotificationID`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`SubjectID`),
  ADD UNIQUE KEY `unique_subject_course` (`SubjectCode`,`CourseID`);

--
-- Indexes for table `teachersubjects`
--
ALTER TABLE `teachersubjects`
  ADD PRIMARY KEY (`TeacherSubjectID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`);

--
-- Indexes for table `yearlevels`
--
ALTER TABLE `yearlevels`
  ADD PRIMARY KEY (`YearLevelID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `classschedules`
--
ALTER TABLE `classschedules`
  MODIFY `ScheduleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `curriculum`
--
ALTER TABLE `curriculum`
  MODIFY `CurriculumID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT for table `instructor`
--
ALTER TABLE `instructor`
  MODIFY `instructorID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `makeup_requests`
--
ALTER TABLE `makeup_requests`
  MODIFY `RequestID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `NotificationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `RoomID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `roomtypes`
--
ALTER TABLE `roomtypes`
  MODIFY `RoomTypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `schoolyears`
--
ALTER TABLE `schoolyears`
  MODIFY `SchoolYearID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `SectionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `SemesterID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `studentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `student_notifications`
--
ALTER TABLE `student_notifications`
  MODIFY `NotificationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=433;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `teachersubjects`
--
ALTER TABLE `teachersubjects`
  MODIFY `TeacherSubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=233;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `yearlevels`
--
ALTER TABLE `yearlevels`
  MODIFY `YearLevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
