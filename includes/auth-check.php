<?php
/**
 * Include at the top of any page that requires login.
 * Usage:
 *   require_once __DIR__ . '/../includes/auth-check.php';
 * (optionally followed by:  require_admin(); )
 */

if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
}
require_once __DIR__ . '/functions.php';

if (!is_logged_in()) {
    $_SESSION['_redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '/';
    flash('error', 'Please log in to continue.');
    redirect(SITE_URL . '/login');
}