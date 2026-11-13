<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';
require_admin();

$page_title = 'Admin · Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        flash('error', 'Session expired.');
        redirect(SITE_URL . '/admin/settings/index.php');
    }

    if (($_POST['action'] ?? '') === 'save_settings') {
        $keys = ['site_name', 'site_tagline', 'contact_email', 'allow_registration'];
        $stmt = db()->prepare('INSERT INTO settings (key_name, value_text) VALUES (?, ?) ON DUPLICATE KEY UPDATE value_text = VALUES(value_text)');
        foreach ($keys as $k) {
            $v = trim($_POST[$k] ?? '');
            if ($k === 'allow_registration') $v = !empty($_POST[$k]) ? '1' : '0';
            $stmt->execute([$k, $v]);
        }
        flash('success', 'Settings saved.');
    }
    redirect(SITE_URL . '/admin/settings/index.php');
}

$settings = [];
foreach (db()->query('SELECT key_name, value_text FROM settings') as $row) {
    $settings[$row['key_name']] = $row['value_text'];
}

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Settings</h1>
        <p class="admin-page-sub">Site configuration</p>
    </div>
</div>

<?= render_flash('success', 'success') ?>
<?= render_flash('error', 'error') ?>

<section class="admin-panel" style="max-width: 720px;">
    <div class="admin-panel-head">
        <h2 class="admin-panel-title">Site Settings</h2>
    </div>

    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_settings">

        <div class="field">
            <label for="site_name">Site Name</label>
            <input type="text" id="site_name" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? SITE_NAME) ?>" required>
        </div>

        <div class="field">
            <label for="site_tagline">Tagline</label>
            <input type="text" id="site_tagline" name="site_tagline" value="<?= htmlspecialchars($settings['site_tagline'] ?? SITE_TAGLINE) ?>">
        </div>

        <div class="field">
            <label for="contact_email">Contact Email</label>
            <input type="email" id="contact_email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>">
        </div>

        <div class="field">
            <label style="display:flex; align-items:center; gap:.5rem; min-height:44px; text-transform:none; letter-spacing:0; font-size:.95rem; color: var(--c-text-soft);">
                <input type="checkbox" name="allow_registration" value="1" <?= !empty($settings['allow_registration']) && $settings['allow_registration'] === '1' ? 'checked' : '' ?> style="width:auto; min-height:auto;">
                Allow new user registration
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</section>

<section class="admin-panel" style="max-width: 720px; margin-top: 1rem;">
    <div class="admin-panel-head">
        <h2 class="admin-panel-title">Site Information</h2>
    </div>
    <table class="admin-table">
        <tbody>
            <tr><td class="admin-muted">PHP Version</td><td><?= htmlspecialchars(PHP_VERSION) ?></td></tr>
            <tr><td class="admin-muted">MySQL Version</td><td><?= htmlspecialchars(db()->query('SELECT VERSION()')->fetchColumn()) ?></td></tr>
            <tr><td class="admin-muted">Site URL</td><td><?= htmlspecialchars(SITE_URL) ?></td></tr>
            <tr><td class="admin-muted">Timezone</td><td><?= htmlspecialchars(date_default_timezone_get()) ?></td></tr>
            <tr><td class="admin-muted">Current Time</td><td><?= htmlspecialchars(date('l, F j, Y · H:i T')) ?></td></tr>
        </tbody>
    </table>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>