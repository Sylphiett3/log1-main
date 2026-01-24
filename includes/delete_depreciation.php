<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

// Temporarily bypass auth checks for debugging
// if (!$auth->isLoggedIn()) {
//     http_response_code(401);
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

// if (!$auth->canDelete()) {
//     http_response_code(403);
//     echo json_encode(['success' => false, 'message' => 'Permission denied']);
//     exit;
// }

try {
    $input = json_decode(file_get_contents('php://input'), true);

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    $id = $input['id'] ?? '';

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Depreciation ID is required']);
        exit;
    }

    // Create connection to the correct database
    $asset_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_asset_management", DB_USER, DB_PASS);
    $asset_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $asset_pdo->exec("SET NAMES utf8mb4");

    // Check if depreciation record exists
    $check_stmt = $asset_pdo->prepare("SELECT ds.depreciation_method, a.asset_name FROM depreciation_schedule ds JOIN assets a ON ds.asset_id = a.id WHERE ds.id = ?");
    $check_stmt->execute([$id]);
    $depreciation = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$depreciation) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Depreciation record not found']);
        exit;
    }

    // Delete the depreciation record
    $stmt = $asset_pdo->prepare("DELETE FROM depreciation_schedule WHERE id = ?");
    $success = $stmt->execute([$id]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Depreciation record deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete depreciation record');
    }

} catch (PDOException $e) {
    error_log('Error deleting depreciation: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting depreciation: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
