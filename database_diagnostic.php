<?php
// Comprehensive Database Diagnostic Script
require_once 'includes/config.php';

echo "<h1>Database Structure Diagnostic</h1>\n";
echo "<style>body { font-family: Arial, sans-serif; margin: 20px; } table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #f2f2f2; } .error { color: red; } .success { color: green; } .warning { color: orange; }</style>\n";

try {
    echo "<h2>✅ Connected to Database Successfully</h2>\n";

    // Check available databases
    echo "<h3>Available Databases:</h3>\n";
    echo "<table>\n";
    echo "<tr><th>Database Name</th><th>Tables Count</th><th>Status</th></tr>\n";

    $databases_to_check = [
        'log1_db',
        'log1_smart_warehousing',
        'logistic_procurement_sourcing',
        'logistic_project_logistic_tracker',
        'logistic_document_tracking',
        'logistic_asset_management',
        'logistic_asset_lifecycle_maintenance'
    ];

    foreach ($databases_to_check as $db_name) {
        try {
            $pdo->exec("USE `$db_name`");
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            $status = count($tables) > 0 ? '<span class="success">✅ Has Data</span>' : '<span class="warning">⚠️ Empty</span>';
            echo "<tr><td><strong>$db_name</strong></td><td>" . count($tables) . "</td><td>$status</td></tr>\n";

            if (count($tables) > 0) {
                echo "<tr><td colspan='3' style='padding-left: 20px; font-size: 0.9em;'>";
                echo "Tables: " . implode(', ', $tables);
                echo "</td></tr>\n";
            }

        } catch (Exception $e) {
            echo "<tr><td><strong>$db_name</strong></td><td colspan='2'><span class='error'>❌ Not Found</span></td></tr>\n";
        }
    }
    echo "</table>\n";

    // Check specific tables that analytics depend on
    echo "<h3>Critical Tables for Analytics:</h3>\n";
    echo "<table>\n";
    echo "<tr><th>Table</th><th>Database</th><th>Records</th><th>Status</th></tr>\n";

    $critical_tables = [
        ['logistic_asset_management', 'assets'],
        ['logistic_project_logistic_tracker', 'projects'],
        ['logistic_procurement_sourcing', 'vendors'],
        ['log1_smart_warehousing', 'inventory'],
    ];

    foreach ($critical_tables as $table_info) {
        list($db, $table) = $table_info;
        try {
            $pdo->exec("USE `$db`");
            $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
            $status = $count > 0 ? '<span class="success">✅ Has Data (' . $count . ' records)</span>' : '<span class="warning">⚠️ Empty</span>';
            echo "<tr><td><strong>$table</strong></td><td>$db</td><td>$count</td><td>$status</td></tr>\n";
        } catch (Exception $e) {
            echo "<tr><td><strong>$table</strong></td><td>$db</td><td colspan='2'><span class='error'>❌ Error: " . $e->getMessage() . "</span></td></tr>\n";
        }
    }
    echo "</table>\n";

    // Test analytics data endpoint
    echo "<h3>Testing Analytics Endpoints:</h3>\n";

    $endpoints = [
        'get_dashboard_graph_data.php',
        'get_analytics_data.php'
    ];

    foreach ($endpoints as $endpoint) {
        try {
            $response = file_get_contents('http://localhost/log1-main/includes/' . $endpoint . '?test=1');
            $data = json_decode($response, true);

            if ($data && isset($data['success'])) {
                echo "<div class='success'>✅ $endpoint: Working (Success: " . ($data['success'] ? 'true' : 'false') . ")</div>\n";
                if (!$data['success']) {
                    echo "<div class='error'>Error: " . ($data['error'] ?? 'Unknown error') . "</div>\n";
                }
            } else {
                echo "<div class='error'>❌ $endpoint: Invalid response format</div>\n";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ $endpoint: Connection failed - " . $e->getMessage() . "</div>\n";
        }
    }

    // Recommendations
    echo "<h3>Recommendations:</h3>\n";
    echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>\n";
    echo "<strong>To fix empty dashboard data:</strong><br>\n";
    echo "1. <strong>Run Database Setup:</strong> Import <code>database_setup.sql</code> in phpMyAdmin<br>\n";
    echo "2. <strong>Check Database Names:</strong> Ensure databases match the names in your config<br>\n";
    echo "3. <strong>Verify Table Structure:</strong> Make sure tables exist and have data<br>\n";
    echo "4. <strong>Test Endpoints:</strong> The URLs above should return valid JSON data<br>\n";
    echo "</div>\n";

} catch (Exception $e) {
    echo "<div class='error'><h3>❌ Database Connection Failed</h3></div>\n";
    echo "<div class='error'>Error: " . $e->getMessage() . "</div>\n";
    echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>\n";
    echo "<strong>Troubleshooting:</strong><br>\n";
    echo "1. Ensure XAMPP/MySQL is running<br>\n";
    echo "2. Check database credentials in <code>includes/config.php</code><br>\n";
    echo "3. Import the database setup file: <code>database_setup.sql</code><br>\n";
    echo "</div>\n";
}
?>
