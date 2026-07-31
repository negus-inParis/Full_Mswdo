function toggleMapPanels() {
    var detailPanel = document.getElementById('mapDetailPanel');
    if (!detailPanel) return;

    if (!detailPanel.classList.contains('open')) {
        return;
    }

    var btn = document.getElementById('btnToggleAppSidebar');
    var icon = btn ? btn.querySelector('i') : null;

    var isCollapsed = detailPanel.classList.toggle('collapsed');

    if (isCollapsed) {
        if (icon) icon.className = 'fas fa-chevron-right';
        if (btn) btn.setAttribute('title', 'Expand Panel');
    } else {
        if (icon) icon.className = 'fas fa-chevron-left';
        if (btn) btn.setAttribute('title', 'Collapse Panel');
    }

    // MapLibre auto-resizes but we trigger it for safety during CSS transitions
    var count = 0;
    var interval = setInterval(function() {
        if (typeof map !== 'undefined') {
            map.resize();
        }
        count++;
        if (count > 10) clearInterval(interval);
    }, 50);
}
