-- ============================================================
-- ISO CITY — Database Migrations v1.0
-- Run this file once to create the full database schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS `isocity_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `isocity_db`;

-- ============================================================
-- Table: admins
-- ============================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `email`      VARCHAR(255) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('super_admin','admin','editor') NOT NULL DEFAULT 'admin',
  `status`     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Active 0=Inactive',
  `last_login` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: categories
-- ============================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_en`     VARCHAR(255) NOT NULL,
  `name_ar`     VARCHAR(255) NOT NULL,
  `slug`        VARCHAR(255) NOT NULL,
  `description_en` TEXT NULL DEFAULT NULL,
  `description_ar` TEXT NULL DEFAULT NULL,
  `image`       VARCHAR(500) NULL DEFAULT NULL,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `status`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: products
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id`                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id`          INT UNSIGNED NOT NULL,
  `name_en`              VARCHAR(255) NOT NULL,
  `name_ar`              VARCHAR(255) NOT NULL,
  `slug`                 VARCHAR(255) NOT NULL,
  `short_description_en` TEXT NULL DEFAULT NULL,
  `short_description_ar` TEXT NULL DEFAULT NULL,
  `description_en`       LONGTEXT NULL DEFAULT NULL,
  `description_ar`       LONGTEXT NULL DEFAULT NULL,
  `model`                VARCHAR(255) NULL DEFAULT NULL,
  `price`                DECIMAL(10,2) NULL DEFAULT NULL,
  `main_image`           VARCHAR(500) NULL DEFAULT NULL,
  `status`               TINYINT(1) NOT NULL DEFAULT 1,
  `is_featured`          TINYINT(1) NOT NULL DEFAULT 0,
  `specs_preliminary`    TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order`           INT NOT NULL DEFAULT 0,
  `created_at`           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_featured`  (`is_featured`),
  KEY `idx_products_status`    (`status`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: product_images
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_images` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `image`      VARCHAR(500) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_product_images_product` (`product_id`),
  CONSTRAINT `fk_product_images_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: product_specs
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_specs` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `spec_key`   VARCHAR(255) NOT NULL,
  `spec_value` VARCHAR(500) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_product_specs_product` (`product_id`),
  CONSTRAINT `fk_product_specs_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: pages
-- ============================================================
CREATE TABLE IF NOT EXISTS `pages` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title_en`   VARCHAR(255) NOT NULL,
  `title_ar`   VARCHAR(255) NOT NULL,
  `slug`       VARCHAR(255) NOT NULL,
  `content_en` LONGTEXT NULL DEFAULT NULL,
  `content_ar` LONGTEXT NULL DEFAULT NULL,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pages_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: partners
-- ============================================================
CREATE TABLE IF NOT EXISTS `partners` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `logo`       VARCHAR(500) NULL DEFAULT NULL,
  `website`    VARCHAR(500) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: settings
-- ============================================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key`   VARCHAR(255) NOT NULL,
  `setting_value` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: product_requests
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_requests` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `source_page`       VARCHAR(255) NOT NULL,
  `product_name`      VARCHAR(255) NOT NULL,
  `product_reference` VARCHAR(255) NOT NULL,
  `product_category`  VARCHAR(255) NULL DEFAULT NULL,
  `full_name`         VARCHAR(255) NOT NULL,
  `organization`      VARCHAR(255) NULL DEFAULT NULL,
  `email`             VARCHAR(255) NOT NULL,
  `phone`             VARCHAR(100) NULL DEFAULT NULL,
  `quantity`          INT UNSIGNED NOT NULL DEFAULT 1,
  `message`           TEXT NOT NULL,
  `status`            ENUM('new','reviewed','closed') NOT NULL DEFAULT 'new',
  `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product_requests_status` (`status`),
  KEY `idx_product_requests_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: contact_messages  (contact page + general inquiry form)
-- ============================================================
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

-- ============================================================
-- Table: consultation_requests  (consultation form)
-- Option values (sector, partnership_model ...) are the short codes
-- defined in app/helpers/forms.php
-- ============================================================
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
