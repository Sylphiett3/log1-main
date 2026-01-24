<?php
require_once 'config.php';
require_once 'email_config.php';

class Auth {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function register($full_name, $email, $password, $role = 'user') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$full_name, $email, $hashed_password, $role]);
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Generate and send 2FA code instead of logging in immediately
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
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public function canEdit() {
        return $this->isAdmin();
    }

    public function canDelete() {
        return $this->isAdmin();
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

        // Redirect to login (relative to project root)
        header("Location: login.php");
        exit;
    }
}

// Initialize auth object after PDO is available
$auth = new Auth();
?>