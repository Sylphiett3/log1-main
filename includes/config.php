<?php
session_start();

// Session inactivity timeout (server-side) in seconds
if (!defined('SESSION_TIMEOUT')) {
    define('SESSION_TIMEOUT', 30 * 60); // 30 minutes default
}

// Enforce server-side session timeout using last_activity
if (isset($_SESSION['last_activity'])) {
    $inactive = time() - intval($_SESSION['last_activity']);
    if ($inactive > SESSION_TIMEOUT) {
        // Destroy session when expired
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        // Optionally redirect to login page if this file is included early in request
        // header('Location: login.php'); exit;
    }
}

// Update last activity timestamp for each request
$_SESSION['last_activity'] = time();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

// Set timezone
date_default_timezone_set('Asia/Manila');

// (Previously contained smart warehousing alert configuration - removed)

// Create main PDO connection
try {
    $pdo_options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 30, // Connection timeout in seconds
        PDO::ATTR_PERSISTENT => false, // Disable persistent connections for XAMPP
    ];

    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=log1_db;charset=utf8mb4", DB_USER, DB_PASS, $pdo_options);
    $pdo->exec("SET time_zone = '+08:00'"); // Set timezone to Philippines
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"); // Set charset
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        try {
            // Try to create database without specific options first
            $temp_pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS);
            $temp_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $temp_pdo->exec("SET NAMES utf8mb4");
            $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `log1_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $temp_pdo->exec("USE `log1_db`");
            $temp_pdo = null; // Close temp connection

            // Now create the main connection with full options
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=log1_db;charset=utf8mb4", DB_USER, DB_PASS, $pdo_options);
            $pdo->exec("SET time_zone = '+08:00'");
        } catch(PDOException $inner) {
            error_log("Connection failed: " . $inner->getMessage());
            http_response_code(500);
            if (!headers_sent() && stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
                echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            }
            exit;
        }
    } else {
        error_log("Connection failed: " . $e->getMessage());
        http_response_code(500);
        if (!headers_sent() && stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        }
        exit;
    }
}

// Currency formatter for Philippine Peso
function format_peso($amount) {
    return '₱' . number_format($amount, 2);
}

// Date formatter for Philippine format
function format_date($date, $format = 'M j, Y') {
    return date($format, strtotime($date));
}

// Check if database exists, if not create it
function ensure_database_exists($db_name) {
    global $pdo;
    try {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
        return true;
    } catch(PDOException $e) {
        error_log("Error creating database $db_name: " . $e->getMessage());
        return false;
    }
}

// Ensure all databases exist
$databases = [
    'log1_db',
    'logistic_smart_warehousing',
    'logistic_procurement_sourcing',
    'logistic_project_logistic_tracker',
    'logistic_document_tracking',
    'logistic_document_tracking_logistic_record',
    'logistic_asset_management',
    'log1_document_tracking_record'
];

foreach ($databases as $db) {
    ensure_database_exists($db);
}

if (!defined('GOOGLE_MAPS_API_KEY')) {
    $envKey = getenv('GOOGLE_MAPS_API_KEY');
    define('GOOGLE_MAPS_API_KEY', $envKey ? $envKey : '');
}

// CSRF helpers
if (!function_exists('get_csrf_token')) {
    function get_csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            try {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } catch (Exception $e) {
                $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
            }
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('validate_csrf_token')) {
    function validate_csrf_token($token) {
        if (empty($token) || empty($_SESSION['csrf_token'])) return false;
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}
?>