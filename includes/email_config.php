<?php
// Gmail SMTP Email Configuration
require_once __DIR__ . '/gmail_smtp_config.php';

class EmailSender extends GmailSMTPSender {
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Send 2FA verification code via email
     */
    public function send2FACode($to_email, $to_name, $verification_code) {
        return parent::send2FACode($to_email, $to_name, $verification_code);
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
                .button { display: inline-block; background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 10px 0; }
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
     * Simple fallback function that just logs the code (for testing)
     * Remove this in production
     */
    public function logCodeForTesting($email, $code) {
        $log_message = date('Y-m-d H:i:s') . " - 2FA Code for $email: $code\n";
        file_put_contents('2fa_codes.log', $log_message, FILE_APPEND | LOCK_EX);
        return true;
    }
}
?>