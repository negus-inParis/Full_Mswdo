// ==================================
// BARANGAY LAYER — MapLibre GL JS
// ==================================
var currentBrgyName = null;
var brgyFamiliesCache = {};
var activeDetailType = null;
var activeDetailId = null;
var _hoveredBarangayId = null;
var _selectedBarangayId = null;
var _hoverPopup = null;

onMapReady(function() {
    // ── Add barangay GeoJSON source ──
    map.addSource('barangays', {
        type: 'geojson',
        data: balilihanGeoJSON,
        promoteId: 'name'  // Use name as feature ID for feature-state
    });

    // ── Choropleth fill layer ──
    map.addLayer({
        id: 'barangay-fill',
        type: 'fill',
        source: 'barangays',
        paint: {
            'fill-color': [
                'case',
                ['==', ['get', 'count'], 0], '#ecfdf5',
                ['<=', ['get', 'count'], 25], '#6ee7b7',
                ['<=', ['get', 'count'], 75], '#34d399',
                ['<=', ['get', 'count'], 150], '#059669',
                '#065f46'
            ],
            'fill-opacity': [
                'case',
                ['boolean', ['feature-state', 'selected'], false], 0.22,
                ['boolean', ['feature-state', 'hover'], false], 0.22,
                0.12
            ]
        }
    });

    // ── Border line layer ──
    map.addLayer({
        id: 'barangay-line',
        type: 'line',
        source: 'barangays',
        paint: {
            'line-color': [
                'case',
                ['boolean', ['feature-state', 'selected'], false], '#ef4444',
                ['boolean', ['feature-state', 'hover'], false], '#ef4444',
                '#a3a3a3'
            ],
            'line-width': [
                'case',
                ['boolean', ['feature-state', 'selected'], false], 3,
                ['boolean', ['feature-state', 'hover'], false], 2.5,
                1.2
            ],
            'line-opacity': [
                'case',
                ['boolean', ['feature-state', 'selected'], false], 1,
                ['boolean', ['feature-state', 'hover'], false], 1,
                0.6
            ]
        },
        layout: {
            'line-cap': 'round',
            'line-join': 'round'
        }
    });

    // ── Selected barangay dashed overlay (separate layer for dasharray) ──
    map.addLayer({
        id: 'barangay-selected-dash',
        type: 'line',
        source: 'barangays',
        paint: {
            'line-color': '#ef4444',
            'line-width': 3,
            'line-opacity': [
                'case',
                ['boolean', ['feature-state', 'selected'], false], 1,
                0
            ],
            'line-dasharray': [8, 8]
        },
        layout: {
            'line-cap': 'round',
            'line-join': 'round'
        }
    });

    // Create reusable hover popup
    _hoverPopup = new maplibregl.Popup({
        closeButton: false,
        closeOnClick: false,
        offset: [0, -10],
        className: 'custom-tooltip'
    });

    // ── Hover events ──
    map.on('mousemove', 'barangay-fill', function(e) {
        if (typeof pickMode !== 'undefined' && pickMode) return;
        if (!e.features || e.features.length === 0) return;

        var feature = e.features[0];
        var name = feature.properties.name;
        var featureId = name;

        map.getCanvas().style.cursor = 'pointer';

        // Clear previous hover
        if (_hoveredBarangayId !== null && _hoveredBarangayId !== featureId) {
            map.setFeatureState({ source: 'barangays', id: _hoveredBarangayId }, { hover: false });
        }

        _hoveredBarangayId = featureId;
        map.setFeatureState({ source: 'barangays', id: featureId }, { hover: true });

        // Tooltip
        var count = feature.properties.count || 0;
        var html = '<div style="font-family:\'Sora\',sans-serif;font-weight:700;font-size:13px;color:#0f172a;">' + name + '</div>' +
                   '<div style="font-size:12px;color:#475569;margin-top:2px;"><i class="fas fa-users" style="margin-right:4px;color:#4f46e5;"></i>' +
                   count + ' ' + (count === 1 ? 'family' : 'families') + '</div>';

        _hoverPopup.setLngLat(e.lngLat).setHTML(html).addTo(map);
    });

    map.on('mouseleave', 'barangay-fill', function() {
        if (typeof pickMode !== 'undefined' && pickMode) return;
        map.getCanvas().style.cursor = '';

        if (_hoveredBarangayId !== null) {
            map.setFeatureState({ source: 'barangays', id: _hoveredBarangayId }, { hover: false });
            _hoveredBarangayId = null;
        }
        _hoverPopup.remove();
    });

    // ── Click events ──
    map.on('click', 'barangay-fill', function(e) {
        if (typeof pickMode !== 'undefined' && pickMode) return;
        if (!e.features || e.features.length === 0) return;

        var feature = e.features[0];
        var name = feature.properties.name;
        e.preventDefault(); // prevent map click handler from firing

        // Clear previous selection
        if (_selectedBarangayId !== null) {
            map.setFeatureState({ source: 'barangays', id: _selectedBarangayId }, { selected: false });
        }

        currentBrgyName = name;
        _selectedBarangayId = name;
        map.setFeatureState({ source: 'barangays', id: name }, { selected: true });

        // Fly to barangay center and open panel
        var center = getFeatureCenter(feature);
        if (center) {
            focusOnLocation([center.lat, center.lng], 14, function() {
                openBrgyPanel(name);
            });
        }
    });

    // ── Fit to barangay layer bounds ──
    if (balilihanGeoJSON && balilihanGeoJSON.features && balilihanGeoJSON.features.length > 0) {
        try {
            var bounds = new maplibregl.LngLatBounds();
            balilihanGeoJSON.features.forEach(function(f) {
                var fb = getFeatureBounds(f);
                if (fb) bounds.extend(fb);
            });
            map.fitBounds(bounds, { padding: 20, animate: false });
        } catch (err) {
            console.error("Error fitting bounds:", err);
        }
    }
});

// ── Public function: clear selected barangay ──
function clearBarangaySelection() {
    if (_selectedBarangayId !== null) {
        map.setFeatureState({ source: 'barangays', id: _selectedBarangayId }, { selected: false });
        _selectedBarangayId = null;
    }
    currentBrgyName = null;
}

// ── Public function: select a barangay by name ──
function selectBarangayByName(name) {
    // Clear previous
    clearBarangaySelection();

    currentBrgyName = name;
    _selectedBarangayId = name;
    map.setFeatureState({ source: 'barangays', id: name }, { selected: true });
}

// ── Find feature by barangay name ──
function findBarangayFeature(name) {
    if (!balilihanGeoJSON || !balilihanGeoJSON.features) return null;
    for (var i = 0; i < balilihanGeoJSON.features.length; i++) {
        if (balilihanGeoJSON.features[i].properties.name === name) {
            return balilihanGeoJSON.features[i];
        }
    }
    return null;
}
