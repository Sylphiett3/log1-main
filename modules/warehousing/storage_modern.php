<?php
// Expects $canEdit and $canDelete from parent controller (smart_warehousing.php)
?>
<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Storage Zones Management</h2>
  <div class="flex space-x-3">
    <button onclick="loadStorage()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddStorageModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Zone
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Zones</p>
        <p id="sumZones" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-layer-group text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Total Capacity</p>
        <p id="sumCapacity" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-warehouse text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Current Usage</p>
        <p id="sumUsage" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-boxes text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-purple-600">Utilization</p>
        <p id="utilizationPct" class="text-2xl font-bold text-purple-900">—</p>
      </div>
      <i class="fas fa-percentage text-purple-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Storage Zones Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="storage-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zone</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Used</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilization</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Temp Ctrl</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="storage-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="storageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-16 mx-auto p-5 border w-full max-w-xl shadow-lg rounded-md bg-white">
    <div class="mt-1">
      <h3 id="storageModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Storage Zone</h3>
      <form id="storageForm">
        <input type="hidden" id="zoneId" name="id" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Zone (Name & Type)</label>
            <div class="mt-1 grid grid-cols-1 sm:grid-cols-2 gap-2">
              <input type="text" id="zoneName" name="zone_name" placeholder="Name" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
              <input type="text" id="zoneType" name="zone_type" placeholder="Type" required class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Capacity</label>
            <input type="number" id="capacity" name="capacity" min="0" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Current Usage</label>
            <input type="number" id="currentUsage" name="current_usage" min="0" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="flex items-center gap-2 mt-2">
            <input type="checkbox" id="temperatureControl" name="temperature_control" class="h-4 w-4 text-red-500 border-gray-300 rounded" />
            <label for="temperatureControl" class="text-sm font-medium text-gray-700">Temperature Controlled</label>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="active">Active</option>
              <option value="maintenance">Maintenance</option>
              <option value="full">Full</option>
            </select>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeStorageModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
          <?php if ($canEdit): ?>
          <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Save</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/\"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function utilizationColor(pct) {
  if (pct >= 90) return 'red';
  if (pct >= 70) return 'yellow';
  return 'green';
}

function renderStorageRows(zones) {
  const tbody = document.getElementById('storage-tbody');
  tbody.innerHTML = '';
  zones.forEach(z => {
    const capacity = parseInt(z.capacity || 0, 10);
    const used = parseInt(z.current_usage || 0, 10);
    const pct = capacity > 0 ? Math.round((used / capacity) * 100) : 0;
    const uColor = utilizationColor(pct);
    const tempCtrl = z.temperature_control == 1 || z.temperature_control === true;
    const statusMap = { active: ['green','Active'], maintenance: ['yellow','Maintenance'], full: ['red','Full'] };
    const statusBadge = statusMap[z.status] || ['gray', escapeHtml(z.status || 'Unknown')];

    const row = document.createElement('tr');
    row.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(z.zone_name)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(z.zone_type)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${capacity.toLocaleString()}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${used.toLocaleString()}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center gap-2">
          <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${uColor}-100 text-${uColor}-800">${pct}%</span>
          <div class="w-24 bg-gray-200 rounded-full h-2">
            <div class="bg-${uColor}-500 h-2 rounded-full" style="width:${pct}%"></div>
          </div>
        </div>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm">${tempCtrl ? '<span class="text-green-600"><i class="fas fa-thermometer-half mr-1"></i>Yes</span>' : '<span class="text-gray-500">No</span>'}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${statusBadge[0]}-100 text-${statusBadge[0]}-800">${statusBadge[1]}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-800 mr-3" data-action="edit" data-id="'+z.id+'">\n          <i class="fas fa-edit"></i> Edit\n        </button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-800" data-action="delete" data-id="'+z.id+'" data-name="'+escapeHtml(z.zone_name)+'">\n          <i class="fas fa-trash"></i> Delete\n        </button>' : ''}
      </td>`;
    row.dataset.zone = JSON.stringify(z);
    tbody.appendChild(row);
  });
}

function updateSummary(zones) {
  const totalZones = zones.length;
  const totalCapacity = zones.reduce((a, z) => a + (parseInt(z.capacity || 0, 10)), 0);
  const totalUsage = zones.reduce((a, z) => a + (parseInt(z.current_usage || 0, 10)), 0);
  const pct = totalCapacity > 0 ? Math.round((totalUsage / totalCapacity) * 100) : 0;
  document.getElementById('sumZones').textContent = totalZones.toLocaleString();
  document.getElementById('sumCapacity').textContent = totalCapacity.toLocaleString();
  document.getElementById('sumUsage').textContent = totalUsage.toLocaleString();
  document.getElementById('utilizationPct').textContent = pct + '%';
}

async function loadStorage() {
  try {
    const res = await fetch('../includes/get_storage.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    renderStorageRows(data.data || []);
    updateSummary(data.data || []);
    initializeDataTable('storage-table');
  } catch (e) {
    showError('Error', e.message || 'Failed to load storage zones');
  }
}

function openAddStorageModal() {
  document.getElementById('storageModalTitle').textContent = 'Add Storage Zone';
  document.getElementById('zoneId').value = '';
  document.getElementById('zoneName').value = '';
  document.getElementById('zoneType').value = '';
  document.getElementById('capacity').value = '';
  document.getElementById('currentUsage').value = '';
  document.getElementById('temperatureControl').checked = false;
  document.getElementById('status').value = 'active';
  document.getElementById('storageModal').classList.remove('hidden');
}

function openEditStorageModal(zone) {
  document.getElementById('storageModalTitle').textContent = 'Edit Storage Zone';
  document.getElementById('zoneId').value = zone.id || '';
  document.getElementById('zoneName').value = zone.zone_name || '';
  document.getElementById('zoneType').value = zone.zone_type || '';
  document.getElementById('capacity').value = zone.capacity || 0;
  document.getElementById('currentUsage').value = zone.current_usage || 0;
  document.getElementById('temperatureControl').checked = (zone.temperature_control == 1 || zone.temperature_control === true);
  document.getElementById('status').value = zone.status || 'active';
  document.getElementById('storageModal').classList.remove('hidden');
}

function closeStorageModal() {
  document.getElementById('storageModal').classList.add('hidden');
}

// Delegate edit/delete buttons
const storageTbody = document.getElementById('storage-tbody');
storageTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const zone = row && row.dataset.zone ? JSON.parse(row.dataset.zone) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'edit' && zone && canEdit) {
    openEditStorageModal(zone);
  } else if (action === 'delete' && canDelete) {
    const id = btn.getAttribute('data-id');
    const name = btn.getAttribute('data-name');
    deleteStorage(id, name);
  }
});

// Save handler
const storageForm = document.getElementById('storageForm');
storageForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const payload = {
    id: document.getElementById('zoneId').value || undefined,
    zone_name: document.getElementById('zoneName').value.trim(),
    zone_type: document.getElementById('zoneType').value.trim(),
    capacity: parseInt(document.getElementById('capacity').value || 0, 10),
    current_usage: parseInt(document.getElementById('currentUsage').value || 0, 10),
    temperature_control: document.getElementById('temperatureControl').checked ? 1 : 0,
    status: document.getElementById('status').value
  };
  try {
    const res = await fetch('../includes/save_storage.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Saved', data.message || 'Storage zone saved');
    closeStorageModal();
    loadStorage();
  } catch (e) {
    showError('Error', e.message || 'Failed to save storage zone');
  }
});

async function deleteStorage(id, name) {
  const result = await showConfirmation('Delete Zone', `Delete "${name}"? This cannot be undone.`, 'Delete', 'Cancel');
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_storage.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ id })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Deleted', data.message || 'Storage zone deleted');
    loadStorage();
  } catch (e) {
    showError('Error', e.message || 'Failed to delete storage zone');
  }
}

// Close modal with ESC and outside click
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeStorageModal(); });
const storageModalEl = document.getElementById('storageModal');
if (storageModalEl) storageModalEl.addEventListener('click', function(e) { if (e.target === this) closeStorageModal(); });

// Initial load
loadStorage();
</script>
