<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

try {
    $pdo = getConnection();
    
    // Get last 6 months sales data
    $months = [];
    $sales = [];
    
    for ($i = 5; $i >= 0; $i--) {
        $date = date('Y-m', strtotime("-$i months"));
        $monthName = date('M', strtotime("-$i months"));
        
        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(quantity), 0) as total_sales 
            FROM sales 
            WHERE DATE_FORMAT(sale_date, '%Y-%m') = ?
        ");
        $stmt->execute([$date]);
        $result = $stmt->fetchColumn();
        
        $months[] = $monthName;
        $sales[] = (int)$result;
    }
    
    echo json_encode([
        'labels' => $months,
        'values' => $sales
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
