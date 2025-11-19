<?php
// Database configuration for XAMPP
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP password is empty
define('DB_NAME', 'nike_store');

// First, connect without database to create it if needed
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

// Check connection
if($conn === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if(mysqli_query($conn, $sql)){
    // Select the database
    mysqli_select_db($conn, DB_NAME);
    
    // Create users table if it doesn't exist
    $create_users = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        fullname VARCHAR(100),
        birthdate DATE,
        address TEXT,
        contact VARCHAR(20),
        bio TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $create_users);
    
    // Create products table if it doesn't exist
    $create_products = "CREATE TABLE IF NOT EXISTS products (
        id INT(11) NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        stock INT(11) DEFAULT 10,
        image_url VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $create_products);
    
    // Check if products table is empty and insert sample data
    $check_products = "SELECT COUNT(*) as count FROM products";
    $result = mysqli_query($conn, $check_products);
    $row = mysqli_fetch_assoc($result);
    
    if($row['count'] == 0){
        $insert_products = "INSERT INTO products (name, description, price, stock, image_url) VALUES
        ('Air Max 270', 'Comfortable running shoes with air cushioning', 150.00, 15, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400'),
        ('React Infinity', 'Innovative running shoes with React technology', 160.00, 12, 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=400'),
        ('ZoomX Vaporfly', 'Professional racing shoes for maximum performance', 250.00, 8, 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=400'),
        ('Pegasus 38', 'Versatile running shoes for everyday training', 120.00, 20, 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=400')";
        mysqli_query($conn, $insert_products);
    }
    
    // Create cart table
    $create_cart = "CREATE TABLE IF NOT EXISTS cart (
        id INT(11) NOT NULL AUTO_INCREMENT,
        user_id INT(11) NOT NULL,
        product_id INT(11) NOT NULL,
        quantity INT(11) DEFAULT 1,
        added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $create_cart);
    
    // Create orders table
    $create_orders = "CREATE TABLE IF NOT EXISTS orders (
        id INT(11) NOT NULL AUTO_INCREMENT,
        user_id INT(11) NOT NULL,
        total_amount DECIMAL(10, 2) NOT NULL,
        status VARCHAR(50) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $create_orders);
    
    // Create order_items table
    $create_order_items = "CREATE TABLE IF NOT EXISTS order_items (
        id INT(11) NOT NULL AUTO_INCREMENT,
        order_id INT(11) NOT NULL,
        product_id INT(11) NOT NULL,
        quantity INT(11) NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        PRIMARY KEY (id),
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $create_order_items);
    
} else {
    die("ERROR: Could not create database. " . mysqli_error($conn));
}
?>