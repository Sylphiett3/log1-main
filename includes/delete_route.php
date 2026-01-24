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

    $route_code = $input['route_code'] ?? '';

    if (empty($route_code)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Route code is required']);
        exit;
    }

    // Check if route exists
    $check_stmt = $pdo->prepare("SELECT origin FROM routes WHERE route_code = ?");
    $check_stmt->execute([$route_code]);
    $route = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$route) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Route not found']);
        exit;
    }

    // Delete the route
    $stmt = $pdo->prepare("DELETE FROM routes WHERE route_code = ?");
    $success = $stmt->execute([$route_code]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Route deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete route');
    }

} catch (PDOException $e) {
    error_log('Error deleting route: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting route: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
