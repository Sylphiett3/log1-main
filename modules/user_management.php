<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$user_role = $_SESSION['role'] ?? 'user';
$full_name = $_SESSION['full_name'] ?? 'User';

if (!$auth->canManageUsers()) {
    header("Location: ../index.php");
    exit;
}

require_once '../includes/header.php';
?>

<div class="flex min-h-screen">
    <?php require_once '../includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <!-- Navbar -->
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 border-none cursor-pointer text-white rounded-lg flex items-center justify-center transition-custom hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <?php require_once '../includes/navbar_user.php'; ?>
        </nav>

        <!-- User Management Content -->
        <main class="flex-1 p-6">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">User Management</h1>
                <p class="text-gray-600">Manage system users and their permissions</p>
            </div>

            <!-- User Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Users</p>
                            <p class="text-2xl font-bold text-gray-900" id="totalUsers">0</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Super Admins</p>
                            <p class="text-2xl font-bold text-gray-900" id="superAdmins">0</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-shield text-green-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Administrators</p>
                            <p class="text-2xl font-bold text-gray-900" id="admins">0</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-cog text-purple-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Vendors</p>
                            <p class="text-2xl font-bold text-gray-900" id="vendors">0</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-store text-orange-500 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Management Table -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">All Users</h3>
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Add New User
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="usersTableBody">
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>Loading users...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// User management functionality
document.addEventListener('DOMContentLoaded', function() {
    loadUserStats();
    loadUsers();

    // Auto-refresh every 30 seconds
    setInterval(() => {
        loadUserStats();
        loadUsers();
    }, 30000);
});

async function loadUserStats() {
    try {
        const res = await fetch('../includes/get_users.php', { credentials: 'same-origin' });
        const data = await res.json();
        if (!data.success) throw new Error(data.message || 'Failed to load users');
        const rows = data.data || [];
        const total = rows.length;
        const superAdmins = rows.filter(u => u.role === 'super_admin' || u.role === 'super-admin').length;
        const admins = rows.filter(u => ['admin','user_admin'].includes(u.role)).length;
        const vendors = rows.filter(u => u.role === 'vendor').length;
        document.getElementById('totalUsers').textContent = String(total);
        document.getElementById('superAdmins').textContent = String(superAdmins);
        document.getElementById('admins').textContent = String(admins);
        document.getElementById('vendors').textContent = String(vendors);
    } catch (error) {
        console.error('Error loading user stats:', error);
    }
}

async function loadUsers() {
    try {
        const tbody = document.getElementById('usersTableBody');
        tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500"><i class=\"fas fa-spinner fa-spin mr-2\"></i>Loading...</td></tr>`;
        const res = await fetch('../includes/get_users.php', { credentials: 'same-origin' });
        const data = await res.json();
        if (!data.success) throw new Error(data.message || 'Failed to load users');
        const rows = data.data || [];
        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No users found</td></tr>`;
            return;
        }
        const roleLabel = r => (r || 'user').replace(/[_-]/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
        tbody.innerHTML = '';
        rows.forEach(u => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${u.full_name || ''}</div>
                            <div class="text-sm text-gray-500">${u.email || ''}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <select data-action="role" data-id="${u.id}" class="px-2 py-1 text-xs border border-gray-300 rounded">
                        ${['user','staff','vendor','user_admin','admin','super_admin'].map(r => `<option value="${r}" ${u.role===r?'selected':''}>${roleLabel(r)}</option>`).join('')}
                    </select>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                        Active
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${u.created_at ? new Date(u.created_at).toLocaleString() : ''}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button class="text-indigo-600 hover:text-indigo-900 mr-3" data-action="save-role" data-id="${u.id}">Save</button>
                </td>
            `;
            tbody.appendChild(tr);
        });

        // Delegate save role
        tbody.addEventListener('click', async (e) => {
            const btn = e.target.closest('button[data-action="save-role"]');
            if (!btn) return;
            const id = btn.getAttribute('data-id');
            const sel = tbody.querySelector(`select[data-action="role"][data-id="${id}"]`);
            if (!sel) return;
            try {
                const res = await fetch('../includes/update_user_role.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ user_id: Number(id), role: sel.value }) });
                const out = await res.json();
                if (!out.success) throw new Error(out.message || 'Failed to update role');
                showSuccess && showSuccess('Saved', 'User role updated');
                loadUserStats();
            } catch (err) {
                showError && showError('Error', err.message || 'Failed to update role');
            }
        }, { once: true });

    } catch (error) {
        console.error('Error loading users:', error);
        const tbody = document.getElementById('usersTableBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-red-500">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Error loading users
                </td>
            </tr>
        `;
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
