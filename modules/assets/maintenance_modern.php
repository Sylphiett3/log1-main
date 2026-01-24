<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../../login.php");
    exit;
}

$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();
?>

<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Maintenance Management</h2>
  <div class="flex space-x-4">
    <button onclick="loadMaintenance()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddMaintenanceModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Schedule Maintenance
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Maintenance Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Maintenance</p>
        <p id="maintTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-wrench text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Scheduled</p>
        <p id="maintScheduled" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-calendar-check text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">In Progress</p>
        <p id="maintProgress" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-cog text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Overdue</p>
        <p id="maintOverdue" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Maintenance Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="maintenance-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scheduled Date</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Technician</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="maintenance-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="maintenanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="maintenanceModalTitle" class="text-lg font-medium text-gray-900 mb-4">Schedule Maintenance</h3>
      <form id="maintenanceForm">
        <input type="hidden" id="isMaintenanceEdit" value="0" />
        <input type="hidden" id="maintenanceId" value="" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Asset</label>
            <select id="maintenanceAsset" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Asset</option>
              <!-- Assets will be populated by JavaScript -->
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Maintenance Type</label>
            <select id="maintenanceType" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Type</option>
              <option value="preventive">Preventive</option>
              <option value="corrective">Corrective</option>
              <option value="predictive">Predictive</option>
              <option value="emergency">Emergency</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Scheduled Date</label>
            <input type="date" id="scheduledDate" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Actual Date</label>
            <input type="date" id="actualDate" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="maintenanceStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="scheduled">Scheduled</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Technician</label>
            <input type="text" id="technician" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Contract Reference</label>
            <input type="text" id="contractReference" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="Enter contract or service order" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Recommend Approval (SKP)</label>
            <select id="recommendSkp" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="0">No</option>
              <option value="1">Yes - require SKP approval</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Cost (₱)</label>
            <input type="number" step="0.01" id="maintenanceCost" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea id="maintenanceNotes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeMaintenanceModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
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

function notifySuccess(title, message) {
  if (typeof showSuccess === 'function') {
    showSuccess(title, message);
  } else if (typeof Swal !== 'undefined') {
    Swal.fire({ icon: 'success', title, text: message, confirmButtonColor: '#E63946' });
  } else {
    alert(`${title}: ${message}`);
  }
}

function notifyError(title, message) {
  if (typeof showError === 'function') {
    showError(title, message);
  } else if (typeof Swal !== 'undefined') {
    Swal.fire({ icon: 'error', title, text: message, confirmButtonColor: '#E63946' });
  } else {
    alert(`${title}: ${message}`);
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

function statusBadge(status) {
  const map = {
    scheduled: ['blue', 'Scheduled'],
    in_progress: ['yellow', 'In Progress'],
    completed: ['green', 'Completed'],
    cancelled: ['red', 'Cancelled']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

function updateMaintenanceSummary(rows) {
  const total = rows.length;
  const scheduled = rows.filter(r => r.status === 'scheduled').length;
  const progress = rows.filter(r => r.status === 'in_progress').length;
  const completed = rows.filter(r => r.status === 'completed').length;
  const today = new Date().setHours(0, 0, 0, 0);
  const overdue = rows.filter(r => {
    if (!r.scheduled_date) return false;
    const sched = new Date(r.scheduled_date);
    if (Number.isNaN(sched.getTime())) return false;
    return sched.setHours(0, 0, 0, 0) < today && r.status !== 'completed';
  }).length;

  document.getElementById('maintTotal').textContent = total.toLocaleString();
  document.getElementById('maintScheduled').textContent = scheduled.toLocaleString();
  document.getElementById('maintProgress').textContent = progress.toLocaleString();
  document.getElementById('maintOverdue').textContent = overdue.toLocaleString();
}

function renderMaintenanceRows(rows) {
  const tbody = document.getElementById('maintenance-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [color, label] = statusBadge(r.status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.asset_name)} (${escapeHtml(r.asset_code)})</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.maintenance_type)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.scheduled_date || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.technician || r.performed_by || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(r.cost || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${r.id}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+r.id+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+r.id+'" data-name="'+escapeHtml(r.maintenance_type)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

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
  const sel = document.getElementById('maintenanceAsset');
  if (!sel) return;
  sel.innerHTML = '<option value="">Select Asset</option>';
  try {
    const assets = await fetchAssets();
    console.log('Assets loaded:', assets.length, 'assets');
    assets.forEach(a => {
      const opt = document.createElement('option');
      opt.value = a.asset_code;
      opt.textContent = `${a.asset_name} (${a.asset_code})`;
      sel.appendChild(opt);
    });
    sel.value = selected;
  } catch (e) {
    console.error('Error populating asset options:', e);
  }
}

async function loadMaintenance() {
  try {
    const res = await fetch(`${INCLUDE_BASE}/get_maintenance.php?_t=${Date.now()}`, {
      credentials: 'same-origin',
      cache: 'no-cache'
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load maintenance') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    renderMaintenanceRows(rows);
    updateMaintenanceSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('maintenance-table');
  } catch (e) {
    notifyError('Error', e.message || 'Failed to load maintenance');
  }
}

function openAddMaintenanceModal() {
  document.getElementById('maintenanceModalTitle').textContent = 'Schedule Maintenance';
  document.getElementById('isMaintenanceEdit').value = '0';
  document.getElementById('maintenanceForm').reset();
  document.getElementById('maintenanceStatus').value = 'scheduled';

  // Populate asset options first, then show modal
  populateAssetOptions('').then(() => {
    document.getElementById('maintenanceModal').classList.remove('hidden');
  });
}

function openEditMaintenanceModal(rec) {
  document.getElementById('maintenanceModalTitle').textContent = 'Edit Maintenance';
  document.getElementById('isMaintenanceEdit').value = '1';
  document.getElementById('maintenanceForm').reset();
  document.getElementById('maintenanceId').value = rec.id || '';
  const assignValues = () => {
    document.getElementById('maintenanceAsset').value = rec.asset_code || '';
    document.getElementById('maintenanceType').value = rec.maintenance_type || '';
    document.getElementById('scheduledDate').value = rec.scheduled_date || '';
    document.getElementById('actualDate').value = rec.actual_date || rec.completed_date || '';
    document.getElementById('maintenanceStatus').value = rec.status || 'scheduled';
    document.getElementById('technician').value = rec.technician || rec.performed_by || '';
    document.getElementById('maintenanceCost').value = rec.cost || 0;
    document.getElementById('maintenanceNotes').value = rec.notes || rec.description || '';
    document.getElementById('maintenanceModal').classList.remove('hidden');
  };

  // Populate asset options and then set selected value
  populateAssetOptions(rec.asset_code || '').then(assignValues);
}

function closeMaintenanceModal() {
  document.getElementById('maintenanceModal').classList.add('hidden');
}

// Delegate actions
const maintTbody = document.getElementById('maintenance-tbody');
maintTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'view' && rec) {
    Swal.fire({
      title: 'Maintenance Details',
      html: `<b>Asset: ${escapeHtml(rec.asset_name)}</b><br>Type: ${escapeHtml(rec.maintenance_type)}<br>Scheduled: ${escapeHtml(rec.scheduled_date)}<br>Technician: ${escapeHtml(rec.technician || rec.performed_by || '')}<br>Cost: ₱${parseFloat(rec.cost || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}`,
      icon: 'info',
      confirmButtonColor: '#E63946'
    });
  } else if (action === 'edit' && canEdit && rec) {
    openEditMaintenanceModal(rec);
  } else if (action === 'delete' && canDelete && rec) {
    deleteMaintenance(rec.id, rec.maintenance_type);
  }
});

// Save handler
const maintenanceForm = document.getElementById('maintenanceForm');
maintenanceForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!canEdit) return;

    const isEdit = document.getElementById('isMaintenanceEdit').value === '1';
    const assetSelect = document.getElementById('maintenanceAsset');
    const selectedOption = assetSelect.options[assetSelect.selectedIndex];
    const assetValue = assetSelect.value.trim();
    console.log('Form submission - Asset value:', assetValue);
    console.log('Form submission - Asset text:', selectedOption?.text);

    const payload = {
      asset_id_ref: assetValue,
      maintenance_type: document.getElementById('maintenanceType').value.trim(),
      scheduled_date: document.getElementById('scheduledDate').value,
      actual_date: document.getElementById('actualDate').value,
      status: document.getElementById('maintenanceStatus').value,
      technician: document.getElementById('technician').value.trim(),
      cost: parseFloat(document.getElementById('maintenanceCost').value || 0),
      notes: document.getElementById('maintenanceNotes').value.trim(),
      contract_reference: document.getElementById('contractReference') ? document.getElementById('contractReference').value.trim() : '',
      recommend_skp: document.getElementById('recommendSkp') ? (document.getElementById('recommendSkp').value === '1' ? 1 : 0) : 0,
      is_edit: 0
    };

    if (isEdit) {
        payload.id = document.getElementById('maintenanceId').value;
        payload.is_edit = 1;
    }
    // Validate required fields
    if (!payload.asset_id_ref || !payload.maintenance_type) {
        notifyError('Error', 'Please select an asset and enter maintenance type');
        return;
    }

    // Additional validation: check if asset exists in our loaded assets
    if (!selectedOption || selectedOption.value === '') {
        notifyError('Error', 'Please select a valid asset from the dropdown');
        return;
    }

    console.log('Sending payload:', payload);

    try {
        const res = await fetch(`${INCLUDE_BASE}/save_maintenance.php?_t=${Date.now()}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        console.log('Response:', data);

        if (!data.success) {
            const msg = (data.message || 'Failed to save maintenance') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        notifySuccess('Saved', data.message || 'Maintenance saved');
        closeMaintenanceModal();
        loadMaintenance();
    } catch (err) {
        console.error('Save error:', err);
        notifyError('Error', err.message || 'Failed to save maintenance');
    }
});

async function deleteMaintenance(id, maintenanceType) {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete "${maintenanceType}". This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#E63946',
    cancelButtonColor: '#6B7280',
    confirmButtonText: 'Yes, delete it!'
  });
  if (!result.isConfirmed) return;
  try {
    const res = await fetch(`${INCLUDE_BASE}/delete_maintenance.php?_t=${Date.now()}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ id: id })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete maintenance') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    notifySuccess('Deleted', data.message || 'Maintenance record deleted');
    loadMaintenance();
  } catch (e) {
    notifyError('Error', e.message || 'Failed to delete maintenance');
  }
}

// Close modal interactions
document.getElementById('maintenanceModal').addEventListener('click', function(e) { if (e.target === this) closeMaintenanceModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeMaintenanceModal(); });

// Initial load and auto-refresh
loadMaintenance();
if (typeof autoRefresh === 'function') {
  autoRefresh(loadMaintenance, 30000);
}
</script>
