<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=logistic_smart_warehousing', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check inventory table
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM inventory');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'logistic_smart_warehousing.inventory count: ' . $result['count'] . PHP_EOL;

    // Check table structure
    $stmt = $pdo->query('DESCRIBE inventory');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Columns in logistic_smart_warehousing.inventory:\n";
    foreach ($columns as $col) {
        echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }

    // Check sample data
    if ($result['count'] > 0) {
        $stmt = $pdo->query('SELECT * FROM inventory LIMIT 3');
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "Sample data:\n";
        print_r($data);
    }

    echo 'logistic_smart_warehousing connection successful!' . PHP_EOL;
} catch (Exception $e) {
    echo 'logistic_smart_warehousing Error: ' . $e->getMessage() . PHP_EOL;

    // Try alternative database
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=log1_db', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "Checking log1_db instead:\n";
        $result = $pdo->query('SHOW TABLES LIKE "%inventory%"');
        $tables = $result->fetchAll(PDO::FETCH_ASSOC);
        echo "Inventory-related tables in log1_db:\n";
        print_r($tables);

    } catch (Exception $e2) {
        echo "log1_db Error: " . $e2->getMessage() . PHP_EOL;
    }
}
?>
