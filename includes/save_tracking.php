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

// Ensure database & table exist
function geocode_location($address) {
    $address = trim((string)$address);
    if ($address === '') {
        return [null, null, null];
    }

    $query = http_build_query([
        'format' => 'json',
        'limit' => 1,
        'addressdetails' => 0,
        'q' => $address
    ]);

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: NextGenMMS-GPS/1.0\r\n",
            'timeout' => 5
        ]
    ]);

    $response = @file_get_contents("https://nominatim.openstreetmap.org/search?{$query}", false, $context);
    if ($response === false) {
        return [null, null, null];
    }

    $data = json_decode($response, true);
    if (!empty($data[0]['lat']) && !empty($data[0]['lon'])) {
        $display = $data[0]['display_name'] ?? null;
        return [$data[0]['lat'], $data[0]['lon'], $display];
    }

    return [null, null, null];
}

try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_project_logistic_tracker');
    }
    // Canonical shipments table (aligned with includes/get_tracking.php)
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_project_logistic_tracker.shipments (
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

    // Ensure legacy databases have required columns
    try {
        $colExists = $pdo->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'shipments' AND COLUMN_NAME = 'current_location'");
        $colExists->execute(['logistic_project_logistic_tracker']);
        if (!$colExists->fetchColumn()) {
            $pdo->exec("ALTER TABLE logistic_project_logistic_tracker.shipments ADD COLUMN current_location VARCHAR(255) NULL AFTER current_longitude");
        }
    } catch (PDOException $e) {
        // ignore; proceed even if information_schema not available
    }
} catch (PDOException $e) {
    // Proceed to handler below which will report any errors
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        $input = $_POST;
    }

    $tracking_id = $input["tracking_id"] ?? '';
    $origin = $input['origin'] ?? '';
    $destination = $input['destination'] ?? '';
    $current_location = $input['current_location'] ?? '';
    $current_latitude = $input['current_latitude'] ?? null;
    $current_longitude = $input['current_longitude'] ?? null;
    $status = $input['status'] ?? 'processing';
    $estimated_arrival = $input['estimated_arrival'] ?? null;
    $actual_arrival = $input['actual_arrival'] ?? null;

    // Validate required fields
    if (empty($tracking_id) || empty($origin) || empty($destination) || empty($current_location)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // Map UI status to canonical DB status
    $status_db = ($status === 'processing') ? 'planned' : $status;

    // Determine if we need to geocode (no coordinates provided or location changed)
    $existingShipment = null;
    if (!empty($input['is_edit'])) {
        $stmt = $pdo->prepare("SELECT current_location, current_latitude, current_longitude FROM logistic_project_logistic_tracker.shipments WHERE shipment_number = ?");
        $stmt->execute([$tracking_id]);
        $existingShipment = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $needsGeocode = true;
    if ($current_latitude !== null && $current_longitude !== null) {
        $needsGeocode = false;
    } elseif ($existingShipment && $existingShipment['current_location'] === $current_location && $existingShipment['current_latitude'] !== null && $existingShipment['current_longitude'] !== null) {
        $current_latitude = $existingShipment['current_latitude'];
        $current_longitude = $existingShipment['current_longitude'];
        $needsGeocode = false;
    }

    if ($needsGeocode) {
        [$lat, $lng] = geocode_location($current_location);
        if ($lat !== null && $lng !== null) {
            $current_latitude = $lat;
            $current_longitude = $lng;
        }
    }

    // Check if tracking ID already exists (for new shipments)
    if (empty($input['is_edit'])) {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM logistic_project_logistic_tracker.shipments WHERE shipment_number = ?");
        $check_stmt->execute([$tracking_id]);
        if ($check_stmt->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Tracking ID already exists']);
            exit;
        }

        // Insert new shipment
        $stmt = $pdo->prepare("INSERT INTO logistic_project_logistic_tracker.shipments (shipment_number, origin, destination, current_location, current_latitude, current_longitude, status, estimated_arrival, actual_arrival, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $success = $stmt->execute([
            $tracking_id,
            $origin,
            $destination,
            $current_location,
            $current_latitude,
            $current_longitude,
            $status_db,
            $estimated_arrival,
            $actual_arrival
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Shipment added successfully'
            ]);
        } else {
            throw new Exception('Failed to insert shipment');
        }
    } else {
        // Update existing shipment
        $stmt = $pdo->prepare("UPDATE logistic_project_logistic_tracker.shipments SET origin=?, destination=?, current_location=?, current_latitude=?, current_longitude=?, status=?, estimated_arrival=?, actual_arrival=? WHERE shipment_number=?");
        $success = $stmt->execute([
            $origin,
            $destination,
            $current_location,
            $current_latitude,
            $current_longitude,
            $status_db,
            $estimated_arrival,
            $actual_arrival,
            $tracking_id
        ]);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Shipment updated successfully'
            ]);
        } else {
            throw new Exception('Failed to update shipment');
        }
    }

} catch (PDOException $e) {
    error_log('Error saving shipment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Error saving shipment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getMessage()
    ]);
}
?>
