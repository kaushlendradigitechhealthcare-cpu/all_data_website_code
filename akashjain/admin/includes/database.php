<?php
/**
 * database.php
 * Provides a single shared PDO connection via db().
 * Requires config.php to already be loaded (DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHARSET).
 */

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        // Never leak DB credentials/details to the browser.
        die('A database connection error occurred. Please try again later.');
    }

    return $pdo;
}
