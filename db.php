<?php
// Disable strict mysqli exceptions to handle connection errors cleanly
mysqli_report(MYSQLI_REPORT_OFF);

// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ecommerce_db";

// Step 1: Connect to the MySQL server without selecting a database yet
$conn = mysqli_connect($host, $user, $pass);

// Stop execution if MySQL server connection fails
if (!$conn) {
    die("Connection failed: Make sure MySQL is running in XAMPP. (" . mysqli_connect_error() . ")");
}

// Step 2: Create the database automatically if it does not exist
$create_db_sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($conn, $create_db_sql)) {
    die("Error creating database: " . mysqli_error($conn));
}

// Step 3: Select the database and set UTF-8 encoding
mysqli_select_db($conn, $dbname);
mysqli_set_charset($conn, "utf8mb4");

// Step 4: Create the products table if it does not exist
$create_products_sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL
)";
if (!mysqli_query($conn, $create_products_sql)) {
    die("Error creating products table: " . mysqli_error($conn));
}

// Step 5: Create the orders table if it does not exist
$create_orders_sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    items TEXT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($conn, $create_orders_sql)) {
    die("Error creating orders table: " . mysqli_error($conn));
}

// Step 6: Insert the 10 initial products only if the products table is empty
$check_sql = "SELECT COUNT(*) AS total FROM products";
$check_result = mysqli_query($conn, $check_sql);
$row = mysqli_fetch_assoc($check_result);

if ((int)$row["total"] === 0) {
    $seed_products_sql = "INSERT INTO products (name, price, category, image) VALUES
        ('samsung a27', 16250.00, 'tech', 'img/samsung_a27.jfif'),
        ('Apple AirPods Pro', 11999.00, 'tech', 'img/airpods.jfif'),
        ('Canon EOS 800D DSLR', 46000.00, 'tech', 'img/camera.jfif'),
        ('Hp Elitebook 840 pc', 15500.00, 'tech', 'img/hp-elite.jfif'),
        ('headphones', 490.00, 'tech', 'img/headphones.jpg'),
        ('leetcode hoodie', 1000.00, 'cloth', 'img/leetcode_hoodie.jfif'),
        ('code hoodie', 550.00, 'cloth', 'img/code-hoodie.jfif'),
        ('code shirt', 290.00, 'cloth', 'img/code-shirt.jfif'),
        ('python shirt', 300.00, 'cloth', 'img/python-shirt.jfif'),
        ('blue code hoodie', 490.00, 'cloth', 'img/code-hoodie-blue.jfif')";

    if (!mysqli_query($conn, $seed_products_sql)) {
        die("Error inserting initial products: " . mysqli_error($conn));
    }
}
?>