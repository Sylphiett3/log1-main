<?php
$canEdit = true;
$canDelete = true;
?>
<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Disposal History</h2>
  <div class="flex space-x-4">
    <button onclick="loadDisposals()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <button onclick="window.location.href='generate_pdf_server.php?type=disposals'" class="bg-blue-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-600 transition-colors">
      <i class="fas fa-file-pdf mr-2"></i>Download PDF
    </button>
  </div>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="disposals-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disposed At</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset Code</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reason</th>
        </tr>
      </thead>
      <tbody id="disposals-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<script>
const INCLUDE_BASE = new URL('../includes/', window.location.href).href.replace(/\/$/, '');

async function loadDisposals() {
  try {
    const res = await fetch(`${INCLUDE_BASE}/get_disposals.php?_t=${Date.now()}`, { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) throw new Error(data.message || 'Failed to load disposals');
    const tbody = document.getElementById('disposals-tbody');
    tbody.innerHTML = '';
    (data.data || []).forEach(d => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${d.disposed_at || d.created_at || '-'}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${d.asset_code || '-'}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${d.asset_name || '-'}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${d.reason || '-'}</td>
      `;
      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error('Load disposals error:', err);
    alert(err.message || 'Failed to load disposals');
  }
}

loadDisposals();
</script>
