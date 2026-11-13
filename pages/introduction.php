<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

$page_title = 'Introduction';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';

$chapters = db()->query('SELECT * FROM chapters WHERE is_active = 1 ORDER BY day_number ASC')->fetchAll();
$slugMap = [1=>'monday',2=>'tuesday',3=>'wednesday',4=>'thursday',5=>'friday',6=>'saturday',7=>'sunday',8=>'monday'];
?>

<style>
    .intro-lead {
        font-size: 1.08rem;
        color: var(--c-text-soft);
        line-height: 1.8;
        margin: 0 0 1rem;
    }

    .adab-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .adab-list li {
        display: flex;
        gap: 1rem;
        padding: 1rem 1.15rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        align-items: flex-start;
    }
    .adab-list li:hover {
        border-color: var(--c-border-hi);
        background: #faf7f1;
    }
    .adab-icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--c-surface-2);
        border: 1px solid var(--c-border);
        display: grid;
        place-items: center;
        font-size: 1rem;
        color: var(--c-text-soft);
    }
    .adab-body { flex: 1; }
    .adab-title {
        font-size: .95rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0 0 .25rem;
    }
    .adab-desc {
        font-size: .88rem;
        color: var(--c-text-mute);
        line-height: 1.6;
        margin: 0;
    }

    .cycle-table {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        overflow: hidden;
        margin: 1.25rem 0;
    }
    .cycle-table table {
        width: 100%;
        border-collapse: collapse;
        font-size: .92rem;
    }
    .cycle-table th {
        background: var(--c-surface-2);
        padding: .75rem 1rem;
        text-align: left;
        font-weight: 600;
        color: var(--c-text-mute);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid var(--c-border);
    }
    .cycle-table td {
        padding: .85rem 1rem;
        border-bottom: 1px solid var(--c-border);
        color: var(--c-text-soft);
    }
    .cycle-table tr:last-child td { border-bottom: 0; }
    .cycle-table tr:hover td { background: var(--c-surface-2); }
    .cycle-table .day-num {
        font-family: var(--font-ar);
        font-size: 1.2rem;
        color: var(--c-text-soft);
        font-weight: 500;
    }
    .cycle-table a {
        color: var(--c-text-soft);
        text-decoration: none;
        font-weight: 500;
    }
    .cycle-table a:hover { text-decoration: underline; }

    .quote-block {
        background: var(--c-surface-2);
        border-left: 4px solid var(--c-border-hi);
        border-radius: var(--radius-sm);
        padding: 1.25rem 1.5rem;
        margin: 1.5rem 0;
        font-style: italic;
        color: var(--c-text-soft);
    }
    .quote-block .quote-author {
        display: block;
        margin-top: .6rem;
        font-style: normal;
        font-weight: 500;
        color: var(--c-text-mute);
        text-align: right;
        font-size: .9rem;
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">مقدمة</div>
        <p class="subhead">An Introduction to the Dalāʾil al-Khayrāt</p>
        <p class="intro-lead">
            The <em>Dalāʾil al-Khayrāt</em> is one of the most beloved devotional
            texts in the Islamic world — a complete manual of blessings upon the
            Prophet Muhammad ﷺ, organized into eight daily sections that form a
            weekly cycle of recitation.
        </p>
        <p class="intro-lead">
            Since the 15th century, this book has been read in mosques, homes, and
            Sufi gatherings from Morocco to Indonesia. It is a text not merely of
            words, but of presence — a discipline of love.
        </p>
    </div>

    <section class="reveal">
        <h2 class="section-title">What is the Dalāʾil?</h2>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            The full title is <strong>Dalāʾil al-Khayrāt wa Shawāriq al-Anwār fī
            Dhikr al-Ṣalāt ʿalā al-Nabī al-Mukhtār</strong> — "Waymarks of Benefits
            and the Brilliant Burst of Lights in the Remembrance of Blessings upon
            the Chosen Prophet ﷺ."
        </p>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            Unlike a theology manual or legal treatise, the <em>Dalāʾil</em> is from
            beginning to end an act of love. It is a sustained meditation on the
            names, attributes, and lights of the Prophet ﷺ — a means of drawing
            closer to Allah through love of His Messenger.
        </p>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            The book opens with praises of Allah and His beautiful names, then
            proceeds through salawat upon the Prophet ﷺ in dozens of forms, closes
            with supplications for oneself and the ummah, and is traditionally
            concluded with a dua of completion once the entire cycle is finished.
        </p>
    </section>

    <section class="reveal">
        <h2 class="section-title">The Eight-Day Cycle</h2>
        <p style="color: var(--c-text-soft); line-height: 1.8; margin-bottom: 1rem;">
            The <em>Dalāʾil</em> is traditionally divided into eight sections, read
            one per day. The cycle begins on <strong>Monday evening</strong> at
            Maghrib (which marks the beginning of Tuesday in the Islamic reckoning,
            but in this practice the Monday part is read first) and closes on the
            <strong>following Monday</strong>.
        </p>

        <div class="cycle-table">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">Day</th>
                        <th>Section</th>
                        <th style="width: 100px;">Read</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($chapters as $ch): ?>
                        <?php
                        $dayNum = (int)$ch['day_number'];
                        $slug = $slugMap[$dayNum] ?? 'monday';
                        $readUrl = SITE_URL . '/read/' . $slug . ($dayNum === 8 ? '?part=8' : '');
                        ?>
                        <tr>
                            <td class="day-num"><?= $dayNum ?></td>
                            <td>
                                <div style="font-weight: 500;"><?= htmlspecialchars($ch['title_en']) ?></div>
                                <div style="font-size: .8rem; color: var(--c-text-mute); margin-top: .15rem;">
                                    <?= htmlspecialchars($ch['description'] ?? '') ?>
                                </div>
                            </td>
                            <td><a href="<?= $readUrl ?>">Open →</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="note">
            💡 <strong>Note:</strong> The eighth section is the shortest and is read on
            the <em>following</em> Monday to close the cycle. Many reciters restart on
            that same day with Part 1, continuing the practice without interruption.
        </div>
    </section>

    <section class="reveal">
        <h2 class="section-title">The Adab of Recitation</h2>
        <p style="color: var(--c-text-soft); line-height: 1.8; margin-bottom: 1.25rem;">
            The scholars of the tradition have outlined a beautiful etiquette for
            reading the <em>Dalāʾil</em>. None of it is obligatory — the text is a
            voluntary devotion — but these practices enhance the quality and
            presence of the recitation.
        </p>

        <ul class="adab-list">
            <li>
                <div class="adab-icon">💧</div>
                <div class="adab-body">
                    <h3 class="adab-title">Purity of Body & Place</h3>
                    <p class="adab-desc">Be in a state of ritual purity (wudū') when possible, and choose a clean, quiet space.</p>
                </div>
            </li>
            <li>
                <div class="adab-icon">🧭</div>
                <div class="adab-body">
                    <h3 class="adab-title">Facing the Qibla</h3>
                    <p class="adab-desc">Sit facing the direction of prayer if you can, as a sign of orientation toward the sacred.</p>
                </div>
            </li>
            <li>
                <div class="adab-icon">🤲</div>
                <div class="adab-body">
                    <h3 class="adab-title">Presence of Heart</h3>
                    <p class="adab-desc">Recite with awareness of meaning — not merely moving the tongue, but engaging the heart with the words.</p>
                </div>
            </li>
            <li>
                <div class="adab-icon">📿</div>
                <div class="adab-body">
                    <h3 class="adab-title">Consistency Over Quantity</h3>
                    <p class="adab-desc">A small daily portion, read with presence, is better than an occasional large amount read distractedly.</p>
                </div>
            </li>
            <li>
                <div class="adab-icon">✨</div>
                <div class="adab-body">
                    <h3 class="adab-title">Begin & End with Salawat</h3>
                    <p class="adab-desc">Start with <em>Bismillāh</em>, praise of Allah, and at least one salawat. Close with a duʿā' for yourself, your family, and the ummah.</p>
                </div>
            </li>
            <li>
                <div class="adab-icon">🎁</div>
                <div class="adab-body">
                    <h3 class="adab-title">Offer the Reward</h3>
                    <p class="adab-desc">When you complete the entire book, tradition encourages offering the reward (thawāb) of your recitation as a gift to the Prophet ﷺ, to Imam al-Jazuli, and to your loved ones.</p>
                </div>
            </li>
        </ul>
    </section>

    <section class="reveal">
        <h2 class="section-title">Transmission & Reception</h2>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            The <em>Dalāʾil</em> was transmitted through the Shadhili order, then
            spread widely through the Jazuliyya branch that al-Jazuli's successors
            established. Its chains of transmission (<em>isnād</em>) have been
            preserved in the manuscript tradition, connecting modern reciters back
            to the author himself.
        </p>

        <div class="quote-block">
            "The Dalāʾil has been accepted by the ummah in a way that few books
            have. Its recitation is a means of light, protection, and nearness
            to the Prophet ﷺ."
            <span class="quote-author">— Traditional commentary on the text</span>
        </div>

        <p style="color: var(--c-text-soft); line-height: 1.8;">
            Manuscripts survive in astonishing numbers — from the great libraries
            of Fez, Marrakesh, Cairo, Istanbul, and the Hijaz, to smaller
            collections across West Africa and the Indian Ocean. Many are
            illuminated with gold, lapis lazuli, and calligraphic masterpieces
            that rival any art form in the Islamic tradition.
        </p>
    </section>

    <section class="cta-strip reveal">
        <h2>Begin Your Weekly Practice</h2>
        <p>Follow the eight-day cycle and keep your place with bookmarks and progress tracking.</p>
        <a href="<?= SITE_URL ?>/weekly-schedule" class="btn btn-primary btn-lg">View Schedule</a>
    </section>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>