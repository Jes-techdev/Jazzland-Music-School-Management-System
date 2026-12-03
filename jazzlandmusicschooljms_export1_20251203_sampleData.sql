-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 08:08 AM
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
-- Database: `jazzlandmusicschooljms`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_type` enum('individual','group') NOT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `capacity` smallint(5) UNSIGNED DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled','no_show') NOT NULL DEFAULT 'pending',
  `location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `requested_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `course_id`, `appointment_type`, `start_at`, `end_at`, `capacity`, `status`, `location`, `notes`, `cancellation_reason`, `created_by`, `requested_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'individual', '2026-11-23 11:00:00', '2026-11-23 12:00:00', 1, 'confirmed', NULL, NULL, NULL, 1, NULL, '2026-11-24 10:12:10', '2026-11-24 10:12:10'),
(2, 1, 'group', '2026-11-30 10:30:00', '2026-11-30 11:30:00', 10, 'completed', NULL, NULL, NULL, 1, NULL, '2026-11-24 10:13:18', '2026-11-24 10:20:22'),
(3, 1, 'individual', '2026-12-07 10:20:00', '2026-12-07 11:20:00', 1, 'cancelled', NULL, NULL, 'Will be travelling.', 1, NULL, '2026-11-24 10:21:09', '2026-11-24 10:21:25'),
(4, 1, 'individual', '2026-12-07 11:00:00', '2026-12-07 12:00:00', 1, 'confirmed', NULL, NULL, NULL, 1, NULL, '2026-11-24 10:29:19', '2026-11-24 10:29:19'),
(5, 1, 'group', '2026-12-14 10:00:00', '2026-12-14 12:00:00', 10, 'confirmed', NULL, 'Group appointment with new student.', NULL, 1, NULL, '2026-11-24 10:30:58', '2026-11-24 10:30:58'),
(6, 1, 'individual', '2026-11-30 12:00:00', '2026-11-30 13:00:00', 1, 'confirmed', NULL, 'Requesting lesson for child Student5', NULL, NULL, 4, '2026-11-24 14:00:05', '2026-11-24 16:11:16'),
(7, 1, 'individual', '2026-11-30 11:00:00', '2026-11-30 12:00:00', 1, 'confirmed', NULL, 'Request to see manager approve.', NULL, NULL, 4, '2026-11-26 08:45:03', '2026-11-26 08:46:48'),
(8, 1, 'individual', '2026-11-30 10:00:00', '2026-11-30 11:00:00', 1, 'confirmed', NULL, 'Requesting for manager to approve with instructor.', NULL, NULL, 4, '2026-11-26 09:02:36', '2026-11-26 09:04:25'),
(9, 3, 'individual', '2026-12-08 10:00:00', '2026-12-08 14:00:00', 1, 'confirmed', NULL, 'Request.', NULL, NULL, 4, '2026-11-26 09:28:15', '2026-11-26 09:29:15'),
(10, 3, 'group', '2026-12-11 12:00:00', '2026-12-11 16:00:00', 100, 'cancelled', NULL, 'New request for manager to also ascertain my details.', 'Cancelled by parent.', NULL, 4, '2026-11-26 09:34:01', '2026-11-27 06:27:11'),
(11, 3, 'individual', '2026-12-07 09:00:00', '2026-12-07 13:05:00', 1, 'cancelled', NULL, 'New request in milestone 8E', 'Testing cancellation to show notifications.', NULL, 4, '2026-11-27 06:25:54', '2026-11-27 13:23:19'),
(12, 3, 'individual', '2026-11-27 14:10:00', '2026-11-27 14:15:00', 1, 'completed', NULL, 'Creating lesson to test marking attendance', NULL, NULL, 4, '2026-11-27 11:07:22', '2026-11-27 11:17:04'),
(13, 3, 'individual', '2026-11-28 16:00:00', '2026-11-28 17:00:00', 1, 'confirmed', 'Main desk', 'New appointment to test notifications.', NULL, 1, NULL, '2026-11-27 13:03:57', '2026-11-27 13:03:57');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_histories`
--

CREATE TABLE `appointment_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment_histories`
--

INSERT INTO `appointment_histories` (`id`, `appointment_id`, `user_id`, `action`, `old_status`, `new_status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-11-24 10:12:10', '2026-11-24 10:12:10'),
(2, 2, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-11-24 10:13:18', '2026-11-24 10:13:18'),
(3, 2, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-30 10:00:00 to 2026-11-30 11:30:00. Previous course ID: 1', '2026-11-24 10:19:58', '2026-11-24 10:19:58'),
(4, 2, 1, 'status_changed', 'confirmed', 'completed', 'Appointment status updated by manager.', '2026-11-24 10:20:22', '2026-11-24 10:20:22'),
(5, 3, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-11-24 10:21:09', '2026-11-24 10:21:09'),
(6, 3, 1, 'cancelled', 'confirmed', 'cancelled', 'Will be travelling.', '2026-11-24 10:21:25', '2026-11-24 10:21:25'),
(7, 4, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-11-24 10:29:19', '2026-11-24 10:29:19'),
(8, 5, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-11-24 10:30:58', '2026-11-24 10:30:58'),
(9, 6, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-30 12:00:00 to 2026-11-30 13:00:00. Previous course ID: 1', '2026-11-24 14:31:28', '2026-11-24 14:31:28'),
(10, 6, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-30 12:00:00 to 2026-11-30 13:00:00. Previous course ID: 1', '2026-11-24 14:32:12', '2026-11-24 14:32:12'),
(11, 6, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-11-24 16:11:16', '2026-11-24 16:11:16'),
(12, 7, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-30 11:00:00 to 2026-11-30 12:00:00. Previous course ID: 1', '2026-11-26 08:46:40', '2026-11-26 08:46:40'),
(13, 7, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-11-26 08:46:48', '2026-11-26 08:46:48'),
(14, 8, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-29 10:00:00 to 2026-11-29 11:00:00. Previous course ID: 1', '2026-11-26 09:04:17', '2026-11-26 09:04:17'),
(15, 8, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-11-26 09:04:25', '2026-11-26 09:04:25'),
(16, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:00:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-11-26 09:29:06', '2026-11-26 09:29:06'),
(17, 9, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-11-26 09:29:15', '2026-11-26 09:29:15'),
(18, 10, 4, 'cancelled', 'pending', 'cancelled', 'Lesson request cancelled by parent.', '2026-11-27 06:27:11', '2026-11-27 06:27:11'),
(19, 12, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-27 14:10:00 to 2026-11-27 18:10:00. Previous course ID: 3', '2026-11-27 11:08:40', '2026-11-27 11:08:40'),
(20, 12, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-11-27 11:08:44', '2026-11-27 11:08:44'),
(21, 12, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-27 14:10:00 to 2026-11-27 18:10:00. Previous course ID: 3', '2026-11-27 11:13:36', '2026-11-27 11:13:36'),
(22, 12, 5, 'lesson_completed', 'confirmed', 'completed', 'Lesson marked as completed by the instructor.', '2026-11-27 11:17:04', '2026-11-27 11:17:04'),
(23, 13, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-11-27 13:03:58', '2026-11-27 13:03:58'),
(24, 11, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-07 09:00:00 to 2026-12-07 13:00:00. Previous course ID: 3', '2026-11-27 13:13:45', '2026-11-27 13:13:45'),
(25, 11, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-11-27 13:14:11', '2026-11-27 13:14:11'),
(26, 11, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-07 09:00:00 to 2026-12-07 13:00:00. Previous course ID: 3', '2026-11-27 13:20:25', '2026-11-27 13:20:25'),
(27, 11, 1, 'cancelled', 'confirmed', 'cancelled', 'Testing cancellation to show notifications.', '2026-11-27 13:23:19', '2026-11-27 13:23:19');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_instructor`
--

CREATE TABLE `appointment_instructor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment_instructor`
--

INSERT INTO `appointment_instructor` (`id`, `appointment_id`, `instructor_id`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '2026-11-24 10:12:10', '2026-11-24 10:12:10'),
(2, 2, 3, '2026-11-24 10:13:18', '2026-11-24 10:13:18'),
(3, 3, 3, '2026-11-24 10:21:09', '2026-11-24 10:21:09'),
(4, 4, 3, '2026-11-24 10:29:19', '2026-11-24 10:29:19'),
(5, 5, 3, '2026-11-24 10:30:58', '2026-11-24 10:30:58'),
(6, 6, 4, '2026-11-24 14:31:28', '2026-11-24 14:31:28'),
(7, 7, 4, '2026-11-26 08:46:40', '2026-11-26 08:46:40'),
(8, 8, 4, '2026-11-26 09:04:17', '2026-11-26 09:04:17'),
(9, 9, 4, '2026-11-26 09:29:06', '2026-11-26 09:29:06'),
(10, 12, 4, '2026-11-27 11:08:40', '2026-11-27 11:08:40'),
(11, 13, 4, '2026-11-27 13:03:58', '2026-11-27 13:03:58'),
(12, 11, 4, '2026-11-27 13:13:45', '2026-11-27 13:13:45');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_student`
--

CREATE TABLE `appointment_student` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `attendance_status` varchar(255) NOT NULL DEFAULT 'not_recorded',
  `attendance_notes` text DEFAULT NULL,
  `attendance_marked_at` timestamp NULL DEFAULT NULL,
  `attendance_marked_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment_student`
--

INSERT INTO `appointment_student` (`id`, `appointment_id`, `student_id`, `created_at`, `updated_at`, `attendance_status`, `attendance_notes`, `attendance_marked_at`, `attendance_marked_by`) VALUES
(1, 1, 1, '2026-11-24 10:12:10', '2026-11-24 10:12:10', 'not_recorded', NULL, NULL, NULL),
(2, 2, 1, '2026-11-24 10:13:18', '2026-11-24 10:13:18', 'not_recorded', NULL, NULL, NULL),
(3, 2, 2, '2026-11-24 10:13:18', '2026-11-24 10:13:18', 'not_recorded', NULL, NULL, NULL),
(4, 3, 2, '2026-11-24 10:21:09', '2026-11-24 10:21:09', 'not_recorded', NULL, NULL, NULL),
(5, 4, 2, '2026-11-24 10:29:19', '2026-11-24 10:29:19', 'not_recorded', NULL, NULL, NULL),
(6, 5, 1, '2026-11-24 10:30:58', '2026-11-24 10:30:58', 'not_recorded', NULL, NULL, NULL),
(7, 5, 2, '2026-11-24 10:30:58', '2026-11-24 10:30:58', 'not_recorded', NULL, NULL, NULL),
(8, 5, 3, '2026-11-24 10:30:58', '2026-11-24 10:30:58', 'not_recorded', NULL, NULL, NULL),
(9, 6, 4, '2026-11-24 14:00:06', '2026-11-24 14:00:06', 'not_recorded', NULL, NULL, NULL),
(10, 7, 4, '2026-11-26 08:45:03', '2026-11-26 08:45:03', 'not_recorded', NULL, NULL, NULL),
(11, 8, 5, '2026-11-26 09:02:36', '2026-11-26 09:02:36', 'not_recorded', NULL, NULL, NULL),
(12, 9, 5, '2026-11-26 09:28:15', '2026-11-26 09:28:15', 'not_recorded', NULL, NULL, NULL),
(13, 10, 5, '2026-11-26 09:34:01', '2026-11-26 09:34:01', 'not_recorded', NULL, NULL, NULL),
(14, 11, 5, '2026-11-27 06:25:55', '2026-11-27 06:25:55', 'not_recorded', NULL, NULL, NULL),
(15, 12, 5, '2026-11-27 11:07:22', '2026-11-27 11:16:59', 'present', 'Attendance marked as present, good lesson today.', '2026-11-27 11:16:59', 5),
(16, 13, 5, '2026-11-27 13:03:58', '2026-11-27 13:03:58', 'not_recorded', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `lesson_type` enum('individual','group','both') NOT NULL DEFAULT 'both',
  `duration_minutes` smallint(5) UNSIGNED NOT NULL DEFAULT 60,
  `default_capacity` smallint(5) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `lesson_type`, `duration_minutes`, `default_capacity`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Beginner Piano Class 001', 'Piano class for beginners', 'both', 60, 10, 1, '2026-11-24 06:15:11', '2026-11-24 06:15:11'),
(2, 'Beginner Guitar Class 001', 'Guitar beginners class', 'both', 60, 2, 0, '2026-11-24 06:15:58', '2026-11-24 06:16:23'),
(3, 'New good long course', 'Good long course offering everything. 4 hours duration. 100 group capacity.', 'both', 240, 100, 1, '2026-11-26 09:19:50', '2026-11-26 09:20:06');

-- --------------------------------------------------------

--
-- Table structure for table `course_instrument`
--

CREATE TABLE `course_instrument` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `instrument_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_instrument`
--

INSERT INTO `course_instrument` (`id`, `course_id`, `instrument_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-11-24 06:15:11', '2026-11-24 06:15:11'),
(2, 2, 3, '2026-11-24 06:15:58', '2026-11-24 06:15:58'),
(3, 3, 5, '2026-11-26 09:19:50', '2026-11-26 09:19:50'),
(4, 3, 7, '2026-11-26 09:19:50', '2026-11-26 09:19:50'),
(5, 3, 3, '2026-11-26 09:19:50', '2026-11-26 09:19:50'),
(6, 3, 2, '2026-11-26 09:19:51', '2026-11-26 09:19:51'),
(7, 3, 1, '2026-11-26 09:19:51', '2026-11-26 09:19:51'),
(8, 3, 6, '2026-11-26 09:19:51', '2026-11-26 09:19:51'),
(9, 3, 4, '2026-11-26 09:19:51', '2026-11-26 09:19:51'),
(10, 3, 8, '2026-11-26 09:19:51', '2026-11-26 09:19:51');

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
-- Table structure for table `guardians`
--

CREATE TABLE `guardians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guardians`
--

INSERT INTO `guardians` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Guardian1', 'One', 'guardian1@mail.com', '0712345678', 'Ruring\'u Nyeri', '2026-11-24 04:36:03', '2026-11-24 04:36:03'),
(2, NULL, 'Guardian1', 'One', 'guardian1@mail.com', '0712345678', 'Ruring\'u Nyeri', '2026-11-24 04:44:19', '2026-11-24 04:44:19'),
(3, NULL, 'Parent1', 'One', 'parent1@email.com', '0787654321', 'New parent one registered from public portal', '2026-11-24 10:57:34', '2026-11-24 10:57:34'),
(4, 3, 'Parent3', 'Three', 'parent3@email.com', '0778654565', 'Parent1Password', '2026-11-24 10:59:23', '2026-11-24 10:59:23'),
(5, 4, 'Parent4', 'Four', 'parent4@email.com', '0112345679', 'Parent4Password', '2026-11-24 11:11:25', '2026-11-24 11:26:01');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `bio`, `hire_date`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Instructor1', 'One', 'instructor1@email.com', '0712345678', 'Good instructor', '2022-06-07', 'active', '2026-11-24 05:03:57', '2026-11-24 05:03:57'),
(2, NULL, 'Instructor1', 'One', 'instructor1@email.com', '0712345679', 'Good instructor.', '2022-06-07', 'inactive', '2026-11-24 05:04:30', '2026-11-24 05:04:30'),
(3, 6, 'Instructor1', 'One', 'instructor1@email.com', '0712345679', 'Good instructor.', '2022-06-07', 'active', '2026-11-24 05:37:39', '2026-11-27 06:54:37'),
(4, 5, 'Instructor2', 'Two', 'instructor2@email.com', '0121212121', 'Good instructor, flexible. Can teach everything all the time. Edited, wow.', '2024-06-04', 'active', '2026-11-24 14:29:50', '2026-11-27 12:24:52');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_availabilities`
--

CREATE TABLE `instructor_availabilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` tinyint(3) UNSIGNED NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructor_availabilities`
--

INSERT INTO `instructor_availabilities` (`id`, `instructor_id`, `day_of_week`, `start_time`, `end_time`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 3, 1, '08:00:00', '12:00:00', 1, '2026-11-24 05:53:13', '2026-11-24 05:53:13'),
(2, 3, 1, '14:00:00', '17:00:00', 1, '2026-11-24 05:53:38', '2026-11-24 05:53:38'),
(4, 4, 1, '08:00:00', '17:00:00', 1, '2026-11-24 14:30:56', '2026-11-24 14:30:56'),
(5, 4, 2, '08:00:00', '17:00:00', 1, '2026-11-24 14:31:10', '2026-11-24 14:31:10'),
(6, 4, 0, '08:00:00', '17:00:00', 1, '2026-11-26 09:15:07', '2026-11-26 09:15:07'),
(7, 4, 3, '08:00:00', '17:00:00', 1, '2026-11-26 09:15:37', '2026-11-26 09:15:37'),
(8, 4, 4, '08:00:00', '21:00:00', 1, '2026-11-26 09:15:53', '2026-11-26 09:15:53'),
(9, 4, 5, '07:00:00', '21:00:00', 1, '2026-11-26 09:16:11', '2026-11-26 09:16:11'),
(10, 4, 6, '07:00:00', '21:00:00', 1, '2026-11-26 09:16:24', '2026-11-26 09:16:24');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_instrument`
--

CREATE TABLE `instructor_instrument` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `instrument_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructor_instrument`
--

INSERT INTO `instructor_instrument` (`id`, `instructor_id`, `instrument_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-11-24 05:03:57', '2026-11-24 05:03:57'),
(2, 1, 4, '2026-11-24 05:03:57', '2026-11-24 05:03:57'),
(3, 2, 2, '2026-11-24 05:04:30', '2026-11-24 05:04:30'),
(4, 2, 1, '2026-11-24 05:04:30', '2026-11-24 05:04:30'),
(5, 2, 4, '2026-11-24 05:04:30', '2026-11-24 05:04:30'),
(6, 3, 2, '2026-11-24 05:37:40', '2026-11-24 05:37:40'),
(10, 3, 1, '2026-11-24 06:36:12', '2026-11-24 06:36:12'),
(11, 4, 5, '2026-11-24 14:29:51', '2026-11-24 14:29:51'),
(12, 4, 7, '2026-11-24 14:29:51', '2026-11-24 14:29:51'),
(13, 4, 3, '2026-11-24 14:29:51', '2026-11-24 14:29:51'),
(14, 4, 2, '2026-11-24 14:29:52', '2026-11-24 14:29:52'),
(15, 4, 1, '2026-11-24 14:29:52', '2026-11-24 14:29:52'),
(16, 4, 6, '2026-11-24 14:29:53', '2026-11-24 14:29:53'),
(17, 4, 4, '2026-11-24 14:29:53', '2026-11-24 14:29:53'),
(18, 4, 8, '2026-11-24 14:29:53', '2026-11-24 14:29:53');

-- --------------------------------------------------------

--
-- Table structure for table `instruments`
--

CREATE TABLE `instruments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instruments`
--

INSERT INTO `instruments` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Piano', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(2, 'Keyboard', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(3, 'Guitar', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(4, 'Violin', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(5, 'Drums', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(6, 'Saxophone', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(7, 'Flute', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20'),
(8, 'Voice', NULL, 1, '2026-11-24 04:57:20', '2026-11-24 04:57:20');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_17_120055_add_two_factor_columns_to_users_table', 1),
(5, '2026_11_17_120056_create_passkeys_table', 1),
(6, '2026_11_17_120125_create_roles_table', 1),
(7, '2026_11_17_120952_add_role_id_to_users_table', 1),
(8, '2026_11_23_164952_create_guardians_table', 2),
(9, '2026_11_23_164952_create_students_table', 2),
(10, '2026_11_23_165323_create_student_guardian_table', 2),
(11, '2026_11_24_075138_create_instructors_table', 3),
(12, '2026_11_24_075139_create_instruments_table', 3),
(13, '2026_11_24_075140_create_instructor_instrument_table', 3),
(14, '2026_11_24_084625_create_instructor_availabilities_table', 4),
(15, '2026_11_24_090744_create_courses_table', 5),
(16, '2026_11_24_090745_create_course_instrument_table', 5),
(17, '2026_11_24_091853_create_programmes_table', 6),
(18, '2026_11_24_091854_create_programme_sessions_table', 6),
(19, '2026_11_24_091856_create_programme_enrolments_table', 6),
(20, '2026_11_24_095441_create_appointments_table', 7),
(21, '2026_11_24_095442_create_appointment_histories_table', 7),
(22, '2026_11_24_095442_create_appointment_student_table', 7),
(23, '2026_11_24_095445_create_appointment_instructor_table', 7),
(24, '2026_11_27_130718_add_attendance_fields_to_appointment_student_table', 8),
(25, '2026_11_27_154153_create_notifications_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('392b8c6d-67cc-4d4f-b80e-9a142fcad692', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Welcome to Instructor Notifications\",\"message\":\"This is a test notification. Your notification system is working correctly.\",\"url\":null}', NULL, '2026-11-27 12:54:57', '2026-11-27 12:54:57'),
('5488a0a8-543e-4e2a-a913-b89ef58d2bfa', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 07 Dec 2026 at 09:00 AM.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/11\"}', '2026-11-27 13:52:45', '2026-11-27 13:14:12', '2026-11-27 13:52:45'),
('6c7bbe55-12a4-4277-b91d-1b7517b70e70', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to New good long course on 28 Nov 2026 at 04:00 PM.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/13\"}', '2026-11-27 14:02:37', '2026-11-27 13:03:58', '2026-11-27 14:02:37'),
('d5531990-dc81-4e7d-a3d3-adf9e3324b3d', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 07 Dec 2026 at 09:00 AM has been cancelled. Reason: Testing cancellation to show notifications.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/11\"}', '2026-11-27 13:42:26', '2026-11-27 13:23:21', '2026-11-27 13:42:26'),
('fdb230a5-5239-4b00-88ee-ed1e7b9cdbd9', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 07 Dec 2026, 09:00 AM to 01:00 PM. New schedule: 07 Dec 2026, 09:00 AM to 01:05 PM.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/11\"}', '2026-11-27 13:42:43', '2026-11-27 13:20:26', '2026-11-27 13:42:43');

-- --------------------------------------------------------

--
-- Table structure for table `passkeys`
--

CREATE TABLE `passkeys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `credential_id` varchar(255) NOT NULL,
  `credential` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`credential`)),
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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

-- --------------------------------------------------------

--
-- Table structure for table `programmes`
--

CREATE TABLE `programmes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `capacity` smallint(5) UNSIGNED DEFAULT NULL,
  `status` enum('draft','published','ongoing','completed','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programmes`
--

INSERT INTO `programmes` (`id`, `title`, `description`, `start_date`, `end_date`, `capacity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'December Classes', 'Classes for December holidays.', '2026-11-01', '2026-11-20', 50, 'published', '2026-11-24 06:29:16', '2026-11-24 06:51:04'),
(2, 'New classes', 'New classes programme', '2026-11-02', '2026-12-23', NULL, 'published', '2026-11-24 10:43:40', '2026-11-24 11:50:10'),
(3, 'New long programme', 'New long vacation programme. 101 programme capacity.', '2026-11-26', '2027-12-26', 101, 'published', '2026-11-26 09:22:25', '2026-11-26 09:23:42'),
(4, 'New past present future long programme', 'Programme created for testing', '2026-11-01', '2027-11-01', NULL, 'published', '2026-11-27 11:01:43', '2026-11-27 11:02:43');

-- --------------------------------------------------------

--
-- Table structure for table `programme_enrolments`
--

CREATE TABLE `programme_enrolments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `programme_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programme_enrolments`
--

INSERT INTO `programme_enrolments` (`id`, `programme_id`, `student_id`, `status`, `enrolled_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'confirmed', '2026-11-24 06:51:28', 'Enrol student one to programme.', '2026-11-24 06:51:28', '2026-11-24 06:52:31'),
(2, 2, 5, 'confirmed', '2026-11-24 12:43:24', 'Enrolling Student5 to programme without specified maximum capacity.', '2026-11-24 12:43:24', '2026-11-24 13:03:41'),
(3, 4, 5, 'pending', '2026-11-27 11:19:51', 'Enrolling to even mark attendance.', '2026-11-27 11:19:51', '2026-11-27 11:19:51');

-- --------------------------------------------------------

--
-- Table structure for table `programme_sessions`
--

CREATE TABLE `programme_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `programme_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `capacity` smallint(5) UNSIGNED DEFAULT NULL,
  `status` enum('scheduled','cancelled') NOT NULL DEFAULT 'scheduled',
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programme_sessions`
--

INSERT INTO `programme_sessions` (`id`, `programme_id`, `course_id`, `instructor_id`, `session_date`, `start_time`, `end_time`, `capacity`, `status`, `location`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, '2026-11-09', '10:00:00', '12:00:00', NULL, 'cancelled', 'Main Room, Section 1', '2026-11-24 06:37:28', '2026-11-24 06:44:00'),
(2, 2, 1, 3, '2026-12-14', '10:00:00', '12:00:00', NULL, 'scheduled', NULL, '2026-11-24 11:50:37', '2026-11-24 11:50:37'),
(3, 3, 3, 4, '2026-12-01', '09:00:00', '11:00:00', NULL, 'scheduled', 'South West corner.', '2026-11-26 09:23:31', '2026-11-26 09:23:52'),
(4, 4, 3, 4, '2026-11-07', '09:00:00', '11:00:00', NULL, 'scheduled', 'North West Corner', '2026-11-27 11:02:34', '2026-11-27 11:02:34'),
(5, 4, 3, 4, '2026-11-27', '14:19:00', '14:20:00', NULL, 'scheduled', 'Center', '2026-11-27 11:19:02', '2026-11-27 11:19:02');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'manager', 'Full system management access', '2026-11-17 09:20:08', '2026-11-17 09:20:08'),
(2, 'instructor', 'Instructor portal access', '2026-11-17 09:20:08', '2026-11-17 09:20:08'),
(3, 'parent', 'Parent and guardian portal access', '2026-11-17 09:20:09', '2026-11-17 09:20:09'),
(4, 'student', 'Adult student portal access', '2026-11-17 09:20:09', '2026-11-17 09:20:09');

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
('BGM4pdIdn6NcUOpJhCzn5Fe9JM4xz2DkZ5WkIur0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiTHJNTXhueWs3bzIzdTFYSVFuN1BpQkhzUHlKd0pZaGxFOUFjRGJrNCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ1OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWFuYWdlci9hcHBvaW50bWVudHMvMTEiO3M6NToicm91dGUiO3M6MjU6Im1hbmFnZXIuYXBwb2ludG1lbnRzLnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJiMzM0NzNlMDkwNWQ1NDlhNWQxYzcwYWY2MjQ2OThjY2IxYjI0OTcyMmEzOWEzYjU1ZWNmMzI5ZDc3YTQ5NTU5Ijt9', 1795785805),
('Ds4lMiVfKSjui0MAqt59nJ0eTBqvKk9FANrfaxDc', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ21vZkkyazVjNWxERlI3WU5EVDVHamtCY2lVUnJXSXhBa0xwQktybyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9pbnN0cnVjdG9yL2xlc3NvbnMvMTMiO3M6NToicm91dGUiO3M6MjM6Imluc3RydWN0b3IubGVzc29ucy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMDMwZjRhZTJjYWE4ZTA4ZTk5MGQ5ZDRmZTllMDQxNTI0MzZmN2ExNTJkYjY5MDhlMjFmYTc4NTAxMDhlNzBjMSI7fQ==', 1795788158);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Student1', 'One', '2007-01-01', 'male', 'active', '2026-11-24 04:46:17', '2026-11-24 04:46:17'),
(2, NULL, 'Student1', 'Two', '2010-02-02', 'male', 'active', '2026-11-24 04:46:48', '2026-11-24 04:46:48'),
(3, NULL, 'Student3', 'Three', '2005-05-17', 'female', 'active', '2026-11-24 10:30:01', '2026-11-24 10:30:01'),
(4, NULL, 'Student4', 'Four', '2005-06-15', 'female', 'active', '2026-11-24 11:12:34', '2026-11-24 11:12:34'),
(5, NULL, 'Student5', 'Five', '2006-07-12', 'male', 'active', '2026-11-24 11:27:02', '2026-11-24 11:27:02');

-- --------------------------------------------------------

--
-- Table structure for table `student_guardian`
--

CREATE TABLE `student_guardian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `guardian_id` bigint(20) UNSIGNED NOT NULL,
  `relationship_type` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_guardian`
--

INSERT INTO `student_guardian` (`id`, `student_id`, `guardian_id`, `relationship_type`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'father', 1, '2026-11-24 04:49:06', '2026-11-24 04:49:06'),
(2, 2, 2, 'guardian', 0, '2026-11-24 04:49:06', '2026-11-24 04:49:06'),
(3, 4, 5, 'mother', 1, '2026-11-24 11:13:09', '2026-11-24 11:13:09'),
(4, 5, 5, 'mother', 1, '2026-11-24 11:27:02', '2026-11-24 11:27:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'System Manager', 'manager@example.com', NULL, '$2y$12$jiWUYz/wr02kfJxD/JqCSeByKOtm8XsZpqUf5nq9OsidwytXOpqlO', NULL, NULL, NULL, NULL, '2026-11-17 09:51:54', '2026-11-17 09:51:54'),
(2, 3, 'ParentOne1to8', 'parentone1to8@gmail.com', NULL, '$2y$12$SMSs7d1jIglkjqPVydMWR.OzJyQklZ2fQa6qT9IgM4orV5OCkIlha', NULL, NULL, NULL, NULL, '2026-11-17 09:55:27', '2026-11-17 09:55:27'),
(3, 3, 'Parent3 Three', 'parent3@email.com', NULL, '$2y$12$I00AGea0CDvKntqtpm2XkefFXztck8NAGEdYow8myLL5AtWifeQZi', NULL, NULL, NULL, NULL, '2026-11-24 10:59:23', '2026-11-24 10:59:23'),
(4, 3, 'Parent4 Four', 'parent4@email.com', NULL, '$2y$12$Y0gWbqe6hbEN/MFJ/2C5n.zj4mhbNH5PIJC1bFOO0bzpKCRQClN9O', NULL, NULL, NULL, NULL, '2026-11-24 11:11:25', '2026-11-24 11:11:25'),
(5, 2, 'Instructor2 Two', 'instructor2@email.com', NULL, '$2y$12$9Se8Agy1AATn4RyonURKZ.zRYquzpEn9CpNXgz7wAMPkGisWggowi', NULL, NULL, NULL, 'Asn7VTDTSlT73vQfEG4NbDmqwhRynD2CpGpgC9XzLaNBz0R8DZamyH8gFjdH', '2026-11-27 06:54:13', '2026-11-27 12:36:34'),
(6, 2, 'Instructor1 One', 'instructor1@email.com', NULL, '$2y$12$dXAJtBZaxyoMb35ck5QcT.BX7ptUoelnf6l8/K8lnxGj89yBHWOEG', NULL, NULL, NULL, NULL, '2026-11-27 06:54:37', '2026-11-27 06:54:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_course_id_foreign` (`course_id`),
  ADD KEY `appointments_created_by_foreign` (`created_by`),
  ADD KEY `appointments_requested_by_foreign` (`requested_by`),
  ADD KEY `appointments_start_at_end_at_index` (`start_at`,`end_at`),
  ADD KEY `appointments_status_start_at_index` (`status`,`start_at`);

--
-- Indexes for table `appointment_histories`
--
ALTER TABLE `appointment_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_histories_user_id_foreign` (`user_id`),
  ADD KEY `appointment_histories_appointment_id_created_at_index` (`appointment_id`,`created_at`);

--
-- Indexes for table `appointment_instructor`
--
ALTER TABLE `appointment_instructor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointment_instructor_appointment_id_instructor_id_unique` (`appointment_id`,`instructor_id`),
  ADD KEY `appointment_instructor_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `appointment_student`
--
ALTER TABLE `appointment_student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointment_student_appointment_id_student_id_unique` (`appointment_id`,`student_id`),
  ADD KEY `appointment_student_student_id_foreign` (`student_id`),
  ADD KEY `appointment_student_attendance_marked_by_foreign` (`attendance_marked_by`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_instrument`
--
ALTER TABLE `course_instrument`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_instrument_course_id_instrument_id_unique` (`course_id`,`instrument_id`),
  ADD KEY `course_instrument_instrument_id_foreign` (`instrument_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guardians`
--
ALTER TABLE `guardians`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guardians_user_id_unique` (`user_id`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instructors_user_id_unique` (`user_id`);

--
-- Indexes for table `instructor_availabilities`
--
ALTER TABLE `instructor_availabilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instructor_availabilities_instructor_id_day_of_week_index` (`instructor_id`,`day_of_week`);

--
-- Indexes for table `instructor_instrument`
--
ALTER TABLE `instructor_instrument`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instructor_instrument_instructor_id_instrument_id_unique` (`instructor_id`,`instrument_id`),
  ADD KEY `instructor_instrument_instrument_id_foreign` (`instrument_id`);

--
-- Indexes for table `instruments`
--
ALTER TABLE `instruments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instruments_name_unique` (`name`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `passkeys`
--
ALTER TABLE `passkeys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `passkeys_credential_id_unique` (`credential_id`),
  ADD KEY `passkeys_user_id_index` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `programmes`
--
ALTER TABLE `programmes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programme_enrolments`
--
ALTER TABLE `programme_enrolments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programme_enrolments_programme_id_student_id_unique` (`programme_id`,`student_id`),
  ADD KEY `programme_enrolments_student_id_foreign` (`student_id`);

--
-- Indexes for table `programme_sessions`
--
ALTER TABLE `programme_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `programme_sessions_programme_id_foreign` (`programme_id`),
  ADD KEY `programme_sessions_course_id_foreign` (`course_id`),
  ADD KEY `programme_sessions_instructor_id_session_date_index` (`instructor_id`,`session_date`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_user_id_unique` (`user_id`);

--
-- Indexes for table `student_guardian`
--
ALTER TABLE `student_guardian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_guardian_student_id_guardian_id_unique` (`student_id`,`guardian_id`),
  ADD KEY `student_guardian_guardian_id_foreign` (`guardian_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `appointment_histories`
--
ALTER TABLE `appointment_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `appointment_instructor`
--
ALTER TABLE `appointment_instructor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `appointment_student`
--
ALTER TABLE `appointment_student`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_instrument`
--
ALTER TABLE `course_instrument`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guardians`
--
ALTER TABLE `guardians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `instructor_availabilities`
--
ALTER TABLE `instructor_availabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `instructor_instrument`
--
ALTER TABLE `instructor_instrument`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `instruments`
--
ALTER TABLE `instruments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `passkeys`
--
ALTER TABLE `passkeys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programmes`
--
ALTER TABLE `programmes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `programme_enrolments`
--
ALTER TABLE `programme_enrolments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `programme_sessions`
--
ALTER TABLE `programme_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `student_guardian`
--
ALTER TABLE `student_guardian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `appointments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `appointment_histories`
--
ALTER TABLE `appointment_histories`
  ADD CONSTRAINT `appointment_histories_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`),
  ADD CONSTRAINT `appointment_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `appointment_instructor`
--
ALTER TABLE `appointment_instructor`
  ADD CONSTRAINT `appointment_instructor_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_instructor_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`);

--
-- Constraints for table `appointment_student`
--
ALTER TABLE `appointment_student`
  ADD CONSTRAINT `appointment_student_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_student_attendance_marked_by_foreign` FOREIGN KEY (`attendance_marked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointment_student_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `course_instrument`
--
ALTER TABLE `course_instrument`
  ADD CONSTRAINT `course_instrument_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_instrument_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `guardians`
--
ALTER TABLE `guardians`
  ADD CONSTRAINT `guardians_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `instructors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `instructor_availabilities`
--
ALTER TABLE `instructor_availabilities`
  ADD CONSTRAINT `instructor_availabilities_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_instrument`
--
ALTER TABLE `instructor_instrument`
  ADD CONSTRAINT `instructor_instrument_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `instructor_instrument_instrument_id_foreign` FOREIGN KEY (`instrument_id`) REFERENCES `instruments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `passkeys`
--
ALTER TABLE `passkeys`
  ADD CONSTRAINT `passkeys_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programme_enrolments`
--
ALTER TABLE `programme_enrolments`
  ADD CONSTRAINT `programme_enrolments_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `programme_enrolments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `programme_sessions`
--
ALTER TABLE `programme_sessions`
  ADD CONSTRAINT `programme_sessions_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `programme_sessions_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`),
  ADD CONSTRAINT `programme_sessions_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_guardian`
--
ALTER TABLE `student_guardian`
  ADD CONSTRAINT `student_guardian_guardian_id_foreign` FOREIGN KEY (`guardian_id`) REFERENCES `guardians` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_guardian_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
