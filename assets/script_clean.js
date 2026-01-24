// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeSidebar();
    initializeDropdowns();
    initializeModals();
});

// Sidebar toggle functionality
function initializeSidebar() {
    const toggleSidebar = document.getElementById('toggle-sidebar');
    if (toggleSidebar) {
        toggleSidebar.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const sidebarTexts = document.querySelectorAll('.sidebar-text, .menu-text, .menu-label');

            sidebar.classList.toggle('w-60');
            sidebar.classList.toggle('w-16');
            mainContent.classList.toggle('ml-60');
            mainContent.classList.toggle('ml-16');

            sidebarTexts.forEach(text => {
                text.classList.toggle('hidden');
            });
        });
    }
}

// Dropdown functionality
function initializeDropdowns() {
    // Module dropdown functionality
    document.querySelectorAll('.module-toggle').forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.closest('.module-dropdown');
            const submenu = dropdown.querySelector('.module-submenu');
            const arrow = dropdown.querySelector('.dropdown-arrow');

            const isCurrentlyOpen = !submenu.classList.contains('hidden');

            // Close ALL dropdowns first
            document.querySelectorAll('.module-submenu').forEach(menu => {
                menu.classList.add('hidden');
            });
            document.querySelectorAll('.dropdown-arrow').forEach(arr => {
                arr.classList.remove('rotate-180');
            });

            // If the clicked dropdown was closed, open it
            if (!isCurrentlyOpen) {
                submenu.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            }
        });
    });

    // User dropdown functionality
    const userDropdownToggle = document.querySelector('.dropdown-toggle');
    if (userDropdownToggle) {
        userDropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.nextElementSibling;
            dropdown.classList.toggle('hidden');
        });
    }

    // Close user dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown-toggle')) {
            const userDropdown = document.querySelector('.dropdown-toggle + ul');
            if (userDropdown && !userDropdown.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        }
    });
}

// Modal functionality
function initializeModals() {
    // Close modal when clicking outside
    document.querySelectorAll('[id$="Modal"]').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });
    });
}

// SweetAlert utility functions
window.showAlert = function(type, title, message, callback = null) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    switch(type) {
        case 'success':
            Toast.fire({
                icon: 'success',
                title: title,
                text: message,
                background: '#f0fdf4',
                color: '#166534'
            });
            break;
        case 'error':
            Toast.fire({
                icon: 'error',
                title: title,
                text: message,
                background: '#fef2f2',
                color: '#991b1b'
            });
            break;
        case 'warning':
            Toast.fire({
                icon: 'warning',
                title: title,
                text: message,
                background: '#fffbeb',
                color: '#92400e'
            });
            break;
        case 'info':
            Toast.fire({
                icon: 'info',
                title: title,
                text: message,
                background: '#eff6ff',
                color: '#1e40af'
            });
            break;
    }

    if (callback && typeof callback === 'function') {
        setTimeout(callback, 3000);
    }
};

// Form validation
window.validateForm = function(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('border-red-500');
            input.classList.remove('border-gray-300');
        } else {
            input.classList.remove('border-red-500');
            input.classList.add('border-gray-300');
        }
    });
    return isValid;
};

// Format currency (Philippine Peso)
window.formatPeso = function(amount) {
    return '₱' + parseFloat(amount).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
        style: 'currency',
        currency: 'PHP'
    });
};

// Format date
window.formatDate = function(dateString, format = 'short') {
    const date = new Date(dateString);
    const options = format === 'short'
        ? { year: 'numeric', month: 'short', day: 'numeric' }
        : { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };

    return date.toLocaleDateString('en-PH', options);
};

// Export table to CSV
window.exportTableToCSV = function(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) {
        showError('Error', 'Table not found');
        return;
    }

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        let rowData = [];
        const cells = row.querySelectorAll('td, th');
        cells.forEach(cell => {
            rowData.push('"' + cell.textContent.trim().replace(/"/g, '""') + '"');
        });
        csv.push(rowData.join(','));
    });

    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.setAttribute('hidden', '');
    a.setAttribute('href', url);
    a.setAttribute('download', filename);
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);

    showSuccess('Success', 'File exported successfully!');
};

// Initialize on page load
console.log('MerchFlow System Initialized ✓');
