<?php
/**
 * Bootstrap file — require this at the top of every entry point
 */

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

// ---- Secure session ----
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        // 'secure' => true, // enable behind HTTPS
    ]);
    session_start();
}

// ---- Error handling (dev) ----
ini_set('display_errors', 1);
error_reporting(E_ALL);