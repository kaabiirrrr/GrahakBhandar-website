<?php
/**
 * User Logout Script for Inventory Management System
 * 
 * This script handles user logout by destroying the session
 * and redirecting to the login page.
 */

require_once 'config.php';  // Include configuration

// Start session to access session variables
session_start();

// Destroy all session data to log out the user
session_destroy();

// Redirect to login page after logout
header('Location: login.php');
exit;
?>
