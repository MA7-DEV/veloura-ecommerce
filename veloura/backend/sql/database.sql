-- Create Database
CREATE DATABASE IF NOT EXISTS veloura_db;
USE veloura_db;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    gender VARCHAR(20),
    image VARCHAR(500),
    description TEXT,
    story TEXT,
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart Table (لكل مستخدم)
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);

-- Orders Table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items Table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Insert Sample Products
INSERT INTO products (name, price, category, gender, image, description) VALUES
('Midnight Velvet', 189.99, 'oriental', 'unisex', 'assets/images/product1.jpg', 'A mysterious blend of dark oud and saffron'),
('Golden Rose', 159.99, 'floral', 'women', 'assets/images/product2.jpg', 'Bulgarian rose meets golden amber'),
('Sapphire Mist', 129.99, 'fresh', 'men', 'assets/images/product3.jpg', 'Cool marine notes with cedarwood'),
('Royal Oud', 249.99, 'woody', 'men', 'assets/images/product4.jpg', 'Ancient oud wood and leather'),
('Velvet Orchid', 139.99, 'floral', 'women', 'assets/images/product5.jpg', 'Exotic orchid and vanilla'),
('Ember Noir', 179.99, 'woody', 'unisex', 'assets/images/product6.jpg', 'Smoky vetiver and tonka bean');

-- Insert Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@veloura.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

