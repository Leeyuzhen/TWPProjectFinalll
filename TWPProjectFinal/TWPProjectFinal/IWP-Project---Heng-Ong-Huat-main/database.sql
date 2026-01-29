-- =====================================================
-- ChapterTwo Wedding Planner - MySQL Database Schema
-- Run this in phpMyAdmin or MySQL to create the database
-- =====================================================

CREATE DATABASE IF NOT EXISTS wedding_planner;
USE wedding_planner;

-- -----------------------------------------------------
-- 1. Users/Login (admin + customer)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    usertype ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username=admin, password=password (CHANGE AFTER FIRST LOGIN!)
INSERT INTO login (username, email, password, usertype) VALUES 
('admin', 'admin@chaptertwo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- -----------------------------------------------------
-- 2. Categories (Malay, Chinese, Indian, Western, Fusion)
-- status: active = shown, inactive = soft-deleted (not shown in user or admin)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    theme_color VARCHAR(20) DEFAULT '#8E2E3E',
    priority INT DEFAULT 2,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (id, name, description, status) VALUES 
('malay', 'Malay', 'Traditional Malay wedding packages', 'active'),
('chinese', 'Chinese', 'Traditional Chinese wedding packages', 'active'),
('indian', 'Indian', 'Traditional Indian wedding packages', 'active'),
('western', 'Western', 'Modern Western wedding packages', 'active'),
('fusion', 'Fusion', 'Fusion wedding packages', 'active');

-- -----------------------------------------------------
-- 3. Packages (Wedding packages/products)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS packages (
    id VARCHAR(80) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    culture VARCHAR(50) NOT NULL,
    venue ENUM('indoor','outdoor') NOT NULL DEFAULT 'indoor',
    guest_size ENUM('small','medium','large') NOT NULL DEFAULT 'medium',
    price INT NOT NULL,
    stock INT NOT NULL DEFAULT 10,
    image VARCHAR(500) NOT NULL,
    features TEXT NOT NULL COMMENT 'JSON array of features',
    search_tags TEXT,
    gallery TEXT COMMENT 'JSON array of image paths',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (culture) REFERENCES categories(id) ON DELETE CASCADE
);

-- Seed packages (image paths relative to project root; assets/images/packages)
INSERT INTO packages (id, title, culture, venue, guest_size, price, image, features, search_tags, gallery) VALUES
('essential_nikah', 'Essential Nikah', 'malay', 'indoor', 'small', 15000, 'assets/images/packages/nikah.jpg', 
 '["50 Pax Guests","Simple Decoration","Professional Makeup","Photography","Melaka Location"]',
 'essential nikah malay indoor small',
 '["assets/images/packages/nikah2.webp","assets/images/packages/malaysian-food.jpg","assets/images/packages/nikah3.jpg","assets/images/packages/nikah4.png","assets/images/packages/nikah5.webp"]'),
('royal_songket', 'Royale Songket Grand', 'malay', 'indoor', 'large', 35000, 'assets/images/packages/royal.jpg',
 '["800 Pax Guests","Full Pelamin Set","Catering Buffet","Live Kompang","Hotel Ballroom"]',
 'malay traditional grand ballroom luxury songket buffet',
 '["assets/images/packages/Royale2.png","assets/images/packages/Royale3.jpeg","assets/images/packages/royale4.jpg","assets/images/packages/royale5.jpg"]'),
('chinese_bliss', 'Traditional Chinese Bliss', 'chinese', 'indoor', 'medium', 18888, 'assets/images/packages/chinese.png',
 '["200 Pax Guests","Tea Ceremony Set","8-Course Dinner","Traditional Backdrop","KL City Venue"]',
 'chinese traditional red dinner tea ceremony banquet indoor',
 '["assets/images/packages/chinese2.webp","assets/images/packages/chinese3.webp","assets/images/packages/chinese4.jpg","assets/images/packages/chinese5.webp","assets/images/packages/chinese6.jpg","assets/images/packages/chinese7.jpg"]'),
('garden_minimalist', 'Garden Minimalist Western', 'western', 'outdoor', 'small', 12500, 'assets/images/packages/garden.jpg',
 '["40 Pax Guests","Outdoor Arch","Acoustic Band","Western Set Menu","Sunset View"]',
 'western modern outdoor garden sunset intimate small party',
 '["assets/images/packages/garden2.jpg","assets/images/packages/garden3.jpg","assets/images/packages/garden4.webp","assets/images/packages/garden5.webp","assets/images/packages/garden6.webp"]'),
('indian_classic', 'Indian Temple Classic', 'indian', 'indoor', 'medium', 22000, 'assets/images/packages/Indian.jpeg',
 '["300 Pax Guests","Traditional Mandap","Banana Leaf Catering","Nadaswaram Band","Traditional Decor"]',
 'indian traditional temple mandap priest colorful medium',
 '["assets/images/packages/indian2.jpeg","assets/images/packages/indian3.jpeg","assets/images/packages/indian4.jpg","assets/images/packages/indian5.jpg","assets/images/packages/indian6.jpeg"]'),
('modern_metropolitan', 'Modern Metropolitan Fusion', 'fusion', 'indoor', 'medium', 48000, 'assets/images/packages/modern.jpg',
 '["250 Pax Guests","Fusion Buffet Menu","LED Wall Decor","Professional Emcee","Skyscraper Venue"]',
 'fusion modern kl luxury rooftop indoor city vibe',
 '["assets/images/packages/Modern2.jpg","assets/images/packages/modern3.jpg","assets/images/packages/modern4.jpg","assets/images/packages/modern5.webp","assets/images/packages/modern6.jpg","assets/images/packages/modern7.webp"]'),
('dream_beach', 'Dream Beach Wedding', 'western', 'outdoor', 'large', 49500, 'assets/images/packages/beach.jpeg',
 '["500 Pax Guests","Fairy Light Setup","Tentage & Cooling","Steakhouse Catering","Forest Reserve Location"]',
 'western outdoor large beach camping wedding nature',
 '["assets/images/packages/beach2.jpg","assets/images/packages/beach3.webp","assets/images/packages/beach4.jpg","assets/images/packages/beach5.jpg","assets/images/packages/beach6.jpg"]'),
('intimate_heritage', 'Heritage Boutique Stay', 'fusion', 'outdoor', 'small', 12000, 'assets/images/packages/heritage.jpg',
 '["30 Pax Guests","Heritage House Venue","Peranakan Catering","Vintage Decor","Penang Location"]',
 'fusion heritage boutique outdoor small cheap peranakkan vintage',
 '["assets/images/packages/heritage2.jpg","assets/images/packages/heritage3.jpg","assets/images/packages/heritage4.jpg","assets/images/packages/heritage5.jpeg","assets/images/packages/heritage6.jpg"]');

-- -----------------------------------------------------
-- 4. Orders / Bookings
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    postcode VARCHAR(20) NOT NULL,
    state VARCHAR(100) NOT NULL,
    wedding_date DATE,
    total DECIMAL(12,2) NOT NULL,
    status ENUM('Pending','Confirmed','Processing','Completed','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES login(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    package_id VARCHAR(80) NOT NULL,
    title VARCHAR(255) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

