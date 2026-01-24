<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ensure database and table exist in canonical procurement DB
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_procurement_sourcing');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.vendors (
        id INT PRIMARY KEY AUTO_INCREMENT,
        vendor_code VARCHAR(50) UNIQUE NOT NULL,
        company_name VARCHAR(255) NOT NULL,
        contact_person VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        address TEXT,
        status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
        rating DECIMAL(3,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (PDOException $e) {
    // proceed; select below will surface error
}

try {
    $stmt = $pdo->prepare("SELECT vendor_code, company_name, contact_person, email, phone, address, status, created_at, updated_at FROM logistic_procurement_sourcing.vendors ORDER BY created_at DESC");
    $stmt->execute();
    $vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $vendors,
        'message' => 'Vendors loaded successfully'
    ]);

} catch (PDOException $e) {
    error_log('Error loading vendors: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
}
?>

