<?php
if (!isset($_SESSION['user_id'])) {
    $is_in_modules = strpos($_SERVER['PHP_SELF'], '/modules/') !== false;
    $redirect = $is_in_modules ? '../login.php' : 'login.php';
    header("Location: $redirect");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
$page = $_GET['page'] ?? '';
$full_name = $_SESSION['full_name'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'user';

// Determine the current path level (root or modules)
$is_in_modules = strpos($_SERVER['PHP_SELF'], '/modules/') !== false;
$path_prefix = $is_in_modules ? '../' : '';

// Role-based menu visibility
$show_admin_menu = in_array($user_role, ['admin', 'super-admin', 'user_admin', 'super_admin']);
$show_super_admin_menu = in_array($user_role, ['super-admin', 'super_admin', 'user_admin']);
$show_vendor_menu = $user_role === 'vendor';
?>
<!-- Sidebar -->
<aside id="sidebar" class="w-60 bg-gradient-to-b from-gray-900 to-red-600 text-white h-screen fixed transition-custom z-50 shadow-2xl shadow-red-500/10 flex flex-col overflow-hidden">
    <div class="flex items-center justify-center h-16 bg-red-500 transition-custom shadow-lg shadow-red-500/20">
        <div class="flex items-center gap-2.5 text-white font-bold text-lg tracking-wide transition-custom">
            <img src="<?php echo $path_prefix; ?>assets/Logo.png" alt="LOGISTIC 1" class="w-8 h-8 rounded-lg shadow-lg bg-white object-contain" />
            <span class="sidebar-text">NEXTGEN-MMS</span>
        </div>
    </div>
    <div class="flex-1 py-5 overflow-y-auto transition-custom">
        <!-- Main Section -->
        <div class="px-5 py-2 text-xs uppercase text-gray-300 tracking-wide font-semibold menu-label">Main</div>
        <a href="<?php echo $path_prefix; ?>index.php" class="flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 <?php echo $current_page == 'index.php' && !$is_in_modules ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
            <i class="fas fa-home w-5 text-center text-lg"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <!-- Smart Warehousing Module -->
        <div class="module-dropdown">
            <a href="#" class="module-toggle flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 cursor-pointer <?php echo strpos($current_page, 'smart_warehousing') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
                <i class="fas fa-warehouse w-5 text-center text-lg"></i>
                <span class="menu-text flex-1">Smart Warehousing</span>
                <i class="fas fa-chevron-down text-xs transition-transform dropdown-arrow"></i>
            </a>
            <div class="module-submenu hidden pl-4">
                <a href="<?php echo $path_prefix; ?>modules/smart_warehousing.php?page=inventory" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'inventory' && strpos($current_page, 'smart_warehousing') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-boxes w-4 text-center"></i>
                    <span>Inventory Management</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/smart_warehousing.php?page=storage" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'storage' && strpos($current_page, 'smart_warehousing') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-pallet w-4 text-center"></i>
                    <span>Storage Optimization</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/smart_warehousing.php?page=tracking" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'tracking' && strpos($current_page, 'smart_warehousing') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-map-marker-alt w-4 text-center"></i>
                    <span>Real-time Tracking</span>
                </a>
            </div>
        </div>

        <!-- Procurement & Sourcing Module -->
        <div class="module-dropdown">
            <a href="#" class="module-toggle flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 cursor-pointer <?php echo strpos($current_page, 'procurement_sourcing') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
                <i class="fas fa-shopping-cart w-5 text-center text-lg"></i>
                <span class="menu-text flex-1">Procurement & Sourcing</span>
                <i class="fas fa-chevron-down text-xs transition-transform dropdown-arrow"></i>
            </a>
            <div class="module-submenu hidden pl-4">
                <a href="<?php echo $path_prefix; ?>modules/procurement_sourcing.php?page=vendors" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'vendors' && strpos($current_page, 'procurement_sourcing') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-handshake w-4 text-center"></i>
                    <span>Vendor Management</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/procurement_sourcing.php?page=requests" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'requests' && strpos($current_page, 'procurement_sourcing') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-clipboard-list w-4 text-center"></i>
                    <span>Purchase Requests</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/procurement_sourcing.php?page=orders" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'orders' && strpos($current_page, 'procurement_sourcing') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-file-invoice w-4 text-center"></i>
                    <span>Purchase Orders</span>
                </a>
            </div>
        </div>

        <!-- Project Logistic Tracker Module -->
        <div class="module-dropdown">
            <a href="#" class="module-toggle flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 cursor-pointer <?php echo strpos($current_page, 'project_logistic_tracker') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
                <i class="fas fa-truck w-5 text-center text-lg"></i>
                <span class="menu-text flex-1">Project Logistic Tracker</span>
                <i class="fas fa-chevron-down text-xs transition-transform dropdown-arrow"></i>
            </a>
            <div class="module-submenu hidden pl-4">
                <a href="<?php echo $path_prefix; ?>modules/project_logistic_tracker.php?page=projects" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'projects' && strpos($current_page, 'project_logistic_tracker') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-project-diagram w-4 text-center"></i>
                    <span>Project Management</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/project_logistic_tracker.php?page=shipments" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'shipments' && strpos($current_page, 'project_logistic_tracker') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-shipping-fast w-4 text-center"></i>
                    <span>Shipment Tracking</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/project_logistic_tracker.php?page=routes" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'routes' && strpos($current_page, 'project_logistic_tracker') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-route w-4 text-center"></i>
                    <span>Route Optimization</span>
                </a>
            </div>
        </div>

        <!-- Management Section -->
        <div class="px-5 py-2 text-xs uppercase text-gray-300 tracking-wide font-semibold menu-label mt-4">Management</div>

        <!-- User Management (Super Admin Only) -->
        <?php if ($show_super_admin_menu): ?>
        <a href="<?php echo $path_prefix; ?>modules/user_management.php" class="flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 <?php echo strpos($current_page, 'user_management') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
            <i class="fas fa-users-cog w-5 text-center text-lg"></i>
            <span class="menu-text">User Management</span>
        </a>
        <?php endif; ?>

        <!-- Audit Logs (Super Admin Only) -->
        <?php if ($show_super_admin_menu): ?>
        <a href="<?php echo $path_prefix; ?>audit_logs.php" class="flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 <?php echo strpos($current_page, 'audit_logs') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
            <i class="fas fa-history w-5 text-center text-lg"></i>
            <span class="menu-text">Audit Logs</span>
        </a>
        <?php endif; ?>

        <!-- Vendor Dashboard (Vendor Only) -->
        <?php if ($show_vendor_menu): ?>
        <a href="<?php echo $path_prefix; ?>modules/vendor_dashboard.php" class="flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 <?php echo strpos($current_page, 'vendor_dashboard') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
            <i class="fas fa-store w-5 text-center text-lg"></i>
            <span class="menu-text">Vendor Dashboard</span>
        </a>
        <?php endif; ?>

        <!-- Asset Lifecycle Maintenance Module (Admin+ Only) -->
        <?php if ($show_admin_menu): ?>
        <div class="module-dropdown">
            <a href="#" class="module-toggle flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 cursor-pointer <?php echo strpos($current_page, 'asset_lifecycle_maintenance') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
                <i class="fas fa-cogs w-5 text-center text-lg"></i>
                <span class="menu-text flex-1">Asset Management</span>
                <i class="fas fa-chevron-down text-xs transition-transform dropdown-arrow"></i>
            </a>
            <div class="module-submenu hidden pl-4">
                <a href="<?php echo $path_prefix; ?>modules/asset_lifecycle_maintenance.php?page=register" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'register' && strpos($current_page, 'asset_lifecycle_maintenance') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-clipboard-check w-4 text-center"></i>
                    <span>Asset Register</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/asset_lifecycle_maintenance.php?page=maintenance" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'maintenance' && strpos($current_page, 'asset_lifecycle_maintenance') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-tools w-4 text-center"></i>
                    <span>Maintenance Schedule</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/asset_lifecycle_maintenance.php?page=lifecycle" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'lifecycle' && strpos($current_page, 'asset_lifecycle_maintenance') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-recycle w-4 text-center"></i>
                    <span>Lifecycle Tracking</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/asset_lifecycle_maintenance.php?page=depreciation" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'depreciation' && strpos($current_page, 'asset_lifecycle_maintenance') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-chart-line w-4 text-center"></i>
                    <span>Depreciation Calculator</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Document Tracking Module (Admin+ Only) -->
        <?php if ($show_admin_menu): ?>
        <div class="module-dropdown">
            <a href="#" class="module-toggle flex items-center gap-3 px-5 py-3 mx-2 text-white no-underline transition-custom rounded-xl font-medium text-base opacity-90 hover:bg-red-500/25 hover:text-red-500 hover:opacity-100 hover:shadow-lg hover:shadow-red-500/10 cursor-pointer <?php echo strpos($current_page, 'document_tracking_logistic_record') !== false ? 'bg-red-500/25 text-red-500 opacity-100 shadow-lg shadow-red-500/10' : ''; ?>">
                <i class="fas fa-file-alt w-5 text-center text-lg"></i>
                <span class="menu-text flex-1">Document Tracking</span>
                <i class="fas fa-chevron-down text-xs transition-transform dropdown-arrow"></i>
            </a>
            <div class="module-submenu hidden pl-4">
                <a href="<?php echo $path_prefix; ?>modules/document_tracking_logistic_record.php?page=documents" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'documents' && strpos($current_page, 'document_tracking_logistic_record') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-folder w-4 text-center"></i>
                    <span>Document Management</span>
                </a>
                <a href="<?php echo $path_prefix; ?>modules/document_tracking_logistic_record.php?page=version" class="flex items-center gap-3 px-5 py-2 text-gray-200 no-underline transition-custom rounded-lg text-sm hover:bg-red-500/20 hover:text-white <?php echo ($page == 'version' && strpos($current_page, 'document_tracking_logistic_record') !== false) ? 'bg-red-500/20 text-white' : ''; ?>">
                    <i class="fas fa-code-branch w-4 text-center"></i>
                    <span>Version Control</span>
                </a>

            </div>
        </div>
        <?php endif; ?>
    </div>
</aside>
