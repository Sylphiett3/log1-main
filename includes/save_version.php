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
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_document_id (document_id),
        INDEX idx_status (status),
        INDEX idx_category (category)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $doc_pdo->exec("CREATE TABLE IF NOT EXISTS document_versions (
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

    // Verify tables exist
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
    $input = json_decode(file_get_contents('php://input'), true);

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    // Debug: Log received data
    error_log('Received version data: ' . json_encode($input));

    $document_id_ref = $input['document_id_ref'] ?? '';
    $version_number = $input['version_number'] ?? '';
    $changes = $input['changes'] ?? '';
    $file_path = $input['file_path'] ?? '';

    // Validate required fields
    if (empty($document_id_ref) || empty($version_number)) {
        error_log('Validation failed - document_id_ref: "' . $document_id_ref . '", version_number: "' . $version_number . '"');
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Document and version number are required']);
        exit;
    }

    // Get document ID from document code
    $doc_stmt = $doc_pdo->prepare("SELECT id FROM documents WHERE document_id = ?");
    $doc_stmt->execute([$document_id_ref]);
    $document_id = $doc_stmt->fetchColumn();

    if (!$document_id) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Document not found']);
        exit;
    }

    // Check if version record exists (for edits)
    if (empty($input['is_edit'])) {
        // Insert new version record
        $stmt = $doc_pdo->prepare("INSERT INTO document_versions (document_id, version_number, changes, modified_by, file_path, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $document_id,
            $version_number,
            $changes,
            $_SESSION['full_name'] ?? 'system',
            $file_path
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Document version created successfully'
            ]);
        } else {
            throw new Exception('Failed to create document version');
        }
    } else {
        // Update existing version record
        $stmt = $doc_pdo->prepare("UPDATE document_versions SET version_number=?, changes=?, modified_by=?, file_path=?, updated_at=NOW() WHERE id=?");
        $success = $stmt->execute([
            $version_number,
            $changes,
            $_SESSION['full_name'] ?? 'system',
            $file_path,
            $input['id']
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Document version updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update document version');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving version: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving version: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
