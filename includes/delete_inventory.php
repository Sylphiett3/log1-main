<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!$auth->canDelete()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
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
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // continue; handler below will report errors
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $item_id = $input['item_id'] ?? '';

    if (empty($item_id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Item ID is required']);
        exit;
    }

    // Check if item exists and capture its location
    $check_stmt = $pdo->prepare("SELECT product_name, location FROM logistic_smart_warehousing.inventory WHERE item_id = ?");
    $check_stmt->execute([$item_id]);
    $item = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Item not found']);
        exit;
    }

    // Delete the item
    $stmt = $pdo->prepare("DELETE FROM logistic_smart_warehousing.inventory WHERE item_id = ?");
    $success = $stmt->execute([$item_id]);

    if ($success) {
        // Recalculate the storage zone usage for item's location
        if (!empty($item['location'])) {
            try {
                $sumStmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM logistic_smart_warehousing.inventory WHERE location = ?");
                $sumStmt->execute([$item['location']]);
                $sum = (int)$sumStmt->fetchColumn();
                $upd = $pdo->prepare("UPDATE logistic_smart_warehousing.storage_zones SET current_usage = ? WHERE zone_name = ?");
                $upd->execute([$sum, $item['location']]);
            } catch (PDOException $e) {
                // ignore recalculation failure; primary delete already succeeded
            }
        }
        echo json_encode([
            'success' => true,
            'message' => 'Inventory item deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete inventory item');
    }

} catch (PDOException $e) {
    error_log('Error deleting inventory item: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting inventory item: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
