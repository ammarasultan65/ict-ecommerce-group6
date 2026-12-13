<?php
/**
 * Database Connection File
 * Connects to the MySQL database 'group12_Perfumestore' using PDO.
 * Includes simple beginner-friendly comments and error handling.
 */

// Database configuration settings for XAMPP (default localhost setup)
$db_host = 'localhost';
$db_name = 'group12_Perfumestore';
$db_user = 'root';
$db_pass = ''; // Default XAMPP MySQL password is empty
$db_charset = 'utf8mb4';

// Build the Data Source Name (DSN) string for PDO
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";

// PDO options for secure and clean database handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on DB errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return rows as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

try {
    // Create the PDO database connection object
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // Show a clean error message if the connection fails
    die('Database connection failed. Please ensure MySQL is running in XAMPP and the database "group12_Perfumestore" has been imported. Details: ' . htmlspecialchars($e->getMessage()));
}
