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
        echo json_encode(['success' => false, 'message' => 'Version ID is required']);
        exit;
    }

    // Create connection to the document tracking database
    $doc_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_document_tracking_logistic_record", DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $doc_pdo->exec("SET NAMES utf8mb4");

    // Check if version record exists
    $check_stmt = $doc_pdo->prepare("SELECT dv.version_number, d.title FROM document_versions dv JOIN documents d ON dv.document_id = d.id WHERE dv.id = ?");
    $check_stmt->execute([$id]);
    $version = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$version) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Version record not found']);
        exit;
    }

    // Delete the version record
    $stmt = $doc_pdo->prepare("DELETE FROM document_versions WHERE id = ?");
    $success = $stmt->execute([$id]);

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Document version deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete document version');
    }

} catch (PDOException $e) {
    error_log('Error deleting version: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting version: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
