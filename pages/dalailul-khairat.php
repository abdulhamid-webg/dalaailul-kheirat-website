<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

$page_title = 'The Book · Dalāʾil al-Khayrāt';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .content-section {
        margin: 2.5rem 0;
    }
    .content-section h2 {
        font-size: clamp(1.3rem, 3vw, 1.7rem);
        font-weight: 500;
        color: #3d3529;
        margin: 0 0 1rem;
    }
    .content-section p {
        color: var(--c-text-soft);
        line-height: 1.8;
        margin: 0 0 1rem;
    }

    .structure-list {
        display: flex;
        flex-direction: column;
        gap: .75rem;
        margin: 1.25rem 0;
    }
    .structure-item {
        display: flex;
        gap: 1rem;
        padding: 1.1rem 1.25rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        align-items: flex-start;
    }
    .structure-num {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--c-text-soft);
        color: #fdfaf5;
        display: grid;
        place-items: center;
        font-family: var(--font-ar);
        font-size: 1rem;
        font-weight: 600;
    }
    .structure-body { flex: 1; }
    .structure-title {
        font-size: .95rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0 0 .2rem;
    }
    .structure-desc {
        font-size: .87rem;
        color: var(--c-text-mute);
        line-height: 1.55;
        margin: 0;
    }

    .manuscript-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        margin: 1.5rem 0;
    }
    @media (min-width: 640px) {
        .manuscript-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 900px) {
        .manuscript-grid { grid-template-columns: repeat(3, 1fr); }
    }
    .manuscript-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1.25rem 1.35rem;
    }
    .manuscript-region {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin-bottom: .35rem;
    }
    .manuscript-title {
        font-size: 1rem;
        font-weight: 500;
        color: var(--c-text-soft);
        margin: 0 0 .5rem;
    }
    .manuscript-desc {
        font-size: .85rem;
        color: var(--c-text-mute);
        line-height: 1.55;
        margin: 0;
    }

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
        <div class="arabic-title" style="text-align: center;">دلائل الخيرات</div>
        <p class="subhead">The Book · A Deep Dive</p>
        <p style="font-size: 1.08rem; color: var(--c-text-soft); line-height: 1.8; margin-bottom: 1rem;">
            The <em>Dalāʾil al-Khayrāt</em> — full title <strong>Dalāʾil al-Khayrāt
            wa Shawāriq al-Anwār fī Dhikr al-Ṣalāt ʿalā al-Nabī al-Mukhtār</strong> —
            is one of the most widely copied, illuminated, and recited books in the
            Islamic world.
        </p>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            This page introduces its structure, its manuscript tradition, and the
            scholarly work it has inspired over six centuries.
        </p>
    </div>

    <section class="content-section reveal">
        <h2>Structure of the Book</h2>
        <p>
            The <em>Dalāʾil</em> opens with praises of Allah and an enumeration of
            His beautiful names, then proceeds through salawat upon the Prophet ﷺ in
            eight daily sections. Each section follows a similar pattern:
        </p>

        <div class="structure-list">
            <div class="structure-item">
                <div class="structure-num">١</div>
                <div class="structure-body">
                    <h3 class="structure-title">Opening Praises</h3>
                    <p class="structure-desc">
                        The section begins with <em>Bismillāh</em>, praise of Allah, and affirmation of
                        His oneness — grounding the recitation in tawhid before anything else.
                    </p>
                </div>
            </div>
            <div class="structure-item">
                <div class="structure-num">٢</div>
                <div class="structure-body">
                    <h3 class="structure-title">Salawat on the Prophet ﷺ</h3>
                    <p class="structure-desc">
                        The bulk of each section is a series of salawat — invoking blessings on the
                        Prophet ﷺ through a variety of forms, some short, some extended.
                    </p>
                </div>
            </div>
            <div class="structure-item">
                <div class="structure-num">٣</div>
                <div class="structure-body">
                    <h3 class="structure-title">The Names & Attributes</h3>
                    <p class="structure-desc">
                        A characteristic feature of the Dalāʾil is its love of enumerating the names
                        and noble qualities of the Prophet ﷺ — praising him through each.
                    </p>
                </div>
            </div>
            <div class="structure-item">
                <div class="structure-num">٤</div>
                <div class="structure-body">
                    <h3 class="structure-title">Closing Supplications</h3>
                    <p class="structure-desc">
                        Each section closes with duas for oneself, family, teachers, the ummah,
                        and the Prophet's family and companions.
                    </p>
                </div>
            </div>
        </div>

        <p>
            The eighth section is deliberately brief — it is read on the following
            Monday to close the cycle, and many reciters then immediately restart
            with Part 1, continuing the practice without interruption.
        </p>
    </section>

    <section class="content-section reveal">
        <h2>The Manuscript Tradition</h2>
        <p>
            Because the <em>Dalāʾil</em> was intended for daily devotional use, and
            because of the immense love Muslims held for it, the text was copied in
            unprecedented numbers. Illuminated copies became prized possessions —
            commissioned by sultans, scholars, and wealthy merchants as acts of
            piety and as family heirlooms.
        </p>

        <div class="manuscript-grid">
            <div class="manuscript-card">
                <div class="manuscript-region">Morocco</div>
                <h3 class="manuscript-title">Geometric Illumination</h3>
                <p class="manuscript-desc">
                    Deep green and lapis borders with golden arabesques, often framing
                    the page in a "carpet" layout that echoes the layout of a mosque's mihrab.
                </p>
            </div>
            <div class="manuscript-card">
                <div class="manuscript-region">Ottoman Turkey</div>
                <h3 class="manuscript-title">Floral Gilding</h3>
                <p class="manuscript-desc">
                    Delicate floral motifs in gold, rose, and turquoise — often
                    accompanied by illuminated chapter headings and marginal rosettes.
                </p>
            </div>
            <div class="manuscript-card">
                <div class="manuscript-region">Egypt</div>
                <h3 class="manuscript-title">Bold Calligraphy</h3>
                <p class="manuscript-desc">
                    Strong naskh and thuluth scripts, often with red and gold accents
                    marking salawat breaks and section divisions.
                </p>
            </div>
            <div class="manuscript-card">
                <div class="manuscript-region">India</div>
                <h3 class="manuscript-title">Mughal Miniatures</h3>
                <p class="manuscript-desc">
                    Arabesque borders and miniature paintings depicting the sacred
                    sites of Mecca and Medina, often accompanying the opening pages.
                </p>
            </div>
            <div class="manuscript-card">
                <div class="manuscript-region">Southeast Asia</div>
                <h3 class="manuscript-title">Regional Adaptations</h3>
                <p class="manuscript-desc">
                    Palm-leaf and paper traditions with distinctive regional scripts —
                    evidence of the text's global reach.
                </p>
            </div>
            <div class="manuscript-card">
                <div class="manuscript-region">West Africa</div>
                <h3 class="manuscript-title">Saharan Scripts</h3>
                <p class="manuscript-desc">
                    Copies in the Saharan hands, often small enough to carry on
                    journeys, showing the text's role in daily life.
                </p>
            </div>
        </div>
    </section>

    <section class="content-section reveal">
        <h2>The Names of the Prophet ﷺ</h2>
        <p>
            A distinctive feature of the <em>Dalāʾil</em> is its extensive
            enumeration of the names and attributes of the Prophet ﷺ — some
            classical accounts list over 200. Each name is a window into a facet
            of his character:
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: .75rem; margin: 1.25rem 0;">
            <?php
            $sampleNames = [
                ['ar' => 'أَحْمَد', 'en' => 'Aḥmad', 'meaning' => 'The Most Praiseworthy'],
                ['ar' => 'مَحْمُود', 'en' => 'Maḥmūd', 'meaning' => 'The Praised'],
                ['ar' => 'طَهَا', 'en' => 'Ṭāhā', 'meaning' => 'Ṭā-Hā'],
                ['ar' => 'يَاسِين', 'en' => 'Yāsīn', 'meaning' => 'Yā-Sīn'],
                ['ar' => 'الْمُصْطَفَى', 'en' => 'Al-Muṣṭafā', 'meaning' => 'The Chosen'],
                ['ar' => 'حَبِيبُ اللَّه', 'en' => 'Ḥabībullāh', 'meaning' => 'Beloved of Allah'],
            ];
            foreach ($sampleNames as $n):
            ?>
                <div style="background: var(--c-surface-2); border: 1px solid var(--c-border); border-radius: var(--radius-sm); padding: 1rem; text-align: center;">
                    <div class="ar" style="font-family: var(--font-ar); font-size: 1.3rem; color: var(--c-text-soft); margin-bottom: .35rem;"><?= $n['ar'] ?></div>
                    <div style="font-size: .85rem; font-weight: 500; color: var(--c-text-soft);"><?= $n['en'] ?></div>
                    <div style="font-size: .78rem; color: var(--c-text-mute); font-style: italic; margin-top: .2rem;"><?= $n['meaning'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <p style="text-align: center;">
            <a href="<?= SITE_URL ?>/names-of-prophet" class="btn">See All 201 Names →</a>
        </p>

        <p style="margin-top: 1.5rem;">
            Reciting these names with their blessings is considered a means of
            drawing closer to the Prophet ﷺ — not just in knowledge but in love
            and spiritual state.
        </p>
    </section>

    <section class="content-section reveal">
        <h2>Commentaries & Translations</h2>
        <p>
            Over the centuries, scholars from across the Muslim world have written
            commentaries on the <em>Dalāʾil</em>, explaining its prayers, its chains
            of transmission, and its spiritual significance. Notable works include:
        </p>

        <ul style="padding-left: 1.5rem; line-height: 2; color: var(--c-text-soft);">
            <li><em>Ithaf al-Sada al-Muttaqin</em> — Imam al-Zabidi (d. 1791)</li>
            <li><em>Manhaj al-Saʿadat</em> — Sidi Abdelmajid al-Sharnubi</li>
            <li><em>Mataliʿ al-Masarrat bi-Jalaʾ Dalāʾil al-Khayrat</em> — Sidi Muhammad al-Mahdi al-Fasi</li>
            <li>Commentaries by the Jazuliyya order's later masters</li>
            <li>Modern translations into English, French, and other languages</li>
        </ul>

        <div class="quote-block">
            "The Dalāʾil has been blessed with a level of acceptance that few books
            in our tradition have known. Its recitation brings light, protection,
            and nearness to the Prophet ﷺ."
            <span class="quote-author">— Imam al-Zabidi, <em>Ithaf al-Sada al-Muttaqin</em></span>
        </div>
    </section>

    <section class="content-section reveal">
        <h2>The Text Today</h2>
        <p>
            The <em>Dalāʾil al-Khayrāt</em> continues to be recited daily across the
            Muslim world — in mosques, homes, and Sufi gatherings. In Morocco, it
            holds a special place in the national religious tradition. Digital
            editions, mobile apps, and this website extend the tradition to new
            generations.
        </p>
        <p>
            To read the <em>Dalāʾil</em> is to enter a living chain of devotion that
            stretches back over five hundred years — to a scholar in Fez who
            compiled prayers of love for the Prophet ﷺ, and to every reciter who
            has carried those prayers forward to today.
        </p>
    </section>

    <section class="cta-strip reveal">
        <h2>Begin the Cycle</h2>
        <p>Read the eight daily parts online, with translations, bookmarks, and progress tracking.</p>
        <a href="<?= SITE_URL ?>/read" class="btn btn-primary btn-lg">Start Reading</a>
    </section>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>