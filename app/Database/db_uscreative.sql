-- Create database
CREATE DATABASE IF NOT EXISTS `db_uscreative` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_uscreative`;

-- profile table
CREATE TABLE `profile` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- services table
CREATE TABLE `services` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- gallery table
CREATE TABLE `gallery` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- users table
CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed data: Filla Creative profile
INSERT INTO `profile` (`company_name`, `logo`, `description`, `vision`, `mission`, `address`, `email`, `phone`) VALUES
('Filla Creative', 'logo.png', 'We are a creative agency specializing in digital solutions.', 'To be the leading creative agency in the region.', 'Delivering innovative and high-quality creative services.', '123 Creative Street, City, Country', 'info@fillacreative.com', '+1-234-567-8900');

-- Seed services
INSERT INTO `services` (`service_name`, `description`, `icon`) VALUES
('Web Design', 'Custom responsive websites tailored to your brand.', 'icon-web.png'),
('Graphic Design', 'Logo, branding, and visual identity design.', 'icon-graphic.png'),
('Digital Marketing', 'SEO, social media, and online advertising.', 'icon-marketing.png');

-- Seed gallery
INSERT INTO `gallery` (`title`, `image`) VALUES
('Project 1', 'gallery1.jpg'),
('Project 2', 'gallery2.jpg'),
('Project 3', 'gallery3.jpg');

-- Seed user: admin / admin123 (hashed)
INSERT INTO `users` (`username`, `password`) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```
**To run:** Open phpMyAdmin (http://localhost/phpmyadmin), paste entire script, execute.
