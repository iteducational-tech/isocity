<?php
/**
 * ISO CITY — Database Configuration & PDO Connection
 * Edit DB_USER / DB_PASS to match your WAMP/MySQL setup
 */

define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'isocity');
define('DB_USER',    'isocityuser');
define('DB_PASS',    'isocity@2026#');
define('DB_CHARSET', 'utf8mb4');

// Root path of the project (ico_city/)
define('BASE_PATH',    dirname(__DIR__, 2));
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('UPLOADS_URL',  '/uploads');

/**
 * Return a singleton PDO connection.
 */
function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('[ISO CITY DB] ' . $e->getMessage());
            http_response_code(503);
            die('<div style="font-family:sans-serif;max-width:500px;margin:80px auto;text-align:center;">
                <h2>Database Unavailable</h2>
                <p>Could not connect to MySQL. Please check <code>app/config/database.php</code> and ensure MySQL is running.</p>
                </div>');
        }
    }
    return $pdo;
}

/**
 * Like getDB(), but returns null instead of ending the request when MySQL is
 * unreachable - for pages that can still render without the database.
 */
function tryGetDB(): ?PDO
{
    static $pdo   = null;
    static $tried = false;
    if ($tried) {
        return $pdo;
    }
    $tried = true;
    try {
        $pdo = new PDO(
            sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET),
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 3,   // a page never waits long for an unreachable database
            ]
        );
    } catch (PDOException $e) {
        error_log('[ISO CITY DB] ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}
