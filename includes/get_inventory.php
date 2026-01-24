<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ensure database & table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_smart_warehousing');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_smart_warehousing.inventory (
        id INT PRIMARY KEY AUTO_INCREMENT,
        item_id VARCHAR(50) UNIQUE NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        category VARCHAR(100),
        quantity INT DEFAULT 0,
        min_stock_level INT DEFAULT 10,
        max_stock_level INT DEFAULT 100,
        unit_price DECIMAL(10,2),
        location VARCHAR(100),
        po_reference VARCHAR(100),
        status ENUM('in_stock','low_stock','out_of_stock') DEFAULT 'in_stock',
        archived BOOLEAN DEFAULT FALSE,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // proceed; select below will surface error
}

try {
    $archived = isset($_GET['archived']) ? ($_GET['archived'] === '1') : false;

    // Check if archived column exists in the table
    $columns = $pdo->query("DESCRIBE logistic_smart_warehousing.inventory")->fetchAll(PDO::FETCH_ASSOC);
    $hasArchivedColumn = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'archived') {
            $hasArchivedColumn = true;
            break;
        }
    }

    if ($hasArchivedColumn) {
        $query = "SELECT * FROM logistic_smart_warehousing.inventory WHERE archived = ? ORDER BY created_at DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$archived ? 1 : 0]);
    } else {
        // If archived column doesn't exist, return all items (for backward compatibility)
        $query = "SELECT * FROM logistic_smart_warehousing.inventory ORDER BY created_at DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
    }

    $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $inventory,
        'message' => 'Inventory loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading inventory: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
