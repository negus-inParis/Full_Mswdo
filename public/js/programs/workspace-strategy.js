/**
 * ============================================================================
 * ENROLLMENT STRATEGY ENGINE — Frontend Module
 * ============================================================================
 * Extends (not replaces) the existing BWSWorkspace module.
 *
 * Handles: Strategy selection, exemption mode, draft management,
 *          enhanced confirmation with duplicate warnings.
 *
 * Architecture: Hooks into existing BWSWorkspace namespace via events
 *               and shared DOM references.
 * ============================================================================
 */
window.BWSStrategy = (function () {
    'use strict';

    // ── State ──
    var programId, programSlug, csrf;
    var strategies = [];
    var activeDraft = null;
    var currentStrategy = 'manual';
    var isExemptionMode = false;
    var dropdownOpen = false;

    // ── DOM Cache ──
    var dom = {};

    // =========================================================================
    // INIT
    // =========================================================================

    function init() {
        var root = document.getElementById('workspaceRoot');
        if (!root) return;

        programId = root.dataset.programId;
        csrf = root.dataset.csrf;

        // Cache DOM elements
        dom.strategyBar    = document.getElementById('strategyBar');
        dom.strategyBtn    = document.getElementById('strategySelectBtn');
        dom.dropdown       = document.getElementById('strategyDropdown');
        dom.dropdownBody   = document.getElementById('strategyDropdownBody');
        dom.activeLabel    = document.getElementById('activeStrategyLabel');
        dom.activeIcon     = document.getElementById('activeStrategyIcon');
        dom.activeBadge    = document.getElementById('activeStrategyBadge');
        dom.draftChip      = document.getElementById('draftChip');
        dom.strategyReset  = document.getElementById('strategyResetBtn');

        // Summary bar elements (strategy-specific)
        dom.summaryExempted   = document.getElementById('summaryExempted');
        dom.summaryEnrolling  = document.getElementById('summaryEnrolling');

        if (!dom.strategyBar) return; // Feature not present in the blade

        bindEvents();
        loadStrategies();

        if (window.SWCMS && window.SWCMS.log) {
            window.SWCMS.log.info('layout', 'Strategy Engine initialized');
        }
    }

    // =========================================================================
    // EVENT BINDING
    // =========================================================================

    function bindEvents() {
        // Strategy dropdown toggle
        if (dom.strategyBtn) {
            dom.strategyBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleDropdown();
            });
        }

        // Close dropdown on outside click
        document.addEventListener('click', function (e) {
            if (dropdownOpen && dom.dropdown && !dom.dropdown.contains(e.target) && !dom.strategyBtn.contains(e.target)) {
                closeDropdown();
            }
        });

        // Reset strategy
        if (dom.strategyReset) {
            dom.strategyReset.addEventListener('click', function () {
                selectStrategy('manual');
            });
        }
    }

    // =========================================================================
    // STRATEGIES — Load & Display
    // =========================================================================

    function loadStrategies() {
        fetch('/programs/' + programId + '/workspace/strategies', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            strategies = data.strategies || [];
            activeDraft = data.active_draft || null;

            renderDropdown();

            // If there's an active draft, restore its strategy
            if (activeDraft) {
                currentStrategy = activeDraft.enrollment_strategy;
                updateStrategyUI();
                updateDraftChip();
                updateSummaryFromDraft();
            }
        })
        .catch(function (err) {
            if (window.SWCMS && window.SWCMS.log) {
                window.SWCMS.log.error('layout', 'Failed to load strategies', err);
            }
        });
    }

    function renderDropdown() {
        if (!dom.dropdownBody) return;

        var html = '';
        strategies.forEach(function (s) {
            var isSelected = s.key === currentStrategy;
            html += '<div class="bws-strategy-option' + (isSelected ? ' selected' : '') + '" data-strategy="' + s.key + '">'
                + '<div class="opt-icon" style="background:' + s.color + '"><i class="fas ' + s.icon + '"></i></div>'
                + '<div class="opt-text">'
                + '<div class="opt-title">' + escapeHtml(s.label);

            if (s.supports_exemptions) {
                html += ' <span style="font-size:9px;padding:2px 6px;border-radius:4px;background:rgba(245,158,11,.1);color:#d97706;font-weight:800;">EXEMPTIONS</span>';
            }

            html += '</div>'
                + '<div class="opt-desc">' + escapeHtml(s.description) + '</div>'
                + '</div>'
                + '<div class="opt-check"><i class="fas fa-check"></i></div>'
                + '</div>';
        });

        dom.dropdownBody.innerHTML = html;

        // Bind click events
        var options = dom.dropdownBody.querySelectorAll('.bws-strategy-option');
        options.forEach(function (opt) {
            opt.addEventListener('click', function () {
                selectStrategy(this.dataset.strategy);
                closeDropdown();
            });
        });
    }

    // =========================================================================
    // STRATEGY SELECTION
    // =========================================================================

    function selectStrategy(strategyKey) {
        currentStrategy = strategyKey;

        // Create or update draft on server
        if (strategyKey === 'manual') {
            // Cancel any active draft if switching back to manual
            if (activeDraft) {
                cancelDraft();
            }
            isExemptionMode = false;
            updateStrategyUI();
            updateDraftChip();
            renderDropdown();
            // Notify workspace to restore manual mode
            notifyWorkspace('manual');
            return;
        }

        // Create/resume draft with new strategy
        fetch('/programs/' + programId + '/workspace/draft', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ strategy: strategyKey }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                activeDraft = data.draft;
                isExemptionMode = data.draft.uses_exemptions;
                updateStrategyUI();
                updateDraftChip();
                updateSummaryFromDraft();
                renderDropdown();
                notifyWorkspace(strategyKey);

                if (window.SWCMS && window.SWCMS.log) {
                    window.SWCMS.log.info('layout', 'Strategy selected: ' + strategyKey, data.draft);
                }
            }
        })
        .catch(function (err) {
            if (window.SWCMS && window.SWCMS.log) {
                window.SWCMS.log.error('layout', 'Failed to create draft', err);
            }
        });
    }

    // =========================================================================
    // EXEMPTIONS
    // =========================================================================

    function addExemption(familyId, memberId, reason) {
        if (!activeDraft) return;

        fetch('/programs/' + programId + '/workspace/draft/' + activeDraft.id + '/exempt', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ family_id: familyId, member_id: memberId || null, reason: reason || null }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                activeDraft = data.draft;
                updateSummaryFromDraft();
                // Mark the row in the grid
                markRowExempted(familyId, memberId, true);
            }
        });
    }

    function removeExemption(familyId, memberId) {
        if (!activeDraft) return;

        fetch('/programs/' + programId + '/workspace/draft/' + activeDraft.id + '/exempt', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ family_id: familyId, member_id: memberId || null }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                activeDraft = data.draft;
                updateSummaryFromDraft();
                markRowExempted(familyId, memberId, false);
            }
        });
    }

    function markRowExempted(familyId, memberId, exempted) {
        var selector = '[data-family-id="' + familyId + '"]';
        if (memberId) selector = '[data-member-id="' + memberId + '"]';
        var row = document.querySelector(selector);
        if (row) {
            if (exempted) {
                row.classList.add('exempted');
            } else {
                row.classList.remove('exempted');
            }
        }
    }

    // =========================================================================
    // PREVIEW & COMMIT
    // =========================================================================

    function previewDraft() {
        if (!activeDraft) return Promise.resolve(null);

        return fetch('/programs/' + programId + '/workspace/draft/' + activeDraft.id + '/preview', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                activeDraft = data.draft;
                return data;
            }
            return null;
        });
    }

    function commitDraft() {
        if (!activeDraft) return Promise.resolve(null);

        return fetch('/programs/' + programId + '/workspace/draft/' + activeDraft.id + '/commit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        })
        .then(function (r) { return r.json(); });
    }

    function cancelDraft() {
        if (!activeDraft) return;

        fetch('/programs/' + programId + '/workspace/draft/' + activeDraft.id, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        })
        .then(function () {
            activeDraft = null;
            isExemptionMode = false;
            updateDraftChip();
        });
    }

    // =========================================================================
    // UI UPDATES
    // =========================================================================

    function updateStrategyUI() {
        var strategy = strategies.find(function (s) { return s.key === currentStrategy; });
        if (!strategy) return;

        // Update button label
        if (dom.activeLabel) dom.activeLabel.textContent = strategy.label;
        if (dom.activeIcon) {
            dom.activeIcon.className = 'fas ' + strategy.icon;
            dom.activeIcon.parentElement.style.background = strategy.color;
        }

        // Show/hide active badge
        if (dom.activeBadge) {
            if (currentStrategy !== 'manual') {
                dom.activeBadge.classList.add('visible');
                dom.activeBadge.querySelector('span').textContent = strategy.label;
            } else {
                dom.activeBadge.classList.remove('visible');
            }
        }

        // Strategy bar active state
        if (dom.strategyBar) {
            dom.strategyBar.classList.toggle('active', currentStrategy !== 'manual');
        }

        // Show/hide reset button
        if (dom.strategyReset) {
            dom.strategyReset.style.display = currentStrategy !== 'manual' ? '' : 'none';
        }

        // Toggle exemption mode styling on workspace
        var workspaceRoot = document.getElementById('workspaceRoot');
        if (workspaceRoot) {
            workspaceRoot.classList.toggle('exemption-mode', isExemptionMode);
        }
    }

    function updateDraftChip() {
        if (!dom.draftChip) return;
        if (activeDraft) {
            dom.draftChip.className = 'bws-draft-chip visible status-' + activeDraft.status;
            dom.draftChip.innerHTML = '<i class="fas fa-file-alt"></i> Draft: ' + activeDraft.status_label;
        } else {
            dom.draftChip.className = 'bws-draft-chip';
        }
    }

    function updateSummaryFromDraft() {
        if (!activeDraft || !activeDraft.summary_data) return;

        var summary = activeDraft.summary_data;

        if (dom.summaryExempted) {
            dom.summaryExempted.textContent = summary.total_exempted || 0;
        }
        if (dom.summaryEnrolling) {
            dom.summaryEnrolling.textContent = summary.total_selected || 0;
        }

        // Update the existing summary bar counters too
        var summarySelected = document.getElementById('summarySelected');
        if (summarySelected) {
            summarySelected.textContent = summary.total_selected || 0;
        }

        // Show summary bar if strategy is active
        var summaryBar = document.getElementById('summaryBar');
        if (summaryBar && currentStrategy !== 'manual') {
            summaryBar.classList.remove('hidden');
        }
    }

    function toggleDropdown() {
        dropdownOpen = !dropdownOpen;
        if (dom.dropdown) {
            dom.dropdown.classList.toggle('show', dropdownOpen);
        }
        if (dom.strategyBtn) {
            dom.strategyBtn.classList.toggle('open', dropdownOpen);
        }
    }

    function closeDropdown() {
        dropdownOpen = false;
        if (dom.dropdown) dom.dropdown.classList.remove('show');
        if (dom.strategyBtn) dom.strategyBtn.classList.remove('open');
    }

    /**
     * Notify the existing workspace module about strategy changes.
     */
    function notifyWorkspace(strategy) {
        // Dispatch a custom event for BWSWorkspace to listen to
        var event = new CustomEvent('bws:strategy-changed', {
            detail: { strategy: strategy, draft: activeDraft, exemptionMode: isExemptionMode }
        });
        document.dispatchEvent(event);
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // =========================================================================
    // PUBLIC API
    // =========================================================================

    return {
        init: init,
        addExemption: addExemption,
        removeExemption: removeExemption,
        previewDraft: previewDraft,
        commitDraft: commitDraft,
        cancelDraft: cancelDraft,
        getActiveDraft: function () { return activeDraft; },
        getCurrentStrategy: function () { return currentStrategy; },
        isExemptionActive: function () { return isExemptionMode; },
    };
})();

// Auto-init on DOM ready
document.addEventListener('DOMContentLoaded', BWSStrategy.init);
