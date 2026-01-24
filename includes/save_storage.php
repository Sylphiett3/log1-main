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

// Ensure database & table exist (aligns with sql/logistic_smart_warehousing.sql)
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
    // If creation fails, continue to try/catch below which will report error
}

// Migrate existing table to add missing columns
try {
    $hasStatus = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'logistic_smart_warehousing' AND TABLE_NAME = 'storage_zones' AND COLUMN_NAME = 'status'");
    $hasStatus->execute();
    if (!$hasStatus->fetchColumn()) {
        $pdo->exec("ALTER TABLE logistic_smart_warehousing.storage_zones ADD COLUMN status ENUM('active','maintenance','full') DEFAULT 'active'");
    }
} catch (PDOException $e) {
    // ignore migration errors; handlers below will surface on use
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $id = $input['id'] ?? null;
    $zone_name = $input['zone_name'] ?? '';
    $zone_type = $input['zone_type'] ?? '';
    $capacity = $input['capacity'] ?? 0;
    $current_usage = $input['current_usage'] ?? 0;
    $temperature_control = isset($input['temperature_control']) ? 1 : 0;
    $status = $input['status'] ?? 'active';

    // Validate required fields
    if (empty($zone_name) || empty($zone_type) || empty($capacity)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // Detect if status column exists (robust for mixed schemas)
    $statusExistsStmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'logistic_smart_warehousing' AND TABLE_NAME = 'storage_zones' AND COLUMN_NAME = 'status'");
    $statusExistsStmt->execute();
    $hasStatusCol = (bool)$statusExistsStmt->fetchColumn();

    if ($id) {
        // Update existing storage zone
        if ($hasStatusCol) {
            $stmt = $pdo->prepare("UPDATE logistic_smart_warehousing.storage_zones SET zone_name=?, zone_type=?, capacity=?, current_usage=?, temperature_control=?, status=? WHERE id=?");
            $success = $stmt->execute([
                $zone_name,
                $zone_type,
                $capacity,
                $current_usage,
                $temperature_control,
                $status,
                $id
            ]);
        } else {
            $stmt = $pdo->prepare("UPDATE logistic_smart_warehousing.storage_zones SET zone_name=?, zone_type=?, capacity=?, current_usage=?, temperature_control=? WHERE id=?");
            $success = $stmt->execute([
                $zone_name,
                $zone_type,
                $capacity,
                $current_usage,
                $temperature_control,
                $id
            ]);
        }

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Storage zone updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update storage zone');
        }
    } else {
        // Insert new storage zone
        if ($hasStatusCol) {
            $stmt = $pdo->prepare("INSERT INTO logistic_smart_warehousing.storage_zones (zone_name, zone_type, capacity, current_usage, temperature_control, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $success = $stmt->execute([
                $zone_name,
                $zone_type,
                $capacity,
                $current_usage,
                $temperature_control,
                $status
            ]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO logistic_smart_warehousing.storage_zones (zone_name, zone_type, capacity, current_usage, temperature_control, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $success = $stmt->execute([
                $zone_name,
                $zone_type,
                $capacity,
                $current_usage,
                $temperature_control
            ]);
        }

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Storage zone added successfully'
            ]);
        } else {
            throw new Exception('Failed to insert storage zone');
        }
    }

} catch (PDOException $e) {
    error_log('Error saving storage zone: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error saving storage zone: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
