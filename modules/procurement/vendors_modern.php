<?php
// Expects $canEdit and $canDelete from parent controller (procurement_sourcing.php)
?>
<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Vendor Management</h2>
  <div class="flex space-x-4">
    <button onclick="loadVendors()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddVendorModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add New Vendor
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Vendors</p>
        <p id="vTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-building text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Active</p>
        <p id="vActive" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-check-circle text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Pending</p>
        <p id="vPending" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-clock text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Inactive</p>
        <p id="vInactive" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-ban text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Vendors Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="vendors-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor Code</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact Person</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="vendors-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="vendorModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="vendorModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Vendor</h3>
      <form id="vendorForm">
        <input type="hidden" id="isVendorEdit" value="0" />
        <input type="hidden" id="vendorFormCode" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Vendor Code (Auto-generated)</label>
            <input type="text" id="vendorCodeDisplay" readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 text-gray-700 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Company Name</label>
            <input type="text" id="companyName" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Contact Person</label>
            <input type="text" id="contactPerson" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="tel" id="phone" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Address</label>
            <textarea id="address" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="pending">Pending</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeVendorModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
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

function statusPill(status) {
  const color = status === 'active' ? 'green' : (status === 'pending' ? 'yellow' : 'red');
  const label = (status || '').charAt(0).toUpperCase() + (status || '').slice(1);
  return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>`;
}

function updateVendorSummary(rows) {
  const total = rows.length;
  const active = rows.filter(r => r.status === 'active').length;
  const pending = rows.filter(r => r.status === 'pending').length;
  const inactive = rows.filter(r => r.status === 'inactive').length;
  document.getElementById('vTotal').textContent = total.toLocaleString();
  document.getElementById('vActive').textContent = active.toLocaleString();
  document.getElementById('vPending').textContent = pending.toLocaleString();
  document.getElementById('vInactive').textContent = inactive.toLocaleString();
}

function renderVendorsRows(rows) {
  const tbody = document.getElementById('vendors-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.vendor_code)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.company_name)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.contact_person)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.email)}</td>
      <td class="px-6 py-4 whitespace-nowrap">${statusPill(r.status)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${escapeHtml(r.vendor_code)}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+escapeHtml(r.vendor_code)+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+escapeHtml(r.vendor_code)+'" data-name="'+escapeHtml(r.company_name)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function loadVendors() {
  try {
    const res = await fetch('../includes/get_vendors.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load vendors') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    renderVendorsRows(rows);
    updateVendorSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('vendors-table');
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to load vendors');
  }
}

function openAddVendorModal() {
  document.getElementById('vendorModalTitle').textContent = 'Add Vendor';
  document.getElementById('isVendorEdit').value = '0';
  const code = 'VEND-' + Date.now();
  document.getElementById('vendorFormCode').value = code;
  const codeDisp = document.getElementById('vendorCodeDisplay');
  if (codeDisp) codeDisp.value = code;
  document.getElementById('companyName').value = '';
  document.getElementById('contactPerson').value = '';
  document.getElementById('email').value = '';
  document.getElementById('phone').value = '';
  document.getElementById('address').value = '';
  document.getElementById('status').value = 'pending';
  document.getElementById('vendorModal').classList.remove('hidden');
}

function openEditVendorModal(rec) {
  document.getElementById('vendorModalTitle').textContent = 'Edit Vendor';
  document.getElementById('isVendorEdit').value = '1';
  const code = rec.vendor_code || '';
  document.getElementById('vendorFormCode').value = code;
  const codeDisp = document.getElementById('vendorCodeDisplay');
  if (codeDisp) codeDisp.value = code;
  document.getElementById('companyName').value = rec.company_name || '';
  document.getElementById('contactPerson').value = rec.contact_person || '';
  document.getElementById('email').value = rec.email || '';
  document.getElementById('phone').value = rec.phone || '';
  document.getElementById('address').value = rec.address || '';
  document.getElementById('status').value = rec.status || 'pending';
  document.getElementById('vendorModal').classList.remove('hidden');
}

function closeVendorModal() {
  document.getElementById('vendorModal').classList.add('hidden');
}

// Delegate actions
const vTbody = document.getElementById('vendors-tbody');
vTbody.addEventListener('click', async function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'view' && rec) {
    Swal.fire({ title: 'Vendor', html: `<b>${escapeHtml(rec.company_name)}</b> (${escapeHtml(rec.vendor_code)})`, icon: 'info', confirmButtonColor: '#E63946' });
  } else if (action === 'edit' && canEdit && rec) {
    openEditVendorModal(rec);
  } else if (action === 'delete' && canDelete && rec) {
    await deleteVendor(rec.vendor_code, rec.company_name);
  }
});

// Save handler
const vendorForm = document.getElementById('vendorForm');
vendorForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isVendorEdit').value === '1';
  const payload = {
    vendor_code: document.getElementById('vendorFormCode').value.trim(),
    company_name: document.getElementById('companyName').value.trim(),
    contact_person: document.getElementById('contactPerson').value.trim(),
    email: document.getElementById('email').value.trim(),
    phone: document.getElementById('phone').value.trim(),
    address: document.getElementById('address').value.trim(),
    status: document.getElementById('status').value
  };
  if (isEdit) payload.is_edit = 1;
  try {
    const res = await fetch('../includes/save_vendor.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save vendor') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Saved', data.message || 'Vendor saved');
    closeVendorModal();
    loadVendors();
  } catch (err) {
    showError && showError('Error', err.message || 'Failed to save vendor');
  }
});

async function deleteVendor(vendorCode, companyName) {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete "${companyName}" (${vendorCode}). This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#E63946',
    cancelButtonColor: '#6B7280',
    confirmButtonText: 'Yes, delete it!'
  });
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_vendor.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ vendor_code: vendorCode })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete vendor') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Deleted', data.message || 'Vendor deleted');
    loadVendors();
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to delete vendor');
  }
}

// Close modal interactions
const vendorModalEl = document.getElementById('vendorModal');
if (vendorModalEl) vendorModalEl.addEventListener('click', function(e) { if (e.target === this) closeVendorModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeVendorModal(); });

// Initial load + auto-refresh
loadVendors();
if (typeof autoRefresh === 'function') {
  autoRefresh(loadVendors, 30000);
}
</script>
