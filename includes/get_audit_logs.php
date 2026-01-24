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

if (!$auth->canManageUsers()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

try {
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 25;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $export = isset($_GET['export']) && $_GET['export'] === 'csv';

    $filters = [];

    if (isset($_GET['action']) && !empty($_GET['action'])) {
        $filters['action'] = $_GET['action'];
    }

    if (isset($_GET['entity_type']) && !empty($_GET['entity_type'])) {
        $filters['entity_type'] = $_GET['entity_type'];
    }

    if (isset($_GET['entity_id']) && !empty($_GET['entity_id'])) {
        $filters['entity_id'] = $_GET['entity_id'];
    }

    if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
        $filters['start_date'] = $_GET['start_date'];
    }

    if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
        $filters['end_date'] = $_GET['end_date'];
    }

    if ($export) {
        // Export to CSV
        exportAuditLogsCsv($filters);
        exit;
    }

    // Get total count for pagination
    $totalCount = getAuditLogsCount($filters);

    // Get paginated results
    $logs = getAuditLogs($limit, $offset, $filters);

    echo json_encode([
        'success' => true,
        'data' => $logs,
        'total' => $totalCount,
        'limit' => $limit,
        'offset' => $offset,
        'message' => 'Audit logs loaded successfully'
    ]);

} catch (Exception $e) {
    error_log('Error loading audit logs: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error loading audit logs',
        'error' => $e->getMessage()
    ]);
}

function getAuditLogsCount($filters = []) {
    global $pdo;

    try {
        $whereConditions = [];
        $params = [];

        if (!empty($filters['action'])) {
            $whereConditions[] = 'action = ?';
            $params[] = $filters['action'];
        }

        if (!empty($filters['entity_type'])) {
            $whereConditions[] = 'entity_type = ?';
            $params[] = $filters['entity_type'];
        }

        if (!empty($filters['entity_id'])) {
            $whereConditions[] = 'entity_id = ?';
            $params[] = $filters['entity_id'];
        }

        if (!empty($filters['start_date'])) {
            $whereConditions[] = 'created_at >= ?';
            $params[] = $filters['start_date'] . ' 00:00:00';
        }

        if (!empty($filters['end_date'])) {
            $whereConditions[] = 'created_at <= ?';
            $params[] = $filters['end_date'] . ' 23:59:59';
        }

        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM log1_db.audit_logs {$whereClause}");
        $stmt->execute($params);

        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        error_log('Get audit logs count error: ' . $e->getMessage());
        return 0;
    }
}

function exportAuditLogsCsv($filters = []) {
    global $pdo;

    try {
        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="audit_logs_' . date('Y-m-d_H-i-s') . '.csv"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        // CSV headers
        fputcsv($output, ['Timestamp', 'User', 'Email', 'Action', 'Entity Type', 'Entity ID', 'Details', 'IP Address']);

        // Get all matching logs (no pagination for export)
        $logs = getAuditLogs(10000, 0, $filters); // Export up to 10k records

        foreach ($logs as $log) {
            fputcsv($output, [
                $log['created_at'],
                $log['full_name'] ?: 'System',
                $log['email'] ?: '',
                $log['action'],
                $log['entity_type'],
                $log['entity_id'],
                $log['details'],
                $log['ip_address']
            ]);
        }

        fclose($output);
        exit;

    } catch (Exception $e) {
        error_log('Export audit logs error: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Export failed']);
    }
}
?>
