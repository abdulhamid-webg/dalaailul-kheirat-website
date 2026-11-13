<?php
/**
 * Optional page sidebar.
 * Usage (before including header):
 *   $use_sidebar = true;
 *   $sidebar_title = 'On this page';
 *   $sidebar_items = [['label'=>'Part 1','url'=>'#part1'], ...];
 */
if (empty($use_sidebar)) return;
$sidebar_title = $sidebar_title ?? 'On this page';
$sidebar_items = $sidebar_items ?? [];
?>
<aside class="page-sidebar" aria-label="Sidebar">
    <button class="sidebar-toggle" id="sidebarToggle" aria-expanded="false" aria-controls="sidebarBody">
        <?= htmlspecialchars($sidebar_title) ?>
        <span aria-hidden="true">▾</span>
    </button>
    <div class="sidebar-body" id="sidebarBody">
        <h3 class="sidebar-heading"><?= htmlspecialchars($sidebar_title) ?></h3>
        <?php if ($sidebar_items): ?>
            <ul class="sidebar-list">
                <?php foreach ($sidebar_items as $item): ?>
                    <li><a href="<?= htmlspecialchars($item['url']) ?>"><?= htmlspecialchars($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if (!empty($sidebar_extra)) echo $sidebar_extra; ?>
    </div>
</aside>

<style>
    .page-sidebar {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1rem 1.15rem;
        margin-bottom: 1.5rem;
    }
    .sidebar-toggle {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        background: transparent;
        border: 0;
        padding: 0;
        font-weight: 600;
        font-size: .95rem;
        color: var(--c-text-soft);
        text-transform: uppercase;
        letter-spacing: .8px;
        cursor: pointer;
        min-height: 44px;
    }
    .sidebar-body { display: none; padding-top: .75rem; }
    .sidebar-body.open { display: block; }

    .sidebar-heading {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--c-text-faint);
        margin: 0 0 .7rem;
        font-weight: 600;
    }
    .sidebar-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: .15rem;
    }
    .sidebar-list a {
        display: block;
        padding: .6rem .75rem;
        border-radius: var(--radius-sm);
        text-decoration: none;
        color: var(--c-text-soft);
        font-size: .93rem;
        min-height: 40px;
        line-height: 1.6;
    }
    .sidebar-list a:hover { background: var(--c-surface-2); }

    @media (min-width: 900px) {
        .sidebar-toggle { display: none; }
        .sidebar-body { display: block !important; padding-top: 0; }
        .sidebar-heading { display: block; }
    }
</style>

<script>
    (function () {
        var btn = document.getElementById('sidebarToggle');
        var body = document.getElementById('sidebarBody');
        if (!btn || !body) return;
        btn.addEventListener('click', function () {
            var open = body.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    })();
</script>