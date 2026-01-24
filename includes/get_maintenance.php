<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Create connection to the correct database
try {
    $asset_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_asset_management", DB_USER, DB_PASS);
    $asset_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $asset_pdo->exec("SET NAMES utf8mb4");

    // Verify we're in the correct database
    $current_db = $asset_pdo->query('SELECT DATABASE()')->fetchColumn();
    if ($current_db !== 'logistic_asset_management') {
        error_log('Warning: Not in expected database. Current: ' . $current_db);
    }
} catch(PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Ensure database and table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_asset_management');
    }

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
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    error_log('Maintenance table creation failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table creation failed: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $asset_pdo->prepare("SELECT mr.id, mr.maintenance_type, mr.scheduled_date, mr.completed_date as actual_date, mr.status, mr.performed_by as technician, mr.cost, mr.description as notes, a.asset_code, a.asset_name FROM maintenance_records mr JOIN assets a ON mr.asset_id = a.id ORDER BY mr.scheduled_date DESC");
    $stmt->execute();
    $maintenance = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($maintenance)) {
        // Seed sample asset if none exists
        $asset_stmt = $asset_pdo->prepare("SELECT id, asset_code, asset_name FROM assets ORDER BY id ASC LIMIT 1");
        $asset_stmt->execute();
        $asset = $asset_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$asset) {
            $sampleAssetCode = 'AST-' . date('Ymd') . '-MAINT';
            $insert_asset = $asset_pdo->prepare("INSERT INTO assets (asset_code, asset_name, category, description, purchase_date, purchase_cost, current_value, location, status, created_at, updated_at) VALUES (?, ?, 'equipment', ?, ?, ?, ?, ?, 'active', NOW(), NOW())");
            $insert_asset->execute([
                $sampleAssetCode,
                'Sample Maintenance Asset',
                'Asset used to demonstrate maintenance scheduling',
                date('Y-m-d', strtotime('-90 days')),
                150000.00,
                135000.00,
                'Maintenance Yard'
            ]);
            $assetId = $asset_pdo->lastInsertId();
            $asset = [
                'id' => $assetId,
                'asset_code' => $sampleAssetCode,
                'asset_name' => 'Sample Maintenance Asset'
            ];
        }

        $samples = [
            [
                'maintenance_type' => 'preventive',
                'scheduled_date' => date('Y-m-d', strtotime('+7 days')),
                'completed_date' => null,
                'status' => 'scheduled',
                'performed_by' => 'Juan Dela Cruz',
                'cost' => 5000.00,
                'description' => 'Quarterly inspection and calibration.'
            ],
            [
                'maintenance_type' => 'corrective',
                'scheduled_date' => date('Y-m-d', strtotime('-10 days')),
                'completed_date' => date('Y-m-d', strtotime('-3 days')),
                'status' => 'completed',
                'performed_by' => 'Maria Santos',
                'cost' => 12500.00,
                'description' => 'Replaced worn-out hydraulic pump components.'
            ],
            [
                'maintenance_type' => 'predictive',
                'scheduled_date' => date('Y-m-d', strtotime('+21 days')),
                'completed_date' => null,
                'status' => 'in_progress',
                'performed_by' => 'Tech Team Alpha',
                'cost' => 8000.00,
                'description' => 'Sensor data indicates potential overheating, monitoring ongoing.'
            ]
        ];

        $insert_stmt = $asset_pdo->prepare("INSERT INTO maintenance_records (asset_id, maintenance_type, scheduled_date, completed_date, status, performed_by, cost, description, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        foreach ($samples as $sample) {
            $insert_stmt->execute([
                $asset['id'],
                $sample['maintenance_type'],
                $sample['scheduled_date'],
                $sample['completed_date'],
                $sample['status'],
                $sample['performed_by'],
                $sample['cost'],
                $sample['description']
            ]);
        }

        $stmt->execute();
        $maintenance = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'success' => true,
        'data' => $maintenance,
        'message' => 'Maintenance records loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading maintenance: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
