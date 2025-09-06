<?php
// Simple database setup script
echo "<h2>Grahak Bhandar - Database Setup</h2>";

try {
    // First, create database connection without specifying database
    $pdo = new PDO("mysql:host=localhost;charset=utf8", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "<p style='color: green;'>✅ Connected to MySQL successfully!</p>";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS grahak_bhandar");
    echo "<p style='color: green;'>✅ Database 'grahak_bhandar' created successfully!</p>";
    
    // Switch to the new database
    $pdo->exec("USE grahak_bhandar");
    
    // Create tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p style='color: green;'>✅ Categories table created!</p>";
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            category_id INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL,
            threshold INT NOT NULL DEFAULT 5,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        )
    ");
    echo "<p style='color: green;'>✅ Items table created!</p>";
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS sales (
            id INT AUTO_INCREMENT PRIMARY KEY,
            item_id INT NOT NULL,
            quantity INT NOT NULL,
            unit_price DECIMAL(10,2) NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            sale_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
        )
    ");
    echo "<p style='color: green;'>✅ Sales table created!</p>";
    
    // Insert sample data
    $pdo->exec("INSERT IGNORE INTO categories (name) VALUES ('workbooks'), ('pages')");
    echo "<p style='color: green;'>✅ Sample categories added!</p>";
    
    $pdo->exec("
        INSERT IGNORE INTO items (name, category_id, price, stock, threshold) VALUES 
        ('physics workbook', 1, 120.00, 12, 5),
        ('chemistry workbook', 1, 125.00, 15, 5),
        ('math wo', 1, 100.00, 15, 5),
        ('cms workbook', 1, 140.00, 15, 5),
        ('pages', 2, 20.00, 46, 10),
        ('Java Manual', 1, 90.00, 60, 5),
        ('PHP Manual', 1, 120.00, 3, 5)
    ");
    echo "<p style='color: green;'>✅ Sample items added!</p>";
    
    $pdo->exec("
        INSERT IGNORE INTO sales (item_id, quantity, unit_price, total, sale_date) VALUES 
        (5, 1, 20.00, 20.00, '2024-07-20 10:30:00'),
        (5, 1, 20.00, 20.00, '2024-07-21 11:15:00'),
        (5, 1, 20.00, 20.00, '2024-07-22 14:20:00'),
        (5, 1, 20.00, 20.00, '2024-07-23 16:45:00')
    ");
    echo "<p style='color: green;'>✅ Sample sales data added!</p>";
    
    echo "<h3 style='color: green;'>🎉 Database setup completed successfully!</h3>";
    echo "<p><a href='http://localhost/grahak-bhandar/' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Open Grahak Bhandar</a></p>";
    echo "<p><small>Login with: <strong>gpnashik</strong> / <strong>gpnashik123</strong></small></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure MySQL is running in XAMPP Control Panel.</p>";
}
?>

<style>
    body { 
        font-family: Arial, sans-serif; 
        max-width: 600px; 
        margin: 50px auto; 
        padding: 20px;
        background: #f5f5f5;
    }
    h2 { color: #333; }
</style>
