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
    $pdo->exec("CREATE TABLE IF NOT EXISTS routes (
        route_code VARCHAR(50) PRIMARY KEY,
        origin VARCHAR(255) NOT NULL,
        destination VARCHAR(255) NOT NULL,
        distance_km INT NOT NULL,
        avg_time VARCHAR(100) NOT NULL,
        status ENUM('active','inactive','maintenance') DEFAULT 'active',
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

    $route_code = $input['route_code'] ?? '';
    $origin = $input['origin'] ?? '';
    $destination = $input['destination'] ?? '';
    $distance_km = $input['distance_km'] ?? 0;
    $avg_time = $input['avg_time'] ?? '';
    $status = $input['status'] ?? 'active';

    // Validate required fields
    if (empty($route_code) || empty($origin) || empty($destination) || empty($distance_km) || empty($avg_time)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // Check if route code already exists (for new routes)
    if (empty($input['is_edit'])) {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM routes WHERE route_code = ?");
        $check_stmt->execute([$route_code]);
        if ($check_stmt->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Route code already exists']);
            exit;
        }

        // Insert new route
        $stmt = $pdo->prepare("INSERT INTO routes (route_code, origin, destination, distance_km, avg_time, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $success = $stmt->execute([
            $route_code,
            $origin,
            $destination,
            $distance_km,
            $avg_time,
            $status
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Route added successfully'
            ]);
        } else {
            throw new Exception('Failed to insert route');
        }
    } else {
        // Update existing route
        $stmt = $pdo->prepare("UPDATE routes SET origin=?, destination=?, distance_km=?, avg_time=?, status=?, updated_at=NOW() WHERE route_code=?");
        $success = $stmt->execute([
            $origin,
            $destination,
            $distance_km,
            $avg_time,
            $status,
            $route_code
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Route updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update route');
        }
    }
}
catch (PDOException $e) {
    error_log('Error saving route: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
catch (Exception $e) {
    error_log('Error saving route: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
