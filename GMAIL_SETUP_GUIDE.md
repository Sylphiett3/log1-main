# Gmail SMTP Setup Guide for 2FA

## 🎯 What We've Done
✅ Downloaded and installed PHPMailer
✅ Created Gmail SMTP configuration
✅ Updated email system to use Gmail SMTP
✅ Set up fallback logging (currently working)

## 🔑 Gmail App Password Setup (Required)

To send emails through Gmail SMTP, you need an **App Password**:

### Step 1: Enable 2-Factor Authentication on Gmail
1. Go to [Google Account Settings](https://myaccount.google.com/)
2. Click **Security** in the left sidebar
3. Under **Signing in to Google**, click **2-Step Verification**
4. Follow the steps to enable 2FA (if not already enabled)

### Step 2: Generate App Password
1. Still in **Security** settings
2. Under **Signing in to Google**, click **App passwords**
3. Select **Mail** as the app
4. Select **Windows Computer** as the device
5. Click **Generate**
6. **Copy the 16-character password** (it looks like: `abcd efgh ijkl mnop`)

### Step 3: Update Configuration
Edit this file: `includes/gmail_smtp_config.php`

Find line 38:
```php
$this->gmail_password = 'YOUR_APP_SPECIFIC_PASSWORD_HERE'; // Replace this!
```

Replace with your app password:
```php
$this->gmail_password = 'abcd efgh ijkl mnop'; // Your actual app password
```

## 🚀 Testing the Setup

### Option 1: Use Current Code (Immediate)
Your latest 2FA code is: **974192**
You can use this right now to complete your login.

### Option 2: Test New Email System
1. Complete the App Password setup above
2. Try logging in again
3. Check both your Gmail AND the `2fa_codes.log` file

## 📧 Email Configuration Details

**From Email:** alexanderperalta082003@gmail.com
**SMTP Server:** smtp.gmail.com
**Port:** 587 (STARTTLS)
**Authentication:** Required (your Gmail + App Password)

## 🔍 Troubleshooting

### If emails still don't arrive:
1. **Check Gmail Spam/Junk folder**
2. **Verify App Password is correct** (no spaces)
3. **Check error logs** in XAMPP error logs
4. **Codes are still logged** to `2fa_codes.log` as backup

### Common Issues:
- **"Username/Password not accepted"** → App Password not set up correctly
- **"Connection refused"** → Port 587 might be blocked
- **"Authentication failed"** → 2FA not enabled on Gmail account

## 📱 Alternative: Use Different Email Provider

If Gmail doesn't work, you can also use:

### Outlook/Hotmail SMTP:
```php
$mail->Host = 'smtp-mail.outlook.com';
$mail->Port = 587;
// Use your Outlook email and password
```

### Yahoo SMTP:
```php
$mail->Host = 'smtp.mail.yahoo.com';
$mail->Port = 587;
// Use your Yahoo email and app password
```

## 🛠️ Current Fallback
Until Gmail SMTP is working, codes are logged to:
`C:\xampp\htdocs\log1-main\2fa_codes.log`

You can always use these codes to complete your login!

## 🔐 Security Notes
- ✅ App passwords are safer than your main Gmail password
- ✅ You can revoke app passwords anytime
- ✅ Each app password is unique and limited in scope
- ✅ Your main Gmail password remains secure

## 🎉 After Setup
Once you've added your App Password:
1. Try logging in to your system
2. You should receive the 2FA code in your Gmail
3. The beautiful HTML email template will be used
4. Backup logging will still work if anything fails

---

**Your current 2FA code for immediate use: 974192**

Need help? The codes are always logged to `2fa_codes.log` as a backup!