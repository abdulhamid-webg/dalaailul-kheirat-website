/* =========================================================
   Bookmarks & progress helpers — optional global utilities
   ========================================================= */
(function () {
    'use strict';

    if (!window.SITE_URL || !window.CSRF_TOKEN) {
        console.warn('bookmarks.js: SITE_URL / CSRF_TOKEN missing.');
        return;
    }

    window.Dalail = window.Dalail || {};

    /**
     * Toggle a bookmark for the given passage.
     * Returns a Promise resolving to { ok, state }.
     */
    window.Dalail.toggleBookmark = function (passageId) {
        return fetch(
            // FIXED: was SITE_URL + '/pages/bookmarks.php' — should be root
            SITE_URL + '/bookmarks.php?action=toggle&passage_id=' + encodeURIComponent(passageId),
            {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: '_csrf=' + encodeURIComponent(CSRF_TOKEN)
            }
        ).then(function (r) { return r.json(); });
    };

    /**
     * Mark a chapter as read.
     * Returns a Promise resolving to { ok, state }.
     */
    window.Dalail.markRead = function (chapterId) {
        return fetch(
            // FIXED: was SITE_URL + '/pages/reading-progress.php' — should be root
            SITE_URL + '/reading-progress.php?action=mark&chapter_id=' + encodeURIComponent(chapterId),
            {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: '_csrf=' + encodeURIComponent(CSRF_TOKEN)
            }
        ).then(function (r) { return r.json(); });
    };

    console.log('Dalail helpers loaded:', Object.keys(window.Dalail));
})();