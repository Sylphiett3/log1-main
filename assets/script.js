// DOM Ready (robust init whether loaded before or after DOMContentLoaded)
(function() {
    function initApp() {
        try {
            console.log('🔄 Script.js initialized successfully');
            console.log('📍 Current URL:', window.location.pathname);

            // Initialize all components
            initializeSidebar();
            initializeDropdowns();
            initializeUserMenu();
            initializeLogoutButtons();
            initializeModals();

            // Verify user dropdown elements are present
            const userToggle = document.querySelector('.dropdown-toggle[data-dropdown-toggle="user-menu"]');
            const userMenu = document.querySelector('#user-menu[data-dropdown-menu="user-menu"]');
            const logoutLink = document.getElementById('logoutLink');

            console.log('🔍 User dropdown elements check:', {
                toggle: !!userToggle,
                menu: !!userMenu,
                logout: !!logoutLink
            });

            if (userToggle && userMenu) {
                console.log('✅ User dropdown elements found and initialized');
                if (logoutLink) {
                    console.log('✅ Logout functionality ready');
                }
            } else {
                console.warn('⚠️ User dropdown elements not found. Check navbar_user.php');
            }

            // Check for inventory elements if on inventory page
            if (window.location.pathname.includes('inventory') || document.getElementById('inventoryModal')) {
                console.log('📦 Inventory page detected, checking elements...');
                const archiveBtn = document.getElementById('archiveToggleBtn');
                const refreshBtn = document.querySelector('button[onclick*="loadInventory"]');
                const addBtn = document.querySelector('button[onclick*="openAddInventoryModal"]');

                console.log('🔍 Inventory elements check:', {
                    archiveToggle: !!archiveBtn,
                    refreshBtn: !!refreshBtn,
                    addBtn: !!addBtn,
                    inventoryModal: !!document.getElementById('inventoryModal')
                });
            }

            console.log('✅ All script components initialized successfully');
        } catch (err) {
            console.error('❌ Initialization error:', err);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initApp, { once: true });
    } else {
        initApp();
    }
})();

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

// Dropdown functionality - Prevent auto-close by isolating events
function initializeDropdowns() {
    console.log('🔄 Initializing dropdowns...');

    let currentOpenDropdown = null;

    // Toggle a dropdown
    function toggleDropdown(button) {
        const dropdown = button.closest('.module-dropdown');
        const submenu = dropdown.querySelector('.module-submenu');
        const arrow = dropdown.querySelector('.fa-chevron-down');

        const isOpen = submenu && !submenu.classList.contains('hidden');

        // Close all others first
        closeAllDropdowns(dropdown);

        // If it was closed, open it
        if (!isOpen && submenu) {
            submenu.classList.remove('hidden');
            if (arrow) arrow.classList.add('rotate-180');
            currentOpenDropdown = dropdown;
        } else {
            currentOpenDropdown = null;
        }
    }

    // Attach click handler directly on toggles
    document.querySelectorAll('.module-toggle').forEach(toggle => {
        // Remove existing listeners by cloning
        const newToggle = toggle.cloneNode(true);
        toggle.parentNode.replaceChild(newToggle, toggle);

        newToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            toggleDropdown(this);
        });
    });

    // Prevent submenu clicks from closing
    document.querySelectorAll('.module-submenu').forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });

    // Close when clicking outside any dropdown
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.module-dropdown')) {
            closeAllDropdowns();
            currentOpenDropdown = null;
        }
    });

    // Open current section's parent dropdown if any item is active
    const activeLink = document.querySelector('.module-submenu a.bg-red-500, .module-submenu a.text-white');
    if (activeLink) {
        const dropdown = activeLink.closest('.module-dropdown');
        const submenu = dropdown?.querySelector('.module-submenu');
        const arrow = dropdown?.querySelector('.fa-chevron-down');
        if (submenu) submenu.classList.remove('hidden');
        if (arrow) arrow.classList.add('rotate-180');
        currentOpenDropdown = dropdown;
    }
}

// Close all dropdowns (kept for backward compatibility)
function closeAllDropdowns(except = null) {
    document.querySelectorAll('.module-dropdown').forEach(dropdown => {
        if (dropdown !== except) {
            const submenu = dropdown.querySelector('.module-submenu');
            const arrow = dropdown.querySelector('.fa-chevron-down');
            if (submenu) submenu.classList.add('hidden');
            if (arrow) arrow.classList.remove('rotate-180');
        }
    });
}

// User avatar/profile menu dropdown (delegated, supports multiple toggles)
function initializeUserMenu() {
    try {
        console.log('🔄 Initializing user dropdown functionality...');

        // Helper to close all user menus
        function closeAllUserMenus() {
            document.querySelectorAll('ul.dropdown-enter').forEach(menu => {
                if (!menu.classList.contains('hidden')) menu.classList.add('hidden');
            });
            // Reset all arrows
            document.querySelectorAll('#user-menu-arrow').forEach(arrow => {
                arrow.style.transform = 'rotate(0deg)';
            });
        }

        // Check if required elements exist
        const userToggle = document.querySelector('.dropdown-toggle[data-dropdown-toggle="user-menu"]');
        const userMenu = document.querySelector('#user-menu[data-dropdown-menu="user-menu"]');

        if (!userToggle || !userMenu) {
            console.warn('⚠️ User dropdown elements not found:', {
                toggle: !!userToggle,
                menu: !!userMenu
            });
            return;
        }

        console.log('✅ User dropdown elements detected');

        // Delegate click handling for toggles
        document.addEventListener('click', function(e) {
            const toggle = e.target.closest('.dropdown-toggle');
            const clickedInsideMenu = !!e.target.closest('.dropdown-enter');

            // If clicked a toggle, toggle its corresponding menu
                if (toggle) {
                e.preventDefault();
                e.stopPropagation();

                    // Prefer explicit data attribute mapping first
                    const mapKey = toggle.getAttribute('data-dropdown-toggle') || 'user-menu';
                    let menu = null;
                    if (mapKey) {
                        menu = document.querySelector('[data-dropdown-menu="' + mapKey + '"]') || document.getElementById(mapKey);
                    }

                    // Fallback to structural lookup
                    if (!menu) {
                        const wrapper = toggle.closest('.relative');
                        menu = wrapper ? wrapper.querySelector('ul.dropdown-enter') : null;
                    }
                if (!menu) {
                    console.error('❌ Could not find dropdown menu for toggle');
                    return;
                }

                const isCurrentlyOpen = !menu.classList.contains('hidden');

                // Close other menus first for predictable behavior
                closeAllUserMenus();

                // Toggle the clicked menu
                if (!isCurrentlyOpen) {
                    menu.classList.remove('hidden');
                    // Rotate arrow
                    const arrow = toggle.querySelector('#user-menu-arrow');
                    if (arrow) {
                        arrow.style.transform = 'rotate(180deg)';
                    }
                    // Update ARIA
                    toggle.setAttribute('aria-expanded', 'true');
                    console.log('✅ User dropdown opened');
                }

                return;
            }

            // If clicked anywhere outside an open menu, close menus
            if (!clickedInsideMenu) {
                closeAllUserMenus();
                // Reset ARIA states
                document.querySelectorAll('.dropdown-toggle[aria-expanded="true"]').forEach(toggle => {
                    toggle.setAttribute('aria-expanded', 'false');
                });
            }
        });

        // Keyboard navigation support
        document.addEventListener('keydown', function(e) {
            const toggle = e.target.closest('.dropdown-toggle');
            if (toggle && (e.key === 'Enter' || e.key === ' ')) {
                e.preventDefault();
                toggle.click();
            } else if (e.key === 'Escape') {
                closeAllUserMenus();
            }
        });

        // Prevent clicks inside a menu from bubbling up and closing it
        document.querySelectorAll('ul.dropdown-enter').forEach(menu => {
            menu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });

        console.log('✅ User dropdown functionality initialized successfully');
    } catch (e) {
        console.error('❌ initializeUserMenu error:', e);
    }
}

// Attach logout handlers to any logout links (anchors ending with logout.php)
function initializeLogoutButtons() {
    try {
        // Handle specific logout link by ID first (for navbar)
        const explicit = document.getElementById('logoutLink');
        if (explicit) {
            const newLink = explicit.cloneNode(true);
            explicit.parentNode.replaceChild(newLink, explicit);
            newLink.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');

                // Enhanced confirmation with SweetAlert2
                if (typeof Swal !== 'undefined' && Swal.fire) {
                    Swal.fire({
                        title: 'Log out',
                        text: 'Are you sure you want to log out?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#E63946',
                        cancelButtonColor: '#6B7280',
                        confirmButtonText: 'Log out',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading state
                            Swal.fire({
                                title: 'Logging out...',
                                text: 'Please wait while we log you out securely.',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                willOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            // Navigate to logout URL
                            window.location.href = href;
                        }
                    });
                } else {
                    // Fallback confirmation
                    if (confirm('Are you sure you want to log out?')) {
                        window.location.href = href;
                    }
                }
            });
            console.log('Logout functionality initialized for navbar');
            return;
        }

        // Handle any other logout links
        document.querySelectorAll('a[href$="logout.php"]').forEach(link => {
            // Skip if already handled
            if (link.id === 'logoutLink') return;

            // Remove existing handler by cloning node
            const newLink = link.cloneNode(true);
            link.parentNode.replaceChild(newLink, link);

            newLink.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');

                // Confirm logout with SweetAlert helper
                if (window.showConfirmation) {
                    showConfirmation('Log out', 'Are you sure you want to log out?', 'Log out', 'Cancel')
                        .then(result => {
                            if (result.isConfirmed) {
                                if (window.showLoading) window.showLoading('Logging out...');
                                // Navigate to the logout URL (server handles session cleanup)
                                window.location.href = href;
                            }
                        });
                } else {
                    // Fallback: direct navigation
                    window.location.href = href;
                }
            });
        });

        console.log('Logout functionality initialized successfully');
    } catch (e) {
        console.error('initializeLogoutButtons error:', e);
    }
}

// Modal functionality
function initializeModals() {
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

// Confirmation dialog
window.showConfirmation = function(title, message, confirmText = 'Yes', cancelText = 'Cancel') {
    return Swal.fire({
        title: title,
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#6B7280',
        confirmButtonText: confirmText,
        cancelButtonText: cancelText,
        reverseButtons: true
    });
};

// Success dialog with auto-close
window.showSuccess = function(title, message, autoClose = true) {
    const config = {
        title: title,
        text: message,
        icon: 'success',
        confirmButtonColor: '#E63946'
    };
    
    if (autoClose) {
        config.timer = 2000;
        config.showConfirmButton = false;
    }
    
    return Swal.fire(config);
};

// Info dialog
window.showInfoDialog = function(title, htmlContent = '', options = {}) {
    const config = Object.assign({
        title: title,
        html: htmlContent,
        icon: 'info',
        confirmButtonColor: '#E63946'
    }, options);

    return Swal.fire(config);
};

// Error dialog
window.showError = function(title, message) {
    return Swal.fire({
        title: title,
        text: message,
        icon: 'error',
        confirmButtonColor: '#E63946'
    });
};

// Loading dialog
window.showLoading = function(message = 'Processing...') {
    Swal.fire({
        title: message,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
};

// Close loading dialog
window.closeLoading = function() {
    Swal.close();
};

// Active button state
window.setActiveButton = function(button) {
    const buttons = button.parentElement.querySelectorAll('button');
    buttons.forEach(btn => {
        btn.classList.remove('bg-red-500', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    button.classList.remove('bg-gray-200', 'text-gray-700');
    button.classList.add('bg-red-500', 'text-white');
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
    return parseFloat(amount).toLocaleString('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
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

// Print function
window.printTable = function(tableId) {
    const table = document.getElementById(tableId);
    if (!table) {
        showError('Error', 'Table not found');
        return;
    }
    
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('table { border-collapse: collapse; width: 100%; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }');
    printWindow.document.write('th { background-color: #E63946; color: white; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
};

// AJAX request helper
window.ajaxRequest = function(url, method = 'GET', data = null) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url, true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    resolve(response);
                } catch (e) {
                    resolve(xhr.responseText);
                }
            } else {
                reject(new Error(xhr.statusText));
            }
        };
        
        xhr.onerror = function() {
            reject(new Error('Network Error'));
        };
        
        if (data) {
            xhr.send(JSON.stringify(data));
        } else {
            xhr.send();
        }
    });
};

// Debounce function
window.debounce = function(func, wait = 300) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};

// Search functionality
window.searchTable = function(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    input.addEventListener('keyup', debounce(function() {
        const filter = this.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let found = false;
            
            for (let j = 0; j < cells.length; j++) {
                if (cells[j].textContent.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
            
            rows[i].style.display = found ? '' : 'none';
        }
    }));
};

// Auto-generate ID
window.generateId = function(prefix = 'ID') {
    const timestamp = Date.now();
    const random = Math.floor(Math.random() * 1000);
    return `${prefix}-${timestamp}${random}`;
};

// Validate email
window.validateEmail = function(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
};

// Validate phone (Philippine format)
window.validatePhone = function(phone) {
    const re = /^(\+63|0)?[0-9]{10}$/;
    return re.test(phone.replace(/[\s-]/g, ''));
};

// Calculate percentage
window.calculatePercentage = function(value, total) {
    if (total === 0) return 0;
    return ((value / total) * 100).toFixed(2);
};

// Smooth scroll to element
window.scrollToElement = function(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};

// Copy to clipboard
window.copyToClipboard = function(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showSuccess('Copied!', 'Text copied to clipboard');
        }).catch(() => {
            showError('Error', 'Failed to copy text');
        });
    } else {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            showSuccess('Copied!', 'Text copied to clipboard');
        } catch {
            showError('Error', 'Failed to copy text');
        }
        document.body.removeChild(textArea);
    }
};

// Inventory management functions

// Shared inventory state (also referenced by module-specific scripts)
window.inventoryState = window.inventoryState || { showArchived: false, poValidated: false };

// Update inventory summary cards (fallback implementation if module script didn't provide one)
if (typeof window.updateInvSummary !== 'function') {
    window.updateInvSummary = function(rows) {
        const state = window.inventoryState;
        const total = rows.length;
        const archived = rows.filter(r => r.archived).length;
        const low = rows.filter(r => r.status === 'low_stock').length;
        const out = rows.filter(r => r.status === 'out_of_stock').length;
        const inS = rows.filter(r => r.status === 'in_stock').length;

        const totalEl = document.getElementById('invTotal');
        const lowEl = document.getElementById('invLow');
        const inEl = document.getElementById('invIn');
        const outEl = document.getElementById('invOut');

        if (state.showArchived) {
            if (totalEl) totalEl.textContent = total.toLocaleString();
            if (lowEl) lowEl.textContent = archived.toLocaleString();
            if (inEl) inEl.textContent = (total - archived).toLocaleString();
            if (outEl) outEl.textContent = '—';
        } else {
            if (totalEl) totalEl.textContent = total.toLocaleString();
            if (lowEl) lowEl.textContent = low.toLocaleString();
            if (inEl) inEl.textContent = inS.toLocaleString();
            if (outEl) outEl.textContent = out.toLocaleString();
        }
    };
}

// Toggle archived view
function toggleArchivedView() {
    window.inventoryState.showArchived = !window.inventoryState.showArchived;
    const btn = document.getElementById('archiveToggleBtn');
    if (!btn) return;

    if (window.inventoryState.showArchived) {
        btn.innerHTML = '<i class="fas fa-box mr-2"></i>Show Active';
        btn.className = 'bg-blue-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-600 transition-colors';
    } else {
        btn.innerHTML = '<i class="fas fa-archive mr-2"></i>Show Archived';
        btn.className = 'bg-gray-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors';
    }

    if (typeof loadInventory === 'function') {
        loadInventory();
    }
}

// Load inventory data (placeholder - should be implemented per page)
function loadInventory() {
    console.log('Loading inventory...');

    // Try to find the correct endpoint and include archived state filter
    const baseEndpoint = window.location.pathname.includes('/modules/')
        ? '../includes/get_inventory.php'
        : 'includes/get_inventory.php';
    const archivedParam = window.inventoryState.showArchived ? '1' : '0';
    const endpoint = `${baseEndpoint}${baseEndpoint.includes('?') ? '&' : '?'}archived=${archivedParam}`;

    // Show loading state if possible
    if (typeof showLoading === 'function') {
        showLoading('Loading inventory...');
    }

    fetch(endpoint, {
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (typeof closeLoading === 'function') {
            closeLoading();
        }

        if (data.success && data.data) {
            console.log('Inventory loaded:', data.data.length, 'items');

            // Update summary cards if they exist
            updateInvSummary(data.data);

            // Update table if renderInventoryRows exists
            if (typeof renderInventoryRows === 'function') {
                renderInventoryRows(data.data);
            }
        } else {
            console.warn('Failed to load inventory data');
            if (typeof showError === 'function') {
                showError('Error', 'Failed to load inventory data');
            }
        }
    })
    .catch(error => {
        if (typeof closeLoading === 'function') {
            closeLoading();
        }
        console.error('Error loading inventory:', error);
        if (typeof showError === 'function') {
            showError('Error', 'Failed to load inventory data');
        }
    });
}

// Open add inventory modal (placeholder)
function openAddInventoryModal() {
    console.log('Opening add inventory modal...');
    const modal = document.getElementById('inventoryModal');
    if (modal) {
        modal.classList.remove('hidden');
        // Reset form if needed
        const form = document.getElementById('inventoryForm');
        if (form) {
            form.reset();
            // Set default values
            const itemIdField = document.getElementById('invItemId');
            if (itemIdField) {
                itemIdField.value = 'INV-' + Date.now();
                itemIdField.disabled = true;
            }
            const editField = document.getElementById('isInvEdit');
            if (editField) editField.value = '0';
        }
        const poStatus = document.getElementById('poValidationStatus');
        if (poStatus) poStatus.innerHTML = '';
        window.inventoryState.poValidated = false;
    } else {
        console.warn('Inventory modal not found');
    }
}

// Close inventory modal
function closeInventoryModal() {
    const modal = document.getElementById('inventoryModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Handle inventory save (placeholder)
async function handleInventorySave(event) {
    if (event) {
        event.preventDefault();
    }

    console.log('Saving inventory...');

    // Get form data
    const form = document.getElementById('inventoryForm');
    if (!form) {
        console.error('Inventory form not found');
        return;
    }

    const isEdit = document.getElementById('isInvEdit').value === '1';
    const poRef = document.getElementById('invPoReference').value.trim();

    // Validate required fields
    const itemId = document.getElementById('invItemId').value.trim();
    const productName = document.getElementById('invProductName').value.trim();
    const category = document.getElementById('invCategory').value.trim();
    const quantity = document.getElementById('invQuantity').value;
    const unitPrice = document.getElementById('invUnitPrice').value;
    const location = document.getElementById('invLocation').value.trim();

    if (!itemId || !productName || !category || !quantity || !unitPrice || !location) {
        if (typeof showError === 'function') {
            showError('Validation Error', 'Please fill in all required fields: Item ID, Product Name, Category, Quantity, Unit Price, and Location.');
        }
        return;
    }

    // Check PO validation for new items
    if (!isEdit && !window.inventoryState.poValidated) {
        if (typeof showError === 'function') {
            showError('PO Required', 'Please validate the PO reference before adding inventory. Click the "Validate PO" button to check if the PO exists and is approved.');
        }
        return;
    }

    if (!isEdit && !poRef) {
        if (typeof showError === 'function') {
            showError('PO Required', 'PO reference is required for new inventory items. Please enter a valid PO number.');
        }
        return;
    }

    const payload = {
        item_id: itemId,
        product_name: productName,
        category: category,
        quantity: parseInt(quantity, 10),
        unit_price: parseFloat(unitPrice),
        location: location,
        po_reference: poRef
    };

    if (isEdit) payload.is_edit = 1;

    console.log('Sending payload:', payload);

    try {
        if (typeof showLoading === 'function') {
            showLoading('Saving inventory item...');
        }

        // Try to find the correct endpoint
        let endpoint = 'includes/save_inventory.php';
        if (window.location.pathname.includes('/modules/')) {
            endpoint = '../includes/save_inventory.php';
        }

        const res = await fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });

        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }

        const data = await res.json();
        console.log('Response data:', data);

        if (typeof closeLoading === 'function') {
            closeLoading();
        }

        if (!data.success) {
            const msg = (data.message || 'Failed to save') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        if (typeof showSuccess === 'function') {
            showSuccess('Saved', data.message || 'Inventory item saved');
        }
        closeInventoryModal();

        // Reload inventory if function exists
        if (typeof loadInventory === 'function') {
            loadInventory();
        }
    } catch (e) {
        if (typeof closeLoading === 'function') {
            closeLoading();
        }
        console.error('Save error:', e);
        if (typeof showError === 'function') {
            showError('Error', e.message || 'Failed to save item');
        }
    }
}

// Initialize tooltips
window.initializeTooltips = function() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute bg-gray-900 text-white text-xs rounded py-1 px-2 z-50';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.bottom = '100%';
            tooltip.style.left = '50%';
            tooltip.style.transform = 'translateX(-50%)';
            tooltip.style.marginBottom = '5px';
            this.style.position = 'relative';
            this.appendChild(tooltip);
        });

        element.addEventListener('mouseleave', function() {
            const tooltip = this.querySelector('.absolute');
            if (tooltip) tooltip.remove();
        });
    });
};

// Auto-refresh data
window.autoRefresh = function(callback, interval = 60000) {
    setInterval(callback, interval);
};

// Check internet connection
window.checkConnection = function() {
    if (!navigator.onLine) {
        showError('No Connection', 'Please check your internet connection');
        return false;
    }
    return true;
};

// Local storage helpers
window.saveToStorage = function(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        return true;
    } catch (e) {
        console.error('Error saving to localStorage:', e);
        return false;
    }
};

window.getFromStorage = function(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('Error reading from localStorage:', e);
        return null;
    }
};

window.removeFromStorage = function(key) {
    try {
        localStorage.removeItem(key);
        return true;
    } catch (e) {
        console.error('Error removing from localStorage:', e);
        return false;
    }
};

// Chart loading functions
window.showChartLoading = function(chartId) {
    const chartContainer = document.getElementById(chartId);
    if (!chartContainer) return;

    const existingOverlay = chartContainer.querySelector('.chart-loading-overlay');
    if (existingOverlay) existingOverlay.remove();

    const overlay = document.createElement('div');
    overlay.className = 'chart-loading-overlay absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center rounded-lg z-10';
    overlay.innerHTML = `
        <div class="text-center">
            <i class="fas fa-spinner fa-spin text-2xl text-red-500 mb-2"></i>
            <p class="text-sm text-gray-600">Loading chart...</p>
        </div>
    `;

    chartContainer.style.position = 'relative';
    chartContainer.appendChild(overlay);
};

window.hideChartLoading = function(chartId) {
    const chartContainer = document.getElementById(chartId);
    if (!chartContainer) return;

    const overlay = chartContainer.querySelector('.chart-loading-overlay');
    if (overlay) overlay.remove();
};

// Safe DataTable initializer (no-op fallback)
window.initializeDataTable = function(tableId) {
  const table = document.getElementById(tableId);
  if (!table) return;
  try {
    if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
      window.jQuery(table).DataTable();
    }
  } catch (e) {
    // Silently ignore if DataTables/jQuery are not present
  }
};

// Generic modal helpers using data attributes
document.addEventListener('click', function(e) {
  const openAttr = e.target.closest('[data-open-modal]');
  if (openAttr) {
    const sel = openAttr.getAttribute('data-open-modal');
    const modal = document.querySelector(sel);
    if (modal) modal.classList.remove('hidden');
    return;
  }
  const closeAttr = e.target.closest('[data-close-modal]');
  if (closeAttr) {
    const modal = closeAttr.closest('[id$="Modal"]');
    if (modal) modal.classList.add('hidden');
  }
});

// Close any visible modal when pressing ESC
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('[id$="Modal"]').forEach(modal => {
      if (!modal.classList.contains('hidden')) modal.classList.add('hidden');
    });
  }
});