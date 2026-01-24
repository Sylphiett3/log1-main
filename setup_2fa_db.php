<?php
require_once 'includes/config.php';

try {
    // Create users table if it doesn't exist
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
    
    $pdo->exec($createUsersTable);
    echo "Users table created/updated successfully with 2FA support.\n";
    
    // Check if admin user exists, if not create one
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['admin@admin.com']);
    $adminExists = $stmt->fetchColumn();
    
    if ($adminExists == 0) {
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Administrator', 'admin@admin.com', $adminPassword, 'admin']);
        echo "Default admin user created (email: admin@admin.com, password: admin123)\n";
    }
    
    // Check if test user exists, if not create one
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['user@user.com']);
    $userExists = $stmt->fetchColumn();
    
    if ($userExists == 0) {
        $userPassword = password_hash('user123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Test User', 'user@user.com', $userPassword, 'user']);
        echo "Default test user created (email: user@user.com, password: user123)\n";
    }
    
    echo "Database setup completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>