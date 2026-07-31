/**
 * ============================================================
 * SWCMS Debug Logger — Development-only diagnostic system
 * @owner: public/js/debug.js
 *
 * Usage:
 *   // Enable in browser console:
 *   localStorage.setItem('swcms_debug', '1');
 *   location.reload();
 *
 *   // Disable:
 *   localStorage.removeItem('swcms_debug');
 *
 *   // Log levels:
 *   SWCMS.log.info('sidebar', 'Collapsed');
 *   SWCMS.log.warn('map', 'Tile load slow', { ms: 3200 });
 *   SWCMS.log.error('evac', 'Save failed', error);
 *   SWCMS.log.debug('panel', 'State', { open: true });
 *
 *   // CSS diagnostics:
 *   SWCMS.css.inspect('.sidebar');       // Shows computed styles
 *   SWCMS.css.specificity('.sidebar');   // Shows which rules win
 *   SWCMS.css.unused();                 // Lists unused selectors (slow)
 * ============================================================
 */
(function () {
    'use strict';

    const ENABLED = localStorage.getItem('swcms_debug') === '1';
    const COLORS = {
        info:  'color:#3b82f6;font-weight:700',
        warn:  'color:#f59e0b;font-weight:700',
        error: 'color:#ef4444;font-weight:700',
        debug: 'color:#8b5cf6;font-weight:700',
    };
    const MODULE_COLORS = {
        sidebar: '#10b981',
        map:     '#3b82f6',
        evac:    '#ef4444',
        panel:   '#8b5cf6',
        density: '#f59e0b',
        layout:  '#64748b',
    };

    function noop() {}

    /**
     * Structured logger with module grouping
     */
    const log = ENABLED ? {
        info(module, msg, data) {
            const mColor = MODULE_COLORS[module] || '#64748b';
            console.log(
                `%c[SWCMS] %c${module} %c${msg}`,
                'color:#94a3b8;font-weight:400',
                `color:${mColor};font-weight:700`,
                COLORS.info,
                data !== undefined ? data : ''
            );
        },
        warn(module, msg, data) {
            console.warn(
                `%c[SWCMS] %c${module} %c⚠ ${msg}`,
                'color:#94a3b8',
                `color:${MODULE_COLORS[module] || '#64748b'};font-weight:700`,
                COLORS.warn,
                data !== undefined ? data : ''
            );
        },
        error(module, msg, data) {
            console.error(
                `%c[SWCMS] %c${module} %c✖ ${msg}`,
                'color:#94a3b8',
                `color:${MODULE_COLORS[module] || '#64748b'};font-weight:700`,
                COLORS.error,
                data !== undefined ? data : ''
            );
        },
        debug(module, msg, data) {
            console.debug(
                `%c[SWCMS] %c${module} %c${msg}`,
                'color:#94a3b8',
                `color:${MODULE_COLORS[module] || '#64748b'};font-weight:700`,
                COLORS.debug,
                data !== undefined ? data : ''
            );
        },
        group(label) { console.group(`%c[SWCMS] ${label}`, 'color:#3b82f6;font-weight:700'); },
        groupEnd() { console.groupEnd(); },
        table(data) { console.table(data); },
    } : {
        info: noop, warn: noop, error: noop, debug: noop,
        group: noop, groupEnd: noop, table: noop,
    };

    /**
     * CSS diagnostic utilities
     */
    const css = ENABLED ? {
        /** Show computed styles for a selector */
        inspect(selector) {
            const el = document.querySelector(selector);
            if (!el) { log.error('css', `Element not found: ${selector}`); return; }
            const computed = getComputedStyle(el);
            const interesting = [
                'width', 'min-width', 'max-width', 'height',
                'display', 'position', 'z-index', 'overflow',
                'transition', 'transform', 'opacity',
                'margin', 'padding', 'flex', 'gap',
            ];
            log.group(`CSS Inspect: ${selector}`);
            const result = {};
            interesting.forEach(prop => { result[prop] = computed.getPropertyValue(prop); });
            log.table(result);
            log.groupEnd();
        },

        /** Show which stylesheet rules match a selector */
        specificity(selector) {
            const el = document.querySelector(selector);
            if (!el) { log.error('css', `Element not found: ${selector}`); return; }
            log.group(`CSS Rules: ${selector}`);
            try {
                const sheets = Array.from(document.styleSheets);
                const matches = [];
                sheets.forEach(sheet => {
                    try {
                        Array.from(sheet.cssRules || []).forEach(rule => {
                            if (rule.selectorText && el.matches(rule.selectorText)) {
                                matches.push({
                                    selector: rule.selectorText,
                                    file: sheet.href ? sheet.href.split('/').pop().split('?')[0] : 'inline',
                                    properties: rule.style.length,
                                });
                            }
                        });
                    } catch (e) { /* cross-origin stylesheet — skip */ }
                });
                if (matches.length) log.table(matches);
                else log.info('css', 'No matching rules found');
            } catch (e) { log.error('css', 'Failed to read stylesheets', e); }
            log.groupEnd();
        },
    } : { inspect: noop, specificity: noop };

    // Expose globally
    window.SWCMS = window.SWCMS || {};
    window.SWCMS.log = log;
    window.SWCMS.css = css;

    if (ENABLED) {
        console.log(
            '%c🛡️ SWCMS Debug Mode Active %c— disable with: localStorage.removeItem("swcms_debug")',
            'background:#0f172a;color:#10b981;padding:4px 8px;border-radius:4px;font-weight:700',
            'color:#64748b;font-weight:400'
        );
    }
})();
