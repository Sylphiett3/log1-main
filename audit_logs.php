<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/audit.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

if (!$auth->canManageUsers()) {
    header("Location: ../index.php");
    exit;
}

require_once '../includes/header.php';
?>

<div class="flex min-h-screen">
    <?php require_once '../includes/sidebar.php'; ?>

    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 border-none cursor-pointer text-white rounded-lg flex items-center justify-center transition-custom hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <?php require_once '../includes/navbar_user.php'; ?>
        </nav>

        <main class="flex-1 p-6">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Audit Logs</h1>
                <p class="text-gray-600">System activity and security audit trail</p>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                        <select id="actionFilter" class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">All Actions</option>
                            <option value="role_change">Role Changes</option>
                            <option value="vendor_create">Vendor Creation</option>
                            <option value="vendor_update">Vendor Updates</option>
                            <option value="vendor_status_change">Vendor Status Changes</option>
                            <option value="vendor_delete">Vendor Deletion</option>
                            <option value="po_create">PO Creation</option>
                            <option value="po_confirmed">PO Confirmations</option>
                            <option value="po_status_change">PO Status Changes</option>
                            <option value="po_delete">PO Deletion</option>
                            <option value="inventory_add">Inventory Addition</option>
                            <option value="inventory_update">Inventory Updates</option>
                            <option value="asset_register">Asset Registration</option>
                            <option value="asset_update">Asset Updates</option>
                            <option value="asset_delete">Asset Deletion</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Entity Type</label>
                        <select id="entityFilter" class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">All Types</option>
                            <option value="user">Users</option>
                            <option value="vendor">Vendors</option>
                            <option value="purchase_order">Purchase Orders</option>
                            <option value="inventory">Inventory</option>
                            <option value="asset">Assets</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                        <input type="date" id="startDate" class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                        <input type="date" id="endDate" class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <button onclick="loadAuditLogs()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
                        <i class="fas fa-search mr-2"></i>Apply Filters
                    </button>
                    <button onclick="exportAuditLogs()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
                        <i class="fas fa-download mr-2"></i>Export CSV
                    </button>
                </div>
            </div>

            <!-- Audit Logs Table -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Audit Trail</h3>
                    <div class="text-sm text-gray-500">
                        <span id="totalLogs">Loading...</span> total entries
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="auditLogsTableBody">
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>Loading audit logs...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="flex items-center justify-between mt-6">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-700">Show</span>
                        <select id="logsPerPage" class="border border-gray-300 rounded-md shadow-sm py-1 px-2 text-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="text-sm text-gray-700">entries</span>
                    </div>
                    <div class="flex items-center space-x-2" id="paginationControls">
                        <!-- Pagination controls will be inserted here by JavaScript -->
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
let currentPage = 1;
let logsPerPage = 25;
let totalLogs = 0;

function loadAuditLogs(page = 1) {
    currentPage = page;
    const tbody = document.getElementById('auditLogsTableBody');
    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Loading...</td></tr>`;

    const filters = {
        action: document.getElementById('actionFilter').value,
        entity_type: document.getElementById('entityFilter').value,
        start_date: document.getElementById('startDate').value,
        end_date: document.getElementById('endDate').value
    };

    // Remove empty filters
    Object.keys(filters).forEach(key => {
        if (!filters[key]) delete filters[key];
    });

    const params = new URLSearchParams({
        limit: logsPerPage,
        offset: (page - 1) * logsPerPage,
        ...filters
    });

    fetch(`../includes/get_audit_logs.php?${params}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderAuditLogs(data.data);
                totalLogs = data.total || 0;
                document.getElementById('totalLogs').textContent = totalLogs.toLocaleString();
                updatePagination();
            } else {
                tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-500"><i class="fas fa-exclamation-triangle mr-2"></i>Error loading audit logs</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Error loading audit logs:', error);
            tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-500"><i class="fas fa-exclamation-triangle mr-2"></i>Error loading audit logs</td></tr>`;
        });
}

function renderAuditLogs(logs) {
    const tbody = document.getElementById('auditLogsTableBody');
    tbody.innerHTML = '';

    if (!logs || logs.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No audit logs found</td></tr>`;
        return;
    }

    logs.forEach(log => {
        const tr = document.createElement('tr');
        const timestamp = new Date(log.created_at).toLocaleString();
        const userName = log.full_name || 'System';
        const userEmail = log.email ? ` (${log.email})` : '';

        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${timestamp}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${userName}${userEmail}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                    ${log.action.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                    ${log.entity_type.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())}
                </span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-900">
                <div class="max-w-xs truncate" title="${log.details || ''}">
                    ${log.details || 'No details'}
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${log.ip_address || 'N/A'}</td>
        `;
        tbody.appendChild(tr);
    });
}

function updatePagination() {
    const totalPages = Math.ceil(totalLogs / logsPerPage);
    const controls = document.getElementById('paginationControls');
    controls.innerHTML = '';

    if (totalPages <= 1) return;

    // Previous button
    const prevBtn = document.createElement('button');
    prevBtn.className = `px-3 py-1 text-sm rounded ${currentPage > 1 ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-gray-200 text-gray-500 cursor-not-allowed'}`;
    prevBtn.textContent = 'Previous';
    prevBtn.disabled = currentPage <= 1;
    prevBtn.onclick = () => {
        if (currentPage > 1) loadAuditLogs(currentPage - 1);
    };
    controls.appendChild(prevBtn);

    // Page numbers
    const startPage = Math.max(1, currentPage - 2);
    const endPage = Math.min(totalPages, currentPage + 2);

    for (let i = startPage; i <= endPage; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.className = `px-3 py-1 text-sm rounded mx-1 ${i === currentPage ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'}`;
        pageBtn.textContent = i;
        pageBtn.onclick = () => loadAuditLogs(i);
        controls.appendChild(pageBtn);
    }

    // Next button
    const nextBtn = document.createElement('button');
    nextBtn.className = `px-3 py-1 text-sm rounded ${currentPage < totalPages ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-gray-200 text-gray-500 cursor-not-allowed'}`;
    nextBtn.textContent = 'Next';
    nextBtn.disabled = currentPage >= totalPages;
    nextBtn.onclick = () => {
        if (currentPage < totalPages) loadAuditLogs(currentPage + 1);
    };
    controls.appendChild(nextBtn);
}

function exportAuditLogs() {
    const filters = {
        action: document.getElementById('actionFilter').value,
        entity_type: document.getElementById('entityFilter').value,
        start_date: document.getElementById('startDate').value,
        end_date: document.getElementById('endDate').value
    };

    // Remove empty filters
    Object.keys(filters).forEach(key => {
        if (!filters[key]) delete filters[key];
    });

    const params = new URLSearchParams({
        export: 'csv',
        ...filters
    });

    window.open(`../includes/get_audit_logs.php?${params}`, '_blank');
}

// Event listeners
document.getElementById('actionFilter').addEventListener('change', () => loadAuditLogs(1));
document.getElementById('entityFilter').addEventListener('change', () => loadAuditLogs(1));
document.getElementById('startDate').addEventListener('change', () => loadAuditLogs(1));
document.getElementById('endDate').addEventListener('change', () => loadAuditLogs(1));
document.getElementById('logsPerPage').addEventListener('change', (e) => {
    logsPerPage = parseInt(e.target.value);
    loadAuditLogs(1);
});

// Initial load
loadAuditLogs();
</script>

<?php require_once '../includes/footer.php'; ?>
