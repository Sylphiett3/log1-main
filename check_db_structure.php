<?php
// Diagnostic script to check database structure
try {
    require_once __DIR__ . '/includes/config.php';

    echo "Connected to database successfully\n\n";

    // Check if assets table exists
    $result = $pdo->query("SHOW TABLES LIKE 'logistic_asset_lifecycle_maintenance.assets'");
    if ($result->rowCount() > 0) {
        echo "Assets table exists\n";

        // Check structure
        $columns = $pdo->query("DESCRIBE logistic_asset_lifecycle_maintenance.assets")->fetchAll(PDO::FETCH_ASSOC);
        echo "Assets table structure:\n";
        foreach ($columns as $col) {
            echo "  {$col['Field']} - {$col['Type']} - {$col['Key']} - {$col['Null']}\n";
        }
    } else {
        echo "Assets table does NOT exist\n";
    }

    echo "\n";

    // Check if maintenance table exists
    $result = $pdo->query("SHOW TABLES LIKE 'logistic_asset_lifecycle_maintenance.maintenance_schedule'");
    if ($result->rowCount() > 0) {
        echo "Maintenance table exists\n";

        // Check structure
        $columns = $pdo->query("DESCRIBE logistic_asset_lifecycle_maintenance.maintenance_schedule")->fetchAll(PDO::FETCH_ASSOC);
        echo "Maintenance table structure:\n";
        foreach ($columns as $col) {
            echo "  {$col['Field']} - {$col['Type']} - {$col['Key']} - {$col['Null']}\n";
        }
    } else {
        echo "Maintenance table does NOT exist\n";
    }

    echo "\n";

    // Check if depreciation table exists
    $result = $pdo->query("SHOW TABLES LIKE 'logistic_asset_lifecycle_maintenance.asset_depreciation'");
    if ($result->rowCount() > 0) {
        echo "Depreciation table exists\n";

        // Check structure
        $columns = $pdo->query("DESCRIBE logistic_asset_lifecycle_maintenance.asset_depreciation")->fetchAll(PDO::FETCH_ASSOC);
        echo "Depreciation table structure:\n";
        foreach ($columns as $col) {
            echo "  {$col['Field']} - {$col['Type']} - {$col['Key']} - {$col['Null']}\n";
        }
    } else {
        echo "Depreciation table does NOT exist\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
