<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/audit.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!$auth->canDelete()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $vendor_code = $input['vendor_code'] ?? '';

    if (empty($vendor_code)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Vendor code is required']);
        exit;
    }

    // Check if vendor exists and get details for audit log
    $check_stmt = $pdo->prepare("SELECT company_name, contact_person, email, status FROM logistic_procurement_sourcing.vendors WHERE vendor_code = ?");
    $check_stmt->execute([$vendor_code]);
    $vendor = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$vendor) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Vendor not found']);
        exit;
    }

    // Delete the vendor
    $stmt = $pdo->prepare("DELETE FROM logistic_procurement_sourcing.vendors WHERE vendor_code = ?");
    $success = $stmt->execute([$vendor_code]);

    if ($success) {
        // Log vendor deletion
        $details = "Vendor deleted: {$vendor['company_name']} ({$vendor_code}) - Contact: {$vendor['contact_person']}, Email: {$vendor['email']}, Status: {$vendor['status']}";
        logAuditEvent('vendor_delete', 'vendor', $vendor_code, $details);

        echo json_encode([
            'success' => true,
            'message' => 'Vendor deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete vendor');
    }

} catch (PDOException $e) {
    error_log('Error deleting vendor: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred'
    ]);
} catch (Exception $e) {
    error_log('Error deleting vendor: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
