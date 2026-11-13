<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$page_title = 'Read the Dalāʾil';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
$page_js = [SITE_URL . '/assets/js/main.js'];
require_once dirname(__DIR__) . '/includes/header.php';

$stmt = db()->query('SELECT * FROM chapters WHERE is_active = 1 ORDER BY day_number ASC');
$chapters = $stmt->fetchAll();

$today = (int)date('N');
$slugMap = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];

$is_logged_in = is_logged_in();
$completed = [];
if ($is_logged_in) {
    $stmt = db()->prepare('SELECT chapter_id FROM reading_progress WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    foreach ($stmt->fetchAll() as $row) $completed[(int)$row['chapter_id']] = true;
}
?>

<style>
    .reader-sections { display: flex; flex-direction: column; gap: 2.5rem; }

    .reader-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--c-text-soft);
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin: 0 0 1.25rem;
        display: flex;
        align-items: center;
        gap: .75rem;
    }
    .reader-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, var(--c-border), transparent);
    }

    /* Big feature cards (Intention / Opening / Completion) */
    .feature-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 700px) { .feature-grid { grid-template-columns: repeat(3, 1fr); } }

    .feature-card {
        display: flex;
        flex-direction: column;
        padding: 1.5rem 1.35rem;
        background: linear-gradient(135deg, #fdf9f2 0%, #f5ecdd 100%);
        border: 1px solid var(--c-border-hi);
        border-radius: var(--radius-lg);
        text-decoration: none;
        color: inherit;
        transition: all .2s ease;
        min-height: 180px;
        position: relative;
    }
    .feature-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--c-text-mute);
    }
    .feature-label {
        font-size: .65rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .6rem;
        display: flex;
        align-items: center;
        gap: .35rem;
    }
    .feature-label::before {
        content: '✦';
        color: var(--c-text-mute);
        font-size: .7rem;
    }
    .feature-ar {
        font-family: var(--font-ar);
        font-size: 1.5rem;
        color: var(--c-text-soft);
        margin-bottom: .5rem;
        direction: rtl;
        text-align: right;
        line-height: 1.35;
    }
    .feature-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0 0 .35rem;
        line-height: 1.3;
    }
    .feature-desc {
        font-size: .82rem;
        color: var(--c-text-mute);
        line-height: 1.55;
        margin: 0;
        flex: 1;
    }
    .feature-cta {
        margin-top: .9rem;
        font-size: .82rem;
        font-weight: 600;
        color: var(--c-text-soft);
        display: inline-flex;
        align-items: center;
        gap: .3rem;
    }

    /* Names cards */
    .names-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    @media (max-width: 480px) { .names-grid { grid-template-columns: 1fr; } }
    .names-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.35rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        text-decoration: none;
        color: inherit;
        transition: all .2s ease;
    }
    .names-card:hover {
        border-color: var(--c-border-hi);
        background: #faf7f1;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }
    .names-icon {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ede4d2 0%, #d9ccb3 100%);
        display: grid;
        place-items: center;
        font-size: 1.4rem;
        font-family: var(--font-ar);
        color: var(--c-text-soft);
    }
    .names-body { flex: 1; min-width: 0; }
    .names-count {
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .15rem;
    }
    .names-title {
        font-size: .98rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0;
    }
    .names-sub {
        font-size: .82rem;
        color: var(--c-text-mute);
        margin: .15rem 0 0;
    }

    /* Day cards — grid with completion state */
    .reading-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: .9rem;
    }
    @media (min-width: 640px) { .reading-grid { grid-template-columns: repeat(4, 1fr); } }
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
    .day-card:hover {
        border-color: var(--c-border-hi);
        background: #faf7f1;
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    .day-card.is-done {
        border-left: 4px solid #8fb096;
    }
    .day-check {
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
        font-size: .62rem;
        font-weight: 700;
        border: 1px solid #b9d3bd;
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: center;">
        <div class="arabic-title">دلائل الخيرات</div>
        <p class="subhead">The Complete Reading Journey</p>
        <p class="hero-lead">
            From the opening intention to the closing dua — the full Dalāʾil al-Khayrāt,
            organised as the printed book flows.
        </p>
    </div>

    <div class="reader-sections">

        <!-- ========== SECTION 1: TWO STARTING DUAS ========== -->
        <section class="reveal">
            <h2 class="reader-section-title">Begin Here · The Starting Duas</h2>
            <div class="feature-grid" style="grid-template-columns: 1fr;">
                <a href="<?= SITE_URL ?>/read/intention" class="feature-card">
                    <div class="feature-label">Before You Begin · Step 1</div>
                    <div class="feature-ar">نِيَّةُ الصَّلَاةِ عَلَى النَّبِيِّ ﷺ</div>
                    <h3 class="feature-title">Dua of Intention (Niyyah)</h3>
                    <p class="feature-desc">
                        Make your intention to recite the Dalāʾil for the sake of Allah
                        and out of love for His Prophet ﷺ.
                    </p>
                    <span class="feature-cta">Begin with intention →</span>
                </a>

                <a href="<?= SITE_URL ?>/read/opening" class="feature-card">
                    <div class="feature-label">Before You Begin · Step 2</div>
                    <div class="feature-ar">اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ</div>
                    <h3 class="feature-title">Opening Dua</h3>
                    <p class="feature-desc">
                        The opening supplication — with the recitation of Sūrat al-Ikhlāṣ,
                        al-Falaq, al-Nās, al-Fātiḥah, and other verses.
                    </p>
                    <span class="feature-cta">Open the supplication →</span>
                </a>
            </div>
        </section>

        <!-- ========== SECTION 2: NAMES ========== -->
        <section class="reveal">
            <h2 class="reader-section-title">The Names</h2>
            <div class="names-grid">
                <a href="<?= SITE_URL ?>/names-of-allah" class="names-card">
                    <div class="names-icon">✦</div>
                    <div class="names-body">
                        <div class="names-count">99 Names</div>
                        <h3 class="names-title">Asmāʾ Allāh al-Ḥusnā</h3>
                        <p class="names-sub">The Most Beautiful Names of Allah</p>
                    </div>
                </a>

                <a href="<?= SITE_URL ?>/names-of-prophet" class="names-card">
                    <div class="names-icon">ﷺ</div>
                    <div class="names-body">
                        <div class="names-count">201 Names</div>
                        <h3 class="names-title">Asmāʾ al-Nabī ﷺ</h3>
                        <p class="names-sub">Names of the Prophet Muhammad ﷺ</p>
                    </div>
                </a>
            </div>
        </section>

        <!-- ========== SECTION 3: EIGHT DAYS ========== -->
        <section class="reveal">
            <h2 class="reader-section-title">The Eight Days · Weekly Cycle</h2>

            <?php if (empty($chapters)): ?>
                <div class="reader-empty"><p>No chapters added yet.</p></div>
            <?php else: ?>
                <div class="reading-grid">
                    <?php foreach ($chapters as $ch): ?>
                        <?php 
                        // Skip the Standalone Duas chapter (Day 0)
                        if ((int)$ch['day_number'] === 0) continue; 
                        
                        $dayNum = (int)$ch['day_number'];
                        $isToday = $dayNum === $today || ($dayNum === 8 && $today === 1);
                        $isDone = isset($completed[(int)$ch['id']]);
                        $slug = $slugMap[$dayNum] ?? 'monday';
                        $cardClass = 'day-card';
                        if ($isDone) $cardClass .= ' is-done';
                        ?>
                        <a href="<?= SITE_URL ?>/read/<?= $slug ?><?= $dayNum === 8 ? '?part=8' : '' ?>"
                           class="<?= $cardClass ?>"
                           <?= $isToday && !$isDone ? 'style="border-color:var(--c-border-hi);background:#faf7f1;"' : '' ?>>
                            <?php if ($isDone): ?>
                                <span class="day-check" title="Completed">✓</span>
                            <?php endif; ?>
                            <div class="day-name" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.6px; color:var(--c-text-mute); font-weight:600; margin-bottom:.4rem;">
                                Day <?= $dayNum ?><?= $isToday ? ' · Today' : '' ?>
                            </div>
                            <div class="day-part ar" style="font-size:1.6rem; line-height:1.2; color:var(--c-text-soft); margin-bottom:.35rem;">
                                <?= htmlspecialchars($ch['title_ar']) ?>
                            </div>
                            <div class="day-label" style="font-size:.72rem; color:var(--c-text-faint); line-height:1.3;">
                                <?= htmlspecialchars($ch['title_en']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="note" style="margin-top: 1.5rem;">
                💡 Only the 8 daily sections count toward your reading progress.
                The duas and names are read alongside — they are not counted as "days".
            </div>
        </section>

        <!-- ========== SECTION 4: COMPLETION ========== -->
        <section class="reveal">
            <h2 class="reader-section-title">When You Complete the Cycle</h2>
            <div class="feature-grid" style="grid-template-columns: 1fr;">
                <a href="<?= SITE_URL ?>/read/completion" class="feature-card" style="background: linear-gradient(135deg, #eaf3ec 0%, #dbeadf 100%); border-color: #b9d3bd;">
                    <div class="feature-label">After Finishing · The Closing</div>
                    <div class="feature-ar" style="color: #2f5233;">دُعَاءُ الْخِتَامِ</div>
                    <h3 class="feature-title" style="color: #2f5233;">Dua of Completion</h3>
                    <p class="feature-desc" style="color: #4a7351;">
                        Recited upon completing the entire Dalāʾil — asking Allah to accept
                        the recitation and to bless the Prophet ﷺ and the reader.
                    </p>
                    <span class="feature-cta" style="color: #2f5233;">Read the closing dua →</span>
                </a>
            </div>
        </section>

    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>