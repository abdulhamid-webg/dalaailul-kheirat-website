<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL . '/admin/chapters/index.php');
}

if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
    flash('error', 'Session expired.');
    redirect(SITE_URL . '/admin/chapters/index.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'Invalid chapter.');
    redirect(SITE_URL . '/admin/chapters/index.php');
}

$stmt = db()->prepare('DELETE FROM chapters WHERE id = ?');
$stmt->execute([$id]);

flash('success', 'Chapter deleted.');
redirect(SITE_URL . '/admin/chapters/index.php');