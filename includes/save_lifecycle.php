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

    $asset_pdo->exec("CREATE TABLE IF NOT EXISTS assets (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_code VARCHAR(50) UNIQUE NOT NULL,
        asset_name VARCHAR(255) NOT NULL,
        category ENUM('vehicle','equipment','furniture','building','land','other') DEFAULT 'other',
        location VARCHAR(255),
        purchase_date DATE,
        purchase_cost DECIMAL(12,2),
        current_value DECIMAL(12,2),
        status ENUM('active','inactive','maintenance','disposed') DEFAULT 'active',
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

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
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        $input = $_POST;
    }

    $is_edit = !empty($input['is_edit']);
    $lifecycle_id = $input['id'] ?? null;
    $asset_code = trim($input['asset_id_ref'] ?? '');
    $stage = trim($input['stage'] ?? 'operation');
    $status = trim($input['status'] ?? 'planned');
    $event_date = !empty($input['event_date']) ? $input['event_date'] : null;
    $cost = isset($input['cost']) ? (float)$input['cost'] : 0;
    $notes = trim($input['notes'] ?? '');

    if (empty($asset_code) || empty($stage) || empty($status)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Asset, stage, and status are required']);
        exit;
    }

    $asset_stmt = $asset_pdo->prepare('SELECT id FROM assets WHERE asset_code = ?');
    $asset_stmt->execute([$asset_code]);
    $asset_id = $asset_stmt->fetchColumn();

    if (!$asset_id) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Asset not found']);
        exit;
    }

    if ($is_edit) {
        if (empty($lifecycle_id)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Lifecycle event ID is required for edits']);
            exit;
        }

        $stmt = $asset_pdo->prepare('UPDATE asset_lifecycle_events
            SET asset_id=?, stage=?, status=?, event_date=?, cost=?, notes=?, updated_at=NOW()
            WHERE id=?');
        $stmt->execute([
            $asset_id,
            $stage,
            $status,
            $event_date,
            $cost,
            $notes,
            $lifecycle_id
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Lifecycle event updated successfully'
        ]);
    } else {
        $stmt = $asset_pdo->prepare('INSERT INTO asset_lifecycle_events (asset_id, stage, status, event_date, cost, notes, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([
            $asset_id,
            $stage,
            $status,
            $event_date,
            $cost,
            $notes
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Lifecycle event created successfully'
        ]);
    }
} catch (PDOException $e) {
    error_log('Error saving lifecycle event: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error saving lifecycle event: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
