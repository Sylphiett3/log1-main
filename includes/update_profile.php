<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$userId = $_SESSION['user_id'];
$fullName = trim($input['full_name'] ?? '');
$password = $input['password'] ?? '';
$confirm = $input['confirm_password'] ?? '';

if ($fullName === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Full name is required']);
    exit;
}

try {
    $ok = true;
    if ($password !== '') {
        if ($password !== $confirm) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
            exit;
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, password = ? WHERE id = ?');
        $ok = $stmt->execute([$fullName, $hash, $userId]);
    } else {
        $stmt = $pdo->prepare('UPDATE users SET full_name = ? WHERE id = ?');
        $ok = $stmt->execute([$fullName, $userId]);
    }
    if (!$ok) {
        throw new Exception('Failed to update profile');
    }
    $_SESSION['full_name'] = $fullName;
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
