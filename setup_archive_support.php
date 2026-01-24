<?php
require_once 'includes/config.php';

try {
    // Check if archived column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM log1_smart_warehousing.inventory LIKE 'archived'");
    $exists = $stmt->fetch();

    if (!$exists) {
        echo "Adding archived column to inventory table...\n";
        $pdo->exec("ALTER TABLE log1_smart_warehousing.inventory ADD COLUMN archived BOOLEAN DEFAULT FALSE");
        echo "✓ Archive column added successfully!\n";
    } else {
        echo "Archive column already exists in inventory table.\n";
    }

    // Check if we need to create storage_zones table for storage management
    try {
        $pdo->query("SELECT 1 FROM storage_zones LIMIT 1");
        echo "Storage zones table exists.\n";
    } catch (Exception $e) {
        echo "Creating storage_zones table...\n";
        $pdo->exec("CREATE TABLE IF NOT EXISTS storage_zones (
            id INT PRIMARY KEY AUTO_INCREMENT,
            zone_name VARCHAR(100) UNIQUE NOT NULL,
            zone_type ENUM('warehouse', 'shelf', 'rack', 'bin') DEFAULT 'warehouse',
            capacity INT DEFAULT 100,
            current_usage INT DEFAULT 0,
            location_description TEXT,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
        echo "✓ Storage zones table created!\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
