<?php
/**
 * Configuration File for Inventory Management System
 * Contains database settings, authentication, and utility functions
 */

// ==============================================
// DATABASE CONFIGURATION
// ==============================================
define('DB_HOST', 'localhost');           // Database server host
define('DB_USER', 'root');                // Database username
define('DB_PASS', '');                    // Database password (empty for XAMPP)
define('DB_NAME', 'grahak_bhandar');      // Database name

/**
 * Create and return database connection using PDO
 * Uses singleton pattern to ensure only one connection
 * @return PDO Database connection object
 */
function getConnection() {
    static $connection = null;
    
    // Create connection only if it doesn't exist
    if ($connection === null) {
        try {
            $connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Throw exceptions on errors
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // Return associative arrays
                    PDO::ATTR_EMULATE_PREPARES => false                 // Use real prepared statements
                ]
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    return $connection;
}

// ==============================================
// AUTHENTICATION SETTINGS
// ==============================================
define('AUTH_USER', 'gpnashik');          // Login username
define('AUTH_PASS', 'gpnashik123');       // Login password

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is currently logged in
 * @return bool True if logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Redirect to login page if user is not authenticated
 * Call this function on pages that require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// ==============================================
// UTILITY FUNCTIONS
// ==============================================

/**
 * Format number as currency with rupee symbol
 * @param float $amount Amount to format
 * @return string Formatted currency string
 */
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Get start and end dates for current month
 * @return array [start_date, end_date] in Y-m-d format
 */
function getCurrentMonthRange() {
    $start = date('Y-m-01');  // First day of current month
    $end = date('Y-m-t');     // Last day of current month
    return [$start, $end];
}

?>
