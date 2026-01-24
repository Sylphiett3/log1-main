<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

// Temporarily bypass auth checks for debugging
// if (!$auth->isLoggedIn()) {
//     http_response_code(401);
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

// if (!$auth->canEdit()) {
//     http_response_code(403);
//     echo json_encode(['success' => false, 'message' => 'Permission denied']);
//     exit;
// }

// Create connection to the correct database
try {
    $asset_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_asset_management", DB_USER, DB_PASS);
    $asset_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $asset_pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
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

    // Ensure depreciation_schedule table exists
    $asset_pdo->exec("CREATE TABLE IF NOT EXISTS depreciation_schedule (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_id INT NOT NULL,
        depreciation_method ENUM('straight_line', 'declining_balance', 'units_of_production') DEFAULT 'straight_line',
        useful_life_years INT,
        salvage_value DECIMAL(12,2) DEFAULT 0,
        start_date DATE DEFAULT NULL,
        annual_depreciation DECIMAL(12,2),
        accumulated_depreciation DECIMAL(12,2) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure required columns exist on existing tables
    $salvageColumn = $asset_pdo->query("SHOW COLUMNS FROM depreciation_schedule LIKE 'salvage_value'")->rowCount() > 0;
    if (!$salvageColumn) {
        $asset_pdo->exec("ALTER TABLE depreciation_schedule ADD COLUMN salvage_value DECIMAL(12,2) DEFAULT 0 AFTER useful_life_years");
    }

    $startDateColumn = $asset_pdo->query("SHOW COLUMNS FROM depreciation_schedule LIKE 'start_date'")->rowCount() > 0;
    if (!$startDateColumn) {
        $asset_pdo->exec("ALTER TABLE depreciation_schedule ADD COLUMN start_date DATE DEFAULT NULL AFTER salvage_value");
    }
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
    error_log('Received depreciation data: ' . json_encode($input));

    $asset_id_ref = $input['asset_id_ref'] ?? '';
    $depreciation_method = $input['depreciation_method'] ?? 'straight_line';
    $annual_depreciation = $input['annual_depreciation'] ?? 0;
    $accumulated_depreciation = $input['accumulated_depreciation'] ?? 0;
    $useful_life_years = $input['useful_life_years'] ?? null;
    $salvage_value = $input['salvage_value'] ?? 0;
    $start_date = $input['start_date'] ?? date('Y-m-d');

    // Validate required fields
    if (empty($asset_id_ref)) {
        error_log('Validation failed - asset_id_ref: "' . $asset_id_ref . '"');
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Asset is required']);
        exit;
    }

    // Get asset ID from asset code
    $asset_stmt = $asset_pdo->prepare("SELECT id FROM assets WHERE asset_code = ?");
    $asset_stmt->execute([$asset_id_ref]);
    $asset_id = $asset_stmt->fetchColumn();

    if (!$asset_id) {
        // Try to find asset by name as fallback
        $asset_stmt = $asset_pdo->prepare("SELECT id FROM assets WHERE asset_name = ?");
        $asset_stmt->execute([$asset_id_ref]);
        $asset_id = $asset_stmt->fetchColumn();

        if (!$asset_id) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Asset not found']);
            exit;
        }
    }

    // Check if depreciation record exists (for edits)
    if (empty($input['is_edit'])) {
        // Insert new depreciation record
        $stmt = $asset_pdo->prepare("INSERT INTO depreciation_schedule (asset_id, depreciation_method, useful_life_years, salvage_value, annual_depreciation, accumulated_depreciation, start_date, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $success = $stmt->execute([
            $asset_id,
            $depreciation_method,
            $useful_life_years,
            $salvage_value,
            $annual_depreciation,
            $accumulated_depreciation,
            $start_date
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Depreciation record added successfully'
            ]);
        } else {
            throw new Exception('Failed to add depreciation record');
        }
    } else {
        // Update existing depreciation record
        $stmt = $asset_pdo->prepare("UPDATE depreciation_schedule SET depreciation_method=?, useful_life_years=?, salvage_value=?, annual_depreciation=?, accumulated_depreciation=?, start_date=? WHERE id=?");
        $success = $stmt->execute([
            $depreciation_method,
            $useful_life_years,
            $salvage_value,
            $annual_depreciation,
            $accumulated_depreciation,
            $start_date,
            $input['id']
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Depreciation record updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update depreciation record');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving depreciation: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving depreciation: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
