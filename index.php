<?php
/**
 * Front controller for the public site.
 * Routes to /pages/*.php or /reader/index.php based on path.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

// Determine requested page from clean URL
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');

// Strip the project base ("Dalaailul Kheirat") if present
$base = trim(parse_url(SITE_URL, PHP_URL_PATH) ?? '', '/');
if ($base && strpos($path, $base) === 0) {
    $path = trim(substr($path, strlen($base)), '/');
}

$route = $path === '' ? 'home' : $path;

// =========================================================================
// AJAX BYPASS: Allow direct access to /pages/*.php for JS fetch requests
// =========================================================================
if (strpos($route, 'pages/') === 0 && substr($route, -4) === '.php') {
    $file = __DIR__ . '/' . $route;
    if (is_file($file)) {
        require $file;
        exit;
    }
}
// =========================================================================

// Whitelist of public routes → file inside /pages/
$public = [
    'home'             => 'home.php',
    'about'            => 'about.php',
    'dalailul-khairat' => 'dalailul-khairat.php',
    'introduction'     => 'introduction.php',
    'salawat'          => 'salawat.php',
    'daily-wird'       => 'daily-wird.php',
    'weekly-schedule'  => 'weekly-schedule.php',
    'duas'             => 'duas.php',
    'bookmarks'        => 'bookmarks.php',
    'reading-progress' => 'reading-progress.php',
    'contact'          => 'contact.php',
    'names-of-allah'   => 'names-of-allah.php',
    'names-of-prophet' => 'names-of-prophet.php',
];

// Reader routes (maps slugs to the reader directory)
$reader_routes = [
    'read'                => 'index.php',
    'read/monday'         => 'monday.php',
    'read/tuesday'        => 'tuesday.php',
    'read/wednesday'      => 'wednesday.php',
    'read/thursday'       => 'thursday.php',
    'read/friday'         => 'friday.php',
    'read/saturday'       => 'saturday.php',
    'read/sunday'         => 'sunday.php',
    'read/intention'      => 'intention.php',
    'read/opening'        => 'opening.php',
    'read/completion'     => 'completion.php',
];

// 1. Check Public Pages
if (isset($public[$route])) {
    $file = __DIR__ . '/pages/' . $public[$route];
    if (is_file($file)) {
        require $file;
        exit;
    }
}

// 2. Check Reader Routes
if (isset($reader_routes[$route])) {
    $file = __DIR__ . '/reader/' . $reader_routes[$route];
    if (is_file($file)) {
        require $file;
        exit;
    }
}

// 3. 404 Not Found
http_response_code(404);
$page_title = 'Not Found';
require __DIR__ . '/includes/header.php';
?>
<div class="container" style="padding: 4rem 0; text-align: center;">
    <div class="arabic-title">٤٠٤</div>
    <div class="subhead">Page not found</div>
    <p class="muted">The page you're looking for doesn't exist.</p>
    <p style="margin-top: 1.5rem;">
        <a href="<?= SITE_URL ?>/" class="btn btn-primary">Return Home</a>
    </p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>