<?php
// Simple API Test Script
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    // Test database connection
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if databases exist
    $databases = [
        'logistic_smart_warehousing' => 'Inventory Database',
        'logistic_procurement_sourcing' => 'Procurement Database',
        'logistic_project_logistic_tracker' => 'Projects Database',
        'logistic_asset_management' => 'Assets Database',
        'logistic_document_tracking' => 'Documents Database'
    ];

    $results = [];
    foreach ($databases as $db => $description) {
        try {
            $pdo->exec("USE `$db`");
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            $results[$db] = [
                'status' => 'EXISTS',
                'description' => $description,
                'tables' => count($tables),
                'table_names' => $tables
            ];
        } catch (Exception $e) {
            $results[$db] = [
                'status' => 'MISSING',
                'description' => $description,
                'error' => $e->getMessage()
            ];
        }
    }

    echo json_encode([
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'databases' => $results,
        'server_info' => [
            'php_version' => PHP_VERSION,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}
?>
