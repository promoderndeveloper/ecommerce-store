-- Create database if it does not exist
CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Select the database
USE ecommerce_db;

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    items TEXT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert initial tech and cloth products
INSERT INTO products (name, price, category, image) VALUES
('samsung a27', 16250.00, 'tech', 'img/samsung_a27.jfif'),
('Apple AirPods Pro', 11999.00, 'tech', 'img/airpods.jfif'),
('Canon EOS 800D DSLR', 46000.00, 'tech', 'img/camera.jfif'),
('Hp Elitebook 840 pc', 15500.00, 'tech', 'img/hp-elite.jfif'),
('headphones', 490.00, 'tech', 'img/headphones.jpg'),
('leetcode hoodie', 1000.00, 'cloth', 'img/leetcode_hoodie.jfif'),
('code hoodie', 550.00, 'cloth', 'img/code-hoodie.jfif'),
('code shirt', 290.00, 'cloth', 'img/code-shirt.jfif'),
('python shirt', 300.00, 'cloth', 'img/python-shirt.jfif'),
('blue code hoodie', 490.00, 'cloth', 'img/code-hoodie-blue.jfif');
