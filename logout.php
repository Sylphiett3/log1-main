<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Only allow POST for logout to prevent CSRF via GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo 'Method Not Allowed';
	exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!validate_csrf_token($token)) {
	http_response_code(400);
	echo 'Invalid CSRF token';
	exit;
}

$auth->logout();
?>