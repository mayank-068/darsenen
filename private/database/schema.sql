-- Darsenne Website Inquiry Schema
-- Compatible with MySQL 8.0+ and MariaDB 10.6+ (Hostinger Shared & Cloud Hosting)
--
-- Import this file into the database you already created in Hostinger hPanel
-- via phpMyAdmin. Do not place this file inside public_html.

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS `inquiries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_code` VARCHAR(24) NOT NULL,
    `inquiry_type` ENUM('project', 'partnership', 'recruiting', 'privacy', 'support') NOT NULL,
    `idempotency_key` CHAR(64) NOT NULL,
    `service_slug` VARCHAR(64) NULL DEFAULT NULL,
    `industry_slug` VARCHAR(64) NULL DEFAULT NULL,
    `project_ref` VARCHAR(80) NULL DEFAULT NULL,
    `full_name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `company` VARCHAR(160) NULL DEFAULT NULL,
    `message` TEXT NOT NULL,
    `source_page` VARCHAR(190) NULL DEFAULT NULL,
    `submission_status` ENUM('accepted', 'archived', 'spam_flagged') NOT NULL DEFAULT 'accepted',
    `notification_status` ENUM('pending', 'sent', 'failed', 'not_applicable') NOT NULL DEFAULT 'pending',
    `notification_recipient` VARCHAR(190) NULL DEFAULT NULL,
    `notification_error` VARCHAR(500) NULL DEFAULT NULL,
    `notification_attempts` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `notified_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_reference_code` (`reference_code`),
    UNIQUE KEY `uniq_idempotency_key` (`idempotency_key`),
    KEY `idx_type_created` (`inquiry_type`, `created_at`),
    KEY `idx_notification_status` (`notification_status`, `created_at`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
