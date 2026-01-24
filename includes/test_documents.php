<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

// Temporarily bypass authentication for testing

try {
    $doc_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_document_tracking_logistic_record", DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $doc_pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    error_log('Document database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    $stmt = $doc_pdo->prepare("SELECT d.id, d.document_id, d.title, d.document_type, d.category, d.status, d.created_by, d.created_at, d.updated_at FROM documents d ORDER BY d.created_at DESC");
    $stmt->execute();
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $documents,
        'message' => 'Documents loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading documents: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
