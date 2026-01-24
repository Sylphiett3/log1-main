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

// Ensure database and table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_project_logistic_tracker');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS shipments (
        tracking_id VARCHAR(50) PRIMARY KEY,
        route VARCHAR(255) NOT NULL,
        status ENUM('processing','in_transit','delivered','delayed') DEFAULT 'processing',
        eta DATETIME,
        last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    // proceed; detailed error will be returned below if operation fails
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $tracking_id = $input['tracking_id'] ?? '';
    $route = $input['route'] ?? '';
    $status = $input['status'] ?? 'processing';
    $eta = $input['eta'] ?? null;

    // Validate required fields
    if (empty($tracking_id) || empty($route)) {
        http_response_code(400);
        exit;
    }

    // Check if tracking ID already exists (for new shipments)
    if (empty($input['is_edit'])) {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM shipments WHERE tracking_id = ?");
        $check_stmt->execute([$tracking_id]);
        if ($check_stmt->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Tracking ID already exists']);
            exit;
        }

        // Insert new shipment
        $stmt = $pdo->prepare("INSERT INTO shipments (tracking_id, route, status, eta, created_at, last_update) VALUES (?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $tracking_id,
            $route,
            $status,
            $eta
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Shipment added successfully'
            ]);
        } else {
            throw new Exception('Failed to insert shipment');
        }
    } else {
        // Update existing shipment
        $stmt = $pdo->prepare("UPDATE shipments SET route=?, status=?, eta=?, last_update=NOW() WHERE tracking_id=?");
        $success = $stmt->execute([
            $route,
            $status,
            $eta,
            $tracking_id
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Shipment updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update shipment');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving shipment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving shipment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
