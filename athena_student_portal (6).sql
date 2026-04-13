-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 06:41 PM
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
-- Database: `athena_student_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `first_name`, `last_name`, `created_at`) VALUES
(6, 'Admin', 'Test', '2026-01-28 20:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `record_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('present','absent','late') NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_records`
--

INSERT INTO `attendance_records` (`record_id`, `session_id`, `student_id`, `status`, `recorded_at`) VALUES
(2, 2, 12, 'present', '2026-01-20 17:53:29'),
(4, 7, 12, 'present', '2026-01-20 18:01:09'),
(5, 4, 12, 'present', '2026-01-20 18:08:06'),
(6, 3, 12, 'late', '2026-01-20 18:08:20'),
(7, 27, 12, 'present', '2026-02-16 11:34:47');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `session_id` int(11) NOT NULL,
  `recurring_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_sessions`
--

INSERT INTO `attendance_sessions` (`session_id`, `recurring_id`, `session_date`, `start_time`, `end_time`, `location`, `created_at`) VALUES
(2, 8, '2026-02-02', '10:00:00', '12:00:00', 'Room 101', '2026-01-20 17:50:58'),
(3, 8, '2026-01-26', '10:00:00', '12:00:00', 'Room 101', '2026-01-20 17:59:03'),
(4, 10, '2026-01-21', '10:00:00', '12:00:00', 'Room 101', '2026-01-20 17:59:03'),
(5, 1, '2026-01-26', '14:00:00', '16:00:00', 'Room A101', '2026-01-20 18:01:05'),
(6, 2, '2026-01-21', '14:00:00', '16:00:00', 'Room A101', '2026-01-20 18:01:05'),
(7, 3, '2026-01-20', '10:00:00', '12:00:00', 'Lab B202', '2026-01-20 18:01:05'),
(8, 3, '2026-01-27', '10:00:00', '12:00:00', 'Lab B202', '2026-01-20 18:01:05'),
(9, 4, '2026-01-22', '10:00:00', '12:00:00', 'Lab B202', '2026-01-20 18:01:05'),
(10, 5, '2026-01-26', '09:00:00', '11:00:00', 'Lecture Hall C301', '2026-01-20 18:01:05'),
(11, 6, '2026-01-23', '13:00:00', '15:00:00', 'Lecture Hall C301', '2026-01-20 18:01:05'),
(12, 1, '2026-02-09', '14:00:00', '16:00:00', 'Room A101', '2026-02-03 11:57:29'),
(13, 2, '2026-02-04', '14:00:00', '16:00:00', 'Room A101', '2026-02-03 11:57:29'),
(14, 3, '2026-02-03', '10:00:00', '12:00:00', 'Lab B202', '2026-02-03 11:57:29'),
(15, 3, '2026-02-10', '10:00:00', '12:00:00', 'Lab B202', '2026-02-03 11:57:29'),
(16, 4, '2026-02-05', '10:00:00', '12:00:00', 'Lab B202', '2026-02-03 11:57:29'),
(17, 5, '2026-02-09', '09:00:00', '11:00:00', 'Lecture Hall C301', '2026-02-03 11:57:29'),
(18, 6, '2026-02-06', '13:00:00', '15:00:00', 'Lecture Hall C301', '2026-02-03 11:57:29'),
(19, 7, '2026-02-04', '15:00:00', '17:00:00', 'Seminar Room D105', '2026-02-03 11:57:29'),
(20, 8, '2026-02-09', '10:00:00', '12:00:00', 'Room 101', '2026-02-03 11:57:29'),
(21, 10, '2026-02-04', '10:00:00', '12:00:00', 'Room 101', '2026-02-03 11:57:29'),
(22, 1, '2026-02-16', '14:00:00', '16:00:00', 'Room A101', '2026-02-16 11:34:15'),
(23, 1, '2026-02-23', '14:00:00', '16:00:00', 'Room A101', '2026-02-16 11:34:15'),
(24, 2, '2026-02-18', '14:00:00', '16:00:00', 'Room A101', '2026-02-16 11:34:15'),
(25, 3, '2026-02-17', '10:00:00', '12:00:00', 'Lab B202', '2026-02-16 11:34:15'),
(26, 4, '2026-02-19', '10:00:00', '12:00:00', 'Lab B202', '2026-02-16 11:34:15'),
(27, 5, '2026-02-16', '09:00:00', '11:00:00', 'Lecture Hall C301', '2026-02-16 11:34:15'),
(28, 5, '2026-02-23', '09:00:00', '11:00:00', 'Lecture Hall C301', '2026-02-16 11:34:15'),
(29, 6, '2026-02-20', '13:00:00', '15:00:00', 'Lecture Hall C301', '2026-02-16 11:34:15'),
(30, 8, '2026-02-16', '10:00:00', '12:00:00', 'Room 101', '2026-02-16 11:34:15'),
(31, 8, '2026-02-23', '10:00:00', '12:00:00', 'Room 101', '2026-02-16 11:34:15'),
(32, 10, '2026-02-18', '10:00:00', '12:00:00', 'Room 101', '2026-02-16 11:34:15');

-- --------------------------------------------------------

--
-- Table structure for table `badge_types`
--

CREATE TABLE `badge_types` (
  `badge_type_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  `points_value` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `badge_types`
--

INSERT INTO `badge_types` (`badge_type_id`, `name`, `description`, `icon_url`, `points_value`) VALUES
(1, 'Newcomer', 'Welcome to Athena! You\'ve just started your journey.', 'images/newcomer_badge.png', 50),
(2, 'First Submission', 'Your first assignment submitted — great start!', 'images/helpfulpeer_badge.png', 100),
(3, 'Consistent Learner', 'Submitted assignments for 5 consecutive weeks.', 'images/consistentlearner_badge.png', 250),
(4, 'Perfect Attendance', '100% attendance in a module for one month.', 'https://example.com/icons/perfect-attendance.png', 300),
(5, 'Top Performer', 'Achieved the highest grade in a module assignment.', 'https://example.com/icons/top-performer.png', 400),
(6, 'Academic Excellence', 'Average grade above 85% across all modules.', 'https://example.com/icons/academic-excellence.png', 500),
(7, 'Discussion Star', 'Posted 10 high-quality contributions in discussions.', 'https://example.com/icons/discussion-star.png', 200),
(8, 'Team Player', 'Successfully collaborated on a group project.', 'https://example.com/icons/team-player.png', 350),
(9, 'Creative Mind', 'Submitted an outstanding creative project or presentation.', 'https://example.com/icons/creative-mind.png', 450),
(10, 'Marathon Runner', 'Completed all assignments in a semester on time.', 'https://example.com/icons/marathon-runner.png', 600),
(11, 'Helpful Peer', 'Helped 5 classmates with questions or resources.', 'images/helpfulpeer_badge.png', 150),
(12, 'Early Bird', 'Submitted an assignment more than 48 hours before the deadline.', 'https://example.com/icons/early-bird.png', 120),
(13, 'Rising Star', 'Improved your average grade by 10% from last semester.', 'https://example.com/icons/rising-star.png', 350),
(14, 'Master Collaborator', 'Completed 5 group projects with positive peer feedback.', 'https://example.com/icons/master-collaborator.png', 500),
(15, 'Semester Champion', 'Highest overall points in your course for the semester.', 'https://example.com/icons/semester-champion.png', 1000),
(16, 'Veteran Scholar', 'Completed 3 full academic years with consistent performance.', 'https://example.com/icons/veteran-scholar.png', 1500),
(17, 'Legendary Learner', 'Reached 5000 total points — truly exceptional!', 'https://example.com/icons/legendary-learner.png', 5000);

-- --------------------------------------------------------

--
-- Table structure for table `conversation`
--

CREATE TABLE `conversation` (
  `conversation_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `is_group` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversation`
--

INSERT INTO `conversation` (`conversation_id`, `name`, `is_group`, `created_at`) VALUES
(1, 'New Chat', 0, '2025-12-30 21:01:20'),
(2, 'New Chat', 0, '2025-12-30 21:01:31'),
(3, 'The Boys', 1, '2025-12-30 21:14:30'),
(4, 'fsd', 1, '2026-01-01 16:39:03'),
(5, 'asdhgjkdash', 1, '2026-01-01 18:20:06'),
(6, 'asddasadsc', 1, '2026-01-01 18:23:12'),
(7, 'sfdfsd', 1, '2026-01-01 18:25:39'),
(8, '', 0, '2026-01-03 08:25:07'),
(9, '', 0, '2026-01-03 08:27:13'),
(10, '', 0, '2026-01-03 08:30:38'),
(11, '', 0, '2026-01-03 08:32:03'),
(12, '', 0, '2026-01-03 08:32:07'),
(13, 'Jake Semmens', 1, '2026-01-03 08:32:31'),
(14, 'Emma Lee', 0, '2026-01-03 08:33:29'),
(15, 'group', 1, '2026-01-03 08:45:40'),
(16, 'delete me', 1, '2026-01-03 08:54:44'),
(17, 'saSAsaddsa', 1, '2026-01-03 09:06:25'),
(18, 'Clara Mendez', 0, '2026-01-03 19:22:57'),
(19, 'addasd', 1, '2026-01-03 19:23:07'),
(20, 'David Rossi', 0, '2026-01-13 12:09:33'),
(21, 'Emma Lee', 0, '2026-01-13 12:11:16'),
(22, 'Alice Smith', 0, '2026-01-13 12:12:33'),
(23, 'Emma Lee', 0, '2026-01-20 10:32:49'),
(24, 'Emma Lee', 0, '2026-01-20 10:33:29'),
(25, 'Clara Mendez', 0, '2026-01-20 10:33:40'),
(26, 'James Brown', 0, '2026-01-20 10:33:52'),
(27, 'sdaASDDS', 1, '2026-01-20 10:34:02'),
(28, 'asdas', 1, '2026-01-20 18:34:54'),
(29, 'fdssdf', 1, '2026-02-02 17:22:46'),
(30, 'Jake Semmens', 1, '2026-02-03 10:21:19'),
(31, 'Alice Smith', 0, '2026-02-03 10:27:29'),
(32, 'Alice Smith', 0, '2026-02-03 10:41:24'),
(33, 'Alice Smith', 0, '2026-02-03 11:02:38'),
(34, 'Projecto', 1, '2026-02-03 11:02:47'),
(35, 'Alice  Amith', 0, '2026-02-03 21:19:24'),
(36, 'Alice  Amith', 0, '2026-02-09 17:02:45'),
(37, 'group', 1, '2026-02-09 17:03:02'),
(38, 'Mary Johnson', 0, '2026-03-13 13:51:27'),
(39, 'Group Project', 1, '2026-03-13 14:01:05');

-- --------------------------------------------------------

--
-- Table structure for table `conversation_members`
--

CREATE TABLE `conversation_members` (
  `member_id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversation_members`
--

INSERT INTO `conversation_members` (`member_id`, `conversation_id`, `user_id`, `joined_at`) VALUES
(2, 1, 14, '2026-01-03 08:07:26'),
(4, 2, 14, '2026-01-03 08:07:26'),
(5, 2, 15, '2026-01-03 08:07:26'),
(7, 3, 14, '2026-01-03 08:07:26'),
(8, 3, 15, '2026-01-03 08:07:26'),
(10, 4, 14, '2026-01-03 08:07:26'),
(11, 4, 15, '2026-01-03 08:07:26'),
(12, 4, 16, '2026-01-03 08:07:26'),
(14, 5, 15, '2026-01-03 08:07:26'),
(17, 6, 15, '2026-01-03 08:07:26'),
(20, 7, 15, '2026-01-03 08:07:26'),
(24, 8, 17, '2026-01-03 08:25:07'),
(25, 8, 18, '2026-01-03 08:25:07'),
(26, 9, 17, '2026-01-03 08:27:13'),
(27, 9, 15, '2026-01-03 08:27:13'),
(28, 10, 17, '2026-01-03 08:30:38'),
(29, 10, 5, '2026-01-03 08:30:38'),
(30, 11, 17, '2026-01-03 08:32:03'),
(31, 11, 18, '2026-01-03 08:32:03'),
(32, 12, 17, '2026-01-03 08:32:07'),
(33, 12, 5, '2026-01-03 08:32:07'),
(36, 13, 14, '2026-01-03 08:32:31'),
(37, 13, 16, '2026-01-03 08:32:31'),
(38, 13, 20, '2026-01-03 08:32:31'),
(39, 14, 17, '2026-01-03 08:33:29'),
(40, 14, 16, '2026-01-03 08:33:29'),
(44, 15, 14, '2026-01-03 08:45:40'),
(45, 15, 15, '2026-01-03 08:45:40'),
(48, 16, 15, '2026-01-03 08:54:44'),
(49, 16, 20, '2026-01-03 08:54:44'),
(53, 17, 15, '2026-01-03 09:06:25'),
(54, 17, 16, '2026-01-03 09:06:25'),
(55, 17, 20, '2026-01-03 09:06:25'),
(56, 18, 17, '2026-01-03 19:22:57'),
(57, 18, 14, '2026-01-03 19:22:57'),
(58, 18, 16, '2026-01-03 19:22:57'),
(59, 18, 18, '2026-01-03 19:22:57'),
(63, 19, 14, '2026-01-03 19:23:07'),
(64, 19, 15, '2026-01-03 19:23:07'),
(65, 20, 13, '2026-01-13 12:09:33'),
(66, 20, 15, '2026-01-13 12:09:33'),
(67, 21, 13, '2026-01-13 12:11:16'),
(68, 21, 16, '2026-01-13 12:11:16'),
(69, 22, 12, '2026-01-13 12:12:33'),
(70, 22, 17, '2026-01-13 12:12:33'),
(71, 23, 13, '2026-01-20 10:32:49'),
(72, 23, 16, '2026-01-20 10:32:49'),
(73, 23, 18, '2026-01-20 10:32:49'),
(74, 24, 13, '2026-01-20 10:33:29'),
(75, 24, 16, '2026-01-20 10:33:29'),
(76, 24, 18, '2026-01-20 10:33:29'),
(77, 25, 13, '2026-01-20 10:33:40'),
(78, 25, 14, '2026-01-20 10:33:40'),
(79, 25, 15, '2026-01-20 10:33:40'),
(80, 25, 20, '2026-01-20 10:33:40'),
(81, 26, 13, '2026-01-20 10:33:52'),
(82, 26, 20, '2026-01-20 10:33:52'),
(84, 27, 6, '2026-01-20 10:34:02'),
(85, 27, 17, '2026-01-20 10:34:02'),
(86, 27, 14, '2026-01-20 10:34:02'),
(87, 27, 16, '2026-01-20 10:34:02'),
(88, 27, 18, '2026-01-20 10:34:02'),
(91, 27, 19, '2026-01-20 11:34:13'),
(92, 27, 20, '2026-01-20 11:34:16'),
(93, 28, 13, '2026-01-20 18:34:54'),
(94, 28, 17, '2026-01-20 18:34:54'),
(95, 28, 15, '2026-01-20 18:34:54'),
(96, 28, 20, '2026-01-20 18:34:54'),
(98, 29, 13, '2026-02-02 17:22:46'),
(99, 29, 15, '2026-02-02 17:22:46'),
(100, 30, 13, '2026-02-03 10:21:19'),
(101, 30, 14, '2026-02-03 10:21:19'),
(102, 30, 15, '2026-02-03 10:21:19'),
(103, 30, 16, '2026-02-03 10:21:19'),
(104, 30, 12, '2026-02-03 10:25:02'),
(105, 30, 17, '2026-02-03 10:25:02'),
(106, 31, 13, '2026-02-03 10:27:29'),
(107, 31, 17, '2026-02-03 10:27:29'),
(108, 32, 13, '2026-02-03 10:41:24'),
(110, 33, 23, '2026-02-03 11:02:38'),
(112, 34, 23, '2026-02-03 11:02:47'),
(113, 34, 6, '2026-02-03 11:02:47'),
(114, 34, 12, '2026-02-03 11:02:47'),
(116, 35, 23, '2026-02-03 21:19:24'),
(117, 35, 12, '2026-02-03 21:19:24'),
(118, 36, 6, '2026-02-09 17:02:45'),
(119, 36, 12, '2026-02-09 17:02:45'),
(121, 37, 6, '2026-02-09 17:03:02'),
(122, 37, 12, '2026-02-09 17:03:02'),
(124, 38, 23, '2026-03-13 13:51:27'),
(125, 38, 19, '2026-03-13 13:51:27'),
(126, 39, 16, '2026-03-13 14:01:05'),
(127, 39, 12, '2026-03-13 14:01:05'),
(128, 39, 13, '2026-03-13 14:01:05'),
(129, 39, 14, '2026-03-13 14:01:05');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `lecturer_id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `department_id`, `lecturer_id`, `course_name`, `description`, `banner_image`) VALUES
(1, 1, 17, 'Software Engineering', 'Learn software development lifecycle, agile methodologies, and programming practices.', 'images/software engineering_banner.jpg'),
(2, 2, 18, 'Psychology', 'Introduction to human behavior, cognitive processes, and mental health.', 'images/psycology_banner.jpg'),
(3, 3, 19, 'Childcare', 'Study early childhood development, care practices, and child psychology.', 'images/childcare_banner.jpg'),
(4, 1, 20, 'Cybersecurity', 'Understand network security, threats, and protection mechanisms.', 'images/cybersecurity_banner.jpg'),
(5, 4, 21, 'Business ', 'Explore business principles, management, marketing, and entrepreneurship.', 'images/business_banner.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `lecturers`
--

CREATE TABLE `lecturers` (
  `lecturer_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecturers`
--

INSERT INTO `lecturers` (`lecturer_id`, `first_name`, `last_name`, `course_id`) VALUES
(17, 'Alice', 'Smith', 1),
(18, 'John', 'Doe', 2),
(19, 'Mary', 'Johnson', 3),
(20, 'James', 'Brown', 4),
(21, 'Patricia', 'Davis', 5),
(24, 'Lecturer', 'Tester', 0);

-- --------------------------------------------------------

--
-- Table structure for table `lectures_recurring`
--

CREATE TABLE `lectures_recurring` (
  `recurring_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `day_of_week` tinyint(4) NOT NULL COMMENT '1 = Monday, 2 = Tuesday, ..., 7 = Sunday',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `type` enum('lecture','seminar','lab','tutorial') DEFAULT 'lecture',
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL COMMENT 'lecturer_id or admin',
  `is_active` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lectures_recurring`
--

INSERT INTO `lectures_recurring` (`recurring_id`, `module_id`, `day_of_week`, `start_time`, `end_time`, `location`, `type`, `description`, `start_date`, `end_date`, `created_at`, `created_by`, `is_active`) VALUES
(1, 1, 1, '14:00:00', '16:00:00', 'Room A101', 'lecture', 'Core coding lecture - programming concepts & practice', '2026-02-01', '2026-05-05', '2026-01-02 20:36:16', NULL, 1),
(2, 1, 3, '14:00:00', '16:00:00', 'Room A101', 'lecture', 'Core coding lecture - programming concepts & practice', '2026-02-01', '2026-05-05', '2026-01-02 20:36:16', NULL, 1),
(3, 2, 2, '10:00:00', '12:00:00', 'Lab B202', 'lab', 'Relational databases & SQL lab session', '2026-02-02', '2026-05-06', '2026-01-02 20:36:16', NULL, 1),
(4, 2, 4, '10:00:00', '12:00:00', 'Lab B202', 'lab', 'Relational databases & SQL lab session', '2026-02-02', '2026-05-06', '2026-01-02 20:36:16', NULL, 1),
(5, 3, 1, '09:00:00', '11:00:00', 'Lecture Hall C301', 'lecture', 'Object-Oriented Programming concepts & design patterns', '2026-02-01', '2026-05-05', '2026-01-02 20:36:16', NULL, 1),
(6, 3, 5, '13:00:00', '15:00:00', 'Lecture Hall C301', 'lecture', 'Object-Oriented Programming concepts & design patterns', '2026-02-01', '2026-05-05', '2026-01-02 20:36:16', NULL, 1),
(7, 4, 3, '15:00:00', '17:00:00', 'Seminar Room D105', 'seminar', 'SDLC processes, requirements, deployment & agile', '2026-02-03', '2026-05-07', '2026-01-02 20:36:16', NULL, 1),
(8, 1, 1, '10:00:00', '12:00:00', 'Room 101', 'lecture', NULL, '2026-01-01', '2026-06-30', '2026-01-20 17:48:54', NULL, 1),
(10, 1, 3, '10:00:00', '12:00:00', 'Room 101', 'lecture', NULL, '2026-01-01', '2026-06-30', '2026-01-20 17:54:46', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `conversation_id`, `sender_id`, `message`, `sent_at`, `is_read`, `updated_at`, `created_at`, `read_at`) VALUES
(1, 1, 12, 'asdhkjasd', '2025-12-30 21:01:39', 0, '2025-12-30 21:01:39', '2025-12-30 21:01:39', NULL),
(2, 3, 12, 'hello', '2025-12-30 21:14:45', 1, '2026-01-13 12:08:23', '2025-12-30 21:14:45', NULL),
(3, 3, 12, 'this is it', '2025-12-30 21:14:55', 1, '2026-01-13 12:08:23', '2025-12-30 21:14:55', NULL),
(4, 8, 17, 'Conversation started.', '2026-01-03 08:25:07', 0, '2026-01-03 08:25:07', '2026-01-03 08:25:07', NULL),
(5, 9, 17, 'Conversation started.', '2026-01-03 08:27:13', 0, '2026-01-03 08:27:13', '2026-01-03 08:27:13', NULL),
(6, 10, 17, 'Conversation started.', '2026-01-03 08:30:38', 0, '2026-01-03 08:30:38', '2026-01-03 08:30:38', NULL),
(7, 11, 17, 'Conversation started.', '2026-01-03 08:32:03', 0, '2026-01-03 08:32:03', '2026-01-03 08:32:03', NULL),
(8, 12, 17, 'Conversation started.', '2026-01-03 08:32:07', 0, '2026-01-03 08:32:07', '2026-01-03 08:32:07', NULL),
(9, 13, 17, 'Group chat \'Jake Semmens\' created.', '2026-01-03 08:32:31', 1, '2026-01-13 12:08:27', '2026-01-03 08:32:31', NULL),
(10, 14, 17, 'Conversation started with Emma Lee.', '2026-01-03 08:33:29', 0, '2026-01-03 08:33:29', '2026-01-03 08:33:29', NULL),
(11, 11, 17, 'adsdas', '2026-01-03 08:43:20', 0, '2026-01-03 08:43:20', '2026-01-03 08:43:20', NULL),
(12, 11, 17, 'adsa', '2026-01-03 08:43:24', 0, '2026-01-03 08:43:24', '2026-01-03 08:43:24', NULL),
(13, 15, 17, 'Group chat \'group\' created.', '2026-01-03 08:45:40', 1, '2026-01-03 13:59:43', '2026-01-03 08:45:40', NULL),
(14, 15, 17, 'sdaasdasd', '2026-01-03 08:45:51', 1, '2026-01-03 13:59:43', '2026-01-03 08:45:51', NULL),
(15, 15, 17, 'asdas', '2026-01-03 08:46:05', 1, '2026-01-03 13:59:43', '2026-01-03 08:46:05', NULL),
(16, 16, 17, 'Group chat \'delete me\' created.', '2026-01-03 08:54:44', 1, '2026-01-13 12:19:24', '2026-01-03 08:54:44', NULL),
(17, 17, 17, 'Group chat \'saSAsaddsa\' created.', '2026-01-03 09:06:25', 1, '2026-01-03 10:55:12', '2026-01-03 09:06:25', NULL),
(18, 18, 17, 'Conversation started with Clara Mendez.', '2026-01-03 19:22:57', 0, '2026-01-03 19:22:57', '2026-01-03 19:22:57', NULL),
(19, 19, 17, 'Group chat \'addasd\' created.', '2026-01-03 19:23:07', 1, '2026-01-03 19:44:43', '2026-01-03 19:23:07', NULL),
(20, 20, 13, 'Conversation started with David Rossi.', '2026-01-13 12:09:33', 0, '2026-01-13 12:09:33', '2026-01-13 12:09:33', NULL),
(21, 20, 13, 'Hello', '2026-01-13 12:09:38', 0, '2026-01-13 12:09:38', '2026-01-13 12:09:38', NULL),
(22, 21, 13, 'Conversation started with Emma Lee.', '2026-01-13 12:11:16', 0, '2026-01-13 12:11:16', '2026-01-13 12:11:16', NULL),
(23, 21, 13, 'Hello', '2026-01-13 12:11:20', 0, '2026-01-13 12:11:20', '2026-01-13 12:11:20', NULL),
(24, 22, 12, 'Conversation started with Alice Smith.', '2026-01-13 12:12:33', 1, '2026-01-20 10:47:37', '2026-01-13 12:12:33', NULL),
(25, 22, 12, 'Hello', '2026-01-13 12:12:37', 1, '2026-01-20 10:47:37', '2026-01-13 12:12:37', NULL),
(26, 24, 13, 'Conversation started with Emma Lee.', '2026-01-20 10:33:29', 0, '2026-01-20 10:33:29', '2026-01-20 10:33:29', NULL),
(27, 25, 13, 'Conversation started with Clara Mendez.', '2026-01-20 10:33:40', 0, '2026-01-20 10:33:40', '2026-01-20 10:33:40', NULL),
(28, 26, 13, 'Conversation started with James Brown.', '2026-01-20 10:33:52', 0, '2026-01-20 10:33:52', '2026-01-20 10:33:52', NULL),
(29, 27, 13, 'Group chat \'sdaASDDS\' created.', '2026-01-20 10:34:02', 1, '2026-01-20 10:50:04', '2026-01-20 10:34:02', NULL),
(30, 28, 13, 'Group chat \'asdas\' created.', '2026-01-20 18:34:54', 0, '2026-01-20 18:34:54', '2026-01-20 18:34:54', NULL),
(31, 28, 13, 'look at this', '2026-01-20 18:36:47', 0, '2026-01-20 18:36:47', '2026-01-20 18:36:47', NULL),
(32, 29, 23, 'Group chat \'fdssdf\' created.', '2026-02-02 17:22:46', 1, '2026-02-03 10:20:51', '2026-02-02 17:22:46', NULL),
(33, 30, 13, 'Group chat \'Jake Semmens\' created.', '2026-02-03 10:21:19', 0, '2026-02-03 10:21:19', '2026-02-03 10:21:19', NULL),
(34, 31, 13, 'Conversation started with Alice Smith.', '2026-02-03 10:27:29', 1, '2026-02-16 11:35:47', '2026-02-03 10:27:29', NULL),
(35, 32, 13, 'Conversation started with Alice Smith.', '2026-02-03 10:41:24', 1, '2026-02-16 11:35:50', '2026-02-03 10:41:24', NULL),
(36, 31, 13, 'asdjkhkdsaasd', '2026-02-03 10:48:10', 1, '2026-02-16 11:35:47', '2026-02-03 10:48:10', NULL),
(37, 33, 23, 'Conversation started with Alice Smith.', '2026-02-03 11:02:38', 1, '2026-02-16 11:35:42', '2026-02-03 11:02:38', NULL),
(38, 34, 23, 'Group chat \'Projecto\' created.', '2026-02-03 11:02:47', 1, '2026-02-09 17:02:38', '2026-02-03 11:02:47', NULL),
(39, 35, 23, 'Conversation started with Alice  Amith.', '2026-02-03 21:19:24', 0, '2026-02-03 21:19:24', '2026-02-03 21:19:24', NULL),
(40, 36, 6, 'Conversation started with Alice  Amith.', '2026-02-09 17:02:45', 1, '2026-02-16 11:35:29', '2026-02-09 17:02:45', NULL),
(41, 37, 6, 'Group chat \'group\' created.', '2026-02-09 17:03:02', 1, '2026-02-16 11:35:24', '2026-02-09 17:03:02', NULL),
(42, 38, 23, 'Conversation started with Mary Johnson.', '2026-03-13 13:51:27', 0, '2026-03-13 13:51:27', '2026-03-13 13:51:27', NULL),
(43, 38, 23, 'Hello, I have a quick question about the upcoming assignment', '2026-03-13 13:51:44', 0, '2026-03-13 13:51:44', '2026-03-13 13:51:44', NULL),
(44, 39, 16, 'Group chat \'Group Project\' created.', '2026-03-13 14:01:05', 0, '2026-03-13 14:01:05', '2026-03-13 14:01:05', NULL),
(45, 39, 16, 'Hello, shall we meet Thursday at 2pm in the library?', '2026-03-13 14:02:26', 0, '2026-03-13 14:02:26', '2026-03-13 14:02:26', NULL),
(46, 39, 16, 'Document', '2026-03-13 14:03:33', 0, '2026-03-13 14:03:33', '2026-03-13 14:03:33', NULL),
(47, 39, 16, 'adssa', '2026-03-13 14:06:02', 0, '2026-03-13 14:06:02', '2026-03-13 14:06:02', NULL),
(48, 39, 16, 'dsfdssfd', '2026-03-13 14:09:21', 0, '2026-03-13 14:09:21', '2026-03-13 14:09:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `message_attachments`
--

CREATE TABLE `message_attachments` (
  `attachment_id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `file_type` enum('image','file') NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_attachments`
--

INSERT INTO `message_attachments` (`attachment_id`, `message_id`, `file_url`, `file_type`, `uploaded_at`) VALUES
(1, 3, 'uploads/1767129295_Literature Review.docx', 'image', '2025-12-30 21:14:55'),
(2, 15, 'uploads/chat_attachments/msg_6958d74d4776b_15.docx', 'file', '2026-01-03 08:46:05'),
(3, 31, 'uploads/chat_attachments/msg_696fcb3f37ca3_28.png', 'image', '2026-01-20 18:36:47'),
(4, 45, 'uploads/chat_attachments/msg_69b418f22b5cc_39.txt', 'file', '2026-03-13 14:02:26'),
(5, 46, 'uploads/chat_attachments/msg_69b41935eb466_39.txt', 'file', '2026-03-13 14:03:33'),
(6, 47, 'uploads/chat_attachments/msg_69b419ca877e1_39.txt', 'file', '2026-03-13 14:06:02'),
(7, 48, 'uploads/chat_attachments/msg_69b41a9178153_39.txt', 'file', '2026-03-13 14:09:21');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `module_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`module_id`, `course_id`, `title`, `slug`, `description`) VALUES
(1, 1, 'Software Development Lifecycle', 'software-development-lifecycle', 'Learn the full SDLC process from requirements gathering to deployment.'),
(2, 1, 'Object-Oriented Programming', 'object-oriented-programming', 'Introduction to OOP concepts and implementation in popular languages.'),
(3, 1, 'Database Systems', 'database-systems', 'Learn relational databases, SQL, and data modeling principles.'),
(4, 2, 'Introduction to Psychology', 'introduction-to-psychology', 'Overview of psychology and human behavior.'),
(5, 2, 'Cognitive Psychology', 'cognitive-psychology', 'Study of mental processes such as memory, perception, and problem-solving.'),
(6, 2, 'Developmental Psychology', 'developmental-psychology', 'Learn about human development from infancy to adulthood.'),
(7, 3, 'Early Childhood Development', 'early-childhood-development', 'Understand physical, emotional, and cognitive development in young children.'),
(8, 3, 'Child Health and Nutrition', 'child-health-and-nutrition', 'Learn about proper nutrition, health, and wellbeing for children.'),
(9, 3, 'Play and Learning', 'play-and-learning', 'Explore play-based learning strategies and classroom activities.'),
(10, 4, 'Network Security', 'network-security', 'Learn how to secure networks and prevent unauthorized access.'),
(11, 4, 'Cryptography', 'cryptography', 'Introduction to encryption, hashing, and securing data.'),
(12, 4, 'Ethical Hacking', 'ethical-hacking', 'Learn how to identify vulnerabilities and protect systems.'),
(13, 5, 'Introduction to Business', 'introduction-to-business', 'Overview of business concepts, structures, and management.'),
(14, 5, 'Marketing Principles', 'marketing-principles', 'Learn about marketing strategies, consumer behavior, and branding.'),
(15, 5, 'Finance and Accounting', 'finance-and-accounting', 'Basic principles of finance, accounting, and budgeting.');

-- --------------------------------------------------------

--
-- Table structure for table `module_materials`
--

CREATE TABLE `module_materials` (
  `material_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `uploaded_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `module_materials`
--

INSERT INTO `module_materials` (`material_id`, `module_id`, `title`, `description`, `file_url`, `uploaded_at`, `uploaded_by`) VALUES
(1, 1, 'SDLC Lecture Slides', 'Overview of SDLC phases', 'materials/software_engineering/sdlc_slides.pdf', '2026-01-01 19:42:57', 17),
(2, 1, 'Agile Methodology Guide', 'Scrum and Kanban basics', 'materials/software_engineering/agile_guide.pdf', '2026-01-01 19:42:57', 17),
(3, 1, 'SDLC Video Lecture', 'Step-by-step SDLC walkthrough', 'materials/software_engineering/sdlc_video.mp4', '2026-01-01 19:42:57', 17),
(4, 1, 'Requirements Gathering', 'How to gather and document requirements', 'materials/software_engineering/requirements.pdf', '2026-01-01 19:42:57', 17),
(5, 1, 'Design Patterns', 'Introduction to common design patterns', 'materials/software_engineering/design_patterns.pdf', '2026-01-01 19:42:57', 17),
(6, 1, 'Testing Basics', 'Unit and integration testing overview', 'materials/software_engineering/testing_basics.pdf', '2026-01-01 19:42:57', 17),
(7, 1, 'Deployment Guide', 'Deploying software to production', 'materials/software_engineering/deployment.pdf', '2026-01-01 19:42:57', 17),
(8, 1, 'Case Study: Real SDLC Project', 'Example project with SDLC', 'materials/software_engineering/case_study.pdf', '2026-01-01 19:42:57', 17),
(9, 1, 'SDLC Quiz', 'Test your SDLC knowledge', 'materials/software_engineering/sdlc_quiz.pdf', '2026-01-01 19:42:57', 17),
(10, 1, 'Final Project Instructions', 'Details for module final project', 'materials/software_engineering/final_project.pdf', '2026-01-01 19:42:57', 17),
(11, 2, 'OOP Video Lecture', 'Introduction to Object-Oriented Programming', 'materials/software_engineering/oop_video.mp4', '2026-01-01 19:42:57', 17),
(12, 2, 'OOP Lecture Slides', 'Core OOP concepts', 'materials/software_engineering/oop_slides.pdf', '2026-01-01 19:42:57', 17),
(13, 2, 'Classes and Objects Tutorial', 'Creating classes and objects in practice', 'materials/software_engineering/classes_objects.pdf', '2026-01-01 19:42:57', 17),
(14, 2, 'Inheritance and Polymorphism', 'Implementing inheritance and polymorphism', 'materials/software_engineering/inheritance.pdf', '2026-01-01 19:42:57', 17),
(15, 2, 'Encapsulation & Abstraction', 'Best practices in OOP', 'materials/software_engineering/encapsulation.pdf', '2026-01-01 19:42:57', 17),
(16, 2, 'OOP Exercises', 'Hands-on coding exercises', 'materials/software_engineering/oop_exercises.pdf', '2026-01-01 19:42:57', 17),
(17, 2, 'Design Patterns', 'OOP design pattern examples', 'materials/software_engineering/design_patterns.pdf', '2026-01-01 19:42:57', 17),
(18, 2, 'Debugging OOP Code', 'Tips for debugging object-oriented code', 'materials/software_engineering/debugging.pdf', '2026-01-01 19:42:57', 17),
(19, 2, 'OOP Quiz', 'Test your understanding of OOP', 'materials/software_engineering/oop_quiz.pdf', '2026-01-01 19:42:57', 17),
(20, 2, 'Final Lab Project', 'OOP practical project', 'materials/software_engineering/final_lab.pdf', '2026-01-01 19:42:57', 17),
(21, 3, 'Database Systems Slides', 'Introduction to relational databases', 'materials/software_engineering/db_slides.pdf', '2026-01-01 19:42:57', 17),
(22, 3, 'SQL Basics Tutorial', 'Writing SQL queries', 'materials/software_engineering/sql_basics.pdf', '2026-01-01 19:42:57', 17),
(23, 3, 'Normalization Guide', 'Database normalization rules', 'materials/software_engineering/normalization.pdf', '2026-01-01 19:42:57', 17),
(24, 3, 'ER Diagrams', 'Creating Entity-Relationship diagrams', 'materials/software_engineering/er_diagrams.pdf', '2026-01-01 19:42:57', 17),
(25, 3, 'Database Lab Exercises', 'Practice SQL queries', 'materials/software_engineering/db_lab.pdf', '2026-01-01 19:42:57', 17),
(26, 3, 'Indexes and Keys', 'Understanding primary, foreign keys', 'materials/software_engineering/keys.pdf', '2026-01-01 19:42:57', 17),
(27, 3, 'Stored Procedures', 'Creating and using stored procedures', 'materials/software_engineering/stored_procedures.pdf', '2026-01-01 19:42:57', 17),
(28, 3, 'Transactions', 'ACID properties and transaction management', 'materials/software_engineering/transactions.pdf', '2026-01-01 19:42:57', 17),
(29, 3, 'SQL Quiz', 'Test your database knowledge', 'materials/software_engineering/sql_quiz.pdf', '2026-01-01 19:42:57', 17),
(30, 3, 'Final Database Project', 'Build a small database system', 'materials/software_engineering/final_db_project.pdf', '2026-01-01 19:42:57', 17),
(31, 4, 'Psychology Lecture Slides', 'Overview of psychology and human behavior', 'materials/psychology/intro_psychology.pdf', '2026-01-01 19:42:57', 18),
(32, 4, 'Video Lecture: History of Psychology', 'From Freud to modern psychology', 'materials/psychology/history_video.mp4', '2026-01-01 19:42:57', 18),
(33, 4, 'Key Theories Notes', 'Behaviorism, Cognitivism, Humanism', 'materials/psychology/theories.pdf', '2026-01-01 19:42:57', 18),
(34, 4, 'Case Studies', 'Famous psychological case studies', 'materials/psychology/case_studies.pdf', '2026-01-01 19:42:57', 18),
(35, 4, 'Research Methods', 'Experimental, observational, and survey methods', 'materials/psychology/research_methods.pdf', '2026-01-01 19:42:57', 18),
(36, 4, 'Psychology Quiz', 'Introductory assessment', 'materials/psychology/quiz1.pdf', '2026-01-01 19:42:57', 18),
(37, 4, 'Reading Material', 'Selected psychology papers', 'materials/psychology/reading1.pdf', '2026-01-01 19:42:57', 18),
(38, 4, 'Video Tutorial: Human Behavior', 'Analysis of behavioral patterns', 'materials/psychology/human_behavior.mp4', '2026-01-01 19:42:57', 18),
(39, 4, 'Ethics in Psychology', 'Understanding ethics and consent', 'materials/psychology/ethics.pdf', '2026-01-01 19:42:57', 18),
(40, 4, 'Final Exam Review', 'Review of key concepts', 'materials/psychology/final_review.pdf', '2026-01-01 19:42:57', 18),
(41, 5, 'Cognitive Processes Slides', 'Memory, attention, and perception', 'materials/psychology/cognitive_slides.pdf', '2026-01-01 19:42:57', 18),
(42, 5, 'Video Lecture: Cognition', 'Introduction to cognitive psychology', 'materials/psychology/cognition_video.mp4', '2026-01-01 19:42:57', 18),
(43, 5, 'Memory Techniques', 'How humans encode and recall info', 'materials/psychology/memory.pdf', '2026-01-01 19:42:57', 18),
(44, 5, 'Perception Exercises', 'Interactive activities on perception', 'materials/psychology/perception.pdf', '2026-01-01 19:42:57', 18),
(45, 5, 'Problem Solving Lecture', 'Thinking and reasoning skills', 'materials/psychology/problem_solving.pdf', '2026-01-01 19:42:57', 18),
(46, 5, 'Cognitive Quiz', 'Test understanding of cognition', 'materials/psychology/cognitive_quiz.pdf', '2026-01-01 19:42:57', 18),
(47, 5, 'Reading Material 2', 'Selected papers on cognition', 'materials/psychology/reading2.pdf', '2026-01-01 19:42:57', 18),
(48, 5, 'Attention & Focus', 'Understanding attention mechanisms', 'materials/psychology/attention.pdf', '2026-01-01 19:42:57', 18),
(49, 5, 'Language & Thought', 'How language shapes cognition', 'materials/psychology/language.pdf', '2026-01-01 19:42:57', 18),
(50, 5, 'Final Project Guidelines', 'Cognitive psychology practical task', 'materials/psychology/final_project.pdf', '2026-01-01 19:42:57', 18),
(51, 6, 'Developmental Stages Slides', 'Infancy to adulthood development', 'materials/psychology/development_slides.pdf', '2026-01-01 19:42:57', 18),
(52, 6, 'Video Lecture: Lifespan Development', 'Physical, emotional, cognitive changes', 'materials/psychology/lifespan_video.mp4', '2026-01-01 19:42:57', 18),
(53, 6, 'Childhood Case Studies', 'Examples of developmental milestones', 'materials/psychology/childhood_case.pdf', '2026-01-01 19:42:57', 18),
(54, 6, 'Adolescence Notes', 'Cognitive and social development', 'materials/psychology/adolescence.pdf', '2026-01-01 19:42:57', 18),
(55, 6, 'Adult Development', 'Changes in adulthood', 'materials/psychology/adult_development.pdf', '2026-01-01 19:42:57', 18),
(56, 6, 'Development Quiz', 'Test your knowledge', 'materials/psychology/development_quiz.pdf', '2026-01-01 19:42:57', 18),
(57, 6, 'Parenting Guide', 'How environment affects development', 'materials/psychology/parenting.pdf', '2026-01-01 19:42:57', 18),
(58, 6, 'Reading Material 3', 'Selected papers on developmental psychology', 'materials/psychology/reading3.pdf', '2026-01-01 19:42:57', 18),
(59, 6, 'Ethics in Developmental Studies', 'Consent and protection guidelines', 'materials/psychology/ethics_dev.pdf', '2026-01-01 19:42:57', 18),
(60, 6, 'Final Project Instructions', 'Developmental psychology assignment', 'materials/psychology/final_project.pdf', '2026-01-01 19:42:57', 18),
(61, 7, 'Development Slides', 'Physical, emotional, cognitive development', 'materials/childcare/development_slides.pdf', '2026-01-01 19:42:57', 19),
(62, 7, 'Video Lecture', 'Introduction to early childhood development', 'materials/childcare/early_childhood_video.mp4', '2026-01-01 19:42:57', 19),
(63, 7, 'Observation Techniques', 'Recording child behaviour', 'materials/childcare/observation.pdf', '2026-01-01 19:42:57', 19),
(64, 7, 'Development Quiz', 'Test your knowledge', 'materials/childcare/development_quiz.pdf', '2026-01-01 19:42:57', 19),
(65, 7, 'Case Studies', 'Real examples of child development', 'materials/childcare/case_studies.pdf', '2026-01-01 19:42:57', 19),
(66, 7, 'Parent Interaction Guide', 'Engaging with parents effectively', 'materials/childcare/parent_interaction.pdf', '2026-01-01 19:42:57', 19),
(67, 7, 'Cognitive Exercises', 'Activities to stimulate learning', 'materials/childcare/cognitive_exercises.pdf', '2026-01-01 19:42:57', 19),
(68, 7, 'Play-based Learning Notes', 'Importance of play', 'materials/childcare/play_notes.pdf', '2026-01-01 19:42:57', 19),
(69, 7, 'Safety Guidelines', 'Health and safety for children', 'materials/childcare/safety.pdf', '2026-01-01 19:42:57', 19),
(70, 7, 'Final Assignment', 'Practical childcare project', 'materials/childcare/final_project.pdf', '2026-01-01 19:42:57', 19),
(71, 8, 'Nutrition Slides', 'Basics of child nutrition', 'materials/childcare/nutrition_slides.pdf', '2026-01-01 19:42:57', 19),
(72, 8, 'Healthy Meal Plans', 'Sample menus for children', 'materials/childcare/meal_plans.pdf', '2026-01-01 19:42:57', 19),
(73, 8, 'Video Lecture', 'Health and wellness tips', 'materials/childcare/health_video.mp4', '2026-01-01 19:42:57', 19),
(74, 8, 'Growth Monitoring', 'Tracking child growth', 'materials/childcare/growth_monitoring.pdf', '2026-01-01 19:42:57', 19),
(75, 8, 'Common Illnesses', 'Identifying and preventing illnesses', 'materials/childcare/illnesses.pdf', '2026-01-01 19:42:57', 19),
(76, 8, 'Nutrition Quiz', 'Test your knowledge', 'materials/childcare/nutrition_quiz.pdf', '2026-01-01 19:42:57', 19),
(77, 8, 'Safety Guidelines', 'Health and safety', 'materials/childcare/safety.pdf', '2026-01-01 19:42:57', 19),
(78, 8, 'Exercise Activities', 'Physical activities for children', 'materials/childcare/exercises.pdf', '2026-01-01 19:42:57', 19),
(79, 8, 'Reading Material', 'Selected papers on nutrition', 'materials/childcare/reading.pdf', '2026-01-01 19:42:57', 19),
(80, 8, 'Final Project', 'Nutrition assignment', 'materials/childcare/final_project.pdf', '2026-01-01 19:42:57', 19),
(81, 9, 'Play-based Learning Slides', 'Learning through play', 'materials/childcare/play_slides.pdf', '2026-01-01 19:42:57', 19),
(82, 9, 'Video Lecture', 'Play in the classroom', 'materials/childcare/play_video.mp4', '2026-01-01 19:42:57', 19),
(83, 9, 'Activity Ideas', 'Creative activities for children', 'materials/childcare/activity_ideas.pdf', '2026-01-01 19:42:57', 19),
(84, 9, 'Observation Guidelines', 'How to observe play', 'materials/childcare/observation.pdf', '2026-01-01 19:42:57', 19),
(85, 9, 'Play Quiz', 'Test your knowledge', 'materials/childcare/play_quiz.pdf', '2026-01-01 19:42:57', 19),
(86, 9, 'Classroom Management', 'Organizing play activities', 'materials/childcare/classroom.pdf', '2026-01-01 19:42:57', 19),
(87, 9, 'Reading Material', 'Selected papers on play-based learning', 'materials/childcare/reading.pdf', '2026-01-01 19:42:57', 19),
(88, 9, 'Project Guidelines', 'Play project instructions', 'materials/childcare/project.pdf', '2026-01-01 19:42:57', 19),
(89, 9, 'Parent Engagement', 'Working with families', 'materials/childcare/parent_engagement.pdf', '2026-01-01 19:42:57', 19),
(90, 9, 'Final Assignment', 'Play and learning assignment', 'materials/childcare/final_project.pdf', '2026-01-01 19:42:57', 19),
(91, 10, 'Network Security Slides', 'Securing networks and protocols', 'materials/cybersecurity/network_slides.pdf', '2026-01-01 19:42:57', 20),
(92, 10, 'Firewall Configuration', 'Setting up firewalls', 'materials/cybersecurity/firewalls.pdf', '2026-01-01 19:42:57', 20),
(93, 10, 'VPN Setup Guide', 'Using VPNs securely', 'materials/cybersecurity/vpn.pdf', '2026-01-01 19:42:57', 20),
(94, 10, 'Threat Analysis', 'Identifying threats', 'materials/cybersecurity/threats.pdf', '2026-01-01 19:42:57', 20),
(95, 10, 'Security Policies', 'Creating effective policies', 'materials/cybersecurity/policies.pdf', '2026-01-01 19:42:57', 20),
(96, 10, 'Incident Response', 'Handling breaches', 'materials/cybersecurity/incident_response.pdf', '2026-01-01 19:42:57', 20),
(97, 10, 'Network Quiz', 'Test your knowledge', 'materials/cybersecurity/network_quiz.pdf', '2026-01-01 19:42:57', 20),
(98, 10, 'Lab Exercise', 'Hands-on network security lab', 'materials/cybersecurity/lab.pdf', '2026-01-01 19:42:57', 20),
(99, 10, 'Reading Material', 'Articles on network security', 'materials/cybersecurity/reading.pdf', '2026-01-01 19:42:57', 20),
(100, 10, 'Final Lab Project', 'Network security project', 'materials/cybersecurity/final_lab.pdf', '2026-01-01 19:42:57', 20),
(101, 11, 'Cryptography Slides', 'Encryption, hashing, and integrity', 'materials/cybersecurity/crypto_slides.pdf', '2026-01-01 19:42:57', 20),
(102, 11, 'Video Lecture', 'Introduction to cryptography', 'materials/cybersecurity/crypto_video.mp4', '2026-01-01 19:42:57', 20),
(103, 11, 'Symmetric Encryption Guide', 'AES and DES explained', 'materials/cybersecurity/symmetric.pdf', '2026-01-01 19:42:57', 20),
(104, 11, 'Asymmetric Encryption Guide', 'RSA and key management', 'materials/cybersecurity/asymmetric.pdf', '2026-01-01 19:42:57', 20),
(105, 11, 'Hash Functions', 'SHA, MD5 overview', 'materials/cybersecurity/hash.pdf', '2026-01-01 19:42:57', 20),
(106, 11, 'Crypto Quiz', 'Test your knowledge', 'materials/cybersecurity/quiz.pdf', '2026-01-01 19:42:57', 20),
(107, 11, 'Digital Signatures', 'Signing and verifying documents', 'materials/cybersecurity/signatures.pdf', '2026-01-01 19:42:57', 20),
(108, 11, 'Lab Exercises', 'Cryptography practicals', 'materials/cybersecurity/lab.pdf', '2026-01-01 19:42:57', 20),
(109, 11, 'Reading Material', 'Selected articles on cryptography', 'materials/cybersecurity/reading.pdf', '2026-01-01 19:42:57', 20),
(110, 11, 'Final Project', 'Cryptography assignment', 'materials/cybersecurity/final_project.pdf', '2026-01-01 19:42:57', 20),
(111, 12, 'Ethical Hacking Slides', 'Learn to identify vulnerabilities', 'materials/cybersecurity/ethical_slides.pdf', '2026-01-01 19:42:57', 20),
(112, 12, 'Video Lecture', 'Introduction to penetration testing', 'materials/cybersecurity/ethical_video.mp4', '2026-01-01 19:42:57', 20),
(113, 12, 'Tools Tutorial', 'Using Kali Linux, Nmap, and Wireshark', 'materials/cybersecurity/tools.pdf', '2026-01-01 19:42:57', 20),
(114, 12, 'Vulnerability Assessment', 'Finding weak points in systems', 'materials/cybersecurity/vuln_assessment.pdf', '2026-01-01 19:42:57', 20),
(115, 12, 'Ethics in Hacking', 'Legal and ethical considerations', 'materials/cybersecurity/ethics.pdf', '2026-01-01 19:42:57', 20),
(116, 12, 'Ethical Hacking Quiz', 'Test your knowledge', 'materials/cybersecurity/quiz.pdf', '2026-01-01 19:42:57', 20),
(117, 12, 'Lab Exercises', 'Practical hacking labs', 'materials/cybersecurity/lab.pdf', '2026-01-01 19:42:57', 20),
(118, 12, 'Report Writing', 'Documenting findings', 'materials/cybersecurity/report.pdf', '2026-01-01 19:42:57', 20),
(119, 12, 'Case Studies', 'Famous penetration tests', 'materials/cybersecurity/case_studies.pdf', '2026-01-01 19:42:57', 20),
(120, 12, 'Final Lab Project', 'Hands-on ethical hacking project', 'materials/cybersecurity/final_lab.pdf', '2026-01-01 19:42:57', 20),
(121, 13, 'Business Slides', 'Overview of business concepts', 'materials/business/intro_slides.pdf', '2026-01-01 19:42:57', 21),
(122, 13, 'Video Lecture', 'Business fundamentals', 'materials/business/intro_video.mp4', '2026-01-01 19:42:57', 21),
(123, 13, 'Case Studies', 'Real-world business examples', 'materials/business/case_studies.pdf', '2026-01-01 19:42:57', 21),
(124, 13, 'Business Quiz', 'Test your knowledge', 'materials/business/quiz.pdf', '2026-01-01 19:42:57', 21),
(125, 13, 'Organizational Structures', 'Types of business structures', 'materials/business/org_structures.pdf', '2026-01-01 19:42:57', 21),
(126, 13, 'Reading Material', 'Selected papers on business', 'materials/business/reading.pdf', '2026-01-01 19:42:57', 21),
(127, 13, 'Project Guidelines', 'Business project instructions', 'materials/business/project.pdf', '2026-01-01 19:42:57', 21),
(128, 13, 'Management Principles', 'Key principles of management', 'materials/business/management.pdf', '2026-01-01 19:42:57', 21),
(129, 13, 'Marketing Overview', 'Introduction to marketing strategies', 'materials/business/marketing.pdf', '2026-01-01 19:42:57', 21),
(130, 13, 'Final Assignment', 'Business final assignment', 'materials/business/final_project.pdf', '2026-01-01 19:42:57', 21),
(131, 14, 'Marketing Slides', 'Consumer behavior and strategy', 'materials/business/marketing_slides.pdf', '2026-01-01 19:42:57', 21),
(132, 14, 'Video Lecture', 'Marketing principles', 'materials/business/marketing_video.mp4', '2026-01-01 19:42:57', 21),
(133, 14, 'Advertising Techniques', 'Effective advertising methods', 'materials/business/advertising.pdf', '2026-01-01 19:42:57', 21),
(134, 14, 'Market Research', 'Conducting surveys and analysis', 'materials/business/market_research.pdf', '2026-01-01 19:42:57', 21),
(135, 14, 'Marketing Quiz', 'Test your knowledge', 'materials/business/marketing_quiz.pdf', '2026-01-01 19:42:57', 21),
(136, 14, 'Case Studies', 'Marketing campaign examples', 'materials/business/case_studies.pdf', '2026-01-01 19:42:57', 21),
(137, 14, 'Reading Material', 'Selected articles on marketing', 'materials/business/reading.pdf', '2026-01-01 19:42:57', 21),
(138, 14, 'Digital Marketing Guide', 'SEO, social media, email marketing', 'materials/business/digital_marketing.pdf', '2026-01-01 19:42:57', 21),
(139, 14, 'Project Instructions', 'Marketing project assignment', 'materials/business/project.pdf', '2026-01-01 19:42:57', 21),
(140, 14, 'Final Exam Review', 'Key marketing topics', 'materials/business/final_review.pdf', '2026-01-01 19:42:57', 21),
(141, 15, 'Finance Slides', 'Basics of finance and budgeting', 'materials/business/finance_slides.pdf', '2026-01-01 19:42:57', 21),
(142, 15, 'Accounting Lecture', 'Introduction to accounting principles', 'materials/business/accounting.pdf', '2026-01-01 19:42:57', 21),
(143, 15, 'Financial Statements Guide', 'Balance sheet, income statement, cash flow', 'materials/business/statements.pdf', '2026-01-01 19:42:57', 21),
(144, 15, 'Budgeting Techniques', 'Planning and managing budgets', 'materials/business/budgeting.pdf', '2026-01-01 19:42:57', 21),
(145, 15, 'Finance Quiz', 'Test your knowledge', 'materials/business/finance_quiz.pdf', '2026-01-01 19:42:57', 21),
(146, 15, 'Case Studies', 'Financial analysis examples', 'materials/business/case_studies.pdf', '2026-01-01 19:42:57', 21),
(147, 15, 'Reading Material', 'Selected finance papers', 'materials/business/reading.pdf', '2026-01-01 19:42:57', 21),
(148, 15, 'Investment Principles', 'Basics of investing', 'materials/business/investment.pdf', '2026-01-01 19:42:57', 21),
(149, 15, 'Project Instructions', 'Finance project assignment', 'materials/business/project.pdf', '2026-01-01 19:42:57', 21),
(150, 15, 'Final Exam Review', 'Key finance topics', 'materials/business/final_review.pdf', '2026-01-01 19:42:57', 21);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(2, 18, 'New message from   in the chat', 0, '2026-01-03 08:43:20'),
(3, 18, 'New message from   in the chat', 0, '2026-01-03 08:43:24'),
(6, 14, 'New message from   in the chat', 0, '2026-01-03 08:45:51'),
(7, 15, 'New message from   in the chat', 0, '2026-01-03 08:45:51'),
(10, 14, 'New message from   in the chat', 0, '2026-01-03 08:46:05'),
(11, 15, 'New message from   in the chat', 0, '2026-01-03 08:46:05'),
(14, 14, 'A member has left the conversation.', 0, '2026-01-03 08:57:42'),
(15, 15, 'A member has left the conversation.', 0, '2026-01-03 08:57:42'),
(17, 14, 'A member has left the conversation.', 0, '2026-01-03 08:57:51'),
(19, 20, 'A member has left the conversation.', 0, '2026-01-03 08:57:51'),
(22, 15, 'A member has left the conversation.', 0, '2026-01-03 09:06:30'),
(24, 20, 'A member has left the conversation.', 0, '2026-01-03 09:06:30'),
(28, 14, 'A member has left the conversation.', 0, '2026-01-03 19:23:10'),
(29, 15, 'A member has left the conversation.', 0, '2026-01-03 19:23:10'),
(31, 14, 'A member has left the conversation.', 0, '2026-01-03 19:44:46'),
(32, 15, 'A member has left the conversation.', 0, '2026-01-03 19:44:46'),
(33, 14, 'A member has left the conversation.', 0, '2026-01-13 12:08:26'),
(34, 15, 'A member has left the conversation.', 0, '2026-01-13 12:08:26'),
(35, 14, 'A member has left the conversation.', 0, '2026-01-13 12:08:29'),
(37, 20, 'A member has left the conversation.', 0, '2026-01-13 12:08:29'),
(39, 14, 'A member has left the conversation.', 0, '2026-01-13 12:08:33'),
(40, 15, 'A member has left the conversation.', 0, '2026-01-13 12:08:33'),
(42, 15, 'A member has left the conversation.', 0, '2026-01-13 12:08:37'),
(44, 20, 'A member has left the conversation.', 0, '2026-01-13 12:08:37'),
(45, 15, 'New message from   in the chat', 0, '2026-01-13 12:09:38'),
(48, 14, 'A member has left the conversation.', 0, '2026-01-13 12:12:43'),
(49, 15, 'A member has left the conversation.', 0, '2026-01-13 12:12:43'),
(50, 15, 'A member has left the conversation.', 0, '2026-01-13 12:19:21'),
(52, 20, 'A member has left the conversation.', 0, '2026-01-13 12:19:21'),
(53, 14, 'A member has left the conversation.', 0, '2026-01-13 12:19:28'),
(54, 15, 'A member has left the conversation.', 0, '2026-01-13 12:19:28'),
(55, 14, 'A member has left the conversation.', 0, '2026-01-13 12:19:32'),
(56, 15, 'A member has left the conversation.', 0, '2026-01-13 12:19:32'),
(58, 15, 'A member has left the conversation.', 0, '2026-01-13 12:20:28'),
(59, 20, 'A member has left the conversation.', 0, '2026-01-13 12:20:28'),
(60, 6, 'A member has left the conversation.', 0, '2026-01-20 10:34:09'),
(61, 14, 'A member has left the conversation.', 0, '2026-01-20 10:34:09'),
(64, 18, 'A member has left the conversation.', 0, '2026-01-20 10:34:09'),
(65, 19, 'You have been added to the group chat: Group Chat', 0, '2026-01-20 11:34:13'),
(66, 20, 'You have been added to the group chat: Group Chat', 0, '2026-01-20 11:34:16'),
(71, 15, 'New message from   in the chat', 0, '2026-01-20 18:36:47'),
(73, 20, 'New message from   in the chat', 0, '2026-01-20 18:36:47'),
(78, 13, 'A member has left the conversation.', 0, '2026-02-02 17:22:57'),
(79, 15, 'A member has left the conversation.', 0, '2026-02-02 17:22:57'),
(80, 12, 'You have been added to the group chat: Group Chat', 0, '2026-02-03 10:25:02'),
(83, 12, 'You received 10 points for attending lecture session #27!', 0, '2026-02-16 11:34:47'),
(84, 12, 'You received +50 points from your lecturer!', 0, '2026-02-16 11:35:09'),
(85, 6, 'A member has left the conversation.', 0, '2026-02-16 11:35:33'),
(86, 12, 'A member has left the conversation.', 0, '2026-02-16 11:35:33'),
(87, 6, 'A member has left the conversation.', 0, '2026-02-16 11:35:37'),
(88, 12, 'A member has left the conversation.', 0, '2026-02-16 11:35:37'),
(89, 6, 'A member has left the conversation.', 0, '2026-02-16 11:35:41'),
(90, 12, 'A member has left the conversation.', 0, '2026-02-16 11:35:41'),
(91, 23, 'A member has left the conversation.', 0, '2026-02-16 11:35:41'),
(92, 23, 'A member has left the conversation.', 0, '2026-02-16 11:35:44'),
(93, 13, 'A member has left the conversation.', 0, '2026-02-16 11:35:52'),
(94, 19, 'New message from Kayleigh Moore in the chat', 0, '2026-03-13 13:51:44'),
(95, 12, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:02:26'),
(96, 13, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:02:26'),
(97, 14, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:02:26'),
(98, 12, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:03:33'),
(99, 13, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:03:33'),
(100, 14, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:03:33'),
(101, 12, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:06:02'),
(102, 13, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:06:02'),
(103, 14, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:06:02'),
(104, 12, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:09:21'),
(105, 13, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:09:21'),
(106, 14, 'New message from Emma Lee in the chat', 0, '2026-03-13 14:09:21');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `enrolment_year` year(4) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `enrolment_year`, `course_id`) VALUES
(12, 'Alice', 'Smith', '2023', 1),
(13, 'Bob', 'Khan', '2022', 2),
(14, 'Clara', 'Mendez', '2023', 3),
(15, 'David', 'Rossi', '2021', 4),
(16, 'Emma', 'Lee', '2023', 5),
(23, 'Kayleigh', 'Moore', '2026', 3);

-- --------------------------------------------------------

--
-- Table structure for table `student_badges`
--

CREATE TABLE `student_badges` (
  `reward_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `badge_type_id` int(11) NOT NULL,
  `earned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `awarded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `awarded_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_badges`
--

INSERT INTO `student_badges` (`reward_id`, `student_id`, `badge_type_id`, `earned_at`, `awarded_at`, `awarded_by`) VALUES
(47, 12, 1, '2025-09-15 09:00:00', '2025-09-15 09:00:00', NULL),
(48, 12, 2, '2025-10-01 13:30:00', '2025-10-01 13:30:00', NULL),
(49, 12, 4, '2025-11-20 09:15:00', '2025-11-20 09:15:00', NULL),
(50, 12, 5, '2025-12-10 16:45:00', '2025-12-10 16:45:00', NULL),
(51, 12, 6, '2026-01-05 11:00:00', '2026-01-05 11:00:00', NULL),
(52, 13, 1, '2025-09-20 07:45:00', '2025-09-20 07:45:00', NULL),
(53, 13, 3, '2025-11-10 13:20:00', '2025-11-10 13:20:00', NULL),
(54, 13, 7, '2025-12-05 17:30:00', '2025-12-05 17:30:00', NULL),
(55, 13, 11, '2026-01-15 10:10:00', '2026-01-15 10:10:00', NULL),
(56, 14, 1, '2025-10-05 11:00:00', '2025-10-05 11:00:00', NULL),
(57, 14, 8, '2025-12-20 15:45:00', '2025-12-20 15:45:00', NULL),
(58, 14, 9, '2026-01-10 14:00:00', '2026-01-10 14:00:00', NULL),
(59, 15, 1, '2025-09-25 08:30:00', '2025-09-25 08:30:00', NULL),
(60, 15, 12, '2025-10-15 07:00:00', '2025-10-15 07:00:00', NULL),
(61, 15, 3, '2025-11-30 16:20:00', '2025-11-30 16:20:00', NULL),
(62, 16, 1, '2025-10-10 10:15:00', '2025-10-10 10:15:00', NULL),
(63, 16, 13, '2026-01-20 13:45:00', '2026-01-20 13:45:00', NULL),
(64, 12, 16, '2026-01-21 20:26:16', '2026-01-21 20:26:16', 17),
(66, 12, 6, '2026-01-21 20:27:32', '2026-01-21 20:27:32', 17),
(67, 12, 6, '2026-01-21 20:27:44', '2026-01-21 20:27:44', 17),
(68, 23, 6, '2026-02-02 17:10:59', '2026-02-02 17:10:59', 19);

-- --------------------------------------------------------

--
-- Table structure for table `student_points`
--

CREATE TABLE `student_points` (
  `point_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `points` int(11) NOT NULL,
  `reason` varchar(100) NOT NULL,
  `awarded_by` int(11) DEFAULT NULL,
  `related_type` varchar(50) DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL,
  `awarded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_points`
--

INSERT INTO `student_points` (`point_id`, `student_id`, `points`, `reason`, `awarded_by`, `related_type`, `related_id`, `awarded_at`) VALUES
(1, 12, 50, 'Completed first assignment', NULL, NULL, NULL, '2025-12-30 19:50:47'),
(2, 13, 75, 'Perfect attendance', NULL, NULL, NULL, '2025-12-30 19:50:47'),
(3, 14, 30, 'Participated in seminar', NULL, NULL, NULL, '2025-12-30 19:50:47'),
(4, 15, 20, 'Extra credit', NULL, NULL, NULL, '2025-12-30 19:50:47'),
(5, 16, 10, 'Class participation', NULL, NULL, NULL, '2025-12-30 19:50:47'),
(6, 12, 10, 'Present at lecture session #2', 17, NULL, NULL, '2026-01-20 17:52:52'),
(7, 12, 10, 'Present at lecture session #2', 17, NULL, NULL, '2026-01-20 17:53:29'),
(8, 12, 10, 'Present at lecture session #7', 17, NULL, NULL, '2026-01-20 18:01:09'),
(9, 12, 10, 'Present at lecture session #4', 17, NULL, NULL, '2026-01-20 18:08:06'),
(11, 12, 40, 'Great Exam', 17, NULL, NULL, '2026-01-21 20:26:16'),
(13, 12, 100, 'Excellent work', 17, NULL, NULL, '2026-01-21 20:27:32'),
(14, 12, 100, 'Excellent Work', 17, NULL, NULL, '2026-01-21 20:27:44'),
(15, 23, 1000, 'Being Awesome', 19, NULL, NULL, '2026-02-02 17:10:59'),
(16, 12, 10, 'Present at lecture session #27', 17, NULL, NULL, '2026-02-16 11:34:47'),
(17, 12, 50, 'Positive attitude for learning', 17, NULL, NULL, '2026-02-16 11:35:09');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `submission_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `original_filename` varchar(255) DEFAULT NULL,
  `text_submission` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `grade` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `graded_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`submission_id`, `task_id`, `student_id`, `file_url`, `original_filename`, `text_submission`, `submitted_at`, `grade`, `feedback`, `graded_at`) VALUES
(1, 3, 12, 'uploads/submissions/sub_6958029b80ab5_12_3.docx', NULL, NULL, '2026-01-02 17:38:35', NULL, NULL, NULL),
(12, 5, 13, 'uploads/submissions/sub_695803c725fed_13_5.docx', NULL, NULL, '2026-01-02 17:43:35', NULL, NULL, NULL),
(13, 8, 14, 'uploads/submissions/sub_695809beefad5_14_8.docx', 'SOAC Independent Project Handbook 2025-6 v1.docx', NULL, '2026-01-02 18:09:02', NULL, NULL, NULL),
(14, 15, 16, 'uploads/submissions/sub_695809ecc3495_16_15.docx', 'Methodology Template - Project Proposal.docx', NULL, '2026-01-02 18:09:48', 85.00, 'Very Good, Well DOne', '2026-01-02 18:13:31'),
(15, 16, 12, 'uploads/submissions/sub_69591a5dab011_12_16.docx', 'Declaration and Form of Consent.docx', NULL, '2026-01-03 13:32:13', 100.00, 'Well Done', '2026-01-03 17:37:17'),
(16, 6, 13, 'uploads/submissions/sub_6966361e1e0e8_13_6.docx', 'Literature Review.docx', NULL, '2026-01-13 12:10:06', NULL, NULL, NULL),
(17, 4, 13, 'uploads/submissions/sub_696fcdb36e21c_13_4.zip', 'CBWS Assignment.zip', NULL, '2026-01-20 18:47:15', NULL, NULL, NULL),
(18, 1, 12, 'uploads/submissions/sub_696fce57c71f2_12_1.zip', 'CBWS Assignment.zip', NULL, '2026-01-20 18:49:59', NULL, NULL, NULL),
(19, 8, 23, 'uploads/submissions/sub_6981e59863eb4_23_8.zip', 'CBWS Assignment.zip', NULL, '2026-02-03 12:10:00', NULL, NULL, NULL),
(20, 7, 23, 'uploads/submissions/sub_69b416d433aae_23_7.zip', 'CBWS Assignment.zip', NULL, '2026-03-13 13:53:24', NULL, NULL, NULL),
(21, 9, 23, 'uploads/submissions/sub_69b41729a12f0_23_9.zip', 'CBWS Assignment.zip', NULL, '2026-03-13 13:54:49', NULL, NULL, NULL),
(22, 13, 16, 'uploads/submissions/sub_69b417f43c27c_16_13.zip', 'CBWS Assignment.zip', NULL, '2026-03-13 13:58:12', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `max_marks` decimal(5,2) DEFAULT 100.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`task_id`, `module_id`, `title`, `description`, `file_url`, `due_date`, `max_marks`, `created_at`) VALUES
(1, 1, 'SDLC Assignment', 'Complete a mini project following the Software Development Lifecycle steps.', 'files/sdlc_assignment.pdf', '2026-02-15 23:59:00', 100.00, '2026-01-01 19:56:47'),
(2, 2, 'OOP Project', 'Implement a simple object-oriented program with classes and inheritance.', 'files/oop_project.pdf', '2026-02-20 23:59:00', 100.00, '2026-01-01 19:56:47'),
(3, 3, 'Database Design', 'Design and populate a relational database with at least 3 tables.', 'files/database_design.pdf', '2026-02-25 23:59:00', 100.00, '2026-01-01 19:56:47'),
(4, 4, 'Intro Psychology Essay', 'Write a 1500-word essay summarizing the key concepts of psychology.', 'files/intro_psychology.pdf', '2026-03-01 23:59:00', 100.00, '2026-01-01 19:56:47'),
(5, 5, 'Cognitive Psychology Case Study', 'Analyze a case study on memory and perception.', 'files/cognitive_case.pdf', '2026-03-05 23:59:00', 100.00, '2026-01-01 19:56:47'),
(6, 6, 'Developmental Psychology Report', 'Prepare a report on human development stages from infancy to adulthood.', 'files/developmental_report.pdf', '2026-03-10 23:59:00', 100.00, '2026-01-01 19:56:47'),
(7, 7, 'Early Childhood Project', 'Create a lesson plan for early childhood development activities.', 'files/early_childhood_project.pdf', '2026-03-15 23:59:00', 100.00, '2026-01-01 19:56:47'),
(8, 8, 'Child Health Assignment', 'Prepare a report on child nutrition and health practices.', 'files/child_health_assignment.pdf', '2026-03-20 23:59:00', 100.00, '2026-01-01 19:56:47'),
(9, 9, 'Play & Learning Activity', 'Design a play-based learning activity for a classroom scenario.', 'files/play_learning.pdf', '2026-03-25 23:59:00', 100.00, '2026-01-01 19:56:47'),
(10, 10, 'Network Security Lab', 'Demonstrate securing a network against unauthorized access.', 'files/network_security_lab.pdf', '2026-03-30 23:59:00', 100.00, '2026-01-01 19:56:47'),
(11, 11, 'Cryptography Exercise', 'Encrypt and decrypt messages using basic cryptography techniques.', 'files/cryptography_exercise.pdf', '2026-04-05 23:59:00', 100.00, '2026-01-01 19:56:47'),
(12, 12, 'Ethical Hacking Task', 'Perform a penetration test on a sample system and submit a report.', 'files/ethical_hacking_task.pdf', '2026-04-10 23:59:00', 100.00, '2026-01-01 19:56:47'),
(13, 13, 'Intro to Business Report', 'Write a report on business structures and management principles.', 'files/intro_business_report.pdf', '2026-04-15 23:59:00', 100.00, '2026-01-01 19:56:47'),
(14, 14, 'Marketing Principles Project', 'Create a marketing strategy for a hypothetical product.', 'files/marketing_project.pdf', '2026-04-20 23:59:00', 100.00, '2026-01-01 19:56:47'),
(15, 15, 'Finance & Accounting Exercise', 'Prepare a budget and financial statements for a small business.', 'files/finance_exercise.pdf', '2026-04-25 23:59:00', 100.00, '2026-01-01 19:56:47'),
(16, 3, 'Database Demonstration', 'Demonstrate your database', 'uploads/task_instructions/task_6958c66be9b32_3.docx', '2026-01-16 00:00:00', 100.00, '2026-01-03 07:34:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','lecturer','admin','') NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp(6) NULL DEFAULT NULL ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `username`, `email`, `password_hash`, `role`, `profile_picture`, `created_at`) VALUES
(4, 'student', '1', 'student1', 'student1@test.com', '$2y$10$0SdLC3MxrHFy2xMgn0H4WeE59i8BMhKLYEMCR5KfDja8s093oUBS.', 'student', NULL, NULL),
(5, 'lecturer', '1', 'lecturer1', 'lecturer1@test.com', '$2y$10$0SdLC3MxrHFy2xMgn0H4WeE59i8BMhKLYEMCR5KfDja8s093oUBS.', 'lecturer', NULL, NULL),
(6, 'admin ', '1', 'admin1', 'admin1@test.com', '$2y$10$0SdLC3MxrHFy2xMgn0H4WeE59i8BMhKLYEMCR5KfDja8s093oUBS.', 'admin', NULL, NULL),
(12, 'Alice ', 'Amith', 'alice', 'alice@test.com', '$2y$10$ztSl9D3hQXihALkRs6gP9.hqtfvoqQpTYzgGqwGxkWGOsFfa85.Wa', 'student', NULL, NULL),
(13, 'Bob', 'Khan', 'bob', 'bob@test.com', '$2y$10$ztSl9D3hQXihALkRs6gP9.hqtfvoqQpTYzgGqwGxkWGOsFfa85.Wa', 'student', 'uploads/profiles/profile_69583206e729a_13.png', '2026-01-02 21:00:54.947383'),
(14, 'Clara', 'Mendez', 'clara', 'clara@test.com', '$2y$10$ztSl9D3hQXihALkRs6gP9.hqtfvoqQpTYzgGqwGxkWGOsFfa85.Wa', 'student', NULL, NULL),
(15, 'David', 'Rossi', 'david', 'david@test.com', '$2y$10$ztSl9D3hQXihALkRs6gP9.hqtfvoqQpTYzgGqwGxkWGOsFfa85.Wa', 'student', NULL, NULL),
(16, 'Emma', 'Lee', 'emma', 'emma@test.com', '$2y$10$ztSl9D3hQXihALkRs6gP9.hqtfvoqQpTYzgGqwGxkWGOsFfa85.Wa', 'student', 'uploads/profiles/profile_69b41ada2be43_16.png', '2026-03-13 14:10:34.180440'),
(17, 'Alice', 'Smith', 'asmith', 'alice.smith@example.com', '$2y$10$FILJa/.X.4NYIF6e./irxucpGMx7OzJx5MeYsYWnjboaU2XwBOzmC', 'lecturer', 'uploads/profiles/profile_69596ba26b0a3_17.png', '2026-01-03 19:18:58.439115'),
(18, 'John', 'Doe', 'jdoe', 'john.doe@example.com', '$2y$10$FILJa/.X.4NYIF6e./irxucpGMx7OzJx5MeYsYWnjboaU2XwBOzmC', 'lecturer', NULL, '2026-01-02 20:54:52.240805'),
(19, 'Mary', 'Johnson', 'mjohnson', 'mary.johnson@example.com', '$2y$10$FILJa/.X.4NYIF6e./irxucpGMx7OzJx5MeYsYWnjboaU2XwBOzmC', 'lecturer', NULL, '2026-01-02 20:54:52.243782'),
(20, 'James', 'Brown', 'jbrown', 'james.brown@example.com', '$2y$10$FILJa/.X.4NYIF6e./irxucpGMx7OzJx5MeYsYWnjboaU2XwBOzmC', 'lecturer', NULL, '2026-01-02 20:54:52.246860'),
(21, 'Patricia', 'Davies', 'pdavis', 'patricia.davis@example.com', '$2y$10$FILJa/.X.4NYIF6e./irxucpGMx7OzJx5MeYsYWnjboaU2XwBOzmC', 'lecturer', NULL, '2026-01-02 20:54:52.251104'),
(23, 'Kayleigh', 'Moore', 'kmoore', 'mkayleigh54321@gmail.com', '$2y$10$lF9xl1Kx8KO0fDNeYFCl2.3q4N1FZGskOYORLju.0vlNp6DTRUhWC', 'student', 'uploads/profiles/profile_6980dd4426e4c_23.jpg', '2026-02-02 17:22:12.160542'),
(24, 'Lecturer', 'Tester', 'LecturerTester', 'tester@lecturer.com', '$2y$10$zIklRsGzgSSQmaLG8i2L6uhgyKGSKmjgxjOoLK/18/HvJMWOFHVpm', 'lecturer', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_notes`
--

CREATE TABLE `user_notes` (
  `note_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('student','lecturer','admin') NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`record_id`),
  ADD UNIQUE KEY `session_id` (`session_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `recurring_id` (`recurring_id`);

--
-- Indexes for table `badge_types`
--
ALTER TABLE `badge_types`
  ADD PRIMARY KEY (`badge_type_id`);

--
-- Indexes for table `conversation`
--
ALTER TABLE `conversation`
  ADD PRIMARY KEY (`conversation_id`);

--
-- Indexes for table `conversation_members`
--
ALTER TABLE `conversation_members`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `unique_member` (`conversation_id`,`user_id`),
  ADD KEY `fk_member_user` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_id` (`course_id`),
  ADD UNIQUE KEY `department_id` (`department_id`,`lecturer_id`),
  ADD KEY `lecturer_id` (`lecturer_id`);

--
-- Indexes for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD PRIMARY KEY (`lecturer_id`),
  ADD UNIQUE KEY `lecturer_id` (`lecturer_id`),
  ADD KEY `fk_lecturers_course` (`course_id`);

--
-- Indexes for table `lectures_recurring`
--
ALTER TABLE `lectures_recurring`
  ADD PRIMARY KEY (`recurring_id`),
  ADD KEY `idx_module_dates` (`module_id`,`start_date`,`end_date`),
  ADD KEY `idx_day_time` (`day_of_week`,`start_time`),
  ADD KEY `lectures_recurring_ibfk_2` (`created_by`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `fk_message_conversation` (`conversation_id`),
  ADD KEY `fk_message_sender` (`sender_id`);

--
-- Indexes for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD PRIMARY KEY (`attachment_id`),
  ADD KEY `fk_attachment_message` (`message_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`),
  ADD UNIQUE KEY `module_id` (`module_id`,`course_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `couruse_id` (`course_id`);

--
-- Indexes for table `module_materials`
--
ALTER TABLE `module_materials`
  ADD PRIMARY KEY (`material_id`),
  ADD KEY `fk_material_module` (`module_id`),
  ADD KEY `fk_material_uploader` (`uploaded_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `student_badges`
--
ALTER TABLE `student_badges`
  ADD PRIMARY KEY (`reward_id`),
  ADD KEY `fk_student_badge_student` (`student_id`),
  ADD KEY `fk_student_badge_type` (`badge_type_id`),
  ADD KEY `awarded_by` (`awarded_by`) USING BTREE;

--
-- Indexes for table `student_points`
--
ALTER TABLE `student_points`
  ADD PRIMARY KEY (`point_id`),
  ADD KEY `fk_points_student` (`student_id`),
  ADD KEY `awarded_by` (`awarded_by`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD UNIQUE KEY `unique_submission` (`task_id`,`student_id`),
  ADD KEY `fk_submission_student` (`student_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`task_id`),
  ADD KEY `fk_task_module` (`module_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_notes`
--
ALTER TABLE `user_notes`
  ADD PRIMARY KEY (`note_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `badge_types`
--
ALTER TABLE `badge_types`
  MODIFY `badge_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `conversation`
--
ALTER TABLE `conversation`
  MODIFY `conversation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `conversation_members`
--
ALTER TABLE `conversation_members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lectures_recurring`
--
ALTER TABLE `lectures_recurring`
  MODIFY `recurring_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `message_attachments`
--
ALTER TABLE `message_attachments`
  MODIFY `attachment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `module_materials`
--
ALTER TABLE `module_materials`
  MODIFY `material_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `student_badges`
--
ALTER TABLE `student_badges`
  MODIFY `reward_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `student_points`
--
ALTER TABLE `student_points`
  MODIFY `point_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `user_notes`
--
ALTER TABLE `user_notes`
  MODIFY `note_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`session_id`),
  ADD CONSTRAINT `attendance_records_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

--
-- Constraints for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `attendance_sessions_ibfk_1` FOREIGN KEY (`recurring_id`) REFERENCES `lectures_recurring` (`recurring_id`) ON DELETE CASCADE;

--
-- Constraints for table `conversation_members`
--
ALTER TABLE `conversation_members`
  ADD CONSTRAINT `fk_member_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `conversation` (`conversation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_member_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `lectureid` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD CONSTRAINT `fk_lecturers_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `lecturer_id` FOREIGN KEY (`lecturer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lectures_recurring`
--
ALTER TABLE `lectures_recurring`
  ADD CONSTRAINT `lectures_recurring_ibfk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lectures_recurring_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_message_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `conversation` (`conversation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_message_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD CONSTRAINT `fk_attachment_message` FOREIGN KEY (`message_id`) REFERENCES `messages` (`message_id`) ON DELETE CASCADE;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `couruse_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `module_materials`
--
ALTER TABLE `module_materials`
  ADD CONSTRAINT `fk_material_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_material_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `student_id` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `student_badges`
--
ALTER TABLE `student_badges`
  ADD CONSTRAINT `fk_student_badge_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_student_badge_type` FOREIGN KEY (`badge_type_id`) REFERENCES `badge_types` (`badge_type_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_points`
--
ALTER TABLE `student_points`
  ADD CONSTRAINT `fk_points_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_points_ibfk_1` FOREIGN KEY (`awarded_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `fk_submission_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_submission_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`task_id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_task_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_notes`
--
ALTER TABLE `user_notes`
  ADD CONSTRAINT `user_notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
