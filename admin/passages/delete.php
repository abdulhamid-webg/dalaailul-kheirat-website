<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL . '/admin/passages/index.php');
}
if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
    flash('error', 'Session expired.');
    redirect(SITE_URL . '/admin/passages/index.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'Invalid passage.');
    redirect(SITE_URL . '/admin/passages/index.php');
}

$stmt = db()->prepare('DELETE FROM passages WHERE id = ?');
$stmt->execute([$id]);

flash('success', 'Passage deleted.');
redirect(SITE_URL . '/admin/passages/index.php');