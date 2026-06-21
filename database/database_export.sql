-- SQL export for VehicleManagementSystem
-- Run this in phpMyAdmin or via MySQL CLI (XAMPP) to create the database and tables.

CREATE DATABASE IF NOT EXISTS `vehiclemanagement` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `vehiclemanagement`;

-- Duty stations
CREATE TABLE IF NOT EXISTS `dutystation` (
  `dutystation_id` INT AUTO_INCREMENT PRIMARY KEY,
  `dutystation_name` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Users (application users)
CREATE TABLE IF NOT EXISTS `vehicleuser` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `FName_user` VARCHAR(255) NOT NULL,
  `email_user` VARCHAR(255) NOT NULL,
  `username_user` VARCHAR(100) NOT NULL UNIQUE,
  `password_user` VARCHAR(255) NOT NULL,
  `phoneNum_user` VARCHAR(50),
  `dutystation_id` INT,
  FOREIGN KEY (`dutystation_id`) REFERENCES `dutystation`(`dutystation_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admins
CREATE TABLE IF NOT EXISTS `admin` (
  `adminID` INT AUTO_INCREMENT PRIMARY KEY,
  `FName_admin` VARCHAR(255) NOT NULL,
  `email_admin` VARCHAR(255) NOT NULL,
  `username_admin` VARCHAR(100) NOT NULL UNIQUE,
  `password_admin` VARCHAR(255) NOT NULL,
  `phoneNum_admin` VARCHAR(50),
  `dutystation_id` INT,
  FOREIGN KEY (`dutystation_id`) REFERENCES `dutystation`(`dutystation_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Drivers
CREATE TABLE IF NOT EXISTS `driver` (
  `driverID` INT AUTO_INCREMENT PRIMARY KEY,
  `FName_driver` VARCHAR(255) NOT NULL,
  `username_driver` VARCHAR(100) NOT NULL UNIQUE,
  `email_driver` VARCHAR(255),
  `password_driver` VARCHAR(255),
  `phoneNum_driver` VARCHAR(50),
  `image_driver` LONGBLOB,
  `dutystation_id` INT,
  FOREIGN KEY (`dutystation_id`) REFERENCES `dutystation`(`dutystation_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Vehicles
CREATE TABLE IF NOT EXISTS `vehicle` (
  `vehicle_id` INT AUTO_INCREMENT PRIMARY KEY,
  `vehicle_name` VARCHAR(255) NOT NULL,
  `vehicle_plate` VARCHAR(100),
  `vehicle_type` VARCHAR(100),
  `vehicle_image` LONGBLOB,
  `driver_id` INT,
  FOREIGN KEY (`driver_id`) REFERENCES `driver`(`driverID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Maintenance categories (per driver)
CREATE TABLE IF NOT EXISTS `maintenancecategory` (
  `category_id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(255) NOT NULL,
  `driver_id` INT,
  FOREIGN KEY (`driver_id`) REFERENCES `driver`(`driverID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Maintenance records
CREATE TABLE IF NOT EXISTS `maintenance` (
  `maintenance_id` INT AUTO_INCREMENT PRIMARY KEY,
  `vehicle_id` INT NOT NULL,
  `category_id` INT,
  `maintenance_amount` DECIMAL(10,2) DEFAULT 0.00,
  `maintenance_notes` TEXT,
  `maintenance_receipt` LONGBLOB,
  `maintenance_timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle`(`vehicle_id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `maintenancecategory`(`category_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Vehicle booking/forms
CREATE TABLE IF NOT EXISTS `vehicleform` (
  `form_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `form_use` VARCHAR(255),
  `form_travelPurpose` TEXT,
  `form_passeger` VARCHAR(255),
  `form_dateFrom` DATE,
  `form_dateUntil` DATE,
  `form_waitingPlace` VARCHAR(255),
  `vehicle_id` INT,
  `form_timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `form_status` VARCHAR(50) DEFAULT 'Pending',
  `kelulusan_admin` VARCHAR(50) DEFAULT 'Pending',
  FOREIGN KEY (`user_id`) REFERENCES `vehicleuser`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicle`(`vehicle_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional: sample dutystation entries
INSERT IGNORE INTO `dutystation` (`dutystation_id`, `dutystation_name`) VALUES
(1, 'HQ'),
(2, 'Branch A'),
(3, 'Branch B');

-- End of export
