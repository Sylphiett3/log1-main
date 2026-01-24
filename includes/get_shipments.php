<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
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
    $stmt = $pdo->prepare("SELECT tracking_id, route, status, eta, last_update FROM shipments ORDER BY created_at DESC");
    $stmt->execute();
    $shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $shipments,
        'message' => 'Shipments loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading shipments: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
