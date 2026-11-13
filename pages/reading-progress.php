<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth-check.php';

// --- AJAX: mark chapter as read ---
if (isset($_GET['action']) && $_GET['action'] === 'mark' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        echo json_encode(['ok' => false, 'message' => 'Session expired.']);
        exit;
    }

    $cid = (int)($_GET['chapter_id'] ?? 0);
    if ($cid <= 0) {
        echo json_encode(['ok' => false, 'message' => 'Invalid chapter.']);
        exit;
    }

    $stmt = db()->prepare('SELECT id FROM chapters WHERE id = ? LIMIT 1');
    $stmt->execute([$cid]);
    if (!$stmt->fetch()) {
        echo json_encode(['ok' => false, 'message' => 'Chapter not found.']);
        exit;
    }

    $uid = (int)$_SESSION['user_id'];
    $stmt = db()->prepare('INSERT IGNORE INTO reading_progress (user_id, chapter_id) VALUES (?, ?)');
    $stmt->execute([$uid, $cid]);

    echo json_encode(['ok' => true, 'state' => 'marked']);
    exit;
}

// --- Page render ---
$uid = (int)$_SESSION['user_id'];

$stmt = db()->query('SELECT * FROM chapters WHERE is_active = 1 ORDER BY day_number ASC');
$chapters = $stmt->fetchAll();

$stmt = db()->prepare('SELECT chapter_id, completed_at FROM reading_progress WHERE user_id = ?');
$stmt->execute([$uid]);
$completed = [];
foreach ($stmt->fetchAll() as $row) {
    $completed[(int)$row['chapter_id']] = $row['completed_at'];
}

$total = count($chapters);
$done = count($completed);
$pct = $total > 0 ? round(($done / $total) * 100) : 0;

$page_title = 'Reading Progress';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';

$slugMap = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];
$today = (int)date('N');
?>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">تقدم القراءة</div>
        <p class="subhead" style="margin-bottom: 1.5rem;">Your weekly reading progress</p>

        <div style="background: var(--c-surface-2); border: 1px solid var(--c-border); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: .75rem; flex-wrap: wrap; gap: .5rem;">
                <span style="font-weight: 500; color: var(--c-text-soft);">
                    <?= $done ?> of <?= $total ?> days complete
                </span>
                <span style="font-weight: 600; color: var(--c-text-soft);"><?= $pct ?>%</span>
            </div>
            <div style="height: 10px; background: var(--c-border); border-radius: 999px; overflow: hidden;">
                <div style="height: 100%; width: <?= $pct ?>%; background: var(--c-text-soft); border-radius: 999px; transition: width .4s ease;"></div>
            </div>
        </div>

        <?php if ($done === $total && $total > 0): ?>
            <div class="alert alert-success" style="margin-bottom: 0;">
                🎉 You've completed the entire cycle. May Allah accept your recitation.
            </div>
        <?php endif; ?>
    </div>

    <section>
        <h2 class="section-title">By Day</h2>

        <div style="display: flex; flex-direction: column; gap: .75rem;">
            <?php foreach ($chapters as $ch): ?>
                <?php
                $cid = (int)$ch['id'];
                $dayNum = (int)$ch['day_number'];
                $isDone = isset($completed[$cid]);
                $isToday = $dayNum === $today || ($dayNum === 8 && $today === 1);
                $slug = $slugMap[$dayNum] ?? 'monday';
                $readUrl = SITE_URL . '/read/' . $slug . ($dayNum === 8 ? '?part=8' : '');
                ?>
                <div class="card" style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; <?= $isToday ? 'border-color: var(--c-border-hi); background: #faf7f1;' : '' ?>">
                    <div style="flex: 1; min-width: 200px;">
                        <div style="font-size: .75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--c-text-faint); font-weight: 600; margin-bottom: .25rem;">
                            Day <?= $dayNum ?><?= $isToday ? ' · Today' : '' ?>
                        </div>
                        <div style="font-weight: 500; color: var(--c-text-soft); margin-bottom: .15rem;">
                            <?= htmlspecialchars($ch['title_en']) ?>
                        </div>
                        <?php if ($isDone): ?>
                            <div style="font-size: .82rem; color: #2f5233;">
                                ✓ Completed <?= htmlspecialchars(date('M j', strtotime($completed[$cid]))) ?>
                            </div>
                        <?php else: ?>
                            <div style="font-size: .82rem; color: var(--c-text-faint);">Not yet read</div>
                        <?php endif; ?>
                    </div>

                    <a href="<?= $readUrl ?>" class="btn">
                        <?= $isDone ? 'Re-read' : 'Open' ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="cta-strip reveal" style="margin-top: 2rem;">
        <h2>Restart or Continue</h2>
        <p>The cycle begins on Monday. Whether you've finished or are starting fresh — begin again with a pure intention.</p>
        <a href="<?= SITE_URL ?>/read/monday" class="btn btn-primary btn-lg">Open Monday</a>
    </section>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>