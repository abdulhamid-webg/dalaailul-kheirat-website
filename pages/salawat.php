<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

$salawat = [
    // --- Category: Foundational ---
    [
        'category' => 'Foundational',
        'title'    => 'The Simple Blessing',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ وَعَلَى آلِ سَيِّدِنَا مُحَمَّدٍ',
        'translit' => 'Allāhumma ṣalli ʿalā sayyidinā Muḥammadin wa ʿalā āli sayyidinā Muḥammad',
        'meaning'  => 'O Allah, send blessings upon our master Muhammad and upon the family of our master Muhammad.',
        'note'     => 'The most universal form — recited throughout the Dalāʾil.',
    ],
    [
        'category' => 'Foundational',
        'title'    => 'The Ibrahimic Blessing',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّدٍ وَعَلَى آلِ مُحَمَّدٍ كَمَا صَلَّيْتَ عَلَى إِبْرَاهِيمَ وَعَلَى آلِ إِبْرَاهِيمَ إِنَّكَ حَمِيدٌ مَجِيدٌ',
        'translit' => 'Allāhumma ṣalli ʿalā Muḥammadin wa ʿalā āli Muḥammadin kamā ṣallayta ʿalā Ibrāhīma wa ʿalā āli Ibrāhīm, innaka Ḥamīdun Majīd',
        'meaning'  => 'O Allah, send blessings upon Muhammad and upon the family of Muhammad, as You sent blessings upon Ibrahim and upon the family of Ibrahim. Truly You are Praiseworthy, Glorious.',
        'note'     => 'The classical ṣalāt recited in the tashahhud of every prayer.',
    ],

    // --- Category: Light & Illumination ---
    [
        'category' => 'Light & Illumination',
        'title'    => 'The Blessing of Light',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ بِعَدَدِ مَا ذَكَرَهُ الذَّاكِرُونَ',
        'translit' => 'Allāhumma ṣalli ʿalā sayyidinā Muḥammadin biʿadadi mā dhakarahu al-dhākirūn',
        'meaning'  => 'O Allah, bless our master Muhammad as many times as those who remember him do so.',
        'note'     => 'A prayer of abundance — blessings equal to the remembrance of all creation.',
    ],
    [
        'category' => 'Light & Illumination',
        'title'    => 'The Prayer of Nūr',
        'arabic'   => 'اللَّهُمَّ صَلِّ وَسَلِّمْ عَلَى سَيِّدِنَا مُحَمَّدٍ النُّورِ الذَّاتِيِّ وَالسِّرِّ السَّارِي فِي سَائِرِ الْأَسْمَاءِ وَالصِّفَاتِ',
        'translit' => 'Allāhumma ṣalli wa sallim ʿalā sayyidinā Muḥammadin al-nūr al-dhātī wa al-sirr al-sārī fī sāʾir al-asmāʾ wa al-ṣifāt',
        'meaning'  => 'O Allah, send blessings and peace upon our master Muhammad — the essential light and the flowing secret through all names and attributes.',
        'note'     => 'A deeply mystical prayer expressing the metaphysical reality of the Prophet ﷺ.',
    ],

    // --- Category: The Prophetic Names ---
    [
        'category' => 'The Prophetic Names',
        'title'    => 'The Unlettered Prophet',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى النَّبِيِّ الْأُمِّيِّ وَعَلَى آلِهِ وَصَحْبِهِ وَسَلِّمْ',
        'translit' => 'Allāhumma ṣalli ʿalā al-nabī al-ummī wa ʿalā ālihi wa ṣaḥbihi wa sallim',
        'meaning'  => 'O Allah, send blessings and peace upon the unlettered Prophet, his family, and his companions.',
        'note'     => 'Reminding us of the miracle of an unlettered man receiving the Qur\'an.',
    ],
    [
        'category' => 'The Prophetic Names',
        'title'    => 'The Chosen One',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى الْمُصْطَفَى الْمُخْتَارِ سَيِّدِنَا مُحَمَّدٍ',
        'translit' => 'Allāhumma ṣalli ʿalā al-muṣṭafā al-mukhtār sayyidinā Muḥammad',
        'meaning'  => 'O Allah, bless the Chosen and Selected One, our master Muhammad.',
        'note'     => 'A salawat invoking two names from the 201 names of the Prophet ﷺ.',
    ],
    [
        'category' => 'The Prophetic Names',
        'title'    => 'The Beloved of Allah',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى حَبِيبِكَ وَصَفِيِّكَ سَيِّدِنَا مُحَمَّدٍ',
        'translit' => 'Allāhumma ṣalli ʿalā ḥabībika wa ṣafiyyika sayyidinā Muḥammad',
        'meaning'  => 'O Allah, bless Your beloved and Your chosen one, our master Muhammad.',
        'note'     => 'A salawat invoking the nearness and rank of the Prophet ﷺ with His Lord.',
    ],

    // --- Category: For the Ummah ---
    [
        'category' => 'For the Ummah',
        'title'    => 'The Prayer for Intercession',
        'arabic'   => 'اللَّهُمَّ ارْزُقْنَا شَفَاعَةَ سَيِّدِنَا مُحَمَّدٍ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ',
        'translit' => 'Allāhumma urzuqnā shafāʿata sayyidinā Muḥammadin ṣallā Allāhu ʿalayhi wa sallam',
        'meaning'  => 'O Allah, grant us the intercession of our master Muhammad ﷺ.',
        'note'     => 'Asking for the Prophet\'s intercession on the Day of Judgement.',
    ],
    [
        'category' => 'For the Ummah',
        'title'    => 'The Prayer for Forgiveness',
        'arabic'   => 'اللَّهُمَّ اغْفِرْ لِي وَلِوَالِدَيَّ وَلِمَشَايِخِي وَلِجَمِيعِ الْمُسْلِمِينَ',
        'translit' => 'Allāhummaghfir lī wa liwālidayya wa limashāyikhī wa lijamīʿ al-muslimīn',
        'meaning'  => 'O Allah, forgive me, my parents, my teachers, and all the Muslims.',
        'note'     => 'A prayer for family and the broader community — often recited at the end of a section.',
    ],

    // --- Category: The Heart ---
    [
        'category' => 'The Heart',
        'title'    => 'The Prayer of Love',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ حَتَّى تُورِثَنِي مِنْهُ مَحَبَّةً تُرْضِيكَ عَنِّي',
        'translit' => 'Allāhumma ṣalli ʿalā sayyidinā Muḥammadin ḥattā tūrithanī minhu maḥabbatan turḍīka ʿannī',
        'meaning'  => 'O Allah, bless our master Muhammad until you grant me, through him, a love that pleases You with me.',
        'note'     => 'A prayer for the transformation of the heart through love of the Prophet ﷺ.',
    ],
    [
        'category' => 'The Heart',
        'title'    => 'The Prayer of Steadfastness',
        'arabic'   => 'اللَّهُمَّ ثَبِّتْنِي عَلَى حُبِّكَ وَحُبِّ نَبِيِّكَ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ',
        'translit' => 'Allāhumma thabbitnī ʿalā ḥubbika wa ḥubbi nabiyyika ṣallā Allāhu ʿalayhi wa sallam',
        'meaning'  => 'O Allah, make me firm in Your love and in the love of Your Prophet ﷺ.',
        'note'     => 'A prayer for constancy in the spiritual path.',
    ],

    // --- Category: Light in the Heart ---
    [
        'category' => 'Light in the Heart',
        'title'    => 'The Prayer of Light',
        'arabic'   => 'اللَّهُمَّ اجْعَلْ فِي قَلْبِي نُورًا وَفِي سَمْعِي نُورًا وَفِي بَصَرِي نُورًا',
        'translit' => 'Allāhumma ijʿal fī qalbī nūran wa fī samʿī nūran wa fī baṣarī nūran',
        'meaning'  => 'O Allah, place light in my heart, light in my hearing, and light in my sight.',
        'note'     => 'A prayer for spiritual illumination through every sense.',
    ],

    // --- Category: Acceptance ---
    [
        'category' => 'Acceptance',
        'title'    => 'The Prayer of Acceptance',
        'arabic'   => 'اللَّهُمَّ تَقَبَّلْ مِنَّا صَلَاتَنَا وَدُعَاءَنَا وَاجْعَلْهُ خَالِصًا لِوَجْهِكَ الْكَرِيمِ',
        'translit' => 'Allāhumma taqabbal minnā ṣalātanā wa duʿāʾanā wajʿalhu khāliṣan liwajhika al-karīm',
        'meaning'  => 'O Allah, accept from us our prayers and our supplications, and make them purely for Your noble face.',
        'note'     => 'A prayer for sincerity and acceptance.',
    ],

    // --- Category: The Beloved's Family ---
    [
        'category' => 'The Prophet\'s Family',
        'title'    => 'The Blessing on the Family',
        'arabic'   => 'اللَّهُمَّ صَلِّ عَلَى سَيِّدِنَا مُحَمَّدٍ وَعَلَى أَهْلِ بَيْتِهِ الطَّاهِرِينَ',
        'translit' => 'Allāhumma ṣalli ʿalā sayyidinā Muḥammadin wa ʿalā ahli baytihi al-ṭāhirīn',
        'meaning'  => 'O Allah, bless our master Muhammad and his purified household.',
        'note'     => 'A prayer including the Prophet\'s family — a practice of the tradition.',
    ],
];

// Group by category
$grouped = [];
foreach ($salawat as $s) {
    $grouped[$s['category']][] = $s;
}

$page_title = 'Salawat';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .category-nav {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin: 1.5rem 0 2rem;
        justify-content: center;
    }
    .category-chip {
        padding: .5rem 1rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: 999px;
        text-decoration: none;
        color: var(--c-text-soft);
        font-size: .85rem;
        font-weight: 500;
        transition: all .15s;
    }
    .category-chip:hover {
        background: var(--c-text-soft);
        color: #fdfaf5;
        border-color: var(--c-text-soft);
    }

    .category-section {
        margin-bottom: 3rem;
    }
    .category-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .category-header h2 {
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }
    .category-header::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, var(--c-border), transparent);
    }

    .prayer-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: clamp(1.5rem, 3.5vw, 2rem);
        margin-bottom: 1.25rem;
    }
    .prayer-card-header {
        font-size: .95rem;
        font-weight: 600;
        color: var(--c-text-mute);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.25rem;
    }
    .prayer-arabic {
        font-family: var(--font-ar);
        font-size: clamp(1.4rem, 3.5vw, 1.9rem);
        color: var(--c-text-soft);
        line-height: 1.9;
        direction: rtl;
        text-align: right;
        padding: 1rem 0;
        margin-bottom: 1rem;
        border-bottom: 1px dashed var(--c-border);
    }
    .prayer-translit {
        font-size: .92rem;
        color: var(--c-text-mute);
        font-style: italic;
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    .prayer-translation {
        font-size: 1.02rem;
        color: var(--c-text-soft);
        line-height: 1.75;
        margin-bottom: 1rem;
    }
    .prayer-note {
        font-size: .85rem;
        color: var(--c-text-faint);
        line-height: 1.6;
        padding-top: .75rem;
        border-top: 1px solid var(--c-border);
    }
    .prayer-note strong {
        color: var(--c-text-mute);
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">الصلاة على النبي</div>
        <p class="subhead">Blessings upon the Prophet ﷺ</p>
        <p style="font-size: 1.08rem; color: var(--c-text-soft); line-height: 1.8; margin-bottom: 1rem;">
            The <em>Dalāʾil al-Khayrāt</em> contains hundreds of prayers upon the
            Prophet ﷺ — each revealing a different facet of his perfection.
        </p>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            Below is a curated selection from the tradition, organized by theme.
            Each salawat includes Arabic, transliteration, translation, and a short
            note on its meaning.
        </p>
    </div>

    <nav class="category-nav reveal">
        <?php foreach (array_keys($grouped) as $cat): ?>
            <a href="#cat-<?= htmlspecialchars(preg_replace('/[^a-z0-9]+/i', '-', strtolower($cat))) ?>" class="category-chip">
                <?= htmlspecialchars($cat) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($grouped as $category => $prayers): ?>
        <section class="category-section reveal" id="cat-<?= htmlspecialchars(preg_replace('/[^a-z0-9]+/i', '-', strtolower($category))) ?>">
            <div class="category-header">
                <h2><?= htmlspecialchars($category) ?></h2>
            </div>

            <?php foreach ($prayers as $p): ?>
                <article class="prayer-card">
                    <div class="prayer-card-header"><?= htmlspecialchars($p['title']) ?></div>

                    <div class="prayer-arabic ar"><?= htmlspecialchars($p['arabic']) ?></div>

                    <div class="prayer-translit"><?= htmlspecialchars($p['translit']) ?></div>

                    <div class="prayer-translation">"<?= htmlspecialchars($p['meaning']) ?>"</div>

                    <?php if (!empty($p['note'])): ?>
                        <div class="prayer-note"><strong>Note:</strong> <?= htmlspecialchars($p['note']) ?></div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>

    <section class="cta-strip reveal">
        <h2>Read the Complete Dalāʾil</h2>
        <p>The full cycle of eight daily sections, with all prayers and blessings.</p>
        <a href="<?= SITE_URL ?>/read" class="btn btn-primary btn-lg">Start Reading</a>
    </section>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>