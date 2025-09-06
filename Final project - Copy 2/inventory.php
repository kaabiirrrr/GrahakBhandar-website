<?php
require_once 'config.php';
requireLogin();

$pdo = getConnection();

// Get all items with category names
$items = $pdo->query("
    SELECT i.*, c.name as category_name 
    FROM items i 
    JOIN categories c ON i.category_id = c.id 
    ORDER BY i.name
")->fetchAll();

// Get all categories for the form
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Grahak Bhandar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-boxes"></i> Inventory Management</h1>
                <button class="btn btn-success" onclick="showAddItemModal()">
                    <i class="fas fa-plus"></i> Add Item
                </button>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="table-container">
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Search by name..." onkeyup="searchItems()">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="categoryFilter" onchange="filterByCategory(this.value)">
                        <option value="all">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <!-- Items Table -->
            <div class="table-responsive">
                <table class="table" id="inventoryTable">
                    <thead>
                        <tr>
                            <th><i class="fas fa-box"></i> Item Name</th>
                            <th><i class="fas fa-tags"></i> Category</th>
                            <th><i class="fas fa-rupee-sign"></i> Unit Price</th>
                            <th><i class="fas fa-layer-group"></i> Stock Qty</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr data-category="<?php echo $item['category_id']; ?>">
                                <td>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    <?php if ($item['stock'] <= $item['threshold']): ?>
                                        <span class="badge bg-danger ms-2">Low Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($item['category_name']); ?></span>
                                </td>
                                <td>
                                    <strong><?php echo formatCurrency($item['price']); ?></strong>
                                </td>
                                <td>
                                    <?php if ($item['stock'] <= $item['threshold']): ?>
                                        <span class="text-danger fw-bold"><?php echo $item['stock']; ?></span>
                                    <?php else: ?>
                                        <span class="text-success fw-bold"><?php echo $item['stock']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-primary btn-sm" onclick="editItem(<?php echo $item['id']; ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm ms-1" onclick="deleteItem(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Item Modal -->
    <div class="modal fade" id="addItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addItemModalLabel">Add New Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addItemForm">
                        <input type="hidden" id="itemId" name="id">
                        
                        <div class="form-group mb-3">
                            <label for="itemName" class="form-label">Item Name</label>
                            <input type="text" class="form-control" id="itemName" name="name" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="itemCategory" class="form-label">Category</label>
                            <select class="form-select" id="itemCategory" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="itemPrice" class="form-label">Unit Price (₹)</label>
                                    <input type="number" class="form-control" id="itemPrice" name="price" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="itemStock" class="form-label">Stock Quantity</label>
                                    <input type="number" class="form-control" id="itemStock" name="stock" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="itemThreshold" class="form-label">Low Stock Threshold</label>
                            <input type="number" class="form-control" id="itemThreshold" name="threshold" min="0" value="5" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveItemBtn" onclick="saveItem()">
                        <i class="fas fa-save"></i> Save Item
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
