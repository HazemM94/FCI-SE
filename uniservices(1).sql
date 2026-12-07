-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 08:17 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uniservices`
--

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`, `created_at`) VALUES
(1, 'General', '2026-11-24 00:36:47'),
(2, 'Bio', '2026-11-24 00:36:47'),
(3, 'Cyber Security', '2026-11-24 00:36:47'),
(4, 'Information Technology', '2026-11-24 00:36:47'),
(5, 'Information System', '2026-11-24 00:36:47'),
(6, 'Computer Science', '2026-11-24 00:36:47'),
(7, 'Test Department', '2026-11-24 01:49:30');

-- --------------------------------------------------------

--
-- Table structure for table `request_status_history`
--

CREATE TABLE `request_status_history` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `changed_by_user_id` int(11) DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT current_timestamp(),
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `request_status_history`
--

INSERT INTO `request_status_history` (`id`, `request_id`, `status`, `changed_by_user_id`, `changed_at`, `note`) VALUES
(1, 1, 'Processing', NULL, '2026-11-17 16:11:30', 'Initial recorded status'),
(2, 2, 'Completed', NULL, '2026-11-17 19:01:59', 'Initial recorded status'),
(4, 3, 'Pending', NULL, '2026-11-24 00:48:15', 'تم إنشاء الطلب وتسجيل حالته الأولية'),
(5, 3, 'Processing', 2, '2026-11-24 00:55:42', 'تم تحديث حالة الطلب بواسطة موظف شؤون الطلاب'),
(6, 4, 'Pending', NULL, '2026-11-27 19:38:18', 'تم إنشاء الطلب وتسجيل حالته الأولية');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `description`, `is_active`, `created_at`) VALUES
(1, 'شهادة قيد', NULL, 1, '2026-11-24 00:36:47'),
(2, 'حساب المعدل التراكمي', NULL, 1, '2026-11-24 00:36:47'),
(4, 'بيان درجات', NULL, 1, '2026-11-24 00:44:20'),
(5, 'شهادة تخرج', NULL, 1, '2026-11-24 00:44:20'),
(6, 'إفادة بالموقف من التجنيد', NULL, 1, '2026-11-24 00:44:20'),
(7, 'تحويل قسم', NULL, 1, '2026-11-24 00:44:20'),
(8, 'خدمات أخرى', NULL, 1, '2026-11-24 00:44:20'),
(11, 'خدمه تجربيه', 'للتجربه', 1, '2026-11-24 01:52:59');

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_type` varchar(100) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `status` enum('Pending','Processing','Ready for Pickup','Completed','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`id`, `user_id`, `service_type`, `service_id`, `details`, `status`, `created_at`) VALUES
(1, 1, 'شهادة قيد', 1, 'طلب استخراج شهاده قيد', 'Processing', '2026-11-17 16:11:30'),
(2, 3, 'حساب المعدل التراكمي', 2, 'بي', 'Completed', '2026-11-17 19:01:59'),
(3, 3, 'شهادة قيد', 1, 'طلب تجريبي', 'Processing', '2026-11-24 00:48:15'),
(4, 3, 'تحويل قسم', 7, 'OOO', 'Pending', '2026-11-27 19:38:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('student','employee','doctor','assistant','admin') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `study_year` enum('الأولى','الثانية','الثالثة','الرابعة') DEFAULT NULL,
  `department` enum('General','Bio','Cyber Security','Information Technology','Information System','Computer Science') DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `user_type`, `created_at`, `study_year`, `department`, `department_id`) VALUES
(1, 'احمد محمد', '123456', '$2y$12$dXYBUOtn5rowm1M/euGQvO5QQS6/0su6uMnf7lFkc2GgCPWF9Y.TW', 'student', '2026-11-17 15:51:28', NULL, NULL, NULL),
(2, 'اسر علي', '7000', '$2y$12$s2HFCO8/1lX5Sm/90qYZOer5dJPIAB8ZjRYWd0iIW4elwx8F/p6Uq', 'employee', '2026-11-17 16:21:44', NULL, NULL, NULL),
(3, 'مريم علاء', '555', '$2y$12$rQcNKDF/8wirgC3Xvs5ml.pnT6jJPy2BFP9hjZjQ6BWeMNNJwzucW', 'student', '2026-11-17 17:26:13', 'الثالثة', 'General', 1),
(4, 'محمد يوسف', '2006', '$2y$12$700waeJ7cpabXZBVwLaPIedQXu0wn.h7o/7HA4Typ3/t82GIXc3Su', 'student', '2026-11-20 23:14:49', 'الرابعة', 'Computer Science', 6),
(5, 'نور محمد', '40', '$2y$12$iLu/WjgAZQ8kewzBSGiiDO732woncXA0vulIhWgHf6WkNYbHBIDoi', 'student', '2026-11-22 12:40:25', 'الثالثة', 'Information System', 5),
(6, 'مدير النظام', 'admin', '$2y$12$lm4jsWlIvx5MRATrezuVA.Zjmk07whQyuilrL/BzEce3gnmdR1Sma', 'admin', '2026-11-22 12:51:02', NULL, NULL, NULL),
(7, 'عبد الرازق', '11111111', '$2y$12$5JzgDX74FBPaych09xF6PuDsi5hjqozfHA6RIsdES4P7QLR8Ak6IK', 'employee', '2026-11-22 13:02:43', NULL, NULL, NULL),
(8, 'ملك', 'ملك', '$2y$12$MSnrCefRuRr3GH6qeziF/eCly06M8gnrPIZ0b/TqNcJIVIdhSfl6.', 'student', '2026-11-24 01:44:45', 'الأولى', NULL, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_department_name` (`department_name`);

--
-- Indexes for table `request_status_history`
--
ALTER TABLE `request_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_history_request_id` (`request_id`),
  ADD KEY `idx_history_user_id` (`changed_by_user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_service_name` (`service_name`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_requests_service_id` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_users_department_id` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `request_status_history`
--
ALTER TABLE `request_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `request_status_history`
--
ALTER TABLE `request_status_history`
  ADD CONSTRAINT `fk_history_request` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_history_user` FOREIGN KEY (`changed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `fk_requests_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `service_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
