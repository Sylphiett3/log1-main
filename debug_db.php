<?php
// Simple database connection test
$servername = "localhost";
$username = "root";
$password = "";

try {
    $conn = new mysqli($servername, $username, $password);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "✅ Connected successfully to MySQL<br><br>";

    // Check if databases exist
    $databases = [
        'logistic_procurement_sourcing',
        'logistic_project_logistic_tracker',
        'logistic_document_tracking',
        'logistic_asset_management',
        'log1_smart_warehousing'
    ];

    echo "<h3>Database Status:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Database</th><th>Status</th><th>Tables</th></tr>";

    foreach ($databases as $db) {
        // Check if database exists
        $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db'");

        if ($result->num_rows > 0) {
            echo "<tr><td>$db</td><td style='color: green;'>✅ Exists</td>";

            // Switch to database and check tables
            $conn->select_db($db);
            $tables_result = $conn->query("SHOW TABLES");
            $tables = [];

            if ($tables_result) {
                while ($row = $tables_result->fetch_row()) {
                    $tables[] = $row[0];
                }
            }

            echo "<td>" . implode(", ", $tables) . "</td></tr>";
        } else {
            echo "<tr><td>$db</td><td style='color: red;'>❌ Missing</td><td>N/A</td></tr>";
        }
    }

    echo "</table><br>";

    // Test specific table data
    echo "<h3>Sample Data Check:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Table</th><th>Database</th><th>Record Count</th><th>Status</th></tr>";

    $test_queries = [
        ['logistic_asset_management', 'assets', 'SELECT COUNT(*) FROM assets'],
        ['logistic_project_logistic_tracker', 'projects', 'SELECT COUNT(*) FROM projects'],
        ['logistic_procurement_sourcing', 'vendors', 'SELECT COUNT(*) FROM vendors'],
        ['log1_smart_warehousing', 'inventory', 'SELECT COUNT(*) FROM inventory']
    ];

    foreach ($test_queries as $test) {
        list($db, $table, $query) = $test;

        try {
            $conn->select_db($db);
            $result = $conn->query($query);
            $count = $result->fetch_row()[0];

            $status = $count > 0 ? "✅ Has $count records" : "⚠️ Empty";
            echo "<tr><td>$table</td><td>$db</td><td>$count</td><td>$status</td></tr>";
        } catch (Exception $e) {
            echo "<tr><td>$table</td><td>$db</td><td colspan='2' style='color: red;'>❌ Error: " . $e->getMessage() . "</td></tr>";
        }
    }

    echo "</table><br>";

    // Recommendations
    echo "<h3>Next Steps:</h3>";
    echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px;'>";
    echo "<p><strong>If databases are missing:</strong></p>";
    echo "<ol>";
    echo "<li>Import the <code>database_setup.sql</code> file in phpMyAdmin</li>";
    echo "<li>Or run: <code>http://localhost/log1-main/database_setup.sql</code></li>";
    echo "</ol>";
    echo "<p><strong>If tables are empty:</strong></p>";
    echo "<ol>";
    echo "<li>The setup file should have inserted sample data</li>";
    echo "<li>Check if the import completed successfully</li>";
    echo "</ol>";
    echo "</div>";

    $conn->close();

} catch (Exception $e) {
    echo "<div style='color: red;'><h3>❌ Connection Failed</h3>";
    echo "Error: " . $e->getMessage() . "</div>";
    echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<p><strong>Make sure:</strong></p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>No firewall blocking MySQL port (3306)</li>";
    echo "</ul>";
    echo "</div>";
}
?>
