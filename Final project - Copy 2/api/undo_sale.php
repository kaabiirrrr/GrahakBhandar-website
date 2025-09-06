<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $pdo = getConnection();
    
    $sale_id = $_POST['sale_id'] ?? '';
    
    if (empty($sale_id) || !is_numeric($sale_id)) {
        throw new Exception('Valid sale ID is required');
    }
    
    $pdo->beginTransaction();
    
    // Get sale details
    $stmt = $pdo->prepare("SELECT * FROM sales WHERE id = ?");
    $stmt->execute([$sale_id]);
    $sale = $stmt->fetch();
    
    if (!$sale) {
        throw new Exception('Sale not found');
    }
    
    // Check if sale is recent (within last 24 hours)
    $saleTime = strtotime($sale['sale_date']);
    $currentTime = time();
    $timeDiff = $currentTime - $saleTime;
    
    if ($timeDiff > 86400) { // 24 hours = 86400 seconds
        throw new Exception('Cannot undo sale older than 24 hours');
    }
    
    // Restore item stock
    $stmt = $pdo->prepare("UPDATE items SET stock = stock + ? WHERE id = ?");
    $stmt->execute([$sale['quantity'], $sale['item_id']]);
    
    // Delete the sale record
    $stmt = $pdo->prepare("DELETE FROM sales WHERE id = ?");
    $stmt->execute([$sale_id]);
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Sale undone successfully'
    ]);
    
} catch (Exception $e) {
    $pdo->rollback();
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
