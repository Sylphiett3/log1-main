<?php
// For testing - remove in production
$canEdit = true;
$canDelete = true;
?>

<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Asset Registration</h2>
  <div class="flex space-x-4">
    <button onclick="loadAssets()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <button onclick="window.location.href='/log1-main/modules/assets/generate_pdf.php'" class="bg-blue-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-600 transition-colors">
      <i class="fas fa-download mr-2"></i>Download PDF
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddAssetModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Register Asset
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Asset Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Assets</p>
        <p id="assetTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-boxes text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Active Assets</p>
        <p id="assetActive" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-check-circle text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Maintenance</p>
        <p id="assetMaintenance" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-tools text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Disposed</p>
        <p id="assetDisposed" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-ban text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Assets Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="assets-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset ID</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purchase Cost</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Value</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="assets-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="assetModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="assetModalTitle" class="text-lg font-medium text-gray-900 mb-4">Register Asset</h3>
      <form id="assetForm">
        <input type="hidden" id="isAssetEdit" value="0" />
        <input type="hidden" id="assetDbId" value="" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Asset ID (Auto-generated)</label>
            <input type="text" id="assetIdDisplay" readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 text-gray-700 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Asset Name</label>
            <input type="text" id="assetName" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Asset Type</label>
            <select id="assetType" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Type</option>
              <option value="property">Property</option>
              <option value="fixed">Fixed Asset</option>
              <option value="liquid">Liquid Asset</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Category</label>
            <select id="assetCategory" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Category</option>
              <option value="vehicle">Vehicles</option>
              <option value="equipment">Equipment</option>
              <option value="furniture">Furniture</option>
              <option value="building">Building</option>
              <option value="land">Land</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Location</label>
            <input type="text" id="assetLocation" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="assetDescription" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Purchase Date</label>
            <input type="date" id="purchaseDate" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Purchase Cost (₱)</label>
            <input type="number" step="0.01" id="purchaseCost" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Current Value (₱)</label>
            <input type="number" step="0.01" id="currentValue" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Useful Life (Years)</label>
            <input type="number" id="usefulLife" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="assetStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="active">Active</option>
              <option value="maintenance">Maintenance</option>
              <option value="disposed">Disposed</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">
              PO Reference
              <span class="text-xs text-gray-500">(Required for new assets)</span>
            </label>
            <input type="text" id="assetPoReference" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="Enter PO number" />
            <div class="mt-1">
              <button type="button" onclick="validateAssetPoReference()" class="text-xs text-blue-600 hover:text-blue-800 underline">Validate PO</button>
              <span id="assetPoValidationStatus" class="text-xs ml-2"></span>
            </div>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeAssetModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
          <?php if ($canEdit): ?>
          <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Save</button>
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

// PO validation state
let assetPoValidated = false;

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/\"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function statusBadge(status) {
  const map = {
    active: ['green', 'Active'],
    maintenance: ['yellow', 'Maintenance'],
    disposed: ['red', 'Disposed'],
    inactive: ['gray', 'Inactive']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

function updateAssetSummary(rows) {
  const total = rows.length;
  const active = rows.filter(r => r.status === 'active').length;
  const maintenance = rows.filter(r => r.status === 'maintenance').length;
  const disposed = rows.filter(r => r.status === 'disposed').length;
  document.getElementById('assetTotal').textContent = total.toLocaleString();
  document.getElementById('assetActive').textContent = active.toLocaleString();
  document.getElementById('assetMaintenance').textContent = maintenance.toLocaleString();
  document.getElementById('assetDisposed').textContent = disposed.toLocaleString();
}

function renderAssetsRows(rows) {
  const tbody = document.getElementById('assets-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [color, label] = statusBadge(r.status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.asset_code)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.asset_name)}</td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.asset_type || r.category || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.location || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(r.purchase_cost || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(r.current_value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${r.id}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+r.id+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900 mr-3" data-action="delete" data-id="'+r.id+'" data-name="'+escapeHtml(r.asset_name)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
        ${canEdit ? '<button class="text-gray-700 hover:text-gray-900" data-action="dispose" data-id="'+r.id+'" data-name="'+escapeHtml(r.asset_name)+'"><i class="fas fa-ban"></i> Dispose</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function loadAssets() {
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
    const rows = data.data || [];
    renderAssetsRows(rows);
    updateAssetSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('assets-table');
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to load assets');
  }
}

async function validateAssetPoReference() {
  const poRef = document.getElementById('assetPoReference').value.trim();
  const statusEl = document.getElementById('assetPoValidationStatus');

  if (!poRef) {
    statusEl.innerHTML = '<span class="text-red-500">PO reference required</span>';
    assetPoValidated = false;
    return;
  }

  statusEl.innerHTML = '<span class="text-yellow-500"><i class="fas fa-spinner fa-spin"></i> Validating...</span>';

  try {
    const res = await fetch(`${INCLUDE_BASE}/validate_po.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ po_reference: poRef })
    });

    const data = await res.json();

    if (data.success && data.valid) {
      statusEl.innerHTML = '<span class="text-green-500"><i class="fas fa-check"></i> Valid PO</span>';
      assetPoValidated = true;
    } else {
      statusEl.innerHTML = `<span class="text-red-500"><i class="fas fa-times"></i> ${data.message || 'Invalid PO'}</span>`;
      assetPoValidated = false;
      // Show detailed error message
      if (data.message && data.message.includes('not yet approved')) {
        Swal.fire({
          title: 'PO Status',
          text: `PO ${poRef} exists but is not yet approved. Please wait for approval before registering the asset.`,
          icon: 'warning',
          confirmButtonColor: '#E63946'
        });
      } else if (data.message && data.message.includes('not found')) {
        Swal.fire({
          title: 'PO Not Found',
          text: `PO ${poRef} was not found in the system. Please verify the PO number or create the PO first.`,
          icon: 'error',
          confirmButtonColor: '#E63946'
        });
      }
    }
  } catch (e) {
    statusEl.innerHTML = '<span class="text-red-500"><i class="fas fa-times"></i> Validation error</span>';
    assetPoValidated = false;
    Swal.fire({
      title: 'Validation Error',
      text: 'Failed to validate PO. Please try again.',
      icon: 'error',
      confirmButtonColor: '#E63946'
    });
  }
}

function openAddAssetModal() {
  document.getElementById('assetModalTitle').textContent = 'Register Asset';
  document.getElementById('isAssetEdit').value = '0';

  document.getElementById('assetForm').reset();
  document.getElementById('assetDbId').value = '';

  // Auto-generate asset ID
  const today = new Date();
  const dateStr = today.getFullYear().toString() +
                 (today.getMonth() + 1).toString().padStart(2, '0') +
                 today.getDate().toString().padStart(2, '0');

  // Generate a unique ID based on current timestamp and random number
  const randomNum = Math.floor(Math.random() * 999) + 1;
  const assetId = 'AST-' + dateStr + '-' + randomNum.toString().padStart(3, '0');

  document.getElementById('assetIdDisplay').value = assetId;
  document.getElementById('assetStatus').value = 'active';
  document.getElementById('assetPoReference').value = '';
  document.getElementById('assetPoValidationStatus').innerHTML = '';
  assetPoValidated = false;
  document.getElementById('assetModal').classList.remove('hidden');
}

function openEditAssetModal(rec) {
  document.getElementById('assetModalTitle').textContent = 'Edit Asset';
  document.getElementById('isAssetEdit').value = '1';
  document.getElementById('assetDbId').value = rec.id || '';
  document.getElementById('assetIdDisplay').value = rec.asset_code || '';
  document.getElementById('assetName').value = rec.asset_name || '';
  document.getElementById('assetCategory').value = rec.category || '';
  document.getElementById('assetDescription').value = rec.description || '';
  document.getElementById('purchaseDate').value = rec.purchase_date || '';
  document.getElementById('purchaseCost').value = rec.purchase_cost || 0;
  document.getElementById('currentValue').value = rec.current_value || 0;
  document.getElementById('assetLocation').value = rec.location || '';
  document.getElementById('assetStatus').value = rec.status || 'active';
  document.getElementById('assetPoReference').value = rec.po_reference || '';
  document.getElementById('assetPoValidationStatus').innerHTML = '';
  assetPoValidated = false;
  document.getElementById('assetModal').classList.remove('hidden');
}

function closeAssetModal() {
  document.getElementById('assetModal').classList.add('hidden');
}

// Delegate actions
const assetTbody = document.getElementById('assets-tbody');
assetTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'view' && rec) {
    Swal.fire({
      title: 'Asset Details',
      html: `<b>${escapeHtml(rec.asset_name)}</b><br>Code: ${escapeHtml(rec.asset_code)}<br>Category: ${escapeHtml(rec.category || '')}<br>Location: ${escapeHtml(rec.location || '')}<br>Purchase: ₱${parseFloat(rec.purchase_cost || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}`,
      icon: 'info',
      confirmButtonColor: '#E63946'
    });
  } else if (action === 'edit' && canEdit && rec) {
    openEditAssetModal(rec);
  } else if (action === 'delete' && canDelete && rec) {
    deleteAsset(rec.id, rec.asset_name || 'this asset');
  } else if (action === 'dispose' && canEdit && rec) {
    disposeAsset(rec.id, rec.asset_name || 'this asset');
  }
});

// Save handler
const assetForm = document.getElementById('assetForm');
assetForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isAssetEdit').value === '1';
  const poRef = document.getElementById('assetPoReference').value.trim();

  // Require PO validation for new assets (not edits)
  if (!isEdit && !assetPoValidated) {
    Swal.fire({
      title: 'PO Required',
      text: 'Please validate the PO reference before registering the asset. Click the "Validate PO" button to check if the PO exists and is approved.',
      icon: 'warning',
      confirmButtonColor: '#E63946'
    });
    return;
  }

  // Require PO reference for new assets
  if (!isEdit && !poRef) {
    Swal.fire({
      title: 'PO Required',
      text: 'PO reference is required for new assets. Please enter a valid PO number.',
      icon: 'warning',
      confirmButtonColor: '#E63946'
    });
    return;
  }

  const assetDbId = document.getElementById('assetDbId').value.trim();
  const payload = {
    id: assetDbId !== '' ? parseInt(assetDbId, 10) : null,
    asset_code: document.getElementById('assetIdDisplay').value.trim(),
    asset_name: document.getElementById('assetName').value.trim(),
    asset_type: document.getElementById('assetType').value || 'other',
    category: document.getElementById('assetCategory').value.trim(),
    description: document.getElementById('assetDescription').value.trim(),
    purchase_date: document.getElementById('purchaseDate').value,
    purchase_cost: parseFloat(document.getElementById('purchaseCost').value || 0),
    current_value: parseFloat(document.getElementById('currentValue').value || 0),
    location: document.getElementById('assetLocation').value.trim(),
    status: document.getElementById('assetStatus').value,
    po_reference: poRef
  };
  if (!isEdit) {
    delete payload.id;
  }
  try {
    const res = await fetch(`${INCLUDE_BASE}/save_asset.php?_t=${Date.now()}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save asset') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Saved', data.message || 'Asset saved');
    closeAssetModal();
    loadAssets();
  } catch (err) {
    showError && showError('Error', err.message || 'Failed to save asset');
  }
});

async function deleteAsset(assetId, assetName) {
  try {
    const result = await Swal.fire({
      title: 'Are you sure?',
      text: `You are about to delete "${assetName}". This action cannot be undone.`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#E63946',
      cancelButtonColor: '#6B7280',
      confirmButtonText: 'Yes, delete it!'
    });
    
    if (!result.isConfirmed) return;
    
    // Show loading indicator
    Swal.fire({
      title: 'Deleting...',
      text: 'Please wait while we delete the asset',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });
    
    const response = await fetch(`${INCLUDE_BASE}/delete_asset.php`, {
      method: 'POST',
      headers: { 
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      credentials: 'same-origin',
      body: JSON.stringify({ id: assetId })
    });
    
    const data = await response.json();
    
    if (!data.success) {
      let errorMsg = data.message || 'Failed to delete asset';
      if (data.error) errorMsg += `: ${data.error}`;
      if (data.related_records) {
        errorMsg += '\n\nRelated records found:\n' + data.related_records.join('\n');
      }
      throw new Error(errorMsg);
    }
    
    // Close loading indicator
    Swal.close();
    
    // Show success message
    await Swal.fire({
      title: 'Success!',
      text: data.message || 'Asset has been deleted.',
      icon: 'success',
      confirmButtonColor: '#E63946'
    });
    
    // Reload the assets
    loadAssets();
    
  } catch (error) {
    console.error('Delete error:', error);
    Swal.fire({
      title: 'Error!',
      text: error.message || 'An error occurred while deleting the asset.',
      icon: 'error',
      confirmButtonColor: '#E63946'
    });
  }
}

async function disposeAsset(assetId, assetName) {
  try {
    const result = await Swal.fire({
      title: 'Dispose asset? ',
      text: `You are about to mark "${assetName}" as disposed. Confirm disposal?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#E63946',
      cancelButtonColor: '#6B7280',
      confirmButtonText: 'Yes, dispose'
    });
    if (!result.isConfirmed) return;

    const reasonRes = await Swal.fire({
      title: 'Disposal reason',
      input: 'text',
      inputPlaceholder: 'Enter reason for disposal (old, expired, broken)',
      showCancelButton: true
    });
    if (!reasonRes.isConfirmed) return;
    const reason = reasonRes.value || 'Disposed';

    Swal.fire({ title: 'Processing...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

    const res = await fetch(`${INCLUDE_BASE}/dispose_asset.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ id: assetId, reason })
    });
    const data = await res.json();
    Swal.close();
    if (!data.success) throw new Error(data.message || 'Failed to dispose');
    if (typeof showSuccess === 'function') showSuccess('Disposed', data.message || 'Asset marked as disposed');
    loadAssets();
  } catch (e) {
    console.error('Dispose error:', e);
    Swal.fire({ title: 'Error', text: e.message || 'Failed to dispose asset', icon: 'error', confirmButtonColor: '#E63946' });
  }
}

// Close modal interactions
document.getElementById('assetModal').addEventListener('click', function(e) { if (e.target === this) closeAssetModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeAssetModal(); });

// Initial load and auto-refresh
loadAssets();
if (typeof autoRefresh === 'function') {
  autoRefresh(loadAssets, 30000);
}
</script>
