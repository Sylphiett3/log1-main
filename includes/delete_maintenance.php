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

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    $id = $input['id'] ?? '';

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Maintenance ID is required']);
        exit;
    }

    // Create connection to the correct database
    $asset_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_asset_management", DB_USER, DB_PASS);
    $asset_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $asset_pdo->exec("SET NAMES utf8mb4");

    // Check if maintenance record exists
    $check_stmt = $asset_pdo->prepare("SELECT mr.maintenance_type, a.asset_name FROM maintenance_records mr JOIN assets a ON mr.asset_id = a.id WHERE mr.id = ?");
    $check_stmt->execute([$id]);
    $maintenance = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$maintenance) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Maintenance record not found']);
        exit;
    }

    // Delete the maintenance record
    $stmt = $asset_pdo->prepare("DELETE FROM maintenance_records WHERE id = ?");
    $success = $stmt->execute([$id]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Maintenance record deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete maintenance record');
    }

} catch (PDOException $e) {
    error_log('Error deleting maintenance: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting maintenance: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
