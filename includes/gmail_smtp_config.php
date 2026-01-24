<?php
/**
 * Gmail SMTP Configuration for 2FA Email Delivery
 * This replaces the basic mail() function with proper Gmail SMTP
 */

// First, download PHPMailer
// You can download it from: https://github.com/PHPMailer/PHPMailer/releases
// Or install via Composer: composer require phpmailer/phpmailer

// Check if PHPMailer is available
$phpmailer_path = __DIR__ . '/../vendor/autoload.php';
$phpmailer_manual_path = __DIR__ . '/../PHPMailer/src/PHPMailer.php';

if (file_exists($phpmailer_path)) {
    require_once $phpmailer_path;
} elseif (file_exists($phpmailer_manual_path)) {
    require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
    require_once __DIR__ . '/../PHPMailer/src/Exception.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class GmailSMTPSender {
    protected $from_email;
    protected $from_name;
    protected $gmail_password; // App-specific password
    
    public function __construct() {
        $this->from_email = 'alexanderperalta082003@gmail.com';
        $this->from_name = 'NEXT GEN MMS - Security';
        
        // You'll need to set up an app-specific password for Gmail
        // Instructions are in the setup guide below
        $this->gmail_password = 'mejseujtypprlpqy';
    }
    
    /**
     * Send 2FA verification code via Gmail SMTP
     */
    public function send2FACode($to_email, $to_name, $verification_code) {
        // Check if PHPMailer is available
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            // Fall back to logging if PHPMailer not available
            return $this->logCodeForTesting($to_email, $verification_code);
        }
        
        try {
            $mail = new PHPMailer(true);

            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->from_email;
            $mail->Password   = $this->gmail_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom($this->from_email, $this->from_name);
            $mail->addAddress($to_email, $to_name);
            $mail->addReplyTo($this->from_email, $this->from_name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Your 2FA Verification Code - NEXT GEN MMS';
            $mail->Body    = $this->get2FAEmailTemplate($to_name, $verification_code);
            $mail->AltBody = "Your NEXT GEN MMS verification code is: $verification_code\n\nThis code expires in 10 minutes.\n\nIf you didn't request this code, please ignore this email.";

            $mail->send();
            
            // Log successful send
            error_log("2FA Email sent successfully to: $to_email, Code: $verification_code");
            
            return true;
            
        } catch (Exception $e) {
            // Log error and fall back to file logging
            error_log("Gmail SMTP Error: {$mail->ErrorInfo}");
            return $this->logCodeForTesting($to_email, $verification_code);
        }
    }
    
    /**
     * Get HTML email template for 2FA code
     */
    private function get2FAEmailTemplate($name, $code) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>2FA Verification Code</title>
            <style>
                body { font-family: 'Poppins', Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background-color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #dc2626, #2563eb); color: white; padding: 30px 20px; text-align: center; }
                .logo { width: 60px; height: 60px; margin: 0 auto 20px; background-color: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; }
                .content { padding: 30px 20px; }
                .code-container { background-color: #f8f9fa; border: 2px dashed #dc2626; border-radius: 10px; padding: 20px; margin: 20px 0; text-align: center; }
                .verification-code { font-size: 32px; font-weight: bold; color: #dc2626; letter-spacing: 5px; margin: 10px 0; }
                .footer { background-color: #f8f9fa; padding: 20px; text-align: center; color: #6b7280; font-size: 14px; }
                .warning { background-color: #fef2f2; border-left: 4px solid #dc2626; padding: 15px; margin: 20px 0; color: #991b1b; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <div class='logo'>🛡️</div>
                    <h1>Security Verification</h1>
                    <p>NEXT GEN MMS Two-Factor Authentication</p>
                </div>
                
                <div class='content'>
                    <h2>Hello " . htmlspecialchars($name) . ",</h2>
                    <p>Someone is attempting to sign in to your NEXT GEN MMS account. To complete the login process, please enter the verification code below:</p>
                    
                    <div class='code-container'>
                        <p style='margin: 0; font-size: 16px; color: #374151;'>Your verification code is:</p>
                        <div class='verification-code'>" . $code . "</div>
                        <p style='margin: 0; font-size: 14px; color: #6b7280;'>This code expires in 10 minutes</p>
                    </div>
                    
                    <div class='warning'>
                        <strong>⚠️ Security Notice:</strong><br>
                        If you did not request this code, please ignore this email and consider changing your password immediately.
                    </div>
                    
                    <p>For your security:</p>
                    <ul>
                        <li>Never share this code with anyone</li>
                        <li>This code is only valid for 10 minutes</li>
                        <li>Only use this code on the official NEXT GEN MMS login page</li>
                    </ul>
                </div>
                
                <div class='footer'>
                    <p>This email was sent from NEXT GEN MMS Security System</p>
                    <p>If you have any questions, please contact your system administrator</p>
                    <p style='font-size: 12px; margin-top: 20px;'>
                        This is an automated message. Please do not reply to this email.
                    </p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Fallback function that logs the code (for testing or when SMTP fails)
     */
    public function logCodeForTesting($email, $code) {
        $log_message = date('Y-m-d H:i:s') . " - 2FA Code for $email: $code\n";
        file_put_contents(__DIR__ . '/../2fa_codes.log', $log_message, FILE_APPEND | LOCK_EX);
        return true;
    }
}
?>