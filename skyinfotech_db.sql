-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 09:20 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `skyinfotech_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `reset_token`, `token_expiry`, `created_at`) VALUES
(2, 'admin', '$2y$10$S0DKmSpRP2ioSyjI5gfeMu1nW/8bANVEBjDkU47rdKAOggN12eKiW', 'skyinfotech252@gmail.com', 'b9cd967a3886c0fc5c1f3f4dc8b97906501d26773280b35e531216d2fb6fa5b81dc1fedd099364930a5f72e427cc5f3379a7', '2025-12-09 18:01:51', '2025-12-07 16:42:17');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `excerpt` text DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `author` varchar(100) DEFAULT 'Admin',
  `status` enum('published','draft') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `content`, `excerpt`, `image_path`, `author`, `status`, `created_at`, `updated_at`) VALUES
(3, 'AI and Machine Learning ', 'In today&rsquo;s digital age, Artificial Intelligence (AI)and Machine Learning (ML) are no longer just buzzwords they are powerful technologies transforming the way we live, work, and learn. From smartphones and smart homes to healthcare and education, AI and ML are driving innovation across every sector.\r\n', 'In today&rsquo;s digital age, Artificial Intelligence (AI)and Machine Learning (ML) are no longer just buzzwords they are powerful technologies transforming the way we live, work, and learn. From smar', 'uploads/blogs/blog_1765080568_6934fdf854da1.jpeg', 'admin', 'published', '2025-12-07 04:09:28', '2025-12-07 04:13:54'),
(5, 'Computer Networks: The Digital Nervous System of Modern Technology', '<p><a href=\"https://www.google.com/search?sca_esv=44ef909211c6f503&amp;rlz=1C1CHBF_enNP1095NP1095&amp;udm=2&amp;fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ1Y6MJ25_tmWITc7uy4KIeoJTKjrFjVxydQWqI2NcOhYPURIv2wPgv_w_sE_0Sc6QqqU7k8cSQndc5mTXCIWHa5VI1yMxIvn_0W11438Uhn2FtvOzEY8QD5zljxnfnLJcerkNklwIaVH5dA15YGPkIL3HMvDENBb9w51DBbqf3wpselKD9Cvy_MFAED_zUkx6Ti1wDg&amp;q=computer+network+image&amp;sa=X&amp;ved=2ahUKEwiege6l8rCRAxUGcmwGHa4RAXUQtKgLegQIFBAB&amp;biw=1280&amp;bih=585&amp;dpr=1.5#sv=CAMSVhoyKhBlLUx6SldaQXJiZGFzSEpNMg5MekpXWkFyYmRhc0hKTToONUlqSFJTY1dKRVlobk0gBCocCgZtb3NhaWMSEGUtTHpKV1pBcmJkYXNISk0YADABGAcgipTm4AcwAkoKCAIQAhgBIAIoAQ\" target=\"_blank\"><img alt=\"\" src=\"https://www.google.com/search?sca_esv=44ef909211c6f503&amp;rlz=1C1CHBF_enNP1095NP1095&amp;udm=2&amp;fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ1Y6MJ25_tmWITc7uy4KIeoJTKjrFjVxydQWqI2NcOhYPURIv2wPgv_w_sE_0Sc6QqqU7k8cSQndc5mTXCIWHa5VI1yMxIvn_0W11438Uhn2FtvOzEY8QD5zljxnfnLJcerkNklwIaVH5dA15YGPkIL3HMvDENBb9w51DBbqf3wpselKD9Cvy_MFAED_zUkx6Ti1wDg&amp;q=computer+network+image&amp;sa=X&amp;ved=2ahUKEwiege6l8rCRAxUGcmwGHa4RAXUQtKgLegQIFBAB&amp;biw=1280&amp;bih=585&amp;dpr=1.5#sv=CAMSVhoyKhBlLUx6SldaQXJiZGFzSEpNMg5MekpXWkFyYmRhc0hKTToONUlqSFJTY1dKRVlobk0gBCocCgZtb3NhaWMSEGUtTHpKV1pBcmJkYXNISk0YADABGAcgipTm4AcwAkoKCAIQAhgBIAIoAQ\" /></a></p>\r\n', 'In today\'s interconnected world, computer networks have become as essential as electricity and running water. From sending a simple WhatsApp message to streaming high-definition videos on Netflix, every digital interaction we have relies on complex networks working behind the scenes. Let\'s explore what computer networks are, how they work, and why they\'re crucial for our digital lives.', 'uploads/blogs/blog_1765296717_69384a4d5c49d.jpeg', 'admin', 'published', '2025-12-09 16:11:57', '2025-12-09 16:12:15');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Raju', 'skyinfotech252@gmail.com', 'Leave', 'i want leave', '2025-12-06 14:38:36'),
(2, '', '', '', '', '2025-12-06 14:38:36'),
(4, 'Diyan Thanait', 'skyinfotech252@gmail.com', 'Leave', 'hi this is test', '2025-12-06 14:40:44');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `icon`) VALUES
(1, 'Data Science with Python', 'This is 3 Month course. You will get hance on experience in both practical and theoritically.', 'fa-sharp fa-solid fa-eye'),
(3, 'Computer Basic', 'Computer Basic Cource including graphic desiging', 'fas fa-computer'),
(4, 'AI/ML', 'Artifical Intelligent and Machine Learning , it is 6 month course. ', 'fas fa-computer'),
(5, 'PHP', 'PHP ', 'fas fa-computer'),
(6, 'Programming C#', 'Visual Programmin \r\nIn this programming language you can create mobile app, website, desktop application ', 'fas fa-keyboard');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `course_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `education` varchar(100) DEFAULT NULL,
  `previous_experience` text DEFAULT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','contacted','enrolled','rejected') DEFAULT 'pending',
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `full_name`, `email`, `phone`, `address`, `course_id`, `course_name`, `education`, `previous_experience`, `enrollment_date`, `status`, `message`, `created_at`) VALUES
(3, 'rahul', 'skyinfotech252@gmail.com', '9847270265', 'Madhyabindu-10, Aarungkhola', 3, 'Computer Basic', 'Intermediate', 'no', '2025-12-08 08:54:11', 'pending', 'no', '2025-12-08 08:54:11'),
(4, 'rahul', 'skyinfotech252@gmail.com', '9847270265', 'Madhyabindu-10, Aarungkhola', 3, 'Computer Basic', 'Intermediate', 'no', '2025-12-08 08:56:44', 'pending', 'no', '2025-12-08 08:56:44');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image` varchar(200) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image`, `title`) VALUES
(5, 'gallery_1765295107_69384403b2517.jpeg', 'learning programming'),
(6, 'gallery_1765295131_6938441bda5be.jpeg', 'Learning Computer'),
(7, 'gallery_1765295154_693844325f975.jpeg', 'Basic Course class'),
(8, 'gallery_1765295199_6938445f6bf09.jpeg', 'Learning Network'),
(10, 'gallery_1765295822_693846ceeb758.jpeg', 'Free time');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
