<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ensure database & table exist (first-time setups)
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_smart_warehousing');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_smart_warehousing.storage_zones (
        id INT PRIMARY KEY AUTO_INCREMENT,
        zone_name VARCHAR(50) NOT NULL,
        zone_type VARCHAR(100),
        capacity INT,
        current_usage INT DEFAULT 0,
        temperature_control TINYINT(1) DEFAULT 0,
        status ENUM('active','maintenance','full') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // Proceed; the select below will report a JSON error
}

try {
    $stmt = $pdo->prepare("SELECT * FROM logistic_smart_warehousing.storage_zones ORDER BY created_at DESC");
    $stmt->execute();
    $storage = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $storage,
        'message' => 'Storage zones loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading storage zones: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
