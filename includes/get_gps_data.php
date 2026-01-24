<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? 'get_locations';

try {
    switch ($action) {
        case 'get_locations':
            $data = getAllLocations();
            break;

        case 'get_shipment_track':
            $shipment_id = $_GET['id'] ?? null;
            if (!$shipment_id) throw new Exception('Shipment ID required');
            $data = getShipmentTrack($shipment_id);
            break;

        case 'get_asset_locations':
            $data = getAssetLocations();
            break;

        case 'get_routes':
            $data = getRoutes();
            break;

        case 'update_location':
            $entity_type = $_POST['entity_type'] ?? null;
            $entity_id = $_POST['entity_id'] ?? null;
            $latitude = $_POST['latitude'] ?? null;
            $longitude = $_POST['longitude'] ?? null;
            $speed = $_POST['speed'] ?? null;
            $heading = $_POST['heading'] ?? null;

            if (!$entity_type || !$entity_id || !$latitude || !$longitude) {
                throw new Exception('Missing required parameters');
            }

            $data = updateLocation($entity_type, $entity_id, $latitude, $longitude, $speed, $heading);
            break;

        default:
            throw new Exception('Invalid action');
    }

    echo json_encode(array(
        'success' => true,
        'data' => $data
    ));

} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'error' => $e->getMessage(),
        'data' => array()
    ));
}

function getAllLocations() {
    try {
        $pdo = getPDOConnection('logistic_project_logistic_tracker');

        // Get active shipments with GPS data
        $shipments = $pdo->query("
            SELECT
                s.id, s.shipment_number, s.origin, s.destination,
                s.current_latitude, s.current_longitude, s.current_speed,
                s.driver_name, s.vehicle_plate, s.status,
                p.project_name,
                s.last_gps_update
            FROM shipments s
            JOIN projects p ON s.project_id = p.id
            WHERE s.current_latitude IS NOT NULL
            AND s.current_longitude IS NOT NULL
            AND s.status = 'in_transit'
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Get assets with GPS tracking enabled
        $pdo = getPDOConnection('logistic_asset_management');
        $assets = $pdo->query("
            SELECT
                id, asset_code, asset_name, category,
                current_latitude, current_longitude,
                location, gps_enabled, last_gps_update
            FROM assets
            WHERE gps_enabled = TRUE
            AND current_latitude IS NOT NULL
            AND current_longitude IS NOT NULL
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Get recent GPS tracking data
        $pdo = getPDOConnection('logistic_project_logistic_tracker');
        $tracking = $pdo->query("
            SELECT * FROM gps_tracking
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL 2 HOUR)
            ORDER BY recorded_at DESC
            LIMIT 100
        ")->fetchAll(PDO::FETCH_ASSOC);

        return array(
            'shipments' => $shipments,
            'assets' => $assets,
            'tracking' => $tracking,
            'timestamp' => date('Y-m-d H:i:s')
        );

    } catch (Exception $e) {
        return array(
            'shipments' => array(),
            'assets' => array(),
            'tracking' => array(),
            'error' => $e->getMessage()
        );
    }
}

function getShipmentTrack($shipment_id) {
    try {
        $pdo = getPDOConnection('logistic_project_logistic_tracker');

        $shipment = $pdo->query("
            SELECT * FROM shipments WHERE id = $shipment_id
        ")->fetch(PDO::FETCH_ASSOC);

        if (!$shipment) {
            throw new Exception('Shipment not found');
        }

        $tracking = $pdo->query("
            SELECT * FROM gps_tracking
            WHERE entity_type = 'shipment' AND entity_id = $shipment_id
            ORDER BY recorded_at DESC
            LIMIT 50
        ")->fetchAll(PDO::FETCH_ASSOC);

        return array(
            'shipment' => $shipment,
            'tracking' => $tracking
        );

    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

function getAssetLocations() {
    try {
        $pdo = getPDOConnection('logistic_asset_management');

        return $pdo->query("
            SELECT
                id, asset_code, asset_name, category,
                current_latitude, current_longitude,
                location, status, last_gps_update
            FROM assets
            WHERE gps_enabled = TRUE
            AND current_latitude IS NOT NULL
            AND current_longitude IS NOT NULL
        ")->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

function getRoutes() {
    try {
        $pdo = getPDOConnection('logistic_project_logistic_tracker');

        return $pdo->query("
            SELECT * FROM routes WHERE status = 'active'
        ")->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

function updateLocation($entity_type, $entity_id, $latitude, $longitude, $speed = null, $heading = null) {
    try {
        $pdo = getPDOConnection('logistic_project_logistic_tracker');

        // Insert new GPS tracking record
        $stmt = $pdo->prepare("
            INSERT INTO gps_tracking (entity_type, entity_id, latitude, longitude, speed, heading, recorded_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([$entity_type, $entity_id, $latitude, $longitude, $speed, $heading]);

        // Update current location in respective table
        switch ($entity_type) {
            case 'shipment':
                $pdo->prepare("
                    UPDATE shipments
                    SET current_latitude = ?, current_longitude = ?, last_gps_update = NOW()
                    WHERE id = ?
                ")->execute([$latitude, $longitude, $entity_id]);
                break;

            case 'asset':
                $pdo->prepare("
                    UPDATE assets
                    SET current_latitude = ?, current_longitude = ?, last_gps_update = NOW()
                    WHERE id = ?
                ")->execute([$latitude, $longitude, $entity_id]);
                break;
        }

        return array('success' => true, 'message' => 'Location updated');

    } catch (Exception $e) {
        return array('error' => $e->getMessage());
    }
}

function getPDOConnection($database = null) {
    $servername = "localhost";
    $username = "root";
    $password = "";

    $dsn = "mysql:host=$servername";
    if ($database) {
        $dsn .= ";dbname=$database";
    }

    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
    return $pdo;
}
?>
