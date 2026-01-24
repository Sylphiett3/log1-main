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

try {
    $input = json_decode(file_get_contents('php://input'), true);

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    $approval_id = $input['approval_id'] ?? '';
    $action = $input['approval_action'] ?? ''; // approve|reject
    $comments = $input['comments'] ?? '';

    if (empty($approval_id) || empty($action)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Approval ID and action are required']);
        exit;
    }

    // Create connection to the document tracking database
    $doc_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_document_tracking_logistic_record", DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $doc_pdo->exec("SET NAMES utf8mb4");

    // Validate action
    if (!in_array($action, ['approve', 'reject'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid approval action']);
        exit;
    }

    // Check if approval exists
    $check_stmt = $doc_pdo->prepare("SELECT aw.approval_status, d.title FROM approval_workflow aw JOIN documents d ON aw.document_id = d.id WHERE aw.id = ?");
    $check_stmt->execute([$approval_id]);
    $approval = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$approval) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Approval request not found']);
        exit;
    }

    // Check if already processed
    if ($approval['approval_status'] !== 'pending') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Approval request has already been processed']);
        exit;
    }

    // Update approval status
    $status = $action === 'approve' ? 'approved' : 'rejected';
    $stmt = $doc_pdo->prepare("UPDATE approval_workflow SET approval_status=?, comments=?, action_date=NOW() WHERE id=?");
    $success = $stmt->execute([$status, $comments, $approval_id]);

    if ($success) {
        // If all approvers have approved, update document status
        if ($action === 'approve') {
            $doc_pdo->prepare("UPDATE documents SET status='approved', updated_at=NOW() WHERE id = (SELECT document_id FROM approval_workflow WHERE id = ?)")->execute([$approval_id]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Approval ' . $action . 'd successfully'
        ]);
    } else {
        throw new Exception('Failed to update approval');
    }

} catch (PDOException $e) {
    error_log('Error processing approval: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error processing approval: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
