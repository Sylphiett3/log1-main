<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$fetchColumnSafe = function (PDO $pdo, string $sql, $default = 0) {
    try {
        $stmt = $pdo->query($sql);
        if ($stmt === false) {
            return $default;
        }
        $value = $stmt->fetchColumn();
        return $value !== false ? $value : $default;
    } catch (PDOException $e) {
        return $default;
    }
};

$user_role = $_SESSION['role'] ?? 'user';

// Role-based dashboard content
$show_advanced_analytics = in_array($user_role, ['admin', 'super-admin', 'user_admin', 'super_admin']);
$show_vendor_features = $user_role === 'vendor';
$show_basic_dashboard = in_array($user_role, ['user', 'staff']);
$total_inventory = $fetchColumnSafe($pdo, "SELECT COUNT(*) FROM logistic_smart_warehousing.inventory");
$total_projects = $fetchColumnSafe($pdo, "SELECT COUNT(*) FROM logistic_project_logistic_tracker.projects");
$active_projects = $fetchColumnSafe($pdo, "SELECT COUNT(*) FROM logistic_project_logistic_tracker.projects WHERE status = 'in_progress'");
$total_vendors = $fetchColumnSafe($pdo, "SELECT COUNT(*) FROM logistic_procurement_sourcing.vendors");
$total_assets = $fetchColumnSafe($pdo, "SELECT COUNT(*) FROM logistic_asset_management.assets");

// Calculate total inventory value
$inventory_value = $fetchColumnSafe($pdo, "SELECT SUM(quantity * unit_price) FROM logistic_smart_warehousing.inventory");
$inventory_value = $inventory_value ?: 0;
?>
<?php include 'includes/header.php'; ?>

<div class="flex min-h-screen">
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <!-- Navbar -->
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 border-none cursor-pointer text-white rounded-lg flex items-center justify-center transition-custom hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
               
            </div>
            
<script>
// Initialize chart instances
let inventoryChartInstance = null;
let projectChartInstance = null;
let assetChartInstance = null;
let activityChartInstance = null;
let vendorChartInstance = null;
</script>
            <?php include 'includes/navbar_user.php'; ?>
        </nav>

        <!-- Dashboard Content -->
        <main class="flex-1 p-6">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Welcome back, <?php echo htmlspecialchars($full_name); ?>! 👋
                </h1>
                <p class="text-gray-600">
                    <?php
                    switch($user_role) {
                        case 'super-admin':
                            echo "Super Administrator Dashboard - Full system access and user management";
                            break;
                        case 'admin':
                            echo "Administrator Dashboard - Manage operations and view analytics";
                            break;
                        case 'vendor':
                            echo "Vendor Dashboard - Manage your products and track orders";
                            break;
                        default:
                            echo "Your personal dashboard - View your activities and data";
                    }
                    ?>
                </p>
            </div>

            <?php if ($show_basic_dashboard): ?>
            <!-- Basic User Dashboard -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">My Projects</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $total_projects; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-project-diagram text-blue-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Active Tasks</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $active_projects; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tasks text-green-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Notifications</p>
                            <p class="text-2xl font-bold text-gray-900">3</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-bell text-purple-500 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div id="invCatChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Inventory by Category</h3>
                    </div>
                    <div class="relative">
                        <canvas id="invCatChart" height="140"></canvas>
                    </div>
                </div>

                <div id="projStatusChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Project Status</h3>
                    </div>
                    <div class="relative">
                        <canvas id="projStatusChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div id="assetTypeChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Asset Value by Type</h3>
                    </div>
                    <div class="relative">
                        <canvas id="assetTypeChart" height="140"></canvas>
                    </div>
                </div>

                <div id="monthlyActivityChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Inventory Activity (6 months)</h3>
                    </div>
                    <div class="relative">
                        <canvas id="monthlyActivityChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 mb-8">
                <div id="vendorPerfChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Top Vendors by Orders</h3>
                    </div>
                    <div class="relative">
                        <canvas id="vendorPerfChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Activities for Basic Users -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activities</h3>
                <div class="space-y-3">
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-project-diagram text-blue-500 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Project "Warehouse Expansion" updated</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Task completed: Inventory audit</p>
                            <p class="text-xs text-gray-500">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($show_vendor_features): ?>
            <!-- Vendor Dashboard Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">My Products</p>
                            <p class="text-2xl font-bold text-gray-900">12</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-box text-green-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Orders This Month</p>
                            <p class="text-2xl font-bold text-gray-900">48</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Revenue</p>
                            <p class="text-2xl font-bold text-gray-900">₱156,000</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-peso-sign text-purple-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Rating</p>
                            <p class="text-2xl font-bold text-gray-900">4.8</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-star text-orange-500 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendor Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button class="p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 hover:bg-green-100 transition-colors">
                            <i class="fas fa-plus mb-2 block text-xl"></i>
                            Add Product
                        </button>
                        <button class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-blue-700 hover:bg-blue-100 transition-colors">
                            <i class="fas fa-eye mb-2 block text-xl"></i>
                            View Orders
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Orders</h3>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700">Order #12345</span>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Completed</span>
                        </div>
                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700">Order #12344</span>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Processing</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($show_advanced_analytics): ?>
            <!-- Admin/Super Admin Dashboard (existing content) -->
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Inventory Items</p>
                            <p id="cardInvCount" class="text-2xl font-bold text-gray-900"><?php echo $total_inventory; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-boxes text-red-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 5% from last month
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Projects</p>
                            <p id="cardProjectCount" class="text-2xl font-bold text-gray-900"><?php echo $total_projects; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-project-diagram text-blue-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium">Active: <span id="cardProjectActive"><?php echo $active_projects; ?></span></span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Vendor Partners</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo $total_vendors; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-handshake text-green-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-yellow-600 font-medium flex items-center">
                            <i class="fas fa-equals mr-1"></i> No change
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Assets</p>
                            <p id="cardAssetCount" class="text-2xl font-bold text-gray-900"><?php echo $total_assets; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-cogs text-purple-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 3% from last month
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div id="invCatChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Inventory by Category</h3>
                    </div>
                    <div class="relative">
                        <canvas id="invCatChart" height="140"></canvas>
                    </div>
                </div>

                <div id="projStatusChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Project Status</h3>
                    </div>
                    <div class="relative">
                        <canvas id="projStatusChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div id="assetTypeChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Asset Value by Type</h3>
                    </div>
                    <div class="relative">
                        <canvas id="assetTypeChart" height="140"></canvas>
                    </div>
                </div>

                <div id="monthlyActivityChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Inventory Activity (6 months)</h3>
                    </div>
                    <div class="relative">
                        <canvas id="monthlyActivityChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 mb-8">
                <div id="vendorPerfChartBox" class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Top Vendors by Orders</h3>
                    </div>
                    <div class="relative">
                        <canvas id="vendorPerfChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Shipments Section -->
            <div class="grid grid-cols-1 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Shipments</h3>
                    </div>
                    <div class="relative">
                        <div id="shipmentsLoading" class="hidden absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center rounded-lg z-10">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-circle-notch fa-spin text-2xl text-red-500 mb-2"></i>
                                <span class="text-sm text-gray-600">Loading shipments...</span>
                            </div>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tracking #</th>
                                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ETA</th>
                                    </tr>
                                </thead>
                                <tbody id="homeShipmentsTbody" class="bg-white divide-y divide-gray-200">
                                    <!-- filled by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php endif; ?>

<script>
// Analytics charts loader
async function loadDashboardCharts() {
  try {
    const ids = ['invCatChartBox','projStatusChartBox','assetTypeChartBox','monthlyActivityChartBox','vendorPerfChartBox'];
    ids.forEach(id => { if (typeof showChartLoading === 'function') showChartLoading(id); });

    const res = await fetch('includes/get_dashboard_graph_data.php', { credentials: 'same-origin' });
    const result = await res.json();
    if (!result || !result.success) throw new Error('Failed to load analytics');
    const d = result.data || {};

    // 1) Inventory by Category (Bar + Line)
    (function() {
      const el = document.getElementById('invCatChart');
      if (!el) return;
      const labels = (d.inventory_by_category?.labels || []);
      const values = (d.inventory_by_category?.values || []).map(v => Number(v || 0));
      const counts = (d.inventory_by_category?.counts || []).map(v => Number(v || 0));
      const ctx = el.getContext('2d');
      const data = { labels, datasets: [
        { type: 'bar', label: 'Total Value (₱)', data: values, borderWidth: 1, backgroundColor: 'rgba(230,57,70,0.3)', borderColor: 'rgba(230,57,70,0.9)', yAxisID: 'y' },
        { type: 'line', label: 'Items', data: counts, borderWidth: 2, borderColor: 'rgba(69,123,157,0.9)', backgroundColor: 'rgba(69,123,157,0.15)', fill: true, tension: 0.3, yAxisID: 'y1' }
      ]};
      const options = { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { callback: v => v.toLocaleString() } }, y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } } }, plugins: { legend: { position: 'top' } } };
      if (window.inventoryChartInstance) { window.inventoryChartInstance.data = data; window.inventoryChartInstance.options = options; window.inventoryChartInstance.update(); }
      else { window.inventoryChartInstance = new Chart(ctx, { type: 'bar', data, options }); }
      if (typeof hideChartLoading === 'function') hideChartLoading('invCatChartBox');
    })();

    // 2) Project Status (Doughnut)
    (function() {
      const el = document.getElementById('projStatusChart');
      if (!el) return;
      const labels = d.project_status?.labels || [];
      const counts = (d.project_status?.counts || []).map(v => Number(v || 0));
      const colors = labels.map((_, i) => ['#EF4444','#10B981','#3B82F6','#F59E0B','#8B5CF6','#14B8A6'][i % 6]);
      const ctx = el.getContext('2d');
      const data = { labels, datasets: [{ data: counts, backgroundColor: colors, borderWidth: 1 }] };
      const options = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } };
      if (window.projectChartInstance) { window.projectChartInstance.data = data; window.projectChartInstance.options = options; window.projectChartInstance.update(); }
      else { window.projectChartInstance = new Chart(ctx, { type: 'doughnut', data, options }); }
      if (typeof hideChartLoading === 'function') hideChartLoading('projStatusChartBox');
    })();

    // 3) Asset Value by Type (Area Line)
    (function() {
      const el = document.getElementById('assetTypeChart');
      if (!el) return;
      const labels = d.asset_by_type?.labels || [];
      const values = (d.asset_by_type?.values || []).map(v => Number(v || 0));
      const ctx = el.getContext('2d');
      const data = { labels, datasets: [{ label: 'Total Value (₱)', data: values, borderColor: 'rgba(139,92,246,0.9)', backgroundColor: 'rgba(139,92,246,0.15)', fill: true, tension: 0.35 }] };
      const options = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } };
      if (window.assetChartInstance) { window.assetChartInstance.data = data; window.assetChartInstance.options = options; window.assetChartInstance.update(); }
      else { window.assetChartInstance = new Chart(ctx, { type: 'line', data, options }); }
      if (typeof hideChartLoading === 'function') hideChartLoading('assetTypeChartBox');
    })();

    // 4) Monthly Inventory Activity (Combo)
    (function() {
      const el = document.getElementById('monthlyActivityChart');
      if (!el) return;
      const labels = d.monthly_activity?.labels || [];
      const additions = (d.monthly_activity?.additions || []).map(v => Number(v || 0));
      const quantities = (d.monthly_activity?.quantities || []).map(v => Number(v || 0));
      const ctx = el.getContext('2d');
      const data = { labels, datasets: [
        { type: 'bar', label: 'Additions', data: additions, backgroundColor: 'rgba(59,130,246,0.35)', borderColor: 'rgba(59,130,246,0.9)', borderWidth: 1, yAxisID: 'y' },
        { type: 'line', label: 'Quantity Added', data: quantities, borderColor: 'rgba(16,185,129,0.9)', backgroundColor: 'rgba(16,185,129,0.15)', tension: 0.3, fill: true, yAxisID: 'y1' }
      ]};
      const options = { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true }, y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } } }, plugins: { legend: { position: 'top' } } };
      if (window.activityChartInstance) { window.activityChartInstance.data = data; window.activityChartInstance.options = options; window.activityChartInstance.update(); }
      else { window.activityChartInstance = new Chart(ctx, { type: 'bar', data, options }); }
      if (typeof hideChartLoading === 'function') hideChartLoading('monthlyActivityChartBox');
    })();

    // 5) Vendor Performance (Horizontal Bar)
    (function() {
      const el = document.getElementById('vendorPerfChart');
      if (!el) return;
      const labels = d.vendor_performance?.labels || [];
      const counts = (d.vendor_performance?.order_counts || []).map(v => Number(v || 0));
      const ctx = el.getContext('2d');
      const data = { labels, datasets: [{ label: 'Orders', data: counts, backgroundColor: 'rgba(234,88,12,0.35)', borderColor: 'rgba(234,88,12,0.9)', borderWidth: 1 }] };
      const options = { indexAxis: 'y', responsive: true, maintainAspectRatio: false, scales: { x: { beginAtZero: true } }, plugins: { legend: { display: false } } };
      if (window.vendorChartInstance) { window.vendorChartInstance.data = data; window.vendorChartInstance.options = options; window.vendorChartInstance.update(); }
      else { window.vendorChartInstance = new Chart(ctx, { type: 'bar', data, options }); }
      if (typeof hideChartLoading === 'function') hideChartLoading('vendorPerfChartBox');
    })();

  } catch (err) {
    console.error('Error loading dashboard charts:', err);
    ['invCatChartBox','projStatusChartBox','assetTypeChartBox','monthlyActivityChartBox','vendorPerfChartBox'].forEach(id => { if (typeof hideChartLoading === 'function') hideChartLoading(id); });
  }
}

// Dashboard live refresh
async function refreshInventoryCard() {
  try {
    const res = await fetch('includes/get_inventory.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) return;
    const rows = data.data || [];
    // Count and value
    const count = rows.length;
    let value = 0;
    rows.forEach(r => { value += (parseFloat(r.unit_price || 0) * parseInt(r.quantity || 0, 10)); });
    const countEl = document.getElementById('cardInvCount');
    const valEl = document.getElementById('cardInvValue');
    if (countEl) countEl.textContent = count.toLocaleString();
    if (valEl) valEl.textContent = (value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  } catch (error) {
    console.error('Error refreshing inventory card:', error);
  }
}

async function refreshAssetCard() {
  try {
    const res = await fetch('includes/get_asset_stats.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) return;
    const stats = data.data || {};
    const totalEl = document.getElementById('cardAssetCount');
    if (totalEl) totalEl.textContent = parseInt(stats.total_assets || 0, 10).toLocaleString();
  } catch (error) {
    console.error('Error refreshing asset card:', error);
  }
}

function badge(status) {
  const map = { processing: ['yellow','Processing'], in_transit: ['green','In Transit'], delivered: ['purple','Delivered'], delayed: ['red','Delayed'] };
  return map[status] || ['gray', status || 'Unknown'];
}

function getStatusBadge(status) {
  const map = { processing: ['yellow','Processing'], in_transit: ['green','In Transit'], delivered: ['purple','Delivered'], delayed: ['red','Delayed'] };
  return map[status] || ['gray', status || 'Unknown'];
}

function formatDate(dateString) {
  if (!dateString || dateString === '0000-00-00 00:00:00') return 'N/A';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

async function refreshProjectCard() {
  try {
    const res = await fetch('includes/get_project_stats.php', { credentials: 'same-origin' });
    const data = await res.json();
    if (!data.success) return;
    const stats = data.data || {};
    const totalEl = document.getElementById('cardProjectCount');
    const activeEl = document.getElementById('cardProjectActive');
    if (totalEl) totalEl.textContent = parseInt(stats.total_projects || 0, 10).toLocaleString();
    if (activeEl) activeEl.textContent = parseInt(stats.active_projects || 0, 10).toLocaleString();
  } catch (error) {
    console.error('Error refreshing project card:', error);
  }
}

async function refreshRecentShipments() {
    const tbody = document.getElementById('homeShipmentsTbody');
    const loadingOverlay = document.getElementById('shipmentsLoading');
    if (!tbody || !loadingOverlay) return;

    // Show loading overlay
    loadingOverlay.classList.remove('hidden');

    try {
        const response = await fetch('includes/get_tracking.php');
        const result = await response.json();

        if (!result.success || !result.data || result.data.length === 0) {
            throw new Error('No shipment data available');
        }

        tbody.innerHTML = '';

        result.data.forEach(shipment => {
            const [color, label] = getStatusBadge(shipment.status);
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50 transition-colors';
            tr.innerHTML = `
                <td class="px-5 py-4 text-sm font-medium text-gray-900">${shipment.tracking_id || 'N/A'}</td>
                <td class="px-5 py-4">
                    <span class="px-3 py-1.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800">
                        ${label}
                    </span>
                </td>
                <td class="px-5 py-4 text-sm text-gray-700">${shipment.current_location || 'N/A'}</td>
                <td class="px-5 py-4 text-sm text-gray-700">${formatDate(shipment.estimated_arrival)}</td>
            `;
            tbody.appendChild(tr);
        });

    } catch (error) {
        console.error('Error loading shipments:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                    <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i> 
                    <span class="font-medium">No shipment data available</span>
                </td>
            </tr>
        `;
    } finally {
        // Hide loading overlay
        loadingOverlay.classList.add('hidden');
    }
}

function refreshDashboard() {
  refreshInventoryCard();
  refreshProjectCard();
  refreshAssetCard();
  refreshRecentShipments();
  loadDashboardCharts();
}

// Initial load + auto-refresh every 30s
refreshDashboard();
if (typeof autoRefresh === 'function') {
  autoRefresh(refreshDashboard, 30000);
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    stopGPSTracking();
});

</script>

<?php require_once 'includes/footer.php'; ?>