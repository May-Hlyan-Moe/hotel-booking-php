-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 30, 2025 at 12:50 PM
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
-- Database: `hotel-booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) NOT NULL,
  `adminname` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `mypassword` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `adminname`, `email`, `mypassword`, `created_at`) VALUES
(1, 'may', 'may@gmail.com', '$2y$10$QuZOCUMGTWuNForLmmJI6uYSC5W1TNlWD2tJpuDYWwRbE018c8tQ6', '2025-08-26 06:36:06'),
(2, 'admin1', 'admin1@gmail.com', 'admin1', '2025-08-26 13:53:25'),
(3, 'admin2', 'admin2@gmail.com', '$2y$10$HI8ULXREdk2Q/24fJEuEAuElNPqeRk8Q15wN29nHQtZZLvmM4EXO2', '2025-08-26 13:55:01');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `check_in` varchar(200) NOT NULL,
  `check_out` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `phone_number` int(40) NOT NULL,
  `hotel_name` varchar(200) NOT NULL,
  `room_name` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL,
  `price_per_night` int(200) NOT NULL,
  `total_price` int(10) NOT NULL,
  `user_id` int(5) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `check_in`, `check_out`, `email`, `full_name`, `phone_number`, `hotel_name`, `room_name`, `status`, `price_per_night`, `total_price`, `user_id`, `created_at`) VALUES
(19, '8/13/2025', '8/15/2025', 'user2@example.com', 'user2', 1098765, ' Sheraton', 'Deluxe Room', 'Done', 0, 90, 5, '2025-08-23 08:33:32'),
(20, '9/6/2025', '9/9/2025', 'may@gmail.com', 'may', 987654321, 'Sheraton', 'Suite Room', 'Confirmed', 0, 600, 1, '2025-08-23 10:04:32'),
(21, '8/29/2025', '8/31/2025', 'may@gmail.com', 'may', 987654321, ' Sheraton', 'Deluxe Room', 'Done', 0, 180, 1, '2025-08-23 10:10:24'),
(22, '9/5/2025', '9/7/2025', 'may@gmail.com', 'may', 987654321, ' Sheraton', 'Deluxe Room', 'Pending', 90, 180, 1, '2025-08-23 10:11:45'),
(23, '7/29/2025', '8/1/2025', 'may@gmail.com', 'may', 987654321, 'The Plaza Hotel', 'Luxury Room', 'Pending', 300, 900, 1, '2025-08-26 13:56:13'),
(24, '8/27/2025', '8/28/2025', 'may@gmail.com', 'may', 987654321, 'The Plaza Hotel', 'Luxury Room', 'Pending', 300, 300, 1, '2025-08-26 14:08:27'),
(25, '7/30/2025', '8/2/2025', 'user3@example.com', 'user3', 987654321, 'Sheraton', 'Superior Room', 'Confirmed', 600, 1800, 1, '2025-08-26 14:09:17'),
(26, '8/25/2025', '8/26/2025', 'may@gmail.com', 'may', 987654321, 'The Plaza Hotel', 'Luxury Room', 'Pending', 300, 300, 1, '2025-08-29 15:25:26'),
(27, '8/19/2025', '8/21/2025', 'may@gmail.com', 'may', 1098765, 'The Plaza Hotel', 'Luxury Room', 'Pending', 300, 600, 1, '2025-08-29 15:31:31'),
(29, '8/6/2025', '8/8/2025', 'user2@example.com', 'user2', 1098765, 'The Plaza Hotel', 'Luxury Room', 'Pending', 300, 600, 1, '2025-08-29 15:36:07'),
(30, '9/1/2025', '9/5/2025', 'user3@example.com', 'user3', 1098765, 'Sheraton', 'Superior Room', 'Pending', 600, 2400, 1, '2025-08-29 15:40:53'),
(31, '8/12/2025', '8/14/2025', 'user2@example.com', 'user2', 1098765, 'Sheraton', 'Standard Room', 'Pending', 100, 200, 1, '2025-08-29 15:41:21'),
(32, '8/21/2025', '8/23/2025', 'may@gmail.com', 'may', 1098765, 'Sheraton', 'Standard Room', 'Pending', 100, 200, 1, '2025-08-29 15:43:34'),
(33, '8/29/2025', '8/30/2025', 'may@gmail.com', 'may', 1098765, 'Sheraton', 'Standard Room', 'Pending', 100, 100, 1, '2025-08-29 15:44:32');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(5) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(200) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `image`, `description`, `location`, `status`, `created at`) VALUES
(1, 'Sheraton', 'services-1.jpg', '                                                                                                                        Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.                                                                                                            ', 'Cairo', 1, '2025-08-18 05:02:53'),
(2, 'The Plaza Hotel', 'image_4.jpg', '                    Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.                  ', 'New York', 1, '2025-08-18 05:02:53'),
(3, 'The Ritz', 'image_4.jpg\r\n', '                                        Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.                                    ', 'Paris', 1, '2025-08-18 05:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(5) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `price` int(200) NOT NULL,
  `num_persons` int(10) NOT NULL,
  `size` int(10) NOT NULL,
  `view` varchar(200) NOT NULL,
  `num_beds` int(10) NOT NULL,
  `hotel_id` int(10) NOT NULL,
  `hotel_name` varchar(200) NOT NULL,
  `status` int(5) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `image`, `price`, `num_persons`, `size`, `view`, `num_beds`, `hotel_id`, `hotel_name`, `status`, `created_at`) VALUES
(1, 'Suite Room', 'room-1.jpg', 200, 3, 50, 'Sea View', 2, 1, 'Sheraton', 1, '2025-08-18 05:33:36'),
(2, 'Standard Room', 'room-2.jpg', 100, 3, 60, 'Sea View', 3, 1, 'Sheraton', 1, '2025-08-18 05:33:36'),
(3, 'Family Room', 'room-3.jpg', 70, 4, 60, 'Sea View', 2, 3, 'The Ritz', 1, '2025-08-18 05:33:36'),
(4, 'Deluxe Room', 'room-4.jpg', 90, 3, 60, 'Sea View', 3, 1, ' Sheraton', 1, '2025-08-18 05:33:36'),
(9, 'Luxury Room', 'room-5.jpg', 300, 3, 60, 'Sea View', 3, 2, 'The Plaza Hotel', 1, '2025-08-23 11:27:19'),
(10, 'Superior Room', 'room-6.jpg', 600, 5, 90, 'Sea View', 5, 3, 'Sheraton', 1, '2025-08-23 11:27:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(5) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `mypassword` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `mypassword`, `created_at`) VALUES
(1, 'may', 'may@gmail.com', '$2y$10$QuZOCUMGTWuNForLmmJI6uYSC5W1TNlWD2tJpuDYWwRbE018c8tQ6', '2025-08-17 10:57:32'),
(5, 'user2', 'user2@example.com', '$2y$10$qXwC88RvxVjynXnNta3lKu/ZcYSLolLtu57jhGKlrR7zaSwD5LY6a', '2025-08-23 07:59:29'),
(6, 'user3', 'user3@example.com', '$2y$10$cyvnwKaMZasWRhJsnFuvIuLJcjimmp9fV8mkBjZcjXLVCeYH6a6WG', '2025-08-23 10:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `utilities`
--

CREATE TABLE `utilities` (
  `id` int(5) NOT NULL,
  `name` varchar(200) NOT NULL,
  `icon` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `room_id` int(5) NOT NULL,
  `created_At` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilities`
--

INSERT INTO `utilities` (`id`, `name`, `icon`, `description`, `room_id`, `created_At`) VALUES
(1, 'Tea Coffee', 'flaticon-diet', 'A small river named Duden flows by their place and supplies it with the necessary', 1, '2025-08-18 06:34:57'),
(2, 'Hot Showers', 'flaticon-workout', 'A small river named Duden flows by their place and supplies it with the necessary', 2, '2025-08-18 06:34:57'),
(3, 'Laundry', 'flaticon-diet-1', 'A small river named Duden flows by their place and supplies it with the necessary', 3, '2025-08-18 06:34:57'),
(4, 'Air Conditioning', 'flaticon-first', 'A small river named Duden flows by their place and supplies it with the necessary', 4, '2025-08-18 06:34:57'),
(5, 'Free Wifi', 'flaticon-first', 'A small river named Duden flows by their place and supplies it with the necessary', 9, '2025-08-18 06:34:57'),
(6, 'Kitchen', 'flaticon-first', 'A small river named Duden flows by their place and supplies it with the necessary', 10, '2025-08-18 06:34:57'),
(7, 'Ironing', 'flaticon-first', 'A small river named Duden flows by their place and supplies it with the necessary', 1, '2025-08-18 06:34:57'),
(8, 'Lockers', 'flaticon-first', 'A small river named Duden flows by their place and supplies it with the necessary', 2, '2025-08-18 06:34:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utilities`
--
ALTER TABLE `utilities`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `utilities`
--
ALTER TABLE `utilities`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
