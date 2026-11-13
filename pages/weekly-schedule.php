<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

$uid = $_SESSION['user_id'] ?? null;
$completed = [];
if ($uid) {
    $stmt = db()->prepare('SELECT chapter_id, completed_at FROM reading_progress WHERE user_id = ?');
    $stmt->execute([$uid]);
    foreach ($stmt->fetchAll() as $row) {
        $completed[(int)$row['chapter_id']] = $row['completed_at'];
    }
}

// Only load Days 1-8 for the progress calculation
$chapters = db()->query('SELECT * FROM chapters WHERE is_active = 1 AND day_number > 0 ORDER BY day_number ASC')->fetchAll();
$today = (int)date('N');
$slugMap = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];

$done = count($completed);
$total = count($chapters);
$pct = $total > 0 ? round(($done / $total) * 100) : 0;

$page_title = 'Weekly Schedule';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .progress-banner {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: 1.5rem 1.75rem;
        margin-bottom: 2rem;
    }
    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }
    .progress-label {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .25rem;
    }
    .progress-value {
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--c-text-soft);
    }
    .progress-pct {
        font-size: 1.75rem;
        font-weight: 500;
        color: var(--c-text-soft);
        line-height: 1;
    }
    .progress-bar-outer {
        height: 12px;
        background: var(--c-surface-2);
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid var(--c-border);
    }
    .progress-bar-inner {
        height: 100%;
        background: linear-gradient(90deg, var(--c-text-soft), #6b5d4b);
        border-radius: 999px;
        transition: width .4s ease;
    }

    .schedule-list {
        display: flex;
        flex-direction: column;
        gap: .75rem;
    }
    .schedule-item {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.15rem 1.35rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        text-decoration: none;
        color: inherit;
        transition: all .2s ease;
    }
    .schedule-item:hover {
        border-color: var(--c-border-hi);
        background: #faf7f1;
        transform: translateX(3px);
        box-shadow: var(--shadow-sm);
    }
    .schedule-item.is-today {
        border-color: var(--c-border-hi);
        background: linear-gradient(90deg, #faf7f1 0%, #fffcf7 100%);
        box-shadow: 0 4px 14px -6px rgba(183,165,139,.3);
    }
    .schedule-item.is-completed {
        border-left: 4px solid #8fb096;
    }

    .schedule-num {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--c-surface-2);
        color: var(--c-text-soft);
        display: grid;
        place-items: center;
        font-family: var(--font-ar);
        font-size: 1.4rem;
        font-weight: 500;
        border: 1px solid var(--c-border);
    }
    .schedule-item.is-today .schedule-num {
        background: var(--c-text-soft);
        color: #fdfaf5;
        border-color: var(--c-text-soft);
    }
    .schedule-item.is-completed .schedule-num {
        background: #eaf3ec;
        color: #2f5233;
        border-color: #b9d3bd;
    }

    .schedule-body { flex: 1; min-width: 0; }
    .schedule-title {
        font-size: 1rem;
        font-weight: 500;
        color: var(--c-text-soft);
        margin: 0 0 .25rem;
        display: flex;
        align-items: center;
        gap: .5rem;
        flex-wrap: wrap;
    }
    .schedule-subtitle {
        font-size: .85rem;
        color: var(--c-text-mute);
        line-height: 1.5;
        margin: 0;
    }
    .schedule-day-label {
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--c-text-faint);
        font-weight: 600;
        display: block;
        margin-bottom: .15rem;
    }
    .schedule-badge {
        display: inline-block;
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .8px;
        padding: .2rem .55rem;
        border-radius: 999px;
        font-weight: 600;
    }
    .badge-today {
        background: var(--c-text-soft);
        color: #fdfaf5;
    }
    .badge-done {
        background: #eaf3ec;
        color: #2f5233;
        border: 1px solid #b9d3bd;
    }

    .schedule-action {
        flex-shrink: 0;
        font-size: .88rem;
        color: var(--c-text-mute);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: .35rem;
    }
    .schedule-item:hover .schedule-action {
        color: var(--c-text-soft);
    }

    @media (max-width: 640px) {
        .schedule-item { padding: 1rem; gap: .85rem; }
        .schedule-num { width: 40px; height: 40px; font-size: 1.15rem; }
        .schedule-action { font-size: .8rem; }
        .schedule-action .label { display: none; }
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">الجدول الأسبوعي</div>
        <p class="subhead">The Weekly Schedule · Eight Days, One Cycle</p>
        <p style="color: var(--c-text-soft); line-height: 1.75; margin: 0;">
            The <em>Dalāʾil al-Khayrāt</em> is traditionally read one section per day —
            beginning Monday and closing on the following Monday. This view shows your
            current week at a glance.
        </p>
    </div>

    <?php if ($uid): ?>
    <div class="progress-banner reveal">
        <div class="progress-header">
            <div>
                <div class="progress-label">Your Progress</div>
                <div class="progress-value"><?= $done ?> of <?= $total ?> days complete</div>
            </div>
            <div class="progress-pct"><?= $pct ?>%</div>
        </div>
        <div class="progress-bar-outer">
            <div class="progress-bar-inner" style="width: <?= $pct ?>%"></div>
        </div>
        <?php if ($done === $total && $total > 0): ?>
            <p style="margin: 1rem 0 0; color: #2f5233; font-size: .9rem;">
                🎉 You've completed the entire cycle. May Allah accept your recitation.
            </p>
        <?php elseif ($done === 0): ?>
            <p style="margin: 1rem 0 0; color: var(--c-text-mute); font-size: .9rem;">
                Begin by opening today's section below. Progress will appear here as you mark days complete.
            </p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <section class="reveal">
        <h2 class="section-title">The Full Cycle</h2>

        <div class="schedule-list">
            <?php foreach ($chapters as $ch): ?>
                <?php
                // Extra safety: skip Day 0 if query ever changes
                if ((int)$ch['day_number'] === 0) continue;

                $cid = (int)$ch['id'];
                $dayNum = (int)$ch['day_number'];
                $isDone = isset($completed[$cid]);
                $isToday = $dayNum === $today || ($dayNum === 8 && $today === 1);
                $slug = $slugMap[$dayNum] ?? 'monday';
                $readUrl = SITE_URL . '/read/' . $slug . ($dayNum === 8 ? '?part=8' : '');
                $itemClass = 'schedule-item';
                if ($isDone) $itemClass .= ' is-completed';
                if ($isToday) $itemClass .= ' is-today';
                ?>
                <a href="<?= $readUrl ?>" class="<?= $itemClass ?>">
                    <div class="schedule-num"><?= $dayNum ?></div>
                    <div class="schedule-body">
                        <span class="schedule-day-label">Day <?= $dayNum ?><?= $dayNum === 8 ? ' · Closing' : '' ?></span>
                        <h3 class="schedule-title">
                            <?= htmlspecialchars($ch['title_en']) ?>
                            <?php if ($isToday): ?>
                                <span class="schedule-badge badge-today">Today</span>
                            <?php endif; ?>
                            <?php if ($isDone): ?>
                                <span class="schedule-badge badge-done">✓ Done</span>
                            <?php endif; ?>
                        </h3>
                        <p class="schedule-subtitle"><?= htmlspecialchars($ch['description'] ?? '') ?></p>
                    </div>
                    <div class="schedule-action">
                        <span class="label"><?= $isDone ? 'Re-read' : ($isToday ? 'Open' : 'View') ?></span>
                        <span>→</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="note" style="margin-top: 1.5rem;">
            💡 <strong>Tip:</strong> The cycle is continuous. As soon as you finish Part 8
            on Monday, you may immediately begin Part 1 again — keeping the practice alive
            without interruption.
        </div>
    </section>

    <?php if (!$uid): ?>
    <section class="cta-strip reveal">
        <h2>Track Your Progress</h2>
        <p>Log in to see your reading progress and to mark days as complete.</p>
        <a href="<?= SITE_URL ?>/login" class="btn btn-primary btn-lg">Log In</a>
    </section>
    <?php endif; ?>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>