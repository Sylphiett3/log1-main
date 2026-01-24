<?php // Server-side actions are handled in modules/procurement_sourcing.php ?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Purchase Requests Management</h2>
        <p class="text-gray-600 mt-2">Review and approve purchase requests from various departments</p>
    </div>
    <div class="flex space-x-4">
        <button onclick="location.reload()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
        </button>
        <?php if ($canEdit): ?>
        <button onclick="openAddRequestModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>Add Request
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Request Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <?php
    try {
        $totalRequests = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_requests")->fetchColumn() ?? 0;
        $pendingRequests = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_requests WHERE status='pending'")->fetchColumn() ?? 0;
        $approvedRequests = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_requests WHERE status='approved'")->fetchColumn() ?? 0;
        $rejectedRequests = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_requests WHERE status='rejected'")->fetchColumn() ?? 0;
    } catch (PDOException $e) {
        $totalRequests = $pendingRequests = $approvedRequests = $rejectedRequests = 0;
    }
    ?>
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Total Requests</p>
                <p class="text-2xl font-bold text-blue-900"><?php echo $totalRequests; ?></p>
            </div>
            <i class="fas fa-clipboard-list text-blue-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-yellow-600">Pending</p>
                <p class="text-2xl font-bold text-yellow-900"><?php echo $pendingRequests; ?></p>
            </div>
            <i class="fas fa-clock text-yellow-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-600">Approved</p>
                <p class="text-2xl font-bold text-green-900"><?php echo $approvedRequests; ?></p>
            </div>
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-red-600">Rejected</p>
                <p class="text-2xl font-bold text-red-900"><?php echo $rejectedRequests; ?></p>
            </div>
            <i class="fas fa-times-circle text-red-500 text-xl"></i>
        </div>
    </div>
</div>

<!-- Purchase Requests Table -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requested By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM logistic_procurement_sourcing.purchase_requests ORDER BY created_at DESC");
                    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    $requests = [];
                }

                foreach($requests as $request):
                    $statusColor = $request['status'] == 'approved' ? 'green' : ($request['status'] == 'pending' ? 'yellow' : 'red');
                    $statusText = ucfirst($request['status']);
                ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($request['request_id']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($request['department']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($request['requested_by']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱<?php echo number_format($request['total_amount'], 2); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?php echo $statusColor; ?>-100 text-<?php echo $statusColor; ?>-800">
                            <?php echo $statusText; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M j, Y', strtotime($request['created_at'])); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <?php if ($canEdit): ?>
                        <div class="flex items-center space-x-2">
                            <?php if ($request['status'] != 'pending'): ?>
                            <button onclick="updateRequestStatus('<?php echo $request['request_id']; ?>', 'pending')"
                                class="px-3 py-1 bg-yellow-500 text-white text-xs rounded-md hover:bg-yellow-600 transition-colors">
                                <i class="fas fa-clock mr-1"></i>Pending
                            </button>
                            <?php endif; ?>

                            <?php if ($request['status'] != 'approved'): ?>
                            <button onclick="updateRequestStatus('<?php echo $request['request_id']; ?>', 'approved')"
                                class="px-3 py-1 bg-green-500 text-white text-xs rounded-md hover:bg-green-600 transition-colors">
                                <i class="fas fa-check mr-1"></i>Approve
                            </button>
                            <?php endif; ?>

                            <?php if ($request['status'] != 'rejected'): ?>
                            <button onclick="updateRequestStatus('<?php echo $request['request_id']; ?>', 'rejected')"
                                class="px-3 py-1 bg-red-500 text-white text-xs rounded-md hover:bg-red-600 transition-colors">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <span class="px-2 py-1 text-xs rounded-full bg-<?php echo $statusColor; ?>-100 text-<?php echo $statusColor; ?>-800">
                            <?php echo $statusText; ?>
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Purchase Request Modal -->
<div id="requestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="requestModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Purchase Request</h3>

            <form id="requestForm" method="POST" action="">
                <input type="hidden" name="action" id="requestFormAction" value="add">
                <input type="hidden" name="request_id" id="requestFormId">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Request ID</label>
                        <input type="text" name="request_id" id="requestId" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Department</label>
                        <select name="department" id="requestDepartment" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Department</option>
                            <option value="IT">IT Department</option>
                            <option value="HR">HR Department</option>
                            <option value="Finance">Finance Department</option>
                            <option value="Operations">Operations Department</option>
                            <option value="Marketing">Marketing Department</option>
                            <option value="Sales">Sales Department</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Requested By</label>
                        <input type="text" name="requested_by" id="requestedBy" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total Amount (₱)</label>
                        <input type="number" step="0.01" name="total_amount" id="totalAmount" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="requestStatus" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeRequestModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">
                        Save Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Request Modal functions
function openAddRequestModal() {
    document.getElementById('requestModalTitle').textContent = 'Add Purchase Request';
    document.getElementById('requestFormAction').value = 'add';
    document.getElementById('requestFormId').value = 'REQ-' + Date.now();
    document.getElementById('requestForm').reset();
    document.getElementById('requestModal').classList.remove('hidden');
}

function openEditRequestModal(requestId, department, requestedBy, totalAmount, status) {
    document.getElementById('requestModalTitle').textContent = 'Edit Purchase Request';
    document.getElementById('requestFormAction').value = 'edit';
    document.getElementById('requestFormId').value = requestId;
    document.getElementById('requestId').value = requestId;
    document.getElementById('requestDepartment').value = department;
    document.getElementById('requestedBy').value = requestedBy;
    document.getElementById('totalAmount').value = totalAmount;
    document.getElementById('requestStatus').value = status;
    document.getElementById('requestModal').classList.remove('hidden');
}

function closeRequestModal() {
    document.getElementById('requestModal').classList.add('hidden');
}

function viewRequest(requestId) {
    Swal.fire({
        title: 'Request Details',
        html: `Loading details for ${requestId}...`,
        icon: 'info',
        confirmButtonColor: '#E63946'
    });
}

function updateRequestStatus(requestId, newStatus) {
    const statusText = newStatus === 'approved' ? 'approve' : (newStatus === 'rejected' ? 'reject' : 'set to pending');
    Swal.fire({
        title: `Confirm Action`,
        text: `Are you sure you want to ${statusText} request ${requestId}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E63946',
        cancelButtonColor: '#6B7280',
        confirmButtonText: `Yes, ${statusText} it!`
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';

            const updateStatusInput = document.createElement('input');
            updateStatusInput.type = 'hidden';
            updateStatusInput.name = 'update_status';
            updateStatusInput.value = '1';
            form.appendChild(updateStatusInput);

            const requestIdInput = document.createElement('input');
            requestIdInput.type = 'hidden';
            requestIdInput.name = 'request_id';
            requestIdInput.value = requestId;
            form.appendChild(requestIdInput);

            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = newStatus;
            form.appendChild(statusInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Close modal when clicking outside
document.getElementById('requestModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRequestModal();
    }
});

// Close modal when pressing ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRequestModal();
    }
});

// Auto-generate request ID when department changes
document.getElementById('requestDepartment').addEventListener('change', function() {
    const dept = this.value;
    const timestamp = Date.now();
    const requestId = 'REQ-' + dept.substring(0, 3).toUpperCase() + '-' + timestamp.toString().slice(-6);
    document.getElementById('requestId').value = requestId;
});
</script>
