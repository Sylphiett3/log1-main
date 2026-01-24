<?php
require_once 'includes/config.php';

try {
    // Check if inventory table exists and show its structure
    $stmt = $pdo->query('DESCRIBE log1_smart_warehousing.inventory');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Current inventory table structure:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']} ({$column['Type']})\n";
    }

    // Check if there's an archive field
    $hasArchive = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'archived' || $column['Field'] === 'is_archived') {
            $hasArchive = true;
            break;
        }
    }

    if (!$hasArchive) {
        echo "\nNo archive field found. Adding archive support...\n";

        // Add archive field if it doesn't exist
        $pdo->exec("ALTER TABLE log1_smart_warehousing.inventory ADD COLUMN archived BOOLEAN DEFAULT FALSE");
        echo "Archive field added successfully!\n";
    } else {
        echo "\nArchive field already exists!\n";
    }

} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "Database 'log1_smart_warehousing' doesn't exist. Please run database setup first.\n";
    } elseif (strpos($e->getMessage(), "doesn't exist") !== false) {
        echo "Table 'inventory' doesn't exist. Please run database setup first.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
