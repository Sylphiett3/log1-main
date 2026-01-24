<?php
require_once __DIR__ . '/config.php';

/**
 * Ensures the document tracking schema exists and seeds sample data when empty.
 *
 * @param PDO|null $docPdo Optional existing PDO connection to the document tracking database.
 * @return bool True when the schema is ready (seeded at least once), false on failure.
 * @throws Exception When database preparation fails.
 */
function ensure_document_tracking_seeded(?PDO $docPdo = null): bool
{
    static $hasSeeded = false;
    if ($hasSeeded) {
        return true;
    }

    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_document_tracking_logistic_record');
    }

    $createdInternally = false;

    if ($docPdo === null) {
        try {
            $docPdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=logistic_document_tracking_logistic_record',
                DB_USER,
                DB_PASS
            );
            $docPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $docPdo->exec('SET NAMES utf8mb4');
            $createdInternally = true;
        } catch (PDOException $e) {
            throw new Exception('Unable to connect to document tracking database: ' . $e->getMessage(), 0, $e);
        }
    }

    try {
        // Ensure tables exist.
        $docPdo->exec("CREATE TABLE IF NOT EXISTS documents (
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

        $docPdo->exec("CREATE TABLE IF NOT EXISTS document_versions (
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

        $docPdo->exec("CREATE TABLE IF NOT EXISTS approval_workflow (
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

        // Seed sample documents when missing.
        $documentsSeed = [
            [
                'document_id' => 'DOC-001',
                'title' => 'Shipping Contract',
                'document_type' => 'Contract',
                'category' => 'Legal',
                'file_path' => '/docs/legal/shipping_contract_v2.pdf',
                'file_size' => 2450000,
                'status' => 'approved',
                'created_by' => 'Legal Team'
            ],
            [
                'document_id' => 'DOC-002',
                'title' => 'Inventory Report Q4 2024',
                'document_type' => 'Report',
                'category' => 'Operations',
                'file_path' => '/docs/operations/inventory_q4_2024.xlsx',
                'file_size' => 1820000,
                'status' => 'submitted',
                'created_by' => 'Operations Team'
            ],
            [
                'document_id' => 'DOC-003',
                'title' => 'Vendor Agreement Renewal',
                'document_type' => 'Contract',
                'category' => 'Procurement',
                'file_path' => '/docs/procurement/vendor_agreement.docx',
                'file_size' => 3120000,
                'status' => 'draft',
                'created_by' => 'Procurement Team'
            ],
            [
                'document_id' => 'DOC-004',
                'title' => 'Q4 Financial Report',
                'document_type' => 'Report',
                'category' => 'Finance',
                'file_path' => '/docs/finance/q4_financial_report.pdf',
                'file_size' => 4280000,
                'status' => 'submitted',
                'created_by' => 'Finance Team'
            ],
            [
                'document_id' => 'DOC-005',
                'title' => 'Warehouse Safety Guidelines',
                'document_type' => 'Policy',
                'category' => 'Operations',
                'file_path' => '/docs/operations/warehouse_safety.pdf',
                'file_size' => 356120,
                'status' => 'approved',
                'created_by' => 'Safety Team'
            ],
        ];

        $fetchDocId = $docPdo->prepare('SELECT id FROM documents WHERE document_id = ?');
        $insertDocument = $docPdo->prepare('INSERT INTO documents (document_id, title, document_type, category, file_path, file_size, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');

        $docIdMap = [];
        foreach ($documentsSeed as $doc) {
            $fetchDocId->execute([$doc['document_id']]);
            $existingId = $fetchDocId->fetchColumn();
            if (!$existingId) {
                $insertDocument->execute([
                    $doc['document_id'],
                    $doc['title'],
                    $doc['document_type'],
                    $doc['category'],
                    $doc['file_path'],
                    $doc['file_size'],
                    $doc['status'],
                    $doc['created_by']
                ]);
                $existingId = (int)$docPdo->lastInsertId();
            }
            $docIdMap[$doc['document_id']] = (int)$existingId;
        }

        // Seed sample document versions.
        $versionsSeed = [
            [
                'document_code' => 'DOC-001',
                'version_number' => 'v2.1',
                'changes' => 'Updated terms and conditions after shipper feedback.',
                'modified_by' => 'John Doe',
                'file_path' => '/docs/legal/shipping_contract_v21.pdf',
                'created_offset' => '-4 days'
            ],
            [
                'document_code' => 'DOC-001',
                'version_number' => 'v2.0',
                'changes' => 'Initial contract draft for 2024 lanes.',
                'modified_by' => 'Maria Garcia',
                'file_path' => '/docs/legal/shipping_contract_v20.pdf',
                'created_offset' => '-12 days'
            ],
            [
                'document_code' => 'DOC-002',
                'version_number' => 'v1.1',
                'changes' => 'Added revised demand forecast tables.',
                'modified_by' => 'Operations Team',
                'file_path' => '/docs/operations/inventory_q4_2024_v11.xlsx',
                'created_offset' => '-6 days'
            ],
            [
                'document_code' => 'DOC-003',
                'version_number' => 'v0.9',
                'changes' => 'First pass of vendor renewal clauses.',
                'modified_by' => 'Procurement Team',
                'file_path' => '/docs/procurement/vendor_agreement_v09.docx',
                'created_offset' => '-9 days'
            ],
        ];

        $checkVersion = $docPdo->prepare('SELECT COUNT(*) FROM document_versions WHERE document_id = ? AND version_number = ?');
        $insertVersion = $docPdo->prepare('INSERT INTO document_versions (document_id, version_number, changes, modified_by, file_path, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)');

        foreach ($versionsSeed as $version) {
            $docId = $docIdMap[$version['document_code']] ?? null;
            if (!$docId) {
                continue;
            }

            $checkVersion->execute([$docId, $version['version_number']]);
            if ((int)$checkVersion->fetchColumn() > 0) {
                continue;
            }

            $timestamp = date('Y-m-d H:i:s', strtotime($version['created_offset']));
            $insertVersion->execute([
                $docId,
                $version['version_number'],
                $version['changes'],
                $version['modified_by'],
                $version['file_path'],
                $timestamp,
                $timestamp
            ]);
        }

        // Seed sample approvals.
        $approvalsSeed = [
            [
                'document_code' => 'DOC-002',
                'approver_name' => 'Finance Director',
                'approval_status' => 'pending',
                'comments' => 'Awaiting finance alignment before release.',
                'submitted_offset' => '-3 days',
                'action_offset' => null
            ],
            [
                'document_code' => 'DOC-002',
                'approver_name' => 'Logistics VP',
                'approval_status' => 'approved',
                'comments' => 'Numbers validated. Proceed to publish.',
                'submitted_offset' => '-7 days',
                'action_offset' => '-5 days'
            ],
            [
                'document_code' => 'DOC-003',
                'approver_name' => 'Procurement Manager',
                'approval_status' => 'pending',
                'comments' => 'Need vendor counter-signature.',
                'submitted_offset' => '-2 days',
                'action_offset' => null
            ],
            [
                'document_code' => 'DOC-004',
                'approver_name' => 'CFO',
                'approval_status' => 'rejected',
                'comments' => 'Please adjust OPEX assumptions.',
                'submitted_offset' => '-10 days',
                'action_offset' => '-9 days'
            ],
            [
                'document_code' => 'DOC-005',
                'approver_name' => 'Safety Director',
                'approval_status' => 'approved',
                'comments' => 'Compliant with new DOLE guidelines.',
                'submitted_offset' => '-12 days',
                'action_offset' => '-10 days'
            ],
        ];

        $checkApproval = $docPdo->prepare('SELECT COUNT(*) FROM approval_workflow WHERE document_id = ? AND approver_name = ?');
        $insertApproval = $docPdo->prepare('INSERT INTO approval_workflow (document_id, approver_name, approval_status, comments, submitted_date, action_date) VALUES (?, ?, ?, ?, ?, ?)');

        foreach ($approvalsSeed as $approval) {
            $docId = $docIdMap[$approval['document_code']] ?? null;
            if (!$docId) {
                continue;
            }

            $checkApproval->execute([$docId, $approval['approver_name']]);
            if ((int)$checkApproval->fetchColumn() > 0) {
                continue;
            }

            $submittedAt = date('Y-m-d H:i:s', strtotime($approval['submitted_offset']));
            $actionAt = $approval['action_offset'] ? date('Y-m-d H:i:s', strtotime($approval['action_offset'])) : null;

            $insertApproval->execute([
                $docId,
                $approval['approver_name'],
                $approval['approval_status'],
                $approval['comments'],
                $submittedAt,
                $actionAt
            ]);
        }

        $hasSeeded = true;
        return true;
    } catch (PDOException $e) {
        throw new Exception('Failed to prepare document tracking data: ' . $e->getMessage(), 0, $e);
    } finally {
        if ($createdInternally) {
            $docPdo = null;
        }
    }
}
