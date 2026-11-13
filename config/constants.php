<?php
/**
 * Site-wide constants
 * Dalāʾil al-Khayrāt
 */

define('SITE_NAME',        'Dalāʾil al-Khayrāt');
define('SITE_NAME_AR',     'دلائل الخيرات');
define('SITE_TAGLINE',     'Waymarks of Benefits · Guide to Goodness');
define('SITE_URL',         'http://localhost/Dalaailul%20Kheirat');

define('BASE_PATH',        dirname(__DIR__));
define('ASSETS_URL',       SITE_URL . '/assets');
define('UPLOAD_PATH',      BASE_PATH . '/assets/images');

define('SESSION_NAME',     'dalail_session');
define('SESSION_LIFETIME', 60 * 60 * 24 * 7);

define('CSRF_TOKEN_NAME',  '_csrf');
define('PASSWORD_MIN_LEN', 8);

define('READING_DAYS', [
    1 => 'Monday',
    2 => 'Tuesday',
    3 => 'Wednesday',
    4 => 'Thursday',
    5 => 'Friday',
    6 => 'Saturday',
    7 => 'Sunday',
]);

define('ROLE_USER',  'user');
define('ROLE_ADMIN', 'admin');

define('ITEMS_PER_PAGE', 20);

date_default_timezone_set('Africa/Nairobi');