-- =====================================================
-- INVENTORY MANAGEMENT SYSTEM - DATABASE SCHEMA
-- =====================================================
-- This file creates the complete database structure
-- for a simple inventory management system
-- =====================================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS grahak_bhandar;
USE grahak_bhandar;

-- =====================================================
-- TABLE 1: CATEGORIES
-- Stores product categories (Books, Stationery, etc.)
-- =====================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,              -- Unique category ID
    name VARCHAR(100) NOT NULL UNIQUE,              -- Category name (must be unique)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- When category was created
);

-- =====================================================
-- TABLE 2: ITEMS
-- Stores all products/items in inventory
-- =====================================================
CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,                                      -- Unique item ID
    name VARCHAR(255) NOT NULL,                                             -- Item name
    category_id INT NOT NULL,                                               -- Links to categories table
    price DECIMAL(10,2) NOT NULL,                                          -- Item price (up to 99999999.99)
    stock INT NOT NULL,                                                     -- Current stock quantity
    threshold INT NOT NULL DEFAULT 5,                                      -- Low stock warning level
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,                        -- When item was added
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, -- Last update time
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE  -- Delete items if category deleted
);

-- =====================================================
-- TABLE 3: SALES
-- Records all sales transactions
-- =====================================================
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,                              -- Unique sale ID
    item_id INT NOT NULL,                                           -- Links to items table
    quantity INT NOT NULL,                                          -- Quantity sold
    unit_price DECIMAL(10,2) NOT NULL,                             -- Price per unit at time of sale
    total DECIMAL(10,2) NOT NULL,                                  -- Total amount (quantity × unit_price)
    sale_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,         -- When sale occurred
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE   -- Delete sales if item deleted
);

-- =====================================================
-- SAMPLE DATA FOR TESTING
-- =====================================================

-- Add sample categories
INSERT INTO categories (name) VALUES 
('Books'),           -- Category 1: Books
('Stationery');      -- Category 2: Stationery

-- Add sample items
INSERT INTO items (name, category_id, price, stock, threshold) VALUES 
('Physics Workbook', 1, 120.00, 25, 5),      -- Book with good stock
('Chemistry Workbook', 1, 125.00, 15, 5),    -- Book with medium stock
('Mathematics Workbook', 1, 100.00, 8, 5),   -- Book with low stock
('Computer Science Book', 1, 140.00, 20, 5), -- Book with good stock
('Notebook Pages', 2, 20.00, 50, 10),        -- Stationery with high stock
('Java Programming Guide', 1, 90.00, 12, 5), -- Programming book
('PHP Development Manual', 1, 120.00, 3, 5); -- Book with very low stock

-- Add sample sales for demonstration
INSERT INTO sales (item_id, quantity, unit_price, total, sale_date) VALUES 
(5, 2, 20.00, 40.00, '2024-01-15 10:30:00'),  -- Sold 2 notebook pages
(1, 1, 120.00, 120.00, '2024-01-16 14:20:00'), -- Sold 1 physics workbook
(2, 1, 125.00, 125.00, '2024-01-17 09:15:00'), -- Sold 1 chemistry workbook
(5, 1, 20.00, 20.00, '2024-01-18 16:45:00'),   -- Sold 1 more notebook pages
(3, 2, 100.00, 200.00, '2024-01-19 11:30:00'); -- Sold 2 math workbooks

-- =====================================================
-- DATABASE SETUP COMPLETE
-- You can now access the system at: http://localhost/your-project/
-- =====================================================
