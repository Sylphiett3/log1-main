<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-900">Purchase Orders</h2>
    <div class="flex space-x-4">
        <button onclick="location.reload()" 
                class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition-colors">
            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
        </button>
        <?php if ($canEdit): ?>
        <button onclick="openAddOrderModal()" class="bg-green-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>New Order
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Order Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <?php
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_orders")->fetchColumn();
    $draftOrders = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_orders WHERE status='draft'")->fetchColumn();
    $confirmedOrders = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_orders WHERE status='confirmed'")->fetchColumn();
    $deliveredOrders = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_orders WHERE status='delivered'")->fetchColumn();
    ?>
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Total Orders</p>
                <p class="text-2xl font-bold text-blue-900"><?php echo $totalOrders; ?></p>
            </div>
            <i class="fas fa-file-invoice text-blue-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-yellow-600">Draft</p>
                <p class="text-2xl font-bold text-yellow-900"><?php echo $draftOrders; ?></p>
            </div>
            <i class="fas fa-edit text-yellow-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-green-600">Confirmed</p>
                <p class="text-2xl font-bold text-green-900"><?php echo $confirmedOrders; ?></p>
            </div>
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
    </div>
    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-purple-600">Delivered</p>
                <p class="text-2xl font-bold text-purple-900"><?php echo $deliveredOrders; ?></p>
            </div>
            <i class="fas fa-truck text-purple-500 text-xl"></i>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PO Number</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expected Delivery</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php
                $stmt = $pdo->query("SELECT po.*, v.company_name 
                                   FROM logistic_procurement_sourcing.purchase_orders po
                                   LEFT JOIN logistic_procurement_sourcing.vendors v ON po.vendor_id = v.id
                                   ORDER BY po.created_at DESC");
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($orders as $order):
                    $statusColor = $order['status'] == 'confirmed' ? 'green' : ($order['status'] == 'draft' ? 'yellow' : ($order['status'] == 'delivered' ? 'purple' : 'blue'));
                    $statusText = ucfirst($order['status']);
                ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo $order['po_number']; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $order['company_name'] ?? 'N/A'; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?php echo $statusColor; ?>-100 text-<?php echo $statusColor; ?>-800">
                            <?php echo $statusText; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M j, Y', strtotime($order['expected_delivery'])); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="viewOrder('<?php echo $order['po_number']; ?>')" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <?php if ($canEdit): ?>
                        <button onclick="openEditOrderModal(
                            '<?php echo $order['po_number']; ?>',
                            '<?php echo $order['vendor_id']; ?>',
                            '<?php echo $order['total_amount']; ?>',
                            '<?php echo $order['status']; ?>',
                            '<?php echo $order['order_date']; ?>',
                            '<?php echo $order['expected_delivery']; ?>'
                        )" class="text-yellow-600 hover:text-yellow-900 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="deleteOrder('<?php echo $order['po_number']; ?>', '<?php echo htmlspecialchars($order['company_name'] ?? 'Unknown Vendor'); ?>')" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        <?php endif; ?>
                        <?php if ($canEdit && $order['status'] == 'draft'): ?>
                        <div class="mt-2">
                            <button onclick="updateOrderStatus('<?php echo $order['po_number']; ?>', 'confirmed')" class="text-green-600 hover:text-green-900 mr-2 text-xs">
                                <i class="fas fa-check"></i> Confirm
                            </button>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function openAddOrderModal() {
    document.getElementById('orderModalTitle').textContent = 'Add Purchase Order';
    document.getElementById('orderFormAction').value = 'add';
    document.getElementById('orderFormNumber').value = 'PO-' + Date.now();
    const vendor = document.getElementById('vendorId');
    const amt = document.getElementById('totalAmount');
    const odate = document.getElementById('orderDate');
    const edate = document.getElementById('expectedDelivery');
    const status = document.getElementById('orderStatus');
    if (vendor) vendor.value = '';
    if (amt) amt.value = '';
    if (odate) odate.value = '';
    if (edate) edate.value = '';
    if (status) status.value = 'draft';
    document.getElementById('orderModal').classList.remove('hidden');
}

function openEditOrderModal(poNumber, vendorId, totalAmount, status, orderDate, expectedDelivery) {
    document.getElementById('orderModalTitle').textContent = 'Edit Purchase Order';
    document.getElementById('orderFormAction').value = 'edit';
    document.getElementById('orderFormNumber').value = poNumber;
    document.getElementById('vendorId').value = vendorId;
    document.getElementById('totalAmount').value = totalAmount;
    document.getElementById('orderDate').value = orderDate;
    document.getElementById('expectedDelivery').value = expectedDelivery;
    document.getElementById('orderStatus').value = status;
    document.getElementById('orderModal').classList.remove('hidden');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.add('hidden');
}

async function deleteOrder(poNumber, vendorName) {
    const confirmation = await showConfirmation(
        'Delete Purchase Order',
        `You are about to delete PO ${poNumber} (${vendorName}). This action cannot be undone.`,
        'Yes, delete it!',
        'Cancel'
    );

    if (!confirmation.isConfirmed) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '';

    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'delete';
    form.appendChild(actionInput);

    const poInput = document.createElement('input');
    poInput.type = 'hidden';
    poInput.name = 'po_number';
    poInput.value = poNumber;
    form.appendChild(poInput);

    document.body.appendChild(form);
    form.submit();
}

function viewOrder(poNumber) {
    showInfoDialog('Purchase Order Details', `Loading details for ${poNumber}...`);
}

async function updateOrderStatus(poNumber, status) {
    const confirmation = await showConfirmation(
        'Confirm Order',
        `Are you sure you want to confirm purchase order ${poNumber}?`,
        'Yes, confirm it!',
        'Cancel'
    );

    if (!confirmation.isConfirmed) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '';
    
    const updateStatusInput = document.createElement('input');
    updateStatusInput.type = 'hidden';
    updateStatusInput.name = 'update_order_status';
    updateStatusInput.value = '1';
    form.appendChild(updateStatusInput);
    
    const poNumberInput = document.createElement('input');
    poNumberInput.type = 'hidden';
    poNumberInput.name = 'po_number';
    poNumberInput.value = poNumber;
    form.appendChild(poNumberInput);
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;
    form.appendChild(statusInput);
    
    document.body.appendChild(form);
    form.submit();
}

// Close modal when clicking outside
document.getElementById('orderModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderModal();
    }
});

// Close modal when pressing ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeOrderModal();
    }
});

</script>

<!-- Add/Edit Modal -->
<div id="orderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="orderModalTitle" class="text-lg font-medium text-gray-900 mb-4">Add Purchase Order</h3>

            <form id="orderForm" method="POST" action="">
                <input type="hidden" name="action" id="orderFormAction" value="add">
                <input type="hidden" name="po_number" id="orderFormNumber">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Vendor</label>
                        <select name="vendor_id" id="vendorId" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="">Select Vendor</option>
                            <?php
                            $vendorStmt = $pdo->query("SELECT id, company_name FROM logistic_procurement_sourcing.vendors WHERE status='active' ORDER BY company_name");
                            $vendors = $vendorStmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($vendors as $vendor):
                            ?>
                            <option value="<?php echo $vendor['id']; ?>"><?php echo htmlspecialchars($vendor['company_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total Amount (P)</label>
                        <input type="number" step="0.01" name="total_amount" id="totalAmount" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500"
                            placeholder="0.00">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Order Date</label>
                        <input type="date" name="order_date" id="orderDate" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Expected Delivery</label>
                        <input type="date" name="expected_delivery" id="expectedDelivery" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="orderStatus" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="draft">Draft</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeOrderModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">
                        Save Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>