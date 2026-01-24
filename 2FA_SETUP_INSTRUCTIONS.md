# Two-Factor Authentication (2FA) Setup Guide

## Overview
This 2FA system sends verification codes to **alexanderperalta082003@gmail.com** every time a user (including admins) attempts to log in. The system is now integrated into your NEXT GEN MMS application.

## Files Created/Modified

### New Files:
1. **`setup_2fa_db.php`** - Database setup script
2. **`verify_2fa.php`** - 2FA verification page
3. **`includes/email_config.php`** - Email configuration
4. **`check_db.php`** - Database structure checker (for testing)
5. **`2FA_SETUP_INSTRUCTIONS.md`** - This file

### Modified Files:
1. **`includes/auth.php`** - Added 2FA methods
2. **`login.php`** - Updated login flow to redirect to 2FA

## Setup Steps

### 1. Database Setup
Run the database setup script to create the required tables and columns:
```bash
php setup_2fa_db.php
```

This will:
- Create/update the users table with 2FA support
- Add default admin user (email: admin@admin.com, password: admin123)
- Add default test user (email: user@user.com, password: user123)

### 2. Email Configuration
The system is configured to send emails from **alexanderperalta082003@gmail.com**.

**Important Notes:**
- The current implementation uses PHP's built-in `mail()` function
- For production use, you should set up SMTP configuration
- For testing, codes are logged to `2fa_codes.log` file if email fails

### 3. Test the System

#### Login Flow:
1. Go to `login.php`
2. Enter email and password
3. System generates 6-digit code and sends to alexanderperalta082003@gmail.com
4. User redirected to `verify_2fa.php`
5. Enter the 6-digit code received via email
6. Login completes successfully

#### Test Accounts:
- **Admin**: email: `admin@admin.com`, password: `admin123`
- **User**: email: `user@user.com`, password: `user123`

### 4. Email Setup (For Production)

For production use with Gmail SMTP, you'll need to:

1. Enable 2-factor authentication on your Gmail account
2. Generate an app-specific password
3. Install PHPMailer: `composer require phpmailer/phpmailer`
4. Update `includes/email_config.php` with SMTP configuration:

```php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'alexanderperalta082003@gmail.com';
$mail->Password = 'your-app-specific-password';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
```

## How It Works

### Database Schema
New columns added to `users` table:
- `two_fa_code` - Stores the 6-digit verification code
- `two_fa_expires_at` - Code expiration time (10 minutes)
- `two_fa_verified` - Whether code has been verified
- `is_temp_login` - Indicates user is in 2FA process

### Security Features
- Codes expire after 10 minutes
- Codes are only valid once
- User sessions are temporary until 2FA verification
- Resend functionality available
- Both user and admin accounts require 2FA

### Email Template
- Professional HTML email template
- Clear security warnings
- Branded with NEXT GEN MMS styling
- Mobile-responsive design

## Troubleshooting

### Email Not Sending
1. Check `2fa_codes.log` file for logged codes
2. Verify PHP mail configuration
3. Consider using SMTP instead of mail()

### Database Errors
1. Ensure MySQL is running
2. Check database connection in `includes/config.php`
3. Run `setup_2fa_db.php` to create/update tables

### Session Issues
1. Ensure PHP sessions are working
2. Check that `session_start()` is called in `config.php`

## Security Considerations

### Current Implementation:
✅ 6-digit random codes
✅ 10-minute expiration
✅ One-time use codes
✅ Temporary sessions during verification
✅ Input validation and sanitization

### Production Recommendations:
- Use SMTP email delivery
- Implement rate limiting for code requests
- Add account lockout after failed attempts
- Log security events
- Use HTTPS for all authentication pages

## File Structure
```
log1-main/
├── includes/
│   ├── auth.php (modified)
│   ├── config.php
│   └── email_config.php (new)
├── login.php (modified)
├── verify_2fa.php (new)
├── setup_2fa_db.php (new)
└── 2FA_SETUP_INSTRUCTIONS.md (new)
```

## Notes for alexanderperalta082003@gmail.com
- All 2FA codes for both users and admins will be sent to this email
- Make sure this email account is secure and monitored
- Consider setting up email forwarding if needed
- The email template includes your branding and security warnings

The system is now ready for testing! Run `setup_2fa_db.php` first to set up the database, then try logging in with the test accounts.