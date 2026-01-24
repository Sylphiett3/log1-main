<?php
$is_in_modules = strpos($_SERVER['PHP_SELF'], '/modules/') !== false;
$path_prefix = $is_in_modules ? '../' : '';
$full_name = $_SESSION['full_name'] ?? 'User';
?>

<div class="flex items-center gap-4">
    <!-- 🔔 Notifications -->
    <div class="relative w-8 h-8 text-red-700 text-lg cursor-pointer transition-custom rounded-lg bg-gray-100 flex items-center justify-center hover:text-red-500 hover:bg-red-50">
        <i class="far fa-bell"></i>
        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-4 h-4 rounded-full flex items-center justify-center font-bold border-2 border-white shadow-md shadow-red-500/50">3</span>
    </div>

    <!-- ✉️ Messages -->
    <div class="relative w-8 h-8 text-red-700 text-lg cursor-pointer transition-custom rounded-lg bg-gray-100 flex items-center justify-center hover:text-red-500 hover:bg-red-50">
        <i class="far fa-envelope"></i>
        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-4 h-4 rounded-full flex items-center justify-center font-bold border-2 border-white shadow-md shadow-red-500/50">5</span>
    </div>

    <!-- 👤 User Menu -->
    <div class="relative">
        <div id="user-menu-toggle" class="dropdown-toggle flex items-center gap-2 cursor-pointer transition-custom rounded-lg bg-gray-100 p-1 hover:bg-red-50"
            data-dropdown-toggle="user-menu" role="button" aria-haspopup="true" aria-expanded="false">
            <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-red-500 to-blue-500 flex items-center justify-center text-white font-semibold text-sm shadow-md shadow-red-500/30">
                <?php echo strtoupper(substr($full_name, 0, 2)); ?>
            </div>
            <div class="user-info hidden md:flex flex-col">
                <div class="font-semibold text-sm text-gray-900"><?php echo htmlspecialchars($full_name); ?></div>
                <div class="text-xs text-gray-500">
                    <?php 
                        $__rl = $_SESSION['role'] ?? 'user'; 
                        echo ucwords(str_replace(['_','-'],' ', $__rl)); 
                    ?>
                </div>
            </div>
            <i id="user-menu-arrow" class="fas fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
        </div>

        <!-- Dropdown -->
        <ul id="user-menu" class="dropdown-enter absolute right-0 top-full bg-white rounded-xl shadow-2xl border border-gray-200 w-44 py-1 z-50 hidden overflow-hidden"
            data-dropdown-menu="user-menu">
            <li><a href="<?php echo $path_prefix; ?>profile.php" class="flex items-center gap-2 px-4 py-2 text-gray-700 transition hover:bg-red-50 hover:text-red-500 text-sm"><i class="fas fa-user w-4 text-gray-500"></i> Profile</a></li>
            <li><a href="<?php echo $path_prefix; ?>settings.php" class="flex items-center gap-2 px-4 py-2 text-gray-700 transition hover:bg-red-50 hover:text-red-500 text-sm"><i class="fas fa-cog w-4 text-gray-500"></i> Settings</a></li>
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['super-admin','super_admin','user_admin'], true)): ?>
                <li><a href="<?php echo $path_prefix; ?>modules/user_management.php" class="flex items-center gap-2 px-4 py-2 text-gray-700 transition hover:bg-red-50 hover:text-red-500 text-sm"><i class="fas fa-users-cog w-4 text-gray-500"></i> Admin Users</a></li>
            <?php endif; ?>
            <li><hr class="my-1 border-gray-200"></li>
            <li>
                <!-- ✅ CSRF-Protected Logout -->
                <form id="logoutForm" action="<?php echo $path_prefix; ?>logout.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(function_exists('get_csrf_token') ? get_csrf_token() : ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-gray-700 text-sm hover:bg-red-50 hover:text-red-500 transition">
                        <i class="fas fa-sign-out-alt w-4 text-gray-500"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
