<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Document Approval Workflow</h2>
  <div class="flex space-x-4">
    <button onclick="loadApprovals()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddApprovalModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Create Request
    </button>
    <?php endif; ?>
  </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Requests</p>
        <p id="approvalTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-file-alt text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Approved</p>
        <p id="approvalApproved" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-check-circle text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">Pending</p>
        <p id="approvalPending" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-clock text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Rejected</p>
        <p id="approvalRejected" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-times-circle text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="approval-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Approver</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action Date</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="approval-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<div id="approvalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="approvalModalTitle" class="text-lg font-medium text-gray-900 mb-4">Create Approval Request</h3>
      <form id="approvalForm">
        <input type="hidden" id="isApprovalEdit" value="0" />
        <input type="hidden" id="approvalId" value="" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Document *</label>
            <select id="approvalDocument" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="">Select Document</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">All approval requests are linked to a specific document.</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Approver *</label>
            <input type="text" id="approvalApprover" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Submitted Date</label>
            <input type="date" id="approvalSubmitted" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="approvalStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Comments</label>
            <textarea id="approvalComments" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="Add routing notes or justification..."></textarea>
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeApprovalModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
          <?php if ($canEdit): ?>
          <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Save</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<div id="approvalViewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-xl shadow-lg rounded-md bg-white">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-medium text-gray-900">Approval Details</h3>
      <button type="button" onclick="closeApprovalViewModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <div class="space-y-3 text-sm text-gray-700">
      <div>
        <div class="font-semibold text-gray-900">Document</div>
        <div id="approvalViewDocument" class="text-gray-600">—</div>
      </div>
      <div>
        <div class="font-semibold text-gray-900">Approver</div>
        <div id="approvalViewApprover" class="text-gray-600">—</div>
      </div>
      <div>
        <div class="font-semibold text-gray-900">Status</div>
        <div id="approvalViewStatus" class="text-gray-600">—</div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <div class="font-semibold text-gray-900">Submitted</div>
          <div id="approvalViewSubmitted" class="text-gray-600">—</div>
        </div>
        <div>
          <div class="font-semibold text-gray-900">Action Date</div>
          <div id="approvalViewActionDate" class="text-gray-600">—</div>
        </div>
      </div>
      <div>
        <div class="font-semibold text-gray-900">Comments</div>
        <div id="approvalViewComments" class="text-gray-600 whitespace-pre-wrap">—</div>
      </div>
    </div>
    <div class="flex justify-end mt-6">
      <button type="button" onclick="closeApprovalViewModal()" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Close</button>
    </div>
  </div>
</div>

<div id="approvalStatusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-xl shadow-lg rounded-md bg-white">
    <form id="approvalStatusForm">
      <input type="hidden" id="approvalStatusId" value="" />
      <input type="hidden" id="approvalStatusAction" value="" />
      <div class="flex items-center justify-between mb-4">
        <h3 id="approvalStatusModalTitle" class="text-lg font-medium text-gray-900">Update Approval Status</h3>
        <button type="button" onclick="closeApprovalStatusModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="space-y-3 text-sm text-gray-700">
        <div>
          <div class="font-semibold text-gray-900">Document</div>
          <div id="approvalStatusDocument" class="text-gray-600">—</div>
        </div>
        <div>
          <div class="font-semibold text-gray-900">Approver</div>
          <div id="approvalStatusApprover" class="text-gray-600">—</div>
        </div>
        <div>
          <div class="font-semibold text-gray-900">Current Status</div>
          <div id="approvalStatusCurrentState" class="text-gray-600">—</div>
        </div>
        <div>
          <label id="approvalStatusCommentLabel" class="block text-sm font-medium text-gray-700">Comments</label>
          <textarea id="approvalStatusComments" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" placeholder="Add approval comments..."></textarea>
        </div>
      </div>
      <div class="flex justify-end space-x-3 mt-6">
        <button type="button" onclick="closeApprovalStatusModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
        <button type="submit" id="approvalStatusSubmit" class="px-4 py-2 rounded-md text-white bg-green-500 hover:bg-green-600 transition-colors">Update</button>
      </div>
    </form>
  </div>
</div>

<div id="approvalDeleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-md bg-white">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-medium text-gray-900">Delete Approval Request</h3>
      <button type="button" onclick="closeApprovalDeleteModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <p class="text-sm text-gray-700">Are you sure you want to delete the approval request for <span id="approvalDeleteName" class="font-semibold text-gray-900">this request</span>? This action cannot be undone.</p>
    <div class="flex justify-end space-x-3 mt-6">
      <button type="button" onclick="closeApprovalDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
      <button type="button" id="approvalDeleteConfirm" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">Delete</button>
    </div>
  </div>
</div>

<script>
const PHP_BASE_PATH = <?php echo json_encode(rtrim(dirname($_SERVER['SCRIPT_NAME']), '/')); ?>;
const BASE_PATH = PHP_BASE_PATH && PHP_BASE_PATH !== '' ? PHP_BASE_PATH : '';
const INCLUDE_BASE = `${BASE_PATH}/includes`;
const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;

let approvalDocumentsCache = null;
let approvalRecords = [];
let attemptedApprovalSeed = false;
let approvalRefreshTimer = null;
let approvalFetchController = null;
let approvalTableInitialized = false;
let approvalLastSnapshot = '';
const APPROVAL_REFRESH_INTERVAL = 10000;
const approvalChannel = typeof window !== 'undefined' && typeof window.BroadcastChannel === 'function' ? new BroadcastChannel('approval-workflow-channel') : null;

if (approvalChannel) {
  approvalChannel.addEventListener('message', (event) => {
    if (!event || event.data !== 'refresh-approvals') return;
    loadApprovals({ silent: true });
  });
}

function notifyApprovalUpdate() {
  if (approvalChannel) {
    approvalChannel.postMessage('refresh-approvals');
  }
}

const isSwalAvailable = () => typeof window !== 'undefined' && typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function';

const ensureSweetAlert = () => {
  if (isSwalAvailable()) {
    return Promise.resolve(true);
  }

  if (document.getElementById('swal-fallback-loader')) {
    return new Promise((resolve) => {
      const checkInterval = setInterval(() => {
        if (isSwalAvailable()) {
          clearInterval(checkInterval);
          resolve(true);
        }
      }, 100);
      setTimeout(() => {
        clearInterval(checkInterval);
        resolve(false);
      }, 3000);
    });
  }

  const script = document.createElement('script');
  script.id = 'swal-fallback-loader';
  script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
  script.async = true;
  document.head.appendChild(script);

  return new Promise((resolve) => {
    script.addEventListener('load', () => resolve(true));
    script.addEventListener('error', () => resolve(false));
    setTimeout(() => resolve(isSwalAvailable()), 3000);
  });
};

async function swalFire(options = {}) {
  const hasSwal = await ensureSweetAlert();
  if (hasSwal) {
    return window.Swal.fire(options);
  }

  const title = options.title || '';
  const text = options.text || '';
  const html = options.html || '';
  const strippedHtml = typeof html === 'string' ? html.replace(/<[^>]*>?/gm, '') : '';
  const message = text || strippedHtml;

  if (options.input === 'textarea') {
    const inputLabel = options.inputLabel ? `${options.inputLabel}\n` : '';
    while (true) {
      const value = window.prompt(`${title}\n${inputLabel}${options.inputPlaceholder || ''}`, '');
      if (value === null) {
        return { isConfirmed: false, value: null };
      }
      if (typeof options.inputValidator === 'function') {
        const validationMessage = options.inputValidator(value);
        if (validationMessage) {
          window.alert(validationMessage);
          continue;
        }
      }
      return { isConfirmed: true, value };
    }
  }

  if (options.showCancelButton) {
    const confirmed = window.confirm(`${title}${message ? `\n${message}` : ''}`);
    return { isConfirmed: confirmed };
  }

  window.alert(`${title}${message ? `\n${message}` : ''}`);
  return { isConfirmed: true };
}

async function triggerNotification(type, title, message) {
  const fallbackMessage = message || '';
  const hasSwal = await ensureSweetAlert();
  if (hasSwal) {
    window.Swal.fire({
      title,
      text: fallbackMessage,
      icon: type,
      confirmButtonColor: type === 'success' ? '#34C759' : '#E63946'
    });
    return;
  }
  const consoleFn = type === 'error' ? 'error' : 'log';
  console[consoleFn](`${title}: ${fallbackMessage}`);
  if (typeof window !== 'undefined' && typeof window.alert === 'function') {
    window.alert(`${title}\n${fallbackMessage}`);
  }
}

function notifyError(title, message) {
  triggerNotification('error', title, message);
}

function notifySuccess(title, message) {
  triggerNotification('success', title, message);
}

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function formatDateTime(value) {
  if (!value) return '—';
  return escapeHtml(String(value).replace('T', ' '));
}

function statusBadge(status) {
  const map = {
    approved: ['green', 'Approved'],
    pending: ['yellow', 'Pending'],
    rejected: ['red', 'Rejected']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

async function fetchDocumentsForApprovals() {
  if (approvalDocumentsCache) return approvalDocumentsCache;
  try {
    const res = await fetch(`${INCLUDE_BASE}/get_documents.php?_t=${Date.now()}`, {
      credentials: 'same-origin',
      cache: 'no-cache'
    });
    const data = await res.json();
    if (data && data.success) {
      approvalDocumentsCache = data.data || [];
      return approvalDocumentsCache;
    }
  } catch (err) {
    console.error('Error fetching documents for approvals:', err);
  }
  return [];
}

async function populateApprovalDocuments(selected = '') {
  const sel = document.getElementById('approvalDocument');
  if (!sel) return;
  sel.innerHTML = '<option value="">Select Document</option>';
  const documents = await fetchDocumentsForApprovals();
  if (!documents.length) {
    const opt = document.createElement('option');
    opt.value = '';
    opt.textContent = 'No documents found. Please add one first.';
    opt.disabled = true;
    sel.appendChild(opt);
  } else {
    documents.forEach(doc => {
      const opt = document.createElement('option');
      opt.value = doc.document_id;
      opt.textContent = `${doc.title} (${doc.document_id})`;
      sel.appendChild(opt);
    });
    if (selected && documents.some(d => d.document_id === selected)) {
      sel.value = selected;
    } else if (documents.length) {
      sel.value = documents[0].document_id;
    }
  }
  return documents;
}

function updateApprovalSummary(rows) {
  const total = rows.length;
  const approved = rows.filter(r => r.approval_status === 'approved').length;
  const pending = rows.filter(r => r.approval_status === 'pending').length;
  const rejected = rows.filter(r => r.approval_status === 'rejected').length;

  document.getElementById('approvalTotal').textContent = total.toLocaleString();
  document.getElementById('approvalApproved').textContent = approved.toLocaleString();
  document.getElementById('approvalPending').textContent = pending.toLocaleString();
  document.getElementById('approvalRejected').textContent = rejected.toLocaleString();
}

function renderApprovalRows(rows) {
  const tbody = document.getElementById('approval-tbody');
  tbody.innerHTML = '';
  if (!rows.length) {
    const tr = document.createElement('tr');
    tr.innerHTML = '<td class="px-6 py-8 text-center text-sm text-gray-500" colspan="6">No approval requests yet. Click "Create Request" to add one.</td>';
    tbody.appendChild(tr);
    return;
  }
  rows.forEach(rec => {
    const [color, label] = statusBadge(rec.approval_status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
        ${escapeHtml(rec.title)}
        <div class="text-xs text-gray-500">${escapeHtml(rec.document_id)}</div>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(rec.approver_name || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDateTime(rec.submitted_date)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDateTime(rec.action_date)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
        <button class="text-blue-600 hover:text-blue-900" data-action="view" data-id="${rec.id}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? `<button class="text-yellow-600 hover:text-yellow-900" data-action="edit" data-id="${rec.id}"><i class="fas fa-edit"></i> Edit</button>` : ''}
        ${canEdit && rec.approval_status === 'pending' ? `<button class="text-green-600 hover:text-green-900" data-action="approve" data-id="${rec.id}"><i class="fas fa-check"></i> Approve</button>` : ''}
        ${canEdit && rec.approval_status === 'pending' ? `<button class="text-red-600 hover:text-red-900" data-action="reject" data-id="${rec.id}"><i class="fas fa-times"></i> Reject</button>` : ''}
        ${canDelete ? `<button class="text-gray-600 hover:text-gray-900" data-action="delete" data-id="${rec.id}" data-name="${escapeHtml(rec.title)}"><i class="fas fa-trash"></i> Delete</button>` : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(rec);
    tbody.appendChild(tr);
  });
}

async function loadApprovals(options = {}) {
  const { silent = false, force = false } = options;
  if (approvalFetchController) {
    approvalFetchController.abort();
  }
  approvalFetchController = typeof AbortController === 'function' ? new AbortController() : null;
  try {
    const res = await fetch(`${INCLUDE_BASE}/get_approvals.php?_t=${Date.now()}`, {
      credentials: 'same-origin',
      cache: 'no-cache',
      signal: approvalFetchController ? approvalFetchController.signal : undefined
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load approvals') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    const snapshot = JSON.stringify(rows);
    const shouldRender = force || snapshot !== approvalLastSnapshot || !approvalTableInitialized;
    approvalRecords = rows;
    if (!rows.length && canEdit && !attemptedApprovalSeed) {
      attemptedApprovalSeed = true;
      const seeded = await seedSampleApprovals();
      if (seeded) {
        return loadApprovals({ silent, force: true });
      }
    }
    if (shouldRender) {
      approvalLastSnapshot = snapshot;
      renderApprovalRows(rows);
      updateApprovalSummary(rows);
      if (typeof initializeDataTable === 'function') {
        if (!approvalTableInitialized) {
          initializeDataTable('approval-table');
          approvalTableInitialized = true;
        } else if (typeof refreshDataTable === 'function') {
          refreshDataTable('approval-table');
        }
      }
    } else if (!silent) {
      updateApprovalSummary(rows);
    }
  } catch (err) {
    if (err && err.name === 'AbortError') {
      return;
    }
    if (!silent) {
      notifyError('Error', err && err.message ? err.message : 'Failed to load approvals');
    }
  } finally {
    approvalFetchController = null;
  }
}

function openAddApprovalModal() {
  document.getElementById('approvalModalTitle').textContent = 'Create Approval Request';
  document.getElementById('isApprovalEdit').value = '0';
  document.getElementById('approvalForm').reset();
  document.getElementById('approvalStatus').value = 'pending';
  document.getElementById('approvalSubmitted').value = new Date().toISOString().slice(0, 10);
  populateApprovalDocuments('').then((documents) => {
    if (!documents || !documents.length) {
      swalFire({
        title: 'No documents yet',
        text: 'Please add a base document before creating approval requests.',
        icon: 'info',
        confirmButtonColor: '#E63946'
      });
    }
    document.getElementById('approvalModal').classList.remove('hidden');
  });
}

function openEditApprovalModal(rec) {
  document.getElementById('approvalModalTitle').textContent = 'Edit Approval Request';
  document.getElementById('isApprovalEdit').value = '1';
  document.getElementById('approvalId').value = rec.id || '';
  document.getElementById('approvalApprover').value = rec.approver_name || '';
  document.getElementById('approvalSubmitted').value = rec.submitted_date ? rec.submitted_date.substring(0, 10) : '';
  document.getElementById('approvalStatus').value = rec.approval_status || 'pending';
  document.getElementById('approvalComments').value = rec.comments || '';
  populateApprovalDocuments(rec.document_id || '').then(() => {
    document.getElementById('approvalModal').classList.remove('hidden');
  });
}

function closeApprovalModal() {
  const modal = document.getElementById('approvalModal');
  if (modal) modal.classList.add('hidden');
}

async function showApprovalDetails(rec) {
  const [color, label] = statusBadge(rec.approval_status);
  const detailsHtml = `
    <div class="text-left space-y-3 text-sm text-gray-700">
      <div><span class="font-semibold text-gray-900">Document</span><br>${escapeHtml(rec.document_id || '')} - ${escapeHtml(rec.title || '')}</div>
      <div><span class="font-semibold text-gray-900">Approver</span><br>${escapeHtml(rec.approver_name || '—')}</div>
      <div><span class="font-semibold text-gray-900">Status</span><br><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span></div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div><span class="font-semibold text-gray-900">Submitted</span><br>${formatDateTime(rec.submitted_date)}</div>
        <div><span class="font-semibold text-gray-900">Action Date</span><br>${formatDateTime(rec.action_date)}</div>
      </div>
      <div><span class="font-semibold text-gray-900">Comments</span><br>${rec.comments ? escapeHtml(rec.comments) : '—'}</div>
    </div>`;

  await swalFire({
    title: 'Approval Details',
    html: detailsHtml,
    icon: 'info',
    confirmButtonColor: '#E63946'
  });
}

const approvalTbody = document.getElementById('approval-tbody');
if (approvalTbody) {
  approvalTbody.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const row = btn.closest('tr');
    const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
    const action = btn.getAttribute('data-action');
    const approvalId = btn.getAttribute('data-id');

    if (!rec && action !== 'delete') return;

    if (action === 'view' && rec) {
      showApprovalDetails(rec);
    } else if (action === 'edit' && canEdit && rec) {
      openEditApprovalModal(rec);
    } else if (action === 'approve' && canEdit && rec) {
      approveDocument(rec);
    } else if (action === 'reject' && canEdit && rec) {
      rejectDocument(rec);
    } else if (action === 'delete' && canDelete && rec) {
      deleteApproval(rec);
    }
  });
}

const approvalForm = document.getElementById('approvalForm');
if (approvalForm) {
  approvalForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!canEdit) return;
    const isEdit = document.getElementById('isApprovalEdit').value === '1';
    const payload = {
      document_id_ref: document.getElementById('approvalDocument').value.trim(),
      approver_name: document.getElementById('approvalApprover').value.trim(),
      submitted_date: document.getElementById('approvalSubmitted').value,
      approval_status: document.getElementById('approvalStatus').value,
      comments: document.getElementById('approvalComments').value.trim()
    };

    if (!payload.document_id_ref || !payload.approver_name) {
      notifyError('Missing data', 'Document and approver are required');
      return;
    }

    if (isEdit) {
      payload.id = document.getElementById('approvalId').value;
      payload.is_edit = 1;
    }

    try {
      const res = await fetch(`${INCLUDE_BASE}/save_approval_request.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!data.success) {
        const msg = (data.message || 'Failed to save approval') + (data.error ? `: ${data.error}` : '');
        throw new Error(msg);
      }
      notifySuccess('Saved', data.message || 'Approval request saved');
      closeApprovalModal();
      approvalDocumentsCache = null;
      loadApprovals({ force: true });
      notifyApprovalUpdate();
    } catch (err) {
      notifyError('Error', err.message || 'Failed to save approval request');
    }
  });
}

async function approveDocument(rec) {
  if (!rec || !rec.id) return;
  const result = await swalFire({
    title: 'Approve Document',
    text: `${rec.title || 'Untitled'} (${rec.document_id || 'No ID'})`,
    input: 'textarea',
    inputLabel: 'Comments (Optional)',
    inputPlaceholder: 'Add approval comments...',
    showCancelButton: true,
    confirmButtonColor: '#34C759',
    confirmButtonText: 'Approve',
    cancelButtonColor: '#6B7280'
  });

  if (!result.isConfirmed) return;

  try {
    const res = await fetch(`${INCLUDE_BASE}/save_approval.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({
        approval_id: rec.id,
        approval_action: 'approve',
        comments: result.value || ''
      })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to approve document') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    notifySuccess('Approved', data.message || 'Document approved');
    loadApprovals({ force: true });
    notifyApprovalUpdate();
  } catch (err) {
    notifyError('Error', err.message || 'Failed to approve document');
  }
}

async function rejectDocument(rec) {
  if (!rec || !rec.id) return;
  const result = await swalFire({
    title: 'Reject Document',
    text: `${rec.title || 'Untitled'} (${rec.document_id || 'No ID'})`,
    input: 'textarea',
    inputLabel: 'Reason for Rejection *',
    inputPlaceholder: 'Please provide a reason for rejection...',
    inputValidator: (value) => {
      if (!value) {
        return 'You need to provide a reason for rejection!';
      }
    },
    showCancelButton: true,
    confirmButtonColor: '#EF4444',
    confirmButtonText: 'Reject',
    cancelButtonColor: '#6B7280'
  });

  if (!result.isConfirmed) return;

  try {
    const res = await fetch(`${INCLUDE_BASE}/save_approval.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({
        approval_id: rec.id,
        approval_action: 'reject',
        comments: result.value || ''
      })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to reject document') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    notifySuccess('Rejected', data.message || 'Document rejected');
    loadApprovals({ force: true });
    notifyApprovalUpdate();
  } catch (err) {
    notifyError('Error', err.message || 'Failed to reject document');
  }
}

async function deleteApproval(rec) {
  if (!rec || !rec.id) return;
  const result = await swalFire({
    title: 'Delete Approval Request',
    text: `Are you sure you want to delete the approval request for "${rec.title || 'this request'}"? This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#EF4444',
    confirmButtonText: 'Delete',
    cancelButtonColor: '#6B7280'
  });

  if (!result.isConfirmed) return;

  try {
    const res = await fetch(`${INCLUDE_BASE}/delete_approval.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ id: rec.id })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete approval request') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    notifySuccess('Deleted', data.message || 'Approval request deleted');
    loadApprovals({ force: true });
    notifyApprovalUpdate();
  } catch (err) {
    notifyError('Error', err.message || 'Failed to delete approval request');
  }
}

async function seedSampleApprovals() {
  try {
    const documents = await fetchDocumentsForApprovals();
    if (!documents.length) {
      return false;
    }

    const templates = [
      {
        approver: 'Maria Dela Cruz',
        status: 'pending',
        comments: 'Awaiting safety director review.',
        daysAgo: 3
      },
      {
        approver: 'Carlos Fernandez',
        status: 'approved',
        comments: 'Approved with pricing adjustments noted.',
        daysAgo: 7
      },
      {
        approver: 'Jasmine Reyes',
        status: 'rejected',
        comments: 'Please revise forecast assumptions for Q4.',
        daysAgo: 10
      }
    ];

    const samples = templates
      .map((template, index) => {
        const doc = documents[index] || documents[0];
        if (!doc) return null;
        const submittedDate = new Date(Date.now() - template.daysAgo * 24 * 60 * 60 * 1000)
          .toISOString()
          .slice(0, 10);
        return {
          document_id_ref: doc.document_id,
          approver_name: template.approver,
          submitted_date: submittedDate,
          approval_status: template.status,
          comments: template.comments
        };
      })
      .filter(Boolean);

    if (!samples.length) {
      return false;
    }

    const responses = await Promise.all(samples.map(async (payload) => {
      try {
        const res = await fetch(`${INCLUDE_BASE}/save_approval_request.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        return data && data.success;
      } catch (error) {
        console.error('Error seeding approval data:', error);
        return false;
      }
    }));

    const seeded = responses.some(Boolean);
    if (seeded) {
      notifyApprovalUpdate();
    }

    return seeded;
  } catch (error) {
    console.error('Error generating sample approvals:', error);
    return false;
  }
}

const approvalModalEl = document.getElementById('approvalModal');
if (approvalModalEl) {
  approvalModalEl.addEventListener('click', function(event) {
    if (event.target === event.currentTarget) {
      closeApprovalModal();
    }
  });
}

document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') {
    closeApprovalModal();
  }
});

function startApprovalRefreshTimer() {
  if (typeof autoRefresh === 'function') {
    autoRefresh(() => loadApprovals({ silent: true }), APPROVAL_REFRESH_INTERVAL);
    return;
  }
  if (!approvalRefreshTimer) {
    approvalRefreshTimer = setInterval(() => loadApprovals({ silent: true }), APPROVAL_REFRESH_INTERVAL);
  }
}

loadApprovals();
startApprovalRefreshTimer();

if (typeof window !== 'undefined') {
  window.addEventListener('focus', () => loadApprovals({ silent: true }));
}

if (typeof document !== 'undefined') {
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      loadApprovals({ silent: true });
    }
  });
}
