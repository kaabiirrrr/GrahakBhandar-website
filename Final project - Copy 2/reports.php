<?php
// Include configuration and check if user is logged in
require_once 'config.php';
requireLogin();

// Connect to database
$pdo = getConnection();

// Get date range from form or use default values
$startDate = $_GET['start_date'] ?? date('Y-m-01'); // Default: first day of current month
$endDate = $_GET['end_date'] ?? date('Y-m-d');       // Default: today

// Get all sales data for the selected date range
$stmt = $pdo->prepare("
    SELECT s.*, i.name as item_name 
    FROM sales s 
    JOIN items i ON s.item_id = i.id 
    WHERE DATE(s.sale_date) BETWEEN ? AND ?
    ORDER BY s.sale_date DESC
");
$stmt->execute([$startDate, $endDate]);
$sales = $stmt->fetchAll();

// Calculate total quantity sold and total revenue
$totalQuantity = array_sum(array_column($sales, 'quantity'));
$totalRevenue = array_sum(array_column($sales, 'total'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - Grahak Bhandar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-chart-bar"></i> Sales Report</h1>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-calendar"></i> Monthly
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Daily</a></li>
                        <li><a class="dropdown-item" href="#">Weekly</a></li>
                        <li><a class="dropdown-item active" href="#">Monthly</a></li>
                        <li><a class="dropdown-item" href="#">Yearly</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Date Range Filter -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="table-container">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $startDate; ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $endDate; ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-danger" onclick="exportReport('pdf')">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </button>
                    <button class="btn btn-success" onclick="exportReport('excel')">
                        <i class="fas fa-file-excel"></i> Download Excel
                    </button>
                    <!-- Share Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-info dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-share-alt"></i> Share Report
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="shareViaWhatsApp()"><i class="fab fa-whatsapp text-success"></i> WhatsApp (Summary)</a></li>
                            <li><a class="dropdown-item" href="#" onclick="shareViaEmail()"><i class="fas fa-envelope text-primary"></i> Email (Summary)</a></li>
                            <li><a class="dropdown-item" href="#" onclick="copyReportLink()"><i class="fas fa-copy text-secondary"></i> Copy Link</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="shareReportWithPdf()"><i class="fas fa-file-pdf text-danger"></i> Generate & Share PDF</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="shareViaTelegram()"><i class="fab fa-telegram text-info"></i> Telegram</a></li>
                            <li><a class="dropdown-item" href="#" onclick="shareViaLinkedIn()"><i class="fab fa-linkedin text-primary"></i> LinkedIn</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sales Summary -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="stats-card success">
                    <div class="card-body">
                        <h3><?php echo $totalQuantity; ?></h3>
                        <p>Total Quantity Sold</p>
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stats-card primary">
                    <div class="card-body">
                        <h3><?php echo formatCurrency($totalRevenue); ?></h3>
                        <p>Total Revenue</p>
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sales Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-box"></i> Item Name</th>
                            <th><i class="fas fa-hashtag"></i> Quantity Sold</th>
                            <th><i class="fas fa-rupee-sign"></i> Unit Price</th>
                            <th><i class="fas fa-calculator"></i> Revenue (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sales)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <br>
                                    <span class="text-muted">No sales found for the selected date range</span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($sales as $sale): ?>
                                <tr>
                                    <td><?php echo date('M d, Y H:i', strtotime($sale['sale_date'])); ?></td>
                                    <td><strong><?php echo htmlspecialchars($sale['item_name']); ?></strong></td>
                                    <td><span class="badge bg-primary"><?php echo $sale['quantity']; ?></span></td>
                                    <td><?php echo formatCurrency($sale['unit_price']); ?></td>
                                    <td><strong><?php echo formatCurrency($sale['total']); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($sales)): ?>
                        <tfoot>
                            <tr class="table-dark">
                                <th colspan="2">Total</th>
                                <th><span class="badge bg-light text-dark"><?php echo $totalQuantity; ?></span></th>
                                <th></th>
                                <th><strong><?php echo formatCurrency($totalRevenue); ?></strong></th>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="js/main.js"></script>
    
    <!-- Social Sharing Functions -->
    <script>
        // Get report data for sharing
        function getReportData() {
            const startDate = '<?php echo date("M d, Y", strtotime($startDate)); ?>';
            const endDate = '<?php echo date("M d, Y", strtotime($endDate)); ?>';
            const totalQuantity = '<?php echo $totalQuantity; ?>';
            const totalRevenue = '<?php echo formatCurrency($totalRevenue); ?>';
            const salesCount = '<?php echo count($sales); ?>';
            
            return {
                startDate,
                endDate,
                totalQuantity,
                totalRevenue,
                salesCount,
                url: window.location.href
            };
        }
        
        // Generate report summary text
        function generateReportSummary() {
            const data = getReportData();
            return `📊 *Grahak Bhandar Sales Report*\n\n` +
                   `📅 Period: ${data.startDate} - ${data.endDate}\n` +
                   `📦 Total Items Sold: ${data.totalQuantity}\n` +
                   `💰 Total Revenue: ${data.totalRevenue}\n` +
                   `📈 Number of Sales: ${data.salesCount}\n\n` +
                   `Generated from Grahak Bhandar Inventory Management System`;
        }
        
// PDF generation with comprehensive details
async function generatePdf() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Get report data
    const data = getReportData();
    
    // Header
    doc.setFontSize(20);
    doc.setTextColor(40);
    doc.text('Grahak Bhandar', 14, 20);
    
    doc.setFontSize(16);
    doc.text('Sales Report', 14, 30);
    
    // Report details
    doc.setFontSize(12);
    doc.setTextColor(80);
    doc.text(`Report Period: ${data.startDate} - ${data.endDate}`, 14, 45);
    doc.text(`Generated on: ${new Date().toLocaleDateString()}`, 14, 52);
    
    // Summary section
    doc.setFontSize(14);
    doc.setTextColor(40);
    doc.text('Summary', 14, 65);
    
    doc.setFontSize(11);
    doc.setTextColor(60);
    doc.text(`Total Items Sold: ${data.totalQuantity}`, 14, 75);
    doc.text(`Total Revenue: ${data.totalRevenue}`, 14, 82);
    doc.text(`Number of Sales: ${data.salesCount}`, 14, 89);
    
    // Sales table data
    const tableData = [];
    const tableRows = document.querySelectorAll('.table tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 5 && !cells[0].querySelector('.fa-inbox')) {
            const rowData = [
                cells[0].textContent.trim(),
                cells[1].textContent.trim(),
                cells[2].textContent.trim().replace(/\s+/g, ' '),
                cells[3].textContent.trim(),
                cells[4].textContent.trim()
            ];
            tableData.push(rowData);
        }
    });
    
    // Add table
    doc.autoTable({
        head: [['Date', 'Item Name', 'Quantity', 'Unit Price', 'Revenue']],
        body: tableData,
        startY: 100,
        theme: 'grid',
        headStyles: {
            fillColor: [41, 128, 185],
            textColor: 255,
            fontStyle: 'bold'
        },
        styles: {
            fontSize: 9,
            cellPadding: 3
        },
        columnStyles: {
            0: { cellWidth: 35 },
            1: { cellWidth: 50 },
            2: { cellWidth: 20, halign: 'center' },
            3: { cellWidth: 30, halign: 'right' },
            4: { cellWidth: 30, halign: 'right' }
        }
    });
    
    // Add totals row
    const finalY = doc.lastAutoTable.finalY + 5;
    doc.setFontSize(12);
    doc.setTextColor(40);
    doc.text(`Total Items: ${data.totalQuantity}`, 14, finalY);
    doc.text(`Total Revenue: ${data.totalRevenue}`, 120, finalY);
    
    // Footer
    doc.setFontSize(8);
    doc.setTextColor(100);
    doc.text('Generated by Grahak Bhandar Inventory Management System', 14, doc.internal.pageSize.height - 10);
    
    // Save the PDF
    const fileName = `Sales_Report_${data.startDate.replace(/[^a-zA-Z0-9]/g, '_')}_to_${data.endDate.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`;
    doc.save(fileName);
}

function exportReport(type) {
    if (type === 'pdf') {
        generatePdf();
    } else if (type === 'excel') {
        generateExcel();
    }
}

// Excel generation function
function generateExcel() {
    const data = getReportData();
    
    // Create workbook
    const wb = XLSX.utils.book_new();
    
    // Prepare data for Excel
    const excelData = [];
    
    // Add header information
    excelData.push(['Grahak Bhandar - Sales Report']);
    excelData.push([]);
    excelData.push(['Report Period:', `${data.startDate} - ${data.endDate}`]);
    excelData.push(['Generated on:', new Date().toLocaleDateString()]);
    excelData.push([]);
    excelData.push(['Summary']);
    excelData.push(['Total Items Sold:', data.totalQuantity]);
    excelData.push(['Total Revenue:', data.totalRevenue]);
    excelData.push(['Number of Sales:', data.salesCount]);
    excelData.push([]);
    excelData.push(['Detailed Sales Data']);
    excelData.push(['Date', 'Item Name', 'Quantity Sold', 'Unit Price', 'Revenue']);
    
    // Add table data
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 5 && !cells[0].querySelector('.fa-inbox')) {
            excelData.push([
                cells[0].textContent.trim(),
                cells[1].textContent.trim(),
                cells[2].textContent.trim().replace(/\s+/g, ' '),
                cells[3].textContent.trim(),
                cells[4].textContent.trim()
            ]);
        }
    });
    
    // Add totals
    excelData.push([]);
    excelData.push(['Total', '', data.totalQuantity, '', data.totalRevenue]);
    
    // Create worksheet
    const ws = XLSX.utils.aoa_to_sheet(excelData);
    
    // Add worksheet to workbook
    XLSX.utils.book_append_sheet(wb, ws, 'Sales Report');
    
    // Generate filename
    const fileName = `Sales_Report_${data.startDate.replace(/[^a-zA-Z0-9]/g, '_')}_to_${data.endDate.replace(/[^a-zA-Z0-9]/g, '_')}.xlsx`;
    
    // Save file
    XLSX.writeFile(wb, fileName);
}

// WhatsApp sharing
function shareViaWhatsApp() {
            const message = generateReportSummary();
            const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }
        
        // Email sharing
        function shareViaEmail() {
            const data = getReportData();
            const subject = `Sales Report - ${data.startDate} to ${data.endDate}`;
            const body = generateReportSummary().replace(/\n/g, '%0D%0A').replace(/\*/g, '');
            const mailtoUrl = `mailto:?subject=${encodeURIComponent(subject)}&body=${body}`;
            window.open(mailtoUrl);
        }
        
        // Copy report link
        function copyReportLink() {
            const data = getReportData();
            navigator.clipboard.writeText(data.url).then(() => {
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show position-fixed';
                alert.style.top = '20px';
                alert.style.right = '20px';
                alert.style.zIndex = '9999';
                alert.innerHTML = `
                    <i class="fas fa-check-circle"></i> Report link copied to clipboard!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alert);
                
                // Auto remove after 3 seconds
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 3000);
            }).catch(() => {
                // Fallback for older browsers
                prompt('Copy this link:', data.url);
            });
        }
        
        // Telegram sharing
        function shareViaTelegram() {
            const message = generateReportSummary();
            const telegramUrl = `https://t.me/share/url?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent(message)}`;
            window.open(telegramUrl, '_blank');
        }
        
        // LinkedIn sharing
        function shareViaLinkedIn() {
            const data = getReportData();
            const title = `Sales Report - ${data.startDate} to ${data.endDate}`;
            const summary = `Total Revenue: ${data.totalRevenue} | Items Sold: ${data.totalQuantity}`;
            const linkedinUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(data.url)}&title=${encodeURIComponent(title)}&summary=${encodeURIComponent(summary)}`;
            window.open(linkedinUrl, '_blank');
        }
        
        // Add floating WhatsApp button (optional)
        function addFloatingWhatsAppButton() {
            const floatingBtn = document.createElement('div');
            floatingBtn.innerHTML = `
                <button class="btn btn-success rounded-circle position-fixed" 
                        style="bottom: 20px; right: 20px; width: 60px; height: 60px; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.3);" 
                        onclick="shareViaWhatsApp()" 
                        title="Share via WhatsApp">
                    <i class="fab fa-whatsapp fa-lg"></i>
                </button>
            `;
            document.body.appendChild(floatingBtn);
        }
        
        // Generate PDF and share
        async function shareReportWithPdf() {
            try {
                // Show loading message
                const loadingAlert = document.createElement('div');
                loadingAlert.className = 'alert alert-info alert-dismissible fade show position-fixed';
                loadingAlert.style.top = '20px';
                loadingAlert.style.right = '20px';
                loadingAlert.style.zIndex = '9999';
                loadingAlert.innerHTML = `
                    <i class="fas fa-spinner fa-spin"></i> Generating PDF report...
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(loadingAlert);
                
                // Generate PDF first
                await generatePdf();
                
                // Remove loading alert
                if (loadingAlert.parentNode) {
                    loadingAlert.parentNode.removeChild(loadingAlert);
                }
                
                // Show success message with sharing options
                const data = getReportData();
                const fileName = `Sales_Report_${data.startDate.replace(/[^a-zA-Z0-9]/g, '_')}_to_${data.endDate.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`;
                
                const shareAlert = document.createElement('div');
                shareAlert.className = 'alert alert-success alert-dismissible fade show position-fixed';
                shareAlert.style.top = '20px';
                shareAlert.style.right = '20px';
                shareAlert.style.zIndex = '9999';
                shareAlert.style.maxWidth = '400px';
                shareAlert.innerHTML = `
                    <h6><i class="fas fa-check-circle"></i> PDF Generated Successfully!</h6>
                    <p class="mb-2">File: <strong>${fileName}</strong></p>
                    <p class="mb-3">The PDF has been downloaded. You can now:</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-success btn-sm" onclick="shareGeneratedPdfViaWhatsApp()">
                            <i class="fab fa-whatsapp"></i> Share via WhatsApp
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="shareGeneratedPdfViaEmail()">
                            <i class="fas fa-envelope"></i> Share via Email
                        </button>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(shareAlert);
                
                // Auto remove after 10 seconds
                setTimeout(() => {
                    if (shareAlert.parentNode) {
                        shareAlert.parentNode.removeChild(shareAlert);
                    }
                }, 10000);
                
            } catch (error) {
                console.error('Error generating PDF:', error);
                alert('Error generating PDF. Please try again.');
            }
        }
        
        // Share generated PDF via WhatsApp
        function shareGeneratedPdfViaWhatsApp() {
            const data = getReportData();
            const message = `📊 *Grahak Bhandar Sales Report*\n\n` +
                           `📅 Period: ${data.startDate} - ${data.endDate}\n` +
                           `📦 Total Items Sold: ${data.totalQuantity}\n` +
                           `💰 Total Revenue: ${data.totalRevenue}\n` +
                           `📈 Number of Sales: ${data.salesCount}\n\n` +
                           `📄 *Detailed PDF report has been generated and downloaded to your device.*\n` +
                           `Please attach the PDF file to share the complete report.\n\n` +
                           `Generated from Grahak Bhandar Inventory Management System`;
            
            const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }
        
        // Share generated PDF via Email
        function shareGeneratedPdfViaEmail() {
            const data = getReportData();
            const subject = `Sales Report with PDF - ${data.startDate} to ${data.endDate}`;
            const body = `Dear Team,\n\n` +
                        `Please find attached the detailed sales report for the period ${data.startDate} to ${data.endDate}.\n\n` +
                        `Report Summary:\n` +
                        `- Total Items Sold: ${data.totalQuantity}\n` +
                        `- Total Revenue: ${data.totalRevenue}\n` +
                        `- Number of Sales: ${data.salesCount}\n\n` +
                        `The complete detailed report is available in the attached PDF file.\n\n` +
                        `Best regards,\n` +
                        `Grahak Bhandar Inventory Management System`;
            
            const mailtoUrl = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
            window.open(mailtoUrl);
        }
        
        // Initialize floating button when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Uncomment the line below if you want a floating WhatsApp button
            // addFloatingWhatsAppButton();
        });
    </script>
</body>
</html>
