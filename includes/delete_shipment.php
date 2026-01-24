<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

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

// Ensure database exists (table creation handled in get/save endpoints)
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_project_logistic_tracker');
    }
} catch (PDOException $e) {
    // proceed; detailed error will be returned below if operation fails
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $tracking_id = $input['tracking_id'] ?? '';

    if (empty($tracking_id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tracking ID is required']);
        exit;
    }

    // Check if shipment exists
    $check_stmt = $pdo->prepare("SELECT route FROM shipments WHERE tracking_id = ?");
    $check_stmt->execute([$tracking_id]);
    $shipment = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$shipment) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Shipment not found']);
        exit;
    }

    // Delete the shipment
    $success = $stmt->execute([$tracking_id]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Shipment deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete shipment');
    }

} catch (PDOException $e) {
    error_log('Error deleting shipment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting shipment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
