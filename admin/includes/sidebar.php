<?php
$admin_current = $admin_current ?? basename($_SERVER['PHP_SELF'], '.php');
$on = function ($path) use ($admin_current) {
    return strpos($_SERVER['PHP_SELF'], $path) !== false ? 'active' : '';
};

// Unread message count for badge
$sidebarUnread = 0;
try {
    $sidebarUnread = (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
} catch (Throwable $e) { /* ignore if table missing */ }
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-inner">

        <div class="admin-nav-group">
            <div class="admin-nav-label">Overview</div>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="admin-nav-link <?= $on('/admin/dashboard.php') ?>">
                <span class="admin-nav-icon">▦</span> Dashboard
            </a>
            <a href="<?= SITE_URL ?>/admin/messages/index.php" class="admin-nav-link <?= $on('/admin/messages/') ?>">
                <span class="admin-nav-icon">✉</span> Messages
                <?php if ($sidebarUnread > 0): ?>
                    <span class="admin-nav-badge"><?= $sidebarUnread ?></span>
                <?php endif; ?>
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-label">Content</div>
            <a href="<?= SITE_URL ?>/admin/chapters/index.php" class="admin-nav-link <?= $on('/admin/chapters/') ?>">
                <span class="admin-nav-icon">▤</span> Chapters
            </a>
            <a href="<?= SITE_URL ?>/admin/passages/index.php" class="admin-nav-link <?= $on('/admin/passages/') ?>">
                <span class="admin-nav-icon">▥</span> Passages
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-label">People & Site</div>
            <a href="<?= SITE_URL ?>/admin/users/index.php" class="admin-nav-link <?= $on('/admin/users/') ?>">
                <span class="admin-nav-icon">◉</span> Users
            </a>
            <a href="<?= SITE_URL ?>/admin/settings/index.php" class="admin-nav-link <?= $on('/admin/settings/') ?>">
                <span class="admin-nav-icon">⚙</span> Settings
            </a>
        </div>

        <div class="admin-nav-group">
            <div class="admin-nav-label">Site</div>
            <a href="<?= SITE_URL ?>/" class="admin-nav-link" target="_blank" rel="noopener">
                <span class="admin-nav-icon">↗</span> View Site
            </a>
            <a href="<?= SITE_URL ?>/logout" class="admin-nav-link">
                <span class="admin-nav-icon">⎋</span> Log out
            </a>
        </div>

    </div>
</aside>

<style>
    .admin-nav-badge {
        margin-left: auto;
        background: #8a2c1a;
        color: #fff;
        font-size: .68rem;
        font-weight: 700;
        padding: .15rem .45rem;
        border-radius: 999px;
        line-height: 1.3;
        min-width: 18px;
        text-align: center;
    }
</style>

<script>
    (function () {
        var btn = document.getElementById('adminMenuToggle');
        var sb  = document.getElementById('adminSidebar');
        if (!btn || !sb) return;
        btn.addEventListener('click', function () {
            sb.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (window.innerWidth < 900 && sb.classList.contains('open')) {
                if (!sb.contains(e.target) && e.target !== btn && !btn.contains(e.target)) {
                    sb.classList.remove('open');
                }
            }
        });
    })();
</script>