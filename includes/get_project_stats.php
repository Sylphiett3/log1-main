<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_project_logistic_tracker');
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_project_logistic_tracker.projects (
        project_code VARCHAR(50) PRIMARY KEY,
        project_name VARCHAR(255) NOT NULL,
        description TEXT,
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        status ENUM('planning','in_progress','completed','delayed','cancelled') DEFAULT 'planning',
        budget DECIMAL(12,2) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = $pdo->prepare("SELECT
        COUNT(*) AS total_projects,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS active_projects,
        SUM(CASE WHEN status = 'planning' THEN 1 ELSE 0 END) AS planning_projects,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_projects,
        SUM(CASE WHEN status = 'delayed' THEN 1 ELSE 0 END) AS delayed_projects
    FROM logistic_project_logistic_tracker.projects");
    $stmt->execute();
    $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    echo json_encode([
        'success' => true,
        'data' => $stats
    ]);

} catch (PDOException $e) {
    error_log('Error loading project stats: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred'
    ]);
}
