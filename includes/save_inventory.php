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
        ensure_database_exists('logistic_smart_warehousing');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_smart_warehousing.inventory (
        id INT PRIMARY KEY AUTO_INCREMENT,
        item_id VARCHAR(50) UNIQUE NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        category VARCHAR(100),
        quantity INT DEFAULT 0,
        min_stock_level INT DEFAULT 10,
        max_stock_level INT DEFAULT 100,
        unit_price DECIMAL(10,2),
        location VARCHAR(100),
        po_reference VARCHAR(100),
        status ENUM('in_stock','low_stock','out_of_stock') DEFAULT 'in_stock',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // proceed; handler below will report
}

// Migrate existing table to add missing columns
try {
    $hasStatus = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'inventory' AND COLUMN_NAME = 'status'");
    $hasStatus->execute();
    if (!$hasStatus->fetchColumn()) {
        $pdo->exec("ALTER TABLE logistic_smart_warehousing.inventory ADD COLUMN status ENUM('in_stock','low_stock','out_of_stock') DEFAULT 'in_stock'");
    }

    // Add po_reference column if missing
    $hasPoRef = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'inventory' AND COLUMN_NAME = 'po_reference'");
    $hasPoRef->execute();
    if (!$hasPoRef->fetchColumn()) {
        $pdo->exec("ALTER TABLE logistic_smart_warehousing.inventory ADD COLUMN po_reference VARCHAR(100)");
    }
} catch (PDOException $e) {
    // ignore migration errors; handlers below will surface on use
}

// Ensure storage_zones table exists for integration updates
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_smart_warehousing');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_smart_warehousing.storage_zones (
        id INT PRIMARY KEY AUTO_INCREMENT,
        zone_name VARCHAR(50) NOT NULL,
        zone_type VARCHAR(100),
        capacity INT,
        current_usage INT DEFAULT 0,
        temperature_control TINYINT(1) DEFAULT 0,
        status ENUM('active','maintenance','full') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // proceed; handler below will report
}

// Helper: recalc a storage zone's current_usage from inventory quantities
function recalcStorageZoneUsage(PDO $pdo, $zoneName) {
    if (!$zoneName) return;
    $sumStmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM logistic_smart_warehousing.inventory WHERE location = ?");
    $sumStmt->execute([$zoneName]);
    $sum = (int)$sumStmt->fetchColumn();
    $upd = $pdo->prepare("UPDATE logistic_smart_warehousing.storage_zones SET current_usage = ? WHERE zone_name = ?");
    $upd->execute([$sum, $zoneName]);
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $item_id = $input['item_id'] ?? '';
    $product_name = $input['product_name'] ?? '';
    $category = $input['category'] ?? '';
    $location = $input['location'] ?? '';
    $quantity = $input['quantity'] ?? 0;
    $unit_price = $input['unit_price'] ?? 0;
    $po_reference = $input['po_reference'] ?? '';
    // derive status from quantity
    $status = 'in_stock';
    if ((int)$quantity === 0) $status = 'out_of_stock';
    else if ((int)$quantity > 0 && (int)$quantity < 10) $status = 'low_stock';

    // Validate required fields
    if (empty($item_id) || empty($product_name) || empty($category) || empty($location)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // For new items (not edits), require PO validation
    if (empty($input['is_edit'])) {
        if (empty($po_reference)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'PO reference is required for new inventory items']);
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
            echo json_encode(['success' => false, 'message' => 'PO must be confirmed before inventory can be received']);
            exit;
        }
    }

    // Check if item ID already exists (for new items)
    if (empty($input['is_edit'])) {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM logistic_smart_warehousing.inventory WHERE item_id = ?");
        $check_stmt->execute([$item_id]);
        if ($check_stmt->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Item ID already exists']);
            exit;
        }

        // Insert new inventory item
        $stmt = $pdo->prepare("INSERT INTO logistic_smart_warehousing.inventory (item_id, product_name, category, quantity, unit_price, location, po_reference, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $item_id,
            $product_name,
            $category,
            $quantity,
            $unit_price,
            $location,
            $po_reference,
            $status
        ]);

        if ($success) {
            // Log inventory addition
            $details = "Inventory item added: {$product_name} ({$item_id}) - Category: {$category}, Quantity: {$quantity}, Unit Price: ₱" . number_format($unit_price, 2) . ", Location: {$location}";
            if ($po_reference) {
                $details .= ", PO Reference: {$po_reference}";
            }
            logAuditEvent('inventory_add', 'inventory', $item_id, $details);

            echo json_encode([
                'success' => true,
                'message' => 'Inventory item added successfully'
            ]);
            // Integration: recalc storage usage for this location
            recalcStorageZoneUsage($pdo, $location);
        } else {
            throw new Exception('Failed to insert inventory item');
        }
    } else {
        // Update existing inventory item
        // Capture old location before update (in case location changed)
        $oldLocStmt = $pdo->prepare("SELECT location FROM logistic_smart_warehousing.inventory WHERE item_id=?");
        $oldLocStmt->execute([$item_id]);
        $oldLocation = $oldLocStmt->fetchColumn();

        $stmt = $pdo->prepare("UPDATE logistic_smart_warehousing.inventory SET product_name=?, category=?, quantity=?, unit_price=?, location=?, po_reference=?, status=?, updated_at=NOW() WHERE item_id=?");
        $success = $stmt->execute([
            $product_name,
            $category,
            $quantity,
            $unit_price,
            $location,
            $po_reference,
            $status,
            $item_id
        ]);

        if ($success) {
            // Log inventory update
            $details = "Inventory item updated: {$product_name} ({$item_id}) - Quantity: {$quantity}, Location: {$location}";
            if ($po_reference) {
                $details .= ", PO Reference: {$po_reference}";
            }
            logAuditEvent('inventory_update', 'inventory', $item_id, $details);

            echo json_encode([
                'success' => true,
                'message' => 'Inventory item updated successfully'
            ]);
            // Integration: recalc storage usage for affected zones
            recalcStorageZoneUsage($pdo, $location);
            if ($oldLocation && $oldLocation !== $location) {
                recalcStorageZoneUsage($pdo, $oldLocation);
            }
        } else {
            throw new Exception('Failed to update inventory item');
        }
    }

} catch (PDOException $e) {
    error_log('Error saving inventory item: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error saving inventory item: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
