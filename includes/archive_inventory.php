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

if (!$data || !isset($data['item_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$item_id = trim($data['item_id']);

try {
    // Check if archived column exists in the table
    $columns = $pdo->query("DESCRIBE logistic_smart_warehousing.inventory")->fetchAll(PDO::FETCH_ASSOC);
    $hasArchivedColumn = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'archived') {
            $hasArchivedColumn = true;
            break;
        }
    }

    if (!$hasArchivedColumn) {
        // Add archived column if it doesn't exist
        $pdo->exec("ALTER TABLE logistic_smart_warehousing.inventory ADD COLUMN archived BOOLEAN DEFAULT FALSE");
        $hasArchivedColumn = true;
    }

    // Check if item exists
    $checkStmt = $pdo->prepare("SELECT * FROM logistic_smart_warehousing.inventory WHERE item_id = ?");
    $checkStmt->execute([$item_id]);
    $item = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Item not found']);
        exit;
    }

    // Handle different actions
    $action = $data['action'] ?? 'archive';
    if ($action === 'restore') {
        $newArchivedStatus = 0;
        $actionText = 'restored';
    } else {
        // Toggle archive status (archive/unarchive)
        $newArchivedStatus = $item['archived'] ? 0 : 1;
        $actionText = $newArchivedStatus ? 'archived' : 'unarchived';
    }

    $updateStmt = $pdo->prepare("UPDATE logistic_smart_warehousing.inventory SET archived = ?, updated_at = NOW() WHERE item_id = ?");
    $success = $updateStmt->execute([$newArchivedStatus, $item_id]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => "Item {$actionText} successfully",
            'archived' => $newArchivedStatus
        ]);
    } else {
        throw new Exception('Failed to update archive status');
    }

} catch (PDOException $e) {
    error_log('Archive operation error: ' . $e->getMessage());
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
