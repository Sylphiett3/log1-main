<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    // Add a sample inventory item for testing
    $stmt = $pdo->prepare("INSERT IGNORE INTO logistic_smart_warehousing.inventory (
        item_id, product_name, category, quantity, unit_price, location, status
    ) VALUES (
        'SAMPLE-001', 'Sample Product', 'Electronics', 10, 100.00, 'Zone A', 'in_stock'
    )");

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Sample inventory item added successfully',
            'item_id' => 'SAMPLE-001'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add sample item'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
