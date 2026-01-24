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

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $id = $input['id'] ?? '';

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Storage zone ID is required']);
        exit;
    }

    // Check if storage zone exists
    $check_stmt = $pdo->prepare("SELECT zone_name FROM logistic_smart_warehousing.storage_zones WHERE id = ?");
    $check_stmt->execute([$id]);
    $zone = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$zone) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Storage zone not found']);
        exit;
    }

    // Delete the storage zone
    $stmt = $pdo->prepare("DELETE FROM logistic_smart_warehousing.storage_zones WHERE id = ?");
    $success = $stmt->execute([$id]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Storage zone deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete storage zone');
    }

} catch (PDOException $e) {
    error_log('Error deleting storage zone: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred'
    ]);
} catch (Exception $e) {
    error_log('Error deleting storage zone: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
