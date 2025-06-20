-- phpMyAdmin SQL Dump //khai exported
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2025 at 05:48 PM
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
  `emailAddress` varchar(50) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`Id`, `firstName`, `lastName`, `emailAddress`, `password`) VALUES
(1, 'Admin', '', 'admin@gmail.com', '$2y$10$FIBqWvTOXRMoQOAB2FBz3uUbaCwRYTM1zQreFI6i/7v6Qi8y9R1i6');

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
  `unit` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcourse`
--

CREATE TABLE `tblcourse` (
  `Id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `facultyID` int(50) NOT NULL,
  `dateCreated` date NOT NULL,
  `courseCode` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcourse`
--

INSERT INTO `tblcourse` (`Id`, `name`, `facultyID`, `dateCreated`, `courseCode`) VALUES
(10, 'Computer Technology', 8, '2024-04-07', 'BCT');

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

-- --------------------------------------------------------

--
-- Table structure for table `tblfaculty`
--

CREATE TABLE `tblfaculty` (
  `Id` int(10) NOT NULL,
  `facultyName` varchar(255) NOT NULL,
  `facultyCode` varchar(50) NOT NULL,
  `dateRegistered` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblfaculty`
--

INSERT INTO `tblfaculty` (`Id`, `facultyName`, `facultyCode`, `dateRegistered`) VALUES
(8, 'Computing and Information Technology', 'CIT', '2024-04-07');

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
  `dateCreated` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbllecture`
--

INSERT INTO `tbllecture` (`Id`, `lecturerId`, `firstName`, `lastName`, `emailAddress`, `password`, `phoneNo`, `facultyCode`, `dateCreated`) VALUES
(15, '', 'mark', 'lila', 'mark@gmail.com', '$2y$10$/st06w2mh/4adxGE9yCxROHkqHp6SzRARGhfCIg95zC3cxqbmkpaW', '07123456789', 'CIT', '2024-04-07'),
(24, 'L8675', 'KHAIROOL', 'KAMAL', 'bariyahkamal17@gmail.com', '$2y$10$v9pvEl4XecnPv6MHFoP5c.hOxshl9.JoivzOWtSVQIdT3IhkU5m0C', '176956013', 'CIT', '2025-06-19'),
(25, 'L1242', 'aminah', 'sidik', 'aminah@gmail.com', '$2y$10$c1S9OVuBMNGWreUSDDOsyurE0uL2JQE.LHf0MZlmw3hP8L680Oqvu', '123654', 'CIT', '2025-06-20'),
(26, 'L2536', 'najmi', 'adu', 'najmi@gmail.com', '$2y$10$gKW9P6dpNE0vcUKoxVlOVeN9XtdkxBk0J/F3vENOqUnEPpo7SQvVu', '564564', 'CIT', '2025-06-20');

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
  `registrationNumber` varchar(20) NOT NULL,
  `emailAddress` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phoneNo` varchar(50) NOT NULL,
  `faculty` varchar(10) NOT NULL,
  `courseCode` varchar(20) NOT NULL,
  `studentImage` varchar(300) NOT NULL,
  `dateRegistered` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblstudents`
--

INSERT INTO `tblstudents` (`Id`, `firstName`, `lastName`, `registrationNumber`, `emailAddress`, `password`, `phoneNo`, `faculty`, `courseCode`, `studentImage`, `dateRegistered`) VALUES
(135, 'abu', 'ali', 's6666', 'abu@gmail.com', '$2y$10$GCVinayN/R/FobboJZUAIeXfw2IkiK79JbRqnsqN5J3ICRiU1RBKe', '018625', 'CIT', 'BCT', 's6666/image1.png', ''),
(142, 'aminah', 'nazri', 's2323', 'aminah17@gmail.com', '$2y$10$/KB9piRDi4NtfN1YSkptie5LzwbFxrlt/d9ClC5.deuvJVLrRyH8W', '5426', 'CIT', 'BCT', 's2323/image1.png', ''),
(133, 'ALIYA', 'AIMAN', 's3333', 'aliya@gmail.com', '$2y$10$y/JsVT.6ueJ/pSfS1QdBCeKhK0UEbzGCq1rnxKHkSdKDCZXb0HN4O', '9999', 'CIT', 'BCT', 's3333/image1.png', ''),
(132, 'SITI', 'AISYAH', 'S2222', 'aisyah@gmail.com', '$2y$10$jsthx5g.AgeEo.PYApLMe.jtlKMinR6t01qVJKRoWZRVM8GjC.XRm', '9999', 'CIT', 'BCT', 'S2222/image1.png', ''),
(137, 'aiman', 'ahmad', 'S4444', 'aiman@gmail.com', '$2y$10$Jis73IK1vZd9Z8KRf3ByD.bbNYZ7gTHrJL/XVf.nnu7Rmr5ivHWGK', '65423', 'CIT', 'BCT', 'S4444/image1.png', ''),
(143, 'raja', 'nafisah', 'S3262', 'raja@gmail.com', '$2y$10$dJZm7pQzQOU6BI2Fh7xO5eNz.bDRHQgxM40f0TNSXjZr2uVl3yW5.', '849562', 'CIT', 'BCT', 'S3262/image1.png', ''),
(139, 'KHAIROOL', 'KAMAL', 'S9999', 'khairool@gmail.com', '$2y$10$rvsMAV5dUCNfWT3R/JvtqetO56ObV5TCfV.eir4znO7rSYON.FfNS', '176956013', 'CIT', 'BCT', 'S9999/image1.png', ''),
(144, 'fatin', 'ismahani', 'S6251', 'fatin@gmail.com', '$2y$10$dtLz3pvoamovVYEHSbigreqBaTI3/FqosK2xJYvzWiYN9YpHgHAdy', '7575', 'CIT', 'BCT', 'S6251/image1.png', ''),
(141, 'sarah', 'husin', 's5555', 'sarah@gmail.com', '$2y$10$ZQtxIldXDSIFwp3AXnCjmezxmaGevPF.u42C7embwkJ7vbjUIihYi', '44444', 'CIT', 'BCT', 's5555/image1.png', '');

-- --------------------------------------------------------

--
-- Table structure for table `tblunit`
--

CREATE TABLE `tblunit` (
  `Id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `unitCode` varchar(50) NOT NULL,
  `courseID` varchar(50) NOT NULL,
  `dateCreated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblunit`
--

INSERT INTO `tblunit` (`Id`, `name`, `unitCode`, `courseID`, `dateCreated`) VALUES
(3, 'Project Implementation', 'BCT 2411', '8', '2024-04-07');

-- --------------------------------------------------------

--
-- Table structure for table `tblvenue`
--

CREATE TABLE `tblvenue` (
  `Id` int(10) NOT NULL,
  `className` varchar(50) NOT NULL,
  `facultyCode` varchar(50) NOT NULL,
  `currentStatus` varchar(50) NOT NULL,
  `capacity` int(10) NOT NULL,
  `classification` varchar(50) NOT NULL,
  `dateCreated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblvenue`
--

INSERT INTO `tblvenue` (`Id`, `className`, `facultyCode`, `currentStatus`, `capacity`, `classification`, `dateCreated`) VALUES
(15, 'b34', 'CIT', 'availlable', 45, 'laboratory', '2024-11-26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD PRIMARY KEY (`attendanceID`);

--
-- Indexes for table `tblcourse`
--
ALTER TABLE `tblcourse`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `tblcourseregistration`
--
ALTER TABLE `tblcourseregistration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblfaculty`
--
ALTER TABLE `tblfaculty`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `tbllecture`
--
ALTER TABLE `tbllecture`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `tbllecture_ibfk_1` (`facultyCode`);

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
  ADD KEY `tblstudents_ibfk_1` (`faculty`),
  ADD KEY `tblstudents_ibfk_2` (`courseCode`);

--
-- Indexes for table `tblunit`
--
ALTER TABLE `tblunit`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `tblvenue`
--
ALTER TABLE `tblvenue`
  ADD PRIMARY KEY (`Id`);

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
-- AUTO_INCREMENT for table `tblcourseregistration`
--
ALTER TABLE `tblcourseregistration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblfaculty`
--
ALTER TABLE `tblfaculty`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbllecture`
--
ALTER TABLE `tbllecture`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tblschedule`
--
ALTER TABLE `tblschedule`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tblstudents`
--
ALTER TABLE `tblstudents`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
