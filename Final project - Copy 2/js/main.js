// Simple JavaScript Functions for Grahak Bhandar

// Variables to track sales
let lastSaleId = null;
let popupCount = 0; // Count how many popups are shown
let maxPopups = 2;  // Maximum 2 popups allowed

// Document ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize dashboard chart if on dashboard page
    if (document.getElementById('salesChart')) {
        loadSalesChart();
    }

    // Set active menu item
    setActiveMenuItem();
});

// Set active menu item based on current page
function setActiveMenuItem() {
    const currentPage = window.location.pathname.split('/').pop();
    const menuLinks = document.querySelectorAll('.sidebar-menu a');
    
    menuLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
}

// Load sales chart for dashboard
function loadSalesChart() {
    fetch('api/sales_chart.php')
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('salesChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Sales',
                        data: data.values,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#007bff',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverRadius: 8
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error loading sales chart:', error);
        });
}

// Item management functions
function showAddItemModal() {
    const modal = new bootstrap.Modal(document.getElementById('addItemModal'));
    document.getElementById('addItemForm').reset();
    document.getElementById('itemId').value = '';
    document.getElementById('addItemModalLabel').textContent = 'Add New Item';
    modal.show();
}

function editItem(id) {
    fetch(`api/get_item.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = data.item;
                document.getElementById('itemId').value = item.id;
                document.getElementById('itemName').value = item.name;
                document.getElementById('itemCategory').value = item.category_id;
                document.getElementById('itemPrice').value = item.price;
                document.getElementById('itemStock').value = item.stock;
                document.getElementById('itemThreshold').value = item.threshold;
                document.getElementById('addItemModalLabel').textContent = 'Edit Item';
                
                const modal = new bootstrap.Modal(document.getElementById('addItemModal'));
                modal.show();
            } else {
                showAlert('Error loading item data', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading item data', 'danger');
        });
}

function deleteItem(id, name) {
    if (confirm(`Are you sure you want to delete "${name}"?`)) {
        fetch('api/delete_item.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Item deleted successfully', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showAlert(data.message || 'Error deleting item', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error deleting item', 'danger');
        });
    }
}

function saveItem() {
    const form = document.getElementById('addItemForm');
    const formData = new FormData(form);
    
    const submitBtn = document.getElementById('saveItemBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner"></span> Saving...';
    submitBtn.disabled = true;
    
    fetch('api/save_item.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert(data.message || 'Error saving item', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error saving item', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Category management functions
function showAddCategoryModal() {
    const modal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
    document.getElementById('addCategoryForm').reset();
    modal.show();
}

function saveCategory() {
    const form = document.getElementById('addCategoryForm');
    const formData = new FormData(form);
    
    const submitBtn = document.getElementById('saveCategoryBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner"></span> Saving...';
    submitBtn.disabled = true;
    
    fetch('api/save_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('addCategoryModal')).hide();
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert(data.message || 'Error saving category', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error saving category', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function deleteCategory(id, name) {
    if (confirm(`Are you sure you want to delete category "${name}"?`)) {
        fetch('api/delete_category.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Category deleted successfully', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showAlert(data.message || 'Error deleting category', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error deleting category', 'danger');
        });
    }
}

// Sales functions
function sellItem(itemId, itemName, price, availableStock) {
    const quantityInput = document.querySelector(`#qty_${itemId}`);
    const quantity = parseInt(quantityInput.value);
    
    if (!quantity || quantity <= 0) {
        showAlert('Please enter a valid quantity', 'warning');
        return;
    }
    
    if (quantity > availableStock) {
        showAlert('Insufficient stock available', 'danger');
        return;
    }
    
    const sellBtn = document.querySelector(`#sell_${itemId}`);
    const originalText = sellBtn.innerHTML;
    sellBtn.innerHTML = '<span class="spinner"></span>';
    sellBtn.disabled = true;
    
    fetch('api/record_sale.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `item_id=${itemId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const total = quantity * price;
            showLastSale(itemName, quantity, total, data.sale_id);
            
            // Update stock display
            const stockElement = document.querySelector(`#stock_${itemId}`);
            const newStock = availableStock - quantity;
            stockElement.textContent = `Stock: ${newStock}`;
            
            // Reset quantity input
            quantityInput.value = '1';
            
            // Update the button's data attribute
            sellBtn.setAttribute('onclick', `sellItem(${itemId}, '${itemName}', ${price}, ${newStock})`);
            
            showAlert('Sale recorded successfully', 'success');
        } else {
            showAlert(data.message || 'Error recording sale', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error recording sale', 'danger');
    })
    .finally(() => {
        sellBtn.innerHTML = originalText;
        sellBtn.disabled = false;
    });
}

function showLastSale(itemName, quantity, total, saleId) {
    lastSaleId = saleId;
    const alertHtml = `
        <div class="alert alert-info alert-dismissible fade show last-sale" role="alert">
            <strong>Last Sale:</strong> ${itemName}, Qty: ${quantity}, Total: ₹${total.toFixed(2)}
            <button type="button" class="btn btn-warning btn-sm ms-2" onclick="undoLastSale()">Undo</button>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Remove existing last sale alert
    const existingAlert = document.querySelector('.last-sale');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    // Add new alert
    document.body.insertAdjacentHTML('beforeend', alertHtml);
    
    // Auto-hide after 10 seconds
    setTimeout(() => {
        const alert = document.querySelector('.last-sale');
        if (alert) {
            alert.remove();
        }
    }, 10000);
}

function undoLastSale() {
    if (!lastSaleId) {
        showAlert('No recent sale to undo', 'warning');
        return;
    }
    
    fetch('api/undo_sale.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `sale_id=${lastSaleId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Sale undone successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert(data.message || 'Error undoing sale', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error undoing sale', 'danger');
    });
    
    // Remove the last sale alert
    const lastSaleAlert = document.querySelector('.last-sale');
    if (lastSaleAlert) {
        lastSaleAlert.remove();
    }
    
    lastSaleId = null;
}

// Filter functions
function filterByCategory(categoryId) {
    const cards = document.querySelectorAll('.product-card');
    const buttons = document.querySelectorAll('.category-filter .btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Show/hide cards
    cards.forEach(card => {
        if (categoryId === 'all' || card.dataset.category === categoryId) {
            card.parentElement.style.display = 'block';
        } else {
            card.parentElement.style.display = 'none';
        }
    });
}

function searchItems() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#inventoryTable tbody tr');
    
    rows.forEach(row => {
        const itemName = row.cells[0].textContent.toLowerCase();
        if (itemName.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterByCategory(categoryId) {
    const select = document.getElementById('categoryFilter');
    const rows = document.querySelectorAll('#inventoryTable tbody tr');
    
    rows.forEach(row => {
        const rowCategory = row.dataset.category;
        if (categoryId === 'all' || rowCategory === categoryId) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Simple function to show alert messages
function showAlert(message, type = 'info') {
    // Check if this is a sales success message and we already have 2 popups
    if (message.includes('Sale recorded successfully') && popupCount >= maxPopups) {
        return; // Don't show more than 2 success popups
    }
    
    // Count this popup if it's a success message
    if (message.includes('Sale recorded successfully')) {
        popupCount++;
    }
    
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" onclick="decreasePopupCount()"></button>
        </div>
    `;
    
    const container = document.querySelector('.main-content');
    container.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.remove();
            decreasePopupCount();
        }
    }, 5000);
}

// Helper function to decrease popup count
function decreasePopupCount() {
    if (popupCount > 0) {
        popupCount--;
    }
}

// Export functions - Download PDF and Excel files
function exportReport(format) {
    // Get date values from the form
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    // Check if dates are selected
    if (!startDate || !endDate) {
        showAlert('Please select both start and end dates', 'warning');
        return;
    }
    
    // Create download URL and open in new window
    const url = `api/export_report.php?format=${format}&start_date=${startDate}&end_date=${endDate}`;
    window.open(url, '_blank');
}

// Responsive sidebar toggle
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('show');
}

// Close sidebar when clicking outside on small screens only
document.addEventListener('click', function(event) {
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    
    // Only hide sidebar on very small screens (650px or less)
    if (window.innerWidth <= 650 && sidebar.classList.contains('show')) {
        if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('show');
        }
    }
});

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Auto-refresh dashboard stats every 30 seconds
if (window.location.pathname.includes('dashboard.php')) {
    setInterval(() => {
        fetch('api/dashboard_stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalItems').textContent = data.stats.total_items;
                    document.getElementById('totalStock').textContent = data.stats.total_stock;
                    document.getElementById('lowStockAlerts').textContent = data.stats.low_stock_alerts;
                    document.getElementById('salesThisMonth').textContent = data.stats.sales_this_month;
                }
            })
            .catch(error => console.error('Error refreshing stats:', error));
    }, 30000);
}
