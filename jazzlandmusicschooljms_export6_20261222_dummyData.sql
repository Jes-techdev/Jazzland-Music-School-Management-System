-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 11:37 AM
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
(4, 1, 'individual', '2026-12-07 11:00:00', '2026-12-07 12:00:00', 1, 'completed', NULL, NULL, NULL, 1, NULL, '2026-11-24 10:29:19', '2026-12-08 08:18:37'),
(5, 1, 'group', '2026-12-14 10:00:00', '2026-12-14 12:00:00', 10, 'confirmed', NULL, 'Group appointment with new student.', NULL, 1, NULL, '2026-11-24 10:30:58', '2026-11-24 10:30:58'),
(6, 1, 'individual', '2026-11-30 12:00:00', '2026-11-30 13:00:00', 1, 'completed', NULL, 'Requesting lesson for child Student5', NULL, NULL, 4, '2026-11-24 14:00:05', '2026-12-03 15:00:12'),
(7, 1, 'individual', '2026-11-30 11:00:00', '2026-11-30 12:00:00', 1, 'confirmed', NULL, 'Request to see manager approve.', NULL, NULL, 4, '2026-11-26 08:45:03', '2026-11-26 08:46:48'),
(8, 1, 'individual', '2026-11-30 10:00:00', '2026-11-30 11:00:00', 1, 'confirmed', NULL, 'Requesting for manager to approve with instructor.', NULL, NULL, 4, '2026-11-26 09:02:36', '2026-11-26 09:04:25'),
(9, 3, 'individual', '2026-12-08 11:20:00', '2026-12-08 14:00:00', 1, 'confirmed', NULL, 'Request.', NULL, NULL, 4, '2026-11-26 09:28:15', '2026-12-08 08:07:22'),
(10, 3, 'group', '2026-12-11 12:00:00', '2026-12-11 16:00:00', 100, 'cancelled', NULL, 'New request for manager to also ascertain my details.', 'Cancelled by parent.', NULL, 4, '2026-11-26 09:34:01', '2026-11-27 06:27:11'),
(11, 3, 'individual', '2026-12-07 09:00:00', '2026-12-07 13:05:00', 1, 'cancelled', NULL, 'New request in milestone 8E', 'Testing cancellation to show notifications.', NULL, 4, '2026-11-27 06:25:54', '2026-11-27 13:23:19'),
(12, 3, 'individual', '2026-11-27 14:10:00', '2026-11-27 14:15:00', 1, 'completed', NULL, 'Creating lesson to test marking attendance', NULL, NULL, 4, '2026-11-27 11:07:22', '2026-11-27 11:17:04'),
(13, 3, 'individual', '2026-11-28 16:10:00', '2026-11-28 17:00:00', 1, 'confirmed', 'Main desk 2', 'New appointment to test notifications.', NULL, 1, NULL, '2026-11-27 13:03:57', '2026-12-03 13:29:57'),
(14, 3, 'group', '2026-12-08 11:00:00', '2026-12-08 15:00:00', 100, 'cancelled', NULL, 'Testing booking enhancements and tweaks', 'Instructor is already booked at that time.', NULL, 4, '2026-12-03 08:35:14', '2026-12-03 17:38:32'),
(15, 3, 'individual', '2026-12-09 08:00:00', '2026-12-09 12:00:00', 1, 'cancelled', NULL, 'Testing to resolve booking conflicts', 'Instructor not available. Testing notifications.', NULL, 4, '2026-12-03 10:14:44', '2026-12-03 13:22:06'),
(16, 3, 'individual', '2026-12-06 17:30:00', '2026-12-06 20:00:00', 1, 'completed', NULL, 'Testing notifications', NULL, NULL, 4, '2026-12-03 13:02:13', '2026-12-08 09:06:39'),
(17, 3, 'individual', '2026-12-05 10:00:00', '2026-12-05 14:00:00', 1, 'cancelled', NULL, 'Testing new enrolment, also for notifications.', 'Cancel for notifications', NULL, 4, '2026-12-03 13:58:59', '2026-12-08 07:10:40'),
(18, 3, 'individual', '2026-12-04 11:00:00', '2026-12-04 15:00:00', 1, 'confirmed', NULL, 'Request lesson for Student6, to test Manager notifications.', NULL, NULL, 4, '2026-12-03 14:47:04', '2026-12-03 17:24:04'),
(19, 3, 'individual', '2026-12-04 09:00:00', '2026-12-04 10:00:00', 1, 'cancelled', NULL, 'Request for Student7, to test notifications.', 'Cancel to confirm notification.', NULL, 4, '2026-12-03 17:37:05', '2026-12-08 07:04:57'),
(20, 3, 'individual', '2026-12-04 15:00:00', '2026-12-04 19:00:00', 1, 'completed', NULL, 'Request lesson for Student7, test notifications.', NULL, NULL, 4, '2026-12-03 17:42:35', '2026-12-08 06:53:12'),
(21, 3, 'individual', '2026-12-08 14:15:00', '2026-12-08 15:15:00', 1, 'cancelled', NULL, 'Requesting lesson also for cancellation notification.', 'Cancellation for confirmed appointment.', NULL, 4, '2026-12-08 07:12:16', '2026-12-08 07:13:26'),
(22, 3, 'individual', '2026-12-08 14:15:00', '2026-12-08 15:15:00', 1, 'cancelled', NULL, 'Request, for cancellation notification.', 'Cancellation notification.', NULL, 4, '2026-12-08 07:17:02', '2026-12-08 07:17:54'),
(23, 3, 'individual', '2026-12-08 14:15:00', '2026-12-08 18:15:00', 1, 'cancelled', NULL, 'Request, for pending cancellation notification', 'Cancel pending appointment for notification.', NULL, 4, '2026-12-08 07:18:55', '2026-12-08 07:19:32'),
(24, 3, 'individual', '2026-12-08 16:00:00', '2026-12-08 20:00:00', 1, 'cancelled', NULL, 'Testing; notifications.', 'Lesson request declined notification check.', NULL, 4, '2026-12-08 08:25:05', '2026-12-08 08:25:54'),
(25, 3, 'individual', '2026-12-08 16:00:00', '2026-12-08 17:00:00', 1, 'cancelled', NULL, 'Testing.', 'Cancellation notification testing.', NULL, 4, '2026-12-08 08:27:10', '2026-12-08 08:28:06'),
(26, 3, 'individual', '2026-12-08 16:00:00', '2026-12-08 17:00:00', 1, 'confirmed', NULL, 'Manager-created appointment.', NULL, 1, NULL, '2026-12-08 08:29:41', '2026-12-08 08:29:41'),
(27, 3, 'individual', '2026-12-15 10:00:00', '2026-12-15 11:00:00', 1, 'confirmed', NULL, NULL, NULL, 1, NULL, '2026-12-08 09:30:45', '2026-12-08 09:30:45'),
(28, 3, 'individual', '2026-12-08 17:10:00', '2026-12-08 18:00:00', 1, 'cancelled', NULL, 'End-to-end regression testing.', 'Regression testing', NULL, 4, '2026-12-08 09:44:45', '2026-12-08 09:59:33'),
(29, 3, 'individual', '2026-12-08 16:00:00', '2026-12-08 20:00:00', 1, 'cancelled', NULL, 'Regression testing; pending cancellation test.', 'Regression test, parent cancellation.', NULL, 4, '2026-12-08 10:03:56', '2026-12-08 10:06:35'),
(30, 1, 'individual', '2026-12-08 08:00:00', '2026-12-08 09:00:00', 1, 'completed', NULL, 'Regression testing.', NULL, 7, NULL, '2026-12-08 10:20:23', '2026-12-08 10:22:54'),
(31, 3, 'group', '2026-12-09 09:00:00', '2026-12-09 11:00:00', 100, 'confirmed', NULL, 'Multi-select testing.', NULL, 7, NULL, '2026-12-08 10:44:37', '2026-12-08 10:44:37'),
(32, 1, 'individual', '2026-12-09 08:00:00', '2026-12-09 08:30:00', 1, 'confirmed', NULL, 'Multi-select testing', NULL, 7, NULL, '2026-12-08 10:46:13', '2026-12-08 10:46:13'),
(33, 3, 'individual', '2026-12-09 11:30:00', '2026-12-09 12:00:00', 1, 'cancelled', NULL, 'New pending request.', 'Cancelling confirmed appointment for checking M12 refinements.', NULL, 4, '2026-12-09 07:46:59', '2026-12-09 07:57:09'),
(34, 1, 'individual', '2026-12-09 12:00:00', '2026-12-09 13:00:00', 1, 'pending', NULL, 'Parent request, to test M12 refinements.', NULL, NULL, 4, '2026-12-09 08:05:20', '2026-12-09 08:05:20'),
(35, 1, 'group', '2026-12-17 11:00:00', '2026-12-17 14:00:00', 10, 'confirmed', 'Main Room', 'New multi-instructor appointment.', NULL, 1, NULL, '2026-12-16 13:01:10', '2026-12-16 13:01:10'),
(36, 1, 'individual', '2026-12-18 09:00:00', '2026-12-18 10:00:00', 1, 'cancelled', NULL, 'Test student booking request.', 'Testing student lesson-request cancellation.', NULL, 13, '2026-12-16 18:20:27', '2026-12-16 18:22:04'),
(37, 1, 'individual', '2026-12-18 14:00:00', '2026-12-18 15:00:00', 1, 'confirmed', 'Main Room', 'Test student request.', NULL, NULL, 15, '2026-12-16 18:33:57', '2026-12-16 18:37:17'),
(38, 1, 'group', '2026-12-18 16:00:00', '2026-12-18 17:00:00', 10, 'confirmed', NULL, 'Test group request.', NULL, NULL, 15, '2026-12-16 18:43:42', '2026-12-16 18:48:41'),
(39, 3, 'group', '2026-12-19 09:00:00', '2026-12-19 13:00:00', 100, 'confirmed', NULL, 'Test.', NULL, NULL, 15, '2026-12-16 19:01:13', '2026-12-16 19:01:48'),
(40, 1, 'individual', '2026-12-20 16:00:00', '2026-12-20 17:00:00', 1, 'confirmed', NULL, 'New adult student self-requested lesson, testing workflow.', NULL, NULL, 20, '2026-12-17 10:54:58', '2026-12-17 11:08:35'),
(41, 3, 'individual', '2026-12-19 14:00:00', '2026-12-19 15:00:00', 1, 'confirmed', NULL, 'Manager-created appointment for student to view, test.', NULL, 1, NULL, '2026-12-18 11:59:33', '2026-12-18 11:59:33'),
(42, 3, 'individual', '2026-12-19 16:00:00', '2026-12-19 20:00:00', 1, 'pending', NULL, NULL, NULL, NULL, 13, '2026-12-18 13:11:52', '2026-12-18 13:11:52');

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
(27, 11, 1, 'cancelled', 'confirmed', 'cancelled', 'Testing cancellation to show notifications.', '2026-11-27 13:23:19', '2026-11-27 13:23:19'),
(28, 14, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 08:35:14', '2026-12-03 08:35:14'),
(29, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:00:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-03 09:52:57', '2026-12-03 09:52:57'),
(30, 15, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 10:14:44', '2026-12-03 10:14:44'),
(31, 15, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-09 08:00:00 to 2026-12-09 12:00:00. Previous course ID: 3', '2026-12-03 10:15:09', '2026-12-03 10:15:09'),
(32, 16, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 13:02:13', '2026-12-03 13:02:13'),
(33, 16, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-06 16:00:00 to 2026-12-06 20:00:00. Previous course ID: 3', '2026-12-03 13:12:07', '2026-12-03 13:12:07'),
(34, 16, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-03 13:12:48', '2026-12-03 13:12:48'),
(35, 15, 1, 'cancelled', 'pending', 'cancelled', 'Instructor not available. Testing notifications.', '2026-12-03 13:22:06', '2026-12-03 13:22:06'),
(36, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:30:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-03 13:29:20', '2026-12-03 13:29:20'),
(37, 13, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-11-28 16:00:00 to 2026-11-28 17:00:00. Previous course ID: 3', '2026-12-03 13:29:57', '2026-12-03 13:29:57'),
(38, 17, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 13:58:59', '2026-12-03 13:58:59'),
(39, 18, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 14:47:04', '2026-12-03 14:47:04'),
(40, 6, 5, 'lesson_completed', 'confirmed', 'completed', 'Lesson marked as completed by the instructor.', '2026-12-03 15:00:12', '2026-12-03 15:00:12'),
(41, 18, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-04 11:00:00 to 2026-12-04 15:00:00. Previous course ID: 3', '2026-12-03 17:23:58', '2026-12-03 17:23:58'),
(42, 18, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-03 17:24:04', '2026-12-03 17:24:04'),
(43, 19, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 17:37:06', '2026-12-03 17:37:06'),
(44, 14, 1, 'cancelled', 'pending', 'cancelled', 'Instructor is already booked at that time.', '2026-12-03 17:38:32', '2026-12-03 17:38:32'),
(45, 20, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-03 17:42:35', '2026-12-03 17:42:35'),
(46, 20, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-04 15:00:00 to 2026-12-04 19:00:00. Previous course ID: 3', '2026-12-03 17:43:02', '2026-12-03 17:43:02'),
(47, 20, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-03 17:43:08', '2026-12-03 17:43:08'),
(48, 20, 5, 'lesson_completed', 'confirmed', 'completed', 'Lesson marked as completed by the instructor.', '2026-12-08 06:53:12', '2026-12-08 06:53:12'),
(49, 19, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-04 09:00:00 to 2026-12-04 13:00:00. Previous course ID: 3', '2026-12-08 07:04:13', '2026-12-08 07:04:13'),
(50, 19, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-08 07:04:33', '2026-12-08 07:04:33'),
(51, 19, 1, 'cancelled', 'confirmed', 'cancelled', 'Cancel to confirm notification.', '2026-12-08 07:04:57', '2026-12-08 07:04:57'),
(52, 17, 1, 'cancelled', 'pending', 'cancelled', 'Cancel for notifications', '2026-12-08 07:10:40', '2026-12-08 07:10:40'),
(53, 21, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 07:12:16', '2026-12-08 07:12:16'),
(54, 21, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 14:15:00 to 2026-12-08 18:15:00. Previous course ID: 3', '2026-12-08 07:12:58', '2026-12-08 07:12:58'),
(55, 21, 1, 'cancelled', 'pending', 'cancelled', 'Cancellation for confirmed appointment.', '2026-12-08 07:13:26', '2026-12-08 07:13:26'),
(56, 22, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 07:17:02', '2026-12-08 07:17:02'),
(57, 22, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 14:15:00 to 2026-12-08 18:15:00. Previous course ID: 3', '2026-12-08 07:17:21', '2026-12-08 07:17:21'),
(58, 22, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-08 07:17:26', '2026-12-08 07:17:26'),
(59, 22, 1, 'cancelled', 'confirmed', 'cancelled', 'Cancellation notification.', '2026-12-08 07:17:54', '2026-12-08 07:17:54'),
(60, 23, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 07:18:55', '2026-12-08 07:18:55'),
(61, 23, 1, 'cancelled', 'pending', 'cancelled', 'Cancel pending appointment for notification.', '2026-12-08 07:19:32', '2026-12-08 07:19:32'),
(62, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:35:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 07:32:20', '2026-12-08 07:32:20'),
(63, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:35:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 07:43:24', '2026-12-08 07:43:24'),
(64, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:35:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 07:56:51', '2026-12-08 07:56:51'),
(65, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:35:00 to 2026-12-08 14:00:00. Previous course ID: 1', '2026-12-08 07:57:56', '2026-12-08 07:57:56'),
(66, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:45:00 to 2026-12-08 14:00:00. Previous course ID: 1', '2026-12-08 07:58:27', '2026-12-08 07:58:27'),
(67, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:55:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 07:59:01', '2026-12-08 07:59:01'),
(68, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:55:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 08:05:03', '2026-12-08 08:05:03'),
(69, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:55:00 to 2026-12-08 14:00:00. Previous course ID: 1', '2026-12-08 08:05:44', '2026-12-08 08:05:44'),
(70, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 10:55:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 08:07:01', '2026-12-08 08:07:01'),
(71, 9, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 11:15:00 to 2026-12-08 14:00:00. Previous course ID: 3', '2026-12-08 08:07:22', '2026-12-08 08:07:22'),
(72, 4, 1, 'status_changed', 'confirmed', 'completed', 'Appointment status updated by manager.', '2026-12-08 08:18:37', '2026-12-08 08:18:37'),
(73, 24, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 08:25:05', '2026-12-08 08:25:05'),
(74, 24, 1, 'cancelled', 'pending', 'cancelled', 'Lesson request declined notification check.', '2026-12-08 08:25:54', '2026-12-08 08:25:54'),
(75, 25, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 08:27:10', '2026-12-08 08:27:10'),
(76, 25, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 16:00:00 to 2026-12-08 20:00:00. Previous course ID: 3', '2026-12-08 08:27:45', '2026-12-08 08:27:45'),
(77, 25, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-08 08:27:50', '2026-12-08 08:27:50'),
(78, 25, 1, 'cancelled', 'confirmed', 'cancelled', 'Cancellation notification testing.', '2026-12-08 08:28:06', '2026-12-08 08:28:06'),
(79, 26, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-08 08:29:41', '2026-12-08 08:29:41'),
(80, 16, 5, 'lesson_completed', 'confirmed', 'completed', 'Lesson marked as completed by the instructor.', '2026-12-08 09:06:39', '2026-12-08 09:06:39'),
(81, 27, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-08 09:30:45', '2026-12-08 09:30:45'),
(82, 28, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 09:44:45', '2026-12-08 09:44:45'),
(83, 28, 7, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 13:00:00 to 2026-12-08 17:00:00. Previous course ID: 3', '2026-12-08 09:49:05', '2026-12-08 09:49:05'),
(84, 28, 7, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-08 09:49:48', '2026-12-08 09:49:48'),
(85, 28, 7, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-08 17:00:00 to 2026-12-08 18:00:00. Previous course ID: 3', '2026-12-08 09:54:45', '2026-12-08 09:54:45'),
(86, 28, 7, 'cancelled', 'confirmed', 'cancelled', 'Regression testing', '2026-12-08 09:59:33', '2026-12-08 09:59:33'),
(87, 29, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-08 10:03:56', '2026-12-08 10:03:56'),
(88, 29, 4, 'cancelled', 'pending', 'cancelled', 'Lesson request cancelled by parent.', '2026-12-08 10:06:35', '2026-12-08 10:06:35'),
(89, 30, 7, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-08 10:20:24', '2026-12-08 10:20:24'),
(90, 30, 8, 'lesson_completed', 'confirmed', 'completed', 'Lesson marked as completed by the instructor.', '2026-12-08 10:22:56', '2026-12-08 10:22:56'),
(91, 31, 7, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-08 10:44:37', '2026-12-08 10:44:37'),
(92, 32, 7, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-08 10:46:13', '2026-12-08 10:46:13'),
(93, 31, 7, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-09 09:00:00 to 2026-12-09 11:00:00. Previous course ID: 3', '2026-12-08 10:48:30', '2026-12-08 10:48:30'),
(94, 33, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-09 07:46:59', '2026-12-09 07:46:59'),
(95, 33, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-09 11:00:00 to 2026-12-09 15:00:00. Previous course ID: 3', '2026-12-09 07:55:54', '2026-12-09 07:55:54'),
(96, 33, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-09 07:55:59', '2026-12-09 07:55:59'),
(97, 33, 1, 'cancelled', 'confirmed', 'cancelled', 'Cancelling confirmed appointment for checking M12 refinements.', '2026-12-09 07:57:09', '2026-12-09 07:57:09'),
(98, 34, 4, 'created', NULL, 'pending', 'Lesson request submitted by parent.', '2026-12-09 08:05:20', '2026-12-09 08:05:20'),
(99, 35, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-16 13:01:10', '2026-12-16 13:01:10'),
(100, 36, 13, 'created', NULL, 'pending', 'Lesson request submitted by adult student.', '2026-12-16 18:20:28', '2026-12-16 18:20:28'),
(101, 36, 13, 'cancelled', 'pending', 'cancelled', 'Lesson request cancelled by adult student.', '2026-12-16 18:22:04', '2026-12-16 18:22:04'),
(102, 37, 15, 'created', NULL, 'pending', 'Lesson request submitted by adult student.', '2026-12-16 18:33:57', '2026-12-16 18:33:57'),
(103, 37, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-18 14:00:00 to 2026-12-18 15:00:00. Previous course ID: 1', '2026-12-16 18:37:12', '2026-12-16 18:37:12'),
(104, 37, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-16 18:37:17', '2026-12-16 18:37:17'),
(105, 38, 15, 'created', NULL, 'pending', 'Lesson request submitted by adult student.', '2026-12-16 18:43:42', '2026-12-16 18:43:42'),
(106, 38, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-18 16:00:00 to 2026-12-18 17:00:00. Previous course ID: 1', '2026-12-16 18:44:37', '2026-12-16 18:44:37'),
(107, 38, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-16 18:48:41', '2026-12-16 18:48:41'),
(108, 39, 15, 'created', NULL, 'pending', 'Lesson request submitted by adult student.', '2026-12-16 19:01:13', '2026-12-16 19:01:13'),
(109, 39, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-19 09:00:00 to 2026-12-19 13:00:00. Previous course ID: 3', '2026-12-16 19:01:43', '2026-12-16 19:01:43'),
(110, 39, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-16 19:01:48', '2026-12-16 19:01:48'),
(111, 40, 20, 'created', NULL, 'pending', 'Lesson request submitted by adult student.', '2026-12-17 10:54:59', '2026-12-17 10:54:59'),
(112, 40, 1, 'updated', NULL, NULL, 'Appointment details updated. Previous time: 2026-12-20 16:00:00 to 2026-12-20 17:00:00. Previous course ID: 1', '2026-12-17 11:08:27', '2026-12-17 11:08:27'),
(113, 40, 1, 'status_changed', 'pending', 'confirmed', 'Appointment status updated by manager.', '2026-12-17 11:08:35', '2026-12-17 11:08:35'),
(114, 41, 1, 'created', NULL, 'confirmed', 'Appointment created by manager.', '2026-12-18 11:59:33', '2026-12-18 11:59:33'),
(115, 42, 13, 'created', NULL, 'pending', 'Lesson request submitted by adult student.', '2026-12-18 13:11:52', '2026-12-18 13:11:52');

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
(10, 12, 4, '2026-11-27 11:08:40', '2026-11-27 11:08:40'),
(11, 13, 4, '2026-11-27 13:03:58', '2026-11-27 13:03:58'),
(12, 11, 4, '2026-11-27 13:13:45', '2026-11-27 13:13:45'),
(13, 15, 4, '2026-12-03 10:15:09', '2026-12-03 10:15:09'),
(14, 16, 4, '2026-12-03 13:12:07', '2026-12-03 13:12:07'),
(15, 18, 4, '2026-12-03 17:23:58', '2026-12-03 17:23:58'),
(16, 20, 4, '2026-12-03 17:43:02', '2026-12-03 17:43:02'),
(17, 19, 4, '2026-12-08 07:04:13', '2026-12-08 07:04:13'),
(18, 21, 4, '2026-12-08 07:12:58', '2026-12-08 07:12:58'),
(19, 22, 4, '2026-12-08 07:17:21', '2026-12-08 07:17:21'),
(23, 9, 4, '2026-12-08 08:05:44', '2026-12-08 08:05:44'),
(24, 9, 5, '2026-12-08 08:07:22', '2026-12-08 08:07:22'),
(25, 25, 5, '2026-12-08 08:27:45', '2026-12-08 08:27:45'),
(26, 26, 5, '2026-12-08 08:29:41', '2026-12-08 08:29:41'),
(27, 27, 5, '2026-12-08 09:30:45', '2026-12-08 09:30:45'),
(28, 28, 5, '2026-12-08 09:49:05', '2026-12-08 09:49:05'),
(29, 30, 5, '2026-12-08 10:20:24', '2026-12-08 10:20:24'),
(30, 31, 5, '2026-12-08 10:44:37', '2026-12-08 10:44:37'),
(31, 32, 5, '2026-12-08 10:46:13', '2026-12-08 10:46:13'),
(32, 31, 4, '2026-12-08 10:48:30', '2026-12-08 10:48:30'),
(33, 33, 4, '2026-12-09 07:55:54', '2026-12-09 07:55:54'),
(34, 35, 4, '2026-12-16 13:01:10', '2026-12-16 13:01:10'),
(35, 35, 5, '2026-12-16 13:01:10', '2026-12-16 13:01:10'),
(36, 37, 5, '2026-12-16 18:37:12', '2026-12-16 18:37:12'),
(37, 38, 4, '2026-12-16 18:44:37', '2026-12-16 18:44:37'),
(38, 38, 5, '2026-12-16 18:44:37', '2026-12-16 18:44:37'),
(39, 39, 5, '2026-12-16 19:01:43', '2026-12-16 19:01:43'),
(40, 40, 5, '2026-12-17 11:08:27', '2026-12-17 11:08:27'),
(41, 41, 4, '2026-12-18 11:59:33', '2026-12-18 11:59:33');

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
(9, 6, 4, '2026-11-24 14:00:06', '2026-12-03 15:00:06', 'present', 'Confirm attendance, to test Manager notifications on Instructor actions.', '2026-12-03 15:00:06', 5),
(10, 7, 4, '2026-11-26 08:45:03', '2026-11-26 08:45:03', 'not_recorded', NULL, NULL, NULL),
(11, 8, 5, '2026-11-26 09:02:36', '2026-11-26 09:02:36', 'not_recorded', NULL, NULL, NULL),
(12, 9, 5, '2026-11-26 09:28:15', '2026-12-08 09:02:59', 'present', NULL, '2026-12-08 09:02:59', 8),
(13, 10, 5, '2026-11-26 09:34:01', '2026-11-26 09:34:01', 'not_recorded', NULL, NULL, NULL),
(14, 11, 5, '2026-11-27 06:25:55', '2026-11-27 06:25:55', 'not_recorded', NULL, NULL, NULL),
(15, 12, 5, '2026-11-27 11:07:22', '2026-11-27 11:16:59', 'present', 'Attendance marked as present, good lesson today.', '2026-11-27 11:16:59', 5),
(16, 13, 5, '2026-11-27 13:03:58', '2026-11-27 13:03:58', 'not_recorded', NULL, NULL, NULL),
(17, 14, 4, '2026-12-03 08:35:14', '2026-12-03 08:35:14', 'not_recorded', NULL, NULL, NULL),
(18, 15, 5, '2026-12-03 10:14:44', '2026-12-03 10:14:44', 'not_recorded', NULL, NULL, NULL),
(19, 16, 5, '2026-12-03 13:02:13', '2026-12-08 09:06:34', 'present', NULL, '2026-12-08 09:06:34', 5),
(20, 17, 6, '2026-12-03 13:58:59', '2026-12-03 13:58:59', 'not_recorded', NULL, NULL, NULL),
(21, 18, 6, '2026-12-03 14:47:04', '2026-12-03 14:47:04', 'not_recorded', NULL, NULL, NULL),
(22, 19, 7, '2026-12-03 17:37:06', '2026-12-03 17:37:06', 'not_recorded', NULL, NULL, NULL),
(23, 20, 7, '2026-12-03 17:42:35', '2026-12-08 06:53:06', 'present', NULL, '2026-12-08 06:53:06', 5),
(24, 21, 7, '2026-12-08 07:12:16', '2026-12-08 07:12:16', 'not_recorded', NULL, NULL, NULL),
(25, 22, 7, '2026-12-08 07:17:02', '2026-12-08 07:17:02', 'not_recorded', NULL, NULL, NULL),
(26, 23, 7, '2026-12-08 07:18:55', '2026-12-08 07:18:55', 'not_recorded', NULL, NULL, NULL),
(27, 24, 7, '2026-12-08 08:25:05', '2026-12-08 08:25:05', 'not_recorded', NULL, NULL, NULL),
(28, 25, 7, '2026-12-08 08:27:10', '2026-12-08 08:27:10', 'not_recorded', NULL, NULL, NULL),
(29, 26, 7, '2026-12-08 08:29:41', '2026-12-08 08:29:41', 'not_recorded', NULL, NULL, NULL),
(30, 27, 7, '2026-12-08 09:30:45', '2026-12-08 09:30:45', 'not_recorded', NULL, NULL, NULL),
(31, 28, 6, '2026-12-08 09:44:45', '2026-12-08 09:44:45', 'not_recorded', NULL, NULL, NULL),
(32, 29, 6, '2026-12-08 10:03:56', '2026-12-08 10:03:56', 'not_recorded', NULL, NULL, NULL),
(33, 30, 7, '2026-12-08 10:20:23', '2026-12-08 10:22:23', 'present', NULL, '2026-12-08 10:22:23', 8),
(35, 31, 6, '2026-12-08 10:44:37', '2026-12-08 10:44:37', 'not_recorded', NULL, NULL, NULL),
(36, 31, 7, '2026-12-08 10:44:37', '2026-12-08 10:44:37', 'not_recorded', NULL, NULL, NULL),
(37, 32, 5, '2026-12-08 10:46:13', '2026-12-08 10:46:13', 'not_recorded', NULL, NULL, NULL),
(38, 33, 6, '2026-12-09 07:46:59', '2026-12-09 07:46:59', 'not_recorded', NULL, NULL, NULL),
(39, 34, 7, '2026-12-09 08:05:20', '2026-12-09 08:05:20', 'not_recorded', NULL, NULL, NULL),
(40, 35, 5, '2026-12-16 13:01:10', '2026-12-16 13:01:10', 'not_recorded', NULL, NULL, NULL),
(41, 35, 6, '2026-12-16 13:01:10', '2026-12-16 13:01:10', 'not_recorded', NULL, NULL, NULL),
(42, 35, 7, '2026-12-16 13:01:10', '2026-12-16 13:01:10', 'not_recorded', NULL, NULL, NULL),
(43, 36, 5, '2026-12-16 18:20:27', '2026-12-16 18:20:27', 'not_recorded', NULL, NULL, NULL),
(44, 37, 9, '2026-12-16 18:33:57', '2026-12-16 18:33:57', 'not_recorded', NULL, NULL, NULL),
(45, 38, 9, '2026-12-16 18:43:42', '2026-12-16 18:43:42', 'not_recorded', NULL, NULL, NULL),
(46, 39, 9, '2026-12-16 19:01:13', '2026-12-16 19:01:13', 'not_recorded', NULL, NULL, NULL),
(47, 40, 13, '2026-12-17 10:54:58', '2026-12-17 10:54:58', 'not_recorded', NULL, NULL, NULL),
(48, 41, 5, '2026-12-18 11:59:33', '2026-12-18 11:59:33', 'not_recorded', NULL, NULL, NULL),
(49, 42, 5, '2026-12-18 13:11:52', '2026-12-18 13:11:52', 'not_recorded', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('jazzland-music-school-kenya-cache-02aac28f0ba72e4347a61458309fe072', 'i:1;', 1797931897),
('jazzland-music-school-kenya-cache-02aac28f0ba72e4347a61458309fe072:timer', 'i:1797931896;', 1797931896),
('jazzland-music-school-kenya-cache-ea295fb099b209fc78964001655af190', 'i:1;', 1797931817),
('jazzland-music-school-kenya-cache-ea295fb099b209fc78964001655af190:timer', 'i:1797931817;', 1797931817);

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
(5, 4, 'Parent4', 'FouR', 'parent4@email.com', '0112345679', 'Parent4Password', '2026-11-24 11:11:25', '2026-12-03 07:47:47'),
(6, 21, 'Parent5', 'Five', 'peyace7393@5ivedom.com', '0987654321', 'Karatina', '2026-12-18 12:08:06', '2026-12-18 12:08:06');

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
(4, 5, 'Instructor2', 'TWo', 'instructor2new@email.com', '0121212124', 'Good instructor, flexible. Can teach everything all the time. Edited, wow.', '2024-06-04', 'active', '2026-11-24 14:29:50', '2026-12-18 16:52:30'),
(5, 8, 'Instructor3', 'Three', 'instructor3@email.com', '0112345678', 'New instructor, available and multi-skilled.', '2026-12-06', 'active', '2026-12-08 07:26:13', '2026-12-08 07:26:45'),
(6, 22, 'Instructor4Test', 'Four', 'tagekif499@diycharm.com', '0798989898', NULL, '2026-12-01', 'active', '2026-12-18 17:18:32', '2026-12-18 17:48:54');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_account_histories`
--

CREATE TABLE `instructor_account_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `instructor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `performed_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `previous_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instructor_account_histories`
--

INSERT INTO `instructor_account_histories` (`id`, `instructor_id`, `performed_by_user_id`, `action`, `previous_status`, `new_status`, `reason`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'deactivated', 'active', 'inactive', 'Instructor status changed by manager.', '2026-12-18 14:49:18', '2026-12-18 14:49:18'),
(2, 4, 1, 'reactivated', 'inactive', 'active', 'Instructor status changed by manager.', '2026-12-18 14:49:39', '2026-12-18 14:49:39'),
(3, 4, 1, 'deactivated', 'active', 'inactive', 'Test', '2026-12-18 14:57:02', '2026-12-18 14:57:02'),
(4, 4, 1, 'reactivated', 'inactive', 'active', 'Retest', '2026-12-18 14:57:28', '2026-12-18 14:57:28');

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
(10, 4, 6, '07:00:00', '21:00:00', 1, '2026-11-26 09:16:24', '2026-11-26 09:16:24'),
(12, 4, 0, '17:00:00', '22:00:00', 1, '2026-12-03 13:11:16', '2026-12-03 13:11:16'),
(14, 5, 0, '08:00:00', '21:00:00', 1, '2026-12-08 07:30:21', '2026-12-08 07:30:21'),
(15, 5, 1, '07:00:00', '21:00:00', 1, '2026-12-08 07:30:43', '2026-12-08 07:30:43'),
(17, 5, 3, '07:00:00', '21:00:00', 1, '2026-12-08 07:31:19', '2026-12-08 07:31:19'),
(18, 5, 4, '07:00:00', '21:00:00', 1, '2026-12-08 07:31:35', '2026-12-08 07:31:35'),
(19, 5, 5, '07:00:00', '21:00:00', 1, '2026-12-08 07:31:48', '2026-12-08 07:31:48'),
(20, 5, 6, '07:00:00', '21:00:00', 1, '2026-12-08 07:32:01', '2026-12-08 07:32:01'),
(22, 5, 2, '10:00:00', '12:00:00', 1, '2026-12-08 09:34:12', '2026-12-08 09:34:12'),
(23, 5, 2, '15:00:00', '21:00:00', 1, '2026-12-08 09:48:58', '2026-12-08 09:48:58'),
(24, 5, 2, '06:00:00', '09:00:00', 1, '2026-12-08 10:18:43', '2026-12-08 10:18:43');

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
(18, 4, 8, '2026-11-24 14:29:53', '2026-11-24 14:29:53'),
(19, 5, 5, '2026-12-08 07:26:13', '2026-12-08 07:26:13'),
(20, 5, 7, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(21, 5, 3, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(22, 5, 2, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(23, 5, 1, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(24, 5, 6, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(25, 5, 4, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(26, 5, 8, '2026-12-08 07:26:14', '2026-12-08 07:26:14'),
(27, 6, 5, '2026-12-18 17:18:32', '2026-12-18 17:18:32');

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
(25, '2026_11_27_154153_create_notifications_table', 9),
(26, '2026_12_09_124102_add_username_and_make_email_nullable_on_users_table', 10),
(27, '2026_12_09_145205_create_student_consents_table', 11),
(28, '2026_12_09_150922_add_consented_by_type_to_student_consents_table', 12),
(29, '2026_12_09_221541_add_withdrawal_audit_fields_to_student_consents_table', 13),
(30, '2026_12_09_223651_add_withdrawal_evidence_fields_to_student_consents_table', 14),
(31, '2026_12_10_001459_add_account_status_to_students_table', 15),
(32, '2026_12_17_095904_create_student_account_histories_table', 16),
(33, '2026_12_18_173629_create_instructor_account_histories_table', 17),
(34, '2026_12_18_200320_add_email_verification_required_to_users_table', 18),
(35, '2026_12_21_172328_add_initiated_by_user_id_to_student_account_histories_table', 19),
(36, '2026_12_22_121827_add_requested_by_user_id_to_programme_enrolments_table', 20);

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
('007785b7-088a-4853-a02f-a35eb60a25eb', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 04 Dec 2026 at 11:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/18\",\"type\":\"appointment\"}', '2026-12-03 17:24:37', '2026-12-03 17:23:58', '2026-12-03 17:24:37'),
('008c6ea0-cc1e-42f1-aefc-9dfbc29078a5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student6 Six in New past present future long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:12:27', '2026-12-03 14:12:13', '2026-12-03 14:12:27'),
('04a6b864-9350-41f8-8c74-eebb1c2ba442', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 28 Nov 2026, 04:00 PM to 05:00 PM. New schedule: 28 Nov 2026, 04:10 PM to 05:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/13\"}', '2026-12-03 13:30:42', '2026-12-03 13:29:58', '2026-12-03 13:30:42'),
('061513a7-72da-435c-b8df-c5166346d438', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/21\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:12:16', '2026-12-08 07:18:21'),
('062fb17d-98fb-4c84-a270-063ed7990c23', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 18 Dec 2026 at 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/37\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:37:12', '2026-12-16 18:37:12'),
('06dd6ff0-ce63-4773-b436-487e0ddceadf', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 02:15 PM to 06:15 PM. New schedule: 08 Dec 2026, 02:15 PM to 03:15 PM.\",\"url\":\"\\/instructor\\/lessons\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:17:21', '2026-12-08 07:33:14'),
('07100865-ff0e-4b80-8740-a2e1ab14f853', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Cancelled\",\"message\":\"The approved enrolment for Student7 Seven in New past present future long programme has been cancelled.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:42:51', '2026-12-08 09:43:48'),
('07834cbc-1937-46db-a2e3-15d3cc00dac3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 18 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/38\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:44:37', '2026-12-16 18:44:37'),
('08dc2af2-5e81-427a-a84d-c75d71021139', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student4 Four in New past present future long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:16:55', '2026-12-08 09:43:48'),
('093c1c0b-eeb9-421a-83fc-5b4407a3c1f4', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/appointments\\/34\",\"type\":\"appointment\"}', '2026-12-09 09:56:46', '2026-12-09 08:05:23', '2026-12-09 09:56:46'),
('09acd8f7-3313-4a6d-ab48-5fb73cf249dc', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 04 Dec 2026 at 03:00 PM.\",\"url\":\"\\/parent\\/appointments\\/20\",\"type\":\"appointment\"}', '2026-12-03 17:49:46', '2026-12-03 17:43:08', '2026-12-03 17:49:46'),
('0a34a21f-7650-4547-bc35-d104df7687e0', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 20 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/40\",\"type\":\"appointment\"}', '2026-12-18 13:32:03', '2026-12-17 11:08:28', '2026-12-18 13:32:03'),
('0a96fd4d-b017-4057-b921-0715f1828173', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 08 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:28:30', '2026-12-08 08:27:50', '2026-12-08 08:28:30'),
('0b07ee74-1d7b-423a-91f8-298d267e5bbf', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 08 Dec 2026 at 02:15 PM.\",\"url\":\"\\/parent\\/appointments\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:17:27', '2026-12-08 07:18:21'),
('0c7ed381-aee1-4a35-9b82-fb0cc6f061f0', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 09 Dec 2026, 11:00 AM to 03:00 PM. New schedule: 09 Dec 2026, 11:30 AM to 12:00 PM.\",\"url\":\"\\/parent\\/appointments\\/33\",\"type\":\"appointment\"}', '2026-12-09 08:04:43', '2026-12-09 07:55:54', '2026-12-09 08:04:43'),
('0df24509-e55e-4ac2-a572-945ffee48b00', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:52:24', '2026-12-08 08:52:06', '2026-12-08 08:52:24'),
('0e24bc00-5bed-4dea-8730-4f0cbb9c8d60', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 10:30 AM to 02:00 PM. New schedule: 08 Dec 2026, 10:35 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\"}', '2026-12-03 13:30:42', '2026-12-03 13:29:20', '2026-12-03 13:30:42'),
('0e62f713-9b06-473a-af8f-cf2c06885069', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 09 Dec 2026 at 11:30 AM.\",\"url\":\"\\/instructor\\/lessons\\/33\",\"type\":\"appointment\"}', '2026-12-09 07:56:34', '2026-12-09 07:55:54', '2026-12-09 07:56:34'),
('0e8ebfe5-f006-4df8-aadb-41aa1208ea72', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 06 Dec 2026 at 05:30 PM.\",\"url\":\"\\/parent\\/appointments\\/16\",\"type\":\"appointment\"}', '2026-12-03 13:12:57', '2026-12-03 13:12:48', '2026-12-03 13:12:57'),
('11d435db-1e0c-4a82-b5f2-c39e8bdbff48', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor3 Three has removed availability for Tuesday from 10:00:00 to 12:00:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:46:38', '2026-12-08 09:31:19', '2026-12-08 09:46:38'),
('13269c49-d225-4bba-ba64-4c6d8172e7b1', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for Beginner Piano Class 001 has been approved. Your lesson is scheduled for 18 Dec 2026 at 02:00 PM.\",\"url\":\"\\/parent\\/appointments\\/37\",\"type\":\"appointment\"}', '2026-12-16 18:37:30', '2026-12-16 18:37:18', '2026-12-16 18:37:30'),
('148901d9-965c-4f7b-bdbe-34e0e9e6c3a9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:46:38', '2026-12-08 08:52:06', '2026-12-08 09:46:38'),
('14c6f890-b9f7-4a99-8e4c-34244fc770c6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student6 Six has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/17\",\"type\":\"appointment\"}', '2026-12-03 14:12:05', '2026-12-03 13:58:59', '2026-12-03 14:12:05'),
('15b2d7db-0192-4c6f-888f-4be0f04769b6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor3 Three has removed availability for Tuesday from 07:00:00 to 21:00:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:46:38', '2026-12-08 09:27:57', '2026-12-08 09:46:38'),
('1616a8d4-8971-4139-8f73-5a099ee24d16', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 04 Dec 2026, 09:00 AM to 01:00 PM. New schedule: 04 Dec 2026, 09:00 AM to 10:00 AM.\",\"url\":\"\\/parent\\/appointments\\/19\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:04:15', '2026-12-08 07:18:21'),
('16a9f3d1-3a60-49ac-97ea-2d61b4d9ef53', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Declined\",\"message\":\"Your lesson request for New good long course scheduled for 08 Dec 2026 at 04:00 PM could not be approved. Reason: Lesson request declined notification check.\",\"url\":\"\\/parent\\/appointments\\/24\",\"type\":\"appointment\"}', '2026-12-08 08:26:13', '2026-12-08 08:25:54', '2026-12-08 08:26:13'),
('1897f198-4638-41c5-9a31-e25f47c42fed', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 20, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for Beginner Piano Class 001 has been approved. Your lesson is scheduled for 20 Dec 2026 at 04:00 PM.\",\"url\":\"\\/student\\/appointments\\/40\",\"type\":\"appointment\"}', NULL, '2026-12-17 11:08:35', '2026-12-17 11:08:35'),
('1a498c33-76b2-410b-be65-d0114bb7ca6a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 10:55 AM to 02:00 PM. New schedule: 08 Dec 2026, 11:15 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:07:43', '2026-12-08 08:07:01', '2026-12-08 08:07:43'),
('1c1051f8-6258-4507-8249-0ba460ee77a3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student9 Nine for Beginner Piano Class 001 on 18 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-16 18:44:17', '2026-12-16 18:43:42', '2026-12-16 18:44:17'),
('1c566dbd-35c0-4bc2-b426-4da26ba34994', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor3 Three has marked Beginner Piano Class 001 as completed on 08 Dec 2026, 08:00 AM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 10:24:19', '2026-12-08 10:23:11', '2026-12-08 10:24:19'),
('1c9a8563-256b-447b-849b-8625ec8d5815', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Declined\",\"message\":\"Your lesson request for New good long course scheduled for 09 Dec 2026 at 08:00 AM could not be approved. Reason: Instructor not available. Testing notifications.\",\"url\":\"\\/parent\\/appointments\\/15\",\"type\":\"appointment\"}', '2026-12-03 13:22:24', '2026-12-03 13:22:06', '2026-12-03 13:22:24'),
('1da88ee5-2578-47f9-8846-7c0974e439e8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor2 Two has removed availability for Monday from 17:00:00 to 20:00:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-03 17:08:06', '2026-12-03 17:07:37', '2026-12-03 17:08:06'),
('1dc7c636-f0ac-4a2d-9553-65daeba97852', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 08 Dec 2026 at 04:00 PM has been cancelled. Reason: Cancellation notification testing.\",\"url\":\"\\/instructor\\/lessons\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:28:30', '2026-12-08 08:28:06', '2026-12-08 08:28:30'),
('20339293-bb85-430d-b1bf-225cd94930a6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 09 Dec 2026 at 11:30 AM has been cancelled. Reason: Cancelling confirmed appointment for checking M12 refinements.\",\"url\":\"\\/instructor\\/lessons\\/33\",\"type\":\"appointment\"}', '2026-12-09 07:57:21', '2026-12-09 07:57:09', '2026-12-09 07:57:21'),
('20bc50d1-ff69-493a-b003-aa06b1965cf6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 11:20 AM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:08:51', '2026-12-08 08:07:22', '2026-12-08 08:08:51'),
('21630a85-41ba-47fa-b59b-de27a44fecd9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 02:15 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 07:19:08', '2026-12-08 07:18:55', '2026-12-08 07:19:08'),
('21b8637a-763f-471c-8f4c-17756a87d91d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 01:00 PM to 05:00 PM. New schedule: 08 Dec 2026, 05:00 PM to 06:00 PM.\",\"url\":\"\\/parent\\/appointments\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:50:09', '2026-12-08 09:49:05', '2026-12-08 09:50:09'),
('22deb277-7804-409b-8777-fb9a3d708a8f', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your confirmed lesson for New good long course scheduled for 08 Dec 2026 at 05:10 PM has been cancelled. Reason: Regression testing\",\"url\":\"\\/parent\\/appointments\\/28\",\"type\":\"appointment\"}', '2026-12-08 10:00:50', '2026-12-08 09:59:33', '2026-12-08 10:00:50'),
('23166dad-8ab4-474c-9c92-654e70d32cc5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-09 07:38:19', '2026-12-08 10:10:22', '2026-12-09 07:38:19'),
('256b9998-2674-420f-a7e4-b5ede77c8566', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student6 Six in New long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:12:05', '2026-12-03 14:01:00', '2026-12-03 14:12:05'),
('25cd2252-4e30-4db7-a8b1-5587f2697695', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Declined\",\"message\":\"The enrolment request for Student7 Seven in New past present future long programme has been declined.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:55:09', '2026-12-08 08:54:18', '2026-12-08 08:55:09'),
('280d80f4-75e7-4d11-918a-edfdd26f168e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 19 Dec 2026 at 09:00 AM.\",\"url\":\"\\/student\\/appointments\\/39\",\"type\":\"appointment\"}', '2026-12-16 19:01:55', '2026-12-16 19:01:48', '2026-12-16 19:01:55'),
('28854195-d46e-4e35-84f6-a7005db37245', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 09 Dec 2026 at 08:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/32\",\"type\":\"appointment\"}', '2026-12-09 07:55:21', '2026-12-08 10:46:14', '2026-12-09 07:55:21'),
('28a687c3-5d91-461e-a10f-868e462e9efb', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student8 Eight in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-16 19:08:05', '2026-12-16 19:07:46', '2026-12-16 19:08:05'),
('2b94fa41-57e5-43d7-95a7-2a024d65c511', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 09:10 to 09:45.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 10:27:16', '2026-12-08 10:27:04', '2026-12-08 10:27:16'),
('2eb22de2-ee78-488e-9b4e-c4e2a94c2d6e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Updated\",\"message\":\"Your lesson details have changed. The course is now New good long course. The new schedule is 08 Dec 2026, 10:55 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 07:58:49', '2026-12-08 07:58:27', '2026-12-08 07:58:49'),
('3056d135-f240-4ddf-9d86-0188d00d428b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Monday from 07:00 to 21:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 07:34:13', '2026-12-08 07:30:44', '2026-12-08 07:34:13'),
('306c7cf2-5596-4a20-a2c3-00b51c4585cc', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your confirmed lesson for New good long course scheduled for 08 Dec 2026 at 02:15 PM has been cancelled. Reason: Cancellation notification.\",\"url\":\"\\/parent\\/appointments\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:17:54', '2026-12-08 07:18:21'),
('30b780a3-d844-49b4-aaeb-af844605b6c6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student13 Thirteen in New long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', NULL, '2026-12-22 09:32:02', '2026-12-22 09:32:02'),
('30baaca8-3474-4ff6-9cfd-1ffabed11c5d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Declined\",\"message\":\"Your lesson request for New good long course scheduled for 08 Dec 2026 at 02:15 PM could not be approved. Reason: Cancel pending appointment for notification.\",\"url\":\"\\/parent\\/appointments\\/23\",\"type\":\"appointment\"}', '2026-12-08 07:19:52', '2026-12-08 07:19:32', '2026-12-08 07:19:52'),
('31b82269-292b-4dff-ad9d-b61a17815cf5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 10:35 AM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 07:32:37', '2026-12-08 07:32:20', '2026-12-08 07:32:37'),
('31c0078a-00b2-4ac3-99fd-bee4278a5945', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Cancelled\",\"message\":\"The approved enrolment for Student4 Four in New past present future long programme has been cancelled.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:42:57', '2026-12-08 09:43:48'),
('32aee181-0711-4b35-832c-08491b6b978a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Cancelled\",\"message\":\"The approved enrolment for Student7 Seven in New past present future long programme has been cancelled.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 10:15:21', '2026-12-08 10:15:04', '2026-12-08 10:15:21'),
('33b5fff5-5d52-4bc7-b545-81deb8b7e5db', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for Beginner Piano Class 001 has been approved. Your lesson is scheduled for 18 Dec 2026 at 04:00 PM.\",\"url\":\"\\/parent\\/appointments\\/38\",\"type\":\"appointment\"}', '2026-12-16 18:49:28', '2026-12-16 18:48:42', '2026-12-16 18:49:28'),
('35a88a93-9f78-46c2-abc9-8418546a2125', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 13, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your request for New good long course on 19 Dec 2026, 04:00 PM has been submitted and is awaiting manager approval.\",\"url\":\"\\/student\\/appointments\\/42\",\"type\":\"appointment\"}', '2026-12-18 13:12:06', '2026-12-18 13:11:53', '2026-12-18 13:12:06'),
('392b8c6d-67cc-4d4f-b80e-9a142fcad692', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Welcome to Instructor Notifications\",\"message\":\"This is a test notification. Your notification system is working correctly.\",\"url\":null}', '2026-12-03 09:49:38', '2026-11-27 12:54:57', '2026-12-03 09:49:38'),
('39c54b32-5b68-4931-b7fa-2e0c99b8b35d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 02:15 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 07:12:35', '2026-12-08 07:12:16', '2026-12-08 07:12:35'),
('3c6c761d-caaf-4eaa-802d-66cd22aa1e07', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student6 Six has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/appointments\\/33\",\"type\":\"appointment\"}', '2026-12-09 08:04:43', '2026-12-09 07:47:01', '2026-12-09 08:04:43'),
('3cf71f4c-2388-405d-82a9-e766b06faf14', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 10:00 to 12:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:46:38', '2026-12-08 09:34:12', '2026-12-08 09:46:38'),
('3e8f205d-b0bb-4c2e-afb9-8210457eb79f', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor3 Three has removed availability for Tuesday from 09:10:00 to 09:45:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-09 07:38:19', '2026-12-08 10:28:38', '2026-12-09 07:38:19'),
('3e9fb5af-de63-4fba-ab15-fcce4276e90b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student7 Seven in New past present future long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 10:12:13', '2026-12-08 10:11:52', '2026-12-08 10:12:13'),
('40b96fd7-8d0d-46b6-952a-445e2302b95e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 19 Dec 2026 at 09:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/39\",\"type\":\"appointment\"}', '2026-12-18 13:32:49', '2026-12-16 19:01:48', '2026-12-18 13:32:49'),
('4154175f-5f06-4c2d-91f1-bd4d18cc8ff6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:14:47', '2026-12-08 09:14:32', '2026-12-08 09:14:47'),
('42efb01f-bdf3-4a7e-987c-2b9cb23c1815', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor3 Three has removed availability for Tuesday from 07:00:00 to 21:00:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:29:48', '2026-12-08 09:27:55', '2026-12-08 09:29:48'),
('43fe4eec-d78f-4dbd-91f1-af03c29ea6b4', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student5 Five for New good long course on 19 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-18 13:45:36', '2026-12-18 13:11:53', '2026-12-18 13:45:36'),
('44757a21-f1fb-4c55-ab63-a8dcdab36a8b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor3 Three has removed availability for Tuesday from 09:10:00 to 09:45:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 10:28:50', '2026-12-08 10:28:38', '2026-12-08 10:28:50'),
('44e675e8-df29-4aa6-b2fb-eb4400b8dba3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 08 Dec 2026 at 08:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/30\",\"type\":\"appointment\"}', '2026-12-08 10:21:29', '2026-12-08 10:20:24', '2026-12-08 10:21:29'),
('45a0cc53-6b45-4475-911a-70f605bacb13', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student6 Six has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/18\",\"type\":\"appointment\"}', '2026-12-03 14:51:28', '2026-12-03 14:47:05', '2026-12-03 14:51:28'),
('45dcc5af-4ae4-4d0a-8f28-ffbb5c023941', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 08 Dec 2026, 01:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 09:44:45', '2026-12-08 09:46:38'),
('461f5d74-6694-4c22-bc80-96dbf1e0f0e4', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student13 Thirteen in New long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', NULL, '2026-12-22 09:32:02', '2026-12-22 09:32:02'),
('46484f9a-ef68-48d5-ad9d-da5f4c5ba1ae', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 09 Dec 2026 at 08:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/15\"}', '2026-12-03 13:30:42', '2026-12-03 10:15:11', '2026-12-03 13:30:42'),
('465aafd6-1bc7-43b8-83ad-c0acc7b5d490', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 11:15 AM to 02:00 PM. New schedule: 08 Dec 2026, 11:20 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:07:50', '2026-12-08 08:07:22', '2026-12-08 08:07:50'),
('49006171-4447-4ea5-984b-5d07bd389440', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:46:38', '2026-12-08 09:14:32', '2026-12-08 09:46:38'),
('4b460f19-2be6-4b40-81f0-ed9e07f0a63f', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Completed\",\"message\":\"The lesson for Student7 Seven in Beginner Piano Class 001 was completed on 08 Dec 2026, 08:00 AM.\",\"url\":null,\"type\":\"appointment\"}', '2026-12-08 10:23:40', '2026-12-08 10:23:11', '2026-12-08 10:23:40'),
('4be6c234-f320-448d-bfb5-5c4bd8e63338', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student4 Four in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:15:12', '2026-12-08 09:43:48'),
('4e3712a3-6219-4465-9b53-7bd220c2ddf6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student4 Four in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:16:02', '2026-12-08 09:15:12', '2026-12-08 09:16:02'),
('4fa8726a-2dc5-486b-9682-c542d3e2591d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Declined\",\"message\":\"The enrolment request for Student7 Seven in New past present future long programme has been declined.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:14:22', '2026-12-08 09:43:48'),
('4ff617fe-04cd-4247-a8ae-66c9f9f41de5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for Beginner Piano Class 001 has been confirmed for 18 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/38\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:48:41', '2026-12-16 18:48:41'),
('50a0107e-e9c7-49c3-83d1-e78c0945963d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Course Changed\",\"message\":\"The course for your assigned lesson has changed to Beginner Piano Class 001. The lesson remains scheduled for 08 Dec 2026, 10:35 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 07:57:36', '2026-12-08 07:56:52', '2026-12-08 07:57:36'),
('51574b56-49b6-4024-96da-cdc5f32b6aa7', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 10:00 to 12:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:34:45', '2026-12-08 09:34:12', '2026-12-08 09:34:45'),
('5162f26f-cb7b-4a79-950d-a47374f91f07', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 10:55 AM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 07:59:30', '2026-12-08 07:59:01', '2026-12-08 07:59:30'),
('52e234b5-8326-468e-9944-543412185447', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student9 Nine for Beginner Piano Class 001 on 18 Dec 2026, 02:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:33:59', '2026-12-16 18:33:59'),
('5488a0a8-543e-4e2a-a913-b89ef58d2bfa', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 07 Dec 2026 at 09:00 AM.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/11\"}', '2026-11-27 13:52:45', '2026-11-27 13:14:12', '2026-11-27 13:52:45'),
('54e01356-a017-4948-b0d7-24abc7176131', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 04 Dec 2026, 09:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-03 17:37:47', '2026-12-03 17:37:06', '2026-12-03 17:37:47'),
('5508917d-9029-4ae4-903d-f600611c9624', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 02:15 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 07:34:13', '2026-12-08 07:17:02', '2026-12-08 07:34:13'),
('55541ec0-1e22-4e85-b099-9ed2e87c5122', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 09:10 to 09:45.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-09 07:38:19', '2026-12-08 10:27:04', '2026-12-09 07:38:19'),
('55f3f88e-8589-4ddb-a88f-f701b7f85aba', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student7 Seven in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:14:32', '2026-12-08 09:43:48'),
('564b0197-65c7-4d77-a4e8-f76a20ab7ec2', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Cancelled\",\"message\":\"The approved enrolment for Student6 Six in New past present future long programme has been cancelled.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:12:59', '2026-12-03 14:12:48', '2026-12-03 14:12:59'),
('5660f8ff-da88-441c-a029-24c793bdea4b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student6 Six in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 13:41:03', '2026-12-03 13:39:24', '2026-12-03 13:41:03'),
('57909aaa-6598-4e4a-a652-b3b06b88ed5b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor2 Two has added availability for Monday from 17:00 to 20:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-03 17:01:35', '2026-12-03 17:01:12', '2026-12-03 17:01:35'),
('59dad0ac-1261-46f1-84a8-713b18680aca', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Assignment Removed\",\"message\":\"You are no longer assigned to New good long course scheduled for 08 Dec 2026 at 10:35 AM.\",\"url\":null,\"type\":\"appointment\"}', '2026-12-08 07:43:59', '2026-12-08 07:43:25', '2026-12-08 07:43:59'),
('5a8695a1-be44-4de0-b23c-1b36124ea3f5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to New good long course on 19 Dec 2026 at 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/41\",\"type\":\"appointment\"}', '2026-12-18 13:35:18', '2026-12-18 11:59:36', '2026-12-18 13:35:18'),
('5afcb433-cc09-4199-81b3-9c5ce80e2164', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 08 Dec 2026 at 05:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:51:14', '2026-12-08 09:49:49', '2026-12-08 09:51:14'),
('5fa99b26-c004-4b23-8b2f-6a421407f3a1', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor2 Two has marked New good long course as completed on 06 Dec 2026, 05:30 PM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 09:06:40', '2026-12-08 09:46:38'),
('5fce7fa7-f8f4-4436-bdb3-d1b2c87d9f7e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Test One\",\"message\":\"First unread test.\",\"url\":null,\"type\":\"test\"}', '2026-12-15 12:21:08', '2026-12-15 12:20:27', '2026-12-15 12:21:08'),
('5ff174a5-de2f-4082-8e23-81c03d85709d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for Beginner Piano Class 001 has been confirmed for 18 Dec 2026 at 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/37\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:37:18', '2026-12-16 18:37:18'),
('6154a626-d7fd-4aae-b30f-87cf63bcfbe7', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by AdultStudent11 ElevenEmail for Beginner Piano Class 001 on 20 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-17 11:07:33', '2026-12-17 10:55:01', '2026-12-17 11:07:33'),
('622f5905-dd3e-479c-b5e4-44ad00461f9e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 10:55 AM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:06:35', '2026-12-08 08:05:45', '2026-12-08 08:06:35'),
('65727238-5809-4d7f-8e6f-137c930900f1', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 10:00 AM to 02:00 PM. New schedule: 08 Dec 2026, 10:30 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\"}', '2026-12-03 09:53:13', '2026-12-03 09:52:57', '2026-12-03 09:53:13'),
('6667c53b-590a-45e3-9bd6-7c3b6fff8c84', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 08:27:10', '2026-12-08 09:46:38'),
('66d3229c-76b9-4ca3-aff2-98d5d1c307c3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 15:00 to 21:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-09 07:38:19', '2026-12-08 09:48:58', '2026-12-09 07:38:19'),
('67741203-d87a-4706-920d-296e0a590786', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 09 Dec 2026, 11:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-09 08:00:58', '2026-12-09 07:47:01', '2026-12-09 08:00:58'),
('68755073-9f2e-4d75-a471-4ea93af3a086', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your request for Beginner Piano Class 001 on 18 Dec 2026, 02:00 PM has been submitted and is awaiting manager approval.\",\"url\":\"\\/student\\/appointments\\/37\",\"type\":\"appointment\"}', '2026-12-16 18:36:29', '2026-12-16 18:33:59', '2026-12-16 18:36:29'),
('68e6c765-0770-4cf5-9cc6-2c28cc6a16d8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for Beginner Piano Class 001 on 09 Dec 2026, 12:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-09 09:57:56', '2026-12-09 08:05:24', '2026-12-09 09:57:56'),
('6a2fc926-52a2-4993-a2bb-ebcaf2aa8c59', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student4 Four in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:43:56', '2026-12-08 08:43:11', '2026-12-08 08:43:56'),
('6b4b4b15-7020-446f-bed4-a16bee85a2e6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Completed\",\"message\":\"Student7 Seven has completed the New good long course lesson on 04 Dec 2026, 03:00 PM.\",\"url\":null,\"type\":\"appointment\"}', '2026-12-08 06:54:01', '2026-12-08 06:53:15', '2026-12-08 06:54:01'),
('6c7bbe55-12a4-4277-b91d-1b7517b70e70', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to New good long course on 28 Nov 2026 at 04:00 PM.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/13\"}', '2026-11-27 14:02:37', '2026-11-27 13:03:58', '2026-11-27 14:02:37'),
('6d87a897-bfc5-405b-aa95-8e66a14b768c', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Declined\",\"message\":\"The enrolment request for Student6 Six in New past present future long programme has been declined.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:14:40', '2026-12-08 09:43:48'),
('6de2b2e8-c205-47f4-9fdb-546a5e73c647', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student9 Nine for New good long course on 19 Dec 2026, 09:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-17 11:08:46', '2026-12-16 19:01:13', '2026-12-17 11:08:46'),
('6de9d70a-5dbc-462a-af09-7507f6ec69dd', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to New good long course on 09 Dec 2026 at 09:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/31\",\"type\":\"appointment\"}', '2026-12-09 07:55:21', '2026-12-08 10:44:38', '2026-12-09 07:55:21'),
('6f1e15ae-5dc2-4036-b5fb-8000a7c5bb85', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 10:00 to 12:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:29:48', '2026-12-08 09:29:25', '2026-12-08 09:29:48'),
('6fbb2719-8a73-490f-8029-e0f6848cd647', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 04 Dec 2026 at 03:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/20\",\"type\":\"appointment\"}', '2026-12-03 17:48:43', '2026-12-03 17:43:08', '2026-12-03 17:48:43'),
('709f1fd7-80c2-4d5c-bbfe-d48b206ddb12', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 06:00 to 09:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-09 07:38:19', '2026-12-08 10:18:43', '2026-12-09 07:38:19'),
('72b70a88-ce2f-46ef-8455-e7e5c484ca8d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student7 Seven in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 10:11:04', '2026-12-08 10:10:22', '2026-12-08 10:11:04'),
('7407c86c-0fc8-41b0-b579-0bd1b3010953', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 02:15 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 07:18:55', '2026-12-08 09:46:38'),
('7886055c-1132-49d8-a93a-11fc4d0cb403', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to New good long course on 15 Dec 2026 at 10:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/27\",\"type\":\"appointment\"}', '2026-12-08 09:31:08', '2026-12-08 09:30:45', '2026-12-08 09:31:08'),
('78edc9b0-6c9c-4d19-9400-1a4df0190cab', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 08:27:21', '2026-12-08 08:27:10', '2026-12-08 08:27:21'),
('7a1224f5-f2c6-4c8d-bd3e-e521dfac5008', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your confirmed lesson for New good long course scheduled for 08 Dec 2026 at 04:00 PM has been cancelled. Reason: Cancellation notification testing.\",\"url\":\"\\/parent\\/appointments\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:30:06', '2026-12-08 08:28:06', '2026-12-08 08:30:06'),
('7c01af3b-9622-4fe9-b192-66aeb4a2b233', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 04 Dec 2026 at 09:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/19\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:04:34', '2026-12-08 07:33:14'),
('7c94f91d-ed2b-417c-812e-80ed2148be4a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Test Notification\",\"message\":\"This is a test of the student notification system.\",\"url\":\"\\/student\\/lessons\",\"type\":\"test\"}', '2026-12-15 12:13:56', '2026-12-15 12:12:08', '2026-12-15 12:13:56'),
('83fc6dc1-2b18-4591-8bd7-803d51785787', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Declined\",\"message\":\"The enrolment request for Student4 Four in New past present future long programme has been declined.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:51:34', '2026-12-08 08:44:26', '2026-12-08 08:51:34'),
('84cffc46-9a65-45e0-9f7f-ae32c5c160c9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 19 Dec 2026 at 09:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/39\",\"type\":\"appointment\"}', NULL, '2026-12-16 19:01:43', '2026-12-16 19:01:43');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('867dc74a-cdf9-484b-90da-440d4c031f3f', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/23\",\"type\":\"appointment\"}', '2026-12-08 07:19:52', '2026-12-08 07:18:55', '2026-12-08 07:19:52'),
('87115a14-cc1d-4f89-af7a-95dd0e56e02b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 04 Dec 2026 at 11:00 AM.\",\"url\":\"\\/parent\\/appointments\\/18\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-03 17:24:04', '2026-12-08 07:18:21'),
('87150f93-d597-40a9-886f-f29c8576f998', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 17 Dec 2026 at 11:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/35\",\"type\":\"appointment\"}', NULL, '2026-12-16 13:01:12', '2026-12-16 13:01:12'),
('89337f1f-874e-434c-a93d-8ecbee19d769', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 02:15 PM to 06:15 PM. New schedule: 08 Dec 2026, 02:15 PM to 03:15 PM.\",\"url\":\"\\/parent\\/appointments\\/21\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:12:59', '2026-12-08 07:18:21'),
('8a18d4ba-2b3a-4557-b167-1f098b2ee614', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 09 Dec 2026, 11:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-09 09:57:56', '2026-12-09 07:47:01', '2026-12-09 09:57:56'),
('8a4ccc27-9a2d-4deb-aafc-6f2a66788de8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 14, '{\"title\":\"Private Test\",\"message\":\"This notification belongs to Student 1.\",\"url\":\"\\/student\\/lessons\",\"type\":\"test\"}', '2026-12-16 17:20:08', '2026-12-15 12:16:08', '2026-12-16 17:20:08'),
('8a956110-6b7b-4479-ae07-b0d275077a10', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 04 Dec 2026 at 03:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/20\",\"type\":\"appointment\"}', '2026-12-03 17:48:55', '2026-12-03 17:43:02', '2026-12-03 17:48:55'),
('8e3d68ce-5b77-44c7-b2b1-19b55b2ef58b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student5 Five for Beginner Piano Class 001 on 18 Dec 2026, 09:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-16 18:30:40', '2026-12-16 18:20:30', '2026-12-16 18:30:40'),
('903418e3-c768-4288-961d-64a16c242cd9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student7 Seven in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:55:09', '2026-12-08 08:54:48', '2026-12-08 08:55:09'),
('90e0f0ce-17f6-4ab6-8756-777468210d28', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student4 Four in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:51:34', '2026-12-08 08:43:11', '2026-12-08 08:51:34'),
('91f45a22-9056-4cd0-b3d9-59cdf757a63b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for Beginner Piano Class 001 has been rescheduled. Previous schedule: 08 Dec 2026, 10:35 AM to 02:00 PM. New schedule: 08 Dec 2026, 10:45 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 07:58:14', '2026-12-08 07:57:56', '2026-12-08 07:58:14'),
('92685b0e-34bd-46b5-a97b-f834eda399b2', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Declined\",\"message\":\"The enrolment request for Student7 Seven in New past present future long programme has been declined.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:51:34', '2026-12-08 08:44:20', '2026-12-08 08:51:34'),
('92f72a1e-0519-4988-8e3f-a368f012109f', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 06 Dec 2026 at 05:30 PM.\",\"url\":\"\\/instructor\\/lessons\\/16\"}', '2026-12-03 13:30:42', '2026-12-03 13:12:48', '2026-12-03 13:30:42'),
('93ad0af9-d169-47d5-855c-f20a8a09486e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 04 Dec 2026, 11:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-03 14:47:21', '2026-12-03 14:47:05', '2026-12-03 14:47:21'),
('9572e3e1-0fac-49f2-85e9-f1448b498de1', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Course Changed\",\"message\":\"The course for your assigned lesson has changed to New good long course. The lesson remains scheduled for 08 Dec 2026, 10:55 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:06:10', '2026-12-08 08:05:45', '2026-12-08 08:06:10'),
('96150ad6-f038-40f9-a5bc-4be8d406c5b7', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student8 Eight in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-16 19:09:12', '2026-12-16 19:07:46', '2026-12-16 19:09:12'),
('96d519f0-7187-4bb7-82c6-9acaac7cfbb6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/24\",\"type\":\"appointment\"}', '2026-12-08 08:26:13', '2026-12-08 08:25:05', '2026-12-08 08:26:13'),
('96e5a063-4d77-467f-af81-3403024b93a2', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 10:00 to 12:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:46:38', '2026-12-08 09:29:25', '2026-12-08 09:46:38'),
('97eb636d-275a-4db3-aa0a-804b4c5b1d10', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 08 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 10:04:58', '2026-12-08 10:03:57', '2026-12-08 10:04:58'),
('9939e48b-5c0c-45ec-a086-45346c71da85', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/19\",\"type\":\"appointment\"}', '2026-12-03 17:50:17', '2026-12-03 17:37:06', '2026-12-03 17:50:17'),
('996ff267-ab5c-40f8-8a25-5a30d152d0a1', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 02:15 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 07:17:02', '2026-12-08 09:46:38'),
('9988ca97-5995-46a1-a134-2fdfd4d1ea34', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Unread Test\",\"message\":\"Testing the mark-as-read button.\",\"url\":\"\\/student\\/lessons\",\"type\":\"test\"}', '2026-12-15 12:18:46', '2026-12-15 12:18:13', '2026-12-15 12:18:46'),
('9bd594e4-d967-4948-a55e-733defd83812', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:28:30', '2026-12-08 08:27:45', '2026-12-08 08:28:30'),
('9d0d41fa-e341-487e-93fa-b083eb5ff847', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 08:52:19', '2026-12-08 08:25:06', '2026-12-08 08:52:19'),
('9d6f0e22-ff4e-47cc-8e9f-d501c2197e2b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 05:00 PM to 06:00 PM. New schedule: 08 Dec 2026, 05:10 PM to 06:00 PM.\",\"url\":\"\\/parent\\/appointments\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:55:30', '2026-12-08 09:54:45', '2026-12-08 09:55:30'),
('9d9386f6-6511-41c6-b68d-77f33d6f989f', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student13 Thirteen in New long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', NULL, '2026-12-22 09:32:02', '2026-12-22 09:32:02'),
('9db0d7c1-e5b6-4e0e-ad72-f8b37a1ba7d6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 08 Dec 2026 at 05:10 PM has been cancelled. Reason: Regression testing\",\"url\":\"\\/instructor\\/lessons\\/28\",\"type\":\"appointment\"}', '2026-12-08 10:00:18', '2026-12-08 09:59:33', '2026-12-08 10:00:18'),
('9e2fd14f-a023-4190-a612-f36b603bf1a5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Completed\",\"message\":\"The lesson for Student5 Five in New good long course was completed on 06 Dec 2026, 05:30 PM.\",\"url\":null,\"type\":\"appointment\"}', '2026-12-08 09:13:40', '2026-12-08 09:06:40', '2026-12-08 09:13:40'),
('9ef40cb8-7508-4cc5-9dfa-4369ee33b4d0', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 06:00 to 09:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 10:27:16', '2026-12-08 10:18:44', '2026-12-08 10:27:16'),
('9fa981cb-64c7-4c1e-99b2-72e24b5fd814', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 09 Dec 2026 at 11:30 AM.\",\"url\":\"\\/parent\\/appointments\\/33\",\"type\":\"appointment\"}', '2026-12-09 08:04:43', '2026-12-09 07:56:00', '2026-12-09 08:04:43'),
('a05d5661-0cf5-48c7-971e-318405337914', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 09 Dec 2026 at 08:00 AM has been cancelled. Reason: Instructor not available. Testing notifications.\",\"url\":\"\\/instructor\\/lessons\\/15\"}', '2026-12-03 13:30:42', '2026-12-03 13:22:06', '2026-12-03 13:30:42'),
('a0ba0585-8992-4133-a0fa-8b8285c50ac0', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 08 Dec 2026 at 05:00 PM.\",\"url\":\"\\/parent\\/appointments\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:50:09', '2026-12-08 09:49:49', '2026-12-08 09:50:09'),
('a0eb0389-f449-4a1f-9ff5-30e610f82de4', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 04:00 PM to 08:00 PM. New schedule: 08 Dec 2026, 04:00 PM to 05:00 PM.\",\"url\":\"\\/parent\\/appointments\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:30:06', '2026-12-08 08:27:45', '2026-12-08 08:30:06'),
('a395c978-07e5-4c50-b48a-c693f7edffe3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 13, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your request for Beginner Piano Class 001 on 18 Dec 2026, 09:00 AM has been submitted and is awaiting manager approval.\",\"url\":\"\\/student\\/appointments\\/36\",\"type\":\"appointment\"}', '2026-12-18 11:50:59', '2026-12-16 18:20:30', '2026-12-18 11:50:59'),
('a4d6c36a-f09c-4390-9bcd-e89796807b51', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for Beginner Piano Class 001 on 09 Dec 2026, 12:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-09 08:05:49', '2026-12-09 08:05:23', '2026-12-09 08:05:49'),
('a4e26f8d-f8d3-487b-b4c4-03a9eb28a339', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student8 Eight in New past present future long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-16 19:10:22', '2026-12-16 19:10:08', '2026-12-16 19:10:22'),
('a59717fc-f495-443e-bc32-0b22cf5ee0c8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your request for New good long course on 19 Dec 2026, 09:00 AM has been submitted and is awaiting manager approval.\",\"url\":\"\\/student\\/appointments\\/39\",\"type\":\"appointment\"}', '2026-12-16 19:02:06', '2026-12-16 19:01:13', '2026-12-16 19:02:06'),
('a6cab837-c241-4e6c-82a7-637511148f0a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 04 Dec 2026 at 09:00 AM has been cancelled. Reason: Cancel to confirm notification.\",\"url\":\"\\/instructor\\/lessons\\/19\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:04:57', '2026-12-08 07:33:14'),
('ab7ce7f1-676d-49ce-8ee1-846eac7dcda2', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:17:02', '2026-12-08 07:18:21'),
('af4a9917-cc6e-40e1-baf9-fb69c0f875ef', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 10:30 AM to 02:00 PM. New schedule: 08 Dec 2026, 10:35 AM to 02:00 PM.\",\"url\":\"\\/parent\\/appointments\\/9\",\"type\":\"appointment\"}', '2026-12-03 13:30:22', '2026-12-03 13:29:21', '2026-12-03 13:30:22'),
('af51bdc1-5379-4a36-a6d1-a674d0041799', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/26\",\"type\":\"appointment\"}', '2026-12-08 09:03:30', '2026-12-08 08:29:43', '2026-12-08 09:03:30'),
('afa3c312-1b03-489b-8b7b-eceef48a2db2', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student6 Six has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/appointments\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:45:51', '2026-12-08 09:44:45', '2026-12-08 09:45:51'),
('b0175cb3-4094-4cb4-a773-36b49cf98f57', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 08 Dec 2026 at 02:15 PM has been cancelled. Reason: Cancellation for confirmed appointment.\",\"url\":\"\\/instructor\\/lessons\\/21\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:13:26', '2026-12-08 07:33:14'),
('b07e2303-c7f0-4252-94d2-802cf17eb3ef', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:30:06', '2026-12-08 08:27:10', '2026-12-08 08:30:06'),
('b090ee67-34ff-4bc8-8f55-55197de3e5f8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 08 Dec 2026 at 02:15 PM has been cancelled. Reason: Cancellation notification.\",\"url\":\"\\/instructor\\/lessons\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:17:54', '2026-12-08 07:33:14'),
('b0a8a4d1-9515-4829-a9a1-1f58ed6acdf6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student9 Nine for New good long course on 19 Dec 2026, 09:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', NULL, '2026-12-16 19:01:14', '2026-12-16 19:01:14'),
('b37306e1-4aa4-4648-b4cc-b8a4fa9d3d9d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 04 Dec 2026, 03:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-03 17:42:44', '2026-12-03 17:42:35', '2026-12-03 17:42:44'),
('b65fb3c0-698f-4fc3-be84-d5bd13a2228c', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Tuesday from 15:00 to 21:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:59:59', '2026-12-08 09:48:58', '2026-12-08 09:59:59'),
('b8cc354b-8b2d-4980-8d55-411e19b3fa6f', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for Beginner Piano Class 001 has been confirmed for 18 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/38\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:48:41', '2026-12-16 18:48:41'),
('b91d72fa-25b7-4c05-8f9f-79f7909919c3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 10:35 AM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 07:43:38', '2026-12-08 07:43:25', '2026-12-08 07:43:38'),
('ba6e8b73-af72-4df8-a070-86846ca2dc0a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student7 Seven in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 08:52:37', '2026-12-08 08:52:06', '2026-12-08 08:52:37'),
('baa29001-3f00-4d92-b4bb-c82ab1b5db28', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Course Changed\",\"message\":\"The course for your assigned lesson has changed to Beginner Piano Class 001. The lesson remains scheduled for 08 Dec 2026, 10:55 AM to 02:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:05:17', '2026-12-08 08:05:03', '2026-12-08 08:05:17'),
('bc5e885e-64f3-4204-8557-18e5f74b7249', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 08 Dec 2026 at 05:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:51:21', '2026-12-08 09:49:05', '2026-12-08 09:51:21'),
('bd34300b-dcdf-49d2-a709-3b5867330914', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assigned\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 17 Dec 2026 at 11:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/35\",\"type\":\"appointment\"}', NULL, '2026-12-16 13:01:13', '2026-12-16 13:01:13'),
('bf448a4d-ed0d-4167-b417-d985d370c8f3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:46:38', '2026-12-08 08:54:50', '2026-12-08 09:46:38'),
('c1f355cc-5157-43e9-b665-4d56194badf4', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 08 Dec 2026 at 04:00 PM.\",\"url\":\"\\/parent\\/appointments\\/25\",\"type\":\"appointment\"}', '2026-12-08 08:30:06', '2026-12-08 08:27:50', '2026-12-08 08:30:06'),
('c42ca33d-d1f1-4519-8fd2-f3ddeb3bc03d', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student6 Six in New past present future long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:53:41', '2026-12-03 14:53:17', '2026-12-03 14:53:41'),
('c440346b-0840-451c-ba4d-028b73085de9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your confirmed lesson for New good long course scheduled for 09 Dec 2026 at 11:30 AM has been cancelled. Reason: Cancelling confirmed appointment for checking M12 refinements.\",\"url\":\"\\/parent\\/appointments\\/33\",\"type\":\"appointment\"}', '2026-12-09 08:04:34', '2026-12-09 07:57:09', '2026-12-09 08:04:34'),
('c4746a91-ef67-4e13-893c-513ea2739c23', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 10:55 AM to 02:00 PM. New schedule: 08 Dec 2026, 11:15 AM to 02:00 PM.\",\"url\":\"\\/parent\\/appointments\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:24:28', '2026-12-08 08:07:02', '2026-12-08 08:24:28'),
('c4a968d2-68b9-4b60-b69e-b08a77111cff', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for Beginner Piano Class 001 has been confirmed for 20 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/40\",\"type\":\"appointment\"}', '2026-12-18 13:32:25', '2026-12-17 11:08:35', '2026-12-18 13:32:25'),
('c5b47d51-594d-4624-bb71-c074237d345e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Instructor Availability Added\",\"message\":\"Instructor3 Three has added availability for Monday from 07:00 to 21:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:46:38', '2026-12-08 07:30:44', '2026-12-08 09:46:38'),
('c63934a8-2ff1-488c-a8d6-50c58a208ef7', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Cancelled\",\"message\":\"The approved enrolment for Student5 Five in New past present future long programme has been cancelled.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:16:48', '2026-12-08 09:43:48'),
('c98d3e43-e282-4b37-bacc-8e4c0715aaed', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 08 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-09 07:38:19', '2026-12-08 10:03:57', '2026-12-09 07:38:19'),
('cb0289f2-6c31-4bc0-80ca-877854d1dab3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor2 Two has marked New good long course as completed on 04 Dec 2026, 03:00 PM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 06:53:15', '2026-12-08 09:46:38'),
('cdafb7f8-fa0f-41a7-a211-d963c579ae19', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student6 Six in New long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:12:05', '2026-12-03 14:01:24', '2026-12-03 14:12:05'),
('ce938215-433b-4060-af72-48968a33e58a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student5 Five for Beginner Piano Class 001 on 18 Dec 2026, 09:00 AM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:20:30', '2026-12-16 18:20:30'),
('cf3beb39-485c-4d2a-80da-cf5e4e397b66', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student5 Five for New good long course on 19 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', NULL, '2026-12-18 13:11:53', '2026-12-18 13:11:53'),
('cfb320cb-1151-4e8e-bf0e-7cc868cc4dce', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Approved\",\"message\":\"Your lesson request for New good long course has been approved. Your lesson is scheduled for 04 Dec 2026 at 09:00 AM.\",\"url\":\"\\/parent\\/appointments\\/19\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:04:35', '2026-12-08 07:18:21'),
('d3290662-4371-4976-96dd-74e3825ae94e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to New good long course on 09 Dec 2026 at 09:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/31\",\"type\":\"appointment\"}', '2026-12-09 07:56:34', '2026-12-08 10:48:30', '2026-12-09 07:56:34'),
('d3a2afaa-bf9d-415e-a350-8f986bab4c8e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by AdultStudent11 ElevenEmail for Beginner Piano Class 001 on 20 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', NULL, '2026-12-17 10:55:01', '2026-12-17 10:55:01'),
('d4478d17-3264-407b-ab7b-e210997c3c2e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student13 Thirteen in New long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', NULL, '2026-12-22 09:35:19', '2026-12-22 09:35:19'),
('d465eef1-3385-4502-a42f-758ec8a56c3e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student7 Seven has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/20\",\"type\":\"appointment\"}', '2026-12-03 17:49:59', '2026-12-03 17:42:35', '2026-12-03 17:49:59'),
('d4711daa-0b03-4cc7-8946-b5c5eec63e6b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student9 Nine for Beginner Piano Class 001 on 18 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:43:42', '2026-12-16 18:43:42'),
('d5531990-dc81-4e7d-a3d3-adf9e3324b3d', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Cancelled\",\"message\":\"Your lesson for New good long course scheduled for 07 Dec 2026 at 09:00 AM has been cancelled. Reason: Testing cancellation to show notifications.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/11\"}', '2026-11-27 13:42:26', '2026-11-27 13:23:21', '2026-11-27 13:42:26'),
('d55e6aa3-2008-43d0-966c-60d385bff10c', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 04 Dec 2026 at 11:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/18\",\"type\":\"appointment\"}', '2026-12-03 17:24:29', '2026-12-03 17:24:04', '2026-12-03 17:24:29'),
('d591495c-b83d-420d-8044-4522342877e5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Submitted\",\"message\":\"Your enrolment request for Student7 Seven in New past present future long programme has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:53:41', '2026-12-03 14:52:47', '2026-12-03 14:53:41'),
('d5b72690-cddc-49ac-9e35-fc77651662a9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 04 Dec 2026, 09:00 AM to 01:00 PM. New schedule: 04 Dec 2026, 09:00 AM to 10:00 AM.\",\"url\":\"\\/instructor\\/lessons\\/19\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:04:15', '2026-12-08 07:33:14'),
('d8afa661-d389-4d69-8050-437d8ec16847', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student6 Six for New good long course on 08 Dec 2026, 01:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:44:57', '2026-12-08 09:44:45', '2026-12-08 09:44:57'),
('db883d00-62fd-465a-9a73-823567c92db9', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student5 Five has been submitted successfully and is awaiting manager approval.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/parent\\/appointments\\/16\",\"type\":\"appointment\"}', '2026-12-03 13:02:42', '2026-12-03 13:02:14', '2026-12-03 13:02:42'),
('dbbef19a-7513-49a3-89aa-ccecacda3b2b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for Beginner Piano Class 001 has been rescheduled. Previous schedule: 08 Dec 2026, 10:35 AM to 02:00 PM. New schedule: 08 Dec 2026, 10:45 AM to 02:00 PM.\",\"url\":\"\\/parent\\/appointments\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:24:28', '2026-12-08 07:57:57', '2026-12-08 08:24:28'),
('dc8d39a4-5b78-4eeb-868f-5bf77ef838c0', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 02:15 PM to 06:15 PM. New schedule: 08 Dec 2026, 02:15 PM to 03:15 PM.\",\"url\":\"\\/instructor\\/lessons\\/21\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:12:59', '2026-12-08 07:33:14'),
('ddaa1ab0-cbb2-45bc-99fb-6df87050ca10', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student4 Four in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:46:38', '2026-12-08 08:43:11', '2026-12-08 09:46:38'),
('de5524e1-6355-4149-ad00-ceeb15576eac', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor3 Three has marked Beginner Piano Class 001 as completed on 08 Dec 2026, 08:00 AM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-09 07:38:19', '2026-12-08 10:23:10', '2026-12-09 07:38:19'),
('de7a463d-70d5-46c2-9dc5-48d0924bcd06', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Student Lesson Request\",\"message\":\"A new lesson request has been submitted by Student9 Nine for Beginner Piano Class 001 on 18 Dec 2026, 02:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-16 18:34:16', '2026-12-16 18:33:59', '2026-12-16 18:34:16'),
('dfdb82b0-71e7-4007-8aaa-a97fd21b8fe3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your request for Beginner Piano Class 001 on 18 Dec 2026, 04:00 PM has been submitted and is awaiting manager approval.\",\"url\":\"\\/student\\/appointments\\/38\",\"type\":\"appointment\"}', '2026-12-16 18:43:50', '2026-12-16 18:43:42', '2026-12-16 18:43:50'),
('e0e8692c-5777-40e2-9ba5-8254f36d3887', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Assignment Removed\",\"message\":\"You are no longer assigned to New good long course scheduled for 08 Dec 2026 at 11:15 AM.\",\"url\":null,\"type\":\"appointment\"}', '2026-12-08 08:08:51', '2026-12-08 08:07:01', '2026-12-08 08:08:51'),
('e14cb0e2-a645-4d88-af1f-33495f0ea409', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 10:45 AM to 02:00 PM. New schedule: 08 Dec 2026, 10:55 AM to 02:00 PM.\",\"url\":\"\\/parent\\/appointments\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:24:28', '2026-12-08 07:58:28', '2026-12-08 08:24:28'),
('e2eeaeb4-5440-4fa7-9eff-8cda9ac7e15c', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 02:15 PM to 06:15 PM. New schedule: 08 Dec 2026, 02:15 PM to 03:15 PM.\",\"url\":\"\\/parent\\/appointments\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:18:21', '2026-12-08 07:17:21', '2026-12-08 07:18:21'),
('e69cfea1-fb4a-40e5-9c2c-9c7e831500c6', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"New Lesson Assignment\",\"message\":\"You have been assigned to Beginner Piano Class 001 on 18 Dec 2026 at 04:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/38\",\"type\":\"appointment\"}', NULL, '2026-12-16 18:44:37', '2026-12-16 18:44:37'),
('e78dc9ab-aa54-481c-af58-305b1b59966c', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 08 Dec 2026 at 02:15 PM.\",\"url\":\"\\/instructor\\/lessons\\/22\",\"type\":\"appointment\"}', '2026-12-08 07:33:14', '2026-12-08 07:17:26', '2026-12-08 07:33:14'),
('e8f73455-ae2b-4de6-9008-fccb13e9168e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 8, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 05:00 PM to 06:00 PM. New schedule: 08 Dec 2026, 05:10 PM to 06:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/28\",\"type\":\"appointment\"}', '2026-12-08 09:56:08', '2026-12-08 09:54:45', '2026-12-08 09:56:08'),
('e93bd1ae-fc01-40c3-8e3f-f07e492659e5', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor2 Two has marked New good long course as completed on 04 Dec 2026, 03:00 PM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 06:54:15', '2026-12-08 06:53:15', '2026-12-08 06:54:15'),
('e957292a-9982-4e87-9a5c-e04fe16f5153', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your lesson request for Student6 Six has been submitted successfully and is awaiting manager approval.\",\"url\":\"\\/parent\\/appointments\\/29\",\"type\":\"appointment\"}', '2026-12-08 10:06:57', '2026-12-08 10:03:56', '2026-12-08 10:06:57'),
('ea14b9de-efc8-4817-92e2-a276a1a0efe3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 08 Dec 2026, 11:15 AM to 02:00 PM. New schedule: 08 Dec 2026, 11:20 AM to 02:00 PM.\",\"url\":\"\\/parent\\/appointments\\/9\",\"type\":\"appointment\"}', '2026-12-08 08:24:28', '2026-12-08 08:07:22', '2026-12-08 08:24:28'),
('ea62229c-f411-45d5-b012-72922e2b6df7', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 20, '{\"title\":\"Lesson Request Submitted\",\"message\":\"Your request for Beginner Piano Class 001 on 20 Dec 2026, 04:00 PM has been submitted and is awaiting manager approval.\",\"url\":\"\\/student\\/appointments\\/40\",\"type\":\"appointment\"}', '2026-12-17 10:56:52', '2026-12-17 10:55:01', '2026-12-17 10:56:52'),
('eb31b8b5-47f7-416b-acfb-cd1dabf71017', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:12:55', '2026-12-08 08:54:49', '2026-12-08 09:12:55'),
('efa1dee6-bb6b-4c77-a05e-11259ef15b0b', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 15, '{\"title\":\"Test Two\",\"message\":\"Second unread test.\",\"url\":null,\"type\":\"test\"}', '2026-12-15 12:21:08', '2026-12-15 12:20:33', '2026-12-15 12:21:08'),
('efc63baa-cb16-440b-a373-7db37d3834ab', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 02:15 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 07:12:16', '2026-12-08 09:46:38'),
('f348071d-3e45-49a7-b6c5-d894c6a90b2e', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Booking Confirmed\",\"message\":\"Your booking for New good long course has been confirmed for 09 Dec 2026 at 11:30 AM.\",\"url\":\"\\/instructor\\/lessons\\/33\",\"type\":\"appointment\"}', '2026-12-09 07:56:34', '2026-12-09 07:56:00', '2026-12-09 07:56:34'),
('f556f89c-6307-4a44-a41c-232d2f3f44ce', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Lesson Booking Request\",\"message\":\"A new lesson request has been submitted for Student7 Seven for New good long course on 08 Dec 2026, 04:00 PM. It is awaiting your approval.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:46:38', '2026-12-08 08:25:06', '2026-12-08 09:46:38'),
('f59fc944-6232-43e9-911e-9f83ac82b5b3', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Programme Enrolment Approved\",\"message\":\"The enrolment request for Student7 Seven in New past present future long programme has been approved.\",\"url\":\"\\/parent\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:43:48', '2026-12-08 09:15:44', '2026-12-08 09:43:48'),
('fb8ea5ee-8919-4f6b-b89b-1e43dfcf45ee', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 10:10:47', '2026-12-08 10:10:22', '2026-12-08 10:10:48'),
('fc0ded93-8403-4f72-820b-786c0af5c0d4', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Instructor Availability Removed\",\"message\":\"Instructor3 Three has removed availability for Tuesday from 10:00:00 to 12:00:00.\",\"url\":\"\\/manager\\/instructors\",\"type\":\"availability\"}', '2026-12-08 09:34:45', '2026-12-08 09:31:19', '2026-12-08 09:34:45'),
('fc345b72-a72c-477f-8f46-a11e09b83188', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor2 Two has marked New good long course as completed on 06 Dec 2026, 05:30 PM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-08 09:12:55', '2026-12-08 09:06:40', '2026-12-08 09:12:55'),
('fcbaf784-3072-419c-9dfb-eac472711a36', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student4 Four in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-08 09:46:38', '2026-12-08 09:15:13', '2026-12-08 09:46:38'),
('fcc09f26-47b3-453a-9afc-9fd788b27897', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"Lesson Completed\",\"message\":\"Instructor2 Two has marked Beginner Piano Class 001 as completed on 30 Nov 2026, 12:00 PM.\",\"url\":\"\\/manager\\/appointments\",\"type\":\"appointment\"}', '2026-12-03 15:00:28', '2026-12-03 15:00:13', '2026-12-03 15:00:28'),
('fd058726-6c73-4578-aa6d-36a69d508c00', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 06 Dec 2026, 04:00 PM to 08:00 PM. New schedule: 06 Dec 2026, 05:30 PM to 08:00 PM.\",\"url\":\"\\/instructor\\/lessons\\/16\"}', '2026-12-03 13:30:42', '2026-12-03 13:12:07', '2026-12-03 13:30:42'),
('fd0fc730-701a-4469-a295-9a70300b931a', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Assignment Removed\",\"message\":\"You are no longer assigned to New good long course scheduled for 08 Dec 2026 at 10:55 AM.\",\"url\":null,\"type\":\"appointment\"}', '2026-12-08 07:59:13', '2026-12-08 07:59:01', '2026-12-08 07:59:13'),
('fdb230a5-5239-4b00-88ee-ed1e7b9cdbd9', 'App\\Notifications\\InstructorMessageNotification', 'App\\Models\\User', 5, '{\"title\":\"Lesson Rescheduled\",\"message\":\"Your lesson for New good long course has been rescheduled. Previous schedule: 07 Dec 2026, 09:00 AM to 01:00 PM. New schedule: 07 Dec 2026, 09:00 AM to 01:05 PM.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/instructor\\/lessons\\/11\"}', '2026-11-27 13:42:43', '2026-11-27 13:20:26', '2026-11-27 13:42:43'),
('fed128d8-c99d-46fd-b6fc-2967a69fe767', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student7 Seven in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', '2026-12-03 14:53:03', '2026-12-03 14:52:47', '2026-12-03 14:53:03'),
('ff888b01-fc82-47b2-8a01-36f039ad99c8', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 7, '{\"title\":\"New Programme Enrolment Request\",\"message\":\"A new enrolment request has been submitted for Student8 Eight in New past present future long programme. It is awaiting your approval.\",\"url\":\"\\/manager\\/programmes\",\"type\":\"programme\"}', NULL, '2026-12-16 19:07:46', '2026-12-16 19:07:46'),
('ffd4b52c-e797-496f-8399-0da0191b34ff', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 4, '{\"title\":\"Lesson Request Declined\",\"message\":\"Your lesson request for New good long course scheduled for 08 Dec 2026 at 11:00 AM could not be approved. Reason: Instructor is already booked at that time.\",\"url\":\"\\/parent\\/appointments\\/14\",\"type\":\"appointment\"}', '2026-12-03 17:50:05', '2026-12-03 17:38:32', '2026-12-03 17:50:05');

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

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('tagekif499@diycharm.com', '$2y$12$lpWipFdDqYUX5WJ.pjiwa.k0bu3WYPUc8LAT11jAG2EWnZX0t8Gtm', '2026-12-18 17:42:37');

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
(4, 'New past present future long programme', 'Programme created for testing', '2026-11-01', '2027-11-01', 20, 'published', '2026-11-27 11:01:43', '2026-12-08 10:09:38');

-- --------------------------------------------------------

--
-- Table structure for table `programme_enrolments`
--

CREATE TABLE `programme_enrolments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `programme_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `requested_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programme_enrolments`
--

INSERT INTO `programme_enrolments` (`id`, `programme_id`, `student_id`, `requested_by_user_id`, `status`, `enrolled_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'confirmed', '2026-11-24 06:51:28', 'Enrol student one to programme.', '2026-11-24 06:51:28', '2026-11-24 06:52:31'),
(2, 2, 5, NULL, 'confirmed', '2026-11-24 12:43:24', 'Enrolling Student5 to programme without specified maximum capacity.', '2026-11-24 12:43:24', '2026-11-24 13:03:41'),
(3, 4, 5, NULL, 'confirmed', '2026-11-27 11:19:51', 'Enrolling to even mark attendance.', '2026-11-27 11:19:51', '2026-12-16 17:21:17'),
(4, 4, 6, NULL, 'cancelled', '2026-12-03 13:39:24', 'New child enrol request', '2026-12-03 13:39:24', '2026-12-08 09:14:40'),
(5, 3, 6, NULL, 'confirmed', '2026-12-03 14:00:59', 'Enrol Student6 by parent, also to test notifications.', '2026-12-03 13:56:33', '2026-12-03 14:01:24'),
(6, 4, 7, NULL, 'cancelled', '2026-12-08 10:10:22', 'Regression testing.', '2026-12-03 14:52:47', '2026-12-08 10:15:03'),
(7, 4, 4, NULL, 'cancelled', '2026-12-08 09:15:12', NULL, '2026-12-08 08:43:11', '2026-12-08 09:42:57'),
(8, 4, 8, NULL, 'confirmed', '2026-12-16 19:07:44', 'Enrolling child.', '2026-12-16 19:07:44', '2026-12-16 19:10:08'),
(9, 3, 5, NULL, 'completed', '2026-12-18 13:02:14', 'To test completed programmes.', '2026-12-18 13:02:14', '2026-12-18 13:03:11'),
(10, 3, 15, 4, 'confirmed', '2026-12-22 09:32:00', 'Testing regression', '2026-12-22 09:32:00', '2026-12-22 09:35:19');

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
(5, 4, 3, 4, '2026-11-27', '14:19:00', '14:20:00', NULL, 'scheduled', 'Center', '2026-11-27 11:19:02', '2026-11-27 11:19:02'),
(6, 4, 3, 4, '2026-12-07', '09:00:00', '13:00:00', NULL, 'scheduled', 'Room 1', '2026-12-03 10:42:49', '2026-12-03 10:42:49'),
(7, 3, 3, 4, '2026-12-05', '10:00:00', '11:00:00', NULL, 'scheduled', 'Corner', '2026-12-03 13:57:52', '2026-12-03 13:57:52'),
(8, 4, 3, 5, '2026-12-09', '11:00:00', '14:00:00', NULL, 'scheduled', NULL, '2026-12-08 08:41:34', '2026-12-08 08:41:34'),
(9, 4, 1, 5, '2026-12-17', '15:00:00', '17:00:00', NULL, 'scheduled', 'Main room', '2026-12-16 13:03:51', '2026-12-16 13:03:51'),
(10, 3, 1, 5, '2026-12-23', '09:00:00', '11:00:00', NULL, 'scheduled', NULL, '2026-12-22 09:31:28', '2026-12-22 09:31:28');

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
(4, 'student', 'Student portal access', '2026-11-17 09:20:09', '2026-12-09 11:36:18');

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
('lxdCQeoOfGHYZPHjApH6AymLAAYKQWogg1AVAUaO', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicmVnUlpjUEFBbElVU2pkeFQ4WjdFUFdjdjFzU0xUdXQ1NFNKdWZUaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXJlbnQvbm90aWZpY2F0aW9ucyI7czo1OiJyb3V0ZSI7czoyMDoicGFyZW50Lm5vdGlmaWNhdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIyNjM3ZjBmYjEyYmM1MmE3ZDg0NjFlYzdjZDBlZmE2NzVmODNlM2FmMDRjOGY3NjFiMTYwZmMxNzc2ZDAxMjY4Ijt9', 1797932157),
('zXe6fzz7O3JkVHnBAsZ3BU19JUHzeyq8qLdP0HY4', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiSGJUTlJiREpua3lWTURmR3RWSHlhcU9rMVNWSTRoWjdkNXN5cFRPRSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjUzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWFuYWdlci9wcm9ncmFtbWVzLzMvZW5yb2xtZW50cyI7czo1OiJyb3V0ZSI7czozNToibWFuYWdlci5wcm9ncmFtbWVzLmVucm9sbWVudHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJiMzM0NzNlMDkwNWQ1NDlhNWQxYzcwYWY2MjQ2OThjY2IxYjI0OTcyMmEzOWEzYjU1ZWNmMzI5ZDc3YTQ5NTU5Ijt9', 1797932119);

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
  `account_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `first_name`, `last_name`, `date_of_birth`, `gender`, `status`, `account_status`, `created_at`, `updated_at`) VALUES
(1, 14, 'Student1', 'One', '2007-01-01', 'male', 'active', 'active', '2026-11-24 04:46:17', '2026-12-15 07:13:48'),
(2, NULL, 'Student1', 'Two', '2010-02-02', 'male', 'active', 'pending', '2026-11-24 04:46:48', '2026-11-24 04:46:48'),
(3, 25, 'Student3', 'Three', '2005-05-17', 'female', 'active', 'active', '2026-11-24 10:30:01', '2026-12-21 14:14:01'),
(4, 12, 'Student4', 'Four', '2005-06-15', 'female', 'active', 'active', '2026-11-24 11:12:34', '2026-12-14 17:14:01'),
(5, 13, 'Student5', 'Five', '2006-07-12', 'male', 'active', 'active', '2026-11-24 11:27:02', '2026-12-14 18:18:26'),
(6, NULL, 'Student6', 'Six', '2020-06-09', 'male', 'active', 'suspended', '2026-12-03 13:38:26', '2026-12-21 11:38:36'),
(7, 24, 'Student7', 'Seven', '2021-07-07', 'female', 'active', 'active', '2026-12-03 14:52:06', '2026-12-21 13:44:35'),
(8, 16, 'Student8', 'Eight', '2018-06-06', 'male', 'active', 'active', '2026-12-15 08:49:20', '2026-12-16 11:36:05'),
(9, 15, 'Student9', 'Nine', '2004-05-03', 'male', 'active', 'active', '2026-12-15 10:08:27', '2026-12-18 12:29:08'),
(10, 17, 'AdultStudent10', 'Ten', '1998-01-28', NULL, 'active', 'active', '2026-12-17 06:44:11', '2026-12-17 07:30:23'),
(13, 20, 'AdultStudent11', 'ElevenEmail', '2000-02-02', NULL, 'active', 'active', '2026-12-17 09:34:32', '2026-12-17 09:36:00'),
(14, 23, 'AdultStudent12', 'Twelve', '2000-06-06', NULL, 'active', 'active', '2026-12-21 09:49:32', '2026-12-21 12:50:36'),
(15, 26, 'Student13', 'Thirteen', '2019-06-21', 'male', 'active', 'active', '2026-12-21 14:36:27', '2026-12-21 14:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `student_account_histories`
--

CREATE TABLE `student_account_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `performed_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `initiated_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `previous_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_account_histories`
--

INSERT INTO `student_account_histories` (`id`, `student_id`, `performed_by_user_id`, `initiated_by_user_id`, `action`, `previous_status`, `new_status`, `reason`, `created_at`, `updated_at`) VALUES
(1, 10, 1, NULL, 'suspended', 'active', 'suspended', 'Temporary suspension for testing', '2026-12-17 07:23:54', '2026-12-17 07:23:54'),
(2, 10, 1, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-17 07:28:38', '2026-12-17 07:28:38'),
(3, 10, 1, NULL, 'suspended', 'active', 'suspended', 'Temporary suspension for testing immediate suspension.', '2026-12-17 07:29:17', '2026-12-17 07:29:17'),
(4, 10, 1, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-17 07:30:23', '2026-12-17 07:30:23'),
(5, 9, 1, NULL, 'suspended', 'active', 'suspended', 'Testing', '2026-12-18 12:28:54', '2026-12-18 12:28:54'),
(6, 9, 1, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-18 12:29:08', '2026-12-18 12:29:08'),
(7, 14, NULL, NULL, 'activated', 'pending', 'active', 'Adult student activated account through email verification.', '2026-12-21 09:54:28', '2026-12-21 09:54:28'),
(8, 14, 1, NULL, 'suspended', 'active', 'suspended', 'Testing.', '2026-12-21 10:04:41', '2026-12-21 10:04:41'),
(9, 14, 1, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 10:05:43', '2026-12-21 10:05:43'),
(10, 6, 1, NULL, 'suspended', 'pending', 'suspended', 'Student-account consent withdrawn.', '2026-12-21 11:38:36', '2026-12-21 11:38:36'),
(11, 7, 4, NULL, 'suspended', 'pending', 'suspended', 'Student-account consent withdrawn.', '2026-12-21 11:47:17', '2026-12-21 11:47:17'),
(12, 14, 23, NULL, 'suspended', 'active', 'suspended', 'Student-account consent withdrawn.', '2026-12-21 11:53:34', '2026-12-21 11:53:34'),
(13, 14, NULL, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 12:02:20', '2026-12-21 12:02:20'),
(14, 14, 7, NULL, 'suspended', 'active', 'suspended', 'Testing manager audit logging for reactivation.', '2026-12-21 12:17:44', '2026-12-21 12:17:44'),
(15, 14, NULL, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 12:18:12', '2026-12-21 12:18:12'),
(16, 14, 7, NULL, 'suspended', 'active', 'suspended', 'Testing manager ID in reactivation audit history.', '2026-12-21 12:26:17', '2026-12-21 12:26:17'),
(17, 14, NULL, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 12:27:08', '2026-12-21 12:27:08'),
(18, 14, 7, NULL, 'test', 'active', 'active', 'Testing direct audit creation.', '2026-12-21 12:29:10', '2026-12-21 12:29:10'),
(19, 14, 7, NULL, 'suspended', 'active', 'suspended', 'Final test of manager audit recording.', '2026-12-21 12:32:57', '2026-12-21 12:32:57'),
(20, 14, 7, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 12:34:43', '2026-12-21 12:34:43'),
(21, 14, 7, NULL, 'suspended', 'active', 'suspended', 'Testing rejection of student self-reactivation.', '2026-12-21 12:37:46', '2026-12-21 12:37:46'),
(22, 14, 7, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 12:40:18', '2026-12-21 12:40:18'),
(23, 14, 7, NULL, 'suspended', 'active', 'suspended', 'Testing manager authorization for student account suspension.', '2026-12-21 12:42:46', '2026-12-21 12:42:46'),
(24, 14, 7, NULL, 'reactivated', 'suspended', 'active', 'Student account reactivated by manager.', '2026-12-21 12:50:37', '2026-12-21 12:50:37'),
(25, 7, NULL, NULL, 'activated', 'pending', 'active', 'Student account activated through password setup.', '2026-12-21 13:44:35', '2026-12-21 13:44:35'),
(26, 3, NULL, NULL, 'activated', 'pending', 'active', 'Student account activated through password setup.', '2026-12-21 14:14:01', '2026-12-21 14:14:01'),
(27, 15, 4, 4, 'account_created', NULL, 'pending', 'Student login account created by parent.', '2026-12-21 14:41:22', '2026-12-21 14:41:22'),
(28, 15, 4, 4, 'activated', 'pending', 'active', 'Student account activated through password setup.', '2026-12-21 14:43:24', '2026-12-21 14:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `student_consents`
--

CREATE TABLE `student_consents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `guardian_id` bigint(20) UNSIGNED DEFAULT NULL,
  `consented_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `consented_by_type` varchar(20) DEFAULT NULL,
  `recorded_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `consent_type` varchar(80) NOT NULL,
  `status` varchar(20) NOT NULL,
  `consent_version` varchar(30) NOT NULL,
  `decided_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `withdrawn_at` timestamp NULL DEFAULT NULL,
  `withdrawn_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `withdrawal_method` varchar(30) DEFAULT NULL,
  `withdrawal_evidence_reference` varchar(255) DEFAULT NULL,
  `withdrawal_notes` text DEFAULT NULL,
  `method` varchar(30) NOT NULL,
  `evidence_reference` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_consents`
--

INSERT INTO `student_consents` (`id`, `student_id`, `guardian_id`, `consented_by_user_id`, `consented_by_type`, `recorded_by_user_id`, `consent_type`, `status`, `consent_version`, `decided_at`, `withdrawn_at`, `withdrawn_by_user_id`, `withdrawal_method`, `withdrawal_evidence_reference`, `withdrawal_notes`, `method`, `evidence_reference`, `notes`, `created_at`, `updated_at`) VALUES
(23, 1, NULL, NULL, 'student', 1, 'photo_video', 'declined', '1.0', '2026-12-09 19:55:05', NULL, NULL, NULL, NULL, NULL, 'in_person', 'TEST', 'TEST', '2026-12-09 19:55:05', '2026-12-09 19:55:05'),
(24, 6, 5, 4, 'guardian', 1, 'student_account', 'granted', '1.0', '2026-12-21 11:38:36', '2026-12-21 11:38:36', 1, 'in_person', NULL, 'Security test: manager-recorded consent withdrawal.', 'in_person', 'TEST', 'TEST', '2026-12-09 20:02:15', '2026-12-21 11:38:36'),
(28, 4, NULL, NULL, 'student', 1, 'student_account', 'granted', '1.0', '2026-12-14 17:09:45', NULL, NULL, NULL, NULL, NULL, 'in_person', NULL, 'Student personally agreed to creation of a student login account and access to the student portal.', '2026-12-14 17:09:45', '2026-12-14 17:09:45'),
(29, 5, NULL, NULL, 'student', 1, 'student_account', 'granted', '1.0', '2026-12-14 18:14:52', NULL, NULL, NULL, NULL, NULL, 'in_person', NULL, 'Student granted consent for account.', '2026-12-14 18:14:52', '2026-12-14 18:14:52'),
(30, 1, NULL, NULL, 'student', 1, 'student_account', 'granted', '1.0', '2026-12-15 07:09:25', NULL, NULL, NULL, NULL, NULL, 'in_person', NULL, 'Consent given, test.', '2026-12-15 07:09:25', '2026-12-15 07:09:25'),
(31, 8, 5, 4, 'guardian', 1, 'student_account', 'granted', '1.0', '2026-12-15 10:03:52', NULL, NULL, NULL, NULL, NULL, 'in_person', 'Form', 'Consent granted, test.', '2026-12-15 10:03:52', '2026-12-15 10:03:52'),
(32, 9, NULL, NULL, 'student', 1, 'student_account', 'granted', '1.0', '2026-12-15 12:35:06', '2026-12-15 12:35:06', 1, 'in_person', 'Student 9 consent withdrawal test', 'Temporary test of student account consent withdrawal and suspension', 'in_person', 'Word of mouth.', 'Consent given for student account, test.', '2026-12-15 10:09:20', '2026-12-15 12:35:06'),
(33, 9, NULL, NULL, 'student', 1, 'student_account', 'granted', '1.0', '2026-12-16 10:53:42', NULL, NULL, NULL, NULL, NULL, 'in_person', NULL, 'Reactivate.', '2026-12-16 10:53:42', '2026-12-16 10:53:42'),
(34, 10, NULL, 17, 'student', NULL, 'student_account', 'granted', '1.0', '2026-12-17 06:44:12', NULL, NULL, NULL, NULL, NULL, 'student_portal', NULL, 'Adult student self-registration. 18+ declaration accepted.', '2026-12-17 06:44:12', '2026-12-17 06:44:12'),
(37, 13, NULL, 20, 'student', NULL, 'student_account', 'granted', '1.0', '2026-12-17 09:34:33', NULL, NULL, NULL, NULL, NULL, 'student_portal', NULL, 'Adult student self-registration. 18+ declaration accepted.', '2026-12-17 09:34:33', '2026-12-17 09:34:33'),
(38, 14, NULL, 23, 'student', NULL, 'student_account', 'granted', '1.0', '2026-12-21 11:53:34', '2026-12-21 11:53:34', 23, 'student_portal', NULL, 'Security test: adult student withdraws own consent.', 'student_portal', NULL, 'Adult student self-registration. 18+ declaration accepted.', '2026-12-21 09:49:33', '2026-12-21 11:53:34'),
(39, 7, 5, 4, 'guardian', NULL, 'student_account', 'granted', '1.0', '2026-12-21 11:47:17', '2026-12-21 11:47:17', 4, 'parent_portal', NULL, 'Security test: parent withdraws own consent.', 'parent_portal', 'TEST-PARENT-PORTAL', 'Security test: parent-portal consent.', '2026-12-21 11:45:53', '2026-12-21 11:47:17'),
(40, 7, 5, 4, 'guardian', NULL, 'student_account', 'granted', '1.0', '2026-12-21 11:49:57', NULL, NULL, NULL, NULL, NULL, 'parent_portal', 'TEST-UNAUTHORIZED-WITHDRAWAL', 'Security test: unauthorized parent withdrawal.', '2026-12-21 11:49:57', '2026-12-21 11:49:57'),
(41, 14, NULL, 23, 'student', NULL, 'student_account', 'granted', '1.0', '2026-12-21 12:00:54', NULL, NULL, NULL, NULL, NULL, 'student_portal', NULL, 'Adult student renewed student-account consent.', '2026-12-21 12:00:54', '2026-12-21 12:00:54'),
(42, 3, NULL, NULL, 'student', 1, 'student_account', 'granted', '1.0', '2026-12-21 14:09:45', NULL, NULL, NULL, NULL, NULL, 'in_person', NULL, NULL, '2026-12-21 14:09:45', '2026-12-21 14:09:45'),
(43, 15, 5, 4, 'guardian', NULL, 'student_account', 'granted', '1.0', '2026-12-21 14:39:54', NULL, NULL, NULL, NULL, NULL, 'parent_portal', NULL, NULL, '2026-12-21 14:39:54', '2026-12-21 14:39:54');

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
(4, 5, 5, 'mother', 1, '2026-11-24 11:27:02', '2026-11-24 11:27:02'),
(5, 6, 5, 'guardian', 1, '2026-12-03 13:38:26', '2026-12-03 13:38:26'),
(6, 7, 5, 'guardian', 1, '2026-12-03 14:52:06', '2026-12-03 14:52:06'),
(7, 8, 5, 'guardian', 1, '2026-12-15 08:49:20', '2026-12-15 08:49:20'),
(8, 9, 5, 'guardian', 1, '2026-12-15 10:08:27', '2026-12-15 10:08:27'),
(9, 15, 5, 'guardian', 1, '2026-12-21 14:36:27', '2026-12-21 14:36:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `email_verification_required` tinyint(1) NOT NULL DEFAULT 0,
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

INSERT INTO `users` (`id`, `role_id`, `name`, `username`, `email`, `email_verified_at`, `email_verification_required`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'System Manager', NULL, 'manager@example.com', NULL, 0, '$2y$12$jiWUYz/wr02kfJxD/JqCSeByKOtm8XsZpqUf5nq9OsidwytXOpqlO', NULL, NULL, NULL, NULL, '2026-11-17 09:51:54', '2026-11-17 09:51:54'),
(2, 3, 'ParentOne1to8', NULL, 'parentone1to8@gmail.com', NULL, 0, '$2y$12$SMSs7d1jIglkjqPVydMWR.OzJyQklZ2fQa6qT9IgM4orV5OCkIlha', NULL, NULL, NULL, NULL, '2026-11-17 09:55:27', '2026-11-17 09:55:27'),
(3, 3, 'Parent3 Three', NULL, 'parent3@email.com', NULL, 0, '$2y$12$I00AGea0CDvKntqtpm2XkefFXztck8NAGEdYow8myLL5AtWifeQZi', NULL, NULL, NULL, NULL, '2026-11-24 10:59:23', '2026-11-24 10:59:23'),
(4, 3, 'Parent4 FouR', NULL, 'parent4@email.com', NULL, 0, '$2y$12$Za1uGyt/YX5/KvqnFInmxOeD4LedUiE5Z/4.DOiki4Ul1Xt3qeBJO', NULL, NULL, NULL, 'fVMYCswW6Ct83Eswjf1wNDminU2gMGJHPOyxIF1ZF5TLrTYOoDy4w6pT9jLm', '2026-11-24 11:11:25', '2026-12-09 18:47:57'),
(5, 2, 'Instructor2 TWo', NULL, 'instructor2new@email.com', NULL, 0, '$2y$12$ZvzMa1Sdyd6k.aJNx.ZQu.gLmQ76o37LDB8HoZfo7l2baks4QVMWG', NULL, NULL, NULL, '7PmP5z2qQAi7mAUDwlyXsknNgdAQs6OOyFBuDeALe7vFM0AVjwyenmLtnxXM', '2026-11-27 06:54:13', '2026-12-18 16:50:25'),
(6, 2, 'Instructor1 One', NULL, 'instructor1@email.com', NULL, 0, '$2y$12$dXAJtBZaxyoMb35ck5QcT.BX7ptUoelnf6l8/K8lnxGj89yBHWOEG', NULL, NULL, NULL, NULL, '2026-11-27 06:54:37', '2026-11-27 06:54:37'),
(7, 1, 'Manager 2', NULL, 'manager2@email.com', NULL, 0, '$2y$12$MuGWDykG0L57c902f0Ff4eGsXe15iBYJml4pTDdnB5cCU17mB5QDa', NULL, NULL, NULL, NULL, '2026-12-08 06:32:05', '2026-12-08 06:32:05'),
(8, 2, 'Instructor3 Three', NULL, 'instructor3@email.com', NULL, 0, '$2y$12$BPSNSFBbWYjLDDvDdl9tA.qmV5lzuNKYunjyv.P0ipfFiGJpkSyHe', NULL, NULL, NULL, '33GAK1JorvffJtabsf2me74EXC96n0QfmXy2Yyn6pQCOF36oXD7B02ywviuX', '2026-12-08 07:26:45', '2026-12-08 07:29:10'),
(12, 4, 'Student4 Four', 'JMS-00004', NULL, NULL, 0, '$2y$12$ZMumirOpdA.SLlIF7BtCjOQBj3r3T62dnqQv17AYopQ25aygYrMki', NULL, NULL, NULL, NULL, '2026-12-14 17:12:11', '2026-12-14 17:14:01'),
(13, 4, 'Student5 Five', 'JMS-00005', 'student5@email.com', NULL, 0, '$2y$12$iqJaA2O.AjyWY92d0vU.7.pcZiJ9mQB0IWSex4uHGdZYPKHKqupJu', NULL, NULL, NULL, NULL, '2026-12-14 18:17:38', '2026-12-14 19:39:01'),
(14, 4, 'Student1 One', 'JMS-00001', 'student1@email.com', NULL, 0, '$2y$12$ReCfe4.AIrvezJ8cJ/W9XuB8HNziCZai5OFKybbGJ2SXE1U8OuAka', NULL, NULL, NULL, NULL, '2026-12-15 07:09:55', '2026-12-15 07:13:48'),
(15, 4, 'Student9 Nine', 'JMS-00009', 'student9@email.com', '2026-12-15 11:38:24', 0, '$2y$12$vlSdwzoI9br.TlYF6a9T8.cWuK0Esfn1D.vRd9GPil8C6zQgn9bnG', NULL, NULL, NULL, NULL, '2026-12-15 10:11:55', '2026-12-15 11:38:24'),
(16, 4, 'Student8 Eight', 'JMS-00008', NULL, NULL, 0, '$2y$12$a7irHVnEE8W8NeNKmVtMjujIJEtLJaWGOzNOA5EiiVVoSYeEtPAZG', NULL, NULL, NULL, NULL, '2026-12-16 11:21:10', '2026-12-16 11:36:05'),
(17, 4, 'AdultStudent10 Ten', 'JMS-00010', 'adultstudent10@email.com', '2026-12-17 06:47:28', 0, '$2y$12$2eEgZnnMZqYRJhHthshJ6uD1tUI1.MbWWXHO2qOhOqJ43595dqB3u', NULL, NULL, NULL, NULL, '2026-12-17 06:44:12', '2026-12-17 06:47:28'),
(20, 4, 'AdultStudent11 ElevenEmail', 'JMS-00013', 'gilev93589@gogoanim.com', '2026-12-17 09:36:00', 0, '$2y$12$GLJxDl4KLbv6XG.d54gpRu8qMZRmLKxkXQS04SAVxL4S2ELfUhW32', NULL, NULL, NULL, 'UFC9WIHQ5XB4ECWswbAIzQsABQpTxh07Xox4q4p2IHch8GLaeStq5kuJGapE', '2026-12-17 09:34:33', '2026-12-17 09:46:05'),
(21, 3, 'Parent5 Five', NULL, 'peyace7393@5ivedom.com', NULL, 0, '$2y$12$uDtgGAJ7KmnBjsYM3O1IKeUMKVWZncOm9mVk0Ypm4ZowuE9ejyGsW', NULL, NULL, NULL, NULL, '2026-12-18 12:08:06', '2026-12-18 12:08:06'),
(22, 2, 'Instructor4Test Four', NULL, 'tagekif499@diycharm.com', '2026-12-18 17:54:33', 0, '$2y$12$9BercaKLO.ul2ESNM9xKOOb.z/jEIbsStdJe7RSkOfheyyb9xtdbK', NULL, NULL, NULL, 'j3uwJSpxQzpGoNwl5OEkuWnYJjNtwSk2A73klQ17ITUx1SBdwGffaydYC6Ms', '2026-12-18 17:20:43', '2026-12-18 17:54:33'),
(23, 4, 'AdultStudent12 Twelve', 'JMS-00014', 'xadonay989@diycharm.com', '2026-12-21 09:54:28', 0, '$2y$12$w7hc55/Zuk6sXju1.oHSyOwXjXGfpVtQSzRmM8.U3yNTcBFTsylu.', NULL, NULL, NULL, NULL, '2026-12-21 09:49:32', '2026-12-21 09:54:28'),
(24, 4, 'Student7 Seven', 'JMS-00007', NULL, NULL, 0, '$2y$12$OGHzlZrY0qi0rZ/k7H0/UOJGs788mypMGvz6gSnjTTXnJCScNcDyq', NULL, NULL, NULL, NULL, '2026-12-21 13:31:56', '2026-12-21 13:44:35'),
(25, 4, 'Student3 Three', 'JMS-00003', NULL, NULL, 0, '$2y$12$FJgTvpINLHtLQTvqsxX9/eTcJqI5Z1PhvB5CWQZjiQj4vIECvZ0KC', NULL, NULL, NULL, NULL, '2026-12-21 14:12:45', '2026-12-21 14:14:00'),
(26, 4, 'Student13 Thirteen', 'JMS-00015', NULL, NULL, 0, '$2y$12$RAxR.r8eIp1e1D85BnQ5QenGBa7W1Lhl/j6IqiYQlRWZqVrckWW8a', NULL, NULL, NULL, NULL, '2026-12-21 14:41:22', '2026-12-21 14:43:23');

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
-- Indexes for table `instructor_account_histories`
--
ALTER TABLE `instructor_account_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `iach_instructor_created_idx` (`instructor_id`,`created_at`),
  ADD KEY `iach_performer_created_idx` (`performed_by_user_id`,`created_at`);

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
  ADD KEY `programme_enrolments_student_id_foreign` (`student_id`),
  ADD KEY `programme_enrolments_requester_idx` (`requested_by_user_id`);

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
-- Indexes for table `student_account_histories`
--
ALTER TABLE `student_account_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_account_histories_student_id_created_at_index` (`student_id`,`created_at`),
  ADD KEY `student_account_histories_performed_by_user_id_created_at_index` (`performed_by_user_id`,`created_at`),
  ADD KEY `sah_initiator_created_idx` (`initiated_by_user_id`,`created_at`);

--
-- Indexes for table `student_consents`
--
ALTER TABLE `student_consents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_consents_consented_by_user_id_foreign` (`consented_by_user_id`),
  ADD KEY `student_consents_recorded_by_user_id_foreign` (`recorded_by_user_id`),
  ADD KEY `student_consents_student_id_consent_type_index` (`student_id`,`consent_type`),
  ADD KEY `student_consents_guardian_id_consent_type_index` (`guardian_id`,`consent_type`),
  ADD KEY `student_consents_withdrawn_by_user_id_foreign` (`withdrawn_by_user_id`);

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
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `appointment_histories`
--
ALTER TABLE `appointment_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `appointment_instructor`
--
ALTER TABLE `appointment_instructor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `appointment_student`
--
ALTER TABLE `appointment_student`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `instructor_account_histories`
--
ALTER TABLE `instructor_account_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `instructor_availabilities`
--
ALTER TABLE `instructor_availabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `instructor_instrument`
--
ALTER TABLE `instructor_instrument`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `programme_sessions`
--
ALTER TABLE `programme_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `student_account_histories`
--
ALTER TABLE `student_account_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `student_consents`
--
ALTER TABLE `student_consents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `student_guardian`
--
ALTER TABLE `student_guardian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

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
-- Constraints for table `instructor_account_histories`
--
ALTER TABLE `instructor_account_histories`
  ADD CONSTRAINT `instructor_account_histories_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `instructor_account_histories_performed_by_user_id_foreign` FOREIGN KEY (`performed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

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
  ADD CONSTRAINT `programme_enrolments_requested_by_user_id_foreign` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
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
-- Constraints for table `student_account_histories`
--
ALTER TABLE `student_account_histories`
  ADD CONSTRAINT `student_account_histories_initiated_by_user_id_foreign` FOREIGN KEY (`initiated_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_account_histories_performed_by_user_id_foreign` FOREIGN KEY (`performed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_account_histories_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_consents`
--
ALTER TABLE `student_consents`
  ADD CONSTRAINT `student_consents_consented_by_user_id_foreign` FOREIGN KEY (`consented_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_consents_guardian_id_foreign` FOREIGN KEY (`guardian_id`) REFERENCES `guardians` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_consents_recorded_by_user_id_foreign` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_consents_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_consents_withdrawn_by_user_id_foreign` FOREIGN KEY (`withdrawn_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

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
