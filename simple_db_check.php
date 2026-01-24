<?php
// Simple database check script
$servername = "localhost";
$username = "root";
$password = "";

try {
    $conn = new mysqli($servername, $username, $password);

    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error . "\n");
    }

    echo "✅ Connected successfully to MySQL\n\n";

    // Check if databases exist
    $databases = [
        'log1_db',
        'log1_smart_warehousing',
        'logistic_procurement_sourcing',
        'logistic_project_logistic_tracker',
        'logistic_document_tracking',
        'logistic_asset_management'
    ];

    echo "📊 Database Status:\n";
    echo str_repeat("=", 50) . "\n";

    foreach ($databases as $db) {
        // Check if database exists
        $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db'");

        if ($result->num_rows > 0) {
            echo "✅ $db - EXISTS\n";

            // Switch to database and check tables
            $conn->select_db($db);
            $tables_result = $conn->query("SHOW TABLES");
            $tables = [];

            if ($tables_result) {
                while ($row = $tables_result->fetch_row()) {
                    $tables[] = $row[0];
                }
            }

            echo "   📋 Tables: " . implode(", ", $tables) . "\n";

            // Check if tables have data
            foreach ($tables as $table) {
                $count_result = $conn->query("SELECT COUNT(*) FROM `$table`");
                if ($count_result) {
                    $count = $count_result->fetch_row()[0];
                    $status = $count > 0 ? "✅ Has $count records" : "⚠️ Empty";
                    echo "      • $table: $status\n";
                }
            }
        } else {
            echo "❌ $db - MISSING\n";
        }
        echo "\n";
    }

    echo str_repeat("=", 50) . "\n";
    echo "🔧 Recommendations:\n";
    echo "1. If databases are missing, run: database_setup.sql\n";
    echo "2. If tables are empty, the setup file should have inserted sample data\n";
    echo "3. If connection fails, check if XAMPP/MySQL is running\n";

    $conn->close();

} catch (Exception $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
    echo "💡 Make sure XAMPP is running and MySQL service is started\n";
}
?>
