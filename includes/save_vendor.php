<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/audit.php';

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

// Ensure database and table exist (canonical schema)
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_procurement_sourcing');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.vendors (
        id INT PRIMARY KEY AUTO_INCREMENT,
        vendor_code VARCHAR(50) UNIQUE NOT NULL,
        company_name VARCHAR(255) NOT NULL,
        contact_person VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        address TEXT,
        status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
        rating DECIMAL(3,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    // proceed; detailed error will be returned below if operation fails
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $vendor_code = $input['vendor_code'] ?? '';
    $company_name = $input['company_name'] ?? '';
    $contact_person = $input['contact_person'] ?? '';
    $email = $input['email'] ?? '';
    $phone = $input['phone'] ?? '';
    $address = $input['address'] ?? '';
    $status = $input['status'] ?? 'active';

    // Validate required fields (removed tax_id, website, specialization validation)
    if (empty($vendor_code) || empty($company_name) || empty($contact_person) || empty($email) || empty($phone) || empty($address)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Valid email address is required']);
        exit;
    }

    // Check if vendor code already exists (for new vendors)
    if (empty($input['is_edit'])) {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM logistic_procurement_sourcing.vendors WHERE vendor_code = ?");
        $check_stmt->execute([$vendor_code]);
        if ($check_stmt->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Vendor code already exists']);
            exit;
        }

        // Insert new vendor
        $stmt = $pdo->prepare("INSERT INTO logistic_procurement_sourcing.vendors (vendor_code, company_name, contact_person, email, phone, address, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $vendor_code,
            $company_name,
            $contact_person,
            $email,
            $phone,
            $address,
            $status
        ]);

        if ($success) {
            // Log vendor creation
            $details = "New vendor created: {$company_name} ({$vendor_code}) - Contact: {$contact_person}, Email: {$email}";
            logAuditEvent('vendor_create', 'vendor', $vendor_code, $details);

            echo json_encode([
                'success' => true,
                'message' => 'Vendor added successfully'
            ]);
        } else {
            throw new Exception('Failed to insert vendor');
        }
    } else {
        // Get existing vendor data for audit logging
        $existingStmt = $pdo->prepare("SELECT company_name, contact_person, email, phone, address, status FROM logistic_procurement_sourcing.vendors WHERE vendor_code = ?");
        $existingStmt->execute([$vendor_code]);
        $existingData = $existingStmt->fetch(PDO::FETCH_ASSOC);

        if (!$existingData) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Vendor not found']);
            exit;
        }

        // Update existing vendor
        $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.vendors SET company_name=?, contact_person=?, email=?, phone=?, address=?, status=?, updated_at=NOW() WHERE vendor_code=?");
        $success = $stmt->execute([
            $company_name,
            $contact_person,
            $email,
            $phone,
            $address,
            $status,
            $vendor_code
        ]);

        if ($success) {
            // Log vendor update and status changes
            $details = "Vendor updated: {$company_name} ({$vendor_code})";
            if ($existingData['status'] !== $status) {
                $details .= " - Status changed from '{$existingData['status']}' to '{$status}'";
                logAuditEvent('vendor_status_change', 'vendor', $vendor_code, $details);
            } else {
                logAuditEvent('vendor_update', 'vendor', $vendor_code, $details);
            }

            echo json_encode([
                'success' => true,
                'message' => 'Vendor updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update vendor');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving vendor: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving vendor: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
