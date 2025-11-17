-- Create database
CREATE DATABASE IF NOT EXISTS pos_system;
USE pos_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cashier') NOT NULL
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0
);

-- Sales table
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_amount DECIMAL(10,2) NOT NULL,
    change_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sale items table
CREATE TABLE IF NOT EXISTS sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample data
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('cashier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier'); -- password: password

INSERT INTO products (product_name, price, stock) VALUES
-- Espresso-Based Drinks
('Espresso (Single)', 85.00, 100),
('Espresso (Double)', 120.00, 100),
('Americano', 95.00, 100),
('Cappuccino', 135.00, 100),
('Café Latte', 145.00, 100),
('Flat White', 145.00, 100),
('Macchiato', 135.00, 100),
('Mocha', 155.00, 100),
('Cortado', 125.00, 100),
('Affogato', 165.00, 100),

-- Brewed & Pour-Over
('Brewed Coffee (Hot)', 75.00, 100),
('Brewed Coffee (Iced)', 85.00, 100),
('Pour-Over Coffee', 125.00, 100),
('French Press', 135.00, 100),
('Cold Brew', 105.00, 100),

-- Flavored / Specialty Coffees
('Caramel Latte', 165.00, 100),
('Vanilla Latte', 165.00, 100),
('Hazelnut Latte', 165.00, 100),
('White Mocha', 175.00, 100),
('Spanish Latte', 175.00, 100),
('Honey Almond Latte', 185.00, 100),
('Salted Caramel Mocha', 185.00, 100),

-- Iced & Blended Drinks
('Iced Americano', 105.00, 100),
('Iced Latte', 155.00, 100),
('Iced Mocha', 165.00, 100),
('Iced Caramel Macchiato', 165.00, 100),
('Iced Vanilla Latte', 165.00, 100),
('Frappé Mocha', 175.00, 100),
('Frappé Caramel', 175.00, 100),
('Frappé Vanilla', 175.00, 100),
('Frappé Matcha', 185.00, 100),
('Cold Brew with Milk', 125.00, 100),
('Nitro Cold Brew', 135.00, 100),

-- Non-Coffee Beverages
('Matcha Latte (Hot)', 155.00, 100),
('Matcha Latte (Iced)', 165.00, 100),
('Chai Latte', 145.00, 100),
('Hot Chocolate', 125.00, 100),
('Milk Tea', 125.00, 100),
('Thai Milk Tea', 135.00, 100),
('Iced Lemon Tea', 105.00, 100),
('Fruit Tea (Peach)', 125.00, 100),
('Fruit Tea (Lychee)', 125.00, 100),
('Fruit Tea (Mango)', 125.00, 100),
('Smoothie (Strawberry)', 155.00, 100),
('Smoothie (Mango)', 155.00, 100),
('Smoothie (Banana)', 155.00, 100),
('Fresh Orange Juice', 135.00, 100),
('Fresh Apple Juice', 135.00, 100),

-- Pastries & Snacks
('Croissant (Butter)', 65.00, 50),
('Croissant (Chocolate)', 75.00, 50),
('Croissant (Ham & Cheese)', 95.00, 50),
('Muffin (Blueberry)', 55.00, 50),
('Muffin (Chocolate)', 55.00, 50),
('Muffin (Banana)', 55.00, 50),
('Donut', 45.00, 50),
('Chocolate Chip Cookie', 35.00, 50),
('Oatmeal Raisin Cookie', 35.00, 50),
('Brownie', 65.00, 50),
('Cinnamon Roll', 75.00, 50),
('Bagel (Plain)', 45.00, 50),
('Bagel with Cream Cheese', 75.00, 50),
('Bagel with Smoked Salmon', 115.00, 50),
('BLT Sandwich', 125.00, 30),
('Chicken Panini', 135.00, 30),
('Avocado Toast', 105.00, 30),
('Garlic Bread', 65.00, 30),
('Cheese Toast', 55.00, 30),

-- Desserts
('Cheesecake (Classic)', 95.00, 20),
('Cheesecake (Blueberry)', 105.00, 20),
('Cheesecake (Oreo)', 105.00, 20),
('Tiramisu', 115.00, 20),
('Chocolate Cake', 95.00, 20),
('Carrot Cake', 95.00, 20),
('Vanilla Cupcake', 65.00, 30),
('Chocolate Cupcake', 65.00, 30),
('Chocolate Pudding', 55.00, 30),
('Vanilla Mousse', 65.00, 30);
