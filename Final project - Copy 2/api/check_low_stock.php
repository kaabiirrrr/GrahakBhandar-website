<?php
// check_low_stock.php - Periodic Low Stock Checker (for cron jobs)
require_once '../config.php';
require_once '../includes/alert_helper.php';
require_once '../includes/alert_config.php';

// This script can be run via cron job to check for low stock items
// Example cron job: 0 9 * * * php /path/to/your/project/api/check_low_stock.php

function checkLowStockItems() {
    try {
        $pdo = getConnection();
        
        // Get all items where stock is at or below threshold
        $stmt = $pdo->prepare("
            SELECT i.id, i.name, i.stock, i.threshold, c.name as category_name
            FROM items i 
            JOIN categories c ON i.category_id = c.id 
            WHERE i.stock <= i.threshold
            ORDER BY i.stock ASC
        ");
        $stmt->execute();
        $lowStockItems = $stmt->fetchAll();
        
        $alertsSent = 0;
        $summary = [];
        
        foreach ($lowStockItems as $item) {
            // Check if we've already sent an alert for this item recently
            if (!shouldSendAlert($item['id'])) {
                continue;
            }
            
            // Send alert
            $alertSent = sendStockAlert($item['name'], $item['stock']);
            
            if ($alertSent) {
                $alertsSent++;
                recordAlertSent($item['id']);
                $summary[] = [
                    'name' => $item['name'],
                    'stock' => $item['stock'],
                    'threshold' => $item['threshold'],
                    'category' => $item['category_name']
                ];
            }
        }
        
        // Send summary email if multiple items are low
        if (count($summary) > 1) {
            sendSummaryAlert($summary);
        }
        
        return [
            'total_low_stock' => count($lowStockItems),
            'alerts_sent' => $alertsSent,
            'items' => $summary
        ];
        
    } catch (Exception $e) {
        error_log("Low stock check failed: " . $e->getMessage());
        return false;
    }
}

function shouldSendAlert($itemId) {
    try {
        $pdo = getConnection();
        
        // Check if we've sent an alert for this item within the cooldown period
        $cooldownHours = ALERT_COOLDOWN_HOURS;
        $stmt = $pdo->prepare("
            SELECT id FROM stock_alerts 
            WHERE item_id = ? AND sent_at > DATE_SUB(NOW(), INTERVAL ? HOUR)
        ");
        $stmt->execute([$itemId, $cooldownHours]);
        
        return !$stmt->fetch(); // Return true if no recent alert found
        
    } catch (Exception $e) {
        // If table doesn't exist or other error, allow alert
        return true;
    }
}

function recordAlertSent($itemId) {
    try {
        $pdo = getConnection();
        
        // Create table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS stock_alerts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                item_id INT NOT NULL,
                sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_item_sent (item_id, sent_at)
            )
        ");
        
        // Record the alert
        $stmt = $pdo->prepare("INSERT INTO stock_alerts (item_id) VALUES (?)");
        $stmt->execute([$itemId]);
        
    } catch (Exception $e) {
        error_log("Failed to record alert: " . $e->getMessage());
    }
}

function sendSummaryAlert($items) {
    try {
        $subject = "🚨 Daily Low Stock Summary - " . count($items) . " Items Need Attention";
        
        $message = "Daily Low Stock Report for " . STORE_NAME . "\n";
        $message .= "Date: " . date('Y-m-d H:i:s') . "\n\n";
        $message .= "The following items need immediate restocking:\n\n";
        
        foreach ($items as $item) {
            $message .= "• {$item['name']} ({$item['category']})\n";
            $message .= "  Current Stock: {$item['stock']} units\n";
            $message .= "  Threshold: {$item['threshold']} units\n\n";
        }
        
        $message .= "Please take immediate action to restock these items.\n\n";
        $message .= "This is an automated summary from your inventory management system.";
        
        // Send email summary
        $headers = "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "X-Priority: 1\r\n";
        
        mail(ADMIN_EMAIL, $subject, $message, $headers);
        
    } catch (Exception $e) {
        error_log("Failed to send summary alert: " . $e->getMessage());
    }
}

// Run the check if script is called directly
if (php_sapi_name() === 'cli' || !isset($_SERVER['HTTP_HOST'])) {
    // Command line execution
    $result = checkLowStockItems();
    
    if ($result) {
        echo "Low Stock Check Completed:\n";
        echo "- Total low stock items: {$result['total_low_stock']}\n";
        echo "- Alerts sent: {$result['alerts_sent']}\n";
        
        if (!empty($result['items'])) {
            echo "\nItems alerted:\n";
            foreach ($result['items'] as $item) {
                echo "- {$item['name']}: {$item['stock']} units\n";
            }
        }
    } else {
        echo "Low stock check failed. Check error logs.\n";
    }
} else {
    // Web execution (for testing)
    header('Content-Type: application/json');
    
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    
    $result = checkLowStockItems();
    echo json_encode($result);
}
?>
