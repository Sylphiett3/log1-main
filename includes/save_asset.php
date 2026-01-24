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

// Ensure database & table exist
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_asset_management');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_asset_management.assets (
        id INT PRIMARY KEY AUTO_INCREMENT,
        asset_code VARCHAR(50) UNIQUE NOT NULL,
        asset_name VARCHAR(255) NOT NULL,
        asset_type ENUM('property','fixed','liquid','other') DEFAULT 'other',
        category VARCHAR(100),
        description TEXT,
        purchase_date DATE,
        purchase_cost DECIMAL(12,2),
        current_value DECIMAL(12,2),
        location VARCHAR(255),
        po_reference VARCHAR(100),
        status ENUM('active','maintenance','disposed') DEFAULT 'active',
        useful_life_years INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    // Add po_reference column if missing
    $hasPoRef = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'assets' AND COLUMN_NAME = 'po_reference'");
    $hasPoRef->execute();
    if (!$hasPoRef->fetchColumn()) {
        $pdo->exec("ALTER TABLE logistic_asset_management.assets ADD COLUMN po_reference VARCHAR(100)");
    }

} catch (PDOException $e) {
    // proceed; handler below will report
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    $id = isset($input['id']) ? (int)$input['id'] : 0;
    $asset_code = $input['asset_code'] ?? ($input['asset_id'] ?? '');
    $asset_name = $input['asset_name'] ?? '';
    $asset_type = $input['asset_type'] ?? ($input['assetType'] ?? 'other');
    $category = $input['category'] ?? '';
    $description = $input['description'] ?? '';
    $purchase_date = $input['purchase_date'] ?? '';
    $purchase_cost = $input['purchase_cost'] ?? 0;
    $current_value = $input['current_value'] ?? 0;
    $location = $input['location'] ?? '';
    $status = $input['status'] ?? 'active';
    $po_reference = $input['po_reference'] ?? '';

    // Debug: Log received data
    error_log('Received asset data: ' . json_encode($input));

    // Validate required fields
    if (empty($asset_code) || empty($asset_name)) {
        error_log('Validation failed - asset_code: "' . $asset_code . '", asset_name: "' . $asset_name . '"');
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Asset code and name are required']);
        exit;
    }

    // For new assets (not edits), require PO validation
    if (!$id) {
        if (empty($po_reference)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'PO reference is required for new assets']);
            exit;
        }

        // Validate PO exists and is approved
        $poCheck = $pdo->prepare("SELECT status FROM logistic_procurement_sourcing.purchase_orders WHERE po_number = ?");
        $poCheck->execute([$po_reference]);
        $poData = $poCheck->fetch(PDO::FETCH_ASSOC);

        if (!$poData) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'PO reference not found in system']);
            exit;
        }

        if (!in_array($poData['status'], ['confirmed', 'delivered', 'completed'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'PO must be confirmed before asset can be registered']);
            exit;
        }
    }

    // Check if asset exists for update by id first, fallback to asset_code
    $existing_asset = null;
    if ($id > 0) {
        $check_stmt = $pdo->prepare("SELECT id, asset_code FROM logistic_asset_management.assets WHERE id = ?");
        $check_stmt->execute([$id]);
        $existing_asset = $check_stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing_asset && empty($asset_code)) {
            $asset_code = $existing_asset['asset_code'];
        }
    }

    if (!$existing_asset && !empty($asset_code)) {
        $check_stmt = $pdo->prepare("SELECT id, asset_code FROM logistic_asset_management.assets WHERE asset_code = ?");
        $check_stmt->execute([$asset_code]);
        $existing_asset = $check_stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing_asset) {
            $id = (int)$existing_asset['id'];
        }
    }

    if ($existing_asset) {
        // Update existing asset
        $stmt = $pdo->prepare("UPDATE logistic_asset_management.assets SET asset_code=?, asset_name=?, asset_type=?, category=?, description=?, purchase_date=?, purchase_cost=?, current_value=?, location=?, status=?, po_reference=?, updated_at=NOW() WHERE id=?");
        $success = $stmt->execute([
            $asset_code,
            $asset_name,
            $asset_type,
            $category,
            $description,
            $purchase_date,
            $purchase_cost,
            $current_value,
            $location,
            $status,
            $po_reference,
            $id
        ]);

        if ($success) {
            // Log asset update
            $details = "Asset updated: {$asset_name} ({$asset_code}) - Location: {$location}, Current Value: ₱" . number_format($current_value, 2);
            if ($po_reference) {
                $details .= ", PO Reference: {$po_reference}";
            }
            logAuditEvent('asset_update', 'asset', $asset_code, $details);

            echo json_encode([
                'success' => true,
                'message' => 'Asset updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update asset');
        }
    } else {
        // Insert new asset
        $stmt = $pdo->prepare("INSERT INTO logistic_asset_management.assets (asset_code, asset_name, asset_type, category, description, purchase_date, purchase_cost, current_value, location, status, po_reference, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $asset_code,
            $asset_name,
            $asset_type,
            $category,
            $description,
            $purchase_date,
            $purchase_cost,
            $current_value,
            $location,
            $status,
            $po_reference
        ]);

        if ($success) {
            // Log asset registration
            $details = "Asset registered: {$asset_name} ({$asset_code}) - Category: {$category}, Purchase Cost: ₱" . number_format($purchase_cost, 2) . ", Location: {$location}";
            if ($po_reference) {
                $details .= ", PO Reference: {$po_reference}";
            }
            logAuditEvent('asset_register', 'asset', $asset_code, $details);

            echo json_encode([
                'success' => true,
                'message' => 'Asset registered successfully',
                'asset_id' => $asset_code
            ]);
        } else {
            throw new Exception('Failed to register asset');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving asset: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving asset: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
