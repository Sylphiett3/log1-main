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
    $payload = json_decode(file_get_contents('php://input'), true);
    if ($payload === null) {
        $payload = $_POST;
    }

    $documentCode = trim($payload['document_id_ref'] ?? '');
    $approver = trim($payload['approver_name'] ?? '');
    $status = $payload['approval_status'] ?? 'pending';
    $comments = trim($payload['comments'] ?? '');
    $submittedDate = $payload['submitted_date'] ?? '';
    $isEdit = !empty($payload['is_edit']);
    $approvalId = $payload['id'] ?? null;

    if ($documentCode === '' || $approver === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Document and approver are required']);
        exit;
    }

    if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid approval status']);
        exit;
    }

    $doc_pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=logistic_document_tracking_logistic_record', DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $doc_pdo->exec('SET NAMES utf8mb4');

    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_document_tracking_logistic_record');
    }

    $doc_pdo->exec("CREATE TABLE IF NOT EXISTS documents (
        id INT PRIMARY KEY AUTO_INCREMENT,
        document_id VARCHAR(50) UNIQUE NOT NULL,
        title VARCHAR(255) NOT NULL,
        document_type VARCHAR(100),
        category VARCHAR(100),
        file_path VARCHAR(500),
        file_size BIGINT,
        status ENUM('draft','submitted','approved','rejected','archived') DEFAULT 'draft',
        created_by VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_document_id (document_id),
        INDEX idx_status (status),
        INDEX idx_category (category)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $doc_pdo->exec("CREATE TABLE IF NOT EXISTS approval_workflow (
        id INT PRIMARY KEY AUTO_INCREMENT,
        document_id INT NOT NULL,
        approver_name VARCHAR(255) NOT NULL,
        approval_status ENUM('pending','approved','rejected') DEFAULT 'pending',
        comments TEXT,
        submitted_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        action_date TIMESTAMP NULL,
        FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE,
        INDEX idx_document_id (document_id),
        INDEX idx_approver (approver_name),
        INDEX idx_status (approval_status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $docStmt = $doc_pdo->prepare('SELECT id FROM documents WHERE document_id = ?');
    $docStmt->execute([$documentCode]);
    $documentId = $docStmt->fetchColumn();

    if (!$documentId) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Document not found']);
        exit;
    }

    $submittedAt = $submittedDate ? date('Y-m-d H:i:s', strtotime($submittedDate)) : date('Y-m-d H:i:s');
    $actionDate = $status === 'pending' ? null : date('Y-m-d H:i:s');

    if ($isEdit) {
        if (empty($approvalId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Approval ID is required for updates']);
            exit;
        }

        $stmt = $doc_pdo->prepare('UPDATE approval_workflow SET document_id=?, approver_name=?, approval_status=?, comments=?, submitted_date=?, action_date=? WHERE id=?');
        $stmt->execute([
            $documentId,
            $approver,
            $status,
            $comments,
            $submittedAt,
            $actionDate,
            $approvalId
        ]);

        if ($status === 'approved') {
            $doc_pdo->prepare("UPDATE documents SET status='approved', updated_at=NOW() WHERE id = ?")->execute([$documentId]);
        } elseif ($status === 'rejected') {
            $doc_pdo->prepare("UPDATE documents SET status='rejected', updated_at=NOW() WHERE id = ?")->execute([$documentId]);
        } else {
            $doc_pdo->prepare("UPDATE documents SET status='submitted', updated_at=NOW() WHERE id = ?")->execute([$documentId]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Approval request updated successfully'
        ]);
    } else {
        $stmt = $doc_pdo->prepare('INSERT INTO approval_workflow (document_id, approver_name, approval_status, comments, submitted_date, action_date) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $documentId,
            $approver,
            $status,
            $comments,
            $submittedAt,
            $actionDate
        ]);

        if ($status === 'approved') {
            $doc_pdo->prepare("UPDATE documents SET status='approved', updated_at=NOW() WHERE id = ?")->execute([$documentId]);
        } elseif ($status === 'rejected') {
            $doc_pdo->prepare("UPDATE documents SET status='rejected', updated_at=NOW() WHERE id = ?")->execute([$documentId]);
        } else {
            $doc_pdo->prepare("UPDATE documents SET status='submitted', updated_at=NOW() WHERE id = ?")->execute([$documentId]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Approval request created successfully'
        ]);
    }
} catch (PDOException $e) {
    error_log('Error saving approval request: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error saving approval request: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
