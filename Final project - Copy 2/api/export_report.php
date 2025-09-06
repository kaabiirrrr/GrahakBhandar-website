<?php
// Simple Report Export - CSV and PDF
require_once '../config.php';
requireLogin();

$pdo = getConnection();

// Get export format and dates
$format = $_GET['format'] ?? 'csv';
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-d');

// Get sales data from database for the selected dates
$stmt = $pdo->prepare("
    SELECT s.sale_date, i.name as item_name, s.quantity, s.unit_price, s.total
    FROM sales s 
    JOIN items i ON s.item_id = i.id 
    WHERE DATE(s.sale_date) BETWEEN ? AND ?
    ORDER BY s.sale_date DESC
");
$stmt->execute([$startDate, $endDate]);
$sales = $stmt->fetchAll();

if ($format === 'csv' || $format === 'excel') {
    // CSV/Excel export
    $filename = "sales_report_" . $startDate . "_to_" . $endDate . ".csv";
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // CSV headers
    fputcsv($output, ['Date', 'Item Name', 'Quantity', 'Unit Price', 'Total']);
    
    // CSV data
    foreach ($sales as $sale) {
        fputcsv($output, [
            date('Y-m-d H:i:s', strtotime($sale['sale_date'])),
            $sale['item_name'],
            $sale['quantity'],
            $sale['unit_price'],
            $sale['total']
        ]);
    }
    
    fclose($output);
    
} elseif ($format === 'pdf') {
    // Simple PDF export using HTML
    $filename = "sales_report_" . $startDate . "_to_" . $endDate . ".pdf";
    
    // For simplicity, we'll create an HTML page that can be printed to PDF
    // In a real application, you'd use a library like TCPDF or DOMPDF
    
    header('Content-Type: text/html');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Sales Report</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
            .header { text-align: center; margin-bottom: 30px; }
            .date-range { margin-bottom: 20px; }
            @media print {
                .no-print { display: none; }
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>Grahak Bhandar</h1>
            <h2>Sales Report</h2>
        </div>
        
        <div class="date-range">
            <strong>Report Period:</strong> ' . date('M d, Y', strtotime($startDate)) . ' to ' . date('M d, Y', strtotime($endDate)) . '
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>';
    
    $totalQuantity = 0;
    $totalRevenue = 0;
    
    foreach ($sales as $sale) {
        $totalQuantity += $sale['quantity'];
        $totalRevenue += $sale['total'];
        
        echo '<tr>
            <td>' . date('M d, Y H:i', strtotime($sale['sale_date'])) . '</td>
            <td>' . htmlspecialchars($sale['item_name']) . '</td>
            <td>' . $sale['quantity'] . '</td>
            <td>₹' . number_format($sale['unit_price'], 2) . '</td>
            <td>₹' . number_format($sale['total'], 2) . '</td>
        </tr>';
    }
    
    echo '</tbody>
            <tfoot>
                <tr style="background-color: #f8f9fa;">
                    <th colspan="2">Total</th>
                    <th>' . $totalQuantity . '</th>
                    <th></th>
                    <th>₹' . number_format($totalRevenue, 2) . '</th>
                </tr>
            </tfoot>
        </table>
        
        <div class="no-print" style="margin-top: 30px; text-align: center;">
            <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Print / Save as PDF
            </button>
        </div>
        
        <script>
            // Auto print dialog for PDF
            setTimeout(() => {
                window.print();
            }, 1000);
        </script>
    </body>
    </html>';
}
?>
