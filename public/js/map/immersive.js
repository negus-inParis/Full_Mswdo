// ==================================
// IMMERSIVE MODE — Smooth fullscreen toggle (MapLibre version)
// ==================================

var IMMERSIVE = {
    CSS_TRANSITION_MS: 450,
    REVEAL_BUFFER_MS:  100
};

function toggleImmersive() {
    var appLayout = document.querySelector('.app-layout');
    var mapEl     = document.getElementById('mapContainer');
    if (!appLayout) return;

    // Phase 1: Show overlay to mask stutter
    if (mapEl) mapEl.classList.add('map-transitioning');

    // Phase 2: Toggle immersive state
    var isImmersive = appLayout.classList.toggle('map-immersive');

    // Phase 3: Update buttons
    _updateImmersiveButtons(isImmersive);

    // Phase 4: After layout settles → resize map & reveal
    var delay = IMMERSIVE.CSS_TRANSITION_MS + IMMERSIVE.REVEAL_BUFFER_MS;

    setTimeout(function () {
        if (typeof map !== 'undefined') {
            map.resize();  // MapLibre auto-detects container size change
        }
        if (mapEl) mapEl.classList.remove('map-transitioning');
    }, delay);
}

function _updateImmersiveButtons(isImmersive) {
    var btn = document.getElementById('btnImmersive');
    if (btn) {
        var icon    = btn.querySelector('i');
        var tooltip = btn.querySelector('.btn-tooltip');

        if (isImmersive) {
            if (icon)    icon.className = 'fas fa-compress';
            if (tooltip) tooltip.textContent = 'Exit Immersive';
            btn.classList.add('active');
            btn.setAttribute('title', 'Exit Immersive');
        } else {
            if (icon)    icon.className = 'fas fa-expand';
            if (tooltip) tooltip.textContent = 'Immersive Mode';
            btn.classList.remove('active');
            btn.setAttribute('title', 'Immersive Mode');
        }
    }

    var headerBtn = document.getElementById('btnImmersivePageHeader');
    if (headerBtn) {
        headerBtn.innerHTML = isImmersive
            ? '<i class="fas fa-compress" style="margin-right:6px;"></i> Exit Immersive'
            : '<i class="fas fa-expand" style="margin-right:6px;"></i> Immersive';
    }
}
