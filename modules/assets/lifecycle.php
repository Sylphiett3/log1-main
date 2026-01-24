<?php
$canEdit = isset($canEdit) ? $canEdit : true;
$canDelete = isset($canDelete) ? $canDelete : true;
?>

<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Asset Lifecycle</h2>
  <div class="flex space-x-4">
    <button onclick="loadLifecycleEvents()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openLifecycleModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Event
    </button>
    <?php endif; ?>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Events</p>
        <p id="lifecycleTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-tasks text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Planned</p>
        <p id="lifecyclePlanned" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-calendar text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">In Progress</p>
        <p id="lifecycleProgress" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-spinner text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Completed</p>
        <p id="lifecycleCompleted" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-check-circle text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="lifecycle-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stage</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event Date</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Years in Service</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="lifecycle-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<div id="lifecycleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="lifecycleModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Lifecycle Event</h3>
      <form id="lifecycleForm">
        <input type="hidden" id="isLifecycleEdit" value="0" />
        <input type="hidden" id="lifecycleId" value="" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Asset</label>
            <select id="lifecycleAsset" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Asset</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Stage</label>
            <select id="lifecycleStage" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="procurement">Procurement</option>
              <option value="commissioning">Commissioning</option>
              <option value="operation">Operation</option>
              <option value="maintenance">Maintenance</option>
              <option value="retirement">Retirement</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="lifecycleStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="planned">Planned</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Event Date</label>
            <input type="date" id="lifecycleDate" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Cost (₱)</label>
            <input type="number" step="0.01" id="lifecycleCost" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea id="lifecycleNotes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeLifecycleModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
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

function badgeForStage(stage) {
  const map = {
    procurement: ['blue', 'Procurement'],
    commissioning: ['indigo', 'Commissioning'],
    operation: ['green', 'Operation'],
    maintenance: ['yellow', 'Maintenance'],
    retirement: ['red', 'Retirement']
  };
  return map[stage] || ['gray', stage || 'Unknown'];
}

function badgeForStatus(status) {
  const map = {
    planned: ['yellow', 'Planned'],
    in_progress: ['blue', 'In Progress'],
    completed: ['green', 'Completed'],
    cancelled: ['red', 'Cancelled']
  };
  return map[status] || ['gray', status || 'Unknown'];
}

function safeText(value) {
  return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function formatPeso(amount) {
  const value = parseFloat(amount || 0);
  return `₱${value.toLocaleString('en-PH', { minimumFractionDigits: 2 })}`;
}

function updateLifecycleSummary(rows) {
  const total = rows.length;
  const planned = rows.filter(r => r.status === 'planned').length;
  const progress = rows.filter(r => r.status === 'in_progress').length;
  const completed = rows.filter(r => r.status === 'completed').length;
  document.getElementById('lifecycleTotal').textContent = total.toLocaleString();
  document.getElementById('lifecyclePlanned').textContent = planned.toLocaleString();
  document.getElementById('lifecycleProgress').textContent = progress.toLocaleString();
  document.getElementById('lifecycleCompleted').textContent = completed.toLocaleString();
}

function renderLifecycleRows(rows) {
  const tbody = document.getElementById('lifecycle-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [stageColor, stageLabel] = badgeForStage(r.stage);
    const [statusColor, statusLabel] = badgeForStatus(r.status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${safeText(r.asset_name)} (${safeText(r.asset_code)})</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${stageColor}-100 text-${stageColor}-800">${stageLabel}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${statusColor}-100 text-${statusColor}-800">${statusLabel}</span>
      </td>
  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${safeText(r.event_date || '')}</td>
  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${(r.years_in_service !== undefined && r.years_in_service !== null) ? parseFloat(r.years_in_service).toFixed(2) + ' yrs' : '-'}</td>
  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatPeso(r.cost)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${safeText(r.notes || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${r.id}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+r.id+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+r.id+'" data-name="'+safeText(r.asset_name)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

let lifecycleAssetsCache = null;

async function fetchLifecycleAssets() {
  if (lifecycleAssetsCache) return lifecycleAssetsCache;
  try {
    const res = await fetch(`${INCLUDE_BASE}/get_assets.php?_t=${Date.now()}`, { credentials: 'same-origin', cache: 'no-cache' });
    const data = await res.json();
    if (data && data.success) {
      lifecycleAssetsCache = data.data || [];
      return lifecycleAssetsCache;
    }
  } catch (err) {
    console.error('Error fetching assets:', err);
  }
  return [];
}

async function populateLifecycleAssets(selected = '') {
  const select = document.getElementById('lifecycleAsset');
  if (!select) return;
  select.innerHTML = '<option value="">Select Asset</option>';
  try {
    const assets = await fetchLifecycleAssets();
    assets.forEach(a => {
      const option = document.createElement('option');
      option.value = a.asset_code;
      option.textContent = `${a.asset_name} (${a.asset_code})`;
      select.appendChild(option);
    });
    if (selected) select.value = selected;
  } catch (err) {
    console.error('Error populating lifecycle assets:', err);
  }
}

async function loadLifecycleEvents() {
  try {
    const res = await fetch(`${INCLUDE_BASE}/get_lifecycle.php?_t=${Date.now()}`, { credentials: 'same-origin', cache: 'no-cache' });
    const data = await res.json();
    if (!data.success) {
      const message = data.message || 'Failed to load lifecycle events';
      throw new Error(data.error ? `${message}: ${data.error}` : message);
    }
    const rows = data.data || [];
    renderLifecycleRows(rows);
    updateLifecycleSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('lifecycle-table');
  } catch (err) {
    if (typeof showError === 'function') {
      showError('Error', err.message || 'Failed to load lifecycle events');
    } else {
      alert(err.message || 'Failed to load lifecycle events');
    }
  }
}

function openLifecycleModal(record = null) {
  document.getElementById('lifecycleModalTitle').textContent = record ? 'Edit Lifecycle Event' : 'Add Lifecycle Event';
  document.getElementById('isLifecycleEdit').value = record ? '1' : '0';
  document.getElementById('lifecycleId').value = record ? record.id || '' : '';
  document.getElementById('lifecycleForm').reset();
  const afterPopulate = () => {
    document.getElementById('lifecycleAsset').value = record ? record.asset_code || '' : '';
    document.getElementById('lifecycleStage').value = record ? record.stage || 'operation' : 'operation';
    document.getElementById('lifecycleStatus').value = record ? record.status || 'planned' : 'planned';
    document.getElementById('lifecycleDate').value = record ? record.event_date || '' : '';
    document.getElementById('lifecycleCost').value = record ? record.cost || 0 : 0;
    document.getElementById('lifecycleNotes').value = record ? record.notes || '' : '';
    document.getElementById('lifecycleModal').classList.remove('hidden');
  };
  populateLifecycleAssets(record ? record.asset_code || '' : '').then(afterPopulate);
}

function closeLifecycleModal() {
  document.getElementById('lifecycleModal').classList.add('hidden');
}

const lifecycleTbody = document.getElementById('lifecycle-tbody');

lifecycleTbody.addEventListener('click', function(event) {
  const button = event.target.closest('button[data-action]');
  if (!button) return;
  const row = button.closest('tr');
  const record = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = button.getAttribute('data-action');
  if (action === 'view' && record) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: safeText(record.asset_name),
        html: `<b>Stage:</b> ${safeText(record.stage)}<br><b>Status:</b> ${safeText(record.status)}<br><b>Date:</b> ${safeText(record.event_date || 'N/A')}<br><b>Cost:</b> ${formatPeso(record.cost)}<br><b>Notes:</b> ${safeText(record.notes || 'None')}`,
        icon: 'info',
        confirmButtonColor: '#E63946'
      });
    } else {
      alert(`${record.asset_name}\nStage: ${record.stage}\nStatus: ${record.status}`);
    }
  } else if (action === 'edit' && canEdit && record) {
    openLifecycleModal(record);
  } else if (action === 'delete' && canDelete && record) {
    deleteLifecycleEvent(record.id, record.asset_name || 'this event');
  }
});

const lifecycleForm = document.getElementById('lifecycleForm');

lifecycleForm.addEventListener('submit', async function(event) {
  event.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isLifecycleEdit').value === '1';
  const payload = {
    id: document.getElementById('lifecycleId').value || null,
    asset_id_ref: document.getElementById('lifecycleAsset').value,
    stage: document.getElementById('lifecycleStage').value,
    status: document.getElementById('lifecycleStatus').value,
    event_date: document.getElementById('lifecycleDate').value,
    cost: parseFloat(document.getElementById('lifecycleCost').value || 0),
    notes: document.getElementById('lifecycleNotes').value.trim(),
    is_edit: isEdit
  };
  if (!payload.asset_id_ref) {
    if (typeof showError === 'function') showError('Validation', 'Asset is required');
    return;
  }
  try {
    const res = await fetch(`${INCLUDE_BASE}/save_lifecycle.php?_t=${Date.now()}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const message = data.message || 'Failed to save lifecycle event';
      throw new Error(data.error ? `${message}: ${data.error}` : message);
    }
    if (typeof showSuccess === 'function') {
      showSuccess('Saved', data.message || 'Lifecycle event saved');
    }
    closeLifecycleModal();
    loadLifecycleEvents();
  } catch (err) {
    if (typeof showError === 'function') {
      showError('Error', err.message || 'Failed to save lifecycle event');
    } else {
      alert(err.message || 'Failed to save lifecycle event');
    }
  }
});

async function deleteLifecycleEvent(id, name) {
  try {
    if (typeof Swal !== 'undefined') {
      const result = await Swal.fire({
        title: 'Delete lifecycle event?',
        text: `You are about to delete "${name}". This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Delete'
      });
      if (!result.isConfirmed) return;
    } else if (!confirm(`Delete ${name}?`)) {
      return;
    }
    const res = await fetch(`${INCLUDE_BASE}/delete_lifecycle.php`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      credentials: 'same-origin',
      body: JSON.stringify({ id })
    });
    const data = await res.json();
    if (!data.success) {
      const message = data.message || 'Failed to delete lifecycle event';
      throw new Error(data.error ? `${message}: ${data.error}` : message);
    }
    if (typeof showSuccess === 'function') {
      showSuccess('Deleted', data.message || 'Lifecycle event deleted');
    }
    loadLifecycleEvents();
  } catch (err) {
    if (typeof showError === 'function') {
      showError('Error', err.message || 'Failed to delete lifecycle event');
    } else {
      alert(err.message || 'Failed to delete lifecycle event');
    }
  }
}

document.getElementById('lifecycleModal').addEventListener('click', function(event) {
  if (event.target === this) closeLifecycleModal();
});

document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') closeLifecycleModal();
});

loadLifecycleEvents();
</script>
