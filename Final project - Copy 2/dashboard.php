<?php
require_once 'config.php';
requireLogin();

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

// Get low stock items
$lowStockItems = $pdo->query("SELECT name FROM items WHERE stock <= threshold ORDER BY stock ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grahak Bhandar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card primary">
                    <div class="card-body">
                        <h3 id="totalItems"><?php echo $totalItems; ?></h3>
                        <p>Total Items</p>
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card info">
                    <div class="card-body">
                        <h3 id="totalStock"><?php echo $totalStock; ?></h3>
                        <p>Total Stock</p>
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card danger">
                    <div class="card-body">
                        <h3 id="lowStockAlerts"><?php echo $lowStockAlerts; ?></h3>
                        <p>Low Stock Alerts</p>
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card success">
                    <div class="card-body">
                        <h3 id="salesThisMonth"><?php echo $salesThisMonth; ?></h3>
                        <p>Sales This Month</p>
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Sales Chart -->
            <div class="col-lg-8 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-chart-area"></i> Sales Overview</h4>
                    <div style="height: 300px;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Low Stock Alerts -->
            <div class="col-lg-4 mb-4">
                <div class="low-stock-alert">
                    <h5><i class="fas fa-exclamation-triangle"></i> Low Stock Alerts</h5>
                    <?php if (empty($lowStockItems)): ?>
                        <div class="low-stock-message">
                            <i class="fas fa-check-circle"></i>
                            No low stock items!
                        </div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($lowStockItems as $item): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?php echo htmlspecialchars($item['name']); ?></span>
                                    <span class="badge bg-danger rounded-pill">Low Stock</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
