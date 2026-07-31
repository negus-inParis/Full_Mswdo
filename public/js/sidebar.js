/* ============================================================
   Sidebar — Collapse / Expand with localStorage persistence
   Loaded in layouts/app.blade.php

   Architecture notes:
     - State is driven by data-sidebar="collapsed|expanded" on #appLayout.
     - CSS transitions handle the animation.
     - On page load, a .no-transition class suppresses animations so the
       sidebar snaps to its saved state instantly (no visual replay).
   ============================================================ */
(function () {
    'use strict';

    var STORAGE_KEY = 'swcms_sidebar_collapsed';
    var layout      = document.getElementById('appLayout');
    var toggle      = document.getElementById('sidebarToggle');

    if (!layout || !toggle) return;

    // ── Phase 1: Suppress transitions during initial state restore ──
    layout.classList.add('no-transition');

    var saved = localStorage.getItem(STORAGE_KEY);
    if (saved === '1') {
        layout.setAttribute('data-sidebar', 'collapsed');
        if (window.SWCMS && window.SWCMS.log) {
            window.SWCMS.log.info('sidebar', 'Restoring state: collapsed');
        }
    } else {
        if (window.SWCMS && window.SWCMS.log) {
            window.SWCMS.log.info('sidebar', 'Restoring state: expanded');
        }
    }

    // Force a synchronous reflow so the browser applies the collapsed
    // layout BEFORE we re-enable transitions. Without this, removing
    // .no-transition in the same frame would still trigger animation.
    void layout.offsetHeight;

    // ── Phase 2: Re-enable transitions ──
    layout.classList.remove('no-transition');

    // ── Phase 3: Toggle on click ──
    toggle.addEventListener('click', function () {
        var isCollapsed = layout.getAttribute('data-sidebar') === 'collapsed';
        var nextState = isCollapsed ? 'expanded' : 'collapsed';
        
        if (window.SWCMS && window.SWCMS.log) {
            window.SWCMS.log.info('sidebar', 'Toggling sidebar to ' + nextState);
        }

        if (isCollapsed) {
            layout.setAttribute('data-sidebar', 'expanded');
            localStorage.setItem(STORAGE_KEY, '0');
        } else {
            layout.setAttribute('data-sidebar', 'collapsed');
            localStorage.setItem(STORAGE_KEY, '1');
        }
    });
})();
