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

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) $input = $_POST;

    $asset_id = isset($input['id']) ? (int)$input['id'] : 0;
    $reason = trim($input['reason'] ?? 'Disposed');
    $date = $input['date'] ?? date('Y-m-d');

    if ($asset_id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Asset ID required']);
        exit;
    }

    // Update status to disposed and create disposal record
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE logistic_asset_management.assets SET status = 'disposed', updated_at = NOW() WHERE id = ?");
        $ok = $stmt->execute([$asset_id]);

        if (!$ok) throw new Exception('Failed to update asset status');

        // Ensure disposals table exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_asset_management.asset_disposals (
            id INT PRIMARY KEY AUTO_INCREMENT,
            asset_id INT NOT NULL,
            asset_code VARCHAR(50),
            asset_name VARCHAR(255),
            reason TEXT,
            disposed_at DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $assetRow = $pdo->prepare("SELECT asset_code, asset_name FROM logistic_asset_management.assets WHERE id = ?");
        $assetRow->execute([$asset_id]);
        $ar = $assetRow->fetch(PDO::FETCH_ASSOC);

        $ins = $pdo->prepare("INSERT INTO logistic_asset_management.asset_disposals (asset_id, asset_code, asset_name, reason, disposed_at) VALUES (?, ?, ?, ?, ?)");
        $ins->execute([$asset_id, $ar['asset_code'] ?? null, $ar['asset_name'] ?? null, $reason, $date]);

        $details = "Asset disposed: " . ($ar['asset_name'] ?? 'unknown') . " (" . ($ar['asset_code'] ?? $asset_id) . ") - Reason: " . $reason . " Date: " . $date;
        logAuditEvent('asset_dispose', 'asset', $ar['asset_code'] ?? $asset_id, $details);

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Asset disposed successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    error_log('Dispose asset error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

?>
