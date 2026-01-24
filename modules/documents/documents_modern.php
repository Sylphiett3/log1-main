<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-900">Document Management</h2>
    <div class="flex items-center space-x-4">
        <button onclick="loadDocuments()"
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
        </button>
        <?php if ($canEdit): ?>
        <button onclick="openAddDocumentModal()"
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>Add Document
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Document Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Total Documents</p>
                <p id="docTotal" class="text-2xl font-bold text-blue-900">0</p>
            </div>
            <i class="fas fa-file-alt text-blue-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-600">Approved</p>
                <p id="docApproved" class="text-2xl font-bold text-green-900">0</p>
            </div>
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-yellow-600">Pending</p>
                <p id="docPending" class="text-2xl font-bold text-yellow-900">0</p>
            </div>
            <i class="fas fa-clock text-yellow-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-red-600">Draft</p>
                <p id="docDraft" class="text-2xl font-bold text-red-900">0</p>
            </div>
            <i class="fas fa-edit text-red-500 text-xl"></i>
        </div>
    </div>
</div>

<!-- Documents Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="documents-table" class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="documents-tbody" class="bg-white divide-y divide-gray-200">
                <!-- Document rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="documentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="documentModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Document</h3>
            <form id="documentForm">
                <input type="hidden" id="isDocumentEdit" value="0" />
                <input type="hidden" id="documentId" value="" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Document ID</label>
                        <input type="text" id="documentIdDisplay" readonly
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title *</label>
                        <input type="text" id="documentTitle" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Document Type</label>
                        <select id="documentType"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Type</option>
                            <option value="Contract">Contract</option>
                            <option value="Report">Report</option>
                            <option value="Manual">Manual</option>
                            <option value="Policy">Policy</option>
                            <option value="Handbook">Handbook</option>
                            <option value="Invoice">Invoice</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category</label>
                        <select id="documentCategory"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Category</option>
                            <option value="Legal">Legal</option>
                            <option value="Finance">Finance</option>
                            <option value="Operations">Operations</option>
                            <option value="IT">IT</option>
                            <option value="HR">HR</option>
                            <option value="Procurement">Procurement</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="documentStatus"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="draft">Draft</option>
                            <option value="submitted">Submitted</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">File Path</label>
                        <input type="text" id="documentFilePath"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeDocumentModal()"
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

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

async function loadDocuments() {
    try {
        const res = await fetch(`${INCLUDE_BASE}/get_documents.php?_t=${Date.now()}`, {
            credentials: 'same-origin',
            cache: 'no-cache'
        });
        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to load documents') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }
        const rows = data.data || [];
        renderDocumentRows(rows);
        updateDocumentSummary(rows);
        if (typeof initializeDataTable === 'function') initializeDataTable('documents-table');
    } catch (e) {
        showError && showError('Error', e.message || 'Failed to load documents');
    }
}

function updateDocumentSummary(rows) {
    const total = rows.length;
    const approved = rows.filter(r => r.status === 'approved').length;
    const pending = rows.filter(r => r.status === 'submitted' || r.status === 'pending').length;
    const draft = rows.filter(r => r.status === 'draft').length;

    document.getElementById('docTotal').textContent = total.toLocaleString();
    document.getElementById('docApproved').textContent = approved.toLocaleString();
    document.getElementById('docPending').textContent = pending.toLocaleString();
    document.getElementById('docDraft').textContent = draft.toLocaleString();
}

function renderDocumentRows(rows) {
    const tbody = document.getElementById('documents-tbody');
    tbody.innerHTML = '';
    rows.forEach(r => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.document_id)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.title)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.document_type || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.category || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                    r.status === 'approved' ? 'bg-green-100 text-green-800' :
                    r.status === 'submitted' ? 'bg-yellow-100 text-yellow-800' :
                    r.status === 'rejected' ? 'bg-red-100 text-red-800' :
                    'bg-gray-100 text-gray-800'
                }">${escapeHtml(r.status).toUpperCase()}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.created_by || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.updated_at || r.created_at || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${r.id}"><i class="fas fa-eye"></i> View</button>
                ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+r.id+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
                ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+r.id+'" data-name="'+escapeHtml(r.title)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
            </td>`;
        tr.dataset.record = JSON.stringify(r);
        tbody.appendChild(tr);
    });
}

function openAddDocumentModal() {
    document.getElementById('documentModalTitle').textContent = 'Add Document';
    document.getElementById('isDocumentEdit').value = '0';

    const form = document.getElementById('documentForm');
    form.reset();

    // Auto-generate document ID
    const today = new Date();
    const dateStr = today.getFullYear().toString() +
                   (today.getMonth() + 1).toString().padStart(2, '0') +
                   today.getDate().toString().padStart(2, '0');
    const randomNum = Math.floor(Math.random() * 999) + 1;
    const documentId = 'DOC-' + dateStr + '-' + randomNum.toString().padStart(3, '0');

    document.getElementById('documentId').value = '';
    document.getElementById('documentIdDisplay').value = documentId;
    document.getElementById('documentStatus').value = 'draft';
    document.getElementById('documentModal').classList.remove('hidden');
}

function openEditDocumentModal(rec) {
    document.getElementById('documentModalTitle').textContent = 'Edit Document';
    document.getElementById('isDocumentEdit').value = '1';
    document.getElementById('documentForm').reset();
    document.getElementById('documentId').value = rec.id || '';
    document.getElementById('documentIdDisplay').value = rec.document_id || '';
    document.getElementById('documentTitle').value = rec.title || '';
    document.getElementById('documentType').value = rec.document_type || '';
    document.getElementById('documentCategory').value = rec.category || '';
    document.getElementById('documentStatus').value = rec.status || 'draft';
    document.getElementById('documentFilePath').value = rec.file_path || '';
    document.getElementById('documentModal').classList.remove('hidden');
}

function closeDocumentModal() {
    document.getElementById('documentModal').classList.add('hidden');
}

// Event delegation for table actions
const docTbody = document.getElementById('documents-tbody');
docTbody.addEventListener('click', function(e) {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const row = btn.closest('tr');
    const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
    const action = btn.getAttribute('data-action');
    if (action === 'view' && rec) {
        Swal.fire({
            title: 'Document Details',
            html: `<b>${escapeHtml(rec.title)}</b><br>ID: ${escapeHtml(rec.document_id)}<br>Type: ${escapeHtml(rec.document_type || '')}<br>Category: ${escapeHtml(rec.category || '')}<br>Status: ${escapeHtml(rec.status).toUpperCase()}<br>Created: ${escapeHtml(rec.created_at || '')}`,
            icon: 'info',
            confirmButtonColor: '#E63946'
        });
    } else if (action === 'edit' && canEdit && rec) {
        openEditDocumentModal(rec);
    } else if (action === 'delete' && canDelete && rec) {
        deleteDocument(rec.document_id, rec.title);
    }
});

// Save handler
const documentForm = document.getElementById('documentForm');
documentForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!canEdit) return;

    const isEdit = document.getElementById('isDocumentEdit').value === '1';
    const payload = {
        document_id: document.getElementById('documentIdDisplay').value.trim(),
        title: document.getElementById('documentTitle').value.trim(),
        document_type: document.getElementById('documentType').value.trim(),
        category: document.getElementById('documentCategory').value.trim(),
        status: document.getElementById('documentStatus').value,
        file_path: document.getElementById('documentFilePath').value.trim()
    };

    if (isEdit) {
        payload.is_edit = 1;
    }

    // Validate required fields
    if (!payload.document_id || !payload.title) {
        showError && showError('Error', 'Document ID and title are required');
        return;
    }

    try {
        const res = await fetch(`${INCLUDE_BASE}/save_document.php?_t=${Date.now()}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to save document') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        showSuccess && showSuccess('Saved', data.message || 'Document saved');
        closeDocumentModal();
        loadDocuments();
    } catch (err) {
        showError && showError('Error', err.message || 'Failed to save document');
    }
});

async function deleteDocument(documentId, documentTitle) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete "${documentTitle}". This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, delete it!'
    });

    if (!result.isConfirmed) return;

    try {
        const res = await fetch(`${INCLUDE_BASE}/delete_document.php?_t=${Date.now()}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({ document_id: documentId })
        });

        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to delete document') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        showSuccess && showSuccess('Deleted', data.message || 'Document deleted');
        loadDocuments();
    } catch (e) {
        showError && showError('Error', e.message || 'Failed to delete document');
    }
}

// Close modal interactions
document.getElementById('documentModal').addEventListener('click', function(e) {
    if (e.target === this) closeDocumentModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDocumentModal();
});

// Initial load and auto-refresh
loadDocuments();
if (typeof autoRefresh === 'function') {
    autoRefresh(loadDocuments, 30000);
}
</script>
