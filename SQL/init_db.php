<?php

/**
 * Roundcube Database Initialization Script
 * 
 * This script initializes the Roundcube database for MySQL with proper UTF-8 support
 */

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'root';
$db_name = 'roundcubemail';

echo "Initializing Roundcube Database...\n";

try {
    // Create database connection
    $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '$db_name' created or already exists.\n";
    
    // Select database
    $pdo->exec("USE `$db_name`");
    
    // Check if tables already exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "Database tables already exist. Skipping creation.\n";
        exit(0);
    }
    
    // Execute the initial SQL script
    $sql_file = __DIR__ . '/mysql.initial.sql';
    if (!file_exists($sql_file)) {
        echo "Error: SQL file not found at $sql_file\n";
        exit(1);
    }
    
    $sql = file_get_contents($sql_file);
    if (!$sql) {
        echo "Error: Could not read SQL file\n";
        exit(1);
    }
    
    // Split SQL into individual statements
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                echo "Executed: " . substr($statement, 0, 50) . "...\n";
            } catch (PDOException $e) {
                echo "Warning: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "Database initialization completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
    exit(1);
}