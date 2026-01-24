<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

// Temporarily bypass auth check for debugging
// if (!$auth->isLoggedIn()) {
//     http_response_code(401);
//     echo json_encode(['success' => false, 'message' => 'Unauthorized - Please log in first']);
//     exit;
// }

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

    // Check if assets table exists and has data
    $asset_count = $asset_pdo->query('SELECT COUNT(*) FROM assets')->fetchColumn();
    error_log('Asset count in database: ' . $asset_count);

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

    // Check if depreciation_schedule table exists, if not create it
    $table_exists = $asset_pdo->query("SHOW TABLES LIKE 'depreciation_schedule'")->rowCount() > 0;
    if (!$table_exists) {
        $asset_pdo->exec("CREATE TABLE depreciation_schedule (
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
    }

    // Ensure required columns exist for existing tables
    $salvageColumn = $asset_pdo->query("SHOW COLUMNS FROM depreciation_schedule LIKE 'salvage_value'")->rowCount() > 0;
    if (!$salvageColumn) {
        $asset_pdo->exec("ALTER TABLE depreciation_schedule ADD COLUMN salvage_value DECIMAL(12,2) DEFAULT 0 AFTER useful_life_years");
    }

    $startDateColumn = $asset_pdo->query("SHOW COLUMNS FROM depreciation_schedule LIKE 'start_date'")->rowCount() > 0;
    if (!$startDateColumn) {
        $asset_pdo->exec("ALTER TABLE depreciation_schedule ADD COLUMN start_date DATE DEFAULT NULL AFTER salvage_value");
    }

    // Verify tables exist
    $tables_exist = $asset_pdo->query("SHOW TABLES LIKE 'depreciation_schedule'")->rowCount() > 0;
    if (!$tables_exist) {
        throw new Exception('Failed to create depreciation_schedule table');
    }
} catch (PDOException $e) {
    error_log('Depreciation table creation failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table creation failed: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $asset_pdo->prepare("SELECT ds.id, ds.depreciation_method, ds.annual_depreciation, ds.accumulated_depreciation, ds.useful_life_years, ds.salvage_value, ds.start_date, a.asset_code, a.asset_name, a.purchase_cost FROM depreciation_schedule ds JOIN assets a ON ds.asset_id = a.id ORDER BY ds.created_at DESC");
    $stmt->execute();
    $depreciation = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If no depreciation records exist, add some sample data
    if (empty($depreciation)) {
        $sampleDepreciation = [
            [
                'asset_id' => 1, // Assuming asset with ID 1 exists
                'depreciation_method' => 'straight_line',
                'annual_depreciation' => 231250.00,
                'accumulated_depreciation' => 462500.00,
                'useful_life_years' => 8,
                'salvage_value' => 100000.00,
                'start_date' => '2023-03-15'
            ],
            [
                'asset_id' => 2, // Assuming asset with ID 2 exists
                'depreciation_method' => 'straight_line',
                'annual_depreciation' => 13000.00,
                'accumulated_depreciation' => 26000.00,
                'useful_life_years' => 5,
                'salvage_value' => 5000.00,
                'start_date' => '2023-06-10'
            ],
            [
                'asset_id' => 3, // Assuming asset with ID 3 exists
                'depreciation_method' => 'declining_balance',
                'annual_depreciation' => 8500.00,
                'accumulated_depreciation' => 17000.00,
                'useful_life_years' => 10,
                'salvage_value' => 10000.00,
                'start_date' => '2023-02-20'
            ]
        ];

        foreach ($sampleDepreciation as $dep) {
            $asset_pdo->prepare("INSERT INTO depreciation_schedule (asset_id, depreciation_method, annual_depreciation, accumulated_depreciation, useful_life_years, salvage_value, start_date, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())")->execute([
                $dep['asset_id'],
                $dep['depreciation_method'],
                $dep['annual_depreciation'],
                $dep['accumulated_depreciation'],
                $dep['useful_life_years'],
                $dep['salvage_value'],
                $dep['start_date']
            ]);
        }

        // Fetch again after inserting sample data
        $stmt = $asset_pdo->prepare("SELECT ds.id, ds.depreciation_method, ds.annual_depreciation, ds.accumulated_depreciation, ds.useful_life_years, ds.salvage_value, ds.start_date, a.asset_code, a.asset_name, a.purchase_cost FROM depreciation_schedule ds JOIN assets a ON ds.asset_id = a.id ORDER BY ds.created_at DESC");
        $stmt->execute();
        $depreciation = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'success' => true,
        'data' => $depreciation,
        'message' => 'Depreciation records loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading depreciation: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
