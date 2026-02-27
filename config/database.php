<?php
// config/database.php
// Database connection configuration
// NOTE: In production, use environment variables or a .env file
// Never commit real credentials to GitHub

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Change to your DB username
define('DB_PASS', '');             // Change to your DB password
define('DB_NAME', 'musanze_market');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get a MySQLi database connection (singleton pattern)
 */
function getDB(): mysqli {
    static $connection = null;

    if ($connection === null) {
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($connection->connect_error) {
            // In production: log this error, don't expose it
            error_log('DB Connection failed: ' . $connection->connect_error);
            die(json_encode(['error' => 'Database connection failed. Please try again later.']));
        }

        $connection->set_charset(DB_CHARSET);
    }

    return $connection;
}
