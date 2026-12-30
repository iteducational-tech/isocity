-- ISO CITY - 2026-11-26 - schema updates for an existing database
-- (a fresh install gets all of this from migrations.sql). Safe to run more than once.
--
-- 1. categories: the admin forms read and save description_en / description_ar,
--    while the table only had `description`, so saving a category failed.
-- 2. contact_messages: organization, source (contact | general-inquiry), lang.
-- 3. consultation_requests: the consultation form.

SET NAMES utf8mb4;

-- 1. categories -------------------------------------------------------------
SET @has_old := (SELECT COUNT(*) FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'description');
SET @has_en  := (SELECT COUNT(*) FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'description_en');
SET @sql := IF(@has_old = 1 AND @has_en = 0,
    'ALTER TABLE categories CHANGE COLUMN `description` `description_en` TEXT NULL DEFAULT NULL',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_en := (SELECT COUNT(*) FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'description_en');
SET @sql := IF(@has_en = 0,
    'ALTER TABLE categories ADD COLUMN `description_en` TEXT NULL DEFAULT NULL AFTER `slug`',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_ar := (SELECT COUNT(*) FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'description_ar');
SET @sql := IF(@has_ar = 0,
    'ALTER TABLE categories ADD COLUMN `description_ar` TEXT NULL DEFAULT NULL AFTER `description_en`',
    'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2. contact_messages --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(255) NOT NULL,
  `email`        VARCHAR(255) NOT NULL,
  `phone`        VARCHAR(100) NULL DEFAULT NULL,
  `organization` VARCHAR(255) NULL DEFAULT NULL,
  `subject`      VARCHAR(255) NULL DEFAULT NULL,
  `message`      TEXT NOT NULL,
  `source`       VARCHAR(40) NOT NULL DEFAULT 'contact',
  `lang`         CHAR(2) NULL DEFAULT NULL,
  `status`       ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_status` (`status`),
  KEY `idx_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS
           WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contact_messages' AND COLUMN_NAME = 'organization');
SET @sql := IF(@c = 0, 'ALTER TABLE contact_messages ADD COLUMN `organization` VARCHAR(255) NULL DEFAULT NULL AFTER `phone`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS
           WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contact_messages' AND COLUMN_NAME = 'source');
SET @sql := IF(@c = 0, 'ALTER TABLE contact_messages ADD COLUMN `source` VARCHAR(40) NOT NULL DEFAULT ''contact'' AFTER `message`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS
           WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contact_messages' AND COLUMN_NAME = 'lang');
SET @sql := IF(@c = 0, 'ALTER TABLE contact_messages ADD COLUMN `lang` CHAR(2) NULL DEFAULT NULL AFTER `source`', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3. consultation_requests ----------------------------------------------------
CREATE TABLE IF NOT EXISTS `consultation_requests` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name`         VARCHAR(255) NOT NULL,
  `job_title`         VARCHAR(255) NULL DEFAULT NULL,
  `organization`      VARCHAR(255) NOT NULL,
  `org_type`          VARCHAR(40)  NULL DEFAULT NULL,
  `country`           VARCHAR(40)  NOT NULL,
  `email`             VARCHAR(255) NOT NULL,
  `phone`             VARCHAR(100) NULL DEFAULT NULL,
  `sector`            VARCHAR(40)  NOT NULL,
  `partnership_model` VARCHAR(40)  NULL DEFAULT NULL,
  `project_scale`     VARCHAR(40)  NULL DEFAULT NULL,
  `timeline`          VARCHAR(40)  NULL DEFAULT NULL,
  `details`           TEXT NOT NULL,
  `lang`              CHAR(2) NOT NULL DEFAULT 'en',
  `status`            ENUM('new','in_review','answered','closed') NOT NULL DEFAULT 'new',
  `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_consultation_status` (`status`),
  KEY `idx_consultation_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
