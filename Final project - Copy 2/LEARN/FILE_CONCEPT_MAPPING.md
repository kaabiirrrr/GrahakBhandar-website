# 📁 File-by-File Concept Mapping & Logic Guide
## Understanding Every File in Your Project

---

## 🏗️ **Project Structure Overview**

```
grahak_bhandar/
├── 📄 Core System Files (9)
├── 📁 api/ (11 backend files)
├── 📁 css/ (1 styling file)
├── 📁 js/ (1 JavaScript file)
├── 📁 includes/ (1 shared component)
└── 📚 Documentation (5 files)
```

---

## 📄 **CORE SYSTEM FILES**

### **1. `index.php` - Entry Point**
**🎯 Concepts:** Session Management, HTTP Redirects, Application Flow Control

**📋 Logic:**
```php
<?php
require_once 'config.php';  // Load configuration

// Check authentication status
if (isLoggedIn()) {
    header('Location: dashboard.php');  // Redirect authenticated users
} else {
    header('Location: login.php');      // Redirect unauthenticated users
}
exit;  // Stop execution after redirect
?>
```

**🔍 What You Need to Know:**
- **PHP Sessions:** How `isLoggedIn()` checks session variables
- **HTTP Headers:** How `header('Location: ...')` redirects users
- **Application Flow:** Why this file acts as a traffic controller
- **Security:** Why we use `exit` after redirects

---

### **2. `config.php` - Configuration Hub**
**🎯 Concepts:** Database Connection, PDO, Singleton Pattern, Authentication Constants, Utility Functions

**📋 Logic Breakdown:**

#### **Database Configuration:**
```php
define('DB_HOST', 'localhost');    // Database server
define('DB_USER', 'root');         // Database username
define('DB_PASS', '');             // Database password
define('DB_NAME', 'grahak_bhandar'); // Database name
```

#### **Database Connection (Singleton Pattern):**
```php
function getConnection() {
    static $connection = null;  // Static variable persists between calls
    
    if ($connection === null) { // Create connection only once
        $connection = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USER, DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    return $connection;
}
```

#### **Authentication System:**
```php
define('AUTH_USER', 'gpnashik');     // Login username
define('AUTH_PASS', 'gpnashik123');  // Login password

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
```

**🔍 What You Need to Know:**
- **PDO vs MySQLi:** Why PDO is better (database independence, prepared statements)
- **Singleton Pattern:** Why we use static variable for single connection
- **Security:** How prepared statements prevent SQL injection
- **Session Management:** How PHP sessions work for authentication
- **Constants vs Variables:** When to use `define()` vs `$variable`

---

### **3. `login.php` - User Authentication**
**🎯 Concepts:** Form Processing, Session Management, Input Validation, Security, HTML/PHP Integration

**📋 Logic Flow:**

#### **Session Initialization:**
```php
session_destroy();  // Clear any existing session
session_start();    // Start fresh session
```

#### **Form Processing:**
```php
if ($_POST) {  // Check if form was submitted
    $username = $_POST['username'] ?? '';  // Null coalescing operator
    $password = $_POST['password'] ?? '';
    
    // Validate credentials
    if ($username === AUTH_USER && $password === AUTH_PASS) {
        $_SESSION['logged_in'] = true;      // Set session flag
        $_SESSION['username'] = $username;  // Store username
        header('Location: dashboard.php');  // Redirect to dashboard
        exit;
    } else {
        $error = 'Invalid username or password';  // Set error message
    }
}
```

#### **HTML Form Integration:**
```html
<form method="POST" action="">
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
```

**🔍 What You Need to Know:**
- **POST vs GET:** Why we use POST for sensitive data
- **Null Coalescing Operator:** `??` prevents undefined index errors
- **Session Security:** Why we destroy/recreate sessions
- **Form Validation:** Client-side (HTML5) vs server-side (PHP)
- **Error Handling:** How to display user-friendly error messages

---

### **4. `dashboard.php` - Main Dashboard**
**🎯 Concepts:** Data Aggregation, SQL Queries, Chart Integration, Template Rendering

**📋 Logic Flow:**

#### **Authentication Check:**
```php
require_once 'config.php';
requireLogin();  // Redirect if not logged in
```

#### **Data Retrieval:**
```php
$pdo = getConnection();

// Get total counts
$total_items = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Get low stock items
$low_stock_items = $pdo->query("
    SELECT COUNT(*) FROM items WHERE stock <= threshold
")->fetchColumn();

// Get today's sales
$today_sales = $pdo->query("
    SELECT COALESCE(SUM(total), 0) FROM sales 
    WHERE DATE(sale_date) = CURDATE()
")->fetchColumn();
```

#### **Recent Sales:**
```php
$recent_sales = $pdo->query("
    SELECT s.*, i.name as item_name, c.name as category_name
    FROM sales s
    JOIN items i ON s.item_id = i.id
    JOIN categories c ON i.category_id = c.id
    ORDER BY s.sale_date DESC
    LIMIT 5
")->fetchAll();
```

**🔍 What You Need to Know:**
- **SQL Aggregation:** COUNT(), SUM(), COALESCE() functions
- **JOIN Operations:** How to combine data from multiple tables
- **Date Functions:** CURDATE(), DATE() for date filtering
- **Data Presentation:** How to format data for display
- **Chart Integration:** How JavaScript charts receive PHP data

---

### **5. `categories.php` - Category Management**
**🎯 Concepts:** CRUD Operations, Modal Windows, AJAX Integration, Data Tables

**📋 Logic Flow:**

#### **Data Retrieval:**
```php
$categories = $pdo->query("
    SELECT c.*, COUNT(i.id) as item_count 
    FROM categories c 
    LEFT JOIN items i ON c.id = i.category_id 
    GROUP BY c.id 
    ORDER BY c.name
")->fetchAll();
```

#### **Frontend Integration:**
```html
<button onclick="editCategory(<?php echo $category['id']; ?>)">Edit</button>
<button onclick="deleteCategory(<?php echo $category['id']; ?>)">Delete</button>
```

**🔍 What You Need to Know:**
- **LEFT JOIN:** Why we use it to include categories with zero items
- **GROUP BY:** How to aggregate data by category
- **Modal Windows:** Bootstrap modal for user interactions
- **AJAX Calls:** How JavaScript communicates with PHP APIs
- **Event Handling:** onclick events and JavaScript functions

---

### **6. `inventory.php` - Item Management**
**🎯 Concepts:** Advanced CRUD, Foreign Key Relationships, Stock Management, Search/Filter

**📋 Logic Flow:**

#### **Complex Data Retrieval:**
```php
$items = $pdo->query("
    SELECT i.*, c.name as category_name,
           CASE 
               WHEN i.stock <= i.threshold THEN 'low-stock'
               ELSE 'normal'
           END as stock_status
    FROM items i
    JOIN categories c ON i.category_id = c.id
    ORDER BY i.name
")->fetchAll();
```

#### **Stock Status Logic:**
```sql
CASE 
    WHEN i.stock <= i.threshold THEN 'low-stock'
    ELSE 'normal'
END as stock_status
```

**🔍 What You Need to Know:**
- **CASE Statements:** Conditional logic in SQL
- **Foreign Key Relationships:** How items link to categories
- **Stock Management:** Business logic for low stock alerts
- **Search/Filter:** SQL WHERE clauses with LIKE operator
- **Form Validation:** Both client-side and server-side validation

---

### **7. `sales.php` - Sales Recording**
**🎯 Concepts:** Transaction Management, Real-time Updates, Business Logic, Stock Deduction

**📋 Logic Flow:**

#### **Available Items Display:**
```php
$items = $pdo->query("
    SELECT i.*, c.name as category_name 
    FROM items i 
    JOIN categories c ON i.category_id = c.id 
    WHERE i.stock > 0 
    ORDER BY c.name, i.name
")->fetchAll();
```

#### **Transaction Processing Logic (in API):**
```php
$pdo->beginTransaction();  // Start transaction

try {
    // Insert sale record
    $stmt = $pdo->prepare("
        INSERT INTO sales (item_id, quantity, unit_price, total) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$item_id, $quantity, $unit_price, $total]);
    
    // Update item stock
    $stmt = $pdo->prepare("
        UPDATE items SET stock = stock - ? WHERE id = ?
    ");
    $stmt->execute([$quantity, $item_id]);
    
    $pdo->commit();  // Commit transaction
} catch (Exception $e) {
    $pdo->rollback();  // Rollback on error
    throw $e;
}
```

**🔍 What You Need to Know:**
- **Database Transactions:** ACID properties, rollback, commit
- **Business Logic:** Automatic stock deduction on sales
- **Error Handling:** Try-catch blocks for database operations
- **Real-time Updates:** How frontend refreshes after operations
- **Data Validation:** Ensuring quantity doesn't exceed stock

---

### **8. `reports.php` - Report Generation**
**🎯 Concepts:** Data Analytics, Export Functionality, Date Filtering, File Generation

**📋 Logic Flow:**

#### **Date Range Filtering:**
```php
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

$sales = $pdo->prepare("
    SELECT s.*, i.name as item_name, c.name as category_name
    FROM sales s
    JOIN items i ON s.item_id = i.id
    JOIN categories c ON i.category_id = c.id
    WHERE DATE(s.sale_date) BETWEEN ? AND ?
    ORDER BY s.sale_date DESC
");
$sales->execute([$start_date, $end_date]);
```

#### **Summary Calculations:**
```php
$summary = $pdo->prepare("
    SELECT 
        COUNT(*) as total_sales,
        SUM(quantity) as total_quantity,
        SUM(total) as total_revenue
    FROM sales 
    WHERE DATE(sale_date) BETWEEN ? AND ?
");
$summary->execute([$start_date, $end_date]);
```

**🔍 What You Need to Know:**
- **Date Functions:** DATE(), BETWEEN for date filtering
- **Report Logic:** How to aggregate sales data
- **Export Functionality:** CSV and PDF generation
- **User Experience:** Date pickers and form handling
- **Business Intelligence:** Creating meaningful reports

---

### **9. `setup_database.php` - Database Setup**
**🎯 Concepts:** Database Administration, DDL Commands, Error Handling

**📋 Logic Flow:**

#### **Database Creation:**
```php
$pdo = new PDO("mysql:host=localhost;charset=utf8", "root", "");
$pdo->exec("CREATE DATABASE IF NOT EXISTS grahak_bhandar");
$pdo->exec("USE grahak_bhandar");
```

#### **Table Creation:**
```php
$pdo->exec("
    CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");
```

**🔍 What You Need to Know:**
- **DDL vs DML:** Data Definition vs Data Manipulation Language
- **Database Design:** Primary keys, foreign keys, constraints
- **Error Handling:** Try-catch for database operations
- **Setup Scripts:** Automated database initialization

---

## 📁 **API FOLDER - Backend Endpoints**

### **API Architecture Concept:**
All API files follow the same pattern:
1. **Authentication Check**
2. **Input Validation**
3. **Database Operation**
4. **JSON Response**

### **1. `api/save_category.php`**
**🎯 Concepts:** RESTful API, Input Sanitization, Duplicate Prevention

**📋 Logic:**
```php
// Validate input
$name = trim($_POST['name'] ?? '');
if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Name required']);
    exit;
}

// Check for duplicates
$check = $pdo->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
$check->execute([$name, $id]);

if ($check->rowCount() > 0) {
    echo json_encode(['success' => false, 'message' => 'Category already exists']);
    exit;
}

// Insert or update
if ($id) {
    $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $stmt->execute([$name, $id]);
} else {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);
}

echo json_encode(['success' => true, 'message' => 'Category saved successfully']);
```

### **2. `api/save_item.php`**
**🎯 Concepts:** Multi-field Validation, Numeric Validation, Foreign Key Relationships

### **3. `api/record_sale.php`**
**🎯 Concepts:** Transaction Management, Stock Validation, Business Logic

### **4. `api/delete_category.php`**
**🎯 Concepts:** Cascade Delete, Foreign Key Constraints, Confirmation Logic

### **5. `api/dashboard_stats.php`**
**🎯 Concepts:** Data Aggregation, JSON API Response, Real-time Statistics

### **6. `api/sales_chart.php`**
**🎯 Concepts:** Chart Data Formatting, Date Grouping, JSON for Charts

### **7. `api/export_report.php`**
**🎯 Concepts:** File Generation, HTTP Headers, CSV Format

### **8. `api/check_low_stock.php`**
**🎯 Concepts:** Alert Systems, Threshold Comparison, Notification Logic

### **9. `api/get_item.php`**
**🎯 Concepts:** Single Record Retrieval, JSON Response, Data Formatting

### **10. `api/undo_sale.php`**
**🎯 Concepts:** Reverse Operations, Stock Restoration, Time-based Logic

### **11. `api/delete_item.php`**
**🎯 Concepts:** Cascade Effects, Related Data Cleanup, Confirmation

---

## 🎨 **FRONTEND FILES**

### **1. `css/style.css`**
**🎯 Concepts:** Custom Styling, Bootstrap Override, Responsive Design

**📋 Key Styles:**
```css
/* Login page styling */
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Low stock alerts */
.low-stock {
    background-color: #ffebee !important;
    color: #c62828;
}

/* Responsive cards */
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-2px);
}
```

### **2. `js/main.js`**
**🎯 Concepts:** DOM Manipulation, AJAX Calls, Event Handling, User Feedback

**📋 Key Functions:**
```javascript
// Generic AJAX function
function makeAjaxCall(url, data, successCallback) {
    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json',
        success: successCallback,
        error: function() {
            alert('Error occurred');
        }
    });
}

// Real-time form submission
function saveCategory() {
    const formData = $('#categoryForm').serialize();
    makeAjaxCall('api/save_category.php', formData, function(response) {
        if (response.success) {
            location.reload(); // Refresh page
        } else {
            alert(response.message);
        }
    });
}
```

---

## 📝 **SHARED COMPONENTS**

### **1. `includes/sidebar.php`**
**🎯 Concepts:** Template Reusability, Navigation Structure, Active State Management

**📋 Logic:**
```php
$current_page = basename($_SERVER['PHP_SELF']);

// Determine active menu item
$menu_items = [
    'dashboard.php' => ['Dashboard', 'fas fa-tachometer-alt'],
    'categories.php' => ['Categories', 'fas fa-tags'],
    'inventory.php' => ['Inventory', 'fas fa-boxes'],
    'sales.php' => ['Sales', 'fas fa-shopping-cart'],
    'reports.php' => ['Reports', 'fas fa-chart-bar']
];

foreach ($menu_items as $page => $info) {
    $active = ($current_page === $page) ? 'active' : '';
    echo "<li class='nav-item'>";
    echo "<a href='{$page}' class='nav-link {$active}'>";
    echo "<i class='{$info[1]}'></i> {$info[0]}";
    echo "</a></li>";
}
```

---

## 🗄️ **DATABASE FILE**

### **1. `database.sql`**
**🎯 Concepts:** Database Schema Design, Relationships, Constraints, Data Types

**📋 Key Design Decisions:**

#### **Table Relationships:**
```sql
-- One-to-Many: Category -> Items
FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE

-- One-to-Many: Item -> Sales
FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
```

#### **Data Integrity:**
```sql
-- Prevent duplicate categories
name VARCHAR(100) NOT NULL UNIQUE

-- Ensure positive values
price DECIMAL(10,2) NOT NULL
stock INT NOT NULL
threshold INT NOT NULL DEFAULT 5
```

#### **Automatic Timestamps:**
```sql
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
```

---

## 🎯 **CONCEPT SUMMARY BY FILE**

| File | Primary Concepts | Secondary Concepts |
|------|-----------------|-------------------|
| `index.php` | Session Management, Redirects | Application Flow Control |
| `config.php` | PDO, Singleton Pattern, Constants | Security, Utility Functions |
| `login.php` | Form Processing, Authentication | Session Security, Input Validation |
| `dashboard.php` | Data Aggregation, SQL Joins | Chart Integration, Template Rendering |
| `categories.php` | CRUD Operations, AJAX | Modal Windows, Event Handling |
| `inventory.php` | Advanced CRUD, Stock Management | Search/Filter, Foreign Keys |
| `sales.php` | Transaction Management, Business Logic | Real-time Updates, Validation |
| `reports.php` | Data Analytics, Export Functions | Date Filtering, File Generation |
| `api/*.php` | RESTful APIs, JSON Responses | Input Validation, Error Handling |
| `css/style.css` | Responsive Design, Custom Styling | Bootstrap Override, UI/UX |
| `js/main.js` | DOM Manipulation, AJAX | Event Handling, User Feedback |
| `includes/sidebar.php` | Template Reusability, Navigation | Active State Management |
| `database.sql` | Schema Design, Relationships | Data Integrity, Constraints |

---

**🎓 This mapping shows you exactly which concepts are implemented in which files, making it easier to study and explain your project systematically!**
