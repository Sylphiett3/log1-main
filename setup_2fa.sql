-- 2FA Database Setup Script
-- Run this script in phpMyAdmin or MySQL command line

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `log1_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE `log1_db`;

-- Create users table with 2FA support
CREATE TABLE IF NOT EXISTS `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `full_name` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL UNIQUE,
    `password` varchar(255) NOT NULL,
    `role` enum('user','admin') DEFAULT 'user',
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `two_fa_code` varchar(6) DEFAULT NULL,
    `two_fa_expires_at` datetime DEFAULT NULL,
    `two_fa_verified` tinyint(1) DEFAULT 0,
    `is_temp_login` tinyint(1) DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- If table exists but missing 2FA columns, add them:
-- (Run these one by one if you get errors about existing columns)
ALTER TABLE `users` ADD COLUMN `two_fa_code` varchar(6) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `two_fa_expires_at` datetime DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `two_fa_verified` tinyint(1) DEFAULT 0;
ALTER TABLE `users` ADD COLUMN `is_temp_login` tinyint(1) DEFAULT 0;

-- Insert default admin user (password: admin123)
INSERT IGNORE INTO `users` (`full_name`, `email`, `password`, `role`) 
VALUES ('Administrator', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert default test user (password: user123) 
INSERT IGNORE INTO `users` (`full_name`, `email`, `password`, `role`) 
VALUES ('Test User', 'user@user.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Show table structure
DESCRIBE `users`;

-- Show user count
SELECT COUNT(*) as total_users FROM `users`;