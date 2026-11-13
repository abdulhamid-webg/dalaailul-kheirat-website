═══START═══
<?php
/**
 * Database connection (PDO) — EXAMPLE TEMPLATE
 *
 * To set up locally:
 *   cp config/database.example.php config/database.php
 *   Then edit config/database.php with your real credentials.
 *
 * For InfinityFree, get credentials from:
 *   https://dash.infinityfree.com/ → your account → MySQL Databases
 *
 * NEVER commit the real config/database.php — it is gitignored.
 */

require_once __DIR__ . '/constants.php';

$DB_HOST = 'localhost';        // e.g. sqlXXX.infinityfree.com on InfinityFree
$DB_NAME = 'dalailul_khairat'; // e.g. if0_XXXXXXX_dalailul on InfinityFree
$DB_USER = 'root';             // e.g. if0_XXXXXXX on InfinityFree
$DB_PASS = '';                 // CHANGE ME — never leave blank in production
$DB_CHAR = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHAR}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, log this instead of echoing
    error_log('DB connection failed: ' . $e->getMessage());
    die('Database connection failed. Please check config/database.php');
}

/**
 * Convenience getter
 */
function db(): PDO {
    global $pdo;
    return $pdo;
}
═══END═══
