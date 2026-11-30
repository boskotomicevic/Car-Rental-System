-- Car Rental Agency Assignment Database
-- Target: MySQL / MariaDB

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 1. Create Database
CREATE DATABASE IF NOT EXISTS `car_rental_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `car_rental_db`;

-- --------------------------------------------------------

-- 2. Table structure for `users`
-- Stores both Customers and Agencies with a 'role' discriminator
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','agency') NOT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- 3. Table structure for `cars`
-- Linked to the Agency that added the car
CREATE TABLE `cars` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agency_id` int(11) NOT NULL,
  `model` varchar(100) NOT NULL,
  `vehicle_number` varchar(50) NOT NULL,
  `seating_capacity` int(11) NOT NULL,
  `rent_per_day` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `agency_id` (`agency_id`),
  CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`agency_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- 4. Table structure for `bookings`
-- Records transactions between customers and specific cars
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `car_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `days` int(11) NOT NULL,
  `booking_date` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `car_id` (`car_id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- 5. Optional: Sample Data for Testing
-- Note: Passwords below are 'password123' hashed with BCRYPT
INSERT INTO `users` (`fullname`, `email`, `password`, `role`) VALUES
('Apex Rentals', 'agency@test.com', '$2y$10$8Wk/b8vM8.3n0m8.Z6F6tO7yvX3.W1QGf4Y9p8/F7G3k2v6j7u8y6', 'agency'),
('John Doe', 'customer@test.com', '$2y$10$8Wk/b8vM8.3n0m8.Z6F6tO7yvX3.W1QGf4Y9p8/F7G3k2v6j7u8y6', 'customer');

INSERT INTO `cars` (`agency_id`, `model`, `vehicle_number`, `seating_capacity`, `rent_per_day`) VALUES
(1, 'Maruti Swift', 'MH12AB1234', 5, 1200.00),
(1, 'Toyota Innova', 'MH12XY9876', 7, 2500.00),
(1, 'Honda City', 'MH12CC5555', 5, 1800.00);

COMMIT;