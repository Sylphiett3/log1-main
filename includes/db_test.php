<?php
header('Content-Type: application/json');

try {
    // Test database connection
    $pdo = new PDO('mysql:host=localhost;dbname=logistic_document_tracking_logistic_record', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('SET NAMES utf8mb4');

    // Test query
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM documents');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Database connection successful',
        'count' => $result['count']
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
