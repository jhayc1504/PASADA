-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 12:25 AM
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
-- Database: `pasada_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `commuter_id` int(11) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `dropoff_location` varchar(255) NOT NULL,
  `passenger_type` enum('regular','student','pwd','senior') DEFAULT 'regular',
  `num_commuters` int(11) DEFAULT 1,
  `fare` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','accepted','ongoing','completed','cancelled','rejected') DEFAULT 'pending',
  `payment_method` varchar(20) DEFAULT 'cash',
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `accepted_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `commuter_id`, `driver_id`, `pickup_location`, `dropoff_location`, `passenger_type`, `fare`, `status`, `payment_method`, `payment_status`, `created_at`, `accepted_at`, `completed_at`) VALUES
(1, 4, 2, 'SM City Taguig', 'BGC High Street', 'student', 20.00, 'completed', 'cash', 'paid', '2025-10-19 05:00:00', '2025-10-19 05:02:00', '2025-10-19 05:25:00'),
(2, 5, 3, 'Market Market', 'Venice Piazza', 'pwd', 15.00, 'ongoing', 'cash', 'pending', '2025-10-19 06:00:00', '2025-10-19 06:03:00', NULL),
(3, 4, NULL, 'Ayala Malls', 'Uptown Mall', 'regular', NULL, 'pending', 'cash', 'pending', '2025-10-19 07:00:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `driver_info`
--

CREATE TABLE `driver_info` (
  `driver_info_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `plate_number` varchar(20) DEFAULT NULL,
  `vehicle_model` varchar(100) DEFAULT NULL,
  `availability` enum('available','busy','offline') DEFAULT 'offline',
  `rating` decimal(3,2) DEFAULT 5.00,
  `total_rides` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver_info`
--

INSERT INTO `driver_info` (`driver_info_id`, `user_id`, `license_number`, `vehicle_type`, `plate_number`, `vehicle_model`, `availability`, `rating`, `total_rides`) VALUES
(1, 2, 'D01-12-345678', 'Tricycle', 'ABC 1234', 'Honda TMX', 'available', 4.85, 45),
(2, 3, 'D01-13-567890', 'Car', 'XYZ 5678', 'Toyota Vios', 'available', 4.92, 78);

-- --------------------------------------------------------

--
-- Table structure for table `fare_rates`
--

CREATE TABLE `fare_rates` (
  `rate_id` int(11) NOT NULL,
  `passenger_type` varchar(50) NOT NULL,
  `base_fare` decimal(10,2) NOT NULL,
  `per_km_rate` decimal(10,2) DEFAULT 0.00,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fare_rates`
--

INSERT INTO `fare_rates` (`rate_id`, `passenger_type`, `base_fare`, `per_km_rate`, `description`, `created_at`, `updated_at`) VALUES
(1, 'regular', 50.00, 10.00, 'Standard fare for regular passengers', '2025-10-19 21:40:59', '2025-10-19 21:40:59'),
(2, 'student', 20.00, 8.00, 'Discounted fare for students with valid ID', '2025-10-19 21:40:59', '2025-10-19 21:40:59'),
(3, 'pwd', 15.00, 6.00, 'Special fare for Persons with Disability', '2025-10-19 21:40:59', '2025-10-19 21:40:59'),
(4, 'senior', 15.00, 6.00, 'Discounted fare for senior citizens (60+)', '2025-10-19 21:40:59', '2025-10-19 21:40:59');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `booking_id`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 2, 1, 'New booking request from Pedro Garcia', 'booking_request', 1, '2025-10-19 05:00:00'),
(2, 4, 1, 'Your booking has been accepted by Juan Cruz', 'booking_accepted', 1, '2025-10-19 05:02:00'),
(3, 3, 2, 'New booking request from Ana Reyes', 'booking_request', 1, '2025-10-19 06:00:00'),
(4, 5, 2, 'Your booking has been accepted by Maria Santos', 'booking_accepted', 1, '2025-10-19 06:03:00');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `driver_rating` int(11) DEFAULT NULL CHECK (`driver_rating` >= 1 and `driver_rating` <= 5),
  `commuter_rating` int(11) DEFAULT NULL CHECK (`commuter_rating` >= 1 and `commuter_rating` <= 5),
  `driver_comment` text DEFAULT NULL,
  `commuter_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `booking_id`, `driver_rating`, `commuter_rating`, `driver_comment`, `commuter_comment`, `created_at`) VALUES
(1, 1, 5, 5, 'Great passenger!', 'Excellent driver!', '2025-10-19 05:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('admin','driver','commuter') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `country` varchar(50) DEFAULT 'Philippines',
  `province` varchar(50) DEFAULT 'Ilocos Norte',
  `city` varchar(50) DEFAULT 'Laoag City',
  `barangay` varchar(100) DEFAULT NULL,
  `street` varchar(255) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `user_type`, `status`, `country`, `province`, `city`, `barangay`, `street`, `photo`, `created_at`) VALUES
(1, 'Admin', 'System', 'admin@pasada.com', '09123456789', 'admin', '$2y$12$DimudaY8CiwWwhmVgAC3D.zo1P6FwEkDCDLkeZ567vhCR8PjZrmrO', 'admin', 'active', 'Philippines', 'Ilocos Norte', 'Laoag City', NULL, NULL, NULL, '2025-10-19 00:00:00'),
(2, 'Juan', 'Cruz', 'juan@gmail.com', '09171234567', 'juan_driver', '$2y$12$DimudaY8CiwWwhmVgAC3D.zo1P6FwEkDCDLkeZ567vhCR8PjZrmrO', 'driver', 'active', 'Philippines', 'Ilocos Norte', 'Laoag City', NULL, NULL, NULL, '2025-10-19 01:00:00'),
(3, 'Maria', 'Santos', 'maria@gmail.com', '09181234567', 'maria_driver', '$2y$12$DimudaY8CiwWwhmVgAC3D.zo1P6FwEkDCDLkeZ567vhCR8PjZrmrO', 'driver', 'active', 'Philippines', 'Ilocos Norte', 'Laoag City', NULL, NULL, NULL, '2025-10-19 02:00:00'),
(4, 'Pedro', 'Garcia', 'pedro@gmail.com', '09191234567', 'pedro', '$2y$12$DimudaY8CiwWwhmVgAC3D.zo1P6FwEkDCDLkeZ567vhCR8PjZrmrO', 'commuter', 'active', 'Philippines', 'Ilocos Norte', 'Laoag City', NULL, NULL, NULL, '2025-10-19 03:00:00'),
(5, 'Ana', 'Reyes', 'ana@gmail.com', '09201234567', 'ana', '$2y$12$DimudaY8CiwWwhmVgAC3D.zo1P6FwEkDCDLkeZ567vhCR8PjZrmrO', 'commuter', 'active', 'Philippines', 'Ilocos Norte', 'Laoag City', NULL, NULL, NULL, '2025-10-19 04:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `commuter_id` (`commuter_id`),
  ADD KEY `driver_id` (`driver_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `driver_info`
--
ALTER TABLE `driver_info`
  ADD PRIMARY KEY (`driver_info_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `fare_rates`
--
ALTER TABLE `fare_rates`
  ADD PRIMARY KEY (`rate_id`),
  ADD UNIQUE KEY `passenger_type` (`passenger_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `driver_info`
--
ALTER TABLE `driver_info`
  MODIFY `driver_info_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fare_rates`
--
ALTER TABLE `fare_rates`
  MODIFY `rate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`commuter_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `driver_info`
--
ALTER TABLE `driver_info`
  ADD CONSTRAINT `driver_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
