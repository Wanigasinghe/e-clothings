-- OceanWear E-commerce Database Schema
-- Created for XAMPP/MySQL local development

CREATE DATABASE IF NOT EXISTS ecommerce_clothing;
USE ecommerce_clothing;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock INT DEFAULT 0,
    image_url VARCHAR(500),
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_address TEXT,
    payment_method VARCHAR(50),
    status ENUM('processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'processing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert default admin user
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@oceanwear.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample products
INSERT IGNORE INTO products (id, name, description, price, category, stock, image_url, featured, created_at, updated_at) VALUES
(1, 'Ocean Blue Shirt', 'Premium cotton shirt with oceanic patterns. Perfect for casual and semi-formal occasions.', 1299.00, 'Men', 25, 'https://images.pexels.com/photos/769733/pexels-photo-769733.jpeg', 1, '2025-08-30 23:15:59', '2025-08-30 23:15:59'),
(2, 'Coastal Breeze Dress', 'Elegant summer dress inspired by coastal winds. Lightweight and comfortable fabric.', 2199.00, 'Women', 30, 'https://images.pexels.com/photos/1043474/pexels-photo-1043474.jpeg', 1, '2025-08-30 23:15:59', '2025-08-30 23:15:59'),
(3, 'Tidal Wave Jeans', 'Premium denim jeans with wave-inspired stitching details. Durable and stylish.', 2799.00, 'Men', 40, 'https://images.pexels.com/photos/1082529/pexels-photo-1082529.jpeg', 1, '2025-08-30 23:15:59', '2025-08-30 23:15:59'),
(4, 'Seashell Blouse', 'Delicate blouse with seashell patterns. Perfect for beach outings and summer events.', 1599.00, 'Women', 35, '/884/public/seashellblouse.jpeg', 1, '2025-08-30 23:15:59', '2025-08-31 00:05:34'),
(5, 'Nautical Jacket', 'Waterproof jacket with nautical styling. Ideal for outdoor adventures.', 3499.00, 'Men', 20, '/884/public/nauticaljacket.jpeg', 0, '2025-08-30 23:15:59', '2025-08-31 00:05:56'),
(6, 'Pearl Necklace', 'Elegant pearl necklace inspired by ocean treasures. Perfect for special occasions.', 4999.00, 'Accessories', 15, '/884/public/pearlnecklace.jpeg', 1, '2025-08-30 23:15:59', '2025-08-31 00:06:20'),
(7, 'Coral Skirt', 'Flowing skirt with coral-inspired patterns. Comfortable and stylish for any occasion.', 1899.00, 'Women', 25, '/884/public/coralskirt.jpeg', 0, '2025-08-30 23:15:59', '2025-08-31 00:06:38'),
(8, 'Wave Pattern T-Shirt', 'Casual t-shirt with abstract wave patterns. Made from organic cotton.', 899.00, 'Men', 50, '/884/public/wavepatterntshirt.jpeg', 0, '2025-08-30 23:15:59', '2025-08-31 00:06:59'),
(9, 'Deep Sea Handbag', 'Luxury handbag with deep sea blue color. Premium leather construction.', 5999.00, 'Accessories', 12, '/884/public/handbag.jpeg', 0, '2025-08-30 23:15:59', '2025-08-30 23:58:39'),
(10, 'Sailor Stripes Top', 'Classic striped top with modern fit. Perfect for casual and nautical themes.', 1199.00, 'Women', 45, 'https://images.pexels.com/photos/2010812/pexels-photo-2010812.jpeg', 0, '2025-08-30 23:15:59', '2025-08-30 23:15:59'),
(11, 'Ben 10 Undies', "Perfect and Comfortable for Kids...Its Hero Time...", 150.00, 'Men', 993, '/884/public/ben10undies.jpeg', 1, '2025-08-30 23:15:59', '2025-08-31 00:27:56'),
(12, 'Tidal Shorts', 'Comfortable shorts perfect for beach activities and casual wear.', 1099.00, 'Men', 34, '/884/public/tidalshorts.jpeg', 0, '2025-08-30 23:15:59', '2025-08-31 00:27:56'),
(13, 'Prisoner Uniform', 'Things You Did, Just Forget...Time to be Gentle...', 8500.00, 'Women', 49, '/884/public/pdress.jpeg', 1, '2025-08-31 00:24:02', '2025-08-31 00:31:17'),
(14, 'Prisoner Uniform', 'Things You Did, Just Forget...Time to be Gentle...', 8500.00, 'Men', 50, '/884/public/pdress.jpeg', 1, '2025-08-31 00:24:15', '2025-08-31 00:24:15');

-- Create indexes for better performance
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_products_featured ON products(featured);
CREATE INDEX idx_orders_user_id ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_order_items_product_id ON order_items(product_id);