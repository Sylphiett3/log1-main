<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ensure database & table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_asset_management');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_asset_management.assets (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_code VARCHAR(50) UNIQUE NOT NULL,
        asset_name VARCHAR(255) NOT NULL,
        category VARCHAR(100),
        description TEXT,
        purchase_date DATE,
        purchase_cost DECIMAL(12,2),
        current_value DECIMAL(12,2),
        location VARCHAR(255),
        po_reference VARCHAR(100),
        status ENUM('active','maintenance','disposed') DEFAULT 'active',
        useful_life_years INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    // Add po_reference column if missing
    $hasPoRef = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'assets' AND COLUMN_NAME = 'po_reference'");
    $hasPoRef->execute();
    if (!$hasPoRef->fetchColumn()) {
        $pdo->exec("ALTER TABLE logistic_asset_management.assets ADD COLUMN po_reference VARCHAR(100)");
    }

} catch (PDOException $e) {
    // proceed; select below will surface error
}

try {
    $stmt = $pdo->prepare("SELECT id, asset_code, asset_name, category, location, purchase_date, purchase_cost, current_value, status, description, po_reference FROM logistic_asset_management.assets ORDER BY created_at DESC");
    // include asset_type if present
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM logistic_asset_management.assets LIKE 'asset_type'")->fetchAll();
        if ($cols) {
            $stmt = $pdo->prepare("SELECT id, asset_code, asset_name, asset_type, category, location, purchase_date, purchase_cost, current_value, status, description, po_reference FROM logistic_asset_management.assets ORDER BY created_at DESC");
        }
    } catch (Exception $e) {
        // ignore - older schema
    }
    $stmt->execute();
    $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If no assets exist, add some realistic sample data
    if (empty($assets)) {
        $sampleAssets = [
            [
                'asset_code' => 'AST-' . date('Ymd') . '-001',
                'asset_name' => 'Toyota Hiace Commuter Van',
                'category' => 'vehicle',
                'description' => '2023 Toyota Hiace Commuter 15-seater van for employee transport',
                'purchase_date' => '2023-03-15',
                'purchase_cost' => 1850000.00,
                'current_value' => 1650000.00,
                'location' => 'Main Garage',
                'status' => 'active',
                'po_reference' => 'PO-2023-001'
            ],
            [
                'asset_code' => 'AST-' . date('Ymd') . '-002',
                'asset_name' => 'Dell OptiPlex Desktop Computer',
                'category' => 'equipment',
                'description' => 'High-performance desktop computer for office use',
                'purchase_date' => '2023-06-10',
                'purchase_cost' => 65000.00,
                'current_value' => 52000.00,
                'location' => 'IT Department',
                'status' => 'active',
                'po_reference' => 'PO-2023-002'
            ]
        ];

        foreach ($sampleAssets as $asset) {
            $insertStmt = $pdo->prepare("INSERT INTO logistic_asset_management.assets (asset_code, asset_name, category, description, purchase_date, purchase_cost, current_value, location, status, po_reference, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
            $insertStmt->execute([
                $asset['asset_code'],
                $asset['asset_name'],
                $asset['category'],
                $asset['description'],
                $asset['purchase_date'],
                $asset['purchase_cost'],
                $asset['current_value'],
                $asset['location'],
                $asset['status'],
                $asset['po_reference']
            ]);
        }

        // Fetch again after inserting sample data
        $stmt = $pdo->prepare("SELECT id, asset_code, asset_name, category, location, purchase_date, purchase_cost, current_value, status, description, po_reference FROM logistic_asset_management.assets ORDER BY created_at DESC");
        $stmt->execute();
        $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'success' => true,
        'data' => $assets,
        'message' => 'Assets loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading assets: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
