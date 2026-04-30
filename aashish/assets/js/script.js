// Library Management System JavaScript

// Document ready function
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
    
    // Form validation enhancements
    enhanceFormValidation();
    
    // Search functionality
    enhanceSearchFunctionality();
    
    // Confirm delete actions
    enhanceDeleteActions();
});

// Enhance form validation
function enhanceFormValidation() {
    var forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            var requiredFields = form.querySelectorAll('[required]');
            var isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                event.preventDefault();
                showNotification('Please fill all required fields.', 'danger');
            }
        });
    });
    
    // Remove invalid class on input
    var inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(function(input) {
        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });
    });
}

// Enhance search functionality
function enhanceSearchFunctionality() {
    var searchInputs = document.querySelectorAll('input[name="search"]');
    searchInputs.forEach(function(input) {
        input.addEventListener('keyup', function(event) {
            if (event.key === 'Enter') {
                event.target.form.submit();
            }
        });
    });
}

// Enhance delete actions
function enhanceDeleteActions() {
    var deleteButtons = document.querySelectorAll('[onclick*="confirm"]');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(event) {
            var confirmed = confirm(this.getAttribute('data-confirm-message') || 'Are you sure you want to delete this item?');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
}

// Show notification function
function showNotification(message, type = 'info') {
    var alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-' + type + ' alert-dismissible fade show';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    var container = document.querySelector('.container-fluid, .container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            var bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 5000);
    }
}

// Print functionality
function printReport() {
    window.print();
}

// Export to CSV functionality
function exportToCSV(tableId, filename) {
    var table = document.getElementById(tableId);
    if (!table) return;
    
    var rows = table.querySelectorAll('tr');
    var csv = [];
    
    // Get headers
    var headers = [];
    var headerCells = rows[0].querySelectorAll('th, td');
    headerCells.forEach(function(cell) {
        headers.push('"' + cell.textContent.trim() + '"');
    });
    csv.push(headers.join(','));
    
    // Get data rows
    for (var i = 1; i < rows.length; i++) {
        var rowData = [];
        var cells = rows[i].querySelectorAll('td');
        cells.forEach(function(cell) {
            rowData.push('"' + cell.textContent.trim() + '"');
        });
        csv.push(rowData.join(','));
    }
    
    // Download CSV
    var csvContent = csv.join('\n');
    var blob = new Blob([csvContent], { type: 'text/csv' });
    var url = window.URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = filename || 'export.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

// Date picker enhancements
function enhanceDatePickers() {
    var dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(function(input) {
        // Set minimum date to today for issue dates
        if (input.id === 'issue_date') {
            input.min = new Date().toISOString().split('T')[0];
        }
        
        // Set minimum date to issue date + 1 day for return dates
        if (input.id === 'return_date') {
            var issueDate = document.getElementById('issue_date');
            if (issueDate) {
                issueDate.addEventListener('change', function() {
                    var minReturnDate = new Date(this.value);
                    minReturnDate.setDate(minReturnDate.getDate() + 1);
                    input.min = minReturnDate.toISOString().split('T')[0];
                });
            }
        }
    });
}

// Initialize date pickers when DOM is ready
document.addEventListener('DOMContentLoaded', enhanceDatePickers);

// Loading state for buttons
function showLoadingState(button, originalText) {
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
    button.dataset.originalText = originalText;
}

function resetButtonState(button) {
    button.disabled = false;
    button.innerHTML = button.dataset.originalText || button.textContent;
}

// Apply loading state to all submit buttons
document.addEventListener('DOMContentLoaded', function() {
    var submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(function(button) {
        var form = button.closest('form');
        if (form) {
            form.addEventListener('submit', function() {
                showLoadingState(button, button.textContent);
            });
        }
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(event) {
    // Ctrl/Cmd + S to save forms
    if ((event.ctrlKey || event.metaKey) && event.key === 's') {
        event.preventDefault();
        var activeForm = document.querySelector('form:focus-within');
        if (activeForm) {
            var submitButton = activeForm.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.click();
            }
        }
    }
    
    // Escape to close modals
    if (event.key === 'Escape') {
        var modals = document.querySelectorAll('.modal.show');
        modals.forEach(function(modal) {
            var bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                bsModal.hide();
            }
        });
    }
});

// Responsive sidebar toggle for mobile
function toggleSidebar() {
    var sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('show');
    }
}

// Add mobile menu button if sidebar exists
document.addEventListener('DOMContentLoaded', function() {
    var sidebar = document.querySelector('.sidebar');
    if (sidebar && window.innerWidth < 768) {
        var navbar = document.querySelector('.navbar') || document.querySelector('header');
        if (navbar) {
            var menuButton = document.createElement('button');
            menuButton.className = 'btn btn-primary d-md-none';
            menuButton.innerHTML = '<i class="bi bi-list"></i>';
            menuButton.onclick = toggleSidebar;
            navbar.appendChild(menuButton);
        }
    }
});
