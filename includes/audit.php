<?php
require_once __DIR__ . '/config.php';

function logAuditEvent($action, $entity_type, $entity_id, $details = '', $user_id = null, $ip_address = null) {
    global $pdo;

    try {
        // Ensure audit log table exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS log1_db.audit_logs (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT,
            action VARCHAR(100) NOT NULL,
            entity_type VARCHAR(50) NOT NULL,
            entity_id VARCHAR(100),
            details TEXT,
            ip_address VARCHAR(45),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_action (user_id, action),
            INDEX idx_entity (entity_type, entity_id),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $user_id = $user_id ?: ($_SESSION['user_id'] ?? null);
        $ip_address = $ip_address ?: ($_SERVER['REMOTE_ADDR'] ?? null);

        $stmt = $pdo->prepare("INSERT INTO log1_db.audit_logs (user_id, action, entity_type, entity_id, details, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id,
            $action,
            $entity_type,
            $entity_id,
            $details,
            $ip_address,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);

        return true;
    } catch (PDOException $e) {
        error_log('Audit log error: ' . $e->getMessage());
        return false;
    }
}

function getAuditLogs($limit = 100, $offset = 0, $filters = []) {
    global $pdo;

    try {
        $whereConditions = [];
        $params = [];

        if (!empty($filters['user_id'])) {
            $whereConditions[] = 'user_id = ?';
            $params[] = $filters['user_id'];
        }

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
            $params[] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $whereConditions[] = 'created_at <= ?';
            $params[] = $filters['end_date'];
        }

        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

        $stmt = $pdo->prepare("SELECT al.*, u.full_name, u.email FROM log1_db.audit_logs al LEFT JOIN log1_db.users u ON al.user_id = u.id {$whereClause} ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $params[] = $limit;
        $params[] = $offset;
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('Get audit logs error: ' . $e->getMessage());
        return [];
    }
}
?>
