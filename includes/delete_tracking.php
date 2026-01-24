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

// Ensure database & table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_project_logistic_tracker');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_project_logistic_tracker.shipments (
            id INT PRIMARY KEY AUTO_INCREMENT,
            shipment_number VARCHAR(50) UNIQUE NOT NULL,
            project_id INT NULL,
            origin VARCHAR(255),
            destination VARCHAR(255),
            origin_latitude DECIMAL(10,8) NULL,
            origin_longitude DECIMAL(11,8) NULL,
            destination_latitude DECIMAL(10,8) NULL,
            destination_longitude DECIMAL(11,8) NULL,
            current_latitude DECIMAL(10,8) NULL,
            current_longitude DECIMAL(11,8) NULL,
            current_location VARCHAR(255) NULL,
            status ENUM('planned','in_transit','delivered','delayed') DEFAULT 'planned',
            departure_date DATE NULL,
            arrival_date DATE NULL,
            estimated_arrival DATETIME NULL,
            actual_arrival DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_gps_update TIMESTAMP NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    // Continue; handler below will report errors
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
    $check_stmt = $pdo->prepare("SELECT shipment_number FROM logistic_project_logistic_tracker.shipments WHERE shipment_number = ?");
    $check_stmt->execute([$tracking_id]);
    $shipment = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$shipment) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Shipment not found']);
        exit;
    }

    // Delete the shipment
    $stmt = $pdo->prepare("DELETE FROM logistic_project_logistic_tracker.shipments WHERE shipment_number = ?");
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
        'message' => $e->getMessage()
    ]);
}
?>
