<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!$auth->canEdit()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['item_id']) || !isset($data['quantity'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$item_id = trim($data['item_id']);
$new_quantity = intval($data['quantity']);

try {
    // Ensure database & table exist with all columns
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

    // Check if item exists
    $checkStmt = $pdo->prepare("SELECT * FROM logistic_smart_warehousing.inventory WHERE item_id = ?");
    $checkStmt->execute([$item_id]);
    $item = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Item not found']);
        exit;
    }

    // Update the inventory quantity
    $updateStmt = $pdo->prepare("UPDATE logistic_smart_warehousing.inventory SET quantity = ?, updated_at = NOW() WHERE item_id = ?");
    $success = $updateStmt->execute([$new_quantity, $item_id]);

    if ($success) {
        // Update status based on new quantity
        $status = 'in_stock';
        if ($new_quantity <= 0) {
            $status = 'out_of_stock';
        } elseif ($new_quantity <= 10) {
            $status = 'low_stock';
        }

        // Update status if it changed
        if ($status !== $item['status']) {
            $statusStmt = $pdo->prepare("UPDATE logistic_smart_warehousing.inventory SET status = ? WHERE item_id = ?");
            $statusStmt->execute([$status, $item_id]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Stock quantity updated successfully',
            'new_quantity' => $new_quantity,
            'status' => $status
        ]);
    } else {
        throw new Exception('Failed to update inventory');
    }

} catch (PDOException $e) {
    error_log('Quick inventory update error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
