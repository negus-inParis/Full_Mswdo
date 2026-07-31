// ==================================
// CONFIG — Read server-injected map data
// ==================================
const balilihanGeoJSON = window.MAP_DATA.balilihanGeoJSON;
const balilihanBorder = window.MAP_DATA.balilihanBorder;
const barangayCounts = window.MAP_DATA.barangayCounts;
const evacuationSitesData = window.MAP_DATA.evacuationSitesData;
const csrfToken = window.MAP_DATA.csrfToken;

// Enrich GeoJSON features with population count + unique ID for feature-state
(function enrichGeoJSON() {
    if (!balilihanGeoJSON || !balilihanGeoJSON.features) return;
    balilihanGeoJSON.features.forEach(function(f, i) {
        f.id = i;
        f.properties.count = barangayCounts[f.properties.name] || 0;
    });
})();
