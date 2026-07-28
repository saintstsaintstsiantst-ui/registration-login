<?php
declare(strict_types=1);

/**
 * Database credentials.
 * Change DB_USER / DB_PASS to match your local MySQL setup.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'auth_demo');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Returns a PDO connection using prepared statements by default.
 * Any user-supplied value passed to ->execute([...]) is sent to
 * MySQL separately from the SQL text, so it can never be
 * interpreted as part of the query (this is what prevents SQL
 * injection in register.php / login.php).
 */
function getDBConnection(): PDO
{
    try {
        return new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        header('Content-Type: application/json');
        die(json_encode(['success' => false, 'message' => 'Database connection failed. Please try again later.']));
    }
}

/**
 * Starts a session with hardened cookie settings.
 * Uncomment 'secure' once the site is served over HTTPS.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            // 'secure' => true,
        ]);
        session_start();
    }
}
