-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2025 at 10:56 AM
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
-- Database: `attendance-db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `Id` int(10) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(250) NOT NULL,
  `lastLogin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`Id`, `firstName`, `lastName`, `email`, `password`, `lastLogin`) VALUES
(1, 'Admin', 'System', 'admin@gmail.com', '$2y$10$FIBqWvTOXRMoQOAB2FBz3uUbaCwRYTM1zQreFI6i/7v6Qi8y9R1i6', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblattendance`
--

CREATE TABLE `tblattendance` (
  `attendanceID` int(50) NOT NULL,
  `studentRegistrationNumber` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `attendanceStatus` varchar(100) NOT NULL,
  `dateMarked` date NOT NULL,
  `unit` varchar(100) NOT NULL,
  `scheduleId` int(10) DEFAULT NULL,
  `markedBy` int(10) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblattendance`
--

INSERT INTO `tblattendance` (`attendanceID`, `studentRegistrationNumber`, `course`, `attendanceStatus`, `dateMarked`, `unit`, `scheduleId`, `markedBy`, `timestamp`) VALUES
(1, 'BCT/2021/001', 'BCT', 'Present', '2024-11-26', 'BCT 2411', NULL, 15, '2025-06-16 05:03:31'),
(2, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 04:07:04'),
(3, 's221021303', 'BCT', 'present', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 04:07:04'),
(4, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 04:56:46'),
(5, 's221021303', 'BCT', 'present', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 04:56:46'),
(6, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 18:13:42'),
(7, 's221021303', 'BCT', 'present', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 18:13:42'),
(8, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 18:21:19'),
(9, 's221021303', 'BCT', 'present', '2025-06-19', 'BCT 2411', NULL, NULL, '2025-06-19 18:21:19'),
(10, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 03:43:04'),
(11, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 03:43:04'),
(12, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 03:46:39'),
(13, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 03:46:39'),
(14, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 03:48:44'),
(15, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 03:48:44'),
(16, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 04:19:15'),
(17, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 04:19:15'),
(18, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:05'),
(19, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:05'),
(20, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:07'),
(21, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:07'),
(22, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:08'),
(23, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:08'),
(24, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:08'),
(25, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:08'),
(26, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(27, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(28, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(29, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(30, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(31, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(32, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(33, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(34, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(35, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(36, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(37, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:09'),
(38, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:14'),
(39, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:14'),
(40, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:14'),
(41, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:14'),
(42, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:21'),
(43, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:21'),
(44, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:21'),
(45, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:09:21'),
(46, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:10:15'),
(47, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:10:15'),
(48, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:13:59'),
(49, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:13:59'),
(50, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:38'),
(51, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:38'),
(52, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:42'),
(53, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:42'),
(54, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(55, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(56, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(57, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(58, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(59, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(60, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(61, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:20:43'),
(62, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:21:07'),
(63, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:21:07'),
(64, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:21:19'),
(65, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:21:19'),
(66, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:54:19'),
(67, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 09:54:19'),
(68, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:02:33'),
(69, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:02:33'),
(70, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:07:26'),
(71, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:07:26'),
(72, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:12:56'),
(73, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:12:56'),
(74, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:13:39'),
(75, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 10:13:39'),
(76, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:03:59'),
(77, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:03:59'),
(78, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:08:49'),
(79, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:08:49'),
(80, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:25:48'),
(81, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:25:48'),
(82, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:40:20'),
(83, 's221021303', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:40:20'),
(84, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:41:01'),
(85, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:41:01'),
(86, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:45:01'),
(87, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:45:01'),
(88, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:49:48'),
(89, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:49:48'),
(90, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:54:03'),
(91, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 13:54:03'),
(92, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 14:20:53'),
(93, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 14:20:53'),
(94, 'BCT/2021/001', 'BCT', 'Absent', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 15:06:31'),
(95, 's221021303', 'BCT', 'present', '2025-06-20', 'BCT 2411', NULL, NULL, '2025-06-20 15:06:31');

-- --------------------------------------------------------

--
-- Table structure for table `tblcourse`
--

CREATE TABLE `tblcourse` (
  `Id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `facultyID` int(50) NOT NULL,
  `dateCreated` date NOT NULL,
  `courseCode` varchar(50) NOT NULL,
  `durationYears` int(2) DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcourse`--
--

INSERT INTO `tblcourse` (`Id`, `name`, `facultyID`, `dateCreated`, `courseCode`, `durationYears`) VALUES
(10, 'Computer Technology', 8, '2024-04-07', 'BCT', 3),
(11, 'komputer', 9, '2025-06-17', '66778899', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tblcourseregistration`
--

CREATE TABLE `tblcourseregistration` (
  `id` int(11) NOT NULL,
  `session_name` varchar(50) NOT NULL,
  `program_id` varchar(100) NOT NULL,
  `course_code` varchar(100) NOT NULL,
  `course_name` varchar(200) NOT NULL,
  `lecture_title` varchar(200) NOT NULL,
  `lecture_venue` varchar(200) NOT NULL,
  `lecture_date` date NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcourseregistration`
--

INSERT INTO `tblcourseregistration` (`id`, `session_name`, `program_id`, `course_code`, `course_name`, `lecture_title`, `lecture_venue`, `lecture_date`, `date_created`) VALUES
(1, '2021/2022', 'UR6523002', 'NMJ32004', 'Algorithm And Data Structure', 'Table Structure Chapter 4', 'Dewan Kuliah 4', '2025-06-19', '2025-06-18 16:13:26'),
(2, '2021/2022', 'UR6523002', 'NMJ32004', 'Algorithm And Data Structure', 'Table Structure Chapter 4', 'Dewan Kuliah 4', '2025-06-19', '2025-06-18 16:13:50'),
(3, '2025/2026 Sem 1', 'UR6523002', 'BCT', 'Computer Technology', 'Table Structure Chapter 4', 'b34', '2025-06-19', '2025-06-19 03:40:02'),
(4, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', 'b34', '2025-06-20', '2025-06-19 16:25:55'),
(5, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', 'b34', '2025-06-20', '2025-06-19 16:28:11'),
(6, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', 'b34', '2025-06-20', '2025-06-19 16:31:13'),
(7, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', 'b34', '2025-06-20', '2025-06-19 16:56:45'),
(8, '2025/2026 Sem 2', 'UR6523002', '66778899', 'Computer Technology', 'dsfsfdfdsff', 'b34', '2025-06-20', '2025-06-19 17:03:24'),
(9, '2025/2026 Sem 2', 'UR6523002', 'BCT', 'Computer Technology', 'dsfsfdfdsffdsa', 'b34', '2025-06-20', '2025-06-20 15:30:19');

-- --------------------------------------------------------

--
-- Table structure for table `tblfaculty`
--

CREATE TABLE `tblfaculty` (
  `Id` int(10) NOT NULL,
  `facultyName` varchar(255) NOT NULL,
  `facultyCode` varchar(50) NOT NULL,
  `dateRegistered` date NOT NULL,
  `deanName` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblfaculty`
--

INSERT INTO `tblfaculty` (`Id`, `facultyName`, `facultyCode`, `dateRegistered`, `deanName`) VALUES
(8, 'Computing and Information Technology', 'CIT', '2024-04-07', NULL),
(9, 'Fkten', '3002', '2025-06-16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbllecture`
--

CREATE TABLE `tbllecture` (
  `Id` int(10) NOT NULL,
  `lecturerId` varchar(20) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phoneNo` varchar(50) NOT NULL,
  `facultyCode` varchar(50) NOT NULL,
  `dateCreated` varchar(50) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbllecture`
--

INSERT INTO `tbllecture` (`Id`, `lecturerId`, `firstName`, `lastName`, `email`, `password`, `phoneNo`, `facultyCode`, `dateCreated`, `isActive`) VALUES
(15, '', 'mark', 'lila', 'mark@gmail.com', '$2y$10$/st06w2mh/4adxGE9yCxROHkqHp6SzRARGhfCIg95zC3cxqbmkpaW', '07123456789', 'CIT', '2024-04-07', 1),
(16, '', 'kamal', 'musiala', 'jamal@gmail.com', '$2y$10$tsVzInZP/h4p/2htD58TP.0lqMSRjgdc7Wj.l5f.wBQrLgBe0ibE.', '11122345689', '3002', '2025-06-17', 1),
(17, '', 'muhammad', 'VL', 'muhd12@gmail.com', '$2y$10$V4.RKqChbD7x2KYae6VCZemuiOXv0FvdJYhB3nrDUiKc0cEhZNzBq', '01162472913', 'CIT', '2025-06-22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblschedule`
--

CREATE TABLE `tblschedule` (
  `Id` int(10) NOT NULL,
  `unitCode` varchar(50) NOT NULL,
  `venueId` int(10) NOT NULL,
  `dayOfWeek` varchar(10) NOT NULL,
  `startTime` time NOT NULL,
  `endTime` time NOT NULL,
  `lecturerId` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblschedule`
--

INSERT INTO `tblschedule` (`Id`, `unitCode`, `venueId`, `dayOfWeek`, `startTime`, `endTime`, `lecturerId`) VALUES
(23, 'BCT 2411', 15, 'Monday', '10:17:00', '12:17:00', 16),
(24, 'BCT 2411', 15, 'Sunday', '09:35:00', '11:35:00', 15),
(25, 'tr5611', 15, 'Friday', '08:45:00', '10:45:00', 16),
(26, 'tr5611', 15, 'Thursday', '13:54:00', '16:54:00', 16);

-- --------------------------------------------------------

--
-- Table structure for table `tblstudents`
--

CREATE TABLE `tblstudents` (
  `Id` int(10) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `registrationNumber` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phoneNo` varchar(50) NOT NULL,
  `faculty` varchar(10) NOT NULL,
  `courseCode` varchar(20) NOT NULL,
  `studentImage` varchar(300) NOT NULL,
  `dateRegistered` varchar(50) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblstudents`
--

INSERT INTO `tblstudents` (`Id`, `firstName`, `lastName`, `registrationNumber`, `email`, `password`, `phoneNo`, `faculty`, `courseCode`, `studentImage`, `dateRegistered`, `isActive`) VALUES
(1, 'John', 'Doe', 'BCT/2021/001', 'john.doe@school.edu', '', '', 'CIT', 'BCT', 'student1.jpg', '2024-01-15', 1),
(2, 'muhammad', 'VL', 's221021303', 'muhammadvl28@gmail.com', '', '', 'CIT', 'BCT', '[\"s221021303_image1.png\",\"s221021303_image2.png\",\"s221021303_image3.png\",\"s221021303_image4.png\",\"s221021303_image5.png\"]', '2025-06-19', 1),
(3, 'muhammad', 'VL', 's221021304', 'muhammadvl29@gmail.com', '', '', 'CIT', 'BCT', '[\"s221021304_image1.png\",\"s221021304_image2.png\",\"s221021304_image3.png\",\"s221021304_image4.png\",\"s221021304_image5.png\"]', '2025-06-20', 1),
(4, 'muhammad', 'VL', '221021313', 'dasddas@gamil.com', '$2y$10$ArNDZb.GhVV6kMH0MsOB5.zR2DID3.RONO5GCSiwkCB', '01162472913', 'CIT', 'BCT', '221021313/image1.png', '', 1),
(5, 'muhammad', 'VL', 's221021313', 'ali@gmail.com', '$2y$10$Lm4wogBDmZDBdRahVbLuDuY3mvT7AI47OTvKLMvORs9', '01162472913', 'CIT', 'BCT', 's221021313/image1.png', '', 1),
(6, 'aiman', 'kamarul', 's221022249', 'aiman@gmail.com', '$2y$10$s7zjLUrGV3KxUuzfkEN7g.VPyr5reHELe4q9pspMZxG', '0176956013', 'CIT', 'BCT', 's221022249/image1.png', '', 1),
(7, 'kamil', 'mazlan', 's2210213200', 'kamil@gmail.com', '$2y$10$IH9G2gwburPMTlG3c7jit.ngmFog2aP3MC9n3Zez4Rr', '01162472913', 'CIT', 'BCT', 's2210213200/image1.png', '', 1),
(8, 'muhammad', 'VL', 's221021308', 'muhammad12@gmail.com', '', '', 'CIT', 'BCT', '[\"s221021308_image1.png\",\"s221021308_image2.png\",\"s221021308_image3.png\",\"s221021308_image4.png\",\"s221021308_image5.png\"]', '2025-06-22', 1),
(14, 'muhammad', 'VL', 's221021309', 'muhd@gmail.com', '$2y$10$.baImS32FMG0lsnz5XjSeOdd1GujfrdVUrZG8llnQse', '', 'CIT', 'BCT', '[\"s221021309_image1.png\",\"s221021309_image2.png\",\"s221021309_image3.png\",\"s221021309_image4.png\",\"s221021309_image5.png\"]', '2025-06-22', 1),
(15, 'muhammad', 'VL', 's221021310', 'muhd28@gmail.com', '$2y$10$rh7jPesUSivJfnzycIeZWunH3cBGfSP1RG2ibCzdeZs', '', 'CIT', 'BCT', '[\"s221021310_image1.png\",\"s221021310_image2.png\",\"s221021310_image3.png\",\"s221021310_image4.png\",\"s221021310_image5.png\"]', '2025-06-22', 1),
(16, 'muhammad', 'VL', 's221021305', 'muhd13@gmail.com', '$2y$10$Sm/TYJze.jn0bsxX2NbVJewH4GauFIORo8eKDA/SfsP', '', 'CIT', 'BCT', '[\"s221021305_image1.png\",\"s221021305_image2.png\",\"s221021305_image3.png\",\"s221021305_image4.png\",\"s221021305_image5.png\"]', '2025-06-22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblunit`
--

CREATE TABLE `tblunit` (
  `Id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `unitCode` varchar(50) NOT NULL,
  `courseID` int(10) NOT NULL,
  `lecturerID` int(10) DEFAULT NULL,
  `semester` int(1) DEFAULT NULL,
  `dateCreated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblunit`
--

INSERT INTO `tblunit` (`Id`, `name`, `unitCode`, `courseID`, `lecturerID`, `semester`, `dateCreated`) VALUES
(3, 'Project Implementation', 'BCT 2411', 10, 15, NULL, '2024-04-07'),
(4, 'komputer', 'tr5611', 11, NULL, NULL, '2025-06-17');

-- --------------------------------------------------------

--
-- Table structure for table `tblvenue`
--

CREATE TABLE `tblvenue` (
  `Id` int(10) NOT NULL,
  `className` varchar(50) NOT NULL,
  `facultyCode` varchar(50) NOT NULL,
  `currentStatus` varchar(50) NOT NULL DEFAULT 'available',
  `capacity` int(10) NOT NULL,
  `classification` varchar(50) NOT NULL,
  `dateCreated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblvenue`
--

INSERT INTO `tblvenue` (`Id`, `className`, `facultyCode`, `currentStatus`, `capacity`, `classification`, `dateCreated`) VALUES
(15, 'b34', 'CIT', 'available', 45, 'laboratory', '2024-11-26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `emailAddress` (`email`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD PRIMARY KEY (`attendanceID`),
  ADD KEY `studentRegistrationNumber` (`studentRegistrationNumber`),
  ADD KEY `course` (`course`),
  ADD KEY `unit` (`unit`),
  ADD KEY `scheduleId` (`scheduleId`),
  ADD KEY `markedBy` (`markedBy`);

--
-- Indexes for table `tblcourse`
--
ALTER TABLE `tblcourse`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `courseCode` (`courseCode`),
  ADD KEY `facultyID` (`facultyID`);

--
-- Indexes for table `tblcourseregistration`
--
ALTER TABLE `tblcourseregistration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblfaculty`
--
ALTER TABLE `tblfaculty`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `facultyCode` (`facultyCode`);

--
-- Indexes for table `tbllecture`
--
ALTER TABLE `tbllecture`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `emailAddress` (`email`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `facultyCode` (`facultyCode`);

--
-- Indexes for table `tblschedule`
--
ALTER TABLE `tblschedule`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `unitCode` (`unitCode`),
  ADD KEY `venueId` (`venueId`),
  ADD KEY `lecturerId` (`lecturerId`);

--
-- Indexes for table `tblstudents`
--
ALTER TABLE `tblstudents`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `registrationNumber` (`registrationNumber`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `faculty` (`faculty`),
  ADD KEY `courseCode` (`courseCode`);

--
-- Indexes for table `tblunit`
--
ALTER TABLE `tblunit`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `unitCode` (`unitCode`),
  ADD KEY `courseID` (`courseID`),
  ADD KEY `lecturerID` (`lecturerID`);

--
-- Indexes for table `tblvenue`
--
ALTER TABLE `tblvenue`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `facultyCode` (`facultyCode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblattendance`
--
ALTER TABLE `tblattendance`
  MODIFY `attendanceID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `tblcourse`
--
ALTER TABLE `tblcourse`
  MODIFY `Id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblcourseregistration`
--
ALTER TABLE `tblcourseregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblfaculty`
--
ALTER TABLE `tblfaculty`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbllecture`
--
ALTER TABLE `tbllecture`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tblschedule`
--
ALTER TABLE `tblschedule`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tblstudents`
--
ALTER TABLE `tblstudents`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblunit`
--
ALTER TABLE `tblunit`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblvenue`
--
ALTER TABLE `tblvenue`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD CONSTRAINT `tblattendance_ibfk_1` FOREIGN KEY (`studentRegistrationNumber`) REFERENCES `tblstudents` (`registrationNumber`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblattendance_ibfk_2` FOREIGN KEY (`course`) REFERENCES `tblcourse` (`courseCode`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblattendance_ibfk_3` FOREIGN KEY (`unit`) REFERENCES `tblunit` (`unitCode`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblattendance_ibfk_4` FOREIGN KEY (`scheduleId`) REFERENCES `tblschedule` (`Id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tblattendance_ibfk_5` FOREIGN KEY (`markedBy`) REFERENCES `tbllecture` (`Id`) ON DELETE SET NULL;

--
-- Constraints for table `tblcourse`
--
ALTER TABLE `tblcourse`
  ADD CONSTRAINT `tblcourse_ibfk_1` FOREIGN KEY (`facultyID`) REFERENCES `tblfaculty` (`Id`) ON DELETE CASCADE;

--
-- Constraints for table `tbllecture`
--
ALTER TABLE `tbllecture`
  ADD CONSTRAINT `tbllecture_ibfk_1` FOREIGN KEY (`facultyCode`) REFERENCES `tblfaculty` (`facultyCode`) ON DELETE CASCADE;

--
-- Constraints for table `tblschedule`
--
ALTER TABLE `tblschedule`
  ADD CONSTRAINT `tblschedule_ibfk_1` FOREIGN KEY (`unitCode`) REFERENCES `tblunit` (`unitCode`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblschedule_ibfk_2` FOREIGN KEY (`venueId`) REFERENCES `tblvenue` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblschedule_ibfk_3` FOREIGN KEY (`lecturerId`) REFERENCES `tbllecture` (`Id`) ON DELETE SET NULL;

--
-- Constraints for table `tblstudents`
--
ALTER TABLE `tblstudents`
  ADD CONSTRAINT `tblstudents_ibfk_1` FOREIGN KEY (`faculty`) REFERENCES `tblfaculty` (`facultyCode`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblstudents_ibfk_2` FOREIGN KEY (`courseCode`) REFERENCES `tblcourse` (`courseCode`) ON DELETE CASCADE;

--
-- Constraints for table `tblunit`
--
ALTER TABLE `tblunit`
  ADD CONSTRAINT `tblunit_ibfk_1` FOREIGN KEY (`courseID`) REFERENCES `tblcourse` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblunit_ibfk_2` FOREIGN KEY (`lecturerID`) REFERENCES `tbllecture` (`Id`) ON DELETE SET NULL;

--
-- Constraints for table `tblvenue`
--
ALTER TABLE `tblvenue`
  ADD CONSTRAINT `tblvenue_ibfk_1` FOREIGN KEY (`facultyCode`) REFERENCES `tblfaculty` (`facultyCode`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
