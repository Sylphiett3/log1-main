<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!$auth->canEdit()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $poReference = $input['po_reference'] ?? '';

    if (empty($poReference)) {
        echo json_encode(['success' => false, 'valid' => false, 'message' => 'PO reference is required']);
        exit;
    }

    // Check if PO exists in procurement system
    $stmt = $pdo->prepare("SELECT po_number, status, total_amount FROM logistic_procurement_sourcing.purchase_orders WHERE po_number = ?");
    $stmt->execute([$poReference]);
    $po = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($po) {
        // Check if PO is approved (confirmed or delivered)
        $validStatuses = ['confirmed', 'delivered', 'completed'];
        if (in_array($po['status'], $validStatuses)) {
            echo json_encode([
                'success' => true,
                'valid' => true,
                'message' => 'Valid PO found',
                'po_data' => [
                    'po_number' => $po['po_number'],
                    'status' => $po['status'],
                    'total_amount' => $po['total_amount']
                ]
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'valid' => false,
                'message' => 'PO exists but is not yet approved (status: ' . ucfirst(str_replace('_', ' ', $po['status'])) . ')'
            ]);
        }
    } else {
        echo json_encode(['success' => true, 'valid' => false, 'message' => 'PO not found in system']);
    }

} catch (PDOException $e) {
    error_log('Error validating PO: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
