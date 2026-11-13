<?php
/**
 * Shared helper functions.
 */

if (!defined('SITE_NAME')) { require_once dirname(__DIR__) . '/config.php'; }

/** Escape for HTML output */
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Redirect and exit */
function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

/** Get current authenticated user (array or null) */
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    return [
        'id'    => (int)$_SESSION['user_id'],
        'name'  => $_SESSION['user_name']  ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'role'  => $_SESSION['user_role']  ?? 'user',
    ];
}

function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function is_admin(): bool { return (current_user()['role'] ?? '') === ROLE_ADMIN; }

/** CSRF token generation */
function csrf_token(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/** CSRF verify */
function csrf_verify(?string $token): bool {
    return !empty($token) && !empty($_SESSION[CSRF_TOKEN_NAME])
        && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/** Convenience: hidden CSRF input */
function csrf_field(): string {
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e(csrf_token()) . '">';
}

/** Flash messages */
function flash(string $key, ?string $msg = null): ?string {
    if ($msg !== null) {
        $_SESSION['_flash'][$key] = $msg;
        return null;
    }
    $v = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $v;
}

/** Render a flash alert if present */
function render_flash(string $key, string $type = 'info'): string {
    $msg = flash($key);
    if (!$msg) return '';
    return '<div class="alert alert-' . e($type) . '">' . e($msg) . '</div>';
}

/** Today's Islamic week day number: Monday=1 ... Sunday=7 */
function today_reading_day(): int {
    $d = (int)date('N'); // Mon=1 .. Sun=7 — already matches our scheme
    return $d;
}

/** Human name for a day number */
function day_name(int $n): string {
    return READING_DAYS[$n] ?? '';
}

/** Safe markdown-lite (bold, italic, links) — optional use */
function safe_html(string $s): string {
    // If you later allow HTML, use a proper sanitizer (HTMLPurifier).
    return e($s);
}

/** Require the user to be logged in or redirect */
function require_login(string $redirect_to = '/login'): void {
    if (!is_logged_in()) {
        $_SESSION['_redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '/';
        redirect(SITE_URL . $redirect_to);
    }
}

/** Require admin role */
function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        echo '<p style="font-family:system-ui;padding:2rem;text-align:center">403 — Access denied.</p>';
        exit;
    }
}