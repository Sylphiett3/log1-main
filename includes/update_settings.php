<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    // Ensure settings table exists in log1_db
    $pdo->exec("CREATE TABLE IF NOT EXISTS user_settings (
        user_id INT PRIMARY KEY,
        notifications TINYINT(1) DEFAULT 0,
        refresh INT DEFAULT 2,
        default_module VARCHAR(64) DEFAULT 'dashboard',
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if (($_GET['action'] ?? '') === 'get') {
        $stmt = $pdo->prepare('SELECT notifications, refresh, default_module FROM user_settings WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['notifications' => 0, 'refresh' => 2, 'default_module' => 'dashboard'];
        echo json_encode(['success' => true, 'data' => $row]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) { $input = $_POST; }

    $notifications = !empty($input['notifications']) ? 1 : 0;
    $refresh = max(1, (int)($input['refresh'] ?? 2));
    $defaultModule = trim($input['defaultModule'] ?? 'dashboard');

    // Upsert
    $stmt = $pdo->prepare('INSERT INTO user_settings (user_id, notifications, refresh, default_module) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE notifications=VALUES(notifications), refresh=VALUES(refresh), default_module=VALUES(default_module)');
    $ok = $stmt->execute([$userId, $notifications, $refresh, $defaultModule]);
    if (!$ok) throw new Exception('Failed to save settings');

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
