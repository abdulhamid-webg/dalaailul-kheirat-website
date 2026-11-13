<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$names = db()->query('SELECT number, arabic, transliteration, meaning FROM prophet_names ORDER BY number ASC')->fetchAll();

$page_title = 'The 201 Names of the Prophet ﷺ';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .prophet-toolbar {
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
    .prophet-toolbar input {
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
    .prophet-toolbar input:focus {
        outline: none;
        border-color: var(--c-border-hi);
        box-shadow: 0 0 0 3px rgba(183,165,139,.15);
    }
    .prophet-toolbar .count {
        font-size: .85rem;
        color: var(--c-text-mute);
        font-weight: 500;
        white-space: nowrap;
    }

    .prophet-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: .85rem;
    }

    .prophet-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-sm);
        padding: 1rem 1.15rem;
        display: flex;
        gap: .85rem;
        transition: all .2s ease;
        direction: rtl;
        align-items: center;
    }
    .prophet-card:hover {
        border-color: var(--c-border-hi);
        background: #faf7f1;
    }
    
    .prophet-card .num {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--c-surface-2);
        color: var(--c-text-mute);
        display: grid;
        place-items: center;
        font-size: .78rem;
        font-weight: 600;
        border: 1px solid var(--c-border);
    }
    
    .prophet-card .body {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: .35rem;
        text-align: right;
    }

    /* ============================================
       AUTO-SCALING ARABIC LINE
       ============================================ */
    .prophet-card .ar-line {
        display: flex;
        justify-content: flex-start;
        align-items: baseline;
        gap: 0.3em;
        margin-bottom: .35rem;
        font-family: var(--font-ar);
        white-space: nowrap;
    }
    
    .prophet-card .ar-name {
        font-size: 1.2rem;
        color: var(--c-text-soft);
        font-weight: 500;
        /* Compress if too long */
        flex-shrink: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .prophet-card .ar-honorific {
        font-size: .85rem;
        color: var(--c-text-mute);
        font-weight: 400;
        flex-shrink: 0;
    }

    .prophet-card .translit {
        font-size: .82rem;
        font-weight: 500;
        color: var(--c-text-soft);
        direction: ltr;
        text-align: left;
    }
    
    .prophet-card .meaning {
        font-size: .75rem;
        color: var(--c-text-mute);
        font-style: italic;
        line-height: 1.5;
        direction: ltr;
        text-align: left;
    }
    
    .prophet-card.hidden { display: none; }

    @media (max-width: 480px) {
        .prophet-grid { grid-template-columns: 1fr; }
        .prophet-card .ar-name { font-size: 1.05rem; }
        .prophet-card .ar-honorific { font-size: .75rem; }
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">أسماء النبي ﷺ</div>
        <p class="subhead">The 201 Names of the Prophet Muhammad ﷺ</p>
        <p style="color: var(--c-text-soft); margin: 0;">
            As enumerated in the Dalāʾil al-Khayrāt — each name a window into the light of the Prophet ﷺ.
        </p>
    </div>

    <div class="prophet-toolbar reveal">
        <input type="text" id="prophetSearch" placeholder="🔍 Search by number, Arabic, transliteration, or meaning…" aria-label="Search names">
        <span class="count" id="prophetCount"><?= count($names) ?> names</span>
    </div>

    <div class="prophet-grid" id="prophetGrid">
        <?php foreach ($names as $n): ?>
            <div class="prophet-card"
                 data-search="<?= htmlspecialchars(mb_strtolower($n['number'] . ' ' . $n['arabic'] . ' ' . $n['transliteration'] . ' ' . ($n['meaning'] ?? ''))) ?>">
                <div class="num"><?= (int)$n['number'] ?></div>
                <div class="body">
                    <div class="ar-line" lang="ar">
                        <span class="ar-name"><?= htmlspecialchars($n['arabic']) ?></span>
                        <span class="ar-honorific">صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ</span>
                    </div>
                    <div class="translit"><?= htmlspecialchars($n['transliteration']) ?></div>
                    <?php if (!empty($n['meaning'])): ?>
                        <div class="meaning"><?= htmlspecialchars($n['meaning']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="display: flex; gap: .75rem; flex-wrap: wrap; justify-content: center; margin: 2.5rem 0;">
        <a href="<?= SITE_URL ?>/names-of-allah" class="btn">← 99 Names of Allah</a>
        <a href="<?= SITE_URL ?>/read" class="btn btn-primary">Back to Reader →</a>
    </div>

</div>

<script>
(function () {
    var input = document.getElementById('prophetSearch');
    var grid = document.getElementById('prophetGrid');
    var countEl = document.getElementById('prophetCount');
    if (!input || !grid) return;

    var cards = Array.from(grid.querySelectorAll('.prophet-card'));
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