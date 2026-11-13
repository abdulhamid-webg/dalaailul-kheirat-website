<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (is_logged_in()) redirect(SITE_URL . '/');

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$errors = [];
$valid = false;
$user = null;

if ($token !== '') {
    $stmt = db()->prepare('SELECT id, name, email FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
    $stmt->execute([hash('sha256', $token)]);
    $user = $stmt->fetch();
    $valid = (bool)$user;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    } else {
        $pass  = $_POST['password'] ?? '';
        $pass2 = $_POST['password_confirm'] ?? '';

        if (strlen($pass) < PASSWORD_MIN_LEN) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LEN . ' characters.';
        }
        if ($pass !== $pass2) {
            $errors[] = 'Passwords do not match.';
        }

        if (!$errors) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = db()->prepare('UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
            $stmt->execute([$hash, $user['id']]);

            flash('success', 'Password updated. You can now log in.');
            redirect(SITE_URL . '/login');
        }
    }
}

$page_title = 'Reset Password';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="home-wrap" style="max-width: 480px;">
    <div class="hero-card" style="padding: 2rem 1.75rem; text-align: left;">
        <div class="arabic-title" style="font-size: 2rem; margin-bottom: .25rem;">تعيين كلمة مرور جديدة</div>
        <p class="subhead" style="margin-bottom: 1.5rem;">Choose a new password</p>

        <?php if (!$valid): ?>
            <div class="alert alert-error">
                This reset link is invalid or has expired. Please request a new one.
            </div>
            <p style="text-align: center; margin-top: 1rem;">
                <a href="<?= SITE_URL ?>/authentication/forgot-password.php" class="btn btn-primary">Request New Link</a>
            </p>
        <?php else: ?>
            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                <div class="field">
                    <label>Account</label>
                    <input type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                </div>

                <div class="field">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required minlength="<?= PASSWORD_MIN_LEN ?>" autocomplete="new-password" autofocus>
                </div>

                <div class="field">
                    <label for="password_confirm">Confirm New Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required minlength="<?= PASSWORD_MIN_LEN ?>" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Set New Password</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>