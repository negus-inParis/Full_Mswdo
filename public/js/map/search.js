// ==================================
// GOOGLE MAPS STYLE SEARCH — MapLibre version
// ==================================
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('mapSearchInput');
    var searchClearBtn = document.getElementById('mapSearchClearBtn');
    var searchResults = document.getElementById('mapSearchResults');
    var debounceTimer;

    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        var query = this.value.trim();
        clearTimeout(debounceTimer);

        if (query.length < 2) {
            searchResults.innerHTML = '';
            searchResults.style.display = 'none';
            searchClearBtn.style.display = 'none';
            return;
        }

        searchClearBtn.style.display = 'block';

        debounceTimer = setTimeout(async function() {
            try {
                var response = await fetch('/map/search?q=' + encodeURIComponent(query));
                var data = await response.json();
                renderSearchResults(data);
            } catch (err) {
                console.error("Search error:", err);
            }
        }, 300);
    });

    searchClearBtn.addEventListener('click', function() {
        searchInput.value = '';
        searchResults.innerHTML = '';
        searchResults.style.display = 'none';
        this.style.display = 'none';
        searchInput.focus();
    });

    document.addEventListener('click', function(e) {
        var container = document.getElementById('mapSearchContainer');
        if (container && !container.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });

    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2 && searchResults.children.length > 0) {
            searchResults.style.display = 'block';
        }
    });

    function renderSearchResults(items) {
        if (items.length === 0) {
            searchResults.innerHTML = '<div style="padding:16px;text-align:center;color:#64748b;font-size:13px;font-weight:500;"><i class="fas fa-search-minus" style="margin-right:6px;opacity:.7;"></i> No matches found</div>';
            searchResults.style.display = 'block';
            return;
        }

        var html = '';
        items.forEach(function(item, index) {
            var iconClass = 'fa-users';
            var typeClass = 'family';
            if (item.type === 'member') { iconClass = 'fa-user'; typeClass = 'member'; }
            else if (item.type === 'evacuation') { iconClass = 'fa-hospital'; typeClass = 'evacuation'; }
            else if (item.type === 'barangay') { iconClass = 'fa-map-marker-alt'; typeClass = 'barangay'; }

            html += '<div class="search-result-item" data-index="' + index + '">' +
                '<div class="search-result-icon ' + typeClass + '"><i class="fas ' + iconClass + '"></i></div>' +
                '<div class="search-result-content"><div class="search-result-title">' + item.title + '</div><div class="search-result-subtitle">' + item.subtitle + '</div></div>' +
            '</div>';
        });

        searchResults.innerHTML = html;
        searchResults.style.display = 'block';

        searchResults.querySelectorAll('.search-result-item').forEach(function(el) {
            el.addEventListener('click', function() {
                var idx = this.getAttribute('data-index');
                selectSearchResult(items[idx]);
            });
        });
    }

    function selectSearchResult(item) {
        searchResults.style.display = 'none';
        searchInput.value = item.title;

        if (item.type === 'evacuation') {
            focusOnLocation([item.lat, item.lng], 16, function() {
                var site = evacuationSitesData.find(function(s) { return s.id == item.id; });
                if (site) openEvacPanelDetail(site);
            });
        } else {
            // Find barangay feature by name
            var feature = findBarangayFeature(item.barangay);

            if (feature) {
                selectBarangayByName(item.barangay);

                var center = getFeatureCenter(feature);
                if (center) {
                    focusOnLocation([center.lat, center.lng], 14, function() {
                        if (item.type === 'barangay') {
                            openBrgyPanel(item.title);
                        } else {
                            openFamilyPanelDetail(item.id);
                        }
                    });
                }
            } else {
                showMapToast("Barangay '" + item.barangay + "' not found on map.", "error");
            }
        }
    }
});
