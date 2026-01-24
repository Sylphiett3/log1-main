<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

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
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $project_code = $input['project_code'] ?? '';
    $project_name = $input['project_name'] ?? '';
    $description = $input['description'] ?? '';
    $start_date = $input['start_date'] ?? '';
    $end_date = $input['end_date'] ?? '';
    $status = $input['status'] ?? 'planning';
    $budget = $input['budget'] ?? 0;

    // Validate required fields
    if (empty($project_code) || empty($project_name) || empty($description) || empty($start_date) || empty($end_date)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // Validate dates
    if (strtotime($end_date) <= strtotime($start_date)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'End date must be after start date']);
        exit;
    }

    // Check if project code already exists (for new projects)
    if (empty($input['is_edit'])) {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM logistic_project_logistic_tracker.projects WHERE project_code = ?");
        $check_stmt->execute([$project_code]);
        if ($check_stmt->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Project code already exists']);
            exit;
        }

        // Insert new project
        $stmt = $pdo->prepare("INSERT INTO logistic_project_logistic_tracker.projects (project_code, project_name, description, start_date, end_date, status, budget, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $project_code,
            $project_name,
            $description,
            $start_date,
            $end_date,
            $status,
            $budget
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Project added successfully'
            ]);
        } else {
            throw new Exception('Failed to insert project');
        }
    } else {
        // Update existing project
        $stmt = $pdo->prepare("UPDATE logistic_project_logistic_tracker.projects SET project_name=?, description=?, start_date=?, end_date=?, status=?, budget=?, updated_at=NOW() WHERE project_code=?");
        $success = $stmt->execute([
            $project_name,
            $description,
            $start_date,
            $end_date,
            $status,
            $budget,
            $project_code
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Project updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update project');
        }
    }

} catch (PDOException $e) {
    error_log('Error saving project: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error saving project: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
