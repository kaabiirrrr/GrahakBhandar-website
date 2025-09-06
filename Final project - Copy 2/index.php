<?php
/**
 * Main Entry Point for Inventory Management System
 * 
 * This file serves as the landing page that redirects users
 * to the appropriate page based on their login status.
 */

require_once 'config.php';

// Check user authentication status and redirect accordingly
if (isLoggedIn()) {
    // User is logged in - redirect to main dashboard
    header('Location: dashboard.php');
} else {
    // User not logged in - redirect to login page
    header('Location: login.php');
}

// Stop script execution after redirect
exit;
?>
