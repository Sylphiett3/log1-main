<?php
// Document Tracking Database Setup
require_once __DIR__ . '/includes/config.php';

try {
    echo "=== DOCUMENT TRACKING DATABASE SETUP ===\n";

    // Create connection to document tracking database
    $doc_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=logistic_document_tracking_logistic_record", DB_USER, DB_PASS);
    $doc_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to document tracking database\n";

    // Drop existing tables in correct order
    $doc_pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    $doc_pdo->exec("DROP TABLE IF EXISTS approval_workflow");
    $doc_pdo->exec("DROP TABLE IF EXISTS document_versions");
    $doc_pdo->exec("DROP TABLE IF EXISTS documents");

    $doc_pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Create documents table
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

    // Create document versions table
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

    // Create approval workflow table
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

    echo "Tables created successfully\n";

    // Insert sample documents
    $sampleDocuments = [
        [
            'document_id' => 'DOC-' . date('Ymd') . '-001',
            'title' => 'Q4 Financial Report 2024',
            'document_type' => 'Financial Report',
            'category' => 'Finance',
            'status' => 'approved',
            'created_by' => 'Finance Team'
        ],
        [
            'document_id' => 'DOC-' . date('Ymd') . '-002',
            'title' => 'Vendor Contract - ABC Logistics',
            'document_type' => 'Contract',
            'category' => 'Procurement',
            'status' => 'pending',
            'created_by' => 'Procurement Department'
        ],
        [
            'document_id' => 'DOC-' . date('Ymd') . '-003',
            'title' => 'Warehouse Operations Manual',
            'document_type' => 'Manual',
            'category' => 'Operations',
            'status' => 'approved',
            'created_by' => 'Operations Team'
        ],
        [
            'document_id' => 'DOC-' . date('Ymd') . '-004',
            'title' => 'IT Security Policy Update',
            'document_type' => 'Policy',
            'category' => 'IT',
            'status' => 'draft',
            'created_by' => 'IT Department'
        ],
        [
            'document_id' => 'DOC-' . date('Ymd') . '-005',
            'title' => 'Employee Handbook 2024',
            'document_type' => 'Handbook',
            'category' => 'HR',
            'status' => 'approved',
            'created_by' => 'HR Department'
        ]
    ];

    foreach ($sampleDocuments as $doc) {
        $doc_pdo->prepare("INSERT INTO documents (document_id, title, document_type, category, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())")->execute([
            $doc['document_id'],
            $doc['title'],
            $doc['document_type'],
            $doc['category'],
            $doc['status'],
            $doc['created_by']
        ]);
    }

    echo "Sample documents inserted\n";

    // Insert sample versions
    $sampleVersions = [
        [
            'document_id' => 1, // Q4 Financial Report
            'version_number' => 'v2.1',
            'changes' => 'Updated Q4 projections and added risk analysis',
            'modified_by' => 'Finance Team'
        ],
        [
            'document_id' => 1,
            'version_number' => 'v2.0',
            'changes' => 'Initial Q4 financial report draft',
            'modified_by' => 'Finance Team'
        ],
        [
            'document_id' => 2, // Vendor Contract
            'version_number' => 'v1.0',
            'changes' => 'Initial contract draft with ABC Logistics',
            'modified_by' => 'Procurement Department'
        ]
    ];

    foreach ($sampleVersions as $version) {
        $doc_pdo->prepare("INSERT INTO document_versions (document_id, version_number, changes, modified_by, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())")->execute([
            $version['document_id'],
            $version['version_number'],
            $version['changes'],
            $version['modified_by']
        ]);
    }

    echo "Sample versions inserted\n";

    // Insert sample approvals
    $sampleApprovals = [
        [
            'document_id' => 2, // Vendor Contract (pending)
            'approver_name' => 'Legal Department',
            'approval_status' => 'pending'
        ],
        [
            'document_id' => 2,
            'approver_name' => 'Finance Department',
            'approval_status' => 'pending'
        ],
        [
            'document_id' => 1, // Q4 Financial Report (approved)
            'approver_name' => 'CEO',
            'approval_status' => 'approved'
        ]
    ];

    foreach ($sampleApprovals as $approval) {
        $doc_pdo->prepare("INSERT INTO approval_workflow (document_id, approver_name, approval_status, submitted_date) VALUES (?, ?, ?, NOW())")->execute([
            $approval['document_id'],
            $approval['approver_name'],
            $approval['approval_status']
        ]);
    }

    echo "Sample approvals inserted\n";

    // Verify tables
    $tables = ['documents', 'document_versions', 'approval_workflow'];
    foreach ($tables as $table) {
        $exists = $doc_pdo->query("SHOW TABLES LIKE '$table'")->rowCount() > 0;
        echo "$table: " . ($exists ? 'EXISTS' : 'NOT FOUND') . "\n";
    }

    echo "\n=== SETUP COMPLETE ===\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
