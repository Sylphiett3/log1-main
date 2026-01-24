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
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    error_log('Lifecycle table ensure failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table ensure failed: ' . $e->getMessage()]);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        $input = $_POST;
    }

    $id = $input['id'] ?? null;
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Lifecycle event ID is required']);
        exit;
    }

    $stmt = $asset_pdo->prepare('DELETE FROM asset_lifecycle_events WHERE id = ?');
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Lifecycle event not found']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Lifecycle event deleted successfully'
    ]);
} catch (PDOException $e) {
    error_log('Error deleting lifecycle event: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
