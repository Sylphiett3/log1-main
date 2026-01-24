<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $doc_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_document_tracking_logistic_record", DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $doc_pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    error_log('Document DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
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
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    error_log('Error ensuring documents table: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare documents table']);
    exit;
}

try {
    $stmt = $doc_pdo->prepare("SELECT id, document_id, title, document_type, category, file_path, file_size, status, created_by, created_at, updated_at FROM documents ORDER BY created_at DESC");
    $stmt->execute();
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($documents)) {
        $seed = [
            [
                'document_id' => 'DOC-' . date('Ymd') . '-001',
                'title' => 'Logistics Standard Operating Procedure',
                'document_type' => 'Manual',
                'category' => 'Operations',
                'file_path' => '/docs/logistics/sop_v1.pdf',
                'file_size' => 245760,
                'status' => 'approved',
                'created_by' => 'System'
            ],
            [
                'document_id' => 'DOC-' . date('Ymd') . '-002',
                'title' => 'Vendor Contract Template',
                'document_type' => 'Contract',
                'category' => 'Procurement',
                'file_path' => '/docs/contracts/vendor_agreement.docx',
                'file_size' => 102400,
                'status' => 'draft',
                'created_by' => 'Legal Team'
            ],
            [
                'document_id' => 'DOC-' . date('Ymd') . '-003',
                'title' => 'Q3 Budget Report',
                'document_type' => 'Report',
                'category' => 'Finance',
                'file_path' => '/docs/finance/q3_budget.xlsx',
                'file_size' => 512000,
                'status' => 'submitted',
                'created_by' => 'Finance Analyst'
            ]
        ];

        $insert = $doc_pdo->prepare("INSERT INTO documents (document_id, title, document_type, category, file_path, file_size, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        foreach ($seed as $doc) {
            $insert->execute([
                $doc['document_id'],
                $doc['title'],
                $doc['document_type'],
                $doc['category'],
                $doc['file_path'],
                $doc['file_size'],
                $doc['status'],
                $doc['created_by']
            ]);
        }

        $stmt->execute();
        $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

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
