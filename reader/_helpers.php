<?php
/**
 * Shared helpers for reader pages.
 */

if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

/**
 * Load a chapter by day number (1..8) with its passages.
 */
function load_day(int $day): ?array {
    $stmt = db()->prepare('SELECT * FROM chapters WHERE day_number = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$day]);
    $chapter = $stmt->fetch();
    if (!$chapter) return null;

    $stmt = db()->prepare(
        "SELECT * FROM passages
         WHERE chapter_id = ?
         ORDER BY sort_order ASC"
    );
    $stmt->execute([$chapter['id']]);
    $chapter['passages'] = $stmt->fetchAll();
    return $chapter;
}

/**
 * Load the standalone duas (Intention + Opening).
 * These appear at the top of Day 1 ONLY.
 */
function load_universal_duas(): array {
    $stmt = db()->prepare(
        "SELECT * FROM passages
         WHERE section_label IN ('Dua of Intention', 'Opening Dua')
         ORDER BY sort_order ASC"
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Return the previous and next day numbers for the cycle.
 */
function cycle_neighbours(int $day): array {
    $prev = $day === 1 ? 8 : $day - 1;
    $next = $day === 8 ? 1 : $day + 1;
    return [$prev, $next];
}

/**
 * Human slug for day number.
 */
function day_slug(int $n): string {
    $map = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];
    return $map[$n] ?? 'monday';
}

/**
 * Render a single day reader with TOC, share, print.
 */
function render_day(int $day, string $day_label): void {
    $chapter = load_day($day);

    // Universal duas only on Day 1
    $universalDuas = ($day === 1) ? load_universal_duas() : [];

    $page_title = $day_label . ' · Reader';
    $page_css = [
        SITE_URL . '/assets/css/style.css',
        SITE_URL . '/assets/css/responsive.css',
        SITE_URL . '/assets/css/reader.css',
    ];
    $page_js = [SITE_URL . '/assets/js/reader.js'];

    require_once dirname(__DIR__) . '/includes/header.php';

    [$prev, $next] = cycle_neighbours($day);
    $is_logged_in = is_logged_in();

    // Smart navigation
    if ($day === 1) {
        $prevUrl   = SITE_URL . '/read/opening';
        $prevLabel = 'Opening Dua';
    } else {
        $prevUrl   = SITE_URL . '/read/' . day_slug($prev);
        $prevLabel = 'Day ' . $prev;
    }
    if ($day === 8) {
        $nextUrl   = SITE_URL . '/read/completion';
        $nextLabel = 'Dua of Completion';
    } else {
        $nextUrl   = SITE_URL . '/read/' . day_slug($next);
        $nextLabel = 'Day ' . $next;
    }

    // Load user's bookmarks
    $bookmarkedIds = [];
    if ($is_logged_in && $chapter) {
        $stmt = db()->prepare('SELECT passage_id FROM bookmarks WHERE user_id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        foreach ($stmt->fetchAll() as $row) {
            $bookmarkedIds[(int)$row['passage_id']] = true;
        }
    }

    // Compute TOC items
    $tocItems = [];
    if ($chapter && !empty($chapter['passages'])) {
        foreach ($chapter['passages'] as $i => $p) {
            if (!empty($p['section_label'])) {
                $tocItems[] = [
                    'id'    => 'passage-' . (int)$p['id'],
                    'label' => $p['section_label'],
                    'num'   => $i + 1,
                ];
            }
        }
    }
    ?>

    <script>
        window.SITE_URL = <?= json_encode(SITE_URL) ?>;
        window.CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
    </script>

    <div class="reader-layout">

        <?php if (!empty($tocItems)): ?>
        <aside class="reader-toc" id="readerToc">
            <button class="reader-toc-toggle" id="readerTocToggle" aria-expanded="false">
                <span>📑 Contents</span>
                <span class="arrow">▾</span>
            </button>
            <div class="reader-toc-body" id="readerTocBody">
                <h4 class="reader-toc-title">On this page</h4>
                <nav>
                    <?php foreach ($tocItems as $item): ?>
                        <a href="#<?= htmlspecialchars($item['id']) ?>" class="reader-toc-link">
                            <span class="reader-toc-num"><?= (int)$item['num'] ?></span>
                            <span class="reader-toc-label"><?= htmlspecialchars($item['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <div class="reader-toc-actions">
                    <button class="btn reader-toc-btn" id="printReader" type="button">🖨 Print</button>
                    <button class="btn reader-toc-btn" id="shareReader" type="button">🔗 Share</button>
                </div>
            </div>
        </aside>
        <?php endif; ?>

        <div class="reader-wrap" data-font-size="md">

            <div class="reader-header">
                <div class="reader-eyebrow">Day <?= $day ?> of 8 · <?= htmlspecialchars($day_label) ?></div>
                <div class="reader-title-ar ar"><?= htmlspecialchars($chapter['title_ar'] ?? '') ?></div>
                <h1 class="reader-title-en"><?= htmlspecialchars($chapter['title_en'] ?? '') ?></h1>
                <p class="reader-desc"><?= htmlspecialchars($chapter['description'] ?? '') ?></p>
            </div>

            <div class="reader-controls">
                <button class="btn" data-font-size="sm" type="button">A</button>
                <button class="btn" data-font-size="md" type="button">A</button>
                <button class="btn" data-font-size="lg" type="button">A</button>
                <button class="btn" data-font-size="xl" type="button">A</button>
            </div>

            <?php if ($day === 1 && !empty($universalDuas)): ?>
                <div class="universal-duas" style="margin-bottom: 2rem;">
                    <?php foreach ($universalDuas as $ud): ?>
                        <article class="passage universal-dua" id="passage-<?= (int)$ud['id'] ?>" style="background: #fdf9f2; border-color: var(--c-border-hi);">
                            <div class="passage-title">
                                <span><?= htmlspecialchars($ud['section_label']) ?></span>
                                <span class="passage-number" style="font-size: .72rem; letter-spacing: 1px; color: var(--c-text-faint);">BEFORE YOU BEGIN</span>
                            </div>
                            <div class="passage-arabic ar" style="white-space: normal; line-height: 2.2;">
                                <?= nl2br(htmlspecialchars($ud['arabic_text'])) ?>
                            </div>
                            <?php if (!empty($ud['translation'])): ?>
                                <div class="passage-translation" style="white-space: normal; line-height: 1.8;">"<?= nl2br(htmlspecialchars($ud['translation'])) ?>"</div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!$chapter || empty($chapter['passages'])): ?>
                <div class="reader-empty">
                    <p>No passages have been added for this day yet.</p>
                </div>
            <?php else: ?>

                <?php foreach ($chapter['passages'] as $i => $p): ?>
                    <?php $isBm = isset($bookmarkedIds[(int)$p['id']]); ?>
                    <article class="passage<?= $isBm ? ' is-bookmarked' : '' ?>" id="passage-<?= (int)$p['id'] ?>">
                        <div class="passage-title">
                            <span><?= htmlspecialchars($p['title_en'] ?: ($p['section_label'] ?: '')) ?></span>
                            <span class="passage-number ar"><?= $i + 1 ?></span>
                        </div>

                        <div class="passage-arabic ar">
                            <?= nl2br(htmlspecialchars($p['arabic_text'])) ?>
                        </div>

                        <?php if (!empty($p['transliteration'])): ?>
                            <div class="passage-translit"><?= htmlspecialchars($p['transliteration']) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($p['translation'])): ?>
                            <div class="passage-translation">"<?= nl2br(htmlspecialchars($p['translation'])) ?>"</div>
                        <?php endif; ?>

                        <div class="passage-actions">
                            <?php if ($is_logged_in): ?>
                                <button type="button"
                                        class="btn <?= $isBm ? 'bookmarked' : '' ?>"
                                        data-bookmark="<?= (int)$p['id'] ?>">
                                    <?= $isBm ? '★ Bookmarked' : '☆ Bookmark' ?>
                                </button>
                            <?php else: ?>
                                <a href="<?= SITE_URL ?>/login" class="btn">Log in to bookmark</a>
                            <?php endif; ?>
                            <button type="button"
                                    class="btn"
                                    data-share-passage="<?= (int)$p['id'] ?>"
                                    data-share-title="<?= htmlspecialchars($p['title_en'] ?: ($p['section_label'] ?: 'Passage')) ?>">
                                🔗 Share
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>

            <?php endif; ?>

            <?php if ($is_logged_in && $chapter): ?>
                <div style="text-align: center; margin: 2rem 0;">
                    <button id="markRead" class="btn btn-primary" data-chapter="<?= (int)$chapter['id'] ?>" type="button">
                        Mark Day as Read
                    </button>
                </div>
            <?php endif; ?>

            <nav class="day-nav" aria-label="Day navigation">
                <a href="<?= htmlspecialchars($prevUrl) ?>" class="prev">
                    <span class="day-nav-label">← Previous</span>
                    <span class="day-nav-title"><?= htmlspecialchars($prevLabel) ?></span>
                </a>
                <a href="<?= htmlspecialchars($nextUrl) ?>" class="next">
                    <span class="day-nav-label">Next →</span>
                    <span class="day-nav-title"><?= htmlspecialchars($nextLabel) ?></span>
                </a>
            </nav>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="<?= SITE_URL ?>/read" class="btn">All Days</a>
            </div>

        </div>

    </div>

    <?php
    require_once dirname(__DIR__) . '/includes/footer.php';
}

/**
 * Render a standalone dua page (Intention, Opening, Completion, etc.)
 */
function render_standalone_dua(string $section_label, string $page_title, string $subtitle): void {
    $stmt = db()->prepare('SELECT * FROM passages WHERE section_label = ? LIMIT 1');
    $stmt->execute([$section_label]);
    $dua = $stmt->fetch();

    $nav_map = [
        'Dua of Intention'  => [
            'prev' => [SITE_URL . '/read',           '← Back to Reader'],
            'next' => [SITE_URL . '/read/opening',   'Opening Dua →'],
        ],
        'Opening Dua' => [
            'prev' => [SITE_URL . '/read/intention', '← Intention'],
            'next' => [SITE_URL . '/read/monday',    'Begin Day 1 →'],
        ],
        'Dua of Completion' => [
            'prev' => [SITE_URL . '/read/sunday',    '← Day 7'],
            'next' => [SITE_URL . '/read',           'Restart Cycle →'],
        ],
    ];
    $nav = $nav_map[$section_label] ?? [
        'prev' => [SITE_URL . '/read', '← Back to Reader'],
        'next' => [SITE_URL . '/read', 'Reader →'],
    ];

    $page_css = [
        SITE_URL . '/assets/css/style.css',
        SITE_URL . '/assets/css/responsive.css',
        SITE_URL . '/assets/css/reader.css',
    ];
    $page_js = [SITE_URL . '/assets/js/reader.js'];

    require_once dirname(__DIR__) . '/includes/header.php';
    ?>

    <script>
        window.SITE_URL = <?= json_encode(SITE_URL) ?>;
        window.CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
    </script>

    <div class="reader-wrap" data-font-size="md" style="padding-top: 2rem;">

        <div class="reader-header">
            <div class="reader-eyebrow">Standalone Dua · Not counted in daily progress</div>
            <h1 class="reader-title-en"><?= htmlspecialchars($page_title) ?></h1>
            <p class="reader-desc"><?= htmlspecialchars($subtitle) ?></p>
        </div>

        <div class="reader-controls">
            <button class="btn" data-font-size="sm" type="button">A</button>
            <button class="btn" data-font-size="md" type="button">A</button>
            <button class="btn" data-font-size="lg" type="button">A</button>
            <button class="btn" data-font-size="xl" type="button">A</button>
        </div>

        <?php if (!$dua): ?>
            <div class="reader-empty">
                <p>This dua has not been added to the database yet.</p>
            </div>
        <?php else: ?>
            <article class="passage" style="background: #fdf9f2; border-color: var(--c-border-hi);">
                <div class="passage-title">
                    <span><?= htmlspecialchars($dua['section_label']) ?></span>
                    <span class="passage-number" style="font-size: .72rem; letter-spacing: 1px; color: var(--c-text-faint);">STANDALONE</span>
                </div>
                <div class="passage-arabic ar" style="white-space: normal; line-height: 2.2;">
                    <?= nl2br(htmlspecialchars($dua['arabic_text'])) ?>
                </div>
                <?php if (!empty($dua['translation'])): ?>
                    <div class="passage-translation" style="white-space: normal; line-height: 1.85;">
                        "<?= nl2br(htmlspecialchars($dua['translation'])) ?>"
                    </div>
                <?php endif; ?>
            </article>
        <?php endif; ?>

        <div style="display: flex; gap: .75rem; flex-wrap: wrap; justify-content: center; margin: 2rem 0;">
            <a href="<?= htmlspecialchars($nav['prev'][0]) ?>" class="btn"><?= htmlspecialchars($nav['prev'][1]) ?></a>
            <a href="<?= htmlspecialchars($nav['next'][0]) ?>" class="btn btn-primary"><?= htmlspecialchars($nav['next'][1]) ?></a>
        </div>

        <div class="note" style="margin-top: 1.5rem; text-align: center; font-size: .85rem;">
            This dua appears at the top of every daily reading. Reading it here doesn't affect your day count.
        </div>

    </div>

    <?php
    require_once dirname(__DIR__) . '/includes/footer.php';
}