-- CREATE DATABASE IF NOT EXISTS travelgo;
-- USE travelgo;

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Destinations Table
CREATE TABLE IF NOT EXISTS `destinations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `weather` ENUM('Cold', 'Moderate', 'Hot') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Packages Table
CREATE TABLE IF NOT EXISTS `packages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `destination_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `duration_days` INT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bookings Table
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `package_id` INT NOT NULL,
  `booking_date` DATE NOT NULL,
  `status` ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
  `passengers` INT DEFAULT 1,
  `total_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contacts Table
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data for Users (Password is 'admin123' and 'user123' respectively, hashed via password_hash)
-- admin123 -> $2y$10$wK1Rk7tXGjZfM7eKj1G0ee1f2yS67i1W97U6K/O35H0G4b1C3uVvy
-- user123  -> $2y$10$UebqgC09yK5i6lB8U8rAfeU7wV146G7o.X1/1X12q02O3oE69mX78iWq
INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@travelgo.com', '$2y$10$wK1Rk7tXGjZfM7eKj1G0ee1f2yS67i1W97U6K/O35H0G4b1C3uVvy', 'admin'),
(2, 'john_doe', 'john@gmail.com', '$2y$10$UebqgC09yK5i6lB8U8rAfeU7wV146G7o.X1/1X12q02O3oE69mX78iWq', 'user');

-- Seed Data for Destinations
INSERT INTO `destinations` (`id`, `name`, `location`, `description`, `image`, `weather`) VALUES
(1, 'Himalayan Retreat', 'Dholka, Ahmedabad', 'Experience the breathtaking beauty of snow-capped mountains, pristine hiking trails, and cozy mountain lodges in Himalayas.', 'himalayan.jpg', 'Cold'),
(2, 'Goa Beach Paradise', 'Dholka, Ahmedabad', 'Relax on golden sandy beaches, stay in beachfront resorts, and swim in clear tropical Arabian Sea waters.', 'goa.jpg', 'Hot'),
(3, 'Rajasthan Heritage', 'Dholka, Ahmedabad', 'Immerse yourself in royal history with magnificent palaces, beautiful havelis, and rich Rajasthani culture.', 'rajasthan.jpg', 'Moderate'),
(4, 'Kerala Houseboat', 'Dholka, Ahmedabad', 'Explore stunning backwaters, relax on traditional houseboats, and view the majestic sunset in Kerala.', 'kerala.jpg', 'Hot'),
(5, 'Taj Mahal Tour', 'Dholka, Ahmedabad', 'Witness the magnificent Taj Mahal, explore Agra Fort, historic museums, and immerse in Mughal architecture.', 'tajmahal.jpg', 'Moderate'),
(6, 'Darjeeling Tea Gardens', 'Dholka, Ahmedabad', 'Walk through lush tea gardens, visit scenic viewpoints, enjoy authentic mountain cuisine, and experience serene beauty.', 'darjeeling.jpg', 'Cold');

-- Seed Data for Packages
INSERT INTO `packages` (`id`, `destination_id`, `title`, `description`, `price`, `duration_days`, `image`) VALUES
(1, 1, 'Himalayan Mountain Adventure', 'A thrilling 7-day trek and mountain experience in Himalayas, including resort stay, guided tours, and local cuisine.', 45000.00, 7, 'himalayan_pkg.jpg'),
(2, 2, 'Goa Beach Romantic Escape', '5 days of absolute bliss in a luxury beachfront resort, with water sports, dinner cruises, and couples spa.', 35000.00, 5, 'goa_pkg.jpg'),
(3, 3, 'Rajasthan Heritage Palace Tour', 'A 6-day immersive cultural experience, visiting magnificent palaces, historic forts, and traditional Rajasthani villages.', 40000.00, 6, 'rajasthan_pkg.jpg'),
(4, 4, 'Kerala Houseboat Expedition', '5-day trip exploring serene backwaters, traditional houseboats, spice plantations, and authentic coastal villages.', 38000.00, 5, 'kerala_pkg.jpg'),
(5, 5, 'Taj Mahal & Agra Tour', '4-day historic tour of Taj Mahal, Agra Fort, local bazaars, and authentic Mughlai cuisine in Agra.', 20000.00, 4, 'tajmahal_pkg.jpg'),
(6, 6, 'Darjeeling Tea Garden Holiday', '6-day scenic holiday in Darjeeling with tea plantations, Darjeeling toy train ride, local cuisine, and mountain trekking.', 32000.00, 6, 'darjeeling_pkg.jpg');
