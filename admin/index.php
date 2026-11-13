<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth-check.php';
require_admin();
redirect(SITE_URL . '/admin/dashboard.php');