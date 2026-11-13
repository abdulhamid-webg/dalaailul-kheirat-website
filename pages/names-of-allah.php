<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$names = db()->query('SELECT number, arabic, transliteration, meaning FROM divine_names ORDER BY number ASC')->fetchAll();

$page_title = 'The 99 Names of Allah';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .names-toolbar {
        display: flex;
        gap: .75rem;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
        padding: 1rem 1.25rem;
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
    }
    .names-toolbar input {
        flex: 1;
        min-width: 200px;
        padding: .65rem 1rem;
        border: 1px solid var(--c-border);
        border-radius: var(--radius-sm);
        background: #fff;
        font-size: .95rem;
        min-height: 44px;
        direction: ltr; 
    }
    .names-toolbar input:focus {
        outline: none;
        border-color: var(--c-border-hi);
        box-shadow: 0 0 0 3px rgba(183,165,139,.15);
    }
    .names-toolbar .count {
        font-size: .85rem;
        color: var(--c-text-mute);
        font-weight: 500;
        white-space: nowrap;
    }

    .names-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: .9rem;
    }

    .name-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1.15rem 1rem;
        transition: all .2s ease;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        min-height: 180px;
        direction: rtl;
        text-align: right; 
    }
    .name-card:hover {
        border-color: var(--c-border-hi);
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    
    .name-card .num {
        font-size: .7rem;
        color: var(--c-text-faint);
        letter-spacing: 1px;
        font-weight: 600;
        margin-bottom: .6rem;
    }

    /* ============================================
       AUTO-SCALING ARABIC BOX (FLEXBOX MAGIC)
       ============================================ */
    .name-card .arabic-content {
        display: flex;
        justify-content: flex-start;
        align-items: baseline;
        gap: 0.3em; /* Space between name and honorific */
        width: 100%;
        margin-bottom: .5rem;
        font-family: var(--font-ar);
        color: var(--c-text-soft);
        white-space: nowrap;
    }

    .name-card .arabic-content .ar-name {
        font-size: 1.5rem;
        font-weight: 400;
        line-height: 1.4;
        /* Flex-shrink allows the long names to compress slightly instead of breaking */
        flex-shrink: 1; 
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis; /* Just in case it's still too long */
    }

    .name-card .arabic-content .honorific {
        font-size: 1rem;
        color: var(--c-text-mute);
        font-weight: 400;
        flex-shrink: 0; /* Honorific is smaller, so we don't shrink it */
    }

    .name-card .translit {
        font-size: .92rem;
        font-weight: 500;
        color: var(--c-text-soft);
        margin-bottom: .25rem;
        letter-spacing: .01em;
        direction: ltr;
        text-align: left;
    }
    
    .name-card .meaning {
        font-size: .8rem;
        color: var(--c-text-mute);
        font-style: italic;
        line-height: 1.4;
        direction: ltr;
        text-align: left;
    }
    
    .name-card.hidden { display: none; }

    @media (max-width: 480px) {
        .names-grid { grid-template-columns: 1fr 1fr; }
        .name-card { min-height: 150px; padding: .9rem .6rem; }
        .name-card .arabic-content .ar-name { font-size: 1.25rem; }
        .name-card .arabic-content .honorific { font-size: .85rem; }
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">أسماء الله الحسنى</div>
        <p class="subhead">The 99 Names of Allah</p>
        <p style="color: var(--c-text-soft); margin: 0;">
            The Most Beautiful Names of Allah — as recited in the opening of the Dalāʾil al-Khayrāt.
            Each name is a doorway to knowing the Divine.
        </p>
    </div>

    <div class="names-toolbar reveal">
        <input type="text" id="nameSearch" placeholder="🔍 Search by number, Arabic, transliteration, or meaning…" aria-label="Search names">
        <span class="count" id="nameCount"><?= count($names) ?> names</span>
    </div>

    <div class="names-grid" id="namesGrid">
        <?php foreach ($names as $n): ?>
            <div class="name-card"
                 data-search="<?= htmlspecialchars(mb_strtolower($n['number'] . ' ' . $n['arabic'] . ' ' . $n['transliteration'] . ' ' . $n['meaning'])) ?>">
                <div class="num"><?= (int)$n['number'] ?></div>

                <div class="arabic-content" lang="ar">
                    <span class="ar-name"><?= htmlspecialchars($n['arabic']) ?></span>
                    <span class="honorific">جَلَّ جَلَالُهُ</span>
                </div>

                <div class="translit"><?= htmlspecialchars($n['transliteration']) ?></div>
                <div class="meaning"><?= htmlspecialchars($n['meaning']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="display: flex; gap: .75rem; flex-wrap: wrap; justify-content: center; margin: 2.5rem 0;">
        <a href="<?= SITE_URL ?>/read" class="btn">← Back to Reader</a>
        <a href="<?= SITE_URL ?>/names-of-prophet" class="btn btn-primary">201 Names of Prophet ﷺ →</a>
    </div>

</div>

<script>
(function () {
    var input = document.getElementById('nameSearch');
    var grid = document.getElementById('namesGrid');
    var countEl = document.getElementById('nameCount');
    if (!input || !grid) return;

    var cards = Array.from(grid.querySelectorAll('.name-card'));
    var total = cards.length;

    input.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        var visible = 0;
        cards.forEach(function (c) {
            var matches = q === '' || c.getAttribute('data-search').indexOf(q) !== -1;
            c.classList.toggle('hidden', !matches);
            if (matches) visible++;
        });
        countEl.textContent = visible === total ? total + ' names' : visible + ' of ' + total + ' names';
    });
})();
</script>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>