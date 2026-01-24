<?php
// Database Setup Test Script
echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Setup Status</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        .warning { color: #f59e0b; }
        .info { background: #e0f2fe; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .btn { background: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn:hover { background: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 8px 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 Database Setup Diagnostic</h1>";

try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2 class='success'>✅ Database Connection: Working</h2>";

    // Check if databases exist
    $databases = [
        'logistic_smart_warehousing' => 'Smart Warehousing (Inventory)',
        'logistic_procurement_sourcing' => 'Procurement (Vendors & Orders)',
        'logistic_project_logistic_tracker' => 'Projects & Shipments',
        'logistic_asset_management' => 'Asset Management',
        'logistic_document_tracking' => 'Document Management'
    ];

    $allExist = true;
    foreach ($databases as $db => $description) {
        try {
            $pdo->exec("USE `$db`");
            echo "<p class='success'>✅ $db - EXISTS ($description)</p>";
        } catch (Exception $e) {
            echo "<p class='error'>❌ $db - MISSING ($description)</p>";
            $allExist = false;
        }
    }

    if ($allExist) {
        echo "<div style='background: #d1fae5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3 class='success'>🎉 All Required Databases Exist!</h3>";
        echo "<p>Your database setup is complete. The dashboard should now display real data.</p>";
        echo "</div>";

        // Test data endpoints
        echo "<h3>🔍 Testing Data Endpoints:</h3>";

        $endpoints = [
            'get_dashboard_graph_data.php' => 'Dashboard Charts',
            'get_analytics_data.php' => 'Analytics KPIs',
            'get_gps_data.php' => 'GPS Tracking'
        ];

        foreach ($endpoints as $endpoint => $description) {
            try {
                $response = file_get_contents("http://localhost/log1-main/includes/$endpoint?test=1");
                $data = json_decode($response, true);

                if ($data && isset($data['success'])) {
                    echo "<p class='success'>✅ $endpoint ($description) - Working</p>";
                } else {
                    echo "<p class='error'>❌ $endpoint ($description) - Invalid Response</p>";
                }
            } catch (Exception $e) {
                echo "<p class='error'>❌ $endpoint ($description) - Connection Failed</p>";
            }
        }

    } else {
        echo "<div style='background: #fef3c7; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3 class='warning'>⚠️ Missing Databases Detected</h3>";
        echo "<p>You need to run the database setup to create the required databases.</p>";
        echo "<a href='database_setup.sql' class='btn' target='_blank'>View SQL Setup File</a>";
        echo "</div>";
    }

} catch (Exception $e) {
    echo "<h2 class='error'>❌ Database Connection Failed</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<div style='background: #fee2e2; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🔧 Troubleshooting Steps:</h4>";
    echo "<ol>";
    echo "<li>Ensure XAMPP is running</li>";
    echo "<li>Check if MySQL service is started in XAMPP control panel</li>";
    echo "<li>Try restarting XAMPP if connection fails</li>";
    echo "<li>Run the database setup: <a href='database_setup.sql'>database_setup.sql</a></li>";
    echo "</ol>";
    echo "</div>";
}

echo "<h3>🚀 Quick Actions:</h3>";
echo "<a href='database_setup.sql' class='btn' target='_blank'>View Database Setup</a>";
echo "<a href='index.php' class='btn'>Go to Dashboard</a>";
echo "<button onclick='window.location.reload()' class='btn'>Refresh This Page</button>";

echo "    </div>
</body>
</html>";
?>
