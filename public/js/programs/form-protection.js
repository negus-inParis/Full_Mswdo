/**
 * ============================================================================
 * FORM PROTECTION MODULE — Programs & Events
 * ============================================================================
 * Detects unsaved changes and warns users before navigating away.
 *
 * Usage:
 *   PgmFormProtection.init('programForm');
 * ============================================================================
 */
window.PgmFormProtection = (function () {
    'use strict';

    var isDirty = false;
    var isSubmitting = false;
    var formEl = null;

    /**
     * Initialize form protection on a given form.
     * @param {string} formId  The form element ID
     */
    function init(formId) {
        formEl = document.getElementById(formId);
        if (!formEl) return;

        // Track all input changes
        formEl.addEventListener('input', function () { isDirty = true; });
        formEl.addEventListener('change', function () { isDirty = true; });

        // Track form submission (disable warning on submit)
        formEl.addEventListener('submit', function () {
            isSubmitting = true;
        });

        // Before unload warning
        window.addEventListener('beforeunload', function (e) {
            if (isDirty && !isSubmitting) {
                e.preventDefault();
                e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                return e.returnValue;
            }
        });

        // Intercept cancel button clicks
        var cancelBtns = formEl.querySelectorAll('[data-cancel]');
        cancelBtns.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                if (isDirty) {
                    var confirmed = confirm('You have unsaved changes. Discard and leave?');
                    if (!confirmed) {
                        e.preventDefault();
                        return false;
                    }
                    isDirty = false; // Allow navigation
                }
            });
        });
    }

    /**
     * Programmatically mark the form as dirty (called by other modules).
     */
    function markDirty() {
        isDirty = true;
    }

    /**
     * Programmatically mark the form as clean (e.g. after save).
     */
    function markClean() {
        isDirty = false;
    }

    /**
     * Check if the form has unsaved changes.
     */
    function hasDirtyState() {
        return isDirty;
    }

    return { init: init, markDirty: markDirty, markClean: markClean, hasDirtyState: hasDirtyState };
})();
