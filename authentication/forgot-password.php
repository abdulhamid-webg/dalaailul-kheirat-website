<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (is_logged_in()) redirect(SITE_URL . '/');

$sent = false;
$reset_link = null;
$errors = [];
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    } else {
        $old_email = trim($_POST['email'] ?? '');
        if (!filter_var($old_email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } else {
            $stmt = db()->prepare('SELECT id, name FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$old_email]);
            $user = $stmt->fetch();

            $sent = true;

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $stmt = db()->prepare('UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?');
                $stmt->execute([hash('sha256', $token), $user['id']]);
                $reset_link = SITE_URL . '/authentication/reset-password.php?token=' . $token;
            }
        }
    }
}

$page_title = 'Forgot Password';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="home-wrap" style="max-width: 480px;">
    <div class="hero-card" style="padding: 2rem 1.75rem; text-align: left;">
        <div class="arabic-title" style="font-size: 2rem; margin-bottom: .25rem;">استعادة كلمة المرور</div>
        <p class="subhead" style="margin-bottom: 1.5rem;">Reset your password</p>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($sent): ?>
            <div class="alert alert-success">
                If an account exists for <strong><?= htmlspecialchars($old_email) ?></strong>, a reset link has been generated.
            </div>

            <?php if ($reset_link): ?>
                <div class="alert alert-info" style="word-break: break-all;">
                    <div style="font-weight: 600; margin-bottom: .35rem;">Developer mode — reset link:</div>
                    <a href="<?= htmlspecialchars($reset_link) ?>" style="color: var(--c-text-soft);"><?= htmlspecialchars($reset_link) ?></a>
                    <div style="font-size: .82rem; margin-top: .5rem; color: var(--c-text-faint);">In production, this would be emailed instead.</div>
                </div>
            <?php endif; ?>

            <p style="text-align: center; margin-top: 1.25rem; font-size: .92rem; color: var(--c-text-mute);">
                <a href="<?= SITE_URL ?>/login" style="color: var(--c-text-soft); font-weight: 500;">Back to login</a>
            </p>
        <?php else: ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($old_email) ?>" required autocomplete="email" autofocus>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Send Reset Link</button>
            </form>
            <p style="text-align: center; margin-top: 1.25rem; font-size: .92rem; color: var(--c-text-mute);">
                <a href="<?= SITE_URL ?>/login" style="color: var(--c-text-soft); font-weight: 500;">Back to login</a>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>