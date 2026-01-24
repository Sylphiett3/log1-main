<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Create connection to the document tracking database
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

// Ensure database and table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_document_tracking_logistic_record');
    }

    // Check if tables exist, create only if missing
    $documents_exist = $doc_pdo->query("SHOW TABLES LIKE 'documents'")->rowCount() > 0;
    if (!$documents_exist) {
        $doc_pdo->exec("CREATE TABLE documents (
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
    }

    // Check and create approval table if missing
    $approvals_exist = $doc_pdo->query("SHOW TABLES LIKE 'approval_workflow'")->rowCount() > 0;
    if (!$approvals_exist) {
        $doc_pdo->exec("CREATE TABLE approval_workflow (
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
    }

    // Verify approval table exists
    $tables_exist = $doc_pdo->query("SHOW TABLES LIKE 'approval_workflow'")->rowCount() > 0;
    if (!$tables_exist) {
        throw new Exception('Failed to create approval_workflow table');
    }
} catch (PDOException $e) {
    error_log('Document table creation failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table creation failed: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $doc_pdo->prepare("SELECT aw.id, aw.approver_name, aw.approval_status, aw.comments, aw.submitted_date, aw.action_date, d.document_id, d.title, d.status as document_status FROM approval_workflow aw JOIN documents d ON aw.document_id = d.id ORDER BY aw.submitted_date DESC");
    $stmt->execute();
    $approvals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($approvals)) {
        $doc_stmt = $doc_pdo->prepare("SELECT id, document_id, title FROM documents ORDER BY id ASC");
        $doc_stmt->execute();
        $documents = $doc_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($documents)) {
            $seedDocuments = [
                [
                    'document_id' => 'DOC-SAMPLE-APP-001',
                    'title' => 'Warehouse Safety Guidelines',
                    'document_type' => 'Policy',
                    'category' => 'Operations',
                    'file_path' => '/docs/operations/warehouse_safety.pdf',
                    'file_size' => 356120,
                    'status' => 'submitted',
                    'created_by' => 'Safety Team'
                ],
                [
                    'document_id' => 'DOC-SAMPLE-APP-002',
                    'title' => 'Procurement Framework Agreement',
                    'document_type' => 'Contract',
                    'category' => 'Procurement',
                    'file_path' => '/docs/procurement/framework_agreement.docx',
                    'file_size' => 214560,
                    'status' => 'draft',
                    'created_by' => 'Procurement Lead'
                ],
                [
                    'document_id' => 'DOC-SAMPLE-APP-003',
                    'title' => 'Quarterly Logistics Budget',
                    'document_type' => 'Report',
                    'category' => 'Finance',
                    'file_path' => '/docs/finance/logistics_budget.xlsx',
                    'file_size' => 489280,
                    'status' => 'submitted',
                    'created_by' => 'Finance Analyst'
                ]
            ];

            $insertDoc = $doc_pdo->prepare("INSERT INTO documents (document_id, title, document_type, category, file_path, file_size, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE title=VALUES(title), document_type=VALUES(document_type), category=VALUES(category), file_path=VALUES(file_path), file_size=VALUES(file_size), status=VALUES(status), created_by=VALUES(created_by), updated_at=NOW()");
            foreach ($seedDocuments as $doc) {
                $insertDoc->execute([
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

            $doc_stmt->execute();
            $documents = $doc_stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        if (!empty($documents)) {
            $seedApprovals = [];
            if (!empty($documents[0])) {
                $seedApprovals[] = [
                    'document_id' => $documents[0]['id'],
                    'approver_name' => 'Maria Dela Cruz',
                    'approval_status' => 'pending',
                    'comments' => 'Awaiting safety director review.',
                    'submitted_date' => date('Y-m-d H:i:s', strtotime('-3 days')),
                    'action_date' => null
                ];
            }
            if (!empty($documents[1])) {
                $seedApprovals[] = [
                    'document_id' => $documents[1]['id'],
                    'approver_name' => 'Carlos Fernandez',
                    'approval_status' => 'approved',
                    'comments' => 'Approved with noted pricing adjustments.',
                    'submitted_date' => date('Y-m-d H:i:s', strtotime('-7 days')),
                    'action_date' => date('Y-m-d H:i:s', strtotime('-5 days'))
                ];
            }
            if (!empty($documents[2])) {
                $seedApprovals[] = [
                    'document_id' => $documents[2]['id'],
                    'approver_name' => 'Jasmine Reyes',
                    'approval_status' => 'rejected',
                    'comments' => 'Please revise forecast assumptions for Q4.',
                    'submitted_date' => date('Y-m-d H:i:s', strtotime('-10 days')),
                    'action_date' => date('Y-m-d H:i:s', strtotime('-9 days'))
                ];
            }

            if (!empty($seedApprovals)) {
                $insertApproval = $doc_pdo->prepare("INSERT INTO approval_workflow (document_id, approver_name, approval_status, comments, submitted_date, action_date) VALUES (?, ?, ?, ?, ?, ?)");
                foreach ($seedApprovals as $approval) {
                    $insertApproval->execute([
                        $approval['document_id'],
                        $approval['approver_name'],
                        $approval['approval_status'],
                        $approval['comments'],
                        $approval['submitted_date'],
                        $approval['action_date']
                    ]);
                }

                $stmt->execute();
                $approvals = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    }

    echo json_encode([
        'success' => true,
        'data' => $approvals,
        'message' => 'Approval requests loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading approvals: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
