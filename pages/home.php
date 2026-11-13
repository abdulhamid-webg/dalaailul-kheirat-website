<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

// Load only the 8 daily chapters (exclude Day 0)
$chapters = db()->query('SELECT * FROM chapters WHERE is_active = 1 AND day_number > 0 ORDER BY day_number ASC')->fetchAll();

// If logged in — load progress
$is_logged_in = is_logged_in();
$user_name = $_SESSION['user_name'] ?? '';
$completed = [];
$bookmarkCount = 0;
$wirdToday = false;
$nextDay = null;
$pct = 0;
$done = 0;

if ($is_logged_in) {
    $uid = (int)$_SESSION['user_id'];

    // Completed chapters
    $stmt = db()->prepare('SELECT chapter_id, completed_at FROM reading_progress WHERE user_id = ?');
    $stmt->execute([$uid]);
    foreach ($stmt->fetchAll() as $row) {
        $completed[(int)$row['chapter_id']] = $row['completed_at'];
    }
    $done = count($completed);

    // Total chapters
    $total = count($chapters);
    $pct = $total > 0 ? round(($done / $total) * 100) : 0;

    // Bookmark count
    $stmt = db()->prepare('SELECT COUNT(*) FROM bookmarks WHERE user_id = ?');
    $stmt->execute([$uid]);
    $bookmarkCount = (int)$stmt->fetchColumn();

    // Today's wird saved?
    $stmt = db()->prepare('SELECT COUNT(*) FROM wird_entries WHERE user_id = ? AND entry_date = CURDATE()');
    $stmt->execute([$uid]);
    $wirdToday = $stmt->fetchColumn() > 0;

    // Determine next uncompleted chapter
    if ($done < $total) {
        foreach ($chapters as $ch) {
            if (!isset($completed[(int)$ch['id']])) {
                $nextDay = $ch;
                break;
            }
        }
    }
}

$page_title = 'Home';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
$page_js = [SITE_URL . '/assets/js/main.js'];
require_once dirname(__DIR__) . '/includes/header.php';

$today = (int)date('N');
$slugMap = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];
?>

<style>
    .hero-blessing {
        font-family: var(--font-ar);
        font-size: clamp(1.2rem, 3vw, 1.6rem);
        color: var(--c-text-mute);
        text-align: center;
        margin: 1rem 0 1.5rem;
        line-height: 1.6;
        letter-spacing: .5px;
    }
    .hero-sub-lead {
        font-size: .95rem;
        color: var(--c-text-mute);
        text-align: center;
        max-width: 40rem;
        margin: 0 auto 2rem;
        line-height: 1.7;
        font-style: italic;
    }

    /* ---------- Welcome banner (logged-in) ---------- */
    .welcome-banner {
        text-align: left;
        background: linear-gradient(135deg, #faf7f1 0%, #f3efe7 100%);
        border: 1px solid var(--c-border-hi);
    }
    .welcome-eyebrow {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .35rem;
    }
    .welcome-title {
        font-size: clamp(1.3rem, 3vw, 1.7rem);
        font-weight: 500;
        color: var(--c-text-soft);
        margin: 0 0 1.5rem;
        line-height: 1.3;
    }
    .welcome-title strong { font-weight: 600; }

    /* Continue Reading card */
    .continue-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.25rem;
    }
    .continue-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: .85rem;
        flex-wrap: wrap;
    }
    .continue-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--c-text-faint);
        font-weight: 600;
    }
    .continue-pct {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--c-text-soft);
        line-height: 1;
    }
    .continue-bar {
        height: 10px;
        background: var(--c-surface-2);
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid var(--c-border);
        margin-bottom: 1rem;
    }
    .continue-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--c-text-soft), #6b5d4b);
        border-radius: 999px;
        transition: width .5s ease;
    }
    .continue-meta {
        font-size: .88rem;
        color: var(--c-text-mute);
        margin-bottom: 1rem;
        line-height: 1.5;
    }
    .continue-meta strong {
        color: var(--c-text-soft);
        font-weight: 600;
    }
    .continue-next {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        padding-top: 1rem;
        border-top: 1px solid var(--c-border);
    }
    .continue-next-body { flex: 1; min-width: 200px; }
    .continue-next-label {
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .2rem;
    }
    .continue-next-title {
        font-size: 1rem;
        font-weight: 500;
        color: var(--c-text-soft);
        line-height: 1.3;
    }
    .continue-next-sub {
        font-size: .82rem;
        color: var(--c-text-mute);
        margin-top: .15rem;
    }

    /* Recent activity row */
    .recent-days {
        display: flex;
        gap: .5rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
    }
    .recent-chip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .35rem .65rem;
        background: #eaf3ec;
        color: #2f5233;
        border: 1px solid #b9d3bd;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 500;
        text-decoration: none;
    }
    .recent-chip:hover { background: #dbeadf; }

    /* Stats row */
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: .75rem;
        margin-bottom: 1rem;
    }
    .quick-stat {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-sm);
        padding: .85rem .5rem;
        text-align: center;
    }
    .quick-stat-val {
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--c-text-soft);
        line-height: 1;
    }
    .quick-stat-lbl {
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--c-text-faint);
        margin-top: .25rem;
        font-weight: 600;
    }
    .quick-stat a { color: inherit; text-decoration: none; display: block; }

    /* Completed celebration */
    .complete-banner {
        background: linear-gradient(135deg, #eaf3ec 0%, #dbeadf 100%);
        border: 1px solid #b9d3bd;
        border-radius: var(--radius-md);
        padding: 1.5rem;
        text-align: center;
        margin-bottom: 1.25rem;
    }
    .complete-banner .emoji { font-size: 2.5rem; line-height: 1; }
    .complete-banner h3 {
        font-size: 1.2rem;
        color: #2f5233;
        margin: .5rem 0 .35rem;
        font-weight: 600;
    }
    .complete-banner p {
        color: #4a7351;
        font-size: .9rem;
        margin: 0 0 1rem;
    }

    /* ---------- Existing sections (unchanged) ---------- */
    .facts { display: grid; gap: 1rem; grid-template-columns: repeat(2, 1fr); margin-top: 2rem; text-align: left; }
    @media (min-width: 640px) { .facts { grid-template-columns: repeat(4, 1fr); } }
    .fact {
        background: var(--c-surface-2);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1rem 1.15rem;
    }
    .fact-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .35rem;
    }
    .fact-value { font-size: .95rem; font-weight: 500; color: var(--c-text-soft); line-height: 1.4; }

    .dedication-card {
        background: linear-gradient(135deg, #f3efe7 0%, #e9e2d6 100%);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: 1.5rem 2rem;
        margin: 2rem 0;
        text-align: center;
        position: relative;
    }
    .dedication-card::before {
        content: '﷽';
        font-family: var(--font-ar);
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--c-surface-2);
        padding: 0 1rem;
        font-size: 1.2rem;
        color: var(--c-text-mute);
    }
    .dedication-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .75rem;
    }
    .dedication-title {
        font-size: 1.1rem;
        color: var(--c-text-soft);
        margin: 0 0 .5rem;
        font-weight: 500;
    }
    .dedication-sub {
        font-size: .88rem;
        color: var(--c-text-mute);
        line-height: 1.6;
        margin: 0;
    }
    .dedication-sub .ar {
        font-family: var(--font-ar);
        font-size: 1.15rem;
        color: var(--c-text-soft);
        display: block;
        margin-top: .5rem;
    }

    .story-block {
        display: grid;
        gap: 2rem;
        margin: 2.5rem 0;
        align-items: start;
    }
    @media (min-width: 800px) {
        .story-block { grid-template-columns: 1fr 1fr; }
    }
    .story-block h2 {
        font-size: clamp(1.3rem, 3vw, 1.7rem);
        font-weight: 500;
        color: #3d3529;
        margin: 0 0 1rem;
    }
    .story-block p { color: var(--c-text-soft); margin: 0 0 1rem; line-height: 1.75; }
    .story-block .highlight-panel {
        background: var(--c-surface-2);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: 1.75rem;
    }
    .story-block .highlight-panel h3 {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin: 0 0 1rem;
        padding-bottom: .6rem;
        border-bottom: 1px solid var(--c-border);
    }
    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: .75rem;
    }
    .feature-list li {
        display: flex;
        gap: .7rem;
        align-items: flex-start;
        font-size: .92rem;
        color: var(--c-text-soft);
        line-height: 1.5;
    }
    .feature-list li::before {
        content: '✦';
        color: var(--c-text-mute);
        flex-shrink: 0;
        font-size: .8rem;
        margin-top: .15rem;
    }

    .reading-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: .9rem;
    }
    @media (min-width: 640px) {
        .reading-grid { grid-template-columns: repeat(4, 1fr); }
    }
    .day-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1.1rem .9rem;
        text-align: center;
        text-decoration: none;
        color: inherit;
        transition: all .2s ease;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }
    .day-card:hover, .day-card:focus-visible {
        border-color: var(--c-border-hi);
        background: #faf7f1;
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        outline: none;
    }
    .day-card.is-today { border-color: var(--c-border-hi); background: #faf7f1; }
    .day-card.is-done { border-left: 4px solid #8fb096; }
    .day-card .check-badge {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #eaf3ec;
        color: #2f5233;
        display: grid;
        place-items: center;
        font-size: .65rem;
        font-weight: 700;
        border: 1px solid #b9d3bd;
    }
    .day-name {
        font-weight: 600;
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: var(--c-text-mute);
        margin-bottom: .45rem;
    }
    .day-part {
        font-family: var(--font-ar);
        font-size: 1.6rem;
        color: var(--c-text-soft);
        line-height: 1.2;
        margin-bottom: .35rem;
    }
    .day-label { font-size: .74rem; color: var(--c-text-faint); line-height: 1.3; }

    .prayer-sample {
        background: var(--c-surface-2);
        border-radius: var(--radius-lg);
        padding: clamp(1.5rem, 4vw, 2.2rem);
        margin-bottom: 1.25rem;
        border: 1px solid var(--c-border);
        text-align: center;
    }
    .prayer-sample.light { background: #faf7f1; }
    .prayer-sample .arabic {
        font-family: var(--font-ar);
        font-size: clamp(1.4rem, 4vw, 2rem);
        color: #3d3529;
        margin-bottom: 1.1rem;
        line-height: 1.7;
        direction: rtl;
    }
    .prayer-sample .translation {
        font-size: clamp(.95rem, 2vw, 1.05rem);
        color: #4e453a;
        font-style: italic;
        max-width: 44rem;
        margin: 0 auto;
    }

    .cta-strip {
        background: linear-gradient(135deg, #f3efe7 0%, #e9e2d6 100%);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-xl);
        padding: clamp(1.75rem, 4vw, 2.5rem);
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .cta-strip h2 {
        font-size: clamp(1.25rem, 3vw, 1.6rem);
        color: var(--c-text-soft);
        margin: 0 0 .6rem;
        font-weight: 500;
    }
    .cta-strip p {
        color: var(--c-text-mute);
        margin: 0 auto 1.5rem;
        max-width: 34rem;
        font-size: .95rem;
    }

    .explore-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 640px) {
        .explore-grid { grid-template-columns: repeat(3, 1fr); }
    }
    .explore-tile {
        display: flex;
        flex-direction: column;
        padding: 1.5rem 1.35rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        text-decoration: none;
        color: inherit;
        transition: all .2s;
        min-height: 140px;
    }
    .explore-tile:hover {
        border-color: var(--c-border-hi);
        background: #faf7f1;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .explore-tile-icon { font-size: 1.5rem; margin-bottom: .75rem; }
    .explore-tile-title { font-size: 1rem; font-weight: 600; color: var(--c-text-soft); margin: 0 0 .35rem; }
    .explore-tile-desc { font-size: .85rem; color: var(--c-text-mute); line-height: 1.5; margin: 0; }

    @media (max-width: 480px) {
        .quick-stats { grid-template-columns: 1fr; }
        .continue-next { flex-direction: column; align-items: stretch; }
        .continue-next .btn { width: 100%; }
    }
</style>

<div class="home-wrap">

    <!-- ========== HERO — PERSONALIZED IF LOGGED IN ========== -->
    <?php if ($is_logged_in): ?>
    <section class="hero-card welcome-banner reveal">
        <div class="welcome-eyebrow">Assalāmu ʿalaykum</div>
        <h1 class="welcome-title">Welcome back, <strong><?= htmlspecialchars($user_name) ?></strong></h1>

        <?php if ($done === count($chapters) && count($chapters) > 0): ?>
            <!-- ======= CYCLE COMPLETE ======= -->
            <div class="complete-banner">
                <div class="emoji">🎉</div>
                <h3>You've completed the entire cycle</h3>
                <p>May Allah accept your recitation and bless your dedication.</p>
                <a href="<?= SITE_URL ?>/read/monday" class="btn btn-primary">Restart Monday</a>
            </div>
        <?php elseif ($nextDay): ?>
            <!-- ======= CONTINUE READING CARD ======= -->
            <?php
            $nextDayNum = (int)$nextDay['day_number'];
            $nextSlug = $slugMap[$nextDayNum] ?? 'monday';
            $nextUrl = SITE_URL . '/read/' . $nextSlug . ($nextDayNum === 8 ? '?part=8' : '');
            ?>
            <div class="continue-card">
                <div class="continue-head">
                    <div>
                        <div class="continue-label">📖 Continue Reading</div>
                    </div>
                    <div class="continue-pct"><?= $pct ?>%</div>
                </div>
                <div class="continue-bar">
                    <div class="continue-bar-fill" style="width: <?= $pct ?>%"></div>
                </div>
                <div class="continue-meta">
                    You've completed <strong><?= $done ?> of <?= count($chapters) ?></strong> days.
                    <?php if ($done === 0): ?>
                        Let's begin — start with Day 1.
                    <?php endif; ?>
                </div>

                <div class="continue-next">
                    <div class="continue-next-body">
                        <div class="continue-next-label">Next up</div>
                        <div class="continue-next-title"><?= htmlspecialchars($nextDay['title_en']) ?></div>
                        <div class="continue-next-sub">Day <?= $nextDayNum ?> of 8</div>
                    </div>
                    <a href="<?= $nextUrl ?>" class="btn btn-primary">Continue →</a>
                </div>
            </div>

            <!-- ======= RECENT COMPLETED DAYS ======= -->
            <?php if ($done > 0): ?>
                <div class="recent-days">
                    <?php
                    // Show last 4 completed, newest first
                    $recentCompleted = array_slice($completed, 0, 4, true);
                    arsort($recentCompleted);
                    foreach ($recentCompleted as $cid => $date):
                        $found = null;
                        foreach ($chapters as $ch) { if ((int)$ch['id'] === $cid) { $found = $ch; break; } }
                        if (!$found) continue;
                    ?>
                        <a href="<?= SITE_URL ?>/read/<?= $slugMap[(int)$found['day_number']] ?? 'monday' ?>" class="recent-chip">
                            ✓ Day <?= (int)$found['day_number'] ?> · <?= htmlspecialchars(date('M j', strtotime($date))) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- ======= QUICK STATS ======= -->
        <div class="quick-stats">
            <div class="quick-stat">
                <a href="<?= SITE_URL ?>/reading-progress">
                    <div class="quick-stat-val"><?= $done ?>/<?= count($chapters) ?></div>
                    <div class="quick-stat-lbl">Days Read</div>
                </a>
            </div>
            <div class="quick-stat">
                <a href="<?= SITE_URL ?>/bookmarks">
                    <div class="quick-stat-val"><?= $bookmarkCount ?></div>
                    <div class="quick-stat-lbl">Bookmarks</div>
                </a>
            </div>
            <div class="quick-stat">
                <a href="<?= SITE_URL ?>/daily-wird">
                    <div class="quick-stat-val"><?= $wirdToday ? '✓' : '—' ?></div>
                    <div class="quick-stat-lbl">Wird Today</div>
                </a>
            </div>
        </div>
    </section>

    <?php else: ?>
    <!-- ========== LOGGED-OUT HERO ========== -->
    <section class="hero-card reveal">
        <div class="hero-ar" lang="ar">دلائل الخيرات</div>
        <div class="hero-en">Dalāʾil al-Khayrāt · Waymarks of Benefits</div>

        <div class="hero-blessing ar">صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ</div>

        <p class="hero-lead">
            A timeless manual of blessings upon the Prophet Muhammad ﷺ —
            composed by Imam al-Jazuli in 15th-century Morocco and recited
            across the Islamic world for over five centuries.
        </p>

        <p class="hero-sub-lead">
            "Whoever sends blessings upon me once, Allah sends blessings upon him ten times." — Hadith
        </p>

        <div class="hero-actions">
            <a href="<?= SITE_URL ?>/read" class="btn btn-primary btn-lg">
                Begin Reading
            </a>
            <a href="<?= SITE_URL ?>/register" class="btn btn-lg">
                Create Free Account
            </a>
        </div>

        <div class="facts">
            <div class="fact">
                <div class="fact-label">Author</div>
                <div class="fact-value">Imam al-Jazuli</div>
            </div>
            <div class="fact">
                <div class="fact-label">Era</div>
                <div class="fact-value">15th Century</div>
            </div>
            <div class="fact">
                <div class="fact-label">Structure</div>
                <div class="fact-value">8 Daily Parts</div>
            </div>
            <div class="fact">
                <div class="fact-label">Recited For</div>
                <div class="fact-value">500+ Years</div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ========== DEDICATION ========== -->
    <section class="dedication-card reveal">
        <div class="dedication-label">Ṣadaqah Jāriyah · Ongoing Charity</div>
        <h3 class="dedication-title">Dedicated to the soul of</h3>
        <p class="dedication-sub">
            <strong>Ismail Ahmed</strong>
            <span class="ar">إسماعيل أحمد</span>
        </p>
        <p class="dedication-sub" style="margin-top: .75rem; font-size: .82rem;">
            May Allah shower His mercy upon him, illuminate his grave,
            forgive his shortcomings, and grant him the highest stations of Paradise.
            <br>آمِين
        </p>
    </section>

    <!-- ========== THE STORY ========== -->
    <section class="story-block reveal">
        <div>
            <h2>The Story Behind the Book</h2>
            <p>
                Imam Muhammad ibn Sulayman al-Jazuli was a Moroccan scholar of the
                Shadhili Sufi order, renowned for his piety and his deep love for
                the Prophet ﷺ. He belonged to the Berber tribe of Jazula in the Sus
                region of southern Morocco.
            </p>
            <p>
                According to the classical accounts, al-Jazuli once needed water for
                ablution but could not draw from a well. A young girl nearby recited
                blessings upon the Prophet ﷺ, and the water rose up to her by itself.
                Amazed, he asked how she had attained such a station. She replied:
                "I was able to do this through my asking for blessings upon the
                Prophet ﷺ."
            </p>
            <p>
                Seeing the power of sincere ṣalāt upon the Prophet ﷺ with his own
                eyes, al-Jazuli resolved to compile a comprehensive collection of
                blessings — one that would guide Muslims of every level into this
                practice of love.
            </p>
        </div>

        <div class="highlight-panel">
            <h3>What You'll Find Here</h3>
            <ul class="feature-list">
                <li>The complete 8-day cycle of the Dalāʾil, with Arabic and English</li>
                <li>Opening dua, closing dua of completion, and all daily sections</li>
                <li>The 99 Names of Allah and 201 Names of the Prophet ﷺ</li>
                <li>A reader built for daily practice — bookmarks, progress, notes</li>
                <li>Works beautifully on mobile, tablet, and desktop</li>
            </ul>
        </div>
    </section>

    <!-- ========== 8-DAY CYCLE ========== -->
    <section class="days-section reveal">
        <h2 class="section-title">The Eight Daily Sections</h2>
        <p style="margin: 0 0 1.25rem; color: var(--c-text-soft);">
            <?= $is_logged_in ? 'Your progress across the cycle:' : 'The ' . '<em>Dalāʾil</em> is traditionally read one part per day, beginning on Monday and closing on the following Monday.' ?>
        </p>

        <div class="reading-grid">
            <?php if (!empty($chapters)): ?>
                <?php foreach ($chapters as $ch): ?>
                    <?php
                    $dayNum = (int)$ch['day_number'];
                    $cid = (int)$ch['id'];
                    $isToday = $dayNum === $today || ($dayNum === 8 && $today === 1);
                    $isDone = isset($completed[$cid]);
                    $slug = $slugMap[$dayNum] ?? 'monday';
                    $readUrl = SITE_URL . '/read/' . $slug . ($dayNum === 8 ? '?part=8' : '');
                    $cardClass = 'day-card';
                    if ($isToday) $cardClass .= ' is-today';
                    if ($isDone) $cardClass .= ' is-done';
                    ?>
                    <a href="<?= $readUrl ?>" class="<?= $cardClass ?>">
                        <?php if ($isDone): ?><span class="check-badge" title="Completed">✓</span><?php endif; ?>
                        <div class="day-name">
                            <?= htmlspecialchars($slugMap[$dayNum] ?? '') ?>
                            <?= $isToday ? ' · Today' : '' ?>
                        </div>
                        <div class="day-part ar"><?= $dayNum ?></div>
                        <div class="day-label"><?= htmlspecialchars($ch['title_en']) ?></div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!$is_logged_in): ?>
            <div class="note" style="margin-top: 1.5rem;">
                💡 The cycle begins Monday with Part 1, continues through the week,
                and closes with the short Part 8 on the following Monday.
                <a href="<?= SITE_URL ?>/register" style="color: var(--c-text-soft); font-weight: 500;">Create an account</a> to track your progress.
            </div>
        <?php endif; ?>
    </section>

    <!-- ========== FEATURED SALAWAT ========== -->
    <section class="reveal">
        <h2 class="section-title">A Glimpse of the Prayers</h2>
        <p style="margin: 0 0 1.25rem; color: var(--c-text-soft);">
            The <em>Dalāʾil</em> contains a rich treasury of supplications —
            praising the Prophet ﷺ through his noble attributes and asking for
            blessings upon him and his family.
        </p>

        <div class="prayer-sample">
            <div class="arabic ar">اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ وَعَلَى آلِ سَيِّدِنَا مُحَمَّدٍ</div>
            <div class="translation">
                "O Allah, send blessings upon our master Muhammad and upon the
                family of our master Muhammad."
            </div>
        </div>

        <div class="prayer-sample light">
            <div class="arabic ar">اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ بِعَدَدِ مَا ذَكَرَهُ الذَّاكِرُونَ</div>
            <div class="translation">
                "O Allah, bless our master Muhammad as many times as those who
                remember him do so."
            </div>
        </div>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="<?= SITE_URL ?>/salawat" class="btn">View All Salawat →</a>
        </div>
    </section>

    <!-- ========== EXPLORE ========== -->
    <section class="reveal">
        <h2 class="section-title">Explore</h2>
        <div class="explore-grid">
            <a href="<?= SITE_URL ?>/names-of-allah" class="explore-tile">
                <div class="explore-tile-icon">✦</div>
                <h3 class="explore-tile-title">The 99 Names of Allah</h3>
                <p class="explore-tile-desc">
                    The Most Beautiful Names — as recited in the opening of the Dalāʾil.
                </p>
            </a>
            <a href="<?= SITE_URL ?>/names-of-prophet" class="explore-tile">
                <div class="explore-tile-icon">ﷺ</div>
                <h3 class="explore-tile-title">Names of the Prophet ﷺ</h3>
                <p class="explore-tile-desc">
                    201 names of the Beloved ﷺ, each a doorway to knowing him.
                </p>
            </a>
            <a href="<?= SITE_URL ?>/weekly-schedule" class="explore-tile">
                <div class="explore-tile-icon">▦</div>
                <h3 class="explore-tile-title">Weekly Schedule</h3>
                <p class="explore-tile-desc">
                    See the full 8-day cycle at a glance — with your progress.
                </p>
            </a>
        </div>
    </section>

    <!-- ========== CTA ========== -->
    <?php if (!$is_logged_in): ?>
    <section class="cta-strip reveal">
        <h2>Track Your Weekly Recitation</h2>
        <p>
            Follow the traditional cycle, keep your place with bookmarks,
            and track your progress across the week.
        </p>
        <a href="<?= SITE_URL ?>/register" class="btn btn-primary btn-lg">Create Free Account</a>
    </section>
    <?php endif; ?>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>