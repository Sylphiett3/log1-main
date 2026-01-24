<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-900">Document Version Control</h2>
    <div class="flex items-center space-x-4">
        <button onclick="loadVersions()"
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
        </button>
        <?php if ($canEdit): ?>
        <button onclick="openAddVersionModal()"
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>Add Version
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Version Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Total Versions</p>
                <p id="verTotal" class="text-2xl font-bold text-blue-900">0</p>
            </div>
            <i class="fas fa-code-branch text-blue-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-600">Current Versions</p>
                <p id="verCurrent" class="text-2xl font-bold text-green-900">0</p>
            </div>
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-yellow-600">Older Versions</p>
                <p id="verOlder" class="text-2xl font-bold text-yellow-900">0</p>
            </div>
            <i class="fas fa-history text-yellow-500 text-xl"></i>
        </div>
    </div>
</div>

<!-- Versions Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="versions-table" class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Version</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modified By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modified Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Changes</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="versions-tbody" class="bg-white divide-y divide-gray-200">
                <!-- Version rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Version Modal -->
<div id="versionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="versionModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Version</h3>
            <form id="versionForm">
                <input type="hidden" id="isVersionEdit" value="0" />
                <input type="hidden" id="versionId" value="" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Document *</label>
                        <p class="text-xs text-gray-500 mt-1">Select the base document this version belongs to.</p>
                        <select id="versionDocument" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Document</option>
                            <!-- Documents will be populated by JavaScript -->
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 flex items-center justify-between">
                          <span>Version Number *</span>
                          <span class="text-xs text-gray-400">Format: vMajor.Minor</span>
                        </label>
                        <input type="text" id="versionNumber" required placeholder="e.g., v1.2"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Change Summary</label>
                        <textarea id="versionChanges" rows="3" placeholder="Summarize what changed in this release (e.g., 'Updated SLA section')"
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">File Path / URL</label>
                        <input type="text" id="versionFilePath" placeholder="Optional reference to the stored file or revision"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeVersionModal()"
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

<script>const INCLUDE_BASE = new URL('../includes/', window.location.href).href.replace(/\/$/, '');
const canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
const canDelete = <?php echo $canDelete ? 'true' : 'false'; ?>;

let documentsCache = null;
let versionRecords = [];
let latestVersionMap = {};

async function fetchDocuments() {
    if (documentsCache) return documentsCache;
    try {
        const res = await fetch(`${INCLUDE_BASE}/get_documents.php?_t=${Date.now()}`, {
            credentials: 'same-origin',
            cache: 'no-cache'
        });
        const data = await res.json();
        if (data && data.success) {
            documentsCache = data.data || [];
            return documentsCache;
        }
    } catch (e) {
        console.error('Error fetching documents:', e);
    }
    return [];
}

async function populateDocumentOptions(selected = '') {
    const sel = document.getElementById('versionDocument');
    if (!sel) return;
    sel.innerHTML = '<option value="">Select Document</option>';
    try {
        const documents = await fetchDocuments();
        if (!documents.length) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No documents found. Please add one first.';
            opt.disabled = true;
            sel.appendChild(opt);
        } else {
            documents.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.document_id;
                opt.textContent = `${d.title} (${d.document_id})`;
                sel.appendChild(opt);
            });
            sel.value = selected;
            if (!sel.value) {
                sel.value = documents[0].document_id;
            }
        }
        return documents;
    } catch (e) {
        console.error('Error populating document options:', e);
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

function buildLatestVersionMap(rows = []) {
    latestVersionMap = rows.reduce((acc, row) => {
        const docCode = row.document_id;
        if (!docCode) return acc;
        const current = acc[docCode];
        const candidate = row.version_number || '';
        if (!current || compareVersions(candidate, current) > 0) {
            acc[docCode] = candidate;
        }
        return acc;
    }, {});
}

function compareVersions(a = '', b = '') {
    const pa = parseVersionString(a);
    const pb = parseVersionString(b);
    if (pa.major !== pb.major) return pa.major - pb.major;
    return pa.minor - pb.minor;
}

function parseVersionString(version = '') {
    const cleaned = String(version).trim().replace(/^v/gi, '');
    const [majorStr = '1', minorStr = '0'] = cleaned.split('.');
    const major = Number.parseInt(majorStr, 10);
    const minor = Number.parseInt(minorStr, 10);
    return {
        major: Number.isFinite(major) ? major : 1,
        minor: Number.isFinite(minor) ? minor : 0
    };
}

function nextVersion(version = '') {
    const { major, minor } = parseVersionString(version);
    const nextMinor = minor + 1;
    return `v${major}.${nextMinor}`;
}

function suggestVersionNumber(docCode = '') {
    const latest = latestVersionMap[docCode];
    if (!latest) {
        return 'v1.0';
    }
    return nextVersion(latest);
}

async function loadVersions() {
    try {
        const res = await fetch(`${INCLUDE_BASE}/get_versions.php?_t=${Date.now()}`, {
            credentials: 'same-origin',
            cache: 'no-cache'
        });
        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to load versions') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }
        const rows = data.data || [];
        versionRecords = rows;
        buildLatestVersionMap(rows);
        renderVersionRows(rows);
        updateVersionSummary(rows);
        if (typeof initializeDataTable === 'function') initializeDataTable('versions-table');
    } catch (e) {
        showError && showError('Error', e.message || 'Failed to load versions');
    }
}

function updateVersionSummary(rows) {
    const total = rows.length;
    const current = rows.filter(r => r.version_number.includes('v') && !r.version_number.includes('v1.')).length;
    const older = rows.filter(r => r.version_number.includes('v1.')).length;

    document.getElementById('verTotal').textContent = total.toLocaleString();
    document.getElementById('verCurrent').textContent = current.toLocaleString();
    document.getElementById('verOlder').textContent = older.toLocaleString();
}

function renderVersionRows(rows) {
    const tbody = document.getElementById('versions-tbody');
    tbody.innerHTML = '';
    if (!rows.length) {
        const tr = document.createElement('tr');
        tr.innerHTML = '<td class="px-6 py-4 text-center text-sm text-gray-500" colspan="6">No document versions found yet. Click "Add Version" to create one.</td>';
        tbody.appendChild(tr);
        return;
    }
    rows.forEach(r => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.title)}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">${escapeHtml(r.version_number)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.modified_by || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.created_at || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.changes || '')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${r.id}"><i class="fas fa-eye"></i> View</button>
                ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+r.id+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
                ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+r.id+'" data-name="Version '+escapeHtml(r.version_number)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
            </td>`;
        tr.dataset.record = JSON.stringify(r);
        tbody.appendChild(tr);
    });
}

function openAddVersionModal() {
    document.getElementById('versionModalTitle').textContent = 'Add Version';
    document.getElementById('isVersionEdit').value = '0';
    document.getElementById('versionForm').reset();
    const docSelect = document.getElementById('versionDocument');
    const selectedDoc = docSelect ? docSelect.value : '';
    document.getElementById('versionNumber').value = suggestVersionNumber(selectedDoc);

    populateDocumentOptions('').then((documents) => {
        const hasDocs = (documentsCache || []).length > 0;
        if (!hasDocs) {
            Swal.fire({
              title: 'No documents yet',
              text: 'Please add a document before creating a version.',
              icon: 'info',
              confirmButtonColor: '#E63946'
            });
        }
        if (hasDocs) {
            const currentDoc = docSelect.value || (Array.isArray(documents) && documents[0] ? documents[0].document_id : '');
            document.getElementById('versionNumber').value = suggestVersionNumber(currentDoc);
        }
        document.getElementById('versionModal').classList.remove('hidden');
    });
}

function openEditVersionModal(rec) {
    document.getElementById('versionModalTitle').textContent = 'Edit Version';
    document.getElementById('isVersionEdit').value = '1';
    document.getElementById('versionId').value = rec.id || '';
    document.getElementById('versionNumber').value = rec.version_number || '';
    document.getElementById('versionChanges').value = rec.changes || '';
    document.getElementById('versionFilePath').value = rec.file_path || '';

    // Populate document options and set selected value
    populateDocumentOptions(rec.document_id || '').then(() => {
        document.getElementById('versionModal').classList.remove('hidden');
    });
}

function closeVersionModal() {
    document.getElementById('versionModal').classList.add('hidden');
}

// Event delegation for table actions
const verTbody = document.getElementById('versions-tbody');
verTbody.addEventListener('click', function(e) {
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const row = btn.closest('tr');
    const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
    const action = btn.getAttribute('data-action');
    if (action === 'view' && rec) {
        const fileLink = rec.file_path ? `<br><a class="text-blue-600 underline" href="${escapeHtml(rec.file_path)}" target="_blank" rel="noopener">Open associated file</a>` : '';
        Swal.fire({
            title: 'Version Details',
            html: `<b>${escapeHtml(rec.title)}</b><br>Version: ${escapeHtml(rec.version_number)}<br>Modified by: ${escapeHtml(rec.modified_by || '')}<br>Changes: ${escapeHtml(rec.changes || '')}${fileLink}`,
            icon: 'info',
            confirmButtonColor: '#E63946'
        });
    } else if (action === 'edit' && canEdit && rec) {
        openEditVersionModal(rec);
    } else if (action === 'delete' && canDelete && rec) {
        deleteVersion(rec.id, rec.version_number);
    }
});

// Save handler
const versionForm = document.getElementById('versionForm');
versionForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!canEdit) return;

    const isEdit = document.getElementById('isVersionEdit').value === '1';
    const payload = {
        document_id_ref: document.getElementById('versionDocument').value.trim(),
        version_number: document.getElementById('versionNumber').value.trim(),
        changes: document.getElementById('versionChanges').value.trim(),
        file_path: document.getElementById('versionFilePath').value.trim(),
        is_edit: isEdit ? 1 : 0
    };

    if (isEdit) {
        payload.id = document.getElementById('versionId').value;
    }

    // Validate required fields
    if (!payload.document_id_ref || !payload.version_number) {
        showError && showError('Error', 'Document and version number are required');
        return;
    }

    try {
        const res = await fetch(`${INCLUDE_BASE}/save_version.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to save version') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        showSuccess && showSuccess('Saved', data.message || 'Version saved');
        closeVersionModal();
        loadVersions();
    } catch (err) {
        showError && showError('Error', err.message || 'Failed to save version');
    }
});

const versionDocumentSelect = document.getElementById('versionDocument');
if (versionDocumentSelect) {
    versionDocumentSelect.addEventListener('change', function() {
        const isEdit = document.getElementById('isVersionEdit').value === '1';
        if (isEdit) return;
        document.getElementById('versionNumber').value = suggestVersionNumber(this.value);
    });
}

async function deleteVersion(id, versionNumber) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete version "${versionNumber}". This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, delete it!'
    });

    if (!result.isConfirmed) return;

    try {
        const res = await fetch(`${INCLUDE_BASE}/delete_version.php?_t=${Date.now()}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({ id: id })
        });

        const data = await res.json();
        if (!data.success) {
            const msg = (data.message || 'Failed to delete version') + (data.error ? `: ${data.error}` : '');
            throw new Error(msg);
        }

        showSuccess && showSuccess('Deleted', data.message || 'Version deleted');
        loadVersions();
    } catch (e) {
        showError && showError('Error', e.message || 'Failed to delete version');
    }
}

// Close modal interactions
document.getElementById('versionModal').addEventListener('click', function(e) {
    if (e.target === this) closeVersionModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeVersionModal();
});

// Initial load and auto-refresh
loadVersions();
if (typeof autoRefresh === 'function') {
    autoRefresh(loadVersions, 30000);
}
</script>
