<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/audit.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!$auth->canManageUsers()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { $input = $_POST; }

$userId = isset($input['user_id']) ? (int)$input['user_id'] : 0;
$newRole = trim($input['role'] ?? '');

$allowed = ['super_admin','user_admin','staff','vendor','admin','user','super-admin'];
if (!$userId || $newRole === '' || !in_array($newRole, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid user or role']);
    exit;
}

// Only super_admin can assign super_admin
if ($newRole === 'super_admin' && !$auth->isSuperAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Only super admin can assign super admin role']);
    exit;
}

try {
    // Get user details before update for audit log
    $userStmt = $pdo->prepare('SELECT full_name, email, role FROM users WHERE id = ?');
    $userStmt->execute([$userId]);
    $userData = $userStmt->fetch(PDO::FETCH_ASSOC);

    if (!$userData) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    $oldRole = $userData['role'];

    // Update user role
    $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
    $ok = $stmt->execute([$newRole, $userId]);
    if (!$ok) throw new Exception('Failed to update user role');

    // Log the role change
    $details = "Role changed from '{$oldRole}' to '{$newRole}' for user: {$userData['full_name']} ({$userData['email']})";
    logAuditEvent('role_change', 'user', $userId, $details);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
