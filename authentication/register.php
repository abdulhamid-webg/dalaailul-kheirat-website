<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (is_logged_in()) redirect(SITE_URL . '/');

$errors = [];
$old = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    } else {
        $old['name']  = trim($_POST['name']  ?? '');
        $old['email'] = trim($_POST['email'] ?? '');
        $pass         = $_POST['password']         ?? '';
        $pass2        = $_POST['password_confirm'] ?? '';

        if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
            $errors[] = 'Please enter your name (at least 2 characters).';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($pass) < PASSWORD_MIN_LEN) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LEN . ' characters.';
        }
        if ($pass !== $pass2) {
            $errors[] = 'Passwords do not match.';
        }

        if (!$errors) {
            $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$old['email']]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with this email already exists.';
            }
        }

        if (!$errors) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, role, is_verified) VALUES (?, ?, ?, ?, 1)');
            $stmt->execute([$old['name'], $old['email'], $hash, ROLE_USER]);
            $uid = (int)db()->lastInsertId();

            $_SESSION['user_id']    = $uid;
            $_SESSION['user_name']  = $old['name'];
            $_SESSION['user_email'] = $old['email'];
            $_SESSION['user_role']  = ROLE_USER;

            flash('success', 'Welcome, ' . $old['name'] . '! Your account is ready.');
            redirect(SITE_URL . '/');
        }
    }
}

$page_title = 'Create Account';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .auth-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        align-items: start;
    }
    @media (min-width: 900px) {
        .auth-grid { grid-template-columns: 1fr 1.15fr; }
    }

    .auth-intro {
        background: linear-gradient(135deg, #f3efe7 0%, #e9e2d6 100%);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: clamp(1.5rem, 3vw, 2rem);
        position: sticky;
        top: 90px;
    }
    .auth-intro-ar {
        font-family: var(--font-ar);
        font-size: clamp(1.8rem, 5vw, 2.4rem);
        color: var(--c-text-soft);
        text-align: center;
        margin-bottom: .5rem;
        direction: rtl;
        line-height: 1.3;
    }
    .auth-intro-sub {
        text-align: center;
        color: var(--c-text-mute);
        font-size: .95rem;
        margin: 0 0 1.5rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px dashed var(--c-border);
    }
    .auth-perks {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: .85rem;
    }
    .auth-perks li {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
        font-size: .92rem;
        color: var(--c-text-soft);
        line-height: 1.55;
    }
    .auth-perks li::before {
        content: '✓';
        color: #2f5233;
        font-weight: 700;
        flex-shrink: 0;
        background: #eaf3ec;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: .72rem;
        border: 1px solid #b9d3bd;
        margin-top: 1px;
    }

    .auth-form-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: clamp(1.5rem, 3vw, 2rem);
        box-shadow: var(--shadow-sm);
    }
    .auth-form-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0 0 .35rem;
    }
    .auth-form-sub {
        font-size: .9rem;
        color: var(--c-text-mute);
        margin: 0 0 1.5rem;
    }

    .auth-form .field input {
        transition: border-color .15s, box-shadow .15s;
    }
    .auth-form .field input.error {
        border-color: #e6b9ae;
        background: #fbeae7;
    }
    .auth-form .field input.good {
        border-color: #b9d3bd;
    }

    /* Password strength meter */
    .pw-meter {
        margin-top: .35rem;
        display: flex;
        gap: 4px;
    }
    .pw-meter-seg {
        flex: 1;
        height: 4px;
        background: var(--c-border);
        border-radius: 2px;
        transition: background .2s;
    }
    .pw-meter.weak .pw-meter-seg:nth-child(1) { background: #d97a6a; }
    .pw-meter.fair .pw-meter-seg:nth-child(1),
    .pw-meter.fair .pw-meter-seg:nth-child(2) { background: #e0b562; }
    .pw-meter.good .pw-meter-seg:nth-child(1),
    .pw-meter.good .pw-meter-seg:nth-child(2),
    .pw-meter.good .pw-meter-seg:nth-child(3) { background: #7ba585; }
    .pw-meter.strong .pw-meter-seg { background: #4b8862; }
    .pw-hint {
        font-size: .75rem;
        color: var(--c-text-faint);
        margin-top: .35rem;
        line-height: 1.4;
    }

    .auth-footer {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--c-border);
        font-size: .9rem;
        color: var(--c-text-mute);
    }
    .auth-footer a {
        color: var(--c-text-soft);
        font-weight: 600;
        text-decoration: none;
    }
    .auth-footer a:hover { text-decoration: underline; }

    .form-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 550px) {
        .form-row { grid-template-columns: 1fr 1fr; }
    }
</style>

<div class="home-wrap" style="max-width: 960px;">

    <div class="auth-grid">

        <!-- Intro column -->
        <aside class="auth-intro reveal">
            <div class="auth-intro-ar">دلائل الخيرات</div>
            <p class="auth-intro-sub">Join the weekly recitation</p>

            <ul class="auth-perks">
                <li>Bookmark passages you love and return to them any time</li>
                <li>Track your progress through the eight-day cycle</li>
                <li>Write daily reflections in your private wird journal</li>
                <li>Keep your place across every device you use</li>
                <li>Search the 99 Names of Allah and 201 Names of the Prophet ﷺ</li>
            </ul>
        </aside>

        <!-- Form column -->
        <div class="auth-form-card reveal">
            <h1 class="auth-form-title">Create your account</h1>
            <p class="auth-form-sub">Free, private, and always available.</p>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $e): ?>
                        <div><?= htmlspecialchars($e) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" class="auth-form" novalidate id="registerForm">
                <?= csrf_field() ?>

                <div class="field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           value="<?= htmlspecialchars($old['name']) ?>"
                           required autocomplete="name" autofocus
                           placeholder="e.g. Abdul Hamid">
                </div>

                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($old['email']) ?>"
                           required autocomplete="email"
                           placeholder="you@example.com">
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                               required minlength="<?= PASSWORD_MIN_LEN ?>"
                               autocomplete="new-password"
                               placeholder="At least <?= PASSWORD_MIN_LEN ?> characters">
                        <div class="pw-meter" id="pwMeter" aria-hidden="true">
                            <span class="pw-meter-seg"></span>
                            <span class="pw-meter-seg"></span>
                            <span class="pw-meter-seg"></span>
                            <span class="pw-meter-seg"></span>
                        </div>
                        <div class="pw-hint" id="pwHint">Use 8+ characters with letters, numbers, and symbols for strength.</div>
                    </div>
                    <div class="field">
                        <label for="password_confirm">Confirm Password</label>
                        <input type="password" id="password_confirm" name="password_confirm"
                               required minlength="<?= PASSWORD_MIN_LEN ?>"
                               autocomplete="new-password"
                               placeholder="Type it again">
                        <div class="pw-hint" id="pwMatch" style="visibility: hidden;">Passwords match ✓</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: .5rem;">
                    Create Account
                </button>
            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="<?= SITE_URL ?>/login">Log in</a>
            </div>
        </div>

    </div>
</div>

<script>
(function () {
    var pw = document.getElementById('password');
    var pw2 = document.getElementById('password_confirm');
    var meter = document.getElementById('pwMeter');
    var hint = document.getElementById('pwHint');
    var matchHint = document.getElementById('pwMatch');
    if (!pw) return;

    function score(v) {
        var s = 0;
        if (v.length >= 8) s++;
        if (v.length >= 12) s++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
        if (/[0-9]/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v)) s++;
        return Math.min(s, 4);
    }

    function updateMeter() {
        var v = pw.value;
        meter.className = 'pw-meter';
        if (v.length === 0) { hint.textContent = 'Use 8+ characters with letters, numbers, and symbols for strength.'; return; }
        var s = score(v);
        if (s <= 1) { meter.classList.add('weak'); hint.textContent = 'Weak — add more length and variety.'; }
        else if (s === 2) { meter.classList.add('fair'); hint.textContent = 'Fair — try adding numbers or symbols.'; }
        else if (s === 3) { meter.classList.add('good'); hint.textContent = 'Good — a bit more variety would strengthen it.'; }
        else { meter.classList.add('strong'); hint.textContent = 'Strong password ✓'; }
    }

    function updateMatch() {
        if (pw2.value.length === 0) {
            matchHint.style.visibility = 'hidden';
            pw2.classList.remove('error', 'good');
            return;
        }
        if (pw.value === pw2.value) {
            matchHint.style.visibility = 'visible';
            matchHint.style.color = '#2f5233';
            matchHint.textContent = 'Passwords match ✓';
            pw2.classList.remove('error');
            pw2.classList.add('good');
        } else {
            matchHint.style.visibility = 'visible';
            matchHint.style.color = '#8a2c1a';
            matchHint.textContent = 'Passwords do not match';
            pw2.classList.add('error');
            pw2.classList.remove('good');
        }
    }

    pw.addEventListener('input', function () { updateMeter(); updateMatch(); });
    pw2.addEventListener('input', updateMatch);
    updateMeter();
})();
</script>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>