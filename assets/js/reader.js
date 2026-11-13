/* =========================================================
   Reader JS — font size, bookmarks, progress, TOC, share, print
   ========================================================= */
(function () {
    'use strict';

    const wrap = document.querySelector('.reader-wrap');
    if (!wrap) return;

    /* ---------- Font size control ---------- */
    const sizeKey = 'dalail_reader_font_size';
    const savedSize = localStorage.getItem(sizeKey) || 'md';
    wrap.setAttribute('data-font-size', savedSize);

    document.querySelectorAll('[data-font-size]').forEach(function (btn) {
        if (btn === wrap) return;
        btn.addEventListener('click', function () {
            const size = btn.getAttribute('data-font-size');
            wrap.setAttribute('data-font-size', size);
            localStorage.setItem(sizeKey, size);
            document.querySelectorAll('.reader-controls [data-font-size]').forEach(function (b) {
                b.classList.toggle('active', b.getAttribute('data-font-size') === size);
            });
        });
        btn.classList.toggle('active', btn.getAttribute('data-font-size') === savedSize);
    });

    /* ---------- Bookmark toggle ---------- */
    document.querySelectorAll('[data-bookmark]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const passageId = btn.getAttribute('data-bookmark');
            btn.disabled = true;

            fetch(SITE_URL + '/pages/bookmarks.php?action=toggle&passage_id=' + passageId, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: '_csrf=' + encodeURIComponent(CSRF_TOKEN)
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                btn.disabled = false;
                if (data.ok) {
                    const isBookmarked = data.state === 'added';
                    btn.classList.toggle('bookmarked', isBookmarked);
                    btn.textContent = isBookmarked ? '★ Bookmarked' : '☆ Bookmark';
                    btn.closest('.passage').classList.toggle('is-bookmarked', isBookmarked);
                } else {
                    alert(data.message || 'Could not update bookmark. Please log in.');
                }
            })
            .catch(function () {
                btn.disabled = false;
                alert('Network error.');
            });
        });
    });

    /* ---------- Mark chapter as read ---------- */
    const markReadBtn = document.getElementById('markRead');
    if (markReadBtn) {
        markReadBtn.addEventListener('click', function () {
            const chapterId = markReadBtn.getAttribute('data-chapter');
            markReadBtn.disabled = true;
            markReadBtn.textContent = 'Saving…';

            fetch(SITE_URL + '/pages/reading-progress.php?action=mark&chapter_id=' + chapterId, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: '_csrf=' + encodeURIComponent(CSRF_TOKEN)
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                markReadBtn.disabled = false;
                if (data.ok) {
                    markReadBtn.textContent = '✓ Marked as Read';
                    markReadBtn.style.background = '#eaf3ec';
                    markReadBtn.style.color = '#2f5233';
                    markReadBtn.style.borderColor = '#b9d3bd';
                } else {
                    markReadBtn.textContent = 'Mark as Read';
                    alert(data.message || 'Could not mark as read. Please log in.');
                }
            })
            .catch(function () {
                markReadBtn.disabled = false;
                markReadBtn.textContent = 'Mark as Read';
                alert('Network error.');
            });
        });
    }

    /* ---------- TOC toggle (mobile) ---------- */
    const tocToggle = document.getElementById('readerTocToggle');
    const tocBody = document.getElementById('readerTocBody');
    if (tocToggle && tocBody) {
        tocToggle.addEventListener('click', function () {
            var open = tocBody.classList.toggle('open');
            tocToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- Smooth scroll to passage when TOC link clicked ---------- */
    document.querySelectorAll('.reader-toc-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var href = link.getAttribute('href');
            if (!href || href.charAt(0) !== '#') return;
            var target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            var offset = target.getBoundingClientRect().top + window.pageYOffset - 90;
            window.scrollTo({ top: offset, behavior: 'smooth' });
            if (window.innerWidth < 1000 && tocBody && tocBody.classList.contains('open')) {
                tocBody.classList.remove('open');
                if (tocToggle) tocToggle.setAttribute('aria-expanded', 'false');
            }
            history.replaceState(null, '', href);
        });
    });

    /* ---------- Per-passage share ---------- */
    document.querySelectorAll('[data-share-passage]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var pid = btn.getAttribute('data-share-passage');
            var title = btn.getAttribute('data-share-title') || 'Passage';
            // FIXED: proper URL building with #passage- instead of /passage-
            var url = window.location.origin + window.location.pathname + '#passage-' + pid;
            var shareText = title + ' — ' + document.title;

            if (navigator.share) {
                navigator.share({ title: shareText, url: url }).catch(function () {});
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function () {
                    var original = btn.textContent;
                    btn.textContent = '✓ Copied';
                    setTimeout(function () { btn.textContent = original; }, 1800);
                });
            } else {
                prompt('Copy this link:', url);
            }
        });
    });

    /* ---------- Print button ---------- */
    var printBtn = document.getElementById('printReader');
    if (printBtn) {
        printBtn.addEventListener('click', function () { window.print(); });
    }

    /* ---------- Page share (whole day) ---------- */
    var shareBtn = document.getElementById('shareReader');
    if (shareBtn) {
        shareBtn.addEventListener('click', function () {
            var url = window.location.href;
            if (navigator.share) {
                navigator.share({ title: document.title, url: url }).catch(function () {});
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function () {
                    shareBtn.textContent = '✓ Copied';
                    setTimeout(function () { shareBtn.textContent = '🔗 Share'; }, 1800);
                });
            }
        });
    }

    /* ---------- Auto-scroll to hash on load ---------- */
    if (window.location.hash && window.location.hash.indexOf('#passage-') === 0) {
        var target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(function () {
                var offset = target.getBoundingClientRect().top + window.pageYOffset - 90;
                window.scrollTo({ top: offset, behavior: 'smooth' });
            }, 200);
        }
    }

    /* ---------- Auto-dismiss flash ---------- */
    document.querySelectorAll('.alert-success, .alert-info').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 450);
        }, 5000);
    });
})();