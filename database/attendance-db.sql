
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 01:55 PM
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
-- Database: `attendance_idpproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `Id` int(10) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `emailAddress` varchar(50) NOT NULL,
  `password` varchar(250) NOT NULL,
  `lastLogin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`Id`, `firstName`, `lastName`, `emailAddress`, `password`, `lastLogin`) VALUES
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
(1, 'BCT/2021/001', 'BCT', 'Present', '2024-11-26', 'BCT 2411', NULL, 15, '2025-06-16 05:03:31');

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
-- Dumping data for table `tblcourse`
--

INSERT INTO `tblcourse` (`Id`, `name`, `facultyID`, `dateCreated`, `courseCode`, `durationYears`) VALUES
(10, 'Computer Technology', 8, '2024-04-07', 'BCT', 3),
(11, 'komputer', 9, '2025-06-17', '66778899', 3);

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
  `emailAddress` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phoneNo` varchar(50) NOT NULL,
  `facultyCode` varchar(50) NOT NULL,
  `dateCreated` varchar(50) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbllecture`
--

INSERT INTO `tbllecture` (`Id`,`lecturerId`, `firstName`, `lastName`, `emailAddress`, `password`, `phoneNo`, `facultyCode`, `dateCreated`, `isActive`) VALUES
(15, 'L7471', 'mark', 'lila', 'mark@gmail.com', '$2y$10$/st06w2mh/4adxGE9yCxROHkqHp6SzRARGhfCIg95zC3cxqbmkpaW', '07123456789', 'CIT', '2024-04-07', 1),
(16, 'L9584', 'kamal', 'musiala', 'jamal@gmail.com', '$2y$10$tsVzInZP/h4p/2htD58TP.0lqMSRjgdc7Wj.l5f.wBQrLgBe0ibE.', '11122345689', '3002', '2025-06-17', 1);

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

-- table forcourse- Registration
CREATE TABLE tblcourseregistration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_name VARCHAR(50) NOT NULL,
    program_id VARCHAR(100) NOT NULL,
    course_code VARCHAR(100) NOT NULL,
    course_name VARCHAR(200) NOT NULL,
    lecture_title VARCHAR(200) NOT NULL,
    lecture_venue VARCHAR(200) NOT NULL,
    lecture_date DATE NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--
-- Table structure for table `tblstudents`
--

CREATE TABLE `tblstudents` (
  `Id` int(10) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `registrationNumber` varchar(255) NOT NULL,
  `emailAddress` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `emailAddress` varchar(50) NOT NULL,
  `faculty` varchar(10) NOT NULL,
  `courseCode` varchar(20) NOT NULL,
  `studentImage` varchar(300) NOT NULL,
  `dateRegistered` varchar(50) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblstudents`
--

INSERT INTO `tblstudents` (`Id`, `firstName`, `lastName`, `registrationNumber`, `emailAddress`, `faculty`, `courseCode`, `studentImage`, `dateRegistered`, `isActive`) VALUES
(1, 'John', 'Doe', 'BCT/2021/001', 'john.doe@school.edu', 'CIT', 'BCT', 'student1.jpg', '2024-01-15', 1);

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
  ADD UNIQUE KEY `emailAddress` (`emailAddress`);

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
  ADD UNIQUE KEY `emailAddress` (`emailAddress`),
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
  ADD UNIQUE KEY `emailAddress` (`emailAddress`),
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
  MODIFY `attendanceID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblcourse`
--
ALTER TABLE `tblcourse`
  MODIFY `Id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblfaculty`
--
ALTER TABLE `tblfaculty`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbllecture`
--
ALTER TABLE `tbllecture`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblschedule`
--
ALTER TABLE `tblschedule`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tblstudents`
--
ALTER TABLE `tblstudents`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
>>>>>>> 7233320079e2c8596d9864ba043c6e528f2bc955
