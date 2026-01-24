<?php
require_once 'config.php';
require_once 'email_config.php';

class Auth {
    private $pdo;

    private function reconnect() {
        global $pdo;
        try {
            if ($pdo) {
                $pdo = null; // Close existing connection
            }

            // Re-establish connection using the same options as config.php
            $pdo_options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 30,
                PDO::ATTR_PERSISTENT => false,
            ];

            $pdo = new PDO("mysql:host=localhost;dbname=log1_db;charset=utf8mb4", 'root', '', $pdo_options);
            $pdo->exec("SET time_zone = '+08:00'");
            $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->pdo = $pdo;
            return true;
        } catch (PDOException $e) {
            error_log("Reconnection failed: " . $e->getMessage());
            return false;
        }
    }

    private function executeWithRetry($callback, $maxRetries = 2) {
        $attempts = 0;
        while ($attempts <= $maxRetries) {
            try {
                return $callback();
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'MySQL server has gone away') !== false && $attempts < $maxRetries) {
                    if ($this->reconnect()) {
                        $attempts++;
                        continue;
                    }
                }
                throw $e;
            }
        }
    }

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function register($full_name, $email, $password, $role = 'user') {
        return $this->executeWithRetry(function() use ($full_name, $email, $password, $role) {
            try {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (full_name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([$full_name, $email, $hashed_password, $role]);
            } catch (PDOException $e) {
                // If role column doesn't exist or needs modification, try to fix it
                if (strpos($e->getMessage(), 'Unknown column') !== false || strpos($e->getMessage(), 'role') !== false) {
                    try {
                        $this->pdo->exec("ALTER TABLE users MODIFY role VARCHAR(32) NOT NULL DEFAULT 'user'");
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO users (full_name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
                        $stmt = $this->pdo->prepare($sql);
                        return $stmt->execute([$full_name, $email, $hashed_password, $role]);
                    } catch (PDOException $e2) {
                        // If that fails too, try without role column
                        try {
                            $this->pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(32) NOT NULL DEFAULT 'user'");
                            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                            $sql = "INSERT INTO users (full_name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
                            $stmt = $this->pdo->prepare($sql);
                            return $stmt->execute([$full_name, $email, $hashed_password, $role]);
                        } catch (PDOException $e3) {
                            return false;
                        }
                    }
                }
                return false;
            }
        });
    }

    public function login($email, $password) {
        return $this->executeWithRetry(function() use ($email, $password) {
            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // 2FA flow
                $twoFACode = $this->generate2FACode();
                $expiresAt = date('Y-m-d H:i:s', time() + 600); // 10 minutes from now

                // Update user with 2FA code and expiry
                $updateSql = "UPDATE users SET two_fa_code = ?, two_fa_expires_at = ?, two_fa_verified = 0, is_temp_login = 1 WHERE id = ?";
                $updateStmt = $this->pdo->prepare($updateSql);
                $updateStmt->execute([$twoFACode, $expiresAt, $user['id']]);

                // Store user info in session temporarily (not fully logged in yet)
                $_SESSION['temp_user_id'] = $user['id'];
                $_SESSION['temp_user_email'] = $user['email'];
                $_SESSION['temp_user_name'] = $user['full_name'];
                $_SESSION['temp_user_role'] = $user['role'];

                // Send 2FA code via email
                $emailSender = new EmailSender();
                $emailSent = $emailSender->send2FACode($user['email'], $user['full_name'], $twoFACode);

                // Fallback: Log the code for testing (remove in production)
                if (!$emailSent) {
                    $emailSender->logCodeForTesting($user['email'], $twoFACode);
                }

                return 'require_2fa';
            }

            return false;
        });
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isSuperAdmin() {
        return isset($_SESSION['role']) && in_array($_SESSION['role'], ['super_admin', 'super-admin'], true);
    }

    public function isVendor() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'vendor';
    }

    public function isAdmin() {
        if (!isset($_SESSION['role'])) return false;
        $r = $_SESSION['role'];
        return in_array($r, ['user_admin', 'super_admin', 'admin', 'super-admin'], true);
    }

    public function canEdit() {
        if (!isset($_SESSION['role'])) return false;
        $r = $_SESSION['role'];
        return in_array($r, ['super_admin', 'user_admin', 'admin', 'super-admin'], true);
    }

    public function canDelete() {
        if (!isset($_SESSION['role'])) return false;
        $r = $_SESSION['role'];
        return in_array($r, ['super_admin', 'user_admin', 'super-admin', 'admin'], true);
    }

    public function canManageUsers() {
        return $this->isSuperAdmin() || (isset($_SESSION['role']) && $_SESSION['role'] === 'user_admin');
    }

    public function canManageVendors() {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    public function getUserRole() {
        return $_SESSION['role'] ?? 'guest';
    }

    /**
     * Generate a 6-digit 2FA code
     */
    public function generate2FACode() {
        return sprintf('%06d', random_int(100000, 999999));
    }

    /**
     * Verify 2FA code and complete login
     */
    public function verify2FA($code) {
        return $this->executeWithRetry(function() use ($code) {
            if (!isset($_SESSION['temp_user_id'])) {
                return false;
            }

            $userId = $_SESSION['temp_user_id'];

            // Get user's 2FA code and expiry
            $sql = "SELECT * FROM users WHERE id = ? AND two_fa_code = ? AND two_fa_expires_at > NOW() AND is_temp_login = 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, $code]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Clear 2FA code and complete login
                $updateSql = "UPDATE users SET two_fa_code = NULL, two_fa_expires_at = NULL, two_fa_verified = 1, is_temp_login = 0 WHERE id = ?";
                $updateStmt = $this->pdo->prepare($updateSql);
                $updateStmt->execute([$userId]);

                // Complete the login session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Clear temporary session data
                unset($_SESSION['temp_user_id']);
                unset($_SESSION['temp_user_email']);
                unset($_SESSION['temp_user_name']);
                unset($_SESSION['temp_user_role']);

                return true;
            }

            return false;
        });
    }

    /**
     * Check if user is in 2FA verification process
     */
    public function isAwaitingTwoFA() {
        return isset($_SESSION['temp_user_id']);
    }

    /**
     * Resend 2FA code
     */
    public function resend2FA() {
        return $this->executeWithRetry(function() {
            if (!isset($_SESSION['temp_user_id'])) {
                return false;
            }

            $userId = $_SESSION['temp_user_id'];
            $twoFACode = $this->generate2FACode();
            $expiresAt = date('Y-m-d H:i:s', time() + 600); // 10 minutes from now

            // Update user with new 2FA code
            $updateSql = "UPDATE users SET two_fa_code = ?, two_fa_expires_at = ? WHERE id = ?";
            $updateStmt = $this->pdo->prepare($updateSql);
            $updateStmt->execute([$twoFACode, $expiresAt, $userId]);

            // Send new 2FA code via email
            $emailSender = new EmailSender();
            $emailSent = $emailSender->send2FACode($_SESSION['temp_user_email'], $_SESSION['temp_user_name'], $twoFACode);

            // Fallback: Log the code for testing (remove in production)
            if (!$emailSent) {
                $emailSender->logCodeForTesting($_SESSION['temp_user_email'], $twoFACode);
            }

            return true;
        });
    }

    public function logout() {
        // Clear session array
        $_SESSION = [];

        // Expire the session cookie if used
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        // Destroy session
        session_destroy();

        // Redirect to public landing page after logout
        header("Location: landing.php");
        exit();
    }
}

// Initialize auth object after PDO is available
$auth = new Auth();
?>