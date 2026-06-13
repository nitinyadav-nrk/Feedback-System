-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2024 at 07:07 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `famt`
--

-- --------------------------------------------------------

--
-- Table structure for table `academicyears`
--

CREATE TABLE `academicyears` (
  `academicYearId` int(11) NOT NULL,
  `acadYear` varchar(50) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `academicyears`
--

INSERT INTO `academicyears` (`academicYearId`, `acadYear`, `status`, `created_at`) VALUES
(1, '2023-2024', 1, '2024-06-10 18:28:29'),
(2, '2022-2023', 1, '2024-06-10 18:28:29'),
(3, '2022-23', 1, '2024-06-13 03:57:01'),
(4, '2024-25', 1, '2024-06-23 13:50:26'),
(5, '2024-25', 1, '2024-08-07 04:56:25');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `sno` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`sno`, `username`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', 'dean', 1, '2024-06-10 17:02:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `batch`
--

CREATE TABLE `batch` (
  `batchId` int(11) NOT NULL,
  `BatchName` varchar(20) NOT NULL,
  `ClassId` int(11) NOT NULL,
  `DeptId` int(11) NOT NULL,
  `CourseId` int(11) NOT NULL,
  `AcadHalf` varchar(20) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `batch`
--

INSERT INTO `batch` (`batchId`, `BatchName`, `ClassId`, `DeptId`, `CourseId`, `AcadHalf`, `status`, `created_at`) VALUES
(1, 'I', 1, 1, 1, '1', 1, '2024-06-10 18:39:11'),
(2, 'II', 3, 1, 2, '2', 1, '2024-06-10 18:39:38'),
(3, '4', 3, 3, 2, '1', 1, '2024-06-13 17:40:42'),
(4, 'I', 6, 1, 1, '1', 1, '2024-06-14 17:36:32'),
(5, '1', 7, 8, 4, '1', 1, '2024-08-07 04:57:48');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `classId` int(11) NOT NULL,
  `className` varchar(50) NOT NULL,
  `DeptId` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`classId`, `className`, `DeptId`, `status`, `created_at`) VALUES
(1, 'FE', 2, 1, '2024-06-10 18:34:01'),
(2, 'SE', 1, 1, '2024-06-10 18:34:01'),
(3, 'FY', 1, 1, '2024-06-10 18:34:20'),
(4, 'FY', 1, 1, '2024-06-10 18:34:20'),
(5, 'TE', 3, 1, '2024-06-13 04:23:26'),
(6, 'SY', 1, 1, '2024-06-14 17:32:06'),
(7, 'SY', 8, 1, '2024-08-07 04:56:43');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `CourseId` int(11) NOT NULL,
  `CourseName` varchar(50) NOT NULL,
  `CourseType` varchar(50) NOT NULL,
  `CourseCode` varchar(50) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`CourseId`, `CourseName`, `CourseType`, `CourseCode`, `status`, `created_at`) VALUES
(1, 'Java', 'Theory', 'MCSJ1', 1, '2024-06-10 18:38:31'),
(2, 'PHP', 'Lab', 'MCAPHP', 1, '2024-06-10 18:38:31'),
(3, 'PHP', 'Theory', 'CSE32PHP', 1, '2024-06-13 17:39:33'),
(4, 'PHP Laravel Programming ', 'Lab', 'PHPLARAVEL', 1, '2024-08-07 04:57:31');

-- --------------------------------------------------------

--
-- Table structure for table `courseteachermapping`
--

CREATE TABLE `courseteachermapping` (
  `CTMId` int(11) NOT NULL,
  `AcadId` int(11) NOT NULL,
  `AcademicHalf` varchar(50) NOT NULL,
  `DeptId` int(11) NOT NULL,
  `DivisionId` int(11) NOT NULL,
  `CourseId` int(11) NOT NULL,
  `UserId` int(11) NOT NULL,
  `BatchId` int(11) NOT NULL,
  `ClassId` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `courseteachermapping`
--

INSERT INTO `courseteachermapping` (`CTMId`, `AcadId`, `AcademicHalf`, `DeptId`, `DivisionId`, `CourseId`, `UserId`, `BatchId`, `ClassId`, `status`, `created_at`) VALUES
(1, 2, '2', 1, 3, 2, 1, 2, 4, 1, '2024-06-10 18:48:06'),
(2, 3, '1', 6, 7, 3, 3, 3, 5, 1, '2024-06-14 03:51:31'),
(3, 1, '1', 1, 10, 1, 7, 4, 6, 1, '2024-06-14 17:40:59'),
(4, 1, '1', 1, 10, 1, 8, 4, 6, 1, '2024-06-14 17:41:17'),
(5, 1, '1', 1, 9, 3, 8, 4, 6, 1, '2024-06-15 02:50:26'),
(6, 1, '1', 1, 9, 1, 7, 4, 6, 1, '2024-06-15 02:50:43'),
(7, 4, '1', 1, 10, 3, 9, 4, 6, 1, '2024-06-28 04:26:40'),
(8, 5, '1', 8, 11, 4, 10, 5, 7, 1, '2024-08-07 04:59:53');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `DepartmentId` int(11) NOT NULL,
  `DepartmentName` varchar(100) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`DepartmentId`, `DepartmentName`, `status`, `created_at`) VALUES
(1, 'MCA', 1, '2024-06-10 18:21:30'),
(2, 'CSE', 1, '2024-06-10 18:21:50'),
(3, 'MBA', 1, '2024-06-10 18:21:50'),
(5, 'BCA', 1, '2024-06-13 03:27:00'),
(6, 'MTech', 1, '2024-06-13 16:43:29'),
(8, 'CSE', 1, '2024-08-07 04:55:06');

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `DivisionId` int(11) NOT NULL,
  `DivisionName` varchar(20) NOT NULL,
  `ClassId` int(11) NOT NULL,
  `AcadId` int(11) NOT NULL,
  `AcadHalfId` varchar(10) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `divisions`
--

INSERT INTO `divisions` (`DivisionId`, `DivisionName`, `ClassId`, `AcadId`, `AcadHalfId`, `status`, `created_at`) VALUES
(2, 'A', 1, 2, '1', 1, '2024-06-10 18:35:06'),
(3, 'B', 3, 1, '2', 1, '2024-06-10 18:35:23'),
(4, 'B', 5, 3, '3', 1, '2024-06-13 05:43:10'),
(5, 'D', 3, 1, '2', 1, '2024-06-13 05:53:51'),
(6, 'A', 5, 3, '2', 1, '2024-06-13 15:32:18'),
(7, 'C', 5, 3, '2', 1, '2024-06-13 17:01:43'),
(8, 'D', 5, 2, '1', 1, '2024-06-14 15:29:53'),
(9, 'A', 6, 1, '1', 1, '2024-06-14 17:34:17'),
(10, 'B', 6, 1, '1', 1, '2024-06-14 17:35:02'),
(11, 'A', 7, 5, '1', 1, '2024-08-07 04:56:59');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `sno` int(11) NOT NULL,
  `feedbackName` varchar(50) NOT NULL,
  `AcadId` varchar(20) NOT NULL,
  `AcademicHalf` varchar(20) NOT NULL,
  `sem` varchar(20) NOT NULL,
  `DeptId` varchar(20) NOT NULL,
  `DivisionId` varchar(20) NOT NULL,
  `BatchId` varchar(20) NOT NULL,
  `ClassId` varchar(20) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`sno`, `feedbackName`, `AcadId`, `AcademicHalf`, `sem`, `DeptId`, `DivisionId`, `BatchId`, `ClassId`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Feedback1', '1', '1', 'III', '1', '9', '4', '6', 0, '2024-06-14 19:03:48', '2024-06-23 11:34:24'),
(12, 'test feedback', '3', '2', 'IV', '1', '9', '4', '6', 1, '2024-06-27 15:56:17', NULL),
(13, 'Test Feedback1', '5', '1', 'IV', '8', '11', '5', '7', 1, '2024-08-07 05:00:26', NULL),
(16, 'testfeedback12', '5', '1', 'I', '8', '11', '5', '7', 1, '2024-08-07 05:01:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `result`
--

CREATE TABLE `result` (
  `sno` int(11) NOT NULL,
  `AcademicYear` varchar(20) NOT NULL,
  `AcademicHalf` varchar(20) NOT NULL,
  `TeacherName` varchar(100) NOT NULL,
  `CourseCode` varchar(20) NOT NULL,
  `CourseName` varchar(50) NOT NULL,
  `CourseType` varchar(20) NOT NULL,
  `Dept` varchar(50) NOT NULL,
  `Sem` varchar(10) NOT NULL,
  `Division` varchar(10) NOT NULL,
  `Batch` varchar(10) NOT NULL,
  `Q1` int(11) NOT NULL,
  `Q2` int(11) NOT NULL,
  `Q3` int(11) NOT NULL,
  `Q4` int(11) NOT NULL,
  `Q5` int(11) NOT NULL,
  `Q6` int(11) NOT NULL,
  `Q7` int(11) NOT NULL,
  `Q8` int(11) NOT NULL,
  `student` varchar(50) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `result`
--

INSERT INTO `result` (`sno`, `AcademicYear`, `AcademicHalf`, `TeacherName`, `CourseCode`, `CourseName`, `CourseType`, `Dept`, `Sem`, `Division`, `Batch`, `Q1`, `Q2`, `Q3`, `Q4`, `Q5`, `Q6`, `Q7`, `Q8`, `student`, `status`, `created_at`) VALUES
(3, '2023-2024', '1', 'kamakshi', 'CSE32PHP', 'PHP', 'Theory', 'SY MCA', 'III', 'A', 'I', 3, 3, 3, 3, 3, 3, 3, 3, 'kamakshi', 1, '2024-06-27 03:44:30'),
(4, '2023-2024', '1', 'krishna', 'MCSJ1', 'Java', 'Theory', 'SY MCA', 'III', 'A', 'I', 2, 2, 2, 2, 2, 2, 2, 2, 'venky', 1, '2024-06-27 03:46:01'),
(5, '2023-2024', '1', 'kamakshi', 'CSE32PHP', 'PHP', 'Theory', 'SY MCA', 'III', 'A', 'I', 3, 3, 3, 3, 3, 3, 3, 3, 'venky', 1, '2024-06-27 03:46:14'),
(6, '2023-2024', '1', 'krishna', 'MCSJ1', 'Java', 'Theory', 'SY MCA', 'III', 'A', 'I', 2, 2, 2, 2, 2, 2, 2, 2, 'a2FtYWtzaGk=', 1, '2024-06-27 03:52:06'),
(7, '2023-2024', '1', 'kamakshi', 'CSE32PHP', 'PHP', 'Theory', 'SY MCA', 'III', 'A', 'I', 3, 3, 3, 3, 3, 3, 3, 3, 'a2FtYWtzaGk=', 1, '2024-06-27 03:52:18'),
(8, '2023-2024', '1', 'krishna', 'MCSJ1', 'Java', 'Theory', 'SY MCA', 'IV', 'A', 'I', 3, 3, 3, 3, 3, 3, 3, 3, 'dmVua3k=', 1, '2024-06-27 15:59:22'),
(9, '2023-2024', '1', 'kamakshi', 'CSE32PHP', 'PHP', 'Theory', 'SY MCA', 'IV', 'A', 'I', 2, 3, 1, 2, 3, 4, 5, 4, 'dmVua3k=', 1, '2024-06-27 15:59:43'),
(10, '2024-25', '1', 'Test Coordinator', 'PHPLARAVEL', 'PHP Laravel Programming ', 'Lab', 'SY CSE', 'I', 'A', '1', 1, 2, 2, 2, 3, 3, 3, 3, 'VGVzdCBTdHVkZW50MQ==', 1, '2024-08-07 05:03:40');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `RegistrationNumber` varchar(30) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `MiddleName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `PhoneNumber` varchar(15) NOT NULL,
  `EmailId` varchar(100) NOT NULL,
  `ParentsPhoneNumber` varchar(15) NOT NULL,
  `ParentsEmailId` varchar(100) NOT NULL,
  `DeptId` int(11) NOT NULL,
  `ClassId` int(11) NOT NULL,
  `BatchId` int(11) NOT NULL,
  `DivisionId` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`RegistrationNumber`, `FirstName`, `MiddleName`, `LastName`, `PhoneNumber`, `EmailId`, `ParentsPhoneNumber`, `ParentsEmailId`, `DeptId`, `ClassId`, `BatchId`, `DivisionId`, `status`, `created_at`, `updated_at`) VALUES
('20RU1A0505', 'Test Student1', 'test', 'test', '9985951017', 'krishnavenkat153@gmail.com', '9985951017', 'test@gmail.com', 8, 7, 5, 11, 1, '2024-08-07 04:58:40', NULL),
('20RU1A0563', 'Test Student2', 'test', 'test', '6302562332', 'chandrakalakamakshi1@gmail.com', '9985951017', 'test@gmail.com', 8, 7, 5, 11, 1, '2024-08-07 04:59:21', NULL),
('ABC123', 'krishna', 'A', 'V', '9985951017', 'krishnavenkat153@gmail.com', '9985951017', 'krishnavenkat153@gmail.com', 1, 4, 2, 2, 1, '2024-06-10 18:43:46', NULL),
('FAMT122', 'kamakshi', 'J', 'P', '6300562214', 'chandrakalakamakshi1@gmail.com', '6302562335', 'test@gmail.com', 1, 6, 4, 9, 1, '2024-06-14 17:40:29', NULL),
('FAMT123', 'venky', 'A', 'V', '9985951017', 'krishnavenkat153@gmail.com', '9985659520', 'venkatakrishnaarimuttu@gmail.com', 1, 6, 4, 9, 1, '2024-06-14 17:38:41', NULL),
('FAMT124', 'ok', 'ok', 'ok', 'ok', 'ok@ok.com', 'ok', 'ok@ok.com', 3, 6, 4, 10, 1, '2024-06-28 04:15:18', NULL),
('test', 'ok', 'ok', 'ok', 'ok', 'ok@ok.com', 'test', 'ok@ok.com', 1, 6, 4, 10, 1, '2024-06-28 04:26:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_login`
--

CREATE TABLE `student_login` (
  `sno` int(11) NOT NULL,
  `std_id` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `student_login`
--

INSERT INTO `student_login` (`sno`, `std_id`, `username`, `password`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ABC123', 'student', '123', 1, '2024-06-11 18:40:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teacherdepartments`
--

CREATE TABLE `teacherdepartments` (
  `TDId` int(11) NOT NULL,
  `TeacherId` int(11) NOT NULL,
  `DeptId` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `FirestName` varchar(50) NOT NULL,
  `MiddleName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `MobileNumber` varchar(15) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `userType` varchar(30) NOT NULL,
  `DeptId` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `username`, `FirestName`, `MiddleName`, `LastName`, `MobileNumber`, `Email`, `Password`, `userType`, `DeptId`, `status`, `created_at`) VALUES
(2, 'admin', 'admin', 'A', 'V', '9985951017', 'venkatakrishnaarimuttu@gmail.com', '123456', 'coordinator', 1, 1, '2024-06-10 18:25:42'),
(3, 'jhg', 'jhgg', 'gh', 'jhg', '545', 'hgfhf@dg.dfg', 'jhhjgg', 'coordinator', 5, 1, '2024-06-13 03:40:18'),
(4, 'Joshi', 'Joshi', 'H', 'A', '9985951014', 'joshi@gmail.com', '123', 'faculty', 1, 1, '2024-06-14 04:01:34'),
(5, 'admin', 'admin', 'admin', 'admin', '99859510017', 'admin@gmail.com', 'admin', 'dean', 5, 1, '2024-06-14 04:08:22'),
(7, 'krishna', 'krishna', 'K', 'V', '99859510117', 'krishnavenkat153@gmail.com', '123', 'faculty', 1, 1, '2024-06-14 17:30:51'),
(8, 'kamakshi', 'kamakshi', 'j', 'p', '630259225', 'chandrakalakamakshi1@gmail.com', '123', 'faculty', 1, 1, '2024-06-14 17:31:36'),
(9, 'test', 'ok', 'ok', 'ok', '99', 'ok@ok.com', '123456', 'faculty', 1, 1, '2024-06-28 04:26:10'),
(10, 'Test Coordinator', 'Test FName', 'Test MName', 'Test LName', '9985951017', 'test@test.com', '123', 'Coordinator', 8, 1, '2024-08-07 04:56:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academicyears`
--
ALTER TABLE `academicyears`
  ADD PRIMARY KEY (`academicYearId`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `batch`
--
ALTER TABLE `batch`
  ADD PRIMARY KEY (`batchId`),
  ADD KEY `ClassId` (`ClassId`),
  ADD KEY `CourseId` (`CourseId`),
  ADD KEY `DeptId` (`DeptId`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`classId`),
  ADD KEY `DeptId` (`DeptId`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`CourseId`);

--
-- Indexes for table `courseteachermapping`
--
ALTER TABLE `courseteachermapping`
  ADD PRIMARY KEY (`CTMId`),
  ADD KEY `AcadId` (`AcadId`),
  ADD KEY `BatchId` (`BatchId`),
  ADD KEY `ClassId` (`ClassId`),
  ADD KEY `CourseId` (`CourseId`),
  ADD KEY `DeptId` (`DeptId`),
  ADD KEY `DivisionId` (`DivisionId`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`DepartmentId`);

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`DivisionId`),
  ADD KEY `AcadId` (`AcadId`),
  ADD KEY `ClassId` (`ClassId`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`sno`),
  ADD UNIQUE KEY `sem` (`sem`,`DeptId`,`DivisionId`,`BatchId`,`ClassId`);

--
-- Indexes for table `result`
--
ALTER TABLE `result`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`RegistrationNumber`),
  ADD KEY `BatchId` (`BatchId`),
  ADD KEY `ClassId` (`ClassId`),
  ADD KEY `DeptId` (`DeptId`),
  ADD KEY `DivisionId` (`DivisionId`);

--
-- Indexes for table `student_login`
--
ALTER TABLE `student_login`
  ADD PRIMARY KEY (`sno`),
  ADD KEY `std_id` (`std_id`);

--
-- Indexes for table `teacherdepartments`
--
ALTER TABLE `teacherdepartments`
  ADD PRIMARY KEY (`TDId`),
  ADD KEY `DeptId` (`DeptId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`),
  ADD KEY `DeptId` (`DeptId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academicyears`
--
ALTER TABLE `academicyears`
  MODIFY `academicYearId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `batch`
--
ALTER TABLE `batch`
  MODIFY `batchId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `classId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `CourseId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courseteachermapping`
--
ALTER TABLE `courseteachermapping`
  MODIFY `CTMId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `DepartmentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `divisions`
--
ALTER TABLE `divisions`
  MODIFY `DivisionId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `result`
--
ALTER TABLE `result`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `student_login`
--
ALTER TABLE `student_login`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teacherdepartments`
--
ALTER TABLE `teacherdepartments`
  MODIFY `TDId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `batch`
--
ALTER TABLE `batch`
  ADD CONSTRAINT `batch_ibfk_1` FOREIGN KEY (`ClassId`) REFERENCES `classes` (`classId`),
  ADD CONSTRAINT `batch_ibfk_2` FOREIGN KEY (`CourseId`) REFERENCES `courses` (`CourseId`),
  ADD CONSTRAINT `batch_ibfk_3` FOREIGN KEY (`DeptId`) REFERENCES `departments` (`DepartmentId`);

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`DeptId`) REFERENCES `departments` (`DepartmentId`);

--
-- Constraints for table `courseteachermapping`
--
ALTER TABLE `courseteachermapping`
  ADD CONSTRAINT `courseteachermapping_ibfk_1` FOREIGN KEY (`AcadId`) REFERENCES `academicyears` (`academicYearId`),
  ADD CONSTRAINT `courseteachermapping_ibfk_2` FOREIGN KEY (`BatchId`) REFERENCES `batch` (`batchId`),
  ADD CONSTRAINT `courseteachermapping_ibfk_3` FOREIGN KEY (`ClassId`) REFERENCES `classes` (`classId`),
  ADD CONSTRAINT `courseteachermapping_ibfk_4` FOREIGN KEY (`CourseId`) REFERENCES `courses` (`CourseId`),
  ADD CONSTRAINT `courseteachermapping_ibfk_5` FOREIGN KEY (`DeptId`) REFERENCES `departments` (`DepartmentId`),
  ADD CONSTRAINT `courseteachermapping_ibfk_6` FOREIGN KEY (`DivisionId`) REFERENCES `divisions` (`DivisionId`);

--
-- Constraints for table `divisions`
--
ALTER TABLE `divisions`
  ADD CONSTRAINT `divisions_ibfk_1` FOREIGN KEY (`AcadId`) REFERENCES `academicyears` (`academicYearId`),
  ADD CONSTRAINT `divisions_ibfk_2` FOREIGN KEY (`ClassId`) REFERENCES `classes` (`classId`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`BatchId`) REFERENCES `batch` (`batchId`),
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`ClassId`) REFERENCES `classes` (`classId`),
  ADD CONSTRAINT `students_ibfk_3` FOREIGN KEY (`DeptId`) REFERENCES `departments` (`DepartmentId`),
  ADD CONSTRAINT `students_ibfk_4` FOREIGN KEY (`DivisionId`) REFERENCES `divisions` (`DivisionId`);

--
-- Constraints for table `student_login`
--
ALTER TABLE `student_login`
  ADD CONSTRAINT `student_login_ibfk_1` FOREIGN KEY (`std_id`) REFERENCES `students` (`RegistrationNumber`);

--
-- Constraints for table `teacherdepartments`
--
ALTER TABLE `teacherdepartments`
  ADD CONSTRAINT `teacherdepartments_ibfk_1` FOREIGN KEY (`DeptId`) REFERENCES `departments` (`DepartmentId`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`DeptId`) REFERENCES `departments` (`DepartmentId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
