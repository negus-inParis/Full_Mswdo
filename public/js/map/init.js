// ==================================
// MAP INIT — MapLibre GL JS (Restricted to Balilihan, fully offline-ready)
// ==================================

// ── Tile URL builders ──
var TILE_URLS = {
    street:    function(landmarks) { return 'https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}&scale=2' + (landmarks ? '' : '&apistyle=s.t:2%7Cp.v:off,s.t:1%7Cs.e:l%7Cp.v:off'); },
    topo:      function(landmarks) { return 'https://mt1.google.com/vt/lyrs=p&x={x}&y={y}&z={z}&scale=2' + (landmarks ? '' : '&apistyle=s.t:2%7Cp.v:off,s.t:1%7Cs.e:l%7Cp.v:off'); },
    satellite: function(landmarks) { return 'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}&scale=2' + (landmarks ? '' : '&apistyle=s.t:2%7Cp.v:off,s.t:1%7Cs.e:l%7Cp.v:off'); }
};

var currentLayerType = 'street';
var showLandmarks = false;

// ── Initial style with raster tiles ──
var map = new maplibregl.Map({
    container: 'map',
    style: {
        version: 8,
        sources: {
            'raster-tiles': {
                type: 'raster',
                tiles: [TILE_URLS.street(false)],
                tileSize: 256,
                maxzoom: 20
            }
        },
        layers: [
            {
                id: 'raster-tiles-layer',
                type: 'raster',
                source: 'raster-tiles'
            }
        ]
    },
    center: [123.9700, 9.7520],       // [lng, lat] — MapLibre uses lng,lat order
    zoom: 12.5,
    minZoom: 12,
    maxZoom: 17,
    maxBounds: [
        [123.850, 9.640],             // southwest [lng, lat]
        [124.150, 9.870]              // northeast [lng, lat]
    ],
    attributionControl: false
});

// ── Navigation controls (zoom + compass) — bottom-right ──
map.addControl(new maplibregl.NavigationControl({ showCompass: true }), 'bottom-right');

// ── Attribution — bottom-left ──
map.addControl(new maplibregl.AttributionControl({ compact: true }), 'bottom-left');

// ── Callback queue for when map is loaded ──
var _mapLoadCallbacks = [];
var _mapLoaded = false;

function onMapReady(fn) {
    if (_mapLoaded) {
        fn();
    } else {
        _mapLoadCallbacks.push(fn);
    }
}

map.on('load', function() {
    _mapLoaded = true;
    _mapLoadCallbacks.forEach(function(fn) { fn(); });
    _mapLoadCallbacks = [];
});
