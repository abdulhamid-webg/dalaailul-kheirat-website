<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

$duas = [
    [
        'category' => 'Opening & Guidance',
        'title'    => 'The Opening Supplication',
        'arabic'   => 'اللَّهُمَّ إِنِّي أَسْأَلُكَ بِحَقِّ سَيِّدِنَا مُحَمَّدٍ وَآلِهِ أَنْ تُصَلِّيَ عَلَيْهِ وَأَنْ تَجْعَلَنِي مِنْ أَهْلِ مَحَبَّتِهِ',
        'translit' => 'Allāhumma innī asʾaluka biḥaqqi sayyidinā Muḥammadin wa ālihi an tuṣalliya ʿalayhi wa an tajʿalanī min ahli maḥabbatihi',
        'meaning'  => 'O Allah, I ask You by the right of our master Muhammad and his family, to bless him and to make me among the people of his love.',
    ],
    [
        'category' => 'Opening & Guidance',
        'title'    => 'The Prayer for Guidance',
        'arabic'   => 'اللَّهُمَّ اهْدِنَا فِيمَنْ هَدَيْتَ، وَعَافِنَا فِيمَنْ عَافَيْتَ، وَتَوَلَّنَا فِيمَنْ تَوَلَّيْتَ',
        'translit' => 'Allāhumma ihdinā fīman hadayt, wa ʿāfinā fīman ʿāfayt, wa tawallanā fīman tawallayt',
        'meaning'  => 'O Allah, guide us among those You have guided, grant us well-being among those You have granted well-being, and take us as Your allies among those You have taken as allies.',
    ],

    [
        'category' => 'Forgiveness',
        'title'    => 'The Prayer for Forgiveness',
        'arabic'   => 'اللَّهُمَّ اغْفِرْ لِي وَلِوَالِدَيَّ وَلِمَشَايِخِي وَلِجَمِيعِ الْمُسْلِمِينَ',
        'translit' => 'Allāhummaghfir lī wa liwālidayya wa limashāyikhī wa lijamīʿ al-muslimīn',
        'meaning'  => 'O Allah, forgive me, my parents, my teachers, and all the Muslims.',
    ],
    [
        'category' => 'Forgiveness',
        'title'    => 'The Comprehensive Forgiveness',
        'arabic'   => 'اللَّهُمَّ إِنِّي أَسْأَلُكَ الْعَفْوَ وَالْعَافِيَةَ فِي الدِّينِ وَالدُّنْيَا وَالْآخِرَةِ',
        'translit' => 'Allāhumma innī asʾaluka al-ʿafwa wa al-ʿāfiyata fī al-dīn wa al-dunyā wa al-ākhirah',
        'meaning'  => 'O Allah, I ask You for pardon and well-being in my religion, in this world, and in the Hereafter.',
    ],

    [
        'category' => 'Intercession',
        'title'    => 'The Prayer for Intercession',
        'arabic'   => 'اللَّهُمَّ ارْزُقْنَا شَفَاعَةَ سَيِّدِنَا مُحَمَّدٍ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ',
        'translit' => 'Allāhumma urzuqnā shafāʿata sayyidinā Muḥammadin ṣallā Allāhu ʿalayhi wa sallam',
        'meaning'  => 'O Allah, grant us the intercession of our master Muhammad ﷺ.',
    ],
    [
        'category' => 'Intercession',
        'title'    => 'The Prayer for the Pond',
        'arabic'   => 'اللَّهُمَّ اسْقِنَا مِنْ حَوْضِ نَبِيِّكَ مُحَمَّدٍ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ شَرْبَةً هَنِيئَةً لَا نَظْمَأُ بَعْدَهَا أَبَدًا',
        'translit' => 'Allāhumma asqinā min ḥawḍi nabiyyika Muḥammadin ṣallā Allāhu ʿalayhi wa sallam sharbatan hanīʾatan lā naẓmaʾu baʿdahā abadan',
        'meaning'  => 'O Allah, give us to drink from the Pond of Your Prophet Muhammad ﷺ a wholesome drink after which we will never thirst again.',
    ],

    [
        'category' => 'The Heart',
        'title'    => 'The Prayer of Light',
        'arabic'   => 'اللَّهُمَّ اجْعَلْ فِي قَلْبِي نُورًا وَفِي سَمْعِي نُورًا وَفِي بَصَرِي نُورًا',
        'translit' => 'Allāhumma ijʿal fī qalbī nūran wa fī samʿī nūran wa fī baṣarī nūran',
        'meaning'  => 'O Allah, place light in my heart, light in my hearing, and light in my sight.',
    ],
    [
        'category' => 'The Heart',
        'title'    => 'The Prayer of Steadfastness',
        'arabic'   => 'اللَّهُمَّ ثَبِّتْنِي عَلَى حُبِّكَ وَحُبِّ نَبِيِّكَ صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ',
        'translit' => 'Allāhumma thabbitnī ʿalā ḥubbika wa ḥubbi nabiyyika ṣallā Allāhu ʿalayhi wa sallam',
        'meaning'  => 'O Allah, make me firm in Your love and in the love of Your Prophet ﷺ.',
    ],

    [
        'category' => 'Acceptance',
        'title'    => 'The Prayer of Acceptance',
        'arabic'   => 'اللَّهُمَّ تَقَبَّلْ مِنَّا صَلَاتَنَا وَدُعَاءَنَا وَاجْعَلْهُ خَالِصًا لِوَجْهِكَ الْكَرِيمِ',
        'translit' => 'Allāhumma taqabbal minnā ṣalātanā wa duʿāʾanā wajʿalhu khāliṣan liwajhika al-karīm',
        'meaning'  => 'O Allah, accept from us our prayers and our supplications, and make them purely for Your noble face.',
    ],

    [
        'category' => 'Family & Ummah',
        'title'    => 'The Prayer for Parents',
        'arabic'   => 'رَبِّ اغْفِرْ لِي وَلِوَالِدَيَّ وَارْحَمْهُمَا كَمَا رَبَّيَانِي صَغِيرًا',
        'translit' => 'Rabbi ighfir lī wa liwālidayya wa irḥamhumā kamā rabbayānī ṣaghīrā',
        'meaning'  => 'My Lord, forgive me and my parents, and have mercy on them as they raised me when I was small.',
    ],
    [
        'category' => 'Family & Ummah',
        'title'    => 'The Prayer for the Ummah',
        'arabic'   => 'اللَّهُمَّ أَصْلِحْ أَحْوَالَ الْمُسْلِمِينَ فِي كُلِّ مَكَانٍ، وَارْفَعْ عَنْهُمُ الْبَلَاءَ وَالْفِتَنَ',
        'translit' => 'Allāhumma aṣliḥ aḥwāl al-muslimīn fī kulli makān, wa arfaʿ ʿanhum al-balāʾa wa al-fitan',
        'meaning'  => 'O Allah, rectify the affairs of the Muslims everywhere, and lift from them trials and tribulations.',
    ],
];

$grouped = [];
foreach ($duas as $d) {
    $grouped[$d['category']][] = $d;
}

$page_title = 'Duas';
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

    .dua-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: clamp(1.5rem, 3.5vw, 2rem);
        margin-bottom: 1.25rem;
    }
    .dua-card-header {
        font-size: .95rem;
        font-weight: 600;
        color: var(--c-text-mute);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.25rem;
    }
    .dua-arabic {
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
    .dua-translit {
        font-size: .92rem;
        color: var(--c-text-mute);
        font-style: italic;
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    .dua-translation {
        font-size: 1.02rem;
        color: var(--c-text-soft);
        line-height: 1.75;
    }

    .adab-panel {
        background: var(--c-surface-2);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: 1.5rem 1.75rem;
        margin-top: 2rem;
    }
    .adab-panel h3 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0 0 1rem;
    }
    .adab-panel ul {
        margin: 0;
        padding-left: 1.5rem;
        line-height: 2;
        color: var(--c-text-soft);
        font-size: .93rem;
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">أدعية</div>
        <p class="subhead">Supplications from the Tradition</p>
        <p style="font-size: 1.08rem; color: var(--c-text-soft); line-height: 1.8; margin-bottom: 1rem;">
            The <em>Dalāʾil</em> contains supplications for every need — for
            forgiveness, for light, for love, for intercession.
        </p>
        <p style="color: var(--c-text-soft); line-height: 1.8;">
            Below is a curated selection of duas often recited alongside the text,
            organized by purpose.
        </p>
    </div>

    <nav class="category-nav reveal">
        <?php foreach (array_keys($grouped) as $cat): ?>
            <a href="#cat-<?= htmlspecialchars(preg_replace('/[^a-z0-9]+/i', '-', strtolower($cat))) ?>" class="category-chip">
                <?= htmlspecialchars($cat) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($grouped as $category => $items): ?>
        <section class="category-section reveal" id="cat-<?= htmlspecialchars(preg_replace('/[^a-z0-9]+/i', '-', strtolower($category))) ?>">
            <div class="category-header">
                <h2><?= htmlspecialchars($category) ?></h2>
            </div>

            <?php foreach ($items as $d): ?>
                <article class="dua-card">
                    <div class="dua-card-header"><?= htmlspecialchars($d['title']) ?></div>
                    <div class="dua-arabic ar"><?= htmlspecialchars($d['arabic']) ?></div>
                    <div class="dua-translit"><?= htmlspecialchars($d['translit']) ?></div>
                    <div class="dua-translation">"<?= htmlspecialchars($d['meaning']) ?>"</div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>

    <section class="adab-panel reveal">
        <h3>How to Make Duʿāʾ</h3>
        <ul>
            <li>Begin with <em>Bismillāh</em> and praise Allah.</li>
            <li>Send blessings upon the Prophet ﷺ at the beginning, middle, and end.</li>
            <li>Face the qibla, if possible, and raise your hands.</li>
            <li>Ask with certainty and presence of heart.</li>
            <li>Do not be hasty — the answer comes in Allah's time.</li>
            <li>Conclude with a final blessing upon the Prophet ﷺ and <em>Āmīn</em>.</li>
        </ul>
    </section>

    <section class="cta-strip reveal">
        <h2>Explore More Prayers</h2>
        <p>Browse the collected salawat or read the full Dalāʾil cycle.</p>
        <a href="<?= SITE_URL ?>/salawat" class="btn btn-primary">Salawat Collection</a>
        <a href="<?= SITE_URL ?>/read" class="btn" style="margin-left: .5rem;">Read Dalāʾil</a>
    </section>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>