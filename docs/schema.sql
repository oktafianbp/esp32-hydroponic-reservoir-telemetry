-- MySQL 8.0 Schema for ESP32 Hydroponic Reservoir & Microclimate Telemetry
-- Matches exact table and column identifiers queried by login.php, post_data.php, and view_data.php.
-- Security note: login.php currently verifies SHA-256 hex password digests; Rev B migrates to
-- PHP password_hash() (Argon2id / bcrypt) with VARCHAR(255) storage.

CREATE DATABASE IF NOT EXISTS `sensor_data`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `sensor_data`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `password` CHAR(64) NOT NULL COMMENT 'SHA-256 hex digest matching login.php; upgrade to password_hash() in Rev B',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `data` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `temperature` DECIMAL(6,2) NOT NULL COMMENT 'Ambient temperature in degrees Celsius (DHT22)',
  `humidity` DECIMAL(6,2) NOT NULL COMMENT 'Relative humidity in percent (DHT22)',
  `distance` DECIMAL(7,2) NOT NULL COMMENT 'Ultrasonic water surface distance in cm (HC-SR04)',
  `led1_status` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 when distance < 20.0 cm (safe water level)',
  `led2_status` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 when distance >= 20.0 cm (low-water alert)',
  `status_air` ENUM('CUKUP', 'KURANG') NOT NULL COMMENT 'Reservoir status derived from 20.0 cm threshold',
  `timestamp` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_data_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Provision an initial operator account (replace the placeholder password before execution):
-- INSERT INTO `users` (`username`, `password`)
-- VALUES ('operator', SHA2('REPLACE_WITH_STRONG_PASSWORD', 256));
