-- ============================================================
-- JAHANZAIB MOBILE DATABASE
-- Database: jahanzaib_mobile
-- Description: Mobile phones, accessories & services business
-- Location: Quetta, Balochistan, Pakistan
-- ============================================================

CREATE DATABASE IF NOT EXISTS `jahanzaib_mobile` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `jahanzaib_mobile`;

-- ============================================================
-- TABLE 1: admins
-- Stores admin login credentials
-- ============================================================
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 2: categories
-- Product categories (smartphones, accessories, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 3: products
-- Products linked to categories via foreign key
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `category_id` INT(11) NOT NULL,
    `name` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(500) DEFAULT NULL,
    `stock_status` ENUM('in_stock', 'out_of_stock', 'pre_order') DEFAULT 'in_stock',
    `is_featured` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `fk_products_category` (`category_id`),
    CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 4: services
-- Mobile repair and service offerings
-- ============================================================
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) DEFAULT NULL,
    `icon` VARCHAR(100) DEFAULT 'bi-tools',
    `image` VARCHAR(500) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 5: gallery
-- Gallery images for the website
-- ============================================================
CREATE TABLE IF NOT EXISTS `gallery` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `category` VARCHAR(100) DEFAULT 'general',
    `image` VARCHAR(500) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 6: contact_messages
-- Contact form submissions from visitors
-- ============================================================
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- INSERT SAMPLE DATA
-- ============================================================

-- Admin account (password: Admin@123)
-- Using PHP password_hash equivalent for bcrypt
INSERT INTO `admins` (`username`, `email`, `password`, `full_name`) VALUES
('admin', 'admin@jahanzaibmobile.com', '$2y$10$wdoY1.cdXylPM/b7evOEy.jSEAeEenjlQsRKRlCouegnLvpCsjZ1C', 'Jahanzaib Admin');

-- Categories
INSERT INTO `categories` (`name`, `description`) VALUES
('Smartphones', 'Latest Android and feature phones from top brands'),
('Accessories', 'Cases, screen guards, cables, and more'),
('Chargers', 'Fast chargers, wireless chargers, and power adapters'),
('Earbuds & Headphones', 'Wireless earbuds, wired earphones, and headphones'),
('Power Banks', 'Portable charging solutions for on-the-go'),
('Smart Watches', 'Fitness trackers and smart watches'),
('Mobile Covers', 'Stylish and protective phone covers');

-- Products (using category foreign keys)
INSERT INTO `products` (`category_id`, `name`, `description`, `price`, `stock_status`, `is_featured`) VALUES
(1, 'Samsung Galaxy A54', '6.4-inch AMOLED display, 50MP camera, 5000mAh battery. Perfect mid-range smartphone.', 65999.00, 'in_stock', 1),
(1, 'iPhone 15', '6.1-inch Super Retina XDR display, A16 Bionic chip, 48MP camera system.', 285000.00, 'in_stock', 1),
(1, 'Xiaomi Redmi Note 13', '6.67-inch AMOLED, 108MP AI camera, Snapdragon 685 processor.', 39999.00, 'in_stock', 1),
(1, 'Samsung Galaxy A15', '6.5-inch Super AMOLED, 50MP triple camera, 5000mAh battery.', 32999.00, 'in_stock', 0),
(2, 'Universal Fast Charger Cable', 'Type-C to Type-C fast charging cable, 3A output, 1.5m length.', 850.00, 'in_stock', 0),
(2, 'Tempered Glass Screen Protector', '9H hardness tempered glass for universal smartphone protection.', 350.00, 'in_stock', 0),
(2, 'Wireless Bluetooth Earbuds Pro', 'Active noise cancellation, 30-hour battery life, IPX5 waterproof.', 4500.00, 'in_stock', 1),
(3, '65W USB-C Fast Charger', 'GaN technology, 65W PD fast charging, compatible with all devices.', 3200.00, 'in_stock', 1),
(3, '20W Mini Fast Charger', 'Compact 20W fast charger, foldable plug, travel-friendly.', 1500.00, 'in_stock', 0),
(4, 'Wireless Earbuds TWS', 'Bluetooth 5.3, touch control, 24-hour playtime with case.', 2800.00, 'in_stock', 0),
(4, 'Over-Ear Headphones', 'Deep bass, noise isolating, adjustable headband, 3.5mm jack.', 3500.00, 'in_stock', 0),
(5, '20000mAh Power Bank', 'Dual USB output, 22.5W fast charging, LED display.', 4500.00, 'in_stock', 1),
(5, '10000mAh Slim Power Bank', 'Ultra-slim design, 18W fast charging, lightweight.', 2800.00, 'in_stock', 0),
(6, 'Smart Watch S1 Pro', 'Heart rate monitor, SpO2, GPS, 7-day battery, IP68.', 8500.00, 'in_stock', 0),
(6, 'Fitness Band M3', 'Budget fitness tracker, step counter, sleep monitor, IP67.', 3200.00, 'in_stock', 0),
(7, 'Silicone Shockproof Cover', 'Flexible silicone cover with raised edges for screen protection.', 450.00, 'in_stock', 0),
(7, 'Premium Leather Wallet Case', 'Genuine leather, card slots, magnetic closure, kickstand.', 1200.00, 'in_stock', 0);

-- Services
INSERT INTO `services` (`name`, `description`, `price`, `icon`) VALUES
('Mobile Screen Replacement', 'Professional screen replacement for all major brands including Samsung, iPhone, Xiaomi, and more. We use genuine and high-quality screens.', 5000.00, 'bi-phone'),
('Battery Replacement', 'Get a fresh battery for your phone. We replace batteries for all smartphone models with quality-tested units.', 2500.00, 'bi-battery-charging'),
('Software & Flashing', 'Complete software solutions including OS reinstallation, FRP unlock, pattern unlock, and firmware flashing.', 1500.00, 'bi-gear'),
('Water Damage Repair', 'Specialized water damage treatment using ultrasonic cleaning and component-level repair techniques.', 3500.00, 'bi-droplet'),
('Charging Port Repair', 'Fix loose or damaged charging ports. Micro-USB, Type-C, and Lightning port repair available.', 2000.00, 'bi-plug'),
('Mobile Diagnostics', 'Complete phone health checkup including hardware testing, software audit, and performance evaluation.', 500.00, 'bi-search'),
('Data Recovery', 'Recover lost photos, videos, contacts, and documents from damaged or malfunctioning devices.', 3000.00, 'bi-hdd'),
('Camera Repair', 'Front and rear camera replacement and repair for all smartphone models.', 4000.00, 'bi-camera');

-- Gallery items
INSERT INTO `gallery` (`title`, `description`, `category`) VALUES
('Store Front', 'Our professionally designed showroom in Quetta', 'store'),
('Repair Workshop', 'Our equipped repair workshop with latest tools', 'store'),
('Product Display Wall', 'Wide range of smartphones on display', 'products'),
('Accessories Corner', 'Complete accessories section for all needs', 'products'),
('Service Area', 'Dedicated service and repair area', 'store'),
('Customer Zone', 'Comfortable waiting area for customers', 'store');

-- Contact messages
INSERT INTO `contact_messages` (`name`, `email`, `phone`, `subject`, `message`, `is_read`) VALUES
('Ahmad Khan', 'ahmad@email.com', '0301-1234567', 'Inquiry about Samsung Galaxy', 'Do you have Samsung Galaxy A54 in black color? Please let me know the final price.', 0),
('Fatima Bibi', 'fatima@email.com', '0333-7654321', 'Screen Repair', 'My iPhone screen is cracked. How much does screen replacement cost and how long does it take?', 1),
('Ali Raza', 'ali@email.com', '0312-9876543', 'Bulk Order Inquiry', 'I want to order 10 mobile covers for my shop. Do you offer wholesale prices?', 0);
