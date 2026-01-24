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

// Create connection to the correct database
try {
    $asset_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_asset_management", DB_USER, DB_PASS);
    $asset_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $asset_pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Ensure database and table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_asset_management');
    }

    // Ensure assets table exists
    $asset_pdo->exec("CREATE TABLE IF NOT EXISTS assets (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_code VARCHAR(50) UNIQUE NOT NULL,
        asset_name VARCHAR(255) NOT NULL,
        category ENUM('vehicle', 'equipment', 'furniture', 'building', 'land', 'other') DEFAULT 'other',
        location VARCHAR(255),
        purchase_date DATE NOT NULL,
        purchase_cost DECIMAL(12,2) NOT NULL,
        current_value DECIMAL(12,2) NOT NULL,
        status ENUM('active', 'inactive', 'maintenance', 'disposed') DEFAULT 'active',
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure maintenance_records table exists
    $asset_pdo->exec("CREATE TABLE IF NOT EXISTS maintenance_records (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_id INT NOT NULL,
        maintenance_type ENUM('preventive', 'corrective', 'predictive', 'emergency') DEFAULT 'preventive',
        description TEXT,
        cost DECIMAL(10,2),
        performed_by VARCHAR(255),
        scheduled_date DATE,
        completed_date DATE,
        status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
        contract_reference VARCHAR(255) DEFAULT NULL,
        recommend_skp TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    error_log('Table creation failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table creation failed: ' . $e->getMessage()]);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    // Debug: Log received data
    error_log('Received maintenance data: ' . json_encode($input));

    $asset_id_ref = trim($input['asset_id_ref'] ?? '');
    $maintenance_type = trim($input['maintenance_type'] ?? '');
    $scheduled_date = $input['scheduled_date'] ?? '';
    $actual_date = $input['actual_date'] ?? '';
    $status = trim($input['status'] ?? 'scheduled');
    $technician = trim($input['technician'] ?? '');
    $cost = is_numeric($input['cost'] ?? null) ? (float)$input['cost'] : 0;
    $notes = trim($input['notes'] ?? '');
    $contract_reference = trim($input['contract_reference'] ?? '');
    $recommend_skp = !empty($input['recommend_skp']) ? 1 : 0;
    $is_edit = !empty($input['is_edit']);
    $maintenance_id = isset($input['id']) ? (int)$input['id'] : 0;

    // Validate required fields
    if (empty($asset_id_ref) || empty($maintenance_type)) {
        error_log('Validation failed - asset_id_ref: "' . $asset_id_ref . '", maintenance_type: "' . $maintenance_type . '"');
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Asset and maintenance type are required']);
        exit;
    }

    if (!in_array($maintenance_type, ['preventive', 'corrective', 'predictive', 'emergency'], true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid maintenance type']);
        exit;
    }

    if (!in_array($status, ['scheduled', 'in_progress', 'completed', 'cancelled'], true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid status value']);
        exit;
    }

    // Get asset ID from asset code
    $asset_stmt = $asset_pdo->prepare("SELECT id FROM assets WHERE asset_code = ?");
    $asset_stmt->execute([$asset_id_ref]);
    $asset_id = $asset_stmt->fetchColumn();

    // Debug: Log what we're looking for and what we found
    error_log("Looking for asset: '$asset_id_ref', found: '$asset_id'");

    if (!$asset_id) {
        // Try to find asset by name as fallback
        $asset_stmt = $asset_pdo->prepare("SELECT id FROM assets WHERE asset_name = ?");
        $asset_stmt->execute([$asset_id_ref]);
        $asset_id = $asset_stmt->fetchColumn();

        if ($asset_id) {
            error_log("Found asset by name instead: '$asset_id'");
        } else {
            // Get all available asset IDs for debugging
            $all_assets = $asset_pdo->query("SELECT asset_code, asset_name FROM assets")->fetchAll(PDO::FETCH_ASSOC);
            error_log("Available assets: " . json_encode($all_assets));

            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Asset not found']);
            exit;
        }
    }

    // Check if maintenance record exists (for edits)
    if (!$is_edit) {
        // Insert new maintenance record
        $stmt = $asset_pdo->prepare("INSERT INTO maintenance_records (asset_id, maintenance_type, scheduled_date, completed_date, status, performed_by, cost, description, contract_reference, recommend_skp, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $success = $stmt->execute([
            $asset_id,
            $maintenance_type,
            $scheduled_date,
            $actual_date,
            $status,
            $technician,
            $cost,
            $notes,
            $contract_reference,
            $recommend_skp
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Maintenance scheduled successfully'
            ]);
        } else {
            throw new Exception('Failed to schedule maintenance');
        }
    } else {
        if ($maintenance_id <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Maintenance ID is required for updates']);
            exit;
        }

        // Update existing maintenance record
        $stmt = $asset_pdo->prepare("UPDATE maintenance_records SET maintenance_type=?, scheduled_date=?, completed_date=?, status=?, performed_by=?, cost=?, description=?, contract_reference=?, recommend_skp=? WHERE id=?");
        $success = $stmt->execute([
            $maintenance_type,
            $scheduled_date,
            $actual_date,
            $status,
            $technician,
            $cost,
            $notes,
            $contract_reference,
            $recommend_skp,
            $maintenance_id
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Maintenance updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update maintenance');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving maintenance: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving maintenance: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
