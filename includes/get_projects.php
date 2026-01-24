<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ensure database and table exist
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
        status ENUM('planning','in_progress','completed','on_hold') DEFAULT 'planning',
        budget DECIMAL(10,2) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    // proceed; detailed error will be returned below if operation fails
}

try {
    $stmt = $pdo->prepare("SELECT project_code, project_name, description, start_date, end_date, status, budget FROM logistic_project_logistic_tracker.projects ORDER BY created_at DESC");
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $projects,
        'message' => 'Projects loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading projects: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
