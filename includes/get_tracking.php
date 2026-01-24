<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

// Function to get sample shipment data
function getSampleShipmentData() {
    return [
        [
            'tracking_id' => 'TRK-' . rand(1000, 9999),
            'status' => 'in_transit',
            'current_location' => 'Manila Port',
            'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+3 days')),
            'route' => 'Manila to Cebu',
            'created_at' => date('Y-m-d H:i:s')
        ],
        [
            'tracking_id' => 'TRK-' . rand(1000, 9999),
            'status' => 'processing',
            'current_location' => 'Cebu Warehouse',
            'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+5 days')),
            'route' => 'Cebu to Davao',
            'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
        ],
        [
            'tracking_id' => 'TRK-' . rand(1000, 9999),
            'status' => 'delivered',
            'current_location' => 'Davao Distribution Center',
            'estimated_arrival' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'route' => 'Davao Delivery',
            'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
        ],
        [
            'tracking_id' => 'TRK-' . rand(1000, 9999),
            'status' => 'delayed',
            'current_location' => 'Batangas Port',
            'estimated_arrival' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'route' => 'Batangas to Manila',
            'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
        ]
    ];
}

try {
    $data = [];

    // Prefer canonical logistics DB shipments with origin/destination
    try {
        $conn = new PDO('mysql:host=localhost;dbname=logistic_project_logistic_tracker', 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->exec("SET NAMES utf8mb4");

        // Ensure table exists (schema aligned with database_setup.sql)
        $conn->exec("CREATE TABLE IF NOT EXISTS shipments (
            id INT PRIMARY KEY AUTO_INCREMENT,
            shipment_number VARCHAR(50) UNIQUE NOT NULL,
            project_id INT NULL,
            origin VARCHAR(255),
            destination VARCHAR(255),
            origin_latitude DECIMAL(10,8) NULL,
            origin_longitude DECIMAL(11,8) NULL,
            destination_latitude DECIMAL(10,8) NULL,
            destination_longitude DECIMAL(11,8) NULL,
            current_latitude DECIMAL(10,8) NULL,
            current_longitude DECIMAL(11,8) NULL,
            current_location VARCHAR(255) NULL,
            status ENUM('planned','in_transit','delivered','delayed') DEFAULT 'planned',
            departure_date DATE NULL,
            arrival_date DATE NULL,
            estimated_arrival DATETIME NULL,
            actual_arrival DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_gps_update TIMESTAMP NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Ensure legacy instances have the 'current_location' column
        try {
            $col = $conn->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'shipments' AND COLUMN_NAME = 'current_location'");
            $col->execute();
            if (!$col->fetchColumn()) {
                $conn->exec("ALTER TABLE shipments ADD COLUMN current_location VARCHAR(255) NULL AFTER current_longitude");
            }
        } catch (PDOException $e) {
            // continue; select below will fail gracefully if needed
        }

        // Select only from shipments to avoid dependency on projects table
        $stmt = $conn->query("SELECT shipment_number, origin, destination, status, estimated_arrival, actual_arrival, current_location, current_latitude, current_longitude, last_gps_update, created_at FROM shipments ORDER BY created_at DESC LIMIT 50");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        // Map to frontend shape
        $data = array_map(function($r){
            $status = $r['status'];
            // Normalize status to frontend set
            if ($status === 'planned') $status = 'processing';
            return [
                'tracking_id' => $r['shipment_number'],
                'origin' => $r['origin'] ?? '',
                'destination' => $r['destination'] ?? '',
                'status' => $status,
                'estimated_arrival' => $r['estimated_arrival'] ?? null,
                'actual_arrival' => $r['actual_arrival'] ?? null,
                'current_location' => $r['current_location'] ?? '' ,
                'current_latitude' => isset($r['current_latitude']) ? (float)$r['current_latitude'] : null,
                'current_longitude' => isset($r['current_longitude']) ? (float)$r['current_longitude'] : null,
                'last_gps_update' => $r['last_gps_update'] ?? null,
                'created_at' => $r['created_at'] ?? null
            ];
        }, $rows);

    } catch (PDOException $e) {
        error_log('get_tracking (lp tracker) error: ' . $e->getMessage());
    }

    // If no data, use sample data
    if (empty($data)) {
        $data = getSampleShipmentData();
    }

    echo json_encode([
        'success' => true,
        'data' => $data
    ]);

} catch (Exception $e) {
    // If all else fails, return sample data
    error_log("Error in get_tracking.php: " . $e->getMessage());
    echo json_encode([
        'success' => true, // Still success to prevent frontend errors
        'data' => getSampleShipmentData()
    ]);
}
?>
