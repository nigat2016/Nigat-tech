// Admin Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Toggle sidebar on mobile
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    
    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
        });
    }
    
    // Confirm before deleting
    const deleteButtons = document.querySelectorAll('.delete-btn, .btn-danger');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if(!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Form validation for admin forms
    const adminForms = document.querySelectorAll('form');
    adminForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if(!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#ef4444';
                    
                    // Add error message
                    let errorMsg = field.parentNode.querySelector('.error-message');
                    if(!errorMsg) {
                        errorMsg = document.createElement('div');
                        errorMsg.className = 'error-message';
                        errorMsg.style.color = '#ef4444';
                        errorMsg.style.fontSize = '0.85rem';
                        errorMsg.style.marginTop = '5px';
                        field.parentNode.appendChild(errorMsg);
                    }
                    errorMsg.textContent = 'This field is required';
                } else {
                    field.style.borderColor = '';
                    const errorMsg = field.parentNode.querySelector('.error-message');
                    if(errorMsg) errorMsg.remove();
                }
            });
            
            // Email validation
            const emailFields = form.querySelectorAll('input[type="email"]');
            emailFields.forEach(field => {
                if(field.value && !isValidEmail(field.value)) {
                    valid = false;
                    field.style.borderColor = '#ef4444';
                    
                    let errorMsg = field.parentNode.querySelector('.error-message');
                    if(!errorMsg) {
                        errorMsg = document.createElement('div');
                        errorMsg.className = 'error-message';
                        errorMsg.style.color = '#ef4444';
                        errorMsg.style.marginTop = '5px';
                        field.parentNode.appendChild(errorMsg);
                    }
                    errorMsg.textContent = 'Please enter a valid email address';
                }
            });
            
            // URL validation
            const urlFields = form.querySelectorAll('input[type="url"]');
            urlFields.forEach(field => {
                if(field.value && !isValidUrl(field.value)) {
                    valid = false;
                    field.style.borderColor = '#ef4444';
                    
                    let errorMsg = field.parentNode.querySelector('.error-message');
                    if(!errorMsg) {
                        errorMsg = document.createElement('div');
                        errorMsg.className = 'error-message';
                        errorMsg.style.color = '#ef4444';
                        errorMsg.style.marginTop = '5px';
                        field.parentNode.appendChild(errorMsg);
                    }
                    errorMsg.textContent = 'Please enter a valid URL';
                }
            });
            
            if(!valid) {
                e.preventDefault();
                showNotification('Please fill all required fields correctly.', 'error');
            }
        });
    });
    
    // Date validation
    const dateFields = document.querySelectorAll('input[type="date"]');
    dateFields.forEach(field => {
        field.addEventListener('change', function() {
            const startDate = document.querySelector('input[name="start_date"]');
            const endDate = document.querySelector('input[name="end_date"]');
            
            if(startDate && endDate && startDate.value && endDate.value) {
                if(new Date(startDate.value) > new Date(endDate.value)) {
                    alert('End date cannot be before start date!');
                    endDate.value = '';
                    endDate.focus();
                }
            }
        });
    });
    
    // File upload preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('file-preview');
            
            if(preview && file) {
                if(file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML = `<img src="${e.target.result}" style="max-width: 200px; border-radius: 5px;">`;
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.innerHTML = `<div style="padding: 10px; background: #f0f0f0; border-radius: 5px;">
                        <i class="fas fa-file"></i> ${file.name} (${formatFileSize(file.size)})
                    </div>`;
                }
            }
        });
    });
    
    // Toggle password visibility
    const togglePasswordButtons = document.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', function() {
            const passwordInput = this.previousElementSibling;
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    });
    
    // Auto-save forms (draft)
    const autoSaveForms = document.querySelectorAll('.autosave-form');
    autoSaveForms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        const formId = form.id || 'form-' + Math.random().toString(36).substr(2, 9);
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                saveFormDraft(formId, form);
            });
        });
        
        // Load draft on page load
        loadFormDraft(formId, form);
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-box input');
    if(searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.admin-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    // Bulk actions
    const selectAllCheckbox = document.querySelector('.select-all');
    if(selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
    
    // Status update with AJAX
    const statusSelects = document.querySelectorAll('.status-select');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const itemId = this.dataset.id;
            const newStatus = this.value;
            
            if(confirm('Update status to ' + newStatus + '?')) {
                updateStatus(itemId, newStatus, this);
            } else {
                this.value = this.dataset.original;
            }
        });
    });
    
    // Auto-refresh dashboard data
    if(window.location.pathname.includes('dashboard.php')) {
        setInterval(function() {
            refreshDashboardStats();
        }, 30000); // Every 30 seconds
    }
    
    // Initialize tooltips
    const tooltips = document.querySelectorAll('.tooltip');
    tooltips.forEach(tooltip => {
        tooltip.addEventListener('mouseenter', function() {
            const tooltipText = this.querySelector('.tooltip-text');
            if(tooltipText) {
                tooltipText.style.visibility = 'visible';
                tooltipText.style.opacity = '1';
            }
        });
        
        tooltip.addEventListener('mouseleave', function() {
            const tooltipText = this.querySelector('.tooltip-text');
            if(tooltipText) {
                tooltipText.style.visibility = 'hidden';
                tooltipText.style.opacity = '0';
            }
        });
    });
    
    // Helper Functions
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }
    
    function formatFileSize(bytes) {
        if(bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    function saveFormDraft(formId, form) {
        const formData = new FormData(form);
        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });
        localStorage.setItem('draft_' + formId, JSON.stringify(data));
    }
    
    function loadFormDraft(formId, form) {
        const draft = localStorage.getItem('draft_' + formId);
        if(draft) {
            const data = JSON.parse(draft);
            Object.keys(data).forEach(key => {
                const input = form.querySelector(`[name="${key}"]`);
                if(input) {
                    input.value = data[key];
                }
            });
        }
    }
    
    function updateStatus(itemId, newStatus, selectElement) {
        // In a real application, this would be an AJAX call
        // For now, we'll simulate with a timeout
        selectElement.disabled = true;
        
        setTimeout(() => {
            selectElement.disabled = false;
            selectElement.dataset.original = newStatus;
            showNotification('Status updated successfully!', 'success');
            
            // Update badge if exists
            const badge = selectElement.closest('tr').querySelector('.status-badge');
            if(badge) {
                badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                badge.className = 'badge badge-' + newStatus;
            }
        }, 1000);
    }
    
    function refreshDashboardStats() {
        // In a real application, this would fetch updated stats via AJAX
        console.log('Refreshing dashboard stats...');
    }
    
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
            <button class="close-notification"><i class="fas fa-times"></i></button>
        `;
        
        // Style the notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'success' ? '#d1fae5' : type === 'error' ? '#fee2e2' : '#dbeafe'};
            color: ${type === 'success' ? '#065f46' : type === 'error' ? '#991b1b' : '#1e40af'};
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Add close button functionality
        notification.querySelector('.close-notification').addEventListener('click', function() {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                notification.remove();
            }, 300);
        });
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if(notification.parentNode) {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }
    
    // Add CSS animations for notifications
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .close-notification {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            color: inherit;
        }
    `;
    document.head.appendChild(style);
    
    // Initialize charts (if Chart.js is loaded)
    if(typeof Chart !== 'undefined') {
        initializeCharts();
    }
    
    function initializeCharts() {
        const ordersChart = document.getElementById('ordersChart');
        if(ordersChart) {
            new Chart(ordersChart, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Orders',
                        data: [12, 19, 15, 25, 22, 30],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    }
    
    // Export data functionality
    const exportButtons = document.querySelectorAll('.export-btn');
    exportButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const format = this.dataset.format || 'csv';
            const table = this.closest('.admin-card').querySelector('table');
            
            if(table) {
                exportTableToCSV(table, format);
            }
        });
    });
    
    function exportTableToCSV(table, format) {
        const rows = table.querySelectorAll('tr');
        const csv = [];
        
        rows.forEach(row => {
            const rowData = [];
            const cols = row.querySelectorAll('td, th');
            
            cols.forEach(col => {
                // Remove action buttons and icons
                let text = col.textContent.trim();
                text = text.replace(/[\n\r]+/g, ' ');
                rowData.push(`"${text}"`);
            });
            
            csv.push(rowData.join(','));
        });
        
        const csvString = csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `export-${new Date().toISOString().slice(0,10)}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
        
        showNotification('Data exported successfully!', 'success');
    }
    
    // Print functionality
    const printButtons = document.querySelectorAll('.print-btn');
    printButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const card = this.closest('.admin-card');
            if(card) {
                printCard(card);
            }
        });
    });
    
    function printCard(card) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Print - Nigat Tech Admin</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { color: #2563eb; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                        th { background: #f5f5f5; }
                        .print-header { text-align: center; margin-bottom: 30px; }
                        .print-footer { margin-top: 30px; text-align: center; color: #666; }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <h1>Nigat Tech Admin Report</h1>
                        <p>Generated on ${new Date().toLocaleString()}</p>
                    </div>
                    ${card.innerHTML}
                    <div class="print-footer">
                        <p>© ${new Date().getFullYear()} Nigat Tech - Confidential</p>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    }
});