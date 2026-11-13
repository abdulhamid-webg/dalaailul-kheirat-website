<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (!empty($_SESSION['user_id'])) {
    $stmt = db()->prepare('UPDATE users SET remember_token = NULL WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
}

setcookie('dalail_remember', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => 'Lax',
    ]);
}
session_destroy();

session_name(SESSION_NAME);
session_start();
flash('success', 'You have been logged out.');
redirect(SITE_URL . '/');