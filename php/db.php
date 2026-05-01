<?php
// MySQL server configuration
$host     = '127.0.0.1';
$dbname   = 'workspace_db';
$username = 'root';
$password = '';

// Create a new mysqli instance to connect to the database
try {
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        error_log("Connection failed: " . $conn->connect_error);
        die("Connection failed: " . $conn->connect_error);
    }
    // Set UTF-8 encoding
    $conn->set_charset('utf8mb4');
    // Create users table if it doesn't exist
    $createTableQuery = "
        CREATE TABLE IF NOT EXISTS users (
            id INT(11) NOT NULL AUTO_INCREMENT,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    if (!$conn->query($createTableQuery)) {
        error_log("Failed to create users table: " . $conn->error);
        die("Database setup failed: " . $conn->error);
    }
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed: " . $e->getMessage());
}

// $conn is ready for queries
?>