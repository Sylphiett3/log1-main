<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? '';
$module = $_POST['module'] ?? 'vendor';

try {
    switch($module) {
        case 'vendor':
            handleVendorOperations($action, $pdo, $auth);
            break;
        case 'request':
            handleRequestOperations($action, $pdo, $auth);
            break;
        case 'order':
            handleOrderOperations($action, $pdo, $auth);
            break;
        default:
            throw new Exception('Invalid module');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} catch (PDOException $e) {
    error_log('Database error in procurement_crud.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}

function handleVendorOperations($action, $pdo, $auth) {
    switch($action) {
        case 'add':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            $vendor_code = 'VEND-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            
            $required_fields = ['company_name', 'contact_person', 'email', 'phone'];
            foreach($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Field '$field' is required");
                }
            }
            
            $stmt = $pdo->prepare("INSERT INTO pr_vendors (vendor_code, company_name, contact_person, email, phone, address, status, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $vendor_code,
                $_POST['company_name'],
                $_POST['contact_person'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['address'] ?? '',
                $_POST['status'] ?? 'pending',
                $_POST['rating'] ?? 0.00
            ]);
            
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Vendor added successfully',
                    'data' => ['vendor_code' => $vendor_code]
                ]);
            } else {
                throw new Exception('Failed to add vendor');
            }
            break;
            
        case 'update':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['vendor_code'])) {
                throw new Exception('Vendor code is required');
            }
            
            $stmt = $pdo->prepare("UPDATE pr_vendors SET company_name=?, contact_person=?, email=?, phone=?, address=?, status=?, rating=?, updated_at=CURRENT_TIMESTAMP WHERE vendor_code=?");
            $success = $stmt->execute([
                $_POST['company_name'],
                $_POST['contact_person'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['address'] ?? '',
                $_POST['status'] ?? 'pending',
                $_POST['rating'] ?? 0.00,
                $_POST['vendor_code']
            ]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Vendor updated successfully']);
            } else {
                throw new Exception('Failed to update vendor or vendor not found');
            }
            break;
            
        case 'delete':
            if (!$auth->canDelete()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['vendor_code'])) {
                throw new Exception('Vendor code is required');
            }
            
            $stmt = $pdo->prepare("DELETE FROM pr_vendors WHERE vendor_code=?");
            $success = $stmt->execute([$_POST['vendor_code']]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Vendor deleted successfully']);
            } else {
                throw new Exception('Failed to delete vendor or vendor not found');
            }
            break;
            
        case 'get':
            if (empty($_POST['vendor_code'])) {
                throw new Exception('Vendor code is required');
            }
            
            $stmt = $pdo->prepare("SELECT * FROM pr_vendors WHERE vendor_code=?");
            $stmt->execute([$_POST['vendor_code']]);
            $vendor = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($vendor) {
                echo json_encode(['success' => true, 'data' => $vendor]);
            } else {
                throw new Exception('Vendor not found');
            }
            break;
            
        case 'list':
            $stmt = $pdo->query("SELECT * FROM pr_vendors ORDER BY created_at DESC");
            $vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $vendors]);
            break;
            
        default:
            throw new Exception('Invalid action for vendor operations');
    }
}

function handleRequestOperations($action, $pdo, $auth) {
    switch($action) {
        case 'add':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            $request_id = 'REQ-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            
            $required_fields = ['department', 'requested_by', 'total_amount', 'description'];
            foreach($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Field '$field' is required");
                }
            }
            
            $stmt = $pdo->prepare("INSERT INTO pr_purchase_requests (request_id, department, requested_by, total_amount, status, description) VALUES (?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $request_id,
                $_POST['department'],
                $_POST['requested_by'],
                $_POST['total_amount'],
                $_POST['status'] ?? 'pending',
                $_POST['description']
            ]);
            
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Purchase request added successfully',
                    'data' => ['request_id' => $request_id]
                ]);
            } else {
                throw new Exception('Failed to add purchase request');
            }
            break;
            
        case 'update':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['request_id'])) {
                throw new Exception('Request ID is required');
            }
            
            $stmt = $pdo->prepare("UPDATE pr_purchase_requests SET department=?, requested_by=?, total_amount=?, status=?, description=?, updated_at=CURRENT_TIMESTAMP WHERE request_id=?");
            $success = $stmt->execute([
                $_POST['department'],
                $_POST['requested_by'],
                $_POST['total_amount'],
                $_POST['status'] ?? 'pending',
                $_POST['description'],
                $_POST['request_id']
            ]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Purchase request updated successfully']);
            } else {
                throw new Exception('Failed to update purchase request or request not found');
            }
            break;
            
        case 'delete':
            if (!$auth->canDelete()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['request_id'])) {
                throw new Exception('Request ID is required');
            }
            
            $stmt = $pdo->prepare("DELETE FROM pr_purchase_requests WHERE request_id=?");
            $success = $stmt->execute([$_POST['request_id']]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Purchase request deleted successfully']);
            } else {
                throw new Exception('Failed to delete purchase request or request not found');
            }
            break;
            
        case 'get':
            if (empty($_POST['request_id'])) {
                throw new Exception('Request ID is required');
            }
            
            $stmt = $pdo->prepare("SELECT * FROM pr_purchase_requests WHERE request_id=?");
            $stmt->execute([$_POST['request_id']]);
            $request = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($request) {
                echo json_encode(['success' => true, 'data' => $request]);
            } else {
                throw new Exception('Purchase request not found');
            }
            break;
            
        case 'list':
            $stmt = $pdo->query("SELECT * FROM pr_purchase_requests ORDER BY created_at DESC");
            $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $requests]);
            break;
            
        default:
            throw new Exception('Invalid action for request operations');
    }
}

function handleOrderOperations($action, $pdo, $auth) {
    switch($action) {
        case 'add':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            $po_number = 'PO-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            
            $required_fields = ['vendor_id', 'total_amount', 'order_date'];
            foreach($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Field '$field' is required");
                }
            }
            
            $stmt = $pdo->prepare("INSERT INTO pr_purchase_orders (po_number, vendor_id, total_amount, status, order_date, expected_delivery) VALUES (?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $po_number,
                $_POST['vendor_id'],
                $_POST['total_amount'],
                $_POST['status'] ?? 'draft',
                $_POST['order_date'],
                $_POST['expected_delivery'] ?? null
            ]);
            
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Purchase order added successfully',
                    'data' => ['po_number' => $po_number]
                ]);
            } else {
                throw new Exception('Failed to add purchase order');
            }
            break;
            
        case 'update':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['po_number'])) {
                throw new Exception('PO number is required');
            }
            
            $stmt = $pdo->prepare("UPDATE pr_purchase_orders SET vendor_id=?, total_amount=?, status=?, order_date=?, expected_delivery=?, updated_at=CURRENT_TIMESTAMP WHERE po_number=?");
            $success = $stmt->execute([
                $_POST['vendor_id'],
                $_POST['total_amount'],
                $_POST['status'] ?? 'draft',
                $_POST['order_date'],
                $_POST['expected_delivery'] ?? null,
                $_POST['po_number']
            ]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Purchase order updated successfully']);
            } else {
                throw new Exception('Failed to update purchase order or order not found');
            }
            break;
            
        case 'delete':
            if (!$auth->canDelete()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['po_number'])) {
                throw new Exception('PO number is required');
            }
            
            $stmt = $pdo->prepare("DELETE FROM pr_purchase_orders WHERE po_number=?");
            $success = $stmt->execute([$_POST['po_number']]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Purchase order deleted successfully']);
            } else {
                throw new Exception('Failed to delete purchase order or order not found');
            }
            break;
            
        case 'get':
            if (empty($_POST['po_number'])) {
                throw new Exception('PO number is required');
            }
            
            $stmt = $pdo->prepare("
                SELECT po.*, v.company_name as vendor_name 
                FROM pr_purchase_orders po 
                LEFT JOIN pr_vendors v ON po.vendor_id = v.id 
                WHERE po.po_number=?
            ");
            $stmt->execute([$_POST['po_number']]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($order) {
                echo json_encode(['success' => true, 'data' => $order]);
            } else {
                throw new Exception('Purchase order not found');
            }
            break;
            
        case 'list':
            $stmt = $pdo->query("
                SELECT po.*, v.company_name as vendor_name 
                FROM pr_purchase_orders po 
                LEFT JOIN pr_vendors v ON po.vendor_id = v.id 
                ORDER BY po.created_at DESC
            ");
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $orders]);
            break;
            
        default:
            throw new Exception('Invalid action for order operations');
    }
}
?>