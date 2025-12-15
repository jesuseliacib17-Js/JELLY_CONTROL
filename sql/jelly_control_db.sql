CREATE DATABASE IF NOT EXISTS `jelly_control_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jelly_control_db`;

SET NAMES utf8mb4;

CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `routes` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `code` VARCHAR(30),
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vehicles` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `unit_label` VARCHAR(50) NOT NULL UNIQUE,
  `plate` VARCHAR(20) NOT NULL UNIQUE,
  `model` VARCHAR(80),
  `year` YEAR,
  `vin` VARCHAR(50),
  `route_id` BIGINT UNSIGNED,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_vehicles_route_id` (`route_id`),
  CONSTRAINT `fk_vehicles_route` FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `workshops` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `phone` VARCHAR(20),
  `address` VARCHAR(255),
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `insurers` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `phone` VARCHAR(20),
  `address` VARCHAR(255),
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `username` VARCHAR(100) UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `age` TINYINT UNSIGNED,
  `assigned_route_id` BIGINT UNSIGNED,
  `vehicle_id` BIGINT UNSIGNED,
  `phone` VARCHAR(20),
  `profile_photo_path` VARCHAR(255),
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_users_role_id` (`role_id`),
  KEY `idx_users_assigned_route_id` (`assigned_route_id`),
  KEY `idx_users_vehicle_id` (`vehicle_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`),
  CONSTRAINT `fk_users_route` FOREIGN KEY (`assigned_route_id`) REFERENCES `routes`(`id`),
  CONSTRAINT `fk_users_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `token` VARCHAR(64) NOT NULL UNIQUE,
  `expires_at` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_prt_user_id` (`user_id`),
  CONSTRAINT `fk_prt_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `incidents` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `reporter_user_id` BIGINT UNSIGNED NOT NULL,
  `date_time` DATETIME NOT NULL,
  `vehicle_id` BIGINT UNSIGNED,
  `route_id` BIGINT UNSIGNED,
  `other_vehicle_plate` VARCHAR(20),
  `other_vehicle_driver_name` VARCHAR(150),
  `other_vehicle_phone` VARCHAR(20),
  `other_vehicle_insurer_id` BIGINT UNSIGNED,
  `other_vehicle_policy_number` VARCHAR(60),
  `facts` TEXT NOT NULL,
  `location` VARCHAR(255),
  `injured_details` TEXT,
  `injured_count` SMALLINT UNSIGNED DEFAULT 0,
  `damages_details` TEXT,
  `workshop_id` BIGINT UNSIGNED,
  `insurance_intervention` TINYINT(1) NOT NULL DEFAULT 0,
  `digital_signature_path` VARCHAR(255),
  `validated_by_admin_id` BIGINT UNSIGNED,
  `validated_at` DATETIME,
  `status` ENUM('draft','submitted','in_review','approved','rejected','closed') NOT NULL DEFAULT 'submitted',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_incidents_date_time` (`date_time`),
  KEY `idx_incidents_reporter_user_id` (`reporter_user_id`),
  KEY `idx_incidents_vehicle_id` (`vehicle_id`),
  KEY `idx_incidents_route_id` (`route_id`),
  KEY `idx_incidents_status` (`status`),
  KEY `idx_incidents_validated_admin_id` (`validated_by_admin_id`),
  KEY `idx_incidents_insurance_intervention` (`insurance_intervention`),
  FULLTEXT KEY `ft_incidents_text` (`facts`,`location`,`injured_details`,`damages_details`),
  CONSTRAINT `fk_incidents_reporter` FOREIGN KEY (`reporter_user_id`) REFERENCES `users`(`id`),
  CONSTRAINT `fk_incidents_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`),
  CONSTRAINT `fk_incidents_route` FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`),
  CONSTRAINT `fk_incidents_workshop` FOREIGN KEY (`workshop_id`) REFERENCES `workshops`(`id`),
  CONSTRAINT `fk_incidents_other_vehicle_insurer` FOREIGN KEY (`other_vehicle_insurer_id`) REFERENCES `insurers`(`id`),
  CONSTRAINT `fk_incidents_validated_admin` FOREIGN KEY (`validated_by_admin_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `incident_photos` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `incident_id` BIGINT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `uploaded_by_user_id` BIGINT UNSIGNED,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_incident_photos_incident_id` (`incident_id`),
  CONSTRAINT `fk_photos_incident` FOREIGN KEY (`incident_id`) REFERENCES `incidents`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_photos_uploaded_by` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`name`) VALUES ('Administrador'), ('Conductor');
