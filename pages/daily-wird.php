<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth-check.php';

$uid = (int)$_SESSION['user_id'];
$today = date('Y-m-d');

$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        flash('error', 'Session expired.');
    } else {
        $reflection = trim($_POST['reflection'] ?? '');

        if ($reflection === '') {
            flash('error', 'Please write a reflection before saving.');
        } else {
            $stmt = db()->prepare('INSERT INTO wird_entries (user_id, entry_date, reflection) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE reflection = VALUES(reflection)');
            $stmt->execute([$uid, $today, $reflection]);
            flash('success', 'Your reflection for today has been saved.');
            redirect(SITE_URL . '/daily-wird');
        }
    }
}

$stmt = db()->prepare('SELECT reflection FROM wird_entries WHERE user_id = ? AND entry_date = ? LIMIT 1');
$stmt->execute([$uid, $today]);
$current = $stmt->fetch();
$reflection = $current['reflection'] ?? '';

$stmt = db()->prepare('SELECT entry_date, reflection FROM wird_entries WHERE user_id = ? ORDER BY entry_date DESC LIMIT 14');
$stmt->execute([$uid]);
$recent = $stmt->fetchAll();

$page_title = 'Daily Wird';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">الورد اليومي</div>
        <p class="subhead" style="margin-bottom: 1rem;">Daily Reflection</p>
        <p style="color: var(--c-text-soft); margin: 0;">
            Record a short reflection after today's recitation — a lesson, a feeling,
            a prayer, or a single line that touched your heart.
        </p>
    </div>

    <?= render_flash('success', 'success') ?>
    <?= render_flash('error', 'error') ?>

    <section>
        <h2 class="section-title">Today · <?= htmlspecialchars(date('l, F j, Y')) ?></h2>

        <form method="post" class="card" style="margin-bottom: 2rem;">
            <?= csrf_field() ?>

            <div class="field">
                <label for="reflection">Your reflection</label>
                <textarea id="reflection" name="reflection" rows="6" required
                    placeholder="What stood out to you today? A prayer, a line, a state of heart…"
                    style="width: 100%; padding: 1rem; font-family: inherit; font-size: 1rem; line-height: 1.6; min-height: 140px; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff;"><?= htmlspecialchars($reflection) ?></textarea>
            </div>

            <div style="display: flex; gap: .75rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">
                    <?= $current ? 'Update Reflection' : 'Save Reflection' ?>
                </button>
                <a href="<?= SITE_URL ?>/read" class="btn">Go to Reader</a>
            </div>
        </form>
    </section>

    <?php if (!empty($recent)): ?>
        <section>
            <h2 class="section-title">Recent Entries</h2>

            <div style="display: flex; flex-direction: column; gap: .75rem;">
                <?php foreach ($recent as $entry): ?>
                    <div class="card">
                        <div style="font-size: .78rem; text-transform: uppercase; letter-spacing: 1px; color: var(--c-text-faint); font-weight: 600; margin-bottom: .5rem;">
                            <?= htmlspecialchars(date('l, M j', strtotime($entry['entry_date']))) ?>
                        </div>
                        <p style="color: var(--c-text-soft); margin: 0; white-space: pre-wrap; line-height: 1.7;"><?= htmlspecialchars($entry['reflection']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>