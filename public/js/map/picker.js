// ==================================
// MAP CLICK (for placing evac sites) — MapLibre version
// ==================================
var landmarksBeforePick = false;

map.on('click', function(e) {
    if (!pickMode) return;

    var lat = e.lngLat.lat.toFixed(7);
    var lng = e.lngLat.lng.toFixed(7);

    setEvacCoords(lat, lng);

    // Auto-detect barangay using queryRenderedFeatures
    var point = map.project(e.lngLat);
    var features = map.queryRenderedFeatures(point, { layers: ['barangay-fill'] });
    if (features && features.length > 0) {
        var brgyName = features[0].properties.name;
        document.getElementById('evacBarangay').value = brgyName;
    }

    if (tempMarker) tempMarker.remove();
    var el = _createEvacMarkerEl();
    tempMarker = new maplibregl.Marker({ element: el })
        .setLngLat([parseFloat(lng), parseFloat(lat)])
        .addTo(map);

    exitPickMode();
    document.getElementById('evacModalOverlay').classList.add('open');
});

// Helper: set coordinate values and update UI chips
function setEvacCoords(lat, lng) {
    document.getElementById('evacLat').value = lat;
    document.getElementById('evacLng').value = lng;
    document.getElementById('evacLatDisplay').textContent = lat;
    document.getElementById('evacLngDisplay').textContent = lng;
    document.getElementById('chipLat').classList.toggle('has-value', !!lat);
    document.getElementById('chipLng').classList.toggle('has-value', !!lng);
}

function clearEvacCoords() {
    document.getElementById('evacLat').value = '';
    document.getElementById('evacLng').value = '';
    document.getElementById('evacLatDisplay').textContent = '\u2014';
    document.getElementById('evacLngDisplay').textContent = '\u2014';
    document.getElementById('chipLat').classList.remove('has-value');
    document.getElementById('chipLng').classList.remove('has-value');
}

// ==================================
// PICK MODE: Enter / Exit
// ==================================
function enterPickMode() {
    document.getElementById('evacModalOverlay').classList.remove('open');
    pickMode = true;

    // Close any open popups
    if (_hoverPopup) _hoverPopup.remove();

    // Remember and enable landmarks
    landmarksBeforePick = showLandmarks;
    if (!showLandmarks) {
        toggleLandmarks(true);
    }

    document.getElementById('mapContainer').classList.add('pick-active');
    document.getElementById('pickToolbar').classList.add('visible');

    var mainSearch = document.getElementById('mapSearchContainer');
    if (mainSearch) mainSearch.style.display = 'none';
}

function exitPickMode() {
    pickMode = false;
    document.getElementById('pickToolbar').classList.remove('visible');
    document.getElementById('mapContainer').classList.remove('pick-active');

    if (!landmarksBeforePick && showLandmarks) {
        toggleLandmarks(false);
    }

    var mainSearch = document.getElementById('mapSearchContainer');
    if (mainSearch) mainSearch.style.display = '';

    var pickInput = document.getElementById('pickSearchInput');
    var pickResults = document.getElementById('pickSearchResults');
    if (pickInput) pickInput.value = '';
    if (pickResults) { pickResults.innerHTML = ''; pickResults.classList.remove('show'); }
}

function cancelPickMode() {
    exitPickMode();
    document.getElementById('evacModalOverlay').classList.add('open');
}

function startPickingLocation() {
    enterPickMode();
}

function startPickSearchMode() {
    enterPickMode();
    setTimeout(function() {
        var pickInput = document.getElementById('pickSearchInput');
        if (pickInput) pickInput.focus();
    }, 200);
}

// ==================================
// PICK MODE SEARCH (Nominatim geocoding + local database)
// ==================================
document.addEventListener('DOMContentLoaded', function() {
    var pickInput = document.getElementById('pickSearchInput');
    var pickResults = document.getElementById('pickSearchResults');
    if (!pickInput || !pickResults) return;

    var pickDebounce;
    pickInput.addEventListener('input', function() {
        var q = this.value.trim();
        clearTimeout(pickDebounce);
        if (q.length < 2) {
            pickResults.innerHTML = '';
            pickResults.classList.remove('show');
            return;
        }
        pickDebounce = setTimeout(function() { pickSearchPlaces(q); }, 400);
    });

    pickInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            pickResults.classList.remove('show');
            this.blur();
        }
    });

    document.addEventListener('click', function(e) {
        if (!pickInput.contains(e.target) && !pickResults.contains(e.target)) {
            pickResults.classList.remove('show');
        }
    });

    async function pickSearchPlaces(query) {
        var lowerQ = query.toLowerCase();
        var allResults = [];

        // =============================================
        // 1. LOCAL PLACES DATABASE (100% OFFLINE)
        // =============================================
        var barangaysList = ['Baucan Norte','Baucan Sur','Boctol','Boyog Norte','Boyog Proper','Boyog Sur','Cabad','Candasig','Cantalid','Cantomimbo','Cogon','Datag Norte','Datag Sur','Del Carmen Este (DCE)','Del Carmen Norte (DCN)','Del Carmen Sur (DCS)','Del Carmen Weste (DCW)','Del Rosario','Dorol','Haguilanan Grande','Hanopol Este','Hanopol Norte','Hanopol Weste','Magsija','Maslog','Sagasa','Sal-ing','San Isidro','San Roque','Santo Ni\u00f1o','Tagustusan'];

        var localPlaces = [];

        // Municipal-level facilities
        var municipalPlaces = [
            { name: 'Balilihan Municipal Hall', type: 'Government', icon: 'fa-landmark', barangay: 'Cogon' },
            { name: 'Sangguniang Bayan Session Hall', type: 'Government', icon: 'fa-gavel', barangay: 'Cogon' },
            { name: 'Municipal Social Welfare Office (MSWDO)', type: 'Government', icon: 'fa-hands-helping', barangay: 'Cogon' },
            { name: 'Municipal Disaster Risk Reduction Office (MDRRMO)', type: 'Government', icon: 'fa-exclamation-triangle', barangay: 'Cogon' },
            { name: 'Municipal Agriculture Office (MAO)', type: 'Government', icon: 'fa-seedling', barangay: 'Cogon' },
            { name: 'Municipal Engineering Office', type: 'Government', icon: 'fa-hard-hat', barangay: 'Cogon' },
            { name: 'Municipal Health Office (MHO)', type: 'Government', icon: 'fa-heartbeat', barangay: 'Cogon' },
            { name: 'Municipal Planning & Development Office', type: 'Government', icon: 'fa-project-diagram', barangay: 'Cogon' },
            { name: 'Municipal Treasurer Office', type: 'Government', icon: 'fa-coins', barangay: 'Cogon' },
            { name: 'Balilihan Police Station (PNP)', type: 'Government', icon: 'fa-shield-alt', barangay: 'Cogon' },
            { name: 'Balilihan Fire Station (BFP)', type: 'Government', icon: 'fa-fire-extinguisher', barangay: 'Cogon' },
            { name: 'Balilihan District Hospital', type: 'Hospital', icon: 'fa-hospital', barangay: 'Cogon' },
            { name: 'Balilihan Rural Health Unit (RHU)', type: 'Health Center', icon: 'fa-clinic-medical', barangay: 'Cogon' },
            { name: 'Balilihan Central School', type: 'School', icon: 'fa-school', barangay: 'Cogon' },
            { name: 'Balilihan National High School', type: 'School', icon: 'fa-school', barangay: 'Cogon' },
            { name: 'Bohol Island State University - Balilihan Campus (BISU)', type: 'University', icon: 'fa-university', barangay: 'Cogon' },
            { name: 'Immaculate Conception Parish Church', type: 'Church', icon: 'fa-church', barangay: 'Cogon' },
            { name: 'Balilihan Municipal Gymnasium', type: 'Gymnasium', icon: 'fa-dumbbell', barangay: 'Cogon' },
            { name: 'Balilihan Public Market', type: 'Market', icon: 'fa-store', barangay: 'Cogon' },
            { name: 'Balilihan Bus Terminal', type: 'Transport', icon: 'fa-bus', barangay: 'Cogon' },
            { name: 'Camugao Falls', type: 'Tourism', icon: 'fa-water', barangay: 'Candasig' },
        ];

        municipalPlaces.forEach(function(p) {
            localPlaces.push({
                source: 'local', type: p.type, name: p.name,
                subtitle: p.type + ' \u2022 ' + p.barangay + ', Balilihan',
                icon: p.icon, lat: null, lng: null, barangay: p.barangay
            });
        });

        // Per-barangay places
        barangaysList.forEach(function(b) {
            localPlaces.push({ source: 'local', type: 'Barangay Hall', name: b + ' Barangay Hall', subtitle: 'Barangay Hall \u2022 ' + b, icon: 'fa-landmark', lat: null, lng: null, barangay: b });
            localPlaces.push({ source: 'local', type: 'Covered Court', name: b + ' Covered Court', subtitle: 'Covered Court \u2022 ' + b, icon: 'fa-basketball-ball', lat: null, lng: null, barangay: b });
            localPlaces.push({ source: 'local', type: 'Day Care', name: b + ' Day Care Center', subtitle: 'Day Care Center \u2022 ' + b, icon: 'fa-baby', lat: null, lng: null, barangay: b });
            localPlaces.push({ source: 'local', type: 'Health Station', name: b + ' Barangay Health Station', subtitle: 'Health Station \u2022 ' + b, icon: 'fa-clinic-medical', lat: null, lng: null, barangay: b });
            localPlaces.push({ source: 'local', type: 'barangay', name: b, subtitle: 'Barangay of Balilihan', icon: 'fa-map-marker-alt', lat: null, lng: null, barangay: b });
        });

        // Existing evacuation sites
        evacuationSitesData.forEach(function(site) {
            localPlaces.push({
                source: 'local', type: 'Evacuation Site', name: site.name,
                subtitle: 'Evacuation Site \u2022 ' + site.barangay, icon: 'fa-house-damage',
                lat: parseFloat(site.latitude), lng: parseFloat(site.longitude), barangay: site.barangay
            });
        });

        // Filter
        localPlaces.forEach(function(p) {
            if (p.name.toLowerCase().includes(lowerQ) || p.type.toLowerCase().includes(lowerQ) || (p.barangay && p.barangay.toLowerCase().includes(lowerQ) && p.type !== 'barangay')) {
                allResults.push(p);
            }
        });

        if (allResults.length > 0) {
            renderPickResults(allResults, false);
        } else {
            pickResults.innerHTML = '<div style="padding:12px;text-align:center;color:#94a3b8;font-size:11px;"><i class="fas fa-spinner fa-spin" style="margin-right:4px;"></i> Searching online\u2026</div>';
            pickResults.classList.add('show');
        }

        // =============================================
        // 2. NOMINATIM GEOCODING (OPTIONAL ONLINE BONUS)
        // =============================================
        try {
            var controller = new AbortController();
            var timeout = setTimeout(function() { controller.abort(); }, 4000);

            var nomUrl = 'https://nominatim.openstreetmap.org/search?' +
                'q=' + encodeURIComponent(query + ', Balilihan, Bohol') +
                '&format=json&addressdetails=1&limit=6' +
                '&viewbox=123.85,9.87,124.15,9.64&bounded=0';

            var resp = await fetch(nomUrl, {
                headers: { 'Accept-Language': 'en' },
                signal: controller.signal
            });
            clearTimeout(timeout);
            var places = await resp.json();

            places.forEach(function(p) {
                var lat = parseFloat(p.lat);
                var lng = parseFloat(p.lon);
                var displayName = p.display_name.split(',').slice(0, 3).join(', ');

                var icon = 'fa-map-pin';
                var cls = p.class || '';
                var typ = p.type || '';
                if (cls === 'amenity' && (typ === 'school' || typ === 'university')) icon = 'fa-school';
                else if (cls === 'amenity' && typ === 'place_of_worship') icon = 'fa-church';
                else if (cls === 'amenity' && typ === 'hospital') icon = 'fa-hospital';
                else if (cls === 'building' || cls === 'amenity') icon = 'fa-building';
                else if (cls === 'highway') icon = 'fa-road';
                else if (cls === 'natural') icon = 'fa-tree';
                else if (cls === 'place') icon = 'fa-map-marker-alt';

                var isDuplicate = allResults.some(function(r) { return r.name.toLowerCase() === (p.name || '').toLowerCase(); });
                if (!isDuplicate) {
                    allResults.push({
                        source: 'nominatim', type: typ || cls, name: p.name || displayName,
                        subtitle: displayName + ' \ud83c\udf10', icon: icon,
                        lat: lat, lng: lng, barangay: null
                    });
                }
            });

            renderPickResults(allResults, true);
        } catch (err) {
            console.info('Nominatim unavailable (offline mode). Using local places only.');
            if (allResults.length > 0) {
                renderPickResults(allResults, false);
            } else {
                pickResults.innerHTML = '<div style="padding:12px;text-align:center;color:#94a3b8;font-size:11px;"><i class="fas fa-wifi-slash" style="margin-right:4px;"></i> Offline \u2014 no matching local places</div>';
                pickResults.classList.add('show');
            }
        }
    }

    function renderPickResults(results, isOnline) {
        if (results.length === 0) {
            pickResults.innerHTML = '<div style="padding:12px;text-align:center;color:#94a3b8;font-size:11px;"><i class="fas fa-search-minus" style="margin-right:4px;"></i> No places found</div>';
            pickResults.classList.add('show');
            return;
        }

        var capped = results.slice(0, 15);
        var html = '';
        if (!isOnline) {
            html += '<div style="padding:6px 12px;font-size:10px;color:#94a3b8;background:#f8fafc;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:4px;"><i class="fas fa-database"></i> Local places (offline ready)</div>';
        }
        capped.forEach(function(r, i) {
            var typeLabel = r.type === 'barangay' ? 'Barangay' : r.type;
            html += '<div class="pick-search-item" data-idx="' + i + '">' +
                '<i class="fas ' + r.icon + '" style="color:' + (r.source === 'local' ? '#10b981' : '#3b82f6') + ';"></i>' +
                '<div style="flex:1;min-width:0;">' +
                    '<div class="pick-item-name">' + r.name + '</div>' +
                    '<div style="font-size:10px;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + r.subtitle + '</div>' +
                '</div>' +
                '<span class="pick-item-type">' + typeLabel + '</span>' +
            '</div>';
        });
        pickResults.innerHTML = html;
        pickResults.classList.add('show');

        pickResults.querySelectorAll('.pick-search-item').forEach(function(el) {
            el.addEventListener('click', function() {
                var idx = parseInt(this.getAttribute('data-idx'));
                var item = capped[idx];
                pickResults.classList.remove('show');
                pickInput.value = item.name;

                if (item.lat && item.lng) {
                    // Has exact coordinates
                    map.flyTo({ center: [item.lng, item.lat], zoom: 17, duration: 800 });
                    setEvacCoords(item.lat.toFixed(7), item.lng.toFixed(7));

                    var nameField = document.getElementById('evacName');
                    if (nameField && !nameField.value.trim()) {
                        nameField.value = item.name;
                    }

                    if (item.barangay) {
                        document.getElementById('evacBarangay').value = item.barangay;
                    } else {
                        // Try to detect barangay from map
                        var point = map.project(new maplibregl.LngLat(item.lng, item.lat));
                        var features = map.queryRenderedFeatures(point, { layers: ['barangay-fill'] });
                        if (features && features.length > 0) {
                            document.getElementById('evacBarangay').value = features[0].properties.name;
                        }
                    }

                    if (tempMarker) tempMarker.remove();
                    var markerEl = _createEvacMarkerEl();
                    tempMarker = new maplibregl.Marker({ element: markerEl })
                        .setLngLat([item.lng, item.lat])
                        .addTo(map);

                    exitPickMode();
                    document.getElementById('evacModalOverlay').classList.add('open');
                    showMapToast('Location set: ' + item.name, 'success');

                } else if (item.barangay) {
                    // Local place without coords — fly to barangay center
                    var feature = findBarangayFeature(item.barangay);
                    if (feature) {
                        var bounds = getFeatureBounds(feature);
                        if (bounds) {
                            map.fitBounds(bounds, { padding: 40, animate: true });
                            var center = bounds.getCenter();
                            setEvacCoords(center.lat.toFixed(7), center.lng.toFixed(7));
                            document.getElementById('evacBarangay').value = item.barangay;

                            var nameField = document.getElementById('evacName');
                            if (nameField && !nameField.value.trim()) {
                                nameField.value = item.name;
                            }

                            if (tempMarker) tempMarker.remove();
                            var markerEl = _createEvacMarkerEl();
                            tempMarker = new maplibregl.Marker({ element: markerEl })
                                .setLngLat([center.lng, center.lat])
                                .addTo(map);
                        }
                    }
                    showMapToast('Pin placed at ' + item.barangay + ' center \u2014 click map to refine', 'success');
                }
            });
        });
    }
});
