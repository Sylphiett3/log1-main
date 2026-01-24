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

if (!$auth->canDelete()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    // If JSON decoding fails or returns null, try POST data
    if ($input === null) {
        $input = $_POST;
    }

    $id = $input['id'] ?? '';

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Asset ID is required']);
        exit;
    }

    // Check if asset exists and get details for audit logging
    $check_stmt = $pdo->prepare("SELECT id, asset_name, asset_code, purchase_cost, location, po_reference FROM logistic_asset_management.assets WHERE id = ?");
    $check_stmt->execute([$id]);
    $asset = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$asset) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Asset not found']);
        exit;
    }

    // Check for related records that would prevent deletion
    $related_records = [];
    $has_related = false;

    // Check maintenance records
    $maintenance_check = $pdo->prepare("SELECT COUNT(*) as count FROM logistic_asset_management.maintenance_records WHERE asset_id = ?");
    $maintenance_check->execute([$id]);
    $maintenance_count = $maintenance_check->fetch(PDO::FETCH_ASSOC)['count'];

    // Check depreciation records
    try {
        $depreciation_check = $pdo->prepare("SELECT COUNT(*) as count FROM logistic_asset_management.depreciation_schedule WHERE asset_id = ?");
        $depreciation_check->execute([$id]);
        $depreciation_count = $depreciation_check->fetch(PDO::FETCH_ASSOC)['count'];
    } catch (PDOException $e) {
        // Table might not exist, skip this check
        $depreciation_count = 0;
    }

    if ($maintenance_count > 0) {
        $related_records[] = "Maintenance records ($maintenance_count)";
        $has_related = true;
    }

    if ($depreciation_count > 0) {
        $related_records[] = "Depreciation records ($depreciation_count)";
        $has_related = true;
    }

    if ($has_related) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Cannot delete asset with related records',
            'related_records' => $related_records
        ]);
        exit;
    }

    try {
        // Start transaction
        $pdo->beginTransaction();

        // Delete the asset
        $delete_stmt = $pdo->prepare("DELETE FROM logistic_asset_management.assets WHERE id = ?");
        $delete_stmt->execute([$id]);

        if ($delete_stmt->rowCount() > 0) {
            // Commit the transaction
            $pdo->commit();

            // Log asset deletion
            $details = "Asset deleted: {$asset['asset_name']} ({$asset['asset_code']}) - Purchase Cost: ₱" . number_format($asset['purchase_cost'], 2) . ", Location: {$asset['location']}";
            if ($asset['po_reference']) {
                $details .= ", PO Reference: {$asset['po_reference']}";
            }
            logAuditEvent('asset_delete', 'asset', $asset['asset_code'], $details);

            echo json_encode([
                'success' => true,
                'message' => 'Asset deleted successfully',
                'deleted_id' => $id
            ]);
        } else {
            $pdo->rollBack();
            throw new Exception('No rows affected - asset may not exist');
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Database error: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error',
            'error' => $e->getMessage()
        ]);
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error deleting asset: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
        exit;
    }
} catch (Exception $e) {
    error_log('Unexpected error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred',
        'error' => $e->getMessage()
    ]);
    exit;
}
