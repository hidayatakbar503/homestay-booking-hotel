-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2025 at 04:09 PM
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
-- Database: `homestay`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2a$12$fWLLsh2mfpT1jNRlbaX07.ggBynvipBnA6.gDEwd9IrjtVUIB1Y5S', '2025-11-28 02:48:39');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `rooms_count` int(11) NOT NULL DEFAULT 1,
  `total_price` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `room_id`, `customer_name`, `email`, `check_in`, `check_out`, `rooms_count`, `total_price`, `created_at`) VALUES
(3, 4, 'Mike', 'mike@gmail.com', '2025-11-28', '2025-11-29', 2, 4000000, '2025-11-28 14:01:29'),
(4, 3, 'Pow', 'Pow@gmail.com', '2025-11-30', '2025-12-05', 1, 5000000, '2025-11-28 14:52:44'),
(5, 3, 'Ilyas', 'ilyas@gmail.com', '2025-11-28', '2025-11-29', 1, 1000000, '2025-11-28 15:01:21');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) DEFAULT 100000,
  `stock` int(11) DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `description`, `price`, `stock`, `image`, `created_at`) VALUES
(2, 'Kamar Sakura Sweet', 'Nuansa Pink', 1, 5, 'sakura.jpg', '2025-11-26 17:15:12'),
(3, 'Kamar Alam', 'Kamar bernuansa alam', 1000000, 8, 'room_1764338361_624.jpg', '2025-11-28 13:59:21'),
(4, 'Kamar anak', 'Kamar untuk anak', 20000, 0, 'room_1764338435_758.jpg', '2025-11-28 14:00:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(5, 'User 123', '123@gmail.com', '$2y$10$a/huUIEAYVXh3ZJ6RLMAIued0iL/ET6jgbYfvoUq9539F3dx/Cuku', '2025-11-27 06:31:43'),
(6, 'Mike', 'mike@gmail.com', '$2a$12$sIJBt86wmOSHJRj7wtBawOHg3RFoaBx8Hgw1MX/kjiMp5xj5ubH8S', '2025-11-27 06:55:30'),
(7, '111', '111@gmail.com', '$2y$10$JNfHDVb1lmsCaiIhB9adh.mYVh/YwNErfCHIBfd14uQ79kLWsxVKu', '2025-11-28 14:35:59'),
(8, '222', '222@gmail.com', '$2y$10$23R7WAvhKb2/b9huOR93eev9U/1109uZI.R3jB2FzKtMCX.wOULH.', '2025-11-28 14:51:07'),
(9, 'Pow', 'Pow@gmail.com', '$2y$10$wmk2TaoX12W4N3MOcqRLPOv3LO1za5VUIFFzPXtJHVdC7GV0mXbMa', '2025-11-28 14:52:28'),
(10, 'Ilyas', 'ilyas@gmail.com', '$2y$10$ZeWktgUA..fu2majH55SIO7psTIlpAeW7z0bZuuZx6EgghawWzpU2', '2025-11-28 15:00:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_booking_room` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_booking_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
