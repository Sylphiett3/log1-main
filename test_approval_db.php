<?php
require_once 'includes/config.php';
try {
    $pdo = new PDO('mysql:host=localhost;dbname=logistic_document_tracking_logistic_record', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM approval_workflow');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Approvals count: ' . $result['count'] . PHP_EOL;

    $stmt = $pdo->query('SELECT COUNT(*) as count FROM documents');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Documents count: ' . $result['count'] . PHP_EOL;

    $stmt = $pdo->query('SELECT aw.id, d.document_id, d.title, aw.approval_status, aw.approver_name FROM approval_workflow aw JOIN documents d ON aw.document_id = d.id LIMIT 3');
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo 'Sample data:' . PHP_EOL;
    print_r($results);
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>
