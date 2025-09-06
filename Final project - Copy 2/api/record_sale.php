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
    
    $item_id = $_POST['item_id'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    
    if (empty($item_id) || !is_numeric($item_id)) {
        throw new Exception('Valid item ID is required');
    }
    
    if (empty($quantity) || !is_numeric($quantity) || $quantity <= 0) {
        throw new Exception('Valid quantity is required');
    }
    
    $pdo->beginTransaction();
    
    // Get item details and check stock
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();
    
    if (!$item) {
        throw new Exception('Item not found');
    }
    
    if ($item['stock'] < $quantity) {
        throw new Exception('Insufficient stock available');
    }
    
    // Calculate total
    $total = $quantity * $item['price'];
    
    // Record the sale
    $stmt = $pdo->prepare("
        INSERT INTO sales (item_id, quantity, unit_price, total) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$item_id, $quantity, $item['price'], $total]);
    $sale_id = $pdo->lastInsertId();
    
    // Update item stock
    $stmt = $pdo->prepare("UPDATE items SET stock = stock - ? WHERE id = ?");
    $stmt->execute([$quantity, $item_id]);
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Sale recorded successfully',
        'sale_id' => $sale_id
    ]);
    
} catch (Exception $e) {
    $pdo->rollback();
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
