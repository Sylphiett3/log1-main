<?php
require_once __DIR__ . '/includes/config.php';

// Update all remaining files with old database names
$filesToUpdate = [
    'includes/save_storage.php',
    'includes/save_tracking.php',
    'includes/delete_tracking.php',
    'includes/get_storage.php',
    'includes/delete_storage.php',
    'includes/get_analytics_data.php',
    'modules/smart_warehousing.php',
    'database_diagnostic.php',
    'debug_db.php',
    'setup_archive_support.php',
    'database_status.php',
    'simple_db_check.php',
    'test_graph.php',
    'check_inventory_structure.php'
];

$replacements = [
    'log1_smart_warehousing' => 'logistic_smart_warehousing',
    'log1_procurement_sourcing' => 'logistic_procurement_sourcing'
];

foreach ($filesToUpdate as $file) {
    $filePath = __DIR__ . '/' . $file;
    if (file_exists($filePath)) {
        $content = file_get_contents($filePath);
        $originalContent = $content;

        foreach ($replacements as $old => $new) {
            $content = str_replace($old, $new, $content);
        }

        if ($content !== $originalContent) {
            file_put_contents($filePath, $content);
            echo "Updated: $file\n";
        } else {
            echo "No changes needed: $file\n";
        }
    } else {
        echo "File not found: $file\n";
    }
}

echo "Database name updates completed!\n";
echo "Run the sample data setup: php setup_sample_data.php\n";
?>
