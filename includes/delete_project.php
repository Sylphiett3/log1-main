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

// Ensure database exists (table creation handled in get/save endpoints)
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_project_logistic_tracker');
    }
} catch (PDOException $e) {
    // proceed; detailed error will be returned below if operation fails
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $project_code = $input['project_code'] ?? '';

    if (empty($project_code)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Project code is required']);
        exit;
    }

    // Check if project exists
    $check_stmt = $pdo->prepare("SELECT project_name FROM logistic_project_logistic_tracker.projects WHERE project_code = ?");
    $check_stmt->execute([$project_code]);
    $project = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Project not found']);
        exit;
    }

    // Delete the project
    $stmt = $pdo->prepare("DELETE FROM logistic_project_logistic_tracker.projects WHERE project_code = ?");
    $success = $stmt->execute([$project_code]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Project deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete project');
    }

} catch (PDOException $e) {
    error_log('Error deleting project: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting project: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
