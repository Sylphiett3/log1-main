<div class="mb-6 flex justify-between items-center">
  <h2 class="text-2xl font-bold text-gray-900">Project Management</h2>
  <div class="flex space-x-4">
    <button onclick="loadProjects()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
      <i class="fas fa-sync-alt mr-2"></i>Refresh
    </button>
    <?php if ($canEdit): ?>
    <button onclick="openAddProjectModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
      <i class="fas fa-plus mr-2"></i>Add Project
    </button>
    <?php endif; ?>
  </div>
</div>

<!-- Project Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-blue-600">Total Projects</p>
        <p id="projTotal" class="text-2xl font-bold text-blue-900">—</p>
      </div>
      <i class="fas fa-project-diagram text-blue-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-green-50 border border-green-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-green-600">Completed</p>
        <p id="projCompleted" class="text-2xl font-bold text-green-900">—</p>
      </div>
      <i class="fas fa-check-circle text-green-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-yellow-600">In Progress</p>
        <p id="projProgress" class="text-2xl font-bold text-yellow-900">—</p>
      </div>
      <i class="fas fa-spinner text-yellow-500 text-xl"></i>
    </div>
  </div>
  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-red-600">Delayed</p>
        <p id="projDelayed" class="text-2xl font-bold text-red-900">—</p>
      </div>
      <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
    </div>
  </div>
</div>

<!-- Projects Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table id="projects-table" class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project Code</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">End Date</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Budget</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="projects-tbody" class="bg-white divide-y divide-gray-200"></tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="projectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
  <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <h3 id="projectModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Project</h3>
      <form id="projectForm">
        <input type="hidden" id="isProjectEdit" value="0" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Project Code (Auto-generated)</label>
            <input type="text" id="projectCodeDisplay" readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 text-gray-700 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Project Name</label>
            <input type="text" id="projectName" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="projectDescription" rows="3" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" id="startDate" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" id="endDate" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select id="projectStatus" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
              <option value="planning">Planning</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
              <option value="on_hold">On Hold</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Budget (₱)</label>
            <input type="number" step="0.01" id="projectBudget" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500" />
          </div>
        </div>
        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" onclick="closeProjectModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Cancel</button>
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
    planning: ['gray', 'Planning'],
    in_progress: ['yellow', 'In Progress'],
    completed: ['green', 'Completed'],
    on_hold: ['red', 'On Hold']
  };
  return map[status] || ['gray', escapeHtml(status || 'Unknown')];
}

function updateProjectSummary(rows) {
  const total = rows.length;
  const completed = rows.filter(r => r.status === 'completed').length;
  const progress = rows.filter(r => r.status === 'in_progress').length;
  const delayed = rows.filter(r => r.status === 'on_hold').length;
  document.getElementById('projTotal').textContent = total.toLocaleString();
  document.getElementById('projCompleted').textContent = completed.toLocaleString();
  document.getElementById('projProgress').textContent = progress.toLocaleString();
  document.getElementById('projDelayed').textContent = delayed.toLocaleString();
}

function renderProjectsRows(rows) {
  const tbody = document.getElementById('projects-tbody');
  tbody.innerHTML = '';
  rows.forEach(r => {
    const [color, label] = statusBadge(r.status);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(r.project_code)}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(r.project_name)}</td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">${label}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.start_date || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.end_date || '')}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(r.budget || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <button class="text-blue-600 hover:text-blue-900 mr-3" data-action="view" data-id="${escapeHtml(r.project_code)}"><i class="fas fa-eye"></i> View</button>
        ${canEdit ? '<button class="text-yellow-600 hover:text-yellow-900 mr-3" data-action="edit" data-id="'+escapeHtml(r.project_code)+'"><i class="fas fa-edit"></i> Edit</button>' : ''}
        ${canDelete ? '<button class="text-red-600 hover:text-red-900" data-action="delete" data-id="'+escapeHtml(r.project_code)+'" data-name="'+escapeHtml(r.project_name)+'"><i class="fas fa-trash"></i> Delete</button>' : ''}
      </td>`;
    tr.dataset.record = JSON.stringify(r);
    tbody.appendChild(tr);
  });
}

async function loadProjects() {
  try {
    const res = await fetch('../includes/get_projects.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to load projects') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    const rows = data.data || [];
    renderProjectsRows(rows);
    updateProjectSummary(rows);
    if (typeof initializeDataTable === 'function') initializeDataTable('projects-table');
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to load projects');
  }
}

function openAddProjectModal() {
  document.getElementById('projectModalTitle').textContent = 'Add Project';
  document.getElementById('isProjectEdit').value = '0';
  const code = 'PROJ-' + Date.now();
  document.getElementById('projectCodeDisplay').value = code;

  // Reset form fields but preserve the auto-generated code
  document.getElementById('projectName').value = '';
  document.getElementById('projectDescription').value = '';
  document.getElementById('startDate').value = '';
  document.getElementById('endDate').value = '';
  document.getElementById('projectStatus').value = 'planning';
  document.getElementById('projectBudget').value = '';

  document.getElementById('projectModal').classList.remove('hidden');
}

function openEditProjectModal(rec) {
  document.getElementById('projectModalTitle').textContent = 'Edit Project';
  document.getElementById('isProjectEdit').value = '1';
  const code = rec.project_code || '';
  document.getElementById('projectCodeDisplay').value = code;

  // Set form fields
  document.getElementById('projectName').value = rec.project_name || '';
  document.getElementById('projectDescription').value = rec.description || '';
  document.getElementById('startDate').value = rec.start_date || '';
  document.getElementById('endDate').value = rec.end_date || '';
  document.getElementById('projectStatus').value = rec.status || 'planning';
  document.getElementById('projectBudget').value = rec.budget || 0;

  document.getElementById('projectModal').classList.remove('hidden');
}

function closeProjectModal() {
  document.getElementById('projectModal').classList.add('hidden');
}

// Delegate actions
const projTbody = document.getElementById('projects-tbody');
projTbody.addEventListener('click', function(e) {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const row = btn.closest('tr');
  const rec = row && row.dataset.record ? JSON.parse(row.dataset.record) : null;
  const action = btn.getAttribute('data-action');
  if (action === 'view' && rec) {
    Swal.fire({ title: 'Project Details', html: `<b>${escapeHtml(rec.project_name)}</b><br>Code: ${escapeHtml(rec.project_code)}<br>Description: ${escapeHtml(rec.description)}`, icon: 'info', confirmButtonColor: '#E63946' });
  } else if (action === 'edit' && canEdit && rec) {
    openEditProjectModal(rec);
  } else if (action === 'delete' && canDelete && rec) {
    deleteProject(rec.project_code, rec.project_name);
  }
});

// Save handler
const projectForm = document.getElementById('projectForm');
projectForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  if (!canEdit) return;
  const isEdit = document.getElementById('isProjectEdit').value === '1';
  const payload = {
    project_code: document.getElementById('projectCodeDisplay').value.trim(),
    project_name: document.getElementById('projectName').value.trim(),
    description: document.getElementById('projectDescription').value.trim(),
    start_date: document.getElementById('startDate').value,
    end_date: document.getElementById('endDate').value,
    status: document.getElementById('projectStatus').value,
    budget: parseFloat(document.getElementById('projectBudget').value || 0)
  };
  if (isEdit) payload.is_edit = 1;
  try {
    const res = await fetch('../includes/save_project.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to save project') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Saved', data.message || 'Project saved');
    closeProjectModal();
    loadProjects();
  } catch (err) {
    showError && showError('Error', err.message || 'Failed to save project');
  }
});

async function deleteProject(projectCode, projectName) {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete "${projectName}" (${projectCode}). This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#E63946',
    cancelButtonColor: '#6B7280',
    confirmButtonText: 'Yes, delete it!'
  });
  if (!result.isConfirmed) return;
  try {
    const res = await fetch('../includes/delete_project.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ project_code: projectCode })
    });
    const data = await res.json();
    if (!data.success) {
      const msg = (data.message || 'Failed to delete project') + (data.error ? `: ${data.error}` : '');
      throw new Error(msg);
    }
    showSuccess && showSuccess('Deleted', data.message || 'Project deleted');
    loadProjects();
  } catch (e) {
    showError && showError('Error', e.message || 'Failed to delete project');
  }
}

// Close modal interactions
document.getElementById('projectModal').addEventListener('click', function(e) { if (e.target === this) closeProjectModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeProjectModal(); });

// Initial load and auto-refresh
loadProjects();
if (typeof autoRefresh === 'function') {
  autoRefresh(loadProjects, 30000);
}
</script>
