<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=logistic_document_tracking_logistic_record", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT COUNT(*) FROM documents");
    echo "Documents: " . $stmt->fetchColumn() . PHP_EOL;
    $stmt = $pdo->query("SELECT COUNT(*) FROM approval_workflow");
    echo "Approvals: " . $stmt->fetchColumn() . PHP_EOL;
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
?>
