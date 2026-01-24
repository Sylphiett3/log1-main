<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$full_name = $_SESSION['full_name'] ?? 'User';
include __DIR__ . '/includes/header.php';
?>
<div class="flex min-h-screen">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 border-none cursor-pointer text-white rounded-lg flex items-center justify-center transition-custom hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <?php include __DIR__ . '/includes/navbar_user.php'; ?>
        </nav>
        <main class="flex-1 p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
                <p class="text-gray-600">Personalize your experience</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Preferences</h3>
                    <form id="settingsForm" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-sm text-gray-700">Enable Notifications</label>
                            <input type="checkbox" id="notifications" class="w-5 h-5 text-red-500 rounded focus:ring-red-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dashboard Refresh (minutes)</label>
                            <input type="number" id="refresh" min="1" value="2" class="w-32 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Default Module</label>
                            <select id="defaultModule" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500">
                                <option value="dashboard">Dashboard</option>
                                <option value="smart_warehousing">Smart Warehousing</option>
                                <option value="procurement">Procurement & Sourcing</option>
                                <option value="project">Project Logistic Tracker</option>
                                <option value="assets">Asset Management</option>
                                <option value="documents">Document Tracking</option>
                            </select>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">Save Settings</button>
                        </div>
                    </form>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Security</h3>
                    <p class="text-sm text-gray-600">Two-factor authentication is handled during login. Keep your email accessible to receive codes.</p>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
(async function loadSettings(){
  try {
    const res = await fetch('includes/update_settings.php?action=get', { credentials: 'same-origin' });
    const data = await res.json();
    if (data && data.success && data.data) {
      document.getElementById('notifications').checked = !!data.data.notifications;
      document.getElementById('refresh').value = parseInt(data.data.refresh || 2, 10);
      document.getElementById('defaultModule').value = data.data.defaultModule || 'dashboard';
    }
  } catch {}
})();

document.getElementById('settingsForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const payload = {
    notifications: document.getElementById('notifications').checked ? 1 : 0,
    refresh: parseInt(document.getElementById('refresh').value || '2', 10),
    defaultModule: document.getElementById('defaultModule').value
  };
  try {
    const res = await fetch('includes/update_settings.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(payload) });
    const out = await res.json();
    if (!out.success) throw new Error(out.message || 'Failed to save');
    showSuccess && showSuccess('Saved', 'Settings saved');
  } catch (err) {
    showError && showError('Error', err.message || 'Failed to save settings');
  }
});
</script>
