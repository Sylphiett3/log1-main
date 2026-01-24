<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/audit.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$page = $_GET['page'] ?? 'vendors';
$full_name = $_SESSION['full_name'];
$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();

// Ensure procurement database and tables are available
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_procurement_sourcing');
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.vendors (
        id INT PRIMARY KEY AUTO_INCREMENT,
        vendor_code VARCHAR(50) UNIQUE NOT NULL,
        company_name VARCHAR(255) NOT NULL,
        contact_person VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        address TEXT,
        status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
        rating DECIMAL(3,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.purchase_requests (
        id INT PRIMARY KEY AUTO_INCREMENT,
        request_id VARCHAR(50) UNIQUE NOT NULL,
        department VARCHAR(255) NOT NULL,
        requested_by VARCHAR(255) NOT NULL,
        total_amount DECIMAL(12,2) NOT NULL,
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.purchase_orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        po_number VARCHAR(50) UNIQUE NOT NULL,
        vendor_id INT,
        total_amount DECIMAL(12,2) NOT NULL,
        status ENUM('draft', 'confirmed', 'delivered', 'cancelled') DEFAULT 'draft',
        order_date DATE NOT NULL,
        expected_delivery DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    error_log('Error ensuring procurement tables: ' . $e->getMessage());
}

// Handle CRUD operations for vendors
if ($page == 'vendors' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>showError('Permission Denied', 'You do not have permission to perform this action');</script>";
    } else {
        handleVendorCRUD($_POST, $pdo);
    }
}

// Handle purchase request status updates
if ($page == 'requests' && isset($_POST['update_status'])) {
    if (!$auth->canEdit()) {
        echo "<script>showError('Permission Denied', 'You do not have permission to perform this action');</script>";
    } else {
        $request_id = $_POST['request_id'];
        $status = $_POST['status'];

        $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.purchase_requests SET status = ? WHERE request_id = ?");
        $success = $stmt->execute([$status, $request_id]);

        if ($success) {
            echo "<script>showSuccess('Success', 'Request status updated successfully', false).then(() => { location.reload(); });</script>";
        } else {
            echo "<script>showError('Error', 'Failed to update request status');</script>";
        }
    }
}

// Handle purchase request CRUD operations
if ($page == 'requests' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>showError('Permission Denied', 'You do not have permission to perform this action');</script>";
    } else {
        handleRequestCRUD($_POST, $pdo);
    }
}

// Handle purchase order status updates
if ($page == 'orders' && isset($_POST['update_order_status'])) {
    if (!$auth->canEdit()) {
        echo "<script>showError('Permission Denied', 'You do not have permission to perform this action');</script>";
    } else {
        $po_number = $_POST['po_number'] ?? '';
        $status = $_POST['status'] ?? '';

        if ($po_number && $status) {
            if ($status === 'confirmed') {
                try {
                    $vStmt = $pdo->prepare("SELECT v.status FROM logistic_procurement_sourcing.purchase_orders po JOIN logistic_procurement_sourcing.vendors v ON v.id = po.vendor_id WHERE po.po_number = ?");
                    $vStmt->execute([$po_number]);
                    $vStatus = $vStmt->fetchColumn();
                    if ($vStatus !== 'active') {
                        echo "<script>showError('Vendor Not Active', 'This PO cannot be confirmed until the vendor is active');</script>";
                        return;
                    }
                } catch (PDOException $e) {
                    echo "<script>showError('Error', 'Failed to validate vendor status');</script>";
                    return;
                }
            }
            $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.purchase_orders SET status = ? WHERE po_number = ?");
            $success = $stmt->execute([$status, $po_number]);

            if ($success) {
                // Get PO details for audit logging
                $poDetailsStmt = $pdo->prepare("SELECT po.po_number, po.total_amount, po.status, v.company_name FROM logistic_procurement_sourcing.purchase_orders po JOIN logistic_procurement_sourcing.vendors v ON po.vendor_id = v.id WHERE po.po_number = ?");
                $poDetailsStmt->execute([$po_number]);
                $poDetails = $poDetailsStmt->fetch(PDO::FETCH_ASSOC);

                if ($poDetails) {
                    $details = "PO {$po_number} status changed to '{$status}' - Vendor: {$poDetails['company_name']}, Amount: ₱" . number_format($poDetails['total_amount'], 2);
                    logAuditEvent('po_status_change', 'purchase_order', $po_number, $details);

                    // Log specifically for PO confirmations
                    if ($status === 'confirmed') {
                        logAuditEvent('po_confirmed', 'purchase_order', $po_number, $details);
                    }
                }

                echo "<script>showSuccess('Success', 'Order status updated successfully', false).then(() => { location.reload(); });</script>";
            } else {
                echo "<script>showError('Error', 'Failed to update order status');</script>";
            }
        }
    }
}

function handleRequestCRUD($data, $pdo) {
    $action = $data['action'];

    switch($action) {
        case 'add':
            $stmt = $pdo->prepare("INSERT INTO logistic_procurement_sourcing.purchase_requests (request_id, department, requested_by, total_amount, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $success = $stmt->execute([
                $data['request_id'],
                $data['department'],
                $data['requested_by'],
                $data['total_amount'],
                $data['status']
            ]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Purchase request added successfully', false).then(() => { location.reload(); });</script>";
            }
            break;

        case 'edit':
            $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.purchase_requests SET department=?, requested_by=?, total_amount=?, status=? WHERE request_id=?");
            $success = $stmt->execute([
                $data['department'],
                $data['requested_by'],
                $data['total_amount'],
                $data['status'],
                $data['request_id']
            ]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Purchase request updated successfully', false).then(() => { location.reload(); });</script>";
            }
            break;

        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.purchase_requests WHERE request_id=?");
            $success = $stmt->execute([$data['request_id']]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Purchase request deleted successfully', false).then(() => { location.reload(); });</script>";
            }
            break;
    }
}

// Handle purchase order CRUD operations
if ($page == 'orders' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>showError('Permission Denied', 'You do not have permission to perform this action');</script>";
    } else {
        handleOrderCRUD($_POST, $pdo);
    }
}

function handleOrderCRUD($data, $pdo) {
    $action = $data['action'];

    switch($action) {
        case 'add':
            try {
                $vStmt = $pdo->prepare("SELECT status FROM logistic_procurement_sourcing.vendors WHERE id = ?");
                $vStmt->execute([$data['vendor_id']]);
                $vStatus = $vStmt->fetchColumn();
                if ($vStatus !== 'active') {
                    echo "<script>showError('Vendor Not Active', 'Only active vendors can be used in a purchase order');</script>";
                    return;
                }
            } catch (PDOException $e) {
                echo "<script>showError('Error', 'Failed to validate vendor status');</script>";
                return;
            }
            $stmt = $pdo->prepare("INSERT INTO logistic_procurement_sourcing.purchase_orders (po_number, vendor_id, total_amount, order_date, expected_delivery, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $success = $stmt->execute([
                $data['po_number'],
                $data['vendor_id'],
                $data['total_amount'],
                $data['order_date'],
                $data['expected_delivery'],
                $data['status']
            ]);
            if ($success) {
                // Get vendor details for audit logging
                $vendorStmt = $pdo->prepare("SELECT company_name FROM logistic_procurement_sourcing.vendors WHERE id = ?");
                $vendorStmt->execute([$data['vendor_id']]);
                $vendorName = $vendorStmt->fetchColumn();

                $details = "PO {$data['po_number']} created - Vendor: {$vendorName}, Amount: ₱" . number_format($data['total_amount'], 2) . ", Expected: {$data['expected_delivery']}";
                logAuditEvent('po_create', 'purchase_order', $data['po_number'], $details);

                echo "<script>showSuccess('Success', 'Purchase order added successfully', false).then(() => { location.reload(); });</script>";
            }
            break;

        case 'edit':
            try {
                $vStmt = $pdo->prepare("SELECT status FROM logistic_procurement_sourcing.vendors WHERE id = ?");
                $vStmt->execute([$data['vendor_id']]);
                $vStatus = $vStmt->fetchColumn();
                if ($vStatus !== 'active') {
                    echo "<script>showError('Vendor Not Active', 'Only active vendors can be used in a purchase order');</script>";
                    return;
                }
            } catch (PDOException $e) {
                echo "<script>showError('Error', 'Failed to validate vendor status');</script>";
                return;
            }
            $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.purchase_orders SET vendor_id=?, total_amount=?, order_date=?, expected_delivery=?, status=? WHERE po_number=?");
            $success = $stmt->execute([
                $data['vendor_id'],
                $data['total_amount'],
                $data['order_date'],
                $data['expected_delivery'],
                $data['status'],
                $data['po_number']
            ]);
            if ($success) {
                // Get PO details for audit logging
                $poDetailsStmt = $pdo->prepare("SELECT po.po_number, po.total_amount, v.company_name FROM logistic_procurement_sourcing.purchase_orders po JOIN logistic_procurement_sourcing.vendors v ON po.vendor_id = v.id WHERE po.po_number = ?");
                $poDetailsStmt->execute([$data['po_number']]);
                $poDetails = $poDetailsStmt->fetch(PDO::FETCH_ASSOC);

                if ($poDetails) {
                    $details = "PO {$data['po_number']} updated - Vendor: {$poDetails['company_name']}, Amount: ₱" . number_format($poDetails['total_amount'], 2);
                    logAuditEvent('po_update', 'purchase_order', $data['po_number'], $details);
                }

                echo "<script>showSuccess('Success', 'Purchase order updated successfully', false).then(() => { location.reload(); });</script>";
            }
            break;

        case 'delete':
            // Get PO details before deletion for audit logging
            $poDetailsStmt = $pdo->prepare("SELECT po.po_number, po.total_amount, v.company_name FROM logistic_procurement_sourcing.purchase_orders po JOIN logistic_procurement_sourcing.vendors v ON po.vendor_id = v.id WHERE po.po_number = ?");
            $poDetailsStmt->execute([$data['po_number']]);
            $poDetails = $poDetailsStmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.purchase_orders WHERE po_number=?");
            $success = $stmt->execute([$data['po_number']]);
            if ($success) {
                if ($poDetails) {
                    $details = "PO {$data['po_number']} deleted - Vendor: {$poDetails['company_name']}, Amount: ₱" . number_format($poDetails['total_amount'], 2);
                    logAuditEvent('po_delete', 'purchase_order', $data['po_number'], $details);
                }

                echo "<script>showSuccess('Success', 'Purchase order deleted successfully', false).then(() => { location.reload(); });</script>";
            }
            break;
    }
}

function handleVendorCRUD($data, $pdo) {
    $action = $data['action'];
    
    switch($action) {
        case 'add':
            $stmt = $pdo->prepare("INSERT INTO logistic_procurement_sourcing.vendors (vendor_code, company_name, contact_person, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $data['vendor_code'],
                $data['company_name'],
                $data['contact_person'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['status']
            ]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Vendor added successfully');</script>";
            }
            break;
            
        case 'edit':
            $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.vendors SET company_name=?, contact_person=?, email=?, phone=?, address=?, status=? WHERE vendor_code=?");
            $success = $stmt->execute([
                $data['company_name'],
                $data['contact_person'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['status'],
                $data['vendor_code']
            ]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Vendor updated successfully');</script>";
            }
            break;
            
        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.vendors WHERE vendor_code=?");
            $success = $stmt->execute([$data['vendor_code']]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Vendor deleted successfully');</script>";
            }
            break;
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="flex min-h-screen">
    <?php include '../includes/sidebar.php'; ?>
    
    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 border-none cursor-pointer text-white rounded-lg flex items-center justify-center transition-custom hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
                
            </div>
            <?php include '../includes/navbar_user.php'; ?>
        </nav>
        <main class="flex-1 p-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <?php
                switch($page) {
                    case 'vendors':
                        include 'procurement/vendors_modern.php';
                        break;
                    case 'requests':
                        include 'procurement/requests.php';
                        break;
                    case 'orders':
                        include 'procurement/orders.php';
                        break;
                    default:
                        include 'procurement/vendors_modern.php';
                }
                ?>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>