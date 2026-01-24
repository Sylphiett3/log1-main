<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Asset Reports</h2>
        <p class="text-sm text-gray-600 mt-1">Download the latest asset register as a PDF report.</p>
    </div>
    <div class="flex items-center gap-3">
        <button onclick="loadAssetReportData(true)" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
        </button>
        <button onclick="generateAssetReportPdf()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-file-pdf mr-2"></i>Download Asset PDF
        </button>
    </div>
</div>

<!-- Asset Summary -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Total Assets</p>
                <p id="reportTotalAssets" class="text-2xl font-bold text-blue-900">—</p>
            </div>
            <i class="fas fa-boxes text-blue-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-600">Active</p>
                <p id="reportActiveAssets" class="text-2xl font-bold text-green-900">—</p>
            </div>
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-yellow-600">Maintenance</p>
                <p id="reportMaintenanceAssets" class="text-2xl font-bold text-yellow-900">—</p>
            </div>
            <i class="fas fa-tools text-yellow-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-red-600">Disposed</p>
                <p id="reportDisposedAssets" class="text-2xl font-bold text-red-900">—</p>
            </div>
            <i class="fas fa-ban text-red-500 text-xl"></i>
        </div>
    </div>
</div>

<!-- Asset Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900">Asset Register</h3>
        <span id="reportLastUpdated" class="text-sm text-gray-500">Last refreshed: —</span>
    </div>
    <div class="overflow-x-auto">
        <table id="asset-report-table" class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purchase Cost</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Value</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purchase Date</th>
                </tr>
            </thead>
            <tbody id="asset-report-tbody" class="bg-white divide-y divide-gray-200"></tbody>
        </table>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" integrity="sha512-XTe9RkGKuX3sI5Yucs5cjox96D65gis6pZeRAgvIJ5zsxFrqOeE0zY4xXHzkwmo7aX6ixkmKuuNHQlitAbnCZw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/5.0.2/jspdf.plugin.autotable.min.js" integrity="sha512-JizZOUNesiGhMcp9fsA/9W31FOat6QysBM8hSj6ir8iIANIUJ2mhko7Lo1+j0ErftmJ8SebMZLm9iielKjeIEQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
const INCLUDE_BASE = new URL('../includes/', window.location.href).href.replace(/\/$/, '');
let assetReportData = [];

function formatCurrency(value) {
    return `₱${parseFloat(value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}`;
}

function updateSummary(rows) {
    const total = rows.length;
    const active = rows.filter(r => r.status === 'active').length;
    const maintenance = rows.filter(r => r.status === 'maintenance').length;
    const disposed = rows.filter(r => r.status === 'disposed').length;

    document.getElementById('reportTotalAssets').textContent = total.toLocaleString();
    document.getElementById('reportActiveAssets').textContent = active.toLocaleString();
    document.getElementById('reportMaintenanceAssets').textContent = maintenance.toLocaleString();
    document.getElementById('reportDisposedAssets').textContent = disposed.toLocaleString();
    document.getElementById('reportLastUpdated').textContent = `Last refreshed: ${new Date().toLocaleString('en-PH')}`;
}

function renderAssetRows(rows) {
    const tbody = document.getElementById('asset-report-tbody');
    tbody.innerHTML = '';

    if (!rows.length) {
        tbody.innerHTML = '<tr><td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">No asset records found.</td></tr>';
        return;
    }

    rows.forEach(asset => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${asset.asset_code || '—'}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${asset.asset_name || '—'}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${asset.category || '—'}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${asset.location || '—'}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusBadgeClass(asset.status)}">${formatStatus(asset.status)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatCurrency(asset.purchase_cost)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatCurrency(asset.current_value)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${asset.purchase_date || '—'}</td>
        `;
        tbody.appendChild(tr);
    });
}

function statusBadgeClass(status) {
    switch (status) {
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'maintenance':
            return 'bg-yellow-100 text-yellow-800';
        case 'disposed':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function formatStatus(status) {
    if (!status) return 'Unknown';
    return status.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase());
}

async function loadAssetReportData(force = false) {
    if (assetReportData.length && !force) {
        return assetReportData;
    }

    try {
        const res = await fetch(`${INCLUDE_BASE}/get_assets.php?_t=${Date.now()}`, {
            credentials: 'same-origin',
            cache: 'no-cache'
        });
        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to load assets') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }
        assetReportData = data.data || [];
        renderAssetRows(assetReportData);
        updateSummary(assetReportData);
        return assetReportData;
    } catch (err) {
        console.error('Asset report load error:', err);
        if (typeof showError === 'function') {
            showError('Error', err.message || 'Failed to load assets');
        }
        return [];
    }
}

async function generateAssetReportPdf() {
    if (!window.jspdf || typeof window.jspdf.jsPDF !== 'function') {
        const message = 'The PDF library (jsPDF) failed to load. Please check your internet connection or host the library locally.';
        if (typeof showError === 'function') {
            showError('PDF Library Missing', message);
        } else {
            alert(message);
        }
        return;
    }

    const rows = await loadAssetReportData();
    if (!rows.length) {
        if (typeof showError === 'function') {
            showError('No Data', 'Unable to generate report because no asset data is available.');
        }
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: rows.length > 10 ? 'landscape' : 'portrait' });

    if (typeof doc.autoTable !== 'function') {
        const message = 'The AutoTable plugin for jsPDF did not load. Please ensure the CDN is accessible or bundle the plugin locally.';
        if (typeof showError === 'function') {
            showError('AutoTable Missing', message);
        } else {
            alert(message);
        }
        return;
    }

    doc.setFontSize(16);
    doc.text('LOG1 Asset Register Report', 14, 18);

    doc.setFontSize(10);
    doc.text(`Generated: ${new Date().toLocaleString('en-PH')}`, 14, 26);
    doc.text(`Total Assets: ${rows.length}`, 14, 32);

    const tableBody = rows.map(asset => [
        asset.asset_code || '-',
        asset.asset_name || '-',
        asset.category || '-',
        asset.location || '-',
        formatStatus(asset.status),
        formatCurrency(asset.purchase_cost),
        formatCurrency(asset.current_value),
        asset.purchase_date || '-'
    ]);

    doc.autoTable({
        startY: 36,
        head: [['Asset ID', 'Name', 'Category', 'Location', 'Status', 'Purchase Cost', 'Current Value', 'Purchase Date']],
        body: tableBody,
        styles: { fontSize: 9 },
        headStyles: { fillColor: [230, 57, 70] }
    });

    doc.save(`asset-register-${new Date().toISOString().split('T')[0]}.pdf`);

    if (typeof showSuccess === 'function') {
        showSuccess('Download Started', 'Asset register PDF is being downloaded.');
    }
}

loadAssetReportData();
</script>