// ==================================
// TILE LAYERS — Raster tile switching (Street / Topo / Satellite)
// ==================================

function _buildTileUrl(type, landmarks) {
    return TILE_URLS[type](landmarks);
}

function _replaceRasterSource(newUrl) {
    // MapLibre does not support setUrl on raster sources, so we
    // rebuild the source+layer, then move it below all vector layers.
    var style = map.getStyle();
    if (!style) return;

    // Remove existing raster layer + source
    if (map.getLayer('raster-tiles-layer')) map.removeLayer('raster-tiles-layer');
    if (map.getSource('raster-tiles')) map.removeSource('raster-tiles');

    // Re-add source with new tiles
    map.addSource('raster-tiles', {
        type: 'raster',
        tiles: [newUrl],
        tileSize: 256,
        maxzoom: 20
    });

    // Find the first non-raster layer to insert below it
    var layers = map.getStyle().layers;
    var beforeId = null;
    for (var i = 0; i < layers.length; i++) {
        if (layers[i].type !== 'raster' && layers[i].type !== 'background') {
            beforeId = layers[i].id;
            break;
        }
    }

    map.addLayer({
        id: 'raster-tiles-layer',
        type: 'raster',
        source: 'raster-tiles'
    }, beforeId);
}

function switchLayer(type, btn) {
    currentLayerType = type;

    // Update mask color for satellite mode
    if (map.getLayer('mask-fill')) {
        if (type === 'satellite') {
            map.setPaintProperty('mask-fill', 'fill-color', '#111827');
            document.getElementById('map').style.backgroundColor = '#111827';
        } else {
            map.setPaintProperty('mask-fill', 'fill-color', '#f8fafc');
            document.getElementById('map').style.backgroundColor = '#f8fafc';
        }
    }

    _replaceRasterSource(_buildTileUrl(type, showLandmarks));

    // Update active state on map type options
    document.querySelectorAll('.map-type-opt').forEach(function(b) { b.classList.remove('active'); });
    if (btn) {
        btn.classList.add('active');
    } else {
        var matched = document.querySelector('.map-type-opt[data-layer="' + type + '"]');
        if (matched) matched.classList.add('active');
    }

    // Close flyout after selection
    document.getElementById('mapTypeFlyout').classList.remove('show');
}

// Toggle map type flyout
function toggleMapTypeFlyout() {
    var flyout = document.getElementById('mapTypeFlyout');
    flyout.classList.toggle('show');
}

// Close flyout when clicking outside
document.addEventListener('click', function(e) {
    var flyout = document.getElementById('mapTypeFlyout');
    var btn = document.getElementById('btnMapType');
    if (flyout && btn && !btn.contains(e.target) && !flyout.contains(e.target)) {
        flyout.classList.remove('show');
    }
});

// Landmarks toggle (icon button version)
function toggleLandmarksBtn() {
    showLandmarks = !showLandmarks;
    var btn = document.getElementById('btnLandmarks');
    if (showLandmarks) {
        btn.classList.add('active');
    } else {
        btn.classList.remove('active');
    }
    updateMapTileUrls();
}

// Legacy support for checkbox
function toggleLandmarks(checked) {
    showLandmarks = checked;
    var btn = document.getElementById('btnLandmarks');
    if (btn) {
        if (showLandmarks) btn.classList.add('active');
        else btn.classList.remove('active');
    }
    updateMapTileUrls();
}

function updateMapTileUrls() {
    _replaceRasterSource(_buildTileUrl(currentLayerType, showLandmarks));
}
