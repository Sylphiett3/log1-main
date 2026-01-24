<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$user_role = $_SESSION['role'] ?? 'user';
$full_name = $_SESSION['full_name'] ?? 'User';

if ($user_role !== 'vendor') {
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

        <!-- Vendor Dashboard Content -->
        <main class="flex-1 p-6">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome back, <?php echo htmlspecialchars($full_name); ?>! 👋</h1>
                <p class="text-gray-600">Vendor Dashboard - Manage your products and orders</p>
            </div>

            <!-- Vendor Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">My Products</p>
                            <p class="text-2xl font-bold text-gray-900" id="vendorProductsCount">0</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-box text-green-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> Active listings
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Orders</p>
                            <p class="text-2xl font-bold text-gray-900" id="vendorOrdersCount">0</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium">This month</span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Revenue</p>
                            <p class="text-2xl font-bold text-gray-900" id="vendorRevenue">₱0.00</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-peso-sign text-purple-500 text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> +12% from last month
                        </span>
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
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-green-600 font-medium">Excellent</span>
                    </div>
                </div>
            </div>

            <!-- Vendor Management Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Product Management -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">My Products</h3>
                        <button class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add Product
                        </button>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Premium Office Chairs</p>
                                <p class="text-sm text-gray-600">50 units available</p>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">LED Desk Lamps</p>
                                <p class="text-sm text-gray-600">25 units available</p>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Active</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                        <a href="#" class="text-green-500 text-sm font-medium hover:text-green-600">View All</a>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Order #12345</p>
                                <p class="text-sm text-gray-600">ABC Company - 10 chairs</p>
                            </div>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">Processing</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Order #12344</p>
                                <p class="text-sm text-gray-600">XYZ Corp - 5 lamps</p>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Shipped</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendor Analytics -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Sales Analytics</h3>
                    <select class="text-sm px-3 py-1.5 border border-gray-300 rounded-lg">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 3 months</option>
                    </select>
                </div>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <p class="text-gray-500">📊 Sales chart will be displayed here</p>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Vendor dashboard specific functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load vendor stats
    loadVendorStats();

    // Auto-refresh every 30 seconds
    setInterval(loadVendorStats, 30000);
});

async function loadVendorStats() {
    try {
        // Simulate API calls for vendor data
        // In real implementation, these would be actual API endpoints
        document.getElementById('vendorProductsCount').textContent = '12';
        document.getElementById('vendorOrdersCount').textContent = '48';
        document.getElementById('vendorRevenue').textContent = '₱156,000.00';

    } catch (error) {
        console.error('Error loading vendor stats:', error);
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
