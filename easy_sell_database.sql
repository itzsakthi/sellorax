-- EasySell / Sellorax Complete Unified Database Schema
-- Shared database for both Customer Storefront (easy_sell) and Operations Console (admin_portal)
-- MySQL / MariaDB compatible

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `service_requests`;
DROP TABLE IF EXISTS `scrap_requests`;
DROP TABLE IF EXISTS `second_hand_products`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `brands`;
DROP TABLE IF EXISTS `sub_categories`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `attributes`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `admins`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Table structure for table `admins`
-- --------------------------------------------------------
CREATE TABLE `admins` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(191) NOT NULL DEFAULT 'Sellorax Admin',
  `phone` VARCHAR(30) NOT NULL DEFAULT '9876543210',
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(191) NOT NULL DEFAULT 'admin@sellorax.in',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_phone_unique` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin credentials: Phone 9876543210, Password 123456
INSERT INTO `admins` (`id`, `name`, `phone`, `password`, `email`) VALUES
(1, 'Sellorax Administrator', '9876543210', '$2y$12$4v041l1aO1k4H3yZ30d2xeF5xXf8jZ8H8s7l7V1bE9p0qZg1i6aN6', 'admin@sellorax.in');

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `otp_code` VARCHAR(10) NULL,
  `otp_expires_at` TIMESTAMP NULL,
  `email_verified_at` TIMESTAMP NULL,
  `password` VARCHAR(255) NULL,
  `remember_token` VARCHAR(100) NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'user',
  `locality` VARCHAR(191) NULL DEFAULT 'Chennai',
  `city` VARCHAR(100) NULL DEFAULT 'Chennai',
  `address` TEXT NULL,
  `pincode` VARCHAR(20) NULL DEFAULT '600001',
  `last_active_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_phone_index` (`phone`),
  KEY `users_last_active_at_index` (`last_active_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `attributes` (SELL PRODUCTS)
-- --------------------------------------------------------
CREATE TABLE `attributes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(191) NOT NULL,
  `options` JSON NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `categories` (SELL PRODUCTS)
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `attribute_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `image` TEXT NOT NULL,
  `max_price` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_attribute_id_foreign` (`attribute_id`),
  CONSTRAINT `fk_categories_attribute` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `sub_categories` (SELL PRODUCTS)
-- --------------------------------------------------------
CREATE TABLE `sub_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `image` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `sub_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `fk_sub_categories_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `brands` (Optional Reference)
-- --------------------------------------------------------
CREATE TABLE `brands` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `products` (SELL PRODUCTS - Automatically mirrored from sub_categories)
-- --------------------------------------------------------
CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `sub_category_id` BIGINT UNSIGNED NOT NULL,
  `attribute_id` BIGINT UNSIGNED NULL,
  `brand_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `slug` VARCHAR(255) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_sub_category_id_foreign` (`sub_category_id`),
  KEY `products_attribute_id_foreign` (`attribute_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_sub_category` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_attribute` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `second_hand_products` (BUY PRODUCTS)
-- --------------------------------------------------------
CREATE TABLE `second_hand_products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `size` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `stock` INT NOT NULL DEFAULT '5',
  `condition_grade` VARCHAR(100) NOT NULL DEFAULT 'Grade A (Certified)',
  `warranty` VARCHAR(100) NOT NULL DEFAULT '6 Months Standard',
  `image` TEXT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `second_hand_products_category_index` (`category`),
  KEY `second_hand_products_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `clearance_products` (BUY PRODUCTS - CLEARANCE STOCK)
-- --------------------------------------------------------
CREATE TABLE `clearance_products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `size` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `original_price` DECIMAL(10,2) NULL,
  `stock` INT NOT NULL DEFAULT '5',
  `warranty` VARCHAR(100) NOT NULL DEFAULT '6 Months Standard',
  `image` TEXT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `clearance_products_category_index` (`category`),
  KEY `clearance_products_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `orders` (Operations - Buy Products Orders)
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(50) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `user_name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `locality` VARCHAR(191) NOT NULL,
  `pincode` VARCHAR(20) NOT NULL DEFAULT '600001',
  `subtotal` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'Cash / UPI on Doorstep',
  `payment_status` VARCHAR(50) NOT NULL DEFAULT 'pending',
  `order_status` ENUM('pending', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_index` (`user_id`),
  KEY `orders_email_index` (`email`),
  KEY `orders_order_status_index` (`order_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `product_type` VARCHAR(50) NOT NULL DEFAULT 'second_hand',
  `second_hand_product_id` BIGINT UNSIGNED NULL,
  `clearance_product_id` BIGINT UNSIGNED NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `size_name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `quantity` INT NOT NULL DEFAULT '1',
  `image` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cart_items`
-- --------------------------------------------------------
CREATE TABLE `cart_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` VARCHAR(191) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `product_type` VARCHAR(50) NOT NULL DEFAULT 'second_hand',
  `second_hand_product_id` BIGINT UNSIGNED NULL,
  `clearance_product_id` BIGINT UNSIGNED NULL,
  `quantity` INT NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cart_items_session_id_index` (`session_id`),
  KEY `cart_items_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `scrap_requests` (Operations - Scrap Requests)
-- --------------------------------------------------------
CREATE TABLE `scrap_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_number` VARCHAR(50) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `email` VARCHAR(191) NULL,
  `user_name` VARCHAR(191) NOT NULL,
  `mobile` VARCHAR(30) NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `size` VARCHAR(100) NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `quote_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `locality` VARCHAR(191) NOT NULL,
  `address` TEXT NULL,
  `pincode` VARCHAR(20) NOT NULL DEFAULT '600001',
  `pickup_slot` VARCHAR(100) NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `scrap_requests_request_number_unique` (`request_number`),
  KEY `scrap_requests_user_id_index` (`user_id`),
  KEY `scrap_requests_email_index` (`email`),
  KEY `scrap_requests_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `service_requests` (Operations - Service Requests)
-- --------------------------------------------------------
CREATE TABLE `service_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_number` VARCHAR(50) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `email` VARCHAR(191) NULL,
  `customer_name` VARCHAR(191) NOT NULL,
  `mobile` VARCHAR(30) NOT NULL,
  `appliance` VARCHAR(255) NOT NULL,
  `issue` TEXT NOT NULL,
  `locality` VARCHAR(191) NULL DEFAULT 'Chennai',
  `address` TEXT NULL,
  `pincode` VARCHAR(100) NOT NULL DEFAULT '600001',
  `slot` VARCHAR(100) NOT NULL,
  `inspection_fee` DECIMAL(10,2) NOT NULL DEFAULT '199.00',
  `estimated_amount` DECIMAL(10,2) NOT NULL DEFAULT '199.00',
  `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `technician` VARCHAR(191) NOT NULL DEFAULT 'Pending Assignment',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_requests_booking_number_unique` (`booking_number`),
  KEY `service_requests_user_id_index` (`user_id`),
  KEY `service_requests_email_index` (`email`),
  KEY `service_requests_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
