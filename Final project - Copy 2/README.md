# 🏪 Simple Inventory Management System

## 📋 Overview
A clean, simple inventory management system for small businesses to manage products, categories, sales, and generate reports.

## 🏗️ Project Structure
```
inventory-system/
├── index.php              # Entry point (redirects to login)
├── login.php              # User authentication
├── logout.php             # Session cleanup
├── config.php             # Database configuration
├── dashboard.php          # Main dashboard with statistics
├── categories.php         # Category management
├── inventory.php          # Product/item management
├── sales.php              # Sales recording
├── reports.php            # Sales reports and exports
├── database.sql           # Database schema and sample data
├── setup_database.php     # Database setup script
├── api/                   # Backend API endpoints
│   ├── save_category.php  # Add/edit categories
│   ├── delete_category.php # Remove categories
│   ├── save_item.php      # Add/edit items
│   ├── delete_item.php    # Remove items
│   ├── get_item.php       # Fetch item details
│   ├── record_sale.php    # Process sales
│   ├── undo_sale.php      # Reverse sales
│   ├── dashboard_stats.php # Dashboard data
│   ├── sales_chart.php    # Chart data
│   ├── check_low_stock.php # Stock alerts
│   └── export_report.php  # Report generation
├── css/
│   └── style.css          # Custom styles
├── js/
│   └── main.js            # JavaScript functions
└── includes/
    └── sidebar.php        # Navigation menu
```

## 🚀 Quick Setup
1. **Install XAMPP** and start Apache + MySQL
2. **Copy project** to `C:\xampp\htdocs\inventory-system\`
3. **Run setup**: Open `http://localhost/inventory-system/setup_database.php`
4. **Access system**: Go to `http://localhost/inventory-system/`
5. **Login**: Username: `gpnashik`, Password: `gpnashik123`

## 💾 Database Tables
- **categories**: Product categories (id, name, created_at)
- **items**: Products (id, name, category_id, price, stock, threshold)
- **sales**: Sales records (id, item_id, quantity, unit_price, total, sale_date)

## 🎯 Features
- ✅ Dashboard with statistics and charts
- ✅ Category management (add/edit/delete)
- ✅ Inventory management with stock tracking
- ✅ Sales recording with automatic stock updates
- ✅ Low stock alerts
- ✅ Sales reports with CSV/PDF export
- ✅ Responsive design for mobile/desktop

## 🔧 Technologies Used
- **Backend**: PHP 7+ with PDO
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5
- **Charts**: Chart.js

## 📱 Browser Support
Works on all modern browsers (Chrome, Firefox, Safari, Edge)

---
**Simple • Clean • Easy to Understand**
