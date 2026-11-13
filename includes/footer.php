<?php
if (!defined('SITE_NAME')) { require_once dirname(__DIR__) . '/config.php'; }
$is_logged_in_footer = !empty($_SESSION['user_id']);
$footer_year = date('Y');
?>
</main><!-- /#main-content -->

<footer class="site-footer" role="contentinfo">

    <!-- Ornamental divider -->
    <div class="footer-ornament" aria-hidden="true">
        <span class="footer-ornament-line"></span>
        <span class="footer-ornament-mark">ﷺ</span>
        <span class="footer-ornament-line"></span>
    </div>

    <div class="footer-main">
        <div class="footer-inner">

            <!-- Brand + blessing -->
            <div class="footer-brand-col">
                <a href="<?= SITE_URL ?>/" class="footer-brand" aria-label="Home">
                    <span class="footer-brand-mark" aria-hidden="true">ﷺ</span>
                    <span class="footer-brand-text">
                        <span class="footer-brand-ar">دلائل الخيرات</span>
                        <span class="footer-brand-sub">Dalāʾil al-Khayrāt</span>
                    </span>
                </a>

                <p class="footer-blessing-ar ar">
                    صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ
                </p>
                <p class="footer-tagline">
                    May peace and blessings be upon the Prophet Muhammad, his family, and his companions.
                </p>

                <div class="footer-mini-cta">
                    <a href="<?= SITE_URL ?>/read" class="footer-cta-btn">
                        <span>📖</span> Begin the Weekly Cycle
                    </a>
                </div>
            </div>

            <!-- Explore -->
            <div class="footer-col">
                <h4 class="footer-col-title">Explore</h4>
                <ul class="footer-list">
                    <li><a href="<?= SITE_URL ?>/about">About Imam al-Jazuli</a></li>
                    <li><a href="<?= SITE_URL ?>/introduction">Introduction</a></li>
                    <li><a href="<?= SITE_URL ?>/names-of-allah">99 Names of Allah</a></li>
                    <li><a href="<?= SITE_URL ?>/names-of-prophet">Names of the Prophet ﷺ</a></li>
                </ul>
            </div>

            <!-- Practice -->
            <div class="footer-col">
                <h4 class="footer-col-title">Practice</h4>
                <ul class="footer-list">
                    <li><a href="<?= SITE_URL ?>/read">Read Online</a></li>
                    <li><a href="<?= SITE_URL ?>/read/intention">Dua of Intention</a></li>
                    <li><a href="<?= SITE_URL ?>/read/opening">Opening Dua</a></li>
                    <li><a href="<?= SITE_URL ?>/read/completion">Dua of Completion</a></li>
                </ul>
            </div>

            <!-- Account -->
            <div class="footer-col">
                <h4 class="footer-col-title"><?= $is_logged_in_footer ? 'Your Account' : 'Account' ?></h4>
                <ul class="footer-list">
                    <?php if ($is_logged_in_footer): ?>
                        <li><a href="<?= SITE_URL ?>/bookmarks">Bookmarks</a></li>
                        <li><a href="<?= SITE_URL ?>/reading-progress">Reading Progress</a></li>
                        <li><a href="<?= SITE_URL ?>/daily-wird">Daily Wird</a></li>
                        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                            <li><a href="<?= SITE_URL ?>/admin/dashboard.php">Admin Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="<?= SITE_URL ?>/logout">Log out</a></li>
                    <?php else: ?>
                        <li><a href="<?= SITE_URL ?>/login">Log in</a></li>
                        <li><a href="<?= SITE_URL ?>/register">Create account</a></li>
                        <li><a href="<?= SITE_URL ?>/weekly-schedule">Weekly Schedule</a></li>
                        <li><a href="<?= SITE_URL ?>/contact">Contact Us</a></li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </div>

    <!-- Dedication — Ṣadaqah Jāriyah -->
    <div class="footer-dedication">
        <div class="footer-dedication-inner">
            <div class="footer-dedication-ar ar">إِنَّا لِلَّهِ وَإِنَّا إِلَيْهِ رَاجِعُونَ</div>
            <p class="footer-dedication-text">
                This website is offered as <strong>ṣadaqah jāriyah</strong> — ongoing charity —
                by <strong>Abdul Hamid</strong>
                <br>
                for the soul of his beloved father
                <br>
                <strong class="footer-dedication-name">Ismail Ahmed</strong>
                <span class="footer-dedication-name-ar ar">إسماعيل أحمد</span>
            </p>
            <p class="footer-dedication-dua">
                May Allah shower His mercy upon him, illuminate his grave, forgive his shortcomings,
                and grant him the highest stations of Paradise. And may every recitation
                that passes through this site be a light upon his grave. آمِين.
            </p>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <div class="footer-bottom-left">
                <span class="footer-copy">© <?= $footer_year ?> <?= htmlspecialchars(SITE_NAME) ?></span>
                <span class="footer-sep" aria-hidden="true">·</span>
                <span class="footer-muted"><?= htmlspecialchars(SITE_TAGLINE) ?></span>
            </div>
            <div class="footer-bottom-right">
                <a href="<?= SITE_URL ?>/contact" class="footer-bottom-link">Contact</a>
                <span class="footer-sep" aria-hidden="true">·</span>
                <a href="<?= SITE_URL ?>/introduction" class="footer-bottom-link">Adab</a>
                <span class="footer-sep" aria-hidden="true">·</span>
                <a href="#top" class="footer-bottom-link" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Back to top ↑</a>
            </div>
        </div>
    </div>

</footer>

<style>
/* =========================================================
   Footer — refined cream design
   ========================================================= */
.site-footer {
    margin-top: auto;
    background: var(--c-surface-2);
    border-top: 1px solid var(--c-border);
    color: var(--c-text-mute);
    font-size: .92rem;
    position: relative;
}

/* ---------- Ornamental divider ---------- */
.footer-ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    padding: 2rem var(--pad) 0;
    max-width: var(--container);
    margin: 0 auto;
}
.footer-ornament-line {
    height: 1px;
    flex: 1;
    max-width: 180px;
    background: linear-gradient(to right, transparent, var(--c-border-hi), transparent);
}
.footer-ornament-mark {
    font-family: var(--font-ar);
    font-size: 1.1rem;
    color: var(--c-text-faint);
    padding: 0 .5rem;
    letter-spacing: .5px;
}

/* ---------- Main grid ---------- */
.footer-main {
    padding: 2rem var(--pad) 2.5rem;
}
.footer-inner {
    max-width: var(--container);
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem 2.5rem;
}

@media (min-width: 780px) {
    .footer-inner { grid-template-columns: 2fr 1fr 1fr 1fr; }
}

@media (min-width: 540px) and (max-width: 779px) {
    .footer-inner { grid-template-columns: 1fr 1fr; }
    .footer-brand-col { grid-column: 1 / -1; }
}

/* ---------- Brand column ---------- */
.footer-brand-col { max-width: 380px; }

.footer-brand {
    display: inline-flex;
    align-items: center;
    gap: .7rem;
    text-decoration: none;
    color: var(--c-text-soft);
    margin-bottom: 1rem;
}
.footer-brand:hover { opacity: .85; }

.footer-brand-mark {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ede4d2 0%, #d9ccb3 100%);
    display: grid;
    place-items: center;
    font-family: var(--font-ar);
    font-size: 1.15rem;
    color: var(--c-text-soft);
    flex-shrink: 0;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 2px 6px -2px rgba(0,0,0,.1);
}
.footer-brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
}
.footer-brand-ar {
    font-family: var(--font-ar);
    font-size: 1.05rem;
    color: var(--c-text-soft);
}
.footer-brand-sub {
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    color: var(--c-text-faint);
    font-weight: 500;
    margin-top: 2px;
}

.footer-blessing-ar {
    font-size: 1.25rem;
    color: var(--c-text-soft);
    text-align: center;
    margin: .75rem 0 .9rem;
    line-height: 1.5;
    direction: rtl;
}

.footer-tagline {
    font-size: .88rem;
    color: var(--c-text-mute);
    line-height: 1.65;
    margin: 0 0 1.25rem;
}

.footer-mini-cta { margin-top: 1.25rem; }
.footer-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .65rem 1.15rem;
    background: var(--c-text-soft);
    color: #fdfaf5;
    border-radius: 999px;
    text-decoration: none;
    font-size: .88rem;
    font-weight: 500;
    transition: all .2s;
    min-height: 42px;
}
.footer-cta-btn:hover {
    background: #5a4d3a;
    transform: translateY(-1px);
}
.footer-cta-btn span { font-size: 1rem; line-height: 1; }

/* ---------- Columns ---------- */
.footer-col-title {
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    color: var(--c-text-faint);
    font-weight: 600;
    margin: 0 0 .85rem;
}

.footer-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: .55rem;
}
.footer-list a {
    color: var(--c-text-soft);
    text-decoration: none;
    font-size: .9rem;
    transition: color .15s, padding-left .2s;
    display: inline-block;
    padding: .15rem 0;
}
.footer-list a:hover {
    color: var(--c-text);
    padding-left: 3px;
}

/* =========================================================
   Dedication Block
   ========================================================= */
.footer-dedication {
    background: linear-gradient(135deg, #efe8da 0%, #e5dcc9 100%);
    border-top: 1px solid var(--c-border);
    border-bottom: 1px solid var(--c-border);
    padding: 2.25rem var(--pad);
    text-align: center;
}
.footer-dedication-inner {
    max-width: 640px;
    margin: 0 auto;
}
.footer-dedication-ar {
    font-family: var(--font-ar);
    font-size: 1.15rem;
    color: var(--c-text-mute);
    margin-bottom: 1rem;
    letter-spacing: .3px;
    direction: rtl;
}
.footer-dedication-text {
    font-size: 1rem;
    line-height: 1.85;
    color: var(--c-text-soft);
    margin: 0 0 1rem;
}
.footer-dedication-name {
    font-size: 1.15rem;
    color: var(--c-text);
    font-weight: 600;
    display: inline-block;
    margin-top: .35rem;
}
.footer-dedication-name-ar {
    font-family: var(--font-ar);
    font-size: 1.35rem;
    color: var(--c-text-soft);
    display: inline-block;
    margin-left: .5rem;
    direction: rtl;
    letter-spacing: .5px;
}
.footer-dedication-dua {
    font-size: .88rem;
    line-height: 1.7;
    color: var(--c-text-mute);
    font-style: italic;
    margin: 0;
    max-width: 540px;
    margin-inline: auto;
    padding-top: 1rem;
    border-top: 1px dashed var(--c-border);
}

/* ---------- Bottom bar ---------- */
.footer-bottom {
    border-top: 1px solid var(--c-border);
    background: var(--c-surface);
    padding: 1rem var(--pad);
}
.footer-bottom-inner {
    max-width: var(--container);
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    font-size: .82rem;
    color: var(--c-text-faint);
}
.footer-bottom-left,
.footer-bottom-right {
    display: flex;
    align-items: center;
    gap: .5rem;
    flex-wrap: wrap;
}
.footer-sep {
    opacity: .4;
    color: var(--c-text-faint);
}
.footer-bottom-link {
    color: var(--c-text-mute);
    text-decoration: none;
    transition: color .15s;
}
.footer-bottom-link:hover { color: var(--c-text-soft); }

.footer-copy {
    color: var(--c-text-mute);
    font-weight: 500;
}
.footer-muted { color: var(--c-text-faint); }

/* ---------- Mobile ---------- */
@media (max-width: 540px) {
    .footer-main { padding: 1.5rem var(--pad) 2rem; }
    .footer-ornament { padding-top: 1.5rem; }
    .footer-brand-col { max-width: none; }
    .footer-blessing-ar { font-size: 1.1rem; }
    .footer-bottom-inner {
        justify-content: center;
        text-align: center;
        flex-direction: column;
        gap: .5rem;
    }
    .footer-bottom-left,
    .footer-bottom-right {
        justify-content: center;
    }
    .footer-dedication { padding: 1.75rem var(--pad); }
    .footer-dedication-name { font-size: 1.05rem; }
    .footer-dedication-name-ar { font-size: 1.15rem; margin-left: 0; }
    .footer-dedication-text { font-size: .92rem; line-height: 1.7; }
    .footer-dedication-dua { font-size: .82rem; }
}

/* Print-friendly */
@media print {
    .site-footer { display: none; }
}
</style>

<?php if (!empty($page_js)): foreach ((array)$page_js as $js): ?>
    <script src="<?= htmlspecialchars($js) ?>" defer></script>
<?php endforeach; endif; ?>
</body>
</html>