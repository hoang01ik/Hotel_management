-- LuxHome Hotel Management Database Schema
CREATE DATABASE IF NOT EXISTS `hotel_management` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hotel_management`;

-- Rooms Table
CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `price` VARCHAR(50) NOT NULL,
    `status` VARCHAR(20) DEFAULT 'Vacant',
    `electricity_price` DECIMAL(10, 2) DEFAULT 0.00,
    `utilities` JSON DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Guests Table
CREATE TABLE IF NOT EXISTS `guests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `email` VARCHAR(255) DEFAULT NULL,
    `id_card` VARCHAR(50) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `last_visit` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Staff Table
CREATE TABLE IF NOT EXISTS `staff` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `position` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `salary` VARCHAR(50) NOT NULL,
    `join_date` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Bookings Table
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `guest_id` INT NOT NULL,
    `room_id` INT NOT NULL,
    `check_in` DATE NOT NULL,
    `check_out` DATE DEFAULT NULL,
    `total_price` DECIMAL(12, 2) DEFAULT 0.00,
    `status` VARCHAR(20) DEFAULT 'Confirmed',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`guest_id`) REFERENCES `guests`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Initial Seed Data for Rooms
INSERT INTO `rooms` (`name`, `type`, `price`, `status`, `electricity_price`, `utilities`) VALUES 
('101', 'Phòng Đơn', '500,000 ₫', 'Vacant', 3500.00, '["Máy lạnh", "WiFi", "Nước nóng"]'),
('102', 'Phòng Đôi', '850,000 ₫', 'Occupied', 3500.00, '["Máy lạnh", "WiFi", "Ti vi", "Minibar"]'),
('201', 'Phòng VIP', '1,200,000 ₫', 'Cleaning', 4000.00, '["Máy lạnh", "WiFi", "Tủ lạnh", "Bồn tắm", "View biển"]'),
('202', 'Phòng VIP', '1,200,000 ₫', 'Vacant', 4000.00, '["Máy lạnh", "WiFi", "Tủ lạnh", "Bồn tắm", "View biển"]'),
('301', 'Phòng Gia Đình', '1,500,000 ₫', 'Stayover', 3500.00, '["Máy lạnh", "WiFi", "Bếp nhỏ", "Sofa", "Tivi 4K"]');

-- Initial Seed Data for Guests
INSERT INTO `guests` (`name`, `phone`, `email`, `id_card`, `address`, `last_visit`) VALUES
('Nguyễn Văn A', '0901234567', 'nva@gmail.com', '123456789', 'Hà Nội, Việt Nam', '2026-04-05'),
('Trần Thị B', '0912345678', 'ttb@gmail.com', '987654321', 'Đà Nẵng, Việt Nam', '2026-04-05');

-- Initial Seed Data for Staff
INSERT INTO `staff` (`name`, `position`, `phone`, `salary`, `join_date`) VALUES
('Phạm Minh D', 'Quản lý', '0933333333', '25,000,000 ₫', '2025-01-10'),
('Hoàng Lan E', 'Lễ tân', '0944444444', '12,000,000 ₫', '2025-03-15'),
('Võ Thành F', 'Bảo trì', '0955555555', '10,000,000 ₫', '2025-02-20');

-- Initial Seed Data for Bookings
INSERT INTO `bookings` (`guest_id`, `room_id`, `check_in`, `check_out`, `total_price`, `status`) VALUES
(1, 1, '2026-04-05', '2026-04-10', 2500000.00, 'CheckedIn'),
(2, 2, '2026-04-05', '2026-04-07', 1700000.00, 'Confirmed');
