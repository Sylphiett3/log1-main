<?php
// assets/maintenance_modal.php
require_once __DIR__ . '/../../includes/auth.php';
if (!$auth->isLoggedIn()) exit;
?>

<div id="maintenanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900" id="maintenanceModalTitle">Schedule Maintenance</h3>
            <button onclick="closeMaintenanceModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="maintenanceForm">
            <!-- Maintenance form fields will go here -->
        </form>
    </div>
</div>
