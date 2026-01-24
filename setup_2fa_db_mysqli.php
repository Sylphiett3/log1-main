<?php
// Alternative setup using MySQLi (more compatible with XAMPP default settings)

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'log1_db';

try {
    // Create connection
    $mysqli = new mysqli($host, $username, $password);
    
    // Check connection
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
    
    echo "Connected successfully to MySQL server.\n";
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($mysqli->query($sql) === TRUE) {
        echo "Database '$database' created or already exists.\n";
    } else {
        die("Error creating database: " . $mysqli->error);
    }
    
    // Select the database
    $mysqli->select_db($database);
    echo "Database '$database' selected.\n";
    
    // Create users table with 2FA support
    $createUsersTable = "
    CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `full_name` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL UNIQUE,
        `password` varchar(255) NOT NULL,
        `role` enum('user','admin') DEFAULT 'user',
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        `two_fa_code` varchar(6) DEFAULT NULL,
        `two_fa_expires_at` datetime DEFAULT NULL,
        `two_fa_verified` tinyint(1) DEFAULT 0,
        `is_temp_login` tinyint(1) DEFAULT 0,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($mysqli->query($createUsersTable) === TRUE) {
        echo "Users table created/updated successfully with 2FA support.\n";
    } else {
        // Check if table exists but is missing columns
        $result = $mysqli->query("SHOW TABLES LIKE 'users'");
        if ($result->num_rows > 0) {
            echo "Users table exists, checking for 2FA columns...\n";
            
            // Add missing columns if table exists
            $columns_to_add = [
                "ADD COLUMN `two_fa_code` varchar(6) DEFAULT NULL",
                "ADD COLUMN `two_fa_expires_at` datetime DEFAULT NULL", 
                "ADD COLUMN `two_fa_verified` tinyint(1) DEFAULT 0",
                "ADD COLUMN `is_temp_login` tinyint(1) DEFAULT 0"
            ];
            
            foreach ($columns_to_add as $column_sql) {
                $alter_sql = "ALTER TABLE `users` $column_sql";
                $mysqli->query($alter_sql); // Ignore errors for existing columns
            }
            echo "2FA columns added to existing users table.\n";
        } else {
            die("Error creating users table: " . $mysqli->error);
        }
    }
    
    // Check if admin user exists, if not create one
    $adminCheck = $mysqli->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $adminEmail = 'admin@admin.com';
    $adminCheck->bind_param("s", $adminEmail);
    $adminCheck->execute();
    $adminCheck->bind_result($adminExists);
    $adminCheck->fetch();
    $adminCheck->close();
    
    if ($adminExists == 0) {
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $adminInsert = $mysqli->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $adminName = 'Administrator';
        $adminRole = 'admin';
        $adminInsert->bind_param("ssss", $adminName, $adminEmail, $adminPassword, $adminRole);
        
        if ($adminInsert->execute()) {
            echo "Default admin user created (email: admin@admin.com, password: admin123)\n";
        } else {
            echo "Error creating admin user: " . $mysqli->error . "\n";
        }
        $adminInsert->close();
    } else {
        echo "Admin user already exists.\n";
    }
    
    // Check if test user exists, if not create one
    $userCheck = $mysqli->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $userEmail = 'user@user.com';
    $userCheck->bind_param("s", $userEmail);
    $userCheck->execute();
    $userCheck->bind_result($userExists);
    $userCheck->fetch();
    $userCheck->close();
    
    if ($userExists == 0) {
        $userPassword = password_hash('user123', PASSWORD_DEFAULT);
        $userInsert = $mysqli->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $userName = 'Test User';
        $userRole = 'user';
        $userInsert->bind_param("ssss", $userName, $userEmail, $userPassword, $userRole);
        
        if ($userInsert->execute()) {
            echo "Default test user created (email: user@user.com, password: user123)\n";
        } else {
            echo "Error creating test user: " . $mysqli->error . "\n";
        }
        $userInsert->close();
    } else {
        echo "Test user already exists.\n";
    }
    
    // Show final table structure
    echo "\nFinal users table structure:\n";
    $result = $mysqli->query("DESCRIBE users");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    }
    
    // Show user count
    $result = $mysqli->query("SELECT COUNT(*) as count FROM users");
    if ($result) {
        $count = $result->fetch_assoc();
        echo "\nTotal users in database: " . $count['count'] . "\n";
    }
    
    echo "\n✅ Database setup completed successfully!\n";
    echo "You can now test the 2FA system with the login page.\n";
    
    $mysqli->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>