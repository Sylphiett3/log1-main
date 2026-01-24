<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Route Management</h2>
  <div class="flex space-x-4">
    <button onclick="loadRoutes()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddRouteModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Route
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Route Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Active Routes</p>
        <p id="routeTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-route text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Optimized</p>
        <p id="routeOptimized" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-check-circle text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Needs Review</p>
        <p id="routeReview" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-exclamation-triangle text-yellow-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Routes Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="routes-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Route Code</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Origin → Destination</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Distance (km)</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg. Time</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="routes-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="routeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="routeModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Route</h3>
      <form id="routeForm">
        <input type="hidden" id="isRouteEdit" value="0" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Route Code (Auto-generated)</label>
            <input type="text" id="routeCodeDisplay" readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 text-gray-700 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Origin</label>
            <input type="text" id="routeOrigin" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Destination</label>
            <input type="text" id="routeDestination" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Distance (km)</label>
            <input type="number" id="routeDistance" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Average Time</label>
            <input type="text" id="routeAvgTime" required placeholder="e.g., 8-10 hours" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="routeStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="maintenance">Maintenance</option>
            </select>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeRouteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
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

function statusBadge(status) {
  const map = {
    active: ['green', 'Active'],
    inactive: ['red', 'Inactive'],
    maintenance: ['yellow', 'Maintenance']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

function updateRouteSummary(rows) {
  const total = rows.length;
  const active = rows.filter(r => r.status === 'active').length;
  const maintenance = rows.filter(r => r.status === 'maintenance').length;
  const inactive = rows.filter(r => r.status === 'inactive').length;
  document.getElementById('routeTotal').textContent = total.toLocaleString();
  document.getElementById('routeOptimized').textContent = active.toLocaleString();
  document.getElementById('routeReview').textContent = maintenance.toLocaleString();
}

function renderRoutesRows(rows) {
  const tbody = document.getElementById('routes-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [color, label] = statusBadge(r.status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.route_code)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.origin)} → ${escapeHtml(r.destination)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(String(r.distance_km || 0))} km</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.avg_time || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${escapeHtml(r.route_code)}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+escapeHtml(r.route_code)+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+escapeHtml(r.route_code)+'" data-name="'+escapeHtml(r.origin + ' → ' + r.destination)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function loadRoutes() {
  try {
    const res = await fetch('../includes/get_routes.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load routes') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    renderRoutesRows(rows);
    updateRouteSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('routes-table');
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to load routes');
  }
}

function openAddRouteModal() {
  document.getElementById('routeModalTitle').textContent = 'Add Route';
  document.getElementById('isRouteEdit').value = '0';
  const code = 'RTE-' + Date.now();
  document.getElementById('routeCodeDisplay').value = code;
  document.getElementById('routeForm').reset();
  document.getElementById('routeStatus').value = 'active';
  document.getElementById('routeModal').classList.remove('hidden');
}

function openEditRouteModal(rec) {
  document.getElementById('routeModalTitle').textContent = 'Edit Route';
  document.getElementById('isRouteEdit').value = '1';
  document.getElementById('routeCodeDisplay').value = rec.route_code || '';
  document.getElementById('routeOrigin').value = rec.origin || '';
  document.getElementById('routeDestination').value = rec.destination || '';
  document.getElementById('routeDistance').value = rec.distance_km || 0;
  document.getElementById('routeAvgTime').value = rec.avg_time || '';
  document.getElementById('routeStatus').value = rec.status || 'active';
  document.getElementById('routeModal').classList.remove('hidden');
}

function closeRouteModal() {
  document.getElementById('routeModal').classList.add('hidden');
}

// Delegate actions
const routeTbody = document.getElementById('routes-tbody');
routeTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'view' && rec) {
    Swal.fire({ title: 'Route Details', html: `<b>${escapeHtml(rec.origin)} → ${escapeHtml(rec.destination)}</b><br>Code: ${escapeHtml(rec.route_code)}<br>Distance: ${escapeHtml(String(rec.distance_km || 0))} km<br>Time: ${escapeHtml(rec.avg_time || '')}`, icon: 'info', confirmButtonColor: '#E63946' });
  } else if (action === 'edit' && canEdit && rec) {
    openEditRouteModal(rec);
  } else if (action === 'delete' && canDelete && rec) {
    deleteRoute(rec.route_code, rec.origin + ' → ' + rec.destination);
  }
});

// Save handler
const routeForm = document.getElementById('routeForm');
routeForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isRouteEdit').value === '1';
  const payload = {
    route_code: document.getElementById('routeCodeDisplay').value.trim(),
    origin: document.getElementById('routeOrigin').value.trim(),
    destination: document.getElementById('routeDestination').value.trim(),
    distance_km: parseInt(document.getElementById('routeDistance').value || 0, 10),
    avg_time: document.getElementById('routeAvgTime').value.trim(),
    status: document.getElementById('routeStatus').value
  };
  if (isEdit) payload.is_edit = 1;
  try {
    const res = await fetch('../includes/save_route.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save route') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Saved', data.message || 'Route saved');
    closeRouteModal();
    loadRoutes();
  } catch (err) {
    showError && showError('Error', err.message || 'Failed to save route');
  }
});

async function deleteRoute(routeCode, routeName) {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete "${routeName}" (${routeCode}). This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#E63946',
    cancelButtonColor: '#6B7280',
    confirmButtonText: 'Yes, delete it!'
  });
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_route.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ route_code: routeCode })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete route') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Deleted', data.message || 'Route deleted');
    loadRoutes();
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to delete route');
  }
}

// Close modal interactions
document.getElementById('routeModal').addEventListener('click', function(e) { if (e.target === this) closeRouteModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeRouteModal(); });

// Initial load and auto-refresh
loadRoutes();
if (typeof autoRefresh === 'function') {
  autoRefresh(loadRoutes, 30000);
}
</script>
