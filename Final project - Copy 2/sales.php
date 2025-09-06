<?php
// Include database connection and check if user is logged in
require_once 'config.php';
requireLogin();

// Connect to database
$pdo = getConnection();

// Get all items that have stock available for sale
$items = $pdo->query("
    SELECT i.*, c.name as category_name 
    FROM items i 
    JOIN categories c ON i.category_id = c.id 
    WHERE i.stock > 0
    ORDER BY i.name
")->fetchAll();

// Get all categories for the filter buttons
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Sale - Grahak Bhandar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-shopping-cart"></i> Record Sale</h1>
        </div>
        
        <!-- Category Filters -->
        <div class="category-filter">
            <button class="btn btn-primary active" onclick="filterByCategory('all')">All Categories</button>
            <?php foreach ($categories as $category): ?>
                <button class="btn btn-outline-primary" onclick="filterByCategory('<?php echo $category['id']; ?>')">
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($category['name']); ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Items Grid -->
        <div class="row">
            <?php foreach ($items as $item): ?>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="product-card" data-category="<?php echo $item['category_id']; ?>">
                        <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                        <div class="price mb-2"><?php echo formatCurrency($item['price']); ?></div>
                        <div class="stock mb-3" id="stock_<?php echo $item['id']; ?>">Stock: <?php echo $item['stock']; ?></div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <label class="form-label me-2 mb-0">Qty:</label>
                            <input type="number" class="form-control form-control-sm" 
                                   id="qty_<?php echo $item['id']; ?>" 
                                   value="1" min="1" max="<?php echo $item['stock']; ?>" 
                                   style="width: 80px;">
                        </div>
                        
                        <button class="btn btn-success w-100" 
                                id="sell_<?php echo $item['id']; ?>"
                                onclick="sellItem(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>', <?php echo $item['price']; ?>, <?php echo $item['stock']; ?>)">
                            <i class="fas fa-shopping-cart"></i> Sell
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($items)): ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-5x text-muted mb-3"></i>
                <h3 class="text-muted">No Items Available</h3>
                <p class="text-muted">No items in stock for sale</p>
                <a href="inventory.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Items
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
