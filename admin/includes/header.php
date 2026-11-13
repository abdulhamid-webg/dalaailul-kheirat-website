<?php
if (!defined('SITE_NAME')) {
    require_once dirname(dirname(__DIR__)) . '/config.php';
    require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
}
require_admin();

$page_title = $page_title ?? ('Admin · ' . SITE_NAME);
$admin_current = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">

<header class="admin-topbar">
    <div class="admin-topbar-inner">
        <button class="admin-menu-btn" id="adminMenuToggle" aria-label="Toggle menu">
            <span></span>
        </button>

        <a href="<?= SITE_URL ?>/admin/dashboard.php" class="admin-brand">
            <span class="ar" style="font-size:1.4rem;">دلائل</span>
            <span class="admin-brand-text">Admin</span>
        </a>

        <div class="admin-topbar-right">
            <a href="<?= SITE_URL ?>/" class="admin-topbar-link">← View Site</a>
            <span class="admin-user"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
            <a href="<?= SITE_URL ?>/logout" class="admin-topbar-link">Log out</a>
        </div>
    </div>
</header>

<div class="admin-layout">
    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-main-inner">