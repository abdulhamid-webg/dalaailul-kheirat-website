<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (is_logged_in()) redirect(SITE_URL . '/');

$errors = [];
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    } else {
        $old_email = trim($_POST['email'] ?? '');
        $pass      = $_POST['password'] ?? '';
        $remember  = !empty($_POST['remember']);

        if (!filter_var($old_email, FILTER_VALIDATE_EMAIL) || $pass === '') {
            $errors[] = 'Please enter your email and password.';
        } else {
            $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$old_email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($pass, $user['password_hash'])) {
                $errors[] = 'Invalid email or password.';
                usleep(300000);
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id']    = (int)$user['id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role']  = $user['role'];

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $stmt = db()->prepare('UPDATE users SET remember_token = ? WHERE id = ?');
                    $stmt->execute([hash('sha256', $token), $user['id']]);
                    setcookie('dalail_remember', $token, [
                        'expires'  => time() + SESSION_LIFETIME,
                        'path'     => '/',
                        'httponly' => true,
                        'samesite' => 'Lax',
                    ]);
                }

                $next = $_SESSION['_redirect_after_login'] ?? (SITE_URL . '/');
                unset($_SESSION['_redirect_after_login']);
                flash('success', 'Welcome back, ' . $user['name'] . '!');
                redirect($next);
            }
        }
    }
}

$page_title = 'Login';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="home-wrap" style="max-width: 480px;">
    <div class="hero-card" style="padding: 2rem 1.75rem; text-align: left;">
        <div class="arabic-title" style="font-size: 2rem; margin-bottom: .25rem;">تسجيل الدخول</div>
        <p class="subhead" style="margin-bottom: 1.5rem;">Sign in to your account</p>

        <?= render_flash('success', 'success') ?>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?>
                    <div><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <?= csrf_field() ?>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($old_email) ?>" required autocomplete="email" autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: .5rem;">
                <label style="display: flex; align-items: center; gap: .4rem; font-size: .92rem; color: var(--c-text-mute); cursor: pointer;">
                    <input type="checkbox" name="remember" value="1" style="width: auto; min-height: auto;">
                    Remember me
                </label>
                <a href="<?= SITE_URL ?>/authentication/forgot-password.php" style="font-size: .92rem; color: var(--c-text-soft); text-decoration: none;">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Log In</button>
        </form>

        <p style="text-align: center; margin-top: 1.25rem; font-size: .92rem; color: var(--c-text-mute);">
            Don't have an account?
            <a href="<?= SITE_URL ?>/register" style="color: var(--c-text-soft); font-weight: 500;">Register</a>
        </p>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>