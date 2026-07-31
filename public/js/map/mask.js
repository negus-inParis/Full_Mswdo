// ==================================
// BALILIHAN MASK (Hides everything outside the municipality boundary)
// Uses a GeoJSON polygon with a hole cut for Balilihan
// ==================================

onMapReady(function() {
    // Build mask GeoJSON: outer world ring + inner Balilihan hole
    // balilihanBorder is in [lat, lng] format — flip to [lng, lat] for GeoJSON
    var outerRing = [
        [-180, 90], [180, 90], [180, -90], [-180, -90], [-180, 90]
    ];

    var innerRing = [];
    if (balilihanBorder && balilihanBorder.length > 0) {
        balilihanBorder.forEach(function(coord) {
            innerRing.push([coord[1], coord[0]]); // flip lat,lng → lng,lat
        });
        // Close the ring if not already closed
        if (innerRing[0][0] !== innerRing[innerRing.length - 1][0] ||
            innerRing[0][1] !== innerRing[innerRing.length - 1][1]) {
            innerRing.push(innerRing[0]);
        }
    }

    // Mask source — polygon covering the world with a hole for Balilihan
    map.addSource('mask', {
        type: 'geojson',
        data: {
            type: 'Feature',
            geometry: {
                type: 'Polygon',
                coordinates: [outerRing, innerRing]
            }
        }
    });

    map.addLayer({
        id: 'mask-fill',
        type: 'fill',
        source: 'mask',
        paint: {
            'fill-color': '#f8fafc',
            'fill-opacity': 1
        }
    });

    // Municipality border — subtle glow
    var borderCoords = [];
    if (balilihanBorder && balilihanBorder.length > 0) {
        balilihanBorder.forEach(function(coord) {
            borderCoords.push([coord[1], coord[0]]);
        });
        if (borderCoords[0][0] !== borderCoords[borderCoords.length - 1][0] ||
            borderCoords[0][1] !== borderCoords[borderCoords.length - 1][1]) {
            borderCoords.push(borderCoords[0]);
        }
    }

    map.addSource('municipal-border', {
        type: 'geojson',
        data: {
            type: 'Feature',
            geometry: {
                type: 'LineString',
                coordinates: borderCoords
            }
        }
    });

    // Outer glow
    map.addLayer({
        id: 'municipal-border-glow',
        type: 'line',
        source: 'municipal-border',
        paint: {
            'line-color': '#10b981',
            'line-width': 6,
            'line-opacity': 0.22
        }
    });

    // Inner crisp line
    map.addLayer({
        id: 'municipal-border-line',
        type: 'line',
        source: 'municipal-border',
        paint: {
            'line-color': '#059669',
            'line-width': 1.8,
            'line-opacity': 0.85
        }
    });
});
