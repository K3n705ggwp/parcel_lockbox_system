-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2025 at 06:28 PM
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
-- Database: `parcel_lockbox_system2`
--

-- --------------------------------------------------------

--
-- Table structure for table `deliveries`
--

CREATE TABLE `deliveries` (
  `id` varchar(50) NOT NULL,
  `lockbox_id` varchar(50) NOT NULL,
  `customer_id` varchar(50) NOT NULL,
  `pin` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `rider_name` varchar(100) NOT NULL,
  `rider_contact` varchar(20) NOT NULL,
  `company` varchar(100) NOT NULL,
  `status` enum('pending','delivered','canceled') NOT NULL DEFAULT 'pending',
  `delivery_method` enum('cod','paid') NOT NULL DEFAULT 'paid',
  `amount` decimal(10,2) DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deliveries`
--

INSERT INTO `deliveries` (`id`, `lockbox_id`, `customer_id`, `pin`, `created_at`, `delivered_at`, `rider_name`, `rider_contact`, `company`, `status`, `delivery_method`, `amount`, `updated_at`, `admin_id`) VALUES
('del001', 'lock001', 'cust001', '123456', '2025-06-10 06:49:18', '2025-06-10 06:49:18', 'Rider Mike', '09171234568', 'SpeedyShip', 'delivered', 'paid', 150.00, '2025-07-25 02:39:54', 'admin001'),
('del002', 'lock001', 'cust001', '654321', '2025-06-10 06:49:18', '2025-06-10 07:41:00', 'Rider Kate', '09179998888', 'ZoomXpress', 'delivered', 'cod', 299.99, '2025-07-25 02:40:17', 'admin001'),
('del011', 'lock001', 'cust001', '1111', '2025-07-25 07:36:25', '2025-07-25 07:36:25', 'Rider Alpha', '09170000001', 'LBC', 'delivered', 'cod', 200.00, '2025-07-25 07:36:25', 'admin001'),
('del012', 'lock001', 'cust001', '2222', '2025-07-25 07:36:25', NULL, 'Rider Beta', '09170000002', 'J&T', 'pending', 'paid', 0.00, '2025-07-25 07:36:25', 'admin001'),
('del013', 'lock001', 'cust001', '3333', '2025-07-25 07:36:25', '2025-07-25 07:36:25', 'Rider Gamma', '09170000003', 'Lalamove', 'delivered', 'cod', 180.00, '2025-07-25 07:36:25', 'admin001'),
('del014', 'lock001', 'cust001', '4444', '2025-07-25 07:36:25', NULL, 'Rider Delta', '09170000004', 'LBC', 'pending', 'cod', 150.00, '2025-07-25 07:36:25', 'admin001'),
('del015', 'lock001', 'cust001', '5555', '2025-07-25 07:36:25', '2025-07-25 07:36:25', 'Rider Echo', '09170000005', 'Grab', 'delivered', 'paid', 0.00, '2025-07-25 07:36:25', 'admin001'),
('del016', 'lock001', 'cust001', '6666', '2025-07-25 07:36:25', NULL, 'Rider Foxtrot', '09170000006', 'LBC', 'pending', 'cod', 210.00, '2025-07-25 07:36:25', 'admin001'),
('del017', 'lock001', 'cust001', '7777', '2025-07-25 07:36:25', '2025-07-25 07:36:25', 'Rider Golf', '09170000007', 'J&T', 'delivered', 'cod', 160.00, '2025-07-25 07:36:25', 'admin001'),
('del018', 'lock001', 'cust001', '8888', '2025-07-25 07:36:25', NULL, 'Rider Hotel', '09170000008', 'Lalamove', 'pending', 'paid', 0.00, '2025-07-25 07:36:25', 'admin001'),
('del019', 'lock001', 'cust001', '9999', '2025-07-25 07:36:25', '2025-07-25 07:36:25', 'Rider India', '09170000009', 'Grab', 'delivered', 'cod', 130.00, '2025-07-25 07:36:25', 'admin001'),
('del020', 'lock001', 'cust001', '0000', '2025-07-25 07:36:25', NULL, 'Rider Juliet', '09170000010', 'LBC', 'pending', 'cod', 170.00, '2025-07-25 07:36:25', 'admin001');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_companies`
--

CREATE TABLE `delivery_companies` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `avg_delivery_time_minutes` int(11) DEFAULT 0,
  `total_deliveries` int(11) DEFAULT 0,
  `on_time_percentage` decimal(5,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_companies`
--

INSERT INTO `delivery_companies` (`id`, `name`, `logo`, `avg_delivery_time_minutes`, `total_deliveries`, `on_time_percentage`, `created_at`, `updated_at`) VALUES
('comp001', 'SpeedyShip', 'https://example.com/logos/speedy.png', 45, 100, 92.50, '2025-06-10 06:49:46', '2025-06-10 06:49:46'),
('comp002', 'ZoomXpress', 'https://example.com/logos/zoom.png', 30, 50, 88.00, '2025-06-10 06:49:46', '2025-06-10 06:49:46');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_evidence`
--

CREATE TABLE `delivery_evidence` (
  `id` int(11) NOT NULL,
  `delivery_id` varchar(50) NOT NULL,
  `file_url` varchar(500) NOT NULL,
  `file_type` enum('image','video') DEFAULT 'image',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_evidence`
--

INSERT INTO `delivery_evidence` (`id`, `delivery_id`, `file_url`, `file_type`, `uploaded_at`) VALUES
(1, 'del001', 'http://localhost/lovable/images/1.png', 'image', '2025-06-10 06:49:35'),
(2, 'del001', 'http://localhost/lovable/images/2.png', 'video', '2025-06-10 06:49:35'),
(3, 'del002', 'http://localhost/lovable/images/3.png', 'image', '2025-06-10 06:49:35');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_logs`
--

CREATE TABLE `delivery_logs` (
  `id` varchar(50) NOT NULL,
  `rider_id` varchar(50) NOT NULL,
  `rider_name` varchar(100) NOT NULL,
  `lockbox_id` varchar(50) NOT NULL,
  `lockbox_location` varchar(255) NOT NULL,
  `delivery_date` date NOT NULL,
  `delivery_time` time NOT NULL,
  `day_of_week` varchar(10) NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_logs`
--

INSERT INTO `delivery_logs` (`id`, `rider_id`, `rider_name`, `lockbox_id`, `lockbox_location`, `delivery_date`, `delivery_time`, `day_of_week`, `comments`, `created_at`) VALUES
('log001', 'r001', 'Rider Mike', 'lock001', 'Lobby - Tower 1', '2025-06-10', '14:49:50', 'Tuesday', 'Delivered successfully.', '2025-06-10 06:49:50'),
('log002', 'r002', 'Rider Kate', 'lock001', 'Lobby - Tower 1', '2025-06-10', '14:49:50', 'Tuesday', 'Customer unavailable.', '2025-06-10 06:49:50');

-- --------------------------------------------------------

--
-- Table structure for table `lockboxes`
--

CREATE TABLE `lockboxes` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `status` enum('available','occupied','maintenance') NOT NULL DEFAULT 'available',
  `customer_id` varchar(50) DEFAULT NULL,
  `last_connected` timestamp NULL DEFAULT NULL,
  `serial_number` varchar(100) NOT NULL,
  `wifi_status` enum('online','offline') DEFAULT 'offline',
  `battery_level` int(11) DEFAULT 0 CHECK (`battery_level` >= 0 and `battery_level` <= 100),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lockboxes`
--

INSERT INTO `lockboxes` (`id`, `name`, `location`, `status`, `customer_id`, `last_connected`, `serial_number`, `wifi_status`, `battery_level`, `created_at`, `updated_at`, `admin_id`) VALUES
('lock001', 'Lockbox A', 'Lobby - Tower 1', 'available', 'cust001', '2025-06-10 06:49:13', 'SN-001', 'online', 85, '2025-06-10 06:49:13', '2025-07-25 02:36:33', 'admin001'),
('lock002', 'Lockbox B', 'Basement - Zone 2', 'available', NULL, NULL, 'SN-002', 'offline', 20, '2025-06-10 06:49:13', '2025-07-25 02:51:32', 'admin001'),
('lock003', 'Lockbox C', 'Reception Desk', 'maintenance', NULL, NULL, 'SN-003', 'offline', 20, '2025-06-10 06:49:13', '2025-07-25 02:35:29', 'admin001'),
('lock972', 'Lockbox S', 'wwew', 'available', NULL, NULL, '12312', 'offline', 100, '2025-06-20 01:57:15', '2025-07-25 03:02:46', 'admin001');

-- --------------------------------------------------------

--
-- Table structure for table `rental_requests`
--

CREATE TABLE `rental_requests` (
  `id` varchar(50) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `lockbox_id` varchar(50) NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` varchar(50) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_requests`
--

INSERT INTO `rental_requests` (`id`, `user_id`, `lockbox_id`, `request_date`, `status`, `approved_by`, `approved_at`, `notes`) VALUES
('', 'cust001', 'lock002', '2025-06-13 13:41:21', 'pending', NULL, NULL, NULL),
('req001', 'cust001', 'lock002', '2025-06-10 06:49:42', 'approved', 'admin001', '2025-06-10 06:49:42', 'Approved for 3 months'),
('req002', 'cust001', 'lock003', '2025-06-10 06:49:42', 'pending', NULL, NULL, 'Waiting for maintenance to finish');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `avatar` varchar(255) DEFAULT NULL,
  `rent_start` date DEFAULT NULL,
  `rent_end` date DEFAULT NULL,
  `rent_paid` tinyint(1) DEFAULT 0,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `landlord` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `avatar`, `rent_start`, `rent_end`, `rent_paid`, `address`, `phone`, `created_at`, `updated_at`, `landlord`) VALUES
('', 'admin2', 'admin2@example.com', 'admin', 'admin', NULL, NULL, NULL, 0, NULL, NULL, '2025-07-25 07:06:27', '2025-07-25 07:06:27', NULL),
('1', 'admin', 'admin', 'admin', 'admin', NULL, NULL, NULL, 0, NULL, NULL, '2025-08-19 04:16:50', '2025-08-19 04:16:50', NULL),
('admin001', 'Alice Admin', 'admin@example.com', 'adminpass', 'admin', NULL, NULL, NULL, 0, 'Office 9, HQ Building', '09998887766', '2025-06-10 06:49:07', '2025-06-10 06:49:07', NULL),
('cust001', 'John Doe', 'customer@example.com', 'password123', 'customer', NULL, '2025-01-01', '2025-12-31', 1, '123 Elm Street', '09171234567', '2025-06-10 06:49:07', '2025-07-19 07:28:51', 'admin001'),
('user123', 'Juan Dela Cruz', 'juan@example.com', 'hashed_password_here', 'customer', NULL, '2025-07-01', '2025-07-31', 1, NULL, NULL, '2025-07-25 02:47:24', '2025-07-25 02:47:24', 'admin001'),
('usr672', 'ryan putong', 'ryan@putyong.com', 'putyongsiryan', 'admin', '', NULL, NULL, 0, NULL, '121212', '2025-08-19 04:30:28', '2025-08-19 04:30:28', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_deliveries_status` (`status`),
  ADD KEY `idx_deliveries_lockbox` (`lockbox_id`),
  ADD KEY `idx_deliveries_customer` (`customer_id`),
  ADD KEY `idx_deliveries_created` (`created_at`);

--
-- Indexes for table `delivery_companies`
--
ALTER TABLE `delivery_companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `delivery_evidence`
--
ALTER TABLE `delivery_evidence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `delivery_id` (`delivery_id`);

--
-- Indexes for table `delivery_logs`
--
ALTER TABLE `delivery_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lockbox_id` (`lockbox_id`),
  ADD KEY `idx_delivery_logs_date` (`delivery_date`),
  ADD KEY `idx_delivery_logs_rider` (`rider_id`);

--
-- Indexes for table `lockboxes`
--
ALTER TABLE `lockboxes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`),
  ADD KEY `idx_lockboxes_status` (`status`),
  ADD KEY `idx_lockboxes_customer` (`customer_id`);

--
-- Indexes for table `rental_requests`
--
ALTER TABLE `rental_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `lockbox_id` (`lockbox_id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_rental_requests_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `delivery_evidence`
--
ALTER TABLE `delivery_evidence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD CONSTRAINT `deliveries_ibfk_1` FOREIGN KEY (`lockbox_id`) REFERENCES `lockboxes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deliveries_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `delivery_evidence`
--
ALTER TABLE `delivery_evidence`
  ADD CONSTRAINT `delivery_evidence_ibfk_1` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `delivery_logs`
--
ALTER TABLE `delivery_logs`
  ADD CONSTRAINT `delivery_logs_ibfk_1` FOREIGN KEY (`lockbox_id`) REFERENCES `lockboxes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lockboxes`
--
ALTER TABLE `lockboxes`
  ADD CONSTRAINT `lockboxes_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rental_requests`
--
ALTER TABLE `rental_requests`
  ADD CONSTRAINT `rental_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rental_requests_ibfk_2` FOREIGN KEY (`lockbox_id`) REFERENCES `lockboxes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rental_requests_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
