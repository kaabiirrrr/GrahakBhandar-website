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
    
    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $threshold = $_POST['threshold'] ?? 5;
    
    // Validation
    if (empty($name)) {
        throw new Exception('Item name is required');
    }
    
    if (empty($category_id) || !is_numeric($category_id)) {
        throw new Exception('Valid category is required');
    }
    
    if (!is_numeric($price) || $price < 0) {
        throw new Exception('Valid price is required');
    }
    
    if (!is_numeric($stock) || $stock < 0) {
        throw new Exception('Valid stock quantity is required');
    }
    
    if (!is_numeric($threshold) || $threshold < 0) {
        throw new Exception('Valid threshold is required');
    }
    
    // Check if category exists
    $categoryCheck = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
    $categoryCheck->execute([$category_id]);
    if (!$categoryCheck->fetch()) {
        throw new Exception('Invalid category selected');
    }
    
    if (empty($id)) {
        // Insert new item
        $stmt = $pdo->prepare("
            INSERT INTO items (name, category_id, price, stock, threshold) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $category_id, $price, $stock, $threshold]);
        $message = 'Item added successfully';
    } else {
        // Update existing item
        $stmt = $pdo->prepare("
            UPDATE items 
            SET name = ?, category_id = ?, price = ?, stock = ?, threshold = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $category_id, $price, $stock, $threshold, $id]);
        $message = 'Item updated successfully';
    }
    
    echo json_encode(['success' => true, 'message' => $message]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
