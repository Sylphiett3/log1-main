<?php
$canEdit = $canEdit ?? true;
$canDelete = $canDelete ?? true;
?>

<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-900">Depreciation Management</h2>
    <div class="flex items-center space-x-4">
        <button onclick="loadDepreciation()"
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
        </button>
        <?php if ($canEdit): ?>
        <button onclick="openAddDepreciationModal()"
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>Add Depreciation
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Depreciation Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Total Records</p>
                <p id="depTotal" class="text-2xl font-bold text-blue-900">0</p>
            </div>
            <i class="fas fa-calculator text-blue-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-600">Straight Line</p>
                <p id="depStraight" class="text-2xl font-bold text-green-900">0</p>
            </div>
            <i class="fas fa-chart-line text-green-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-yellow-600">Declining Balance</p>
                <p id="depDeclining" class="text-2xl font-bold text-yellow-900">0</p>
            </div>
            <i class="fas fa-chart-area text-yellow-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-purple-600">Total Depreciation</p>
                <p id="depTotalValue" class="text-2xl font-bold text-purple-900">₱0.00</p>
            </div>
            <i class="fas fa-coins text-purple-500 text-xl"></i>
        </div>
    </div>
</div>

<!-- Depreciation Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="depreciation-table" class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Annual Depreciation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Accumulated</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Book Value</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="depreciation-tbody" class="bg-white divide-y divide-gray-200">
                <!-- Depreciation rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="depreciationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="depreciationModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Depreciation</h3>
            <form id="depreciationForm">
                <input type="hidden" id="isDepreciationEdit" value="0" />
                <input type="hidden" id="depreciationId" value="" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Asset *</label>
                        <select id="depreciationAsset" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Asset</option>
                            <!-- Assets will be populated by JavaScript -->
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Depreciation Method *</label>
                        <select id="depreciationMethod" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="straight_line">Straight Line</option>
                            <option value="declining_balance">Declining Balance</option>
                            <option value="units_of_production">Units of Production</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Annual Depreciation (₱) *</label>
                        <input type="number" step="0.01" id="annualDepreciation" required placeholder="0.00"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Accumulated Depreciation (₱) *</label>
                        <input type="number" step="0.01" id="accumulatedDepreciation" required placeholder="0.00"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Net Book Value (₱) *</label>
                        <input type="number" step="0.01" id="netBookValue" required placeholder="0.00"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Salvage Value (₱)</label>
                        <input type="number" step="0.01" id="salvageValue" placeholder="0.00"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Useful Life (Years)</label>
                        <input type="number" id="usefulLifeYears" placeholder="0"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" id="startDate" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeDepreciationModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
                    <?php if ($canEdit): ?>
                    <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Save</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const INCLUDE_BASE = new URL('../includes/', window.location.href).href.replace(/\/$/, '');
const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;
let assetsCache = null;

async function fetchAssets() {
    if (assetsCache) return assetsCache;
    try {
        const res = await fetch(`${INCLUDE_BASE}/get_assets.php?_t=${Date.now()}`, {
            credentials: 'same-origin',
            cache: 'no-cache'
        });
        const data = await res.json();
        if (data && data.success) {
            assetsCache = data.data || [];
            return assetsCache;
        }
    } catch (e) {
        console.error('Error fetching assets:', e);
    }
    return [];
}

async function populateAssetOptions(selected = '') {
    const sel = document.getElementById('depreciationAsset');
    if (!sel) {
        console.error('Depreciation asset select element not found');
        return;
    }
    sel.innerHTML = '<option value="">Select Asset</option>';

    try {
        const assets = await fetchAssets();
        console.log('Assets loaded for depreciation:', assets.length, 'assets');

        if (assets.length === 0) {
            console.warn('No assets found in database for depreciation');
            sel.innerHTML = '<option value="">No assets available</option>';
            return;
        }

        assets.forEach(a => {
            const opt = document.createElement('option');
            opt.value = a.asset_code;
            opt.textContent = `${a.asset_name} (${a.asset_code})`;
            sel.appendChild(opt);
        });

        if (selected) {
            sel.value = selected;
        }

        console.log('Depreciation asset options populated successfully');
    } catch (e) {
        console.error('Error populating depreciation asset options:', e);
        sel.innerHTML = '<option value="">Error loading assets</option>';
    }
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function updateDepreciationSummary(rows) {
    const total = rows.length;
    const straight = rows.filter(r => r.depreciation_method === 'straight_line').length;
    const declining = rows.filter(r => r.depreciation_method === 'declining_balance').length;
    const totalValue = rows.reduce((sum, r) => sum + parseFloat(r.accumulated_depreciation || 0), 0);

    document.getElementById('depTotal').textContent = total.toLocaleString();
    document.getElementById('depStraight').textContent = straight.toLocaleString();
    document.getElementById('depDeclining').textContent = declining.toLocaleString();
    document.getElementById('depTotalValue').textContent = '₱' + totalValue.toLocaleString('en-PH', { minimumFractionDigits: 2 });
}

function renderDepreciationRows(rows) {
    const tbody = document.getElementById('depreciation-tbody');
    if (!tbody) {
        console.error('Depreciation tbody element not found');
        return;
    }
    tbody.innerHTML = '';

    if (rows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No depreciation records found</td></tr>';
        return;
    }

    rows.forEach(r => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.asset_name)} (${escapeHtml(r.asset_code)})</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.depreciation_method).replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(r.annual_depreciation || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(r.accumulated_depreciation || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${(parseFloat(r.purchase_cost || 0) - parseFloat(r.accumulated_depreciation || 0)).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.start_date || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${r.id}"><i class="fas fa-eye"></i> View</button>
                ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+r.id+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
                ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+r.id+'" data-name="Depreciation '+escapeHtml(r.depreciation_method)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
            </td>`;
        tr.dataset.record = JSON.stringify(r);
        tbody.appendChild(tr);
    });
}

async function loadDepreciation() {
    console.log('Loading depreciation data...');
    try {
        const res = await fetch(`${INCLUDE_BASE}/get_depreciation.php?_t=${Date.now()}`, {
            credentials: 'same-origin',
            cache: 'no-cache'
        });
        const data = await res.json();
        console.log('Depreciation API response:', data);

        if (!data.success) {
            const msg = (data.message || 'Failed to load depreciation') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }
        const rows = data.data || [];
        console.log('Depreciation rows loaded:', rows.length);
        renderDepreciationRows(rows);
        updateDepreciationSummary(rows);
        if (typeof initializeDataTable === 'function') initializeDataTable('depreciation-table');
    } catch (e) {
        console.error('Error loading depreciation:', e);
        showError && showError('Error', e.message || 'Failed to load depreciation');
    }
}

function openAddDepreciationModal() {
    console.log('Opening add depreciation modal');
    document.getElementById('depreciationModalTitle').textContent = 'Add Depreciation';
    document.getElementById('isDepreciationEdit').value = '0';
    document.getElementById('depreciationId').value = '';
    document.getElementById('depreciationForm').reset();
    document.getElementById('depreciationMethod').value = 'straight_line';
    document.getElementById('netBookValue').value = '0.00';

    // Populate asset options first, then show modal
    populateAssetOptions('').then(() => {
        console.log('Asset options populated, showing modal');
        const modal = document.getElementById('depreciationModal');
        if (modal) {
            modal.classList.remove('hidden');
        } else {
            console.error('Depreciation modal element not found');
        }
    }).catch(err => {
        console.error('Error populating asset options:', err);
        // Still show modal even if asset loading fails
        document.getElementById('depreciationModal').classList.remove('hidden');
    });
}

function openEditDepreciationModal(rec) {
    console.log('Opening edit depreciation modal for record:', rec);
    document.getElementById('depreciationModalTitle').textContent = 'Edit Depreciation';
    document.getElementById('isDepreciationEdit').value = '1';
    document.getElementById('depreciationId').value = rec.id || '';
    document.getElementById('depreciationAsset').value = rec.asset_code || '';
    document.getElementById('depreciationMethod').value = rec.depreciation_method || 'straight_line';
    document.getElementById('annualDepreciation').value = rec.annual_depreciation || 0;
    document.getElementById('accumulatedDepreciation').value = rec.accumulated_depreciation || 0;
    document.getElementById('netBookValue').value = (parseFloat(rec.purchase_cost || 0) - parseFloat(rec.accumulated_depreciation || 0)) || 0;
    document.getElementById('usefulLifeYears').value = rec.useful_life_years || 0;
    document.getElementById('salvageValue').value = rec.salvage_value || 0;
    document.getElementById('startDate').value = rec.start_date || '';

    // Populate asset options and set selected value
    populateAssetOptions(rec.asset_code || '').then(() => {
        console.log('Edit modal asset options populated');
        const modal = document.getElementById('depreciationModal');
        if (modal) {
            modal.classList.remove('hidden');
        }
    });
}

function closeDepreciationModal() {
    console.log('Closing depreciation modal');
    const modal = document.getElementById('depreciationModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Delegate actions
const depTbody = document.getElementById('depreciation-tbody');
if (depTbody) {
    depTbody.addEventListener('click', function(e) {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const row = btn.closest('tr');
        const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
        const action = btn.getAttribute('data-action');
        if (action === 'view' && rec) {
            Swal.fire({
                title: 'Depreciation Details',
                html: `<b>Asset: ${escapeHtml(rec.asset_name)}</b><br>Method: ${escapeHtml(rec.depreciation_method).replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}<br>Annual: ₱${parseFloat(rec.annual_depreciation || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}<br>Accumulated: ₱${parseFloat(rec.accumulated_depreciation || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}<br>Net Book Value: ₱${(parseFloat(rec.purchase_cost || 0) - parseFloat(rec.accumulated_depreciation || 0)).toLocaleString('en-PH', { minimumFractionDigits: 2 })}<br>Start Date: ${escapeHtml(rec.start_date || '')}`,
                icon: 'info',
                confirmButtonColor: '#E63946'
            });
        } else if (action === 'edit' && canEdit && rec) {
            openEditDepreciationModal(rec);
        } else if (action === 'delete' && canDelete && rec) {
            deleteDepreciation(rec.id, rec.depreciation_method);
        }
    });
}

// Save handler
const depreciationForm = document.getElementById('depreciationForm');
if (depreciationForm) {
    depreciationForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!canEdit) return;

        const isEdit = document.getElementById('isDepreciationEdit').value === '1';
        const payload = {
            asset_id_ref: document.getElementById('depreciationAsset').value.trim(),
            depreciation_method: document.getElementById('depreciationMethod').value.trim(),
            annual_depreciation: parseFloat(document.getElementById('annualDepreciation').value || 0),
            accumulated_depreciation: parseFloat(document.getElementById('accumulatedDepreciation').value || 0),
            useful_life_years: parseInt(document.getElementById('usefulLifeYears')?.value || 0) || null,
            salvage_value: parseFloat(document.getElementById('salvageValue')?.value || 0) || 0,
            start_date: document.getElementById('startDate')?.value || new Date().toISOString().split('T')[0]
        };

        if (isEdit) {
            payload.id = document.getElementById('depreciationId').value;
            payload.is_edit = 1;
        }

        // Validate required fields
        if (!payload.asset_id_ref || !payload.depreciation_method) {
            showError && showError('Error', 'Please fill in all required fields');
            return;
        }

        console.log('Sending depreciation payload:', payload);

        try {
            const res = await fetch(`${INCLUDE_BASE}/save_depreciation.php?_t=${Date.now()}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            console.log('Depreciation save response:', data);

            if (!data.success) {
                const msg = (data.message || 'Failed to save depreciation') + (data.error ? `: ${data.error}` : '');
                throw new Error(msg);
            }

            showSuccess && showSuccess('Saved', data.message || 'Depreciation saved');
            closeDepreciationModal();
            loadDepreciation();
        } catch (err) {
            console.error('Depreciation save error:', err);
            showError && showError('Error', err.message || 'Failed to save depreciation');
        }
    });
}

async function deleteDepreciation(id, depreciationMethod) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete "${depreciationMethod}" depreciation record. This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, delete it!'
    });

    if (!result.isConfirmed) return;

    try {
        const res = await fetch(`${INCLUDE_BASE}/delete_depreciation.php?_t=${Date.now()}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({ id: id })
        });

        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to delete depreciation') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        showSuccess && showSuccess('Deleted', data.message || 'Depreciation deleted');
        loadDepreciation();
    } catch (e) {
        showError && showError('Error', e.message || 'Failed to delete depreciation');
    }
}

// Close modal interactions
document.getElementById('depreciationModal').addEventListener('click', function(e) {
    if (e.target === this) closeDepreciationModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDepreciationModal();
});

// Initial load and auto-refresh
loadDepreciation();
if (typeof autoRefresh === 'function') {
    autoRefresh(loadDepreciation, 30000);
}
</script>
