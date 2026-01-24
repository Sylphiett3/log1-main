<?php
require_once 'includes/config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test database connection
try {
    $test = $pdo->query('SELECT 1');
    echo "✅ Database connection successful<br>";
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}

// Test inventory data
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM log1_smart_warehousing.inventory");
    $inventoryCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Inventory table exists with " . $inventoryCount['count'] . " items<br>";
} catch (Exception $e) {
    echo "❌ Inventory table error: " . $e->getMessage() . "<br>";
}

// Test projects data
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM logistic_project_logistic_tracker.projects");
    $projectsCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Projects table exists with " . $projectsCount['count'] . " items<br>";
} catch (Exception $e) {
    echo "❌ Projects table error: " . $e->getMessage() . "<br>";
}

// Test assets data
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM logistic_asset_management.assets");
    $assetsCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Assets table exists with " . $assetsCount['count'] . " items<br>";
} catch (Exception $e) {
    echo "❌ Assets table error: " . $e->getMessage() . "<br>";
}

// Test the graph data endpoint
echo "<h2>Testing Graph Data Endpoint</h2>";
echo "<pre>";
include 'includes/get_dashboard_graph_data.php';
echo "</pre>";
?>
