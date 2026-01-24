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
    $stmt = $pdo->prepare("SELECT route_code, origin, destination, distance_km, avg_time, status FROM routes ORDER BY created_at DESC");
    $stmt->execute();
    $routes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If no routes exist, add some sample data
    if (empty($routes)) {
        $sampleRoutes = [
            ['MAN-CEB', 'Manila', 'Cebu', 572, '8-10 hours', 'active'],
            ['CEB-DVO', 'Cebu', 'Davao', 423, '6-8 hours', 'active'],
            ['MAN-DVO', 'Manila', 'Davao', 995, '12-14 hours', 'active'],
            ['CEB-BCD', 'Cebu', 'Bacolod', 120, '2-3 hours', 'active'],
            ['MAN-ILO', 'Manila', 'Iloilo', 450, '6-7 hours', 'active']
        ];

        foreach ($sampleRoutes as $route) {
            $insertStmt = $pdo->prepare("INSERT INTO routes (route_code, origin, destination, distance_km, avg_time, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
            $insertStmt->execute($route);
        }

        // Fetch again after inserting sample data
        $stmt = $pdo->prepare("SELECT route_code, origin, destination, distance_km, avg_time, status FROM routes ORDER BY created_at DESC");
        $stmt->execute();
        $routes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'success' => true,
        'data' => $routes,
        'message' => 'Routes loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading routes: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>
