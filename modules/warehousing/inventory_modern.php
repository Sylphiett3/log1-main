<?php
// Expects $canEdit and $canDelete from parent controller (smart_warehousing.php)
?>
<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Inventory Management</h2>
  <div class="flex space-x-3">
    <button onclick="toggleArchivedView()" id="archiveToggleBtn" class="bg-gray-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors">
      <i class="fas fa-archive mr-2"></i>Show Archived
    </button>
    <button onclick="loadInventory()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddInventoryModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Item
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Total Items</p>
        <p id="invTotal" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-boxes text-red-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Low Stock</p>
        <p id="invLow" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-exclamation-triangle text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">In Stock</p>
        <p id="invIn" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-check-circle text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-purple-600">Out of Stock</p>
        <p id="invOut" class="text-2xl font-bold text-purple-900">—</p>
      </div>
      <i class="fas fa-times-circle text-purple-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Inventory Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="inventory-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item ID</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="inventory-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="inventoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-16 mx-auto p-5 border w-full max-w-xl shadow-lg rounded-md bg-white">
    <div class="mt-1">
      <h3 id="inventoryModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Inventory Item</h3>
      <form id="inventoryForm">
        <input type="hidden" id="isInvEdit" value="0" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Item ID (Auto-generated)</label>
            <input type="text" id="invItemId" required readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 text-gray-700 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Product Name</label>
            <input type="text" id="invProductName" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Category</label>
            <select id="invCategory" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Category</option>
              <option value="Electronics">Electronics</option>
              <option value="Furniture">Furniture</option>
              <option value="Supplies">Supplies</option>
              <option value="Equipment">Equipment</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Quantity</label>
            <input type="number" id="invQuantity" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Unit Price (₱)</label>
            <input type="number" step="0.01" id="invUnitPrice" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">
              PO Reference
              <span class="text-xs text-gray-500">(Required for new items)</span>
            </label>
            <input type="text" id="invPoReference" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="Enter PO number" />
            <div class="mt-1">
              <button type="button" onclick="validatePoReference()" class="text-xs text-blue-600 hover:text-blue-800 underline">Validate PO</button>
              <span id="poValidationStatus" class="text-xs ml-2"></span>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Location</label>
            <select id="invLocation" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Location</option>
            </select>
          </div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
          <button type="button" onclick="closeInventoryModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
          <?php if ($canEdit): ?>
          <button type="submit" id="saveInventoryBtn" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors cursor-pointer">
            <i class="fas fa-save mr-2"></i>Save
          </button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;

// Shared inventory state (kept in window to prevent duplicate let declarations)
window.inventoryState = window.inventoryState || { showArchived: false, poValidated: false };
const inventoryState = window.inventoryState;

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/\"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function statusColor(status) {
  switch (status) {
    case 'out_of_stock': return 'red';
    case 'low_stock': return 'yellow';
    default: return 'green';
  }
}

function updateInvSummary(rows) {
  const total = rows.length;
  const archived = rows.filter(r => r.archived).length;
  const low = rows.filter(r => r.status === 'low_stock').length;
  const out = rows.filter(r => r.status === 'out_of_stock').length;
  const inS = rows.filter(r => r.status === 'in_stock').length;

  const totalEl = document.getElementById('invTotal');
  const lowEl = document.getElementById('invLow');
  const inEl = document.getElementById('invIn');
  const outEl = document.getElementById('invOut');

  // Bail out gracefully if summary cards are not present on the current page
  if (!totalEl || !lowEl || !inEl || !outEl) {
    console.warn('Inventory summary elements missing; skipping summary rendering');
    return;
  }

  const cardMeta = {
    total: {
      wrapper: totalEl.parentElement?.parentElement,
      label: totalEl.parentElement?.querySelector('p'),
      icon: totalEl.parentElement?.querySelector('i')
    },
    low: {
      wrapper: lowEl.parentElement?.parentElement,
      label: lowEl.parentElement?.querySelector('p'),
      icon: lowEl.parentElement?.querySelector('i')
    },
    in: {
      wrapper: inEl.parentElement?.parentElement,
      label: inEl.parentElement?.querySelector('p'),
      icon: inEl.parentElement?.querySelector('i')
    },
    out: {
      wrapper: outEl.parentElement?.parentElement,
      label: outEl.parentElement?.querySelector('p'),
      icon: outEl.parentElement?.querySelector('i')
    }
  };

  if (inventoryState.showArchived) {
    // Show archived-specific summary
    totalEl.textContent = total.toLocaleString();
    lowEl.textContent = archived.toLocaleString();
    inEl.textContent = (total - archived).toLocaleString();
    outEl.textContent = '—';

    // Update card labels and colors for archived view
    if (cardMeta.total.wrapper) cardMeta.total.wrapper.className = 'bg-purple-50 border border-purple-200 rounded-lg p-4';
    if (cardMeta.total.label) cardMeta.total.label.textContent = 'Archived Items';
    if (cardMeta.total.icon) cardMeta.total.icon.className = 'fas fa-archive text-purple-500 text-xl';

    if (cardMeta.low.wrapper) cardMeta.low.wrapper.className = 'bg-blue-50 border border-blue-200 rounded-lg p-4';
    if (cardMeta.low.label) cardMeta.low.label.textContent = 'Archived';
    if (cardMeta.low.icon) cardMeta.low.icon.className = 'fas fa-box text-blue-500 text-xl';

    if (cardMeta.in.wrapper) cardMeta.in.wrapper.className = 'bg-green-50 border border-green-200 rounded-lg p-4';
    if (cardMeta.in.label) cardMeta.in.label.textContent = 'Active (Restored)';
    if (cardMeta.in.icon) cardMeta.in.icon.className = 'fas fa-undo text-green-500 text-xl';

    if (cardMeta.out.wrapper) cardMeta.out.wrapper.className = 'bg-gray-50 border border-gray-200 rounded-lg p-4';
    if (cardMeta.out.label) cardMeta.out.label.textContent = 'Total Available';
    if (cardMeta.out.icon) cardMeta.out.icon.className = 'fas fa-info-circle text-gray-500 text-xl';
  } else {
    // Show regular inventory summary
    totalEl.textContent = total.toLocaleString();
    lowEl.textContent = low.toLocaleString();
    inEl.textContent = inS.toLocaleString();
    outEl.textContent = out.toLocaleString();

    // Reset card styling for regular view
    if (cardMeta.total.wrapper) cardMeta.total.wrapper.className = 'bg-red-50 border border-red-200 rounded-lg p-4';
    if (cardMeta.total.label) cardMeta.total.label.textContent = 'Total Items';
    if (cardMeta.total.icon) cardMeta.total.icon.className = 'fas fa-boxes text-red-500 text-xl';

    if (cardMeta.low.wrapper) cardMeta.low.wrapper.className = 'bg-blue-50 border border-blue-200 rounded-lg p-4';
    if (cardMeta.low.label) cardMeta.low.label.textContent = 'Low Stock';
    if (cardMeta.low.icon) cardMeta.low.icon.className = 'fas fa-exclamation-triangle text-blue-500 text-xl';

    if (cardMeta.in.wrapper) cardMeta.in.wrapper.className = 'bg-green-50 border border-green-200 rounded-lg p-4';
    if (cardMeta.in.label) cardMeta.in.label.textContent = 'In Stock';
    if (cardMeta.in.icon) cardMeta.in.icon.className = 'fas fa-check-circle text-green-500 text-xl';

    if (cardMeta.out.wrapper) cardMeta.out.wrapper.className = 'bg-purple-50 border border-purple-200 rounded-lg p-4';
    if (cardMeta.out.label) cardMeta.out.label.textContent = 'Out of Stock';
    if (cardMeta.out.icon) cardMeta.out.icon.className = 'fas fa-times-circle text-purple-500 text-xl';
  }
}

function renderInventoryRows(rows) {
  const tbody = document.getElementById('inventory-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const color = statusColor(r.status);
    const minLvl = parseInt(r.min_stock_level || 0, 10);
    const maxLvl = parseInt(r.max_stock_level || 0, 10);
    const qty = parseInt(r.quantity || 0, 10);
    let pct = 0;
    if (maxLvl > 0) pct = Math.max(0, Math.min(100, Math.round((qty / maxLvl) * 100)));
    let lvlColor = 'bg-green-500';
    let lvlLabel = 'OK';
    if (maxLvl > 0 && qty >= maxLvl) { lvlColor = 'bg-red-500'; lvlLabel = 'Full'; }
    else if (maxLvl > 0 && pct >= 90) { lvlColor = 'bg-orange-500'; lvlLabel = 'High'; }
    else if (qty <= minLvl) { lvlColor = 'bg-yellow-500'; lvlLabel = 'Low'; }
    const levelHtml = `<div class="w-40"><div class="w-full h-2 bg-gray-200 rounded"><div class="h-2 rounded ${lvlColor}" style="width: ${pct}%"></div></div><div class="text-xs text-gray-600 mt-1">${pct}% ${maxLvl>0?`of ${maxLvl}`:''} • ${lvlLabel}</div></div>`;
    const tr = document.createElement('tr');
    // Add different styling for archived items
    if (r.archived) {
      tr.className = 'bg-gray-50 opacity-75';
    }
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
        ${escapeHtml(r.item_id)}
        ${r.archived ? '<span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">ARCHIVED</span>' : ''}
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.product_name)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.category || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(String(r.quantity ?? 0))}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm">${levelHtml}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${typeof formatPeso === 'function' ? formatPeso(r.unit_price || 0) : (r.unit_price || 0)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${escapeHtml(r.location || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${(r.status || '').replace('_', ' ')}</span></td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <div class="flex flex-col space-y-2">
          <!-- Main Actions Row -->
          <div class="flex items-center space-x-3">
            ${canEdit ? `<button class="text-yellow-600 hover:text-yellow-800" data-action="edit" data-id="${escapeHtml(r.item_id)}">
              <i class="fas fa-edit"></i> Edit
            </button>` : ''}
            ${canEdit ? `<button class="text-blue-600 hover:text-blue-800" data-action="view" data-id="${escapeHtml(r.item_id)}">
              <i class="fas fa-eye"></i> View
            </button>` : ''}
            ${canDelete ? `<button class="text-red-600 hover:text-red-800" data-action="delete" data-id="${escapeHtml(r.item_id)}">
              <i class="fas fa-trash"></i> Delete
            </button>` : ''}
          </div>

          <!-- Quick Actions Row -->
          ${canEdit ? `<div class="flex items-center space-x-2 mt-1">
            <span class="text-xs text-gray-500 mr-1">Quick:</span>
            <button class="px-2 py-1 text-xs rounded bg-red-100 text-red-700 hover:bg-red-200 transition-colors cursor-pointer" data-action="quick" data-qty="0" data-id="${escapeHtml(r.item_id)}" data-rec="${escapeHtml(JSON.stringify(r))}">Out</button>
            <button class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition-colors cursor-pointer" data-action="quick" data-qty="5" data-id="${escapeHtml(r.item_id)}" data-rec="${escapeHtml(JSON.stringify(r))}">Low</button>
            <button class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 hover:bg-green-200 transition-colors cursor-pointer" data-action="quick" data-qty="10" data-id="${escapeHtml(r.item_id)}" data-rec="${escapeHtml(JSON.stringify(r))}">In</button>
            ${r.archived ? `<button class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 hover:bg-green-200 ml-1" data-action="restore" data-id="${escapeHtml(r.item_id)}">
              <i class="fas fa-undo"></i> Restore
            </button>` : `<button class="px-2 py-1 text-xs rounded bg-orange-100 text-orange-700 hover:bg-orange-200 ml-1" data-action="archive" data-id="${escapeHtml(r.item_id)}">
              <i class="fas fa-archive"></i> Archive
            </button>`}
          </div>` : ''}
        </div>
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function validatePoReference() {
  const poRef = document.getElementById('invPoReference').value.trim();
  const statusEl = document.getElementById('poValidationStatus');

  if (!poRef) {
    statusEl.innerHTML = '<span class="text-red-500">PO reference required</span>';
    window.inventoryState.poValidated = false;
    return;
  }

  statusEl.innerHTML = '<span class="text-yellow-500"><i class="fas fa-spinner fa-spin"></i> Validating...</span>';

  try {
    const res = await fetch('../includes/validate_po.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ po_reference: poRef })
    });

    const data = await res.json();

    if (data.success && data.valid) {
      statusEl.innerHTML = '<span class="text-green-500"><i class="fas fa-check"></i> Valid PO</span>';
      inventoryState.poValidated = true;
    } else {
      statusEl.innerHTML = `<span class="text-red-500"><i class="fas fa-times"></i> ${data.message || 'Invalid PO'}</span>`;
      inventoryState.poValidated = false;
      // Show detailed error message
      if (data.message && data.message.includes('not yet approved')) {
        showInfoDialog('PO Status', `PO ${poRef} exists but is not yet approved. Please wait for approval before receiving inventory.`);
      } else if (data.message && data.message.includes('not found')) {
        showInfoDialog('PO Not Found', `PO ${poRef} was not found in the system. Please verify the PO number or create the PO first.`);
      }
    }
  } catch (e) {
    statusEl.innerHTML = '<span class="text-red-500"><i class="fas fa-times"></i> Validation error</span>';
    inventoryState.poValidated = false;
    showError('Validation Error', 'Failed to validate PO. Please try again.');
  }
}

let storageZonesCache = null;
async function fetchStorageZones(force = false) {
  if (!force && storageZonesCache) return storageZonesCache;
  try {
    const res = await fetch('../includes/get_storage.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (data && data.success) {
      storageZonesCache = data.data || [];
      return storageZonesCache;
    }
  } catch {}
  return [];
}

async function populateLocationOptions(selected = '') {
  const sel = document.getElementById('invLocation');
  if (!sel) return;
  sel.innerHTML = '';
  const def = document.createElement('option');
  def.value = '';
  def.textContent = 'Select Location';
  sel.appendChild(def);
  const zones = await fetchStorageZones(true);
  (zones && zones.length ? zones : [
    { zone_name: 'Zone A' },
    { zone_name: 'Zone B' },
    { zone_name: 'Zone C' },
    { zone_name: 'Zone D' }
  ]).forEach(z => {
    const opt = document.createElement('option');
    opt.value = z.zone_name;
    opt.textContent = z.zone_name;
    sel.appendChild(opt);
  });
  if (selected && !Array.from(sel.options).some(o => o.value === selected)) {
    const extra = document.createElement('option');
    extra.value = selected; extra.textContent = selected;
    sel.appendChild(extra);
  }
  sel.value = selected;
}

async function openEditInventoryModal(rec) {
  console.log('Opening edit inventory modal', rec); // Debug log
  document.getElementById('inventoryModalTitle').textContent = 'Edit Inventory Item';
  document.getElementById('isInvEdit').value = '1';
  document.getElementById('invItemId').disabled = true;
  document.getElementById('invItemId').value = rec.item_id || '';
  document.getElementById('invProductName').value = rec.product_name || '';
  // Category select: if value not in options, inject it
  const catSel = document.getElementById('invCategory');
  const catVal = rec.category || '';
  if (catVal && !Array.from(catSel.options).some(o => o.value === catVal)) {
    const opt = document.createElement('option');
    opt.value = catVal; opt.textContent = catVal;
    catSel.appendChild(opt);
  }
  catSel.value = catVal;
  document.getElementById('invQuantity').value = rec.quantity || 0;
  document.getElementById('invUnitPrice').value = rec.unit_price || 0;
  // For edits, PO is optional (existing items may not have PO references)
  document.getElementById('invPoReference').value = rec.po_reference || '';
  document.getElementById('poValidationStatus').innerHTML = rec.po_reference ? '<span class="text-green-500"><i class="fas fa-check"></i> Existing item</span>' : '';
  inventoryState.poValidated = !!rec.po_reference; // Consider validated if PO exists
  await populateLocationOptions(rec.location || '');
  document.getElementById('inventoryModal').classList.remove('hidden');
}

// Delegate actions
const invTbody = document.getElementById('inventory-tbody');
if (invTbody) {
  invTbody.addEventListener('click', async function(e) {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const row = btn.closest('tr');
    const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
    const action = btn.getAttribute('data-action');
    if (action === 'edit' && canEdit && rec) {
      openEditInventoryModal(rec);
    } else if (action === 'view' && rec) {
      viewInventoryDetails(rec);
    } else if (action === 'delete' && canDelete) {
      const id = btn.getAttribute('data-id');
      await deleteInventory(id, rec?.product_name || '');
    } else if (action === 'archive' && canEdit) {
      const id = btn.getAttribute('data-id');
      await archiveInventory(id, rec?.product_name || '');
    } else if (action === 'restore' && canEdit) {
      const id = btn.getAttribute('data-id');
      await restoreInventory(id, rec?.product_name || '');
    } else if (action === 'quick' && canEdit) {
      const qty = parseInt(btn.getAttribute('data-qty'), 10);
      await quickSetInventoryQty(rec, qty);
    }
  });
}


async function deleteInventory(itemId, name) {
  const result = await showConfirmation('Delete Item', `Delete "${name}" (${itemId})? This cannot be undone.`, 'Delete', 'Cancel');
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_inventory.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ item_id: itemId })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Deleted', data.message || 'Inventory item deleted');
    loadInventory();
  } catch (e) {
    showError('Error', e.message || 'Failed to delete item');
  }
}

async function archiveInventory(itemId, name) {
  const result = await showConfirmation('Archive Item', `Archive "${name}" (${itemId})? You can restore it later from the archived view.`, 'Archive', 'Cancel');
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/archive_inventory.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ item_id: itemId, action: 'archive' })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to archive') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Archived', data.message || 'Inventory item archived');
    loadInventory();
  } catch (e) {
    showError('Error', e.message || 'Failed to archive item');
  }
}

async function restoreInventory(itemId, name) {
  const result = await showConfirmation('Restore Item', `Restore "${name}" (${itemId}) to active inventory?`, 'Restore', 'Cancel');
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/archive_inventory.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ item_id: itemId, action: 'restore' })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to restore') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess('Restored', data.message || 'Inventory item restored');
    loadInventory();
  } catch (e) {
    showError('Error', e.message || 'Failed to restore item');
  }
}

function viewInventoryDetails(rec) {
  Swal.fire({
    title: `Inventory Details: ${rec.product_name}`,
    html: `
      <div class="text-left">
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Item ID:</label>
            <p class="text-sm text-gray-900">${rec.item_id}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Product Name:</label>
            <p class="text-sm text-gray-900">${rec.product_name}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Category:</label>
            <p class="text-sm text-gray-900">${rec.category || 'N/A'}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Quantity:</label>
            <p class="text-sm text-gray-900">${rec.quantity || 0}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Min Level:</label>
            <p class="text-sm text-gray-900">${rec.min_stock_level ?? 0}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Max Level:</label>
            <p class="text-sm text-gray-900">${rec.max_stock_level ?? 0}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Unit Price:</label>
            <p class="text-sm text-gray-900">${typeof formatPeso === 'function' ? formatPeso(rec.unit_price || 0) : (rec.unit_price || 0)}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Location:</label>
            <p class="text-sm text-gray-900">${rec.location || 'N/A'}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status:</label>
            <p class="text-sm text-gray-900">${(rec.status || '').replace('_', ' ')}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Total Value:</label>
            <p class="text-sm text-gray-900 font-semibold">${typeof formatPeso === 'function' ? formatPeso((rec.quantity || 0) * (rec.unit_price || 0)) : ((rec.quantity || 0) * (rec.unit_price || 0))}</p>
          </div>
        </div>
        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700">Description:</label>
          <p class="text-sm text-gray-900">${rec.description || 'No description available'}</p>
        </div>
        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700">Last Updated:</label>
          <p class="text-sm text-gray-900">${rec.updated_at ? new Date(rec.updated_at).toLocaleString() : 'N/A'}</p>
        </div>
      </div>
    `,
    showConfirmButton: false,
    showCloseButton: true,
    width: '600px'
  });
}

async function quickSetInventoryQty(rec, actionQty) {
  try {
    console.log('Quick action triggered:', { item: rec.item_id, currentQty: rec.quantity, actionQty });

    let newQuantity;
    let actionText;

    // Determine new quantity and action text based on the qty value
    if (actionQty === 0) {
      newQuantity = 0;
      actionText = 'Out of Stock';
    } else if (actionQty === 5) {
      newQuantity = 5;
      actionText = 'Low Stock';
    } else if (actionQty === 10) {
      // For "In" action, add 10 to current quantity
      newQuantity = (rec.quantity || 0) + 10;
      actionText = 'Added Stock';
    } else {
      throw new Error('Invalid quick action quantity');
    }

    // Confirm the action with user
    const result = await showConfirmation(
      'Quick Stock Update',
      `Update "${rec.product_name}" (${rec.item_id}) quantity to ${newQuantity}?`,
      'Update',
      'Cancel'
    );

    if (!result.isConfirmed) return;

    // Prepare update payload
    const payload = {
      item_id: rec.item_id,
      quantity: newQuantity,
      is_quick_update: true // Flag for backend processing
    };

    console.log('Sending quick update:', payload);

    // Send update to backend
    const res = await fetch('../includes/update_inventory_stock.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });

    const data = await res.json();

    if (!data.success) {
      const msg = (data.message || 'Failed to update') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }

    showSuccess('Updated', `Inventory ${actionText.toLowerCase()} - quantity set to ${newQuantity}`);
    loadInventory(); // Refresh the inventory table

  } catch (e) {
    console.error('Quick update error:', e);
    showError('Error', e.message || 'Failed to update inventory');
  }
}

// Initialize form when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
  console.log('DOM loaded, initializing inventory form'); // Debug log

  // Make sure the form event listener is attached
  const invForm = document.getElementById('inventoryForm');
  if (invForm) {
    console.log('Form found, attaching event listener'); // Debug log
    invForm.addEventListener('submit', async function(e) {
      console.log('Form submit event triggered'); // Debug log
      e.preventDefault(); // Prevent default form submission

      // Use the global handleInventorySave function
      if (typeof window.handleInventorySave === 'function') {
        await window.handleInventorySave(e);
      } else {
        console.error('Global handleInventorySave function not found');
      }
    });
  } else {
    console.error('Inventory form not found!'); // Debug log
  }

  // Initialize tooltips if available
  if (typeof initializeTooltips === 'function') {
    initializeTooltips();
  }

  // Load inventory data when page loads
  if (typeof loadInventory === 'function') {
    console.log('Loading inventory data on page load...');
    loadInventory();
  }
});
</script>
