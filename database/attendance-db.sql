-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2025 at 10:08 PM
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
-- Table structure for table `student_units`
--

CREATE TABLE `student_units` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `unit_code` varchar(50) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(96, '221021320', 'UR6523002', 'Absent', '2025-06-26', 'NMJ20003', NULL, NULL, '2025-06-26 14:22:30'),
(97, '221021329', 'UR6523002', 'present', '2025-06-26', 'NMJ20003', NULL, NULL, '2025-06-26 14:22:30'),
(98, '221021320', 'UR6523002', 'Absent', '2025-06-26', 'NMJ30004', NULL, NULL, '2025-06-26 15:15:03'),
(99, '221021329', 'UR6523002', 'present', '2025-06-26', 'NMJ30004', NULL, NULL, '2025-06-26 15:15:03');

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
(12, 'Computer Engineering', 10, '2025-06-22', 'UR6523002', 3),
(13, 'Microelectronics', 10, '2025-06-22', 'UR6523001', 3),
(14, 'Biomedical Engineering', 10, '2025-06-22', 'UR6523004', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tblcourseregistration`
--

CREATE TABLE `tblcourseregistration` (
  `id` int(11) NOT NULL,
  `session_name` varchar(50) NOT NULL,
  `course_id` varchar(100) NOT NULL,
  `unit_code` varchar(100) NOT NULL,
  `unit_name` varchar(200) NOT NULL,
  `lecture_title` varchar(200) NOT NULL,
  `lecturer_name` varchar(200) NOT NULL,
  `lecture_venue` varchar(200) NOT NULL,
  `specific_venue` varchar(200) NOT NULL,
  `lecture_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcourseregistration`
--

INSERT INTO `tblcourseregistration` (`id`, `session_name`, `course_id`, `unit_code`, `unit_name`, `lecture_title`, `lecturer_name`, `lecture_venue`, `specific_venue`, `lecture_date`, `start_time`, `end_time`, `date_created`) VALUES
(1, '2021/2022', 'UR6523002', 'NMJ32004', 'Algorithm And Data Structure', 'Table Structure Chapter 4', '', 'Dewan Kuliah 4', '', '2025-06-19', '00:00:00', '00:00:00', '2025-06-18 16:13:26'),
(2, '2021/2022', 'UR6523002', 'NMJ32004', 'Algorithm And Data Structure', 'Table Structure Chapter 4', '', 'Dewan Kuliah 4', '', '2025-06-19', '00:00:00', '00:00:00', '2025-06-18 16:13:50'),
(3, '2025/2026 Sem 1', 'UR6523002', 'BCT', 'Computer Technology', 'Table Structure Chapter 4', '', 'b34', '', '2025-06-19', '00:00:00', '00:00:00', '2025-06-19 03:40:02'),
(4, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', '', 'b34', '', '2025-06-20', '00:00:00', '00:00:00', '2025-06-19 16:25:55'),
(5, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', '', 'b34', '', '2025-06-20', '00:00:00', '00:00:00', '2025-06-19 16:28:11'),
(6, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', '', 'b34', '', '2025-06-20', '00:00:00', '00:00:00', '2025-06-19 16:31:13'),
(7, '2025/2026 Sem 2', 'UR6523002', '66778899', 'komputer', 'sdadsdasd', '', 'b34', '', '2025-06-20', '00:00:00', '00:00:00', '2025-06-19 16:56:45'),
(8, '2025/2026 Sem 2', 'UR6523002', '66778899', 'Computer Technology', 'dsfsfdfdsff', '', 'b34', '', '2025-06-20', '00:00:00', '00:00:00', '2025-06-19 17:03:24'),
(9, '2025/2026 Sem 2', 'UR6523002', 'BCT', 'Computer Technology', 'dsfsfdfdsffdsa', '', 'b34', '', '2025-06-20', '00:00:00', '00:00:00', '2025-06-20 15:30:19'),
(10, '2025/2026 Sem 1', '12', 'NMJ30004', 'Principle of Computer Architecture', 'TOPIC 1 - CPU ', '18', 'DK5', '', '2025-06-27', '00:00:00', '00:00:00', '2025-06-26 15:11:50'),
(11, '2025/2026 Sem 1', '12', 'NMJ30004', 'Principle of Computer Architecture', 'TOPIC 2 - MEMORY', '18', 'DK1', '', '2025-06-30', '00:00:00', '00:00:00', '2025-06-26 15:13:29'),
(12, '2025/2026 Sem 1', '12', 'NMJ30004', 'Principle of Computer Architecture', 'TOPIC 3 - MICROPROGRAM', '18', 'DK2', '', '2025-06-30', '00:00:00', '00:00:00', '2025-06-26 18:35:34'),
(13, '2025/2026 Sem 1', '12', 'NMJ20003', 'Algorithm & Data Structure', 'TOPIC 5 - BINARY TREE', '17', 'DK5', '', '2025-06-30', '00:00:00', '00:00:00', '2025-06-26 18:44:20'),
(14, '2025/2026 Sem 1', '12', 'NMJ30004', 'Principle of Computer Architecture', 'TOPIC 3 - MICROPROGRAM', 'ADAM MAHFAZ', 'DK5', '', '2025-06-30', '00:00:00', '00:00:00', '2025-06-26 18:54:36'),
(15, '2025/2026 Sem 1', '12', 'NMJ20003', 'Algorithm & Data Structure', 'TOPIC 5 - BINARY TREE', 'SALINA MOHD ASI', 'DK5', '', '2025-06-30', '00:00:00', '00:00:00', '2025-06-26 19:10:14'),
(16, '2025/2026 Sem 1', '12', 'NMJ20003', 'Algorithm & Data Structure', 'TOPIC 5 - BINARY TREE', 'SALINA MOHD ASI', 'DK5', '', '2025-07-02', '00:00:00', '00:00:00', '2025-06-26 19:30:52'),
(17, '2025/2026 Sem 1', '12', 'NMJ30004', 'Principle of Computer Architecture', 'TOPIC 3 - MICROPROGRAM', 'ADAM MAHFAZ', 'MKM2', '', '2025-07-01', '00:00:00', '00:00:00', '2025-06-26 19:39:23');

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
(9, 'Fkten', '3002', '2025-06-16', NULL),
(10, 'Faculty of Technology &amp; Electronics', 'FKTEN', '2025-06-22', NULL),
(11, 'Faculty of Technology &amp; Microelectronics', 'FKTM', '2025-06-22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbllecture`
--

CREATE TABLE `tbllecture` (
  `Id` int(10) NOT NULL,
  `lecturerId` varchar(20) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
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
(17, '', 'SALINA', 'MOHD ASI', 'salina@gmail.com', '$2y$10$o99I5I8WP/TtKkPjTikeue0zVM83nMhlH0k5cyAMEJPfM6StppQWK', '0117863548', 'FKTEN', '2025-06-22', 1),
(18, '', 'ADAM', 'MAHFAZ', 'adam@gmail.com', '$2y$10$dSq5MYm.m.oiJDt1pSCjs.abjARJuNmAUjMLDpfJYd25clBFDMRR2', '012456376', 'FKTEN', '2025-06-25', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblschedule`
--

CREATE TABLE `tblschedule` (
  `Id` int(10) NOT NULL,
  `unitCode` varchar(50) NOT NULL,
  `venueId` int(10) NOT NULL,
  `dayOfWeek` varchar(10) NOT NULL,
  --`lecture_date` date NOT NULL,
  `startTime` time NOT NULL,
  `endTime` time NOT NULL,
  `lecturerId` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblschedule`
--

INSERT INTO `tblschedule` (`Id`, `unitCode`, `venueId`, `dayOfWeek`, `lecture_date`, `startTime`, `endTime`, `lecturerId`) VALUES
(27, 'NMJ20003', 17, 'Tuesday', '0000-00-00', '08:00:00', '09:00:00', 17),
(28, 'NMJ30004', 19, 'Monday', '0000-00-00', '08:00:00', '12:00:00', 18),
(29, 'NMJ20003', 19, 'Monday', '0000-00-00', '10:00:00', '12:00:00', 17),
(30, 'NMJ20003', 19, 'Wednesday', '0000-00-00', '08:00:00', '12:00:00', 17),
(31, 'NMJ30004', 20, 'Tuesday', '0000-00-00', '08:00:00', '10:00:00', 18);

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
  `faculty` varchar(10) NOT NULL,
  `courseCode` varchar(20) NOT NULL,
  `studentImage` varchar(300) NOT NULL,
  `dateRegistered` varchar(50) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblstudents`
--

INSERT INTO `tblstudents` (`Id`, `firstName`, `lastName`, `registrationNumber`, `email`, `password`, `faculty`, `courseCode`, `studentImage`, `dateRegistered`, `isActive`) VALUES
(17, 'Zahra', 'Zuhdi', '221021320', 'zahra@gmail.com', '$2y$10$EK1Qh2LtW.w0DqjG0Zj8COP/xqQ04XeYHcYW4ZuYV0fd3leQwkUQe', 'FKTEN', 'UR6523002', '[\"221021320_image1.png\",\"221021320_image2.png\",\"221021320_image3.png\",\"221021320_image4.png\",\"221021320_image5.png\"]', '2025-06-22', 1),
(18, 'NUR AIYSAH', 'MOHAMED SALEEM', '221021329', 'aiysah@gmail.com', '$2y$10$8hmqhiRudxg52epk..8lp.G1gnxYU4JKjeXn1iZQWnFMfu8xHZNoy', 'FKTEN', 'UR6523002', '[\"221021329_image1.png\",\"221021329_image2.png\",\"221021329_image3.png\",\"221021329_image4.png\",\"221021329_image5.png\"]', '2025-06-26', 1);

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
(5, 'Algorithm &amp; Data Structure', 'NMJ20003', 12, NULL, NULL, '2025-06-22'),
(6, 'Principle of Computer Architecture', 'NMJ30004', 12, NULL, NULL, '2025-06-26');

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
(17, 'DK1', 'FKTEN', 'scheduled', 135, 'lectureHall', '2025-06-26'),
(18, 'DK2', 'FKTEN', 'scheduled', 100, 'lectureHall', '2025-06-26'),
(19, 'DK5', 'FKTEN', 'scheduled', 50, 'lectureHall', '2025-06-26'),
(20, 'MKM2', 'FKTEN', 'scheduled', 50, 'computerLab', '2025-06-26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `student_units`
--
ALTER TABLE `student_units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `unit_code` (`unit_code`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `email` (`email`) USING BTREE;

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
  ADD UNIQUE KEY `email` (`email`) USING BTREE,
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
  ADD UNIQUE KEY `email` (`email`) USING BTREE,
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
-- AUTO_INCREMENT for table `student_units`
--
ALTER TABLE `student_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblattendance`
--
ALTER TABLE `tblattendance`
  MODIFY `attendanceID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `tblcourse`
--
ALTER TABLE `tblcourse`
  MODIFY `Id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblcourseregistration`
--
ALTER TABLE `tblcourseregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tblfaculty`
--
ALTER TABLE `tblfaculty`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbllecture`
--
ALTER TABLE `tbllecture`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tblschedule`
--
ALTER TABLE `tblschedule`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tblstudents`
--
ALTER TABLE `tblstudents`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tblunit`
--
ALTER TABLE `tblunit`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblvenue`
--
ALTER TABLE `tblvenue`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `student_units`
--
ALTER TABLE `student_units`
  ADD CONSTRAINT `student_units_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `tblstudents` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_units_ibfk_2` FOREIGN KEY (`unit_code`) REFERENCES `tblunit` (`unitCode`) ON DELETE CASCADE;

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
