-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 02:28 PM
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
-- Database: `jongohub`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `action` varchar(20) NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` int(11) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `record_id`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(72, NULL, 'LOGIN_FAIL', 'auth', NULL, 'Failed login attempt for email: admin@jongohub.com', '::1', '2026-04-25 18:41:27', '2026-04-25 18:41:27'),
(73, NULL, 'LOGIN_FAIL', 'auth', NULL, 'Failed login attempt for email: randolphyufenyuy@gmail.com', '::1', '2026-04-25 18:47:43', '2026-04-25 18:47:43'),
(74, NULL, 'LOGIN_FAIL', 'auth', NULL, 'Failed login attempt for email: randolphyufenyuy@gmail.com', '::1', '2026-04-25 18:48:32', '2026-04-25 18:48:32'),
(75, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-25 18:59:05', '2026-04-25 18:59:05'),
(76, 6, 'UPDATE', 'profile', 6, 'Admin updated their profile.', '::1', '2026-04-25 19:22:11', '2026-04-25 19:22:11'),
(77, 6, 'UPDATE', 'profile', 6, 'Admin updated their profile.', '::1', '2026-04-25 19:23:18', '2026-04-25 19:23:18'),
(78, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-25 20:07:59', '2026-04-25 20:07:59'),
(79, 6, 'CREATE', 'departments', 1, 'Created department: Marketing', '::1', '2026-04-25 20:22:46', '2026-04-25 20:22:46'),
(80, 6, 'UPDATE', 'profile', 6, 'Admin updated their profile.', '::1', '2026-04-25 20:28:55', '2026-04-25 20:28:55'),
(81, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-25 20:29:03', '2026-04-25 20:29:03'),
(82, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-25 20:29:25', '2026-04-25 20:29:25'),
(83, 6, 'CREATE', 'departments', 2, 'Created department: Front-End', '::1', '2026-04-25 20:30:06', '2026-04-25 20:30:06'),
(84, 6, 'CREATE', 'users', 7, 'Created user: Randolph', '::1', '2026-04-25 20:30:57', '2026-04-25 20:30:57'),
(85, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-25 20:31:13', '2026-04-25 20:31:13'),
(86, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-25 20:31:33', '2026-04-25 20:31:33'),
(87, 7, 'LOGOUT', 'auth', NULL, 'Randolph logged out.', '::1', '2026-04-25 20:36:28', '2026-04-25 20:36:28'),
(88, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-25 20:36:52', '2026-04-25 20:36:52'),
(89, 7, 'LOGOUT', 'auth', NULL, 'Randolph logged out.', '::1', '2026-04-25 20:43:08', '2026-04-25 20:43:08'),
(90, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-25 20:43:20', '2026-04-25 20:43:20'),
(91, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-26 07:01:53', '2026-04-26 07:01:53'),
(92, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-26 07:04:45', '2026-04-26 07:04:45'),
(93, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-26 07:05:00', '2026-04-26 07:05:00'),
(94, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-26 15:20:15', '2026-04-26 15:20:15'),
(95, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-26 15:21:15', '2026-04-26 15:21:15'),
(96, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-26 15:21:31', '2026-04-26 15:21:31'),
(97, 7, 'LOGOUT', 'auth', NULL, 'Randolph logged out.', '::1', '2026-04-26 15:57:37', '2026-04-26 15:57:37'),
(98, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-26 15:57:51', '2026-04-26 15:57:51'),
(99, 6, 'DELETE', 'users', 5, 'Deleted user: Randolph Yufenyuy', '::1', '2026-04-26 16:24:54', '2026-04-26 16:24:54'),
(100, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-26 16:42:01', '2026-04-26 16:42:01'),
(101, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-26 16:42:21', '2026-04-26 16:42:21'),
(102, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-26 16:42:45', '2026-04-26 16:42:45'),
(103, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-26 16:43:22', '2026-04-26 16:43:22'),
(104, 7, 'LOGOUT', 'auth', NULL, 'Randolph logged out.', '::1', '2026-04-26 16:43:36', '2026-04-26 16:43:36'),
(105, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-04-27 14:32:02', '2026-04-27 14:32:02'),
(106, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-04-27 14:32:46', '2026-04-27 14:32:46'),
(107, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-27 14:33:05', '2026-04-27 14:33:05'),
(108, 7, 'CREATE', 'users', 8, 'Created user: Deshanel', '::1', '2026-04-27 14:34:43', '2026-04-27 14:34:43'),
(109, 7, 'LOGOUT', 'auth', NULL, 'Randolph logged out.', '::1', '2026-04-27 14:35:04', '2026-04-27 14:35:04'),
(110, 8, 'LOGIN', 'auth', NULL, 'Deshanel logged in.', '::1', '2026-04-27 14:35:21', '2026-04-27 14:35:21'),
(111, 8, 'LOGOUT', 'auth', NULL, 'Deshanel logged out.', '::1', '2026-04-27 14:37:04', '2026-04-27 14:37:04'),
(112, 8, 'LOGIN', 'auth', NULL, 'Deshanel logged in.', '::1', '2026-04-27 15:18:11', '2026-04-27 15:18:11'),
(113, 7, 'LOGIN', 'auth', NULL, 'Randolph logged in.', '::1', '2026-04-27 15:18:55', '2026-04-27 15:18:55'),
(114, 7, 'LOGOUT', 'auth', NULL, 'Randolph logged out.', '::1', '2026-04-27 15:19:01', '2026-04-27 15:19:01'),
(115, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-05-02 12:22:03', '2026-05-02 12:22:03'),
(116, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-05-02 12:22:44', '2026-05-02 12:22:44'),
(117, NULL, 'LOGIN_FAIL', 'auth', NULL, 'Failed login attempt for email: deschanel@gmail.com', '::1', '2026-05-02 12:23:02', '2026-05-02 12:23:02'),
(118, NULL, 'LOGIN_FAIL', 'auth', NULL, 'Failed login attempt for email: finance@gmail.com', '::1', '2026-05-02 12:23:24', '2026-05-02 12:23:24'),
(119, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-05-02 12:23:41', '2026-05-02 12:23:41'),
(120, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-05-02 12:24:06', '2026-05-02 12:24:06'),
(121, 8, 'LOGIN_FAIL', 'auth', NULL, 'Failed login attempt for email: deshanel@gmail.com', '::1', '2026-05-02 12:24:21', '2026-05-02 12:24:21'),
(122, 6, 'LOGIN', 'auth', NULL, 'Randolph Yufenyuy logged in.', '::1', '2026-05-02 12:24:38', '2026-05-02 12:24:38'),
(123, 6, 'CREATE', 'users', 9, 'Created user: Test Brad', '::1', '2026-05-02 12:25:39', '2026-05-02 12:25:39'),
(124, 6, 'LOGOUT', 'auth', NULL, 'Randolph Yufenyuy logged out.', '::1', '2026-05-02 12:25:48', '2026-05-02 12:25:48'),
(125, 9, 'LOGIN', 'auth', NULL, 'Test Brad logged in.', '::1', '2026-05-02 12:26:24', '2026-05-02 12:26:24'),
(126, 9, 'LOGOUT', 'auth', NULL, 'Test Brad logged out.', '::1', '2026-05-02 12:27:16', '2026-05-02 12:27:16');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int(11) UNSIGNED NOT NULL,
  `sender_id` int(11) UNSIGNED NOT NULL,
  `receiver_id` int(11) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) UNSIGNED NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_by` int(11) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Marketing', '2026-04-25 20:22:46', '2026-04-25 20:22:46'),
(2, 'Front-End', '2026-04-25 20:30:06', '2026-04-25 20:30:06');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) UNSIGNED NOT NULL,
  `sender_id` int(11) UNSIGNED NOT NULL,
  `receiver_id` int(11) UNSIGNED DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `is_broadcast` tinyint(1) NOT NULL DEFAULT 0,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(9, '2024-01-01-000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1777145684, 1),
(10, '2024-01-01-000002', 'App\\Database\\Migrations\\CreateContactsTable', 'default', 'App', 1777145684, 1),
(11, '2024-01-01-000003', 'App\\Database\\Migrations\\CreateMessagesTable', 'default', 'App', 1777145684, 1),
(12, '2024-01-01-000004', 'App\\Database\\Migrations\\CreateNotificationsTable', 'default', 'App', 1777145684, 1),
(13, '2024-01-01-000005', 'App\\Database\\Migrations\\CreateChatsTable', 'default', 'App', 1777145684, 1),
(14, '2024-01-01-000006', 'App\\Database\\Migrations\\CreateAuditLogsTable', 'default', 'App', 1777145684, 1),
(15, '2024-01-01-000007', 'App\\Database\\Migrations\\AddAddressToUsers', 'default', 'App', 1777256124, 2),
(16, '2024-01-01-000008', 'App\\Database\\Migrations\\CreateNotificationDismissalsTable', 'default', 'App', 1777256124, 2),
(17, '2024-01-01-000009', 'App\\Database\\Migrations\\CreateDepartmentsTable', 'default', 'App', 1777256124, 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_dismissals`
--

CREATE TABLE `notification_dismissals` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `notification_id` int(11) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `department`, `avatar`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'Randolph Yufenyuy', 'randolphyufenyuy@gmail.com', '$2y$10$jGhmaop7ZShMTNVxE.mvNO/ETjG0lfVWZsUwffHrlg/ZdX7GQst1i', 'admin', '680532180', 'Molyko South', 'Marketing', '1777144931_f42b9e91624b611c05e6.jpg', 1, '2026-04-25 18:57:26', '2026-04-25 20:28:55'),
(7, 'Randolph', 'akijikarandolphy@gmail.com', '$2y$10$MWKrB/CrMwFkRePECAavNuJjRpC8jDNTgNCG0EmWPKICOEt3HEtOW', 'admin', '670245512', 'Buea Mile 18', 'Front-End', '1777149448_c23af414612865dfba2a.jpg', 1, '2026-04-25 20:30:56', '2026-04-26 15:22:30'),
(8, 'Deshanel', 'deshanel@gmail.com', '$2y$10$kAhzf7qt6NzyWWwrPEU6f.QeYDN6PLctB8nJTUi9TaEaPtGmgbqfy', 'user', '670245512', NULL, 'Front-End', NULL, 1, '2026-04-27 14:34:43', '2026-04-27 14:34:43'),
(9, 'Test Brad', 'testbrad@gmail.com', '$2y$10$L8Z7qgy3ySYozV.2UqIGc./nWLPOsYhhISOV5tKNK5wVSpFn8vzGm', 'user', NULL, NULL, 'Marketing', '1777724828_4d7bf42df7ff71c7545f.png', 1, '2026-05-02 12:25:38', '2026-05-02 12:27:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `action` (`action`),
  ADD KEY `module` (`module`),
  ADD KEY `record_id` (`record_id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `sender_id_receiver_id` (`sender_id`,`receiver_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `first_name_last_name` (`first_name`,`last_name`),
  ADD KEY `department` (`department`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_name` (`name`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `is_read` (`is_read`);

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
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_read` (`is_read`);

--
-- Indexes for table `notification_dismissals`
--
ALTER TABLE `notification_dismissals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id_notification_id` (`user_id`,`notification_id`),
  ADD KEY `notification_dismissals_notification_id_foreign` (`notification_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notification_dismissals`
--
ALTER TABLE `notification_dismissals`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `chats_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chats_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notification_dismissals`
--
ALTER TABLE `notification_dismissals`
  ADD CONSTRAINT `notification_dismissals_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `notification_dismissals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
