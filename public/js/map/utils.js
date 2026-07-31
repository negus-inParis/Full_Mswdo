// ==================================
// HELPER FUNCTIONS — MapLibre-compatible
// ==================================

function focusOnLocation(latlng, zoomOrBounds, callback) {
    // Accept [lat, lng] (Leaflet order) and convert to MapLibre {lng, lat}
    var center = null;
    if (Array.isArray(latlng) && latlng.length === 2) {
        center = [latlng[1], latlng[0]]; // flip to [lng, lat]
    }

    map.once('moveend', function() {
        setTimeout(callback, 300);
    });

    if (zoomOrBounds && typeof zoomOrBounds === 'object' && zoomOrBounds.length) {
        // Bounds: [[sw_lat, sw_lng], [ne_lat, ne_lng]] → MapLibre [[sw_lng, sw_lat], [ne_lng, ne_lat]]
        map.fitBounds(
            [[zoomOrBounds[0][1], zoomOrBounds[0][0]], [zoomOrBounds[1][1], zoomOrBounds[1][0]]],
            { padding: 40, animate: true, duration: 1200 }
        );
    } else if (center && typeof zoomOrBounds === 'number') {
        map.flyTo({ center: center, zoom: zoomOrBounds, duration: 1200 });
    }
}

// Dynamic styling helper for selected barangay (used by barangays.js)
function getSelectedBrgyStyle() {
    var zoom = map.getZoom();
    var weight = 3;
    var dashArray = [8, 8];

    if (zoom <= 13) {
        weight = 4.0;
        dashArray = [10, 10];
    } else if (zoom <= 14) {
        weight = 2.8;
        dashArray = [8, 8];
    } else if (zoom <= 15) {
        weight = 2.0;
        dashArray = [6, 6];
    } else if (zoom <= 16) {
        weight = 1.5;
        dashArray = [4, 4];
    } else {
        weight = 1.0;
        dashArray = [3, 3];
    }

    return { weight: weight, dashArray: dashArray };
}

// Compute bounds from a GeoJSON feature's coordinates
function getFeatureBounds(feature) {
    var coords = [];
    function extractCoords(geom) {
        if (geom.type === 'Polygon') {
            geom.coordinates[0].forEach(function(c) { coords.push(c); });
        } else if (geom.type === 'MultiPolygon') {
            geom.coordinates.forEach(function(poly) {
                poly[0].forEach(function(c) { coords.push(c); });
            });
        }
    }
    extractCoords(feature.geometry);

    if (coords.length === 0) return null;
    var sw = [coords[0][0], coords[0][1]];
    var ne = [coords[0][0], coords[0][1]];
    coords.forEach(function(c) {
        if (c[0] < sw[0]) sw[0] = c[0];
        if (c[1] < sw[1]) sw[1] = c[1];
        if (c[0] > ne[0]) ne[0] = c[0];
        if (c[1] > ne[1]) ne[1] = c[1];
    });
    return new maplibregl.LngLatBounds(sw, ne);
}

// Get center of a GeoJSON feature
function getFeatureCenter(feature) {
    var bounds = getFeatureBounds(feature);
    return bounds ? bounds.getCenter() : null;
}
