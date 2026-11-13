/* =========================================================
   Dalāʾil al-Khayrāt — Main JavaScript
   Lightweight, no dependencies
   ========================================================= */
(function () {
    'use strict';

    /* ---------- Smooth scroll for in-page anchors ---------- */
    document.addEventListener('click', function (e) {
        const a = e.target.closest('a[href^="#"]');
        if (!a) return;
        const id = a.getAttribute('href');
        if (id.length < 2) return;
        const el = document.querySelector(id);
        if (!el) return;
        e.preventDefault();
        const y = el.getBoundingClientRect().top + window.pageYOffset - 80;
        window.scrollTo({ top: y, behavior: 'smooth' });
    });

    /* ---------- Scroll reveal (progressive enhancement) ---------- */
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(function (el) { io.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ---------- Auto-dismiss flash alerts ---------- */
    document.querySelectorAll('.alert-success, .alert-info').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .4s ease, transform .4s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(function () { el.remove(); }, 450);
        }, 6000);
    });

    /* ---------- External link safety ---------- */
    document.querySelectorAll('a[target="_blank"]').forEach(function (a) {
        if (!a.rel) a.rel = 'noopener noreferrer';
    });

    /* ---------- Header shrink on scroll (subtle) ---------- */
    const nav = document.querySelector('.site-nav');
    if (nav) {
        let lastY = 0;
        window.addEventListener('scroll', function () {
            const y = window.pageYOffset;
            if (y > 80 && y > lastY) {
                nav.style.boxShadow = '0 2px 12px rgba(0,0,0,.06)';
            } else if (y < 40) {
                nav.style.boxShadow = 'none';
            }
            lastY = y;
        }, { passive: true });
    }

})();

/* ---------- Reveal styles (injected once) ---------- */
(function () {
    if (document.getElementById('reveal-styles')) return;
    const s = document.createElement('style');
    s.id = 'reveal-styles';
    s.textContent =
        '.reveal{opacity:0;transform:translateY(12px);transition:opacity .5s ease,transform .5s ease}' +
        '.reveal.is-visible{opacity:1;transform:none}' +
        '@media (prefers-reduced-motion: reduce){.reveal{opacity:1;transform:none;transition:none}}';
    document.head.appendChild(s);
})();