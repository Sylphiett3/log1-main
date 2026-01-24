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

    // Check and create versions table if missing
    $versions_exist = $doc_pdo->query("SHOW TABLES LIKE 'document_versions'")->rowCount() > 0;
    if (!$versions_exist) {
        $doc_pdo->exec("CREATE TABLE document_versions (
            id INT PRIMARY KEY AUTO_INCREMENT,
            document_id INT NOT NULL,
            version_number VARCHAR(20) NOT NULL,
            changes TEXT,
            modified_by VARCHAR(255),
            file_path VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE,
            INDEX idx_document_id (document_id),
            INDEX idx_version_number (version_number)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    // Verify versions table exists
    $tables_exist = $doc_pdo->query("SHOW TABLES LIKE 'document_versions'")->rowCount() > 0;
    if (!$tables_exist) {
        throw new Exception('Failed to create document_versions table');
    }
} catch (PDOException $e) {
    error_log('Document table creation failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Table creation failed: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $doc_pdo->prepare("SELECT dv.id, dv.version_number, dv.changes, dv.modified_by, dv.created_at, dv.file_path, d.document_id, d.title FROM document_versions dv JOIN documents d ON dv.document_id = d.id ORDER BY dv.created_at DESC");
    $stmt->execute();
    $versions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($versions)) {
        // Ensure there is at least one document to associate versions with
        $doc_stmt = $doc_pdo->prepare("SELECT id, document_id, title FROM documents ORDER BY id ASC");
        $doc_stmt->execute();
        $documents = $doc_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($documents)) {
            // Seed documents similar to get_documents.php so dropdown has entries
            $seedDocuments = [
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
                ]
            ];
            $insertDoc = $doc_pdo->prepare("INSERT INTO documents (document_id, title, document_type, category, file_path, file_size, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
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
            $seedVersions = [];
            $firstDoc = $documents[0];
            $seedVersions[] = [
                'document_id' => $firstDoc['id'],
                'version_number' => 'v1.0',
                'changes' => 'Initial release of the document.',
                'modified_by' => 'Documentation Team',
                'file_path' => '/docs/logistics/sop_v1.pdf'
            ];
            if (!empty($documents[1])) {
                $secondDoc = $documents[1];
                $seedVersions[] = [
                    'document_id' => $secondDoc['id'],
                    'version_number' => 'v2.1',
                    'changes' => 'Updated contract clauses and pricing tables.',
                    'modified_by' => 'Legal Team',
                    'file_path' => '/docs/contracts/vendor_agreement_v2_1.docx'
                ];
            }

            $insertVer = $doc_pdo->prepare("INSERT INTO document_versions (document_id, version_number, changes, modified_by, file_path, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
            foreach ($seedVersions as $ver) {
                $insertVer->execute([
                    $ver['document_id'],
                    $ver['version_number'],
                    $ver['changes'],
                    $ver['modified_by'],
                    $ver['file_path']
                ]);
            }

            $stmt->execute();
            $versions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    echo json_encode([
        'success' => true,
        'data' => $versions,
        'message' => 'Document versions loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading versions: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
