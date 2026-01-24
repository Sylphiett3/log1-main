<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$full_name = $_SESSION['full_name'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'user';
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
                <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
                <p class="text-gray-600">Update your account information</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Details</h3>
                    <form id="profileForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="fullName" value="<?php echo htmlspecialchars($full_name); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <input type="text" value="<?php $__rl = $_SESSION['role'] ?? 'user'; echo ucwords(str_replace(['_','-'],' ', $__rl)); ?>" disabled class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-gray-600" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                                <input type="password" id="password" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                                <input type="password" id="confirmPassword" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">Save Changes</button>
                        </div>
                    </form>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Profile Summary</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between"><span class="text-gray-600">Name</span><span class="font-medium text-gray-900" id="summaryName"><?php echo htmlspecialchars($full_name); ?></span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600">Role</span><span class="font-medium text-gray-900"><?php $__rl = $_SESSION['role'] ?? 'user'; echo ucwords(str_replace(['_','-'],' ', $__rl)); ?></span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600">Email</span><span class="font-medium text-gray-900"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></span></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
const form = document.getElementById('profileForm');
form.addEventListener('submit', async function(e) {
  e.preventDefault();
  const payload = {
    full_name: document.getElementById('fullName').value.trim(),
    password: document.getElementById('password').value,
    confirm_password: document.getElementById('confirmPassword').value
  };
  try {
    const res = await fetch('includes/update_profile.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(payload) });
    const data = await res.json();
    if (!data.success) throw new Error(data.message || 'Update failed');
    document.getElementById('summaryName').textContent = payload.full_name;
    if (typeof showSuccess === 'function') showSuccess('Saved', 'Profile updated');
  } catch (err) {
    if (typeof showError === 'function') showError('Error', err.message);
  }
});
</script>
