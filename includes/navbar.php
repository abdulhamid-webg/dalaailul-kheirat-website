<?php
if (!defined('SITE_NAME')) { require_once dirname(__DIR__) . '/config.php'; }
$current = basename($_SERVER['PHP_SELF'], '.php');
$is_logged_in = !empty($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? '';
$user_role = $_SESSION['user_role'] ?? 'user';

// Build a "current page" key from the URL for highlighting
$path = $_SERVER['REQUEST_URI'] ?? '';
$isRead    = strpos($path, '/read') !== false;
$isAbout   = strpos($path, '/about') !== false;
$isIntro   = strpos($path, '/introduction') !== false;
$isSalawat = strpos($path, '/salawat') !== false;
$isDuas    = strpos($path, '/duas') !== false;
$isNamesAllah   = strpos($path, '/names-of-allah') !== false;
$isNamesProphet = strpos($path, '/names-of-prophet') !== false;
$isSchedule= strpos($path, '/weekly-schedule') !== false;
$isBm      = strpos($path, '/bookmarks') !== false;
$isProg    = strpos($path, '/reading-progress') !== false;
$isContact = strpos($path, '/contact') !== false;
$isHome    = ($current === 'index' || $current === 'home' || $path === '/Dalaailul%20Kheirat/' || $path === '/Dalaailul Kheirat/');
?>
<style>
/* =========================================================
   Navbar — refined cream design
   ========================================================= */
.site-nav {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(255,252,247,.88);
    backdrop-filter: saturate(180%) blur(14px);
    -webkit-backdrop-filter: saturate(180%) blur(14px);
    border-bottom: 1px solid var(--c-border);
    transition: box-shadow .25s ease;
}
.site-nav.scrolled {
    box-shadow: 0 4px 20px -8px rgba(0,0,0,.12);
}

.nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    height: 72px;
    padding-inline: var(--pad);
    max-width: var(--container);
    margin: 0 auto;
}

/* ---------- Brand / Logo ---------- */
.brand {
    display: inline-flex;
    align-items: center;
    gap: .7rem;
    text-decoration: none;
    color: var(--c-text-soft);
    transition: opacity .2s;
}
.brand:hover { opacity: .85; }

.brand-mark {
    position: relative;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ede4d2 0%, #d9ccb3 100%);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 2px 6px -2px rgba(0,0,0,.1);
}
.brand-mark::before {
    content: '';
    position: absolute;
    inset: 3px;
    border-radius: 50%;
    border: 1px solid rgba(74,63,46,.15);
}
.brand-mark span {
    font-family: var(--font-ar);
    font-size: 1.2rem;
    color: var(--c-text-soft);
    line-height: 1;
    transform: translateY(1px);
}

.brand-text-group {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
}
.brand-ar {
    font-family: var(--font-ar);
    font-size: 1.15rem;
    color: var(--c-text-soft);
    letter-spacing: .3px;
}
.brand-sub {
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    color: var(--c-text-faint);
    font-weight: 500;
    margin-top: 1px;
}
@media (max-width: 400px) {
    .brand-text-group { display: none; }
}

/* ---------- Desktop nav links ---------- */
.nav-links {
    display: none;
    align-items: center;
    gap: .25rem;
}
@media (min-width: 960px) {
    .nav-links { display: flex; }
}

.nav-item {
    position: relative;
    display: inline-flex;
    align-items: center;
    padding: .55rem .7rem;
    border-radius: 10px;
    font-size: .87rem;
    font-weight: 500;
    color: var(--c-text-soft);
    text-decoration: none;
    transition: background .2s, color .2s;
    white-space: nowrap;
}
.nav-item:hover {
    background: var(--c-surface-2);
    color: var(--c-text);
}
.nav-item.active {
    color: var(--c-text);
    font-weight: 600;
}
.nav-item.active::after {
    content: '';
    position: absolute;
    bottom: 6px;
    left: 50%;
    transform: translateX(-50%);
    width: 16px;
    height: 2px;
    border-radius: 2px;
    background: var(--c-text-soft);
}

/* ---------- Nav right cluster ---------- */
.nav-right {
    display: flex;
    align-items: center;
    gap: .5rem;
}

.nav-cta {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .55rem 1rem;
    background: var(--c-text-soft);
    color: #fdfaf5;
    border-radius: 999px;
    text-decoration: none;
    font-size: .88rem;
    font-weight: 500;
    transition: background .2s, transform .15s;
    min-height: 40px;
    white-space: nowrap;
}
.nav-cta:hover {
    background: #5a4d3a;
    transform: translateY(-1px);
}
.nav-cta:active { transform: translateY(0); }
.nav-cta .icon {
    font-size: .95rem;
    line-height: 1;
}

/* ---------- User chip ---------- */
.user-chip {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    padding: .35rem .75rem .35rem .35rem;
    background: var(--c-surface);
    border: 1px solid var(--c-border);
    border-radius: 999px;
    text-decoration: none;
    color: var(--c-text-soft);
    font-size: .85rem;
    font-weight: 500;
    transition: all .2s;
    min-height: 40px;
}
.user-chip:hover { border-color: var(--c-border-hi); background: var(--c-surface-2); }
.user-chip-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--c-text-soft);
    color: #fdfaf5;
    display: grid;
    place-items: center;
    font-size: .78rem;
    font-weight: 600;
    text-transform: uppercase;
    flex-shrink: 0;
}
.user-chip-name {
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
@media (max-width: 960px) {
    .user-chip { display: none; }
}

/* ---------- Hamburger ---------- */
.nav-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    border: 1px solid var(--c-border);
    background: var(--c-surface);
    cursor: pointer;
    padding: 0;
    transition: all .2s;
    position: relative;
}
.nav-toggle:hover { background: var(--c-surface-2); border-color: var(--c-border-hi); }
@media (min-width: 960px) {
    .nav-toggle { display: none; }
}

.nav-toggle-lines {
    display: block;
    width: 18px;
    height: 14px;
    position: relative;
}
.nav-toggle-lines span {
    position: absolute;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--c-text-soft);
    border-radius: 2px;
    transition: transform .25s ease, opacity .2s ease, top .25s ease;
}
.nav-toggle-lines span:nth-child(1) { top: 0; }
.nav-toggle-lines span:nth-child(2) { top: 6px; }
.nav-toggle-lines span:nth-child(3) { top: 12px; }

.nav-toggle[aria-expanded="true"] .nav-toggle-lines span:nth-child(1) {
    top: 6px;
    transform: rotate(45deg);
}
.nav-toggle[aria-expanded="true"] .nav-toggle-lines span:nth-child(2) {
    opacity: 0;
}
.nav-toggle[aria-expanded="true"] .nav-toggle-lines span:nth-child(3) {
    top: 6px;
    transform: rotate(-45deg);
}

/* ---------- Mobile menu (drawer) ---------- */
.mobile-menu {
    position: fixed;
    inset: 72px 0 0 0;
    background: var(--c-bg);
    z-index: 99;
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform .3s cubic-bezier(.4,0,.2,1);
    overflow-y: auto;
    padding: 1.5rem var(--pad) 3rem;
    visibility: hidden;
}
.mobile-menu.open {
    transform: translateX(0);
    visibility: visible;
}
@media (min-width: 960px) {
    .mobile-menu { display: none; }
}

.mobile-menu-section {
    margin-bottom: 1.75rem;
}
.mobile-menu-label {
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--c-text-faint);
    font-weight: 600;
    margin-bottom: .6rem;
    padding-left: .35rem;
}
.mobile-menu-link {
    display: flex;
    align-items: center;
    gap: .85rem;
    padding: .85rem 1rem;
    border-radius: var(--radius-sm);
    text-decoration: none;
    color: var(--c-text-soft);
    font-size: .98rem;
    font-weight: 500;
    transition: background .15s;
    min-height: 52px;
}
.mobile-menu-link:hover,
.mobile-menu-link:focus-visible {
    background: var(--c-surface-2);
    outline: none;
}
.mobile-menu-link.active {
    background: var(--c-surface-2);
    color: var(--c-text);
    font-weight: 600;
}
.mobile-menu-icon {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border-radius: 8px;
    background: var(--c-surface);
    border: 1px solid var(--c-border);
    font-size: .95rem;
    flex-shrink: 0;
}

.mobile-menu-cta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    padding: 1rem;
    background: var(--c-text-soft);
    color: #fdfaf5;
    border-radius: var(--radius-md);
    text-decoration: none;
    font-weight: 500;
    font-size: 1rem;
    margin-top: .5rem;
    min-height: 52px;
}

.mobile-user-card {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: 1rem;
    background: var(--c-surface);
    border: 1px solid var(--c-border);
    border-radius: var(--radius-md);
    margin-bottom: 1rem;
}
.mobile-user-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--c-text-soft);
    color: #fdfaf5;
    display: grid;
    place-items: center;
    font-size: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    flex-shrink: 0;
}
.mobile-user-info { flex: 1; min-width: 0; }
.mobile-user-name {
    font-weight: 600;
    color: var(--c-text-soft);
    font-size: .95rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.mobile-user-role {
    font-size: .75rem;
    color: var(--c-text-faint);
    text-transform: uppercase;
    letter-spacing: .8px;
    font-weight: 500;
}

.mobile-menu-divider {
    height: 1px;
    background: var(--c-border);
    margin: 1rem 0;
}

/* Body scroll lock when menu open */
body.menu-open { overflow: hidden; }
</style>

<nav class="site-nav" id="siteNav" aria-label="Primary">
    <div class="nav-inner">

        <!-- Brand -->
        <a href="<?= SITE_URL ?>/" class="brand" aria-label="Home">
            <span class="brand-mark" aria-hidden="true"><span>ﷺ</span></span>
            <span class="brand-text-group">
                <span class="brand-ar">دلائل الخيرات</span>
                <span class="brand-sub">Dalāʾil al-Khayrāt</span>
            </span>
        </a>

        <!-- Desktop nav -->
        <div class="nav-links">
            <a href="<?= SITE_URL ?>/" class="nav-item <?= $isHome ? 'active' : '' ?>">Home</a>
            <a href="<?= SITE_URL ?>/about" class="nav-item <?= $isAbout ? 'active' : '' ?>">About</a>
            <a href="<?= SITE_URL ?>/introduction" class="nav-item <?= $isIntro ? 'active' : '' ?>">Introduction</a>
            <a href="<?= SITE_URL ?>/salawat" class="nav-item <?= $isSalawat ? 'active' : '' ?>">Salawat</a>
            <a href="<?= SITE_URL ?>/names-of-allah" class="nav-item <?= $isNamesAllah ? 'active' : '' ?>">99 Names</a>
            <a href="<?= SITE_URL ?>/names-of-prophet" class="nav-item <?= $isNamesProphet ? 'active' : '' ?>">Prophet ﷺ</a>
            <a href="<?= SITE_URL ?>/weekly-schedule" class="nav-item <?= $isSchedule ? 'active' : '' ?>">Schedule</a>
            <a href="<?= SITE_URL ?>/contact" class="nav-item <?= $isContact ? 'active' : '' ?>">Contact</a>
        </div>

        <!-- Right cluster -->
        <div class="nav-right">
            <a href="<?= SITE_URL ?>/read" class="nav-cta">
                <span class="icon">📖</span> Read
            </a>

            <?php if ($is_logged_in): ?>
                <a href="<?= SITE_URL ?>/bookmarks" class="user-chip" title="<?= htmlspecialchars($user_name) ?>">
                    <span class="user-chip-avatar"><?= htmlspecialchars(mb_substr($user_name, 0, 1)) ?></span>
                    <span class="user-chip-name"><?= htmlspecialchars($user_name) ?></span>
                </a>
            <?php endif; ?>

            <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mobileMenu" aria-label="Open menu">
                <span class="nav-toggle-lines">
                    <span></span><span></span><span></span>
                </span>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile drawer -->
<div class="mobile-menu" id="mobileMenu" aria-hidden="true" role="dialog" aria-label="Menu">
    <?php if ($is_logged_in): ?>
        <div class="mobile-user-card">
            <span class="mobile-user-avatar"><?= htmlspecialchars(mb_substr($user_name, 0, 1)) ?></span>
            <div class="mobile-user-info">
                <div class="mobile-user-name"><?= htmlspecialchars($user_name) ?></div>
                <div class="mobile-user-role"><?= htmlspecialchars($user_role) ?></div>
            </div>
        </div>
    <?php endif; ?>

    <a href="<?= SITE_URL ?>/read" class="mobile-menu-cta">
        📖 Begin Reading
    </a>

    <div class="mobile-menu-section">
        <div class="mobile-menu-label">Explore</div>
        <a href="<?= SITE_URL ?>/" class="mobile-menu-link <?= $isHome ? 'active' : '' ?>">
            <span class="mobile-menu-icon">⌂</span> Home
        </a>
        <a href="<?= SITE_URL ?>/about" class="mobile-menu-link <?= $isAbout ? 'active' : '' ?>">
            <span class="mobile-menu-icon">◈</span> About
        </a>
        <a href="<?= SITE_URL ?>/introduction" class="mobile-menu-link <?= $isIntro ? 'active' : '' ?>">
            <span class="mobile-menu-icon">❖</span> Introduction
        </a>
        <a href="<?= SITE_URL ?>/weekly-schedule" class="mobile-menu-link <?= $isSchedule ? 'active' : '' ?>">
            <span class="mobile-menu-icon">▦</span> Weekly Schedule
        </a>
    </div>

    <div class="mobile-menu-section">
        <div class="mobile-menu-label">Devotions</div>
        <a href="<?= SITE_URL ?>/salawat" class="mobile-menu-link <?= $isSalawat ? 'active' : '' ?>">
            <span class="mobile-menu-icon">☆</span> Salawat
        </a>
        <a href="<?= SITE_URL ?>/duas" class="mobile-menu-link <?= $isDuas ? 'active' : '' ?>">
            <span class="mobile-menu-icon">✦</span> Duas
        </a>
        <a href="<?= SITE_URL ?>/daily-wird" class="mobile-menu-link">
            <span class="mobile-menu-icon">✎</span> Daily Wird
        </a>
    </div>

    <div class="mobile-menu-section">
        <div class="mobile-menu-label">The Names</div>
        <a href="<?= SITE_URL ?>/names-of-allah" class="mobile-menu-link <?= $isNamesAllah ? 'active' : '' ?>">
            <span class="mobile-menu-icon">✦</span> 99 Names of Allah
        </a>
        <a href="<?= SITE_URL ?>/names-of-prophet" class="mobile-menu-link <?= $isNamesProphet ? 'active' : '' ?>">
            <span class="mobile-menu-icon">ﷺ</span> Names of the Prophet
        </a>
    </div>

    <?php if ($is_logged_in): ?>
        <div class="mobile-menu-section">
            <div class="mobile-menu-label">Your Account</div>
            <a href="<?= SITE_URL ?>/bookmarks" class="mobile-menu-link <?= $isBm ? 'active' : '' ?>">
                <span class="mobile-menu-icon">★</span> Bookmarks
            </a>
            <a href="<?= SITE_URL ?>/reading-progress" class="mobile-menu-link <?= $isProg ? 'active' : '' ?>">
                <span class="mobile-menu-icon">◔</span> Progress
            </a>
            <?php if ($user_role === 'admin'): ?>
                <a href="<?= SITE_URL ?>/admin/dashboard.php" class="mobile-menu-link">
                    <span class="mobile-menu-icon">⚙</span> Admin
                </a>
            <?php endif; ?>
            <a href="<?= SITE_URL ?>/logout" class="mobile-menu-link" style="color: #8a2c1a;">
                <span class="mobile-menu-icon">⎋</span> Log out
            </a>
        </div>
    <?php else: ?>
        <div class="mobile-menu-section">
            <div class="mobile-menu-label">Account</div>
            <a href="<?= SITE_URL ?>/login" class="mobile-menu-link">
                <span class="mobile-menu-icon">→</span> Log in
            </a>
            <a href="<?= SITE_URL ?>/register" class="mobile-menu-link">
                <span class="mobile-menu-icon">+</span> Create account
            </a>
        </div>
    <?php endif; ?>

    <div class="mobile-menu-divider"></div>
    <a href="<?= SITE_URL ?>/contact" class="mobile-menu-link <?= $isContact ? 'active' : '' ?>">
        <span class="mobile-menu-icon">✉</span> Contact Us
    </a>
</div>

<script>
(function () {
    var nav = document.getElementById('siteNav');
    var toggle = document.getElementById('navToggle');
    var menu = document.getElementById('mobileMenu');
    if (!nav || !toggle || !menu) return;

    function openMenu() {
        toggle.setAttribute('aria-expanded', 'true');
        menu.classList.add('open');
        menu.setAttribute('aria-hidden', 'false');
        document.body.classList.add('menu-open');
    }
    function closeMenu() {
        toggle.setAttribute('aria-expanded', 'false');
        menu.classList.remove('open');
        menu.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('menu-open');
    }

    toggle.addEventListener('click', function () {
        if (menu.classList.contains('open')) closeMenu();
        else openMenu();
    });

    menu.addEventListener('click', function (e) {
        if (e.target.closest('a')) closeMenu();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.classList.contains('open')) closeMenu();
    });

    window.addEventListener('scroll', function () {
        if (window.pageYOffset > 8) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');
    }, { passive: true });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 960 && menu.classList.contains('open')) closeMenu();
    });
})();
</script>