<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

try {
    $pdo = getConnection();
    
    // Get dashboard statistics
    $totalItems = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
    $totalStock = $pdo->query("SELECT COALESCE(SUM(stock), 0) FROM items")->fetchColumn();
    $lowStockAlerts = $pdo->query("SELECT COUNT(*) FROM items WHERE stock <= threshold")->fetchColumn();
    
    // Get sales this month
    list($startDate, $endDate) = getCurrentMonthRange();
    $salesThisMonth = $pdo->prepare("SELECT COUNT(*) FROM sales WHERE DATE(sale_date) BETWEEN ? AND ?");
    $salesThisMonth->execute([$startDate, $endDate]);
    $salesThisMonth = $salesThisMonth->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_items' => (int)$totalItems,
            'total_stock' => (int)$totalStock,
            'low_stock_alerts' => (int)$lowStockAlerts,
            'sales_this_month' => (int)$salesThisMonth
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
