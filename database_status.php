<?php
// Web-based Database Diagnostic
echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Diagnostic</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        .warning { color: #f59e0b; }
        .info { background: #e0f2fe; padding: 10px; border-radius: 4px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 8px 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .status.exists { background: #d1fae5; color: #065f46; }
        .status.missing { background: #fee2e2; color: #991b1b; }
        .status.empty { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 Database Diagnostic Tool</h1>
        <div class='info'>
            <strong>Issue:</strong> Dashboard data not loading because databases may not exist or be empty.
        </div>";

try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2 class='success'>✅ Database Connection Successful</h2>";

    // Check databases
    $databases = [
        'log1_db' => 'Main Database',
        'log1_smart_warehousing' => 'Smart Warehousing (Inventory)',
        'logistic_procurement_sourcing' => 'Procurement (Vendors & Orders)',
        'logistic_project_logistic_tracker' => 'Projects & Shipments',
        'logistic_document_tracking' => 'Document Management',
        'logistic_asset_management' => 'Asset Management'
    ];

    echo "<h3>📊 Database Status</h3>";
    echo "<table>";
    echo "<tr><th>Database</th><th>Purpose</th><th>Status</th><th>Tables</th><th>Data</th></tr>";

    foreach ($databases as $db => $purpose) {
        try {
            $pdo->exec("USE `$db`");
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

            $status = count($tables) > 0 ? "EXISTS" : "EMPTY";
            $statusClass = count($tables) > 0 ? "exists" : "empty";

            echo "<tr>";
            echo "<td><strong>$db</strong></td>";
            echo "<td>$purpose</td>";
            echo "<td><span class='status $statusClass'>$status</span></td>";
            echo "<td>" . count($tables) . " tables</td>";
            echo "<td>";

            if (count($tables) > 0) {
                echo "✅ Has structure";
            } else {
                echo "❌ No tables";
            }

            echo "</td>";
            echo "</tr>";

        } catch (Exception $e) {
            echo "<tr>";
            echo "<td><strong>$db</strong></td>";
            echo "<td>$purpose</td>";
            echo "<td><span class='status missing'>MISSING</span></td>";
            echo "<td colspan='2'>Database not found</td>";
            echo "</tr>";
        }
    }

    echo "</table>";

    echo "<h3>🚀 Next Steps</h3>";
    echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>💡 To Fix Dashboard Data Issues:</h4>";
    echo "<ol>";
    echo "<li><strong>Import Database Setup:</strong> Go to <code>http://localhost/log1-main/database_setup.sql</code></li>";
    echo "<li><strong>Or use phpMyAdmin:</strong> Import the <code>database_setup.sql</code> file</li>";
    echo "<li><strong>Refresh Dashboard:</strong> The analytics and charts should then show real data</li>";
    echo "</ol>";
    echo "</div>";

} catch (Exception $e) {
    echo "<h2 class='error'>❌ Database Connection Failed</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<div style='background: #fef2f2; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🔧 Troubleshooting:</h4>";
    echo "<ul>";
    echo "<li>Ensure XAMPP is running</li>";
    echo "<li>Check if MySQL service is started</li>";
    echo "<li>Verify database credentials in <code>includes/config.php</code></li>";
    echo "</ul>";
    echo "</div>";
}

echo "    </div>
</body>
</html>";
?>
