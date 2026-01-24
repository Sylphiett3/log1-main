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
    if ($input === null) {
        $input = $_POST;
    }

    $approvalId = $input['id'] ?? ($input['approval_id'] ?? '');
    if (empty($approvalId)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Approval ID is required']);
        exit;
    }

    $doc_pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=logistic_document_tracking_logistic_record', DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $doc_pdo->exec('SET NAMES utf8mb4');

    $checkStmt = $doc_pdo->prepare('SELECT aw.id, aw.document_id, d.title FROM approval_workflow aw JOIN documents d ON aw.document_id = d.id WHERE aw.id = ?');
    $checkStmt->execute([$approvalId]);
    $record = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$record) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Approval request not found']);
        exit;
    }

    $deleteStmt = $doc_pdo->prepare('DELETE FROM approval_workflow WHERE id = ?');
    $deleteStmt->execute([$approvalId]);

    echo json_encode([
        'success' => true,
        'message' => 'Approval request deleted successfully'
    ]);
} catch (PDOException $e) {
    error_log('Error deleting approval request: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error deleting approval request: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
