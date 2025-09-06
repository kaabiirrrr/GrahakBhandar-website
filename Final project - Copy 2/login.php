<?php
/**
 * User Login Page for Inventory Management System
 * 
 * This page handles user authentication by validating credentials
 * and redirecting logged-in users to the dashboard.
 */

require_once 'config.php';  // Include configuration and database functions

// Ensure a fresh session on each page load
session_destroy();
session_start();

$error = '';  // Variable to store error messages

// ==================================================================================
// PROCESS LOGIN FORM SUBMISSION
// ==================================================================================
if ($_POST) {
    // Get submitted credentials (use null coalescing operator for safety)
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validate credentials against predefined constants from config.php
    if ($username === AUTH_USER && $password === AUTH_PASS) {
        // Login successful - set session variables
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        
        // Redirect to dashboard
        header('Location: dashboard.php');
        exit;
    } else {
        // Login failed - set error message
        $error = 'Invalid username or password';
    }
}

// Check if user is already authenticated and redirect if so
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Grahak Bhandar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="fas fa-store"></i> Grahak Bhandar</h2>
                <p>Inventory Management System</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group mb-3">
                    <label for="username" class="form-label">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" class="form-control" id="username" name="username" required 
                           placeholder="Enter username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                
                <div class="form-group mb-4">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" class="form-control" id="password" name="password" required 
                           placeholder="Enter password">
                </div>
                
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
