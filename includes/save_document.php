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

// Ensure database and table exist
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

    // Verify table exists
    $table_exists = $doc_pdo->query("SHOW TABLES LIKE 'documents'")->rowCount() > 0;
    if (!$table_exists) {
        throw new Exception('Failed to create documents table');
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
    error_log('Received document data: ' . json_encode($input));

    $document_id = $input['document_id'] ?? '';
    $title = $input['title'] ?? '';
    $document_type = $input['document_type'] ?? '';
    $category = $input['category'] ?? '';
    $file_path = $input['file_path'] ?? '';
    $file_size = $input['file_size'] ?? 0;
    $status = $input['status'] ?? 'draft';

    // Validate required fields
    if (empty($document_id) || empty($title)) {
        error_log('Validation failed - document_id: "' . $document_id . '", title: "' . $title . '"');
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Document ID and title are required']);
        exit;
    }

    // Check if document ID already exists (for new documents)
    if (empty($input['is_edit'])) {
        // For new documents, check if the ID already exists
        $check_stmt = $doc_pdo->prepare("SELECT COUNT(*) FROM documents WHERE document_id = ?");
        $check_stmt->execute([$document_id]);
        if ($check_stmt->fetchColumn() > 0) {
            // If ID exists, generate a new one
            $timestamp = time();
            $random = mt_rand(100, 999);
            $document_id = 'DOC-' . date('Ymd') . '-' . str_pad($random, 3, '0');
        }

        // Insert new document
        $stmt = $doc_pdo->prepare("INSERT INTO documents (document_id, title, document_type, category, file_path, file_size, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $document_id,
            $title,
            $document_type,
            $category,
            $file_path,
            $file_size,
            $status,
            $_SESSION['full_name'] ?? 'system'
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Document created successfully',
                'document_id' => $document_id
            ]);
        } else {
            throw new Exception('Failed to create document');
        }
    } else {
        // Update existing document
        $stmt = $doc_pdo->prepare("UPDATE documents SET title=?, document_type=?, category=?, file_path=?, file_size=?, status=?, updated_at=NOW() WHERE document_id=?");
        $success = $stmt->execute([
            $title,
            $document_type,
            $category,
            $file_path,
            $file_size,
            $status,
            $document_id
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Document updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update document');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving document: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving document: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
