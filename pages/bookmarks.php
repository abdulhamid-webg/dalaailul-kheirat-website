<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth-check.php';

// --- AJAX: toggle bookmark ---
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        echo json_encode(['ok' => false, 'message' => 'Session expired.']);
        exit;
    }

    $pid = (int)($_GET['passage_id'] ?? 0);
    if ($pid <= 0) {
        echo json_encode(['ok' => false, 'message' => 'Invalid passage.']);
        exit;
    }

    $stmt = db()->prepare('SELECT id FROM passages WHERE id = ? LIMIT 1');
    $stmt->execute([$pid]);
    if (!$stmt->fetch()) {
        echo json_encode(['ok' => false, 'message' => 'Passage not found.']);
        exit;
    }

    $uid = (int)$_SESSION['user_id'];
    $stmt = db()->prepare('SELECT id FROM bookmarks WHERE user_id = ? AND passage_id = ? LIMIT 1');
    $stmt->execute([$uid, $pid]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = db()->prepare('DELETE FROM bookmarks WHERE id = ?');
        $stmt->execute([$existing['id']]);
        echo json_encode(['ok' => true, 'state' => 'removed']);
    } else {
        $stmt = db()->prepare('INSERT INTO bookmarks (user_id, passage_id) VALUES (?, ?)');
        $stmt->execute([$uid, $pid]);
        echo json_encode(['ok' => true, 'state' => 'added']);
    }
    exit;
}

// --- Page render ---
$uid = (int)$_SESSION['user_id'];
$stmt = db()->prepare(
    'SELECT b.id AS bookmark_id, b.created_at AS saved_at,
            p.id AS passage_id, p.title_en, p.arabic_text, p.translation,
            c.title_en AS chapter_en, c.title_ar AS chapter_ar, c.day_number
     FROM bookmarks b
     JOIN passages p ON p.id = b.passage_id
     JOIN chapters c ON c.id = p.chapter_id
     WHERE b.user_id = ?
     ORDER BY b.created_at DESC'
);
$stmt->execute([$uid]);
$bookmarks = $stmt->fetchAll();

$page_title = 'Bookmarks';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';

$slugMap = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];
?>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">المفضلة</div>
        <p class="subhead" style="margin-bottom: 1rem;">Your saved passages</p>
        <p style="color: var(--c-text-soft); margin: 0;">
            Passages you've bookmarked from the reader. Click the star on any passage to save it here.
        </p>
    </div>

    <?php if (empty($bookmarks)): ?>
        <div class="card reveal" style="text-align: center; padding: 3rem 1.5rem;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">☆</div>
            <h3 style="margin: 0 0 .5rem; color: var(--c-text-soft);">No bookmarks yet</h3>
            <p style="color: var(--c-text-mute); margin: 0 0 1.5rem;">
                Open any day's reading and click ☆ Bookmark on a passage you love.
            </p>
            <a href="<?= SITE_URL ?>/read" class="btn btn-primary">Start Reading</a>
        </div>
    <?php else: ?>
        <div style="margin-bottom: 1rem; color: var(--c-text-mute); font-size: .92rem;">
            <?= count($bookmarks) ?> bookmarked passage<?= count($bookmarks) === 1 ? '' : 's' ?>
        </div>

        <?php foreach ($bookmarks as $bm): ?>
            <?php
            $day = (int)$bm['day_number'];
            $slug = $slugMap[$day] ?? 'monday';
            $readUrl = SITE_URL . '/read/' . $slug . ($day === 8 ? '?part=8' : '');
            ?>
            <article class="card card-hover reveal" style="margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem;">
                    <div>
                        <div style="font-size: .78rem; text-transform: uppercase; letter-spacing: 1px; color: var(--c-text-faint); font-weight: 600;">
                            Day <?= $day ?> · <?= htmlspecialchars($bm['chapter_en']) ?>
                        </div>
                        <?php if (!empty($bm['title_en'])): ?>
                            <div style="font-weight: 500; color: var(--c-text-soft); margin-top: .25rem;">
                                <?= htmlspecialchars($bm['title_en']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="font-size: .8rem; color: var(--c-text-faint);">
                        Saved <?= htmlspecialchars(date('M j', strtotime($bm['saved_at']))) ?>
                    </div>
                </div>

                <div class="ar" style="font-size: 1.4rem; line-height: 1.9; direction: rtl; text-align: right; color: var(--c-text-soft); padding: .75rem 0; border-top: 1px dashed var(--c-border); border-bottom: 1px dashed var(--c-border); margin-bottom: 1rem;">
                    <?= htmlspecialchars($bm['arabic_text']) ?>
                </div>

                <?php if (!empty($bm['translation'])): ?>
                    <p style="color: var(--c-text-soft); font-style: italic; margin: 0 0 1rem;">
                        "<?= htmlspecialchars($bm['translation']) ?>"
                    </p>
                <?php endif; ?>

                <div style="display: flex; gap: .5rem; flex-wrap: wrap;">
                    <a href="<?= $readUrl ?>" class="btn">Open in Reader</a>
                    <button
                        type="button"
                        class="btn btn-remove"
                        data-remove="<?= (int)$bm['passage_id'] ?>"
                        style="color: #8a2c1a; border-color: #e6b9ae;">
                        Remove
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
    window.SITE_URL = <?= json_encode(SITE_URL) ?>;
    window.CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
    document.querySelectorAll('[data-remove]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('Remove this bookmark?')) return;
            const pid = btn.getAttribute('data-remove');
            btn.disabled = true;
            fetch(SITE_URL + '/pages/bookmarks.php?action=toggle&passage_id=' + pid, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: '_csrf=' + encodeURIComponent(CSRF_TOKEN)
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.ok) {
                    btn.closest('article').style.opacity = '0';
                    btn.closest('article').style.transform = 'translateY(-8px)';
                    setTimeout(function () { btn.closest('article').remove(); }, 300);
                } else {
                    btn.disabled = false;
                    alert(d.message || 'Could not remove.');
                }
            });
        });
    });
</script>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>