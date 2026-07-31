/**
 * ============================================================================
 * THEME SELECTOR MODULE — Programs & Events
 * ============================================================================
 * Provides preset color palettes + custom picker + live preview.
 * Stores theme as JSON: { primary, secondary, accent }
 *
 * Usage:
 *   PgmThemeSelector.init({
 *       container:    document.getElementById('themeSelector'),
 *       colorInput:   document.getElementById('colorInput'),
 *       themeInput:   document.getElementById('themeColorsInput'),
 *       previewCard:  document.getElementById('themePreviewCard'),
 *       existing:     { primary: '#2563eb', secondary: '#60a5fa', accent: '#dbeafe' }
 *   })
 * ============================================================================
 */
window.PgmThemeSelector = (function () {
    'use strict';

    // ── Preset Palettes ──
    var PRESETS = [
        { name: 'Government Blue',  primary: '#1e40af', secondary: '#3b82f6', accent: '#dbeafe', icon: 'fas fa-landmark' },
        { name: 'Forest Green',     primary: '#166534', secondary: '#22c55e', accent: '#dcfce7', icon: 'fas fa-tree' },
        { name: 'Warm Earth',       primary: '#92400e', secondary: '#f59e0b', accent: '#fef3c7', icon: 'fas fa-mountain' },
        { name: 'Sunrise',          primary: '#c2410c', secondary: '#f97316', accent: '#ffedd5', icon: 'fas fa-sun' },
        { name: 'Ocean',            primary: '#155e75', secondary: '#06b6d4', accent: '#cffafe', icon: 'fas fa-water' },
        { name: 'Modern Purple',    primary: '#581c87', secondary: '#a855f7', accent: '#f3e8ff', icon: 'fas fa-gem' },
        { name: 'Professional Gray',primary: '#1f2937', secondary: '#6b7280', accent: '#f3f4f6', icon: 'fas fa-briefcase' },
        { name: 'Emergency Red',    primary: '#991b1b', secondary: '#ef4444', accent: '#fee2e2', icon: 'fas fa-exclamation-triangle' },
        { name: 'Healthcare',       primary: '#065f46', secondary: '#10b981', accent: '#d1fae5', icon: 'fas fa-heartbeat' },
        { name: 'Education',        primary: '#1e3a8a', secondary: '#6366f1', accent: '#e0e7ff', icon: 'fas fa-graduation-cap' },
        { name: 'Agriculture',      primary: '#365314', secondary: '#84cc16', accent: '#ecfccb', icon: 'fas fa-seedling' },
        { name: 'Community',        primary: '#7c2d12', secondary: '#ea580c', accent: '#fed7aa', icon: 'fas fa-users' },
    ];

    var state = {
        selected: null, // Preset name or 'custom'
        primary: '#f59e0b',
        secondary: '#fbbf24',
        accent: '#fef3c7',
    };

    var els = {};

    /**
     * Initialize the theme selector.
     */
    function init(config) {
        els.container   = config.container;
        els.colorInput  = config.colorInput;
        els.themeInput  = config.themeInput;
        els.previewCard = config.previewCard;
        els.onChange    = config.onChange || null;

        // Load existing theme if editing
        if (config.existing && config.existing.primary) {
            state.primary   = config.existing.primary;
            state.secondary = config.existing.secondary || _lighten(config.existing.primary, 30);
            state.accent    = config.existing.accent || _lighten(config.existing.primary, 80);

            // Check if it matches a preset
            var match = PRESETS.find(function(p) {
                return p.primary === state.primary && p.secondary === state.secondary;
            });
            state.selected = match ? match.name : 'custom';
        }

        _renderPalettes();
        _renderCustomPicker();
        _updatePreview();
        _writeValues();
    }

    /**
     * Render the preset palette grid.
     */
    function _renderPalettes() {
        var grid = document.createElement('div');
        grid.className = 'pgmc-palette-grid';

        PRESETS.forEach(function (preset) {
            var card = document.createElement('div');
            card.className = 'pgmc-palette-card' + (state.selected === preset.name ? ' active' : '');
            card.setAttribute('data-preset', preset.name);

            card.innerHTML =
                '<div class="pgmc-palette-swatches">' +
                    '<span class="pgmc-swatch" style="background:' + preset.primary + ';"></span>' +
                    '<span class="pgmc-swatch" style="background:' + preset.secondary + ';"></span>' +
                    '<span class="pgmc-swatch" style="background:' + preset.accent + ';"></span>' +
                '</div>' +
                '<div class="pgmc-palette-label">' +
                    '<i class="' + preset.icon + '"></i> ' + preset.name +
                '</div>';

            card.addEventListener('click', function () {
                _selectPreset(preset);
            });

            grid.appendChild(card);
        });

        els.container.appendChild(grid);
        els.paletteGrid = grid;
    }

    /**
     * Render the custom color picker section.
     */
    function _renderCustomPicker() {
        var wrapper = document.createElement('div');
        wrapper.className = 'pgmc-custom-picker';
        wrapper.innerHTML =
            '<div class="pgmc-custom-header">' +
                '<span class="pgmc-custom-label"><i class="fas fa-palette"></i> Custom Colors</span>' +
                '<button type="button" class="pgmc-custom-toggle" id="pgmcCustomToggle">' +
                    '<i class="fas fa-sliders-h"></i> Customize' +
                '</button>' +
            '</div>' +
            '<div class="pgmc-custom-fields" id="pgmcCustomFields" style="display:none;">' +
                '<div class="pgmc-color-row">' +
                    '<label>Primary</label>' +
                    '<input type="color" id="pgmcPrimary" value="' + state.primary + '">' +
                    '<span class="pgmc-hex" id="pgmcPrimaryHex">' + state.primary + '</span>' +
                '</div>' +
                '<div class="pgmc-color-row">' +
                    '<label>Secondary</label>' +
                    '<input type="color" id="pgmcSecondary" value="' + state.secondary + '">' +
                    '<span class="pgmc-hex" id="pgmcSecondaryHex">' + state.secondary + '</span>' +
                '</div>' +
                '<div class="pgmc-color-row">' +
                    '<label>Accent</label>' +
                    '<input type="color" id="pgmcAccent" value="' + state.accent + '">' +
                    '<span class="pgmc-hex" id="pgmcAccentHex">' + state.accent + '</span>' +
                '</div>' +
            '</div>';

        els.container.appendChild(wrapper);

        // Toggle custom fields
        document.getElementById('pgmcCustomToggle').addEventListener('click', function () {
            var fields = document.getElementById('pgmcCustomFields');
            var isVisible = fields.style.display !== 'none';
            fields.style.display = isVisible ? 'none' : 'flex';
            this.innerHTML = isVisible
                ? '<i class="fas fa-sliders-h"></i> Customize'
                : '<i class="fas fa-times"></i> Close';
        });

        // Color change listeners
        ['Primary', 'Secondary', 'Accent'].forEach(function (key) {
            var input = document.getElementById('pgmc' + key);
            input.addEventListener('input', function () {
                state[key.toLowerCase()] = this.value;
                state.selected = 'custom';
                document.getElementById('pgmc' + key + 'Hex').textContent = this.value;
                _clearActivePreset();
                _updatePreview();
                _writeValues();
            });
        });
    }

    /**
     * Select a preset palette.
     */
    function _selectPreset(preset) {
        state.selected  = preset.name;
        state.primary   = preset.primary;
        state.secondary = preset.secondary;
        state.accent    = preset.accent;

        // Update UI
        _clearActivePreset();
        var card = els.paletteGrid.querySelector('[data-preset="' + preset.name + '"]');
        if (card) card.classList.add('active');

        // Update custom pickers
        var p = document.getElementById('pgmcPrimary');
        var s = document.getElementById('pgmcSecondary');
        var a = document.getElementById('pgmcAccent');
        if (p) { p.value = preset.primary; document.getElementById('pgmcPrimaryHex').textContent = preset.primary; }
        if (s) { s.value = preset.secondary; document.getElementById('pgmcSecondaryHex').textContent = preset.secondary; }
        if (a) { a.value = preset.accent; document.getElementById('pgmcAccentHex').textContent = preset.accent; }

        _updatePreview();
        _writeValues();

        if (window.PgmFormProtection) {
            window.PgmFormProtection.markDirty();
        }
    }

    function _clearActivePreset() {
        if (els.paletteGrid) {
            els.paletteGrid.querySelectorAll('.pgmc-palette-card').forEach(function (c) {
                c.classList.remove('active');
            });
        }
    }

    /**
     * Update the live preview card.
     */
    function _updatePreview() {
        if (!els.previewCard) return;

        els.previewCard.innerHTML =
            '<div class="pgmc-preview-banner" style="background:linear-gradient(135deg,' + state.primary + ',' + state.secondary + ');">' +
                '<span class="pgmc-preview-badge" style="background:' + state.primary + ';">Active</span>' +
            '</div>' +
            '<div class="pgmc-preview-body">' +
                '<div class="pgmc-preview-type" style="color:' + state.primary + ';">Program Type</div>' +
                '<div class="pgmc-preview-title">Program Name</div>' +
                '<div class="pgmc-preview-meta">' +
                    '<span class="pgmc-preview-tag" style="background:' + state.accent + ';color:' + state.primary + ';">' +
                        '<i class="fas fa-users"></i> 24 beneficiaries' +
                    '</span>' +
                    '<span class="pgmc-preview-tag" style="background:' + state.accent + ';color:' + state.primary + ';">' +
                        '<i class="fas fa-home"></i> Household' +
                    '</span>' +
                '</div>' +
            '</div>' +
            '<div class="pgmc-preview-footer" style="border-top:1px solid ' + state.accent + ';">' +
                '<span class="pgmc-preview-btn" style="background:' + state.accent + ';color:' + state.primary + ';">' +
                    '<i class="fas fa-arrow-right"></i> Open' +
                '</span>' +
                '<span class="pgmc-preview-btn" style="background:' + state.primary + ';color:#fff;">' +
                    '<i class="fas fa-check"></i> Claim' +
                '</span>' +
            '</div>';
    }

    /**
     * Write current values to hidden inputs.
     */
    function _writeValues() {
        if (els.colorInput) {
            els.colorInput.value = state.primary;
        }
        if (els.themeInput) {
            els.themeInput.value = JSON.stringify({
                primary:   state.primary,
                secondary: state.secondary,
                accent:    state.accent,
            });
        }

        // Fire external callback
        if (els.onChange) {
            els.onChange({ primary: state.primary, secondary: state.secondary, accent: state.accent });
        }
    }

    /**
     * Simple color lightening helper.
     */
    function _lighten(hex, percent) {
        hex = hex.replace('#', '');
        var r = parseInt(hex.substr(0, 2), 16);
        var g = parseInt(hex.substr(2, 2), 16);
        var b = parseInt(hex.substr(4, 2), 16);
        r = Math.min(255, r + Math.round((255 - r) * percent / 100));
        g = Math.min(255, g + Math.round((255 - g) * percent / 100));
        b = Math.min(255, b + Math.round((255 - b) * percent / 100));
        return '#' + [r, g, b].map(function (c) { return c.toString(16).padStart(2, '0'); }).join('');
    }

    return { init: init, PRESETS: PRESETS };
})();
