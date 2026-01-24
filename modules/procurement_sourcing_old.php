<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$page = $_GET['page'] ?? 'vendors';
$full_name = $_SESSION['full_name'];
$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();

// Handle CRUD operations for vendors
if ($page == 'vendors' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon: 'error', title: 'Permission Denied', text: 'You do not have permission to perform this action', confirmButtonColor: '#E63946'});</script>";
    } else {
        handleVendorCRUD($_POST, $pdo);
    }
}

// Handle purchase request status updates
if ($page == 'requests' && isset($_POST['update_status'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon: 'error', title: 'Permission Denied', text: 'You do not have permission to perform this action', confirmButtonColor: '#E63946'});</script>";
    } else {
        $request_id = $_POST['request_id'];
        $status = $_POST['status'];

        $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.purchase_requests SET status = ? WHERE request_id = ?");
        $success = $stmt->execute([$status, $request_id]);

        if ($success) {
            echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Request status updated successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
        } else {
            echo "<script>Swal.fire({icon: 'error', title: 'Error', text: 'Failed to update request status', confirmButtonColor: '#E63946'});</script>";
        }
    }
}

// Handle purchase request CRUD operations
if ($page == 'requests' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon: 'error', title: 'Permission Denied', text: 'You do not have permission to perform this action', confirmButtonColor: '#E63946'});</script>";
    } else {
        handleRequestCRUD($_POST, $pdo);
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
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Purchase request added successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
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
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Purchase request updated successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
            }
            break;

        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.purchase_requests WHERE request_id=?");
            $success = $stmt->execute([$data['request_id']]);
            if ($success) {
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Purchase request deleted successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
            }
            break;
    }
}

// Handle purchase order CRUD operations
if ($page == 'orders' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon: 'error', title: 'Permission Denied', text: 'You do not have permission to perform this action', confirmButtonColor: '#E63946'});</script>";
    } else {
        handleOrderCRUD($_POST, $pdo);
    }
}

function handleOrderCRUD($data, $pdo) {
    $action = $data['action'];

    switch($action) {
        case 'add':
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
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Purchase order added successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
            }
            break;

        case 'edit':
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
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Purchase order updated successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
            }
            break;

        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.purchase_orders WHERE po_number=?");
            $success = $stmt->execute([$data['po_number']]);
            if ($success) {
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Purchase order deleted successfully', confirmButtonColor: '#E63946'}).then(() => { location.reload(); });</script>";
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
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Vendor added successfully', confirmButtonColor: '#E63946'});</script>";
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
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Vendor updated successfully', confirmButtonColor: '#E63946'});</script>";
            }
            break;
            
        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.vendors WHERE vendor_code=?");
            $success = $stmt->execute([$data['vendor_code']]);
            if ($success) {
                echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Vendor deleted successfully', confirmButtonColor: '#E63946'});</script>";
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
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Procurement & Sourcing / <?php echo ucfirst($page); ?> Management</h1>
                <p class="text-gray-600">Manage your <?php echo strtolower($page); ?> operations efficiently</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <?php
                switch($page) {
                    case 'vendors':
                        include 'procurement/vendors.php';
                        break;
                    case 'requests':
                        include 'procurement/requests.php';
                        break;
                    case 'orders':
                        include 'procurement/orders.php';
                        break;
                    default:
                        include 'procurement/vendors.php';
                }
                ?>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>