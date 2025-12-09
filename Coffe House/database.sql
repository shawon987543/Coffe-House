-- Database Schema for Coffee House

CREATE DATABASE IF NOT EXISTS coffee_house_db;
USE coffee_house_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin', 'editor') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255),
    category VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL, -- Price at time of purchase
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Coupons Table
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('flat', 'percentage') NOT NULL,
    discount_value DECIMAL(10, 2) NOT NULL,
    expiry_date DATE,
    usage_limit INT DEFAULT 0,
    used_count INT DEFAULT 0,
    status ENUM('active', 'expired') DEFAULT 'active'
);

-- FAQ / Support
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data --
INSERT INTO users (name, email, password, role) VALUES 
('Barista Admin', 'admin@coffeehouse.com', '$2y$12$7mOx4fQkJj6AGi3jc4GGruHDg.oFstAcWIIj7Y0WfqVpCjJa9oe/y', 'admin'); 

INSERT INTO products (title, description, price, category, image_path, status) VALUES 
('Signature Espresso Blend', 'Rich, full-bodied espresso with notes of dark chocolate and caramel. Perfectly roasted for a strong kick.', 18.50, 'Beans', 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=800&q=80', 'active'),
('Classic Cappuccino', 'Smooth espresso topped with steamed milk/foam. A timeless classic to start your day.', 5.50, 'Drinks', 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=800&q=80', 'active'),
('Vanilla Latte', 'Espresso with steamed milk and a hint of organic vanilla syrup.', 6.00, 'Drinks', 'https://images.unsplash.com/photo-1570968992193-d6ea06651afb?auto=format&fit=crop&w=800&q=80', 'active'),
('Cold Brew Bottle', 'Steeped for 24 hours for a smooth, less acidic taste. Grab a bottle to go.', 4.50, 'Bottled', 'https://images.unsplash.com/photo-1517701604599-bb29b5c7fa69?auto=format&fit=crop&w=800&q=80', 'active'),
('Croissant', 'Buttery, flaky, and baked fresh every morning.', 3.50, 'Bakery', 'https://images.unsplash.com/photo-1555507036-ab1f40388085?auto=format&fit=crop&w=800&q=80', 'active');
