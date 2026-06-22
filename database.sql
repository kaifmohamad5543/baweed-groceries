CREATE DATABASE IF NOT EXISTS baweed_groceries;
USE baweed_groceries;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS inventory;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    address TEXT,
    email VARCHAR(150),
    phone VARCHAR(20),
    product_supplied VARCHAR(100),
    date_of_supply DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    supplier_id INT,
    quantity_received INT,
    quantity_sold INT DEFAULT 0,
    quantity_available INT,
    total_sales DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100),
    email VARCHAR(150),
    shipping_address TEXT,
    payment_method VARCHAR(50),
    order_status ENUM('Pending','Processing','Delivered') DEFAULT 'Pending',
    total_amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    payment_type ENUM('Credit Card','Debit Card','Cash on Delivery'),
    amount DECIMAL(10,2),
    payment_status ENUM('Paid','Pending') DEFAULT 'Pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(name,email,password,role)
VALUES
('Admin','admin@baweed.com',MD5('admin123'),'admin');

INSERT INTO products(name,price,image,stock,description) VALUES
('Fresh Tomato',1.20,'tomato.jpg',50,'Fresh organic tomatoes'),
('Red Onion',0.90,'onion.jpg',60,'Fresh red onions'),
('Organic Carrot',1.50,'carrot.jpg',45,'Organic carrots'),
('Green Pepper',1.10,'pepper.jpg',40,'Green peppers'),
('Fresh Garlic',0.80,'garlic.jpg',70,'Fresh garlic bulbs'),
('British Potato',1.30,'potato.jpg',80,'Premium British potatoes');

INSERT INTO suppliers(full_name,address,email,phone,product_supplied,date_of_supply)
VALUES
('John Farms','London','john@farms.co.uk','07111111111','Tomato','2026-01-10'),
('Green Valley','Manchester','green@valley.co.uk','07222222222','Onion','2026-01-15'),
('Fresh Harvest','Birmingham','harvest@uk.co.uk','07333333333','Carrot','2026-01-20');