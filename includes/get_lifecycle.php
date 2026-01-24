<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $asset_pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=logistic_asset_management', DB_USER, DB_PASS);
    $asset_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $asset_pdo->exec('SET NAMES utf8mb4');
} catch (PDOException $e) {
    error_log('Lifecycle DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_asset_management');
    }

    $asset_pdo->exec("CREATE TABLE IF NOT EXISTS asset_lifecycle_events (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_id INT NOT NULL,
        stage ENUM('procurement','commissioning','operation','maintenance','retirement') DEFAULT 'procurement',
        status ENUM('planned','in_progress','completed','cancelled') DEFAULT 'planned',
        event_date DATE DEFAULT NULL,
        cost DECIMAL(12,2) DEFAULT 0,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    error_log('Lifecycle table creation failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table creation failed: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $asset_pdo->prepare("SELECT ale.id,
                         ale.stage,
                         ale.status,
                         ale.event_date,
                         ale.cost,
                         ale.notes,
                         ale.created_at,
                         ale.updated_at,
                         a.asset_code,
                         a.asset_name,
                         a.purchase_date,
                         a.current_value,
                         a.purchase_cost,
                         TIMESTAMPDIFF(MONTH, a.purchase_date, COALESCE(ale.event_date, CURDATE()))/12.0 as years_in_service
                     FROM asset_lifecycle_events ale
                     JOIN assets a ON ale.asset_id = a.id
                     ORDER BY ale.event_date DESC, ale.created_at DESC");
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $events,
        'message' => 'Lifecycle events loaded successfully'
    ]);
} catch (PDOException $e) {
    error_log('Error loading lifecycle events: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error'   => $e->getMessage()
    ]);
}
