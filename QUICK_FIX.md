# Quick Fix for 2FA Setup

## Problem
The system is trying to use 2FA columns that don't exist in the database yet.

## Solution Steps

### Step 1: Enable PHP Extensions
1. Open `C:\xampp\php\php.ini`
2. Find and uncomment these lines (remove the `;` at the beginning):
   ```
   ;extension=pdo_mysql
   ;extension=mysqli
   ```
   Should become:
   ```
   extension=pdo_mysql
   extension=mysqli
   ```
3. Restart XAMPP Apache and MySQL services

### Step 2: Set up the Database
**Option A: Using phpMyAdmin (Recommended)**
1. Open http://localhost/phpmyadmin
2. Click "SQL" tab
3. Copy and paste the contents of `setup_2fa.sql` file
4. Click "Go" to execute

**Option B: If phpMyAdmin doesn't work**
1. Use the temporary auth file by renaming files:
   ```
   ren includes\auth.php includes\auth_original.php
   ren includes\auth_temp.php includes\auth.php
   ```
2. Test the login first without 2FA
3. Then run the SQL setup when ready

### Step 3: Test the System
1. Go to http://localhost/log1-main/login.php
2. Try logging in with:
   - **Admin**: email: `admin@admin.com`, password: `admin123`
   - **User**: email: `user@user.com`, password: `user123`

## What Each File Does

- **`setup_2fa.sql`** - SQL commands to create the database structure
- **`auth_temp.php`** - Temporary auth file that works with or without 2FA columns
- **`verify_2fa.php`** - The 2FA verification page
- **`includes/email_config.php`** - Email sender for 2FA codes

## After Database Setup
Once the database is properly set up with the 2FA columns:
1. Restore the original auth file if you used the temp version:
   ```
   ren includes\auth.php includes\auth_temp_backup.php
   ren includes\auth_original.php includes\auth.php
   ```
2. The 2FA system will work automatically

## For Testing Emails
Since email might not work immediately, check the `2fa_codes.log` file in your project directory for the verification codes when testing.

## Quick Database Commands (if using MySQL command line)
```sql
CREATE DATABASE IF NOT EXISTS log1_db;
USE log1_db;

-- Create users table with 2FA
CREATE TABLE IF NOT EXISTS users (
    id int(11) NOT NULL AUTO_INCREMENT,
    full_name varchar(255) NOT NULL,
    email varchar(255) NOT NULL UNIQUE,
    password varchar(255) NOT NULL,
    role enum('user','admin') DEFAULT 'user',
    created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    two_fa_code varchar(6) DEFAULT NULL,
    two_fa_expires_at datetime DEFAULT NULL,
    two_fa_verified tinyint(1) DEFAULT 0,
    is_temp_login tinyint(1) DEFAULT 0,
    PRIMARY KEY (id)
);

-- Add test users
INSERT IGNORE INTO users (full_name, email, password, role) 
VALUES ('Administrator', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT IGNORE INTO users (full_name, email, password, role) 
VALUES ('Test User', 'user@user.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
```