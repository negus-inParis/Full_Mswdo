// ==================================
// EVACUATION MARKERS — MapLibre GL JS
// ==================================
var evacMarkerInstances = [];  // Array of { marker, siteId }
var tempMarker = null;
var pickMode = false;

function _createEvacMarkerEl() {
    var el = document.createElement('div');
    el.style.cssText = 'width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#dc2626,#ef4444);display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;box-shadow:0 3px 12px rgba(220,38,38,.5);border:3px solid #fff;cursor:pointer;';
    el.innerHTML = '<i class="fas fa-hospital"></i>';
    return el;
}

function renderEvacMarkers() {
    // Remove existing markers
    evacMarkerInstances.forEach(function(m) { m.marker.remove(); });
    evacMarkerInstances = [];

    evacuationSitesData.forEach(function(site) {
        var el = _createEvacMarkerEl();
        el.addEventListener('click', function(e) {
            if (pickMode) return;
            e.stopPropagation();
            focusOnLocation([parseFloat(site.latitude), parseFloat(site.longitude)], 16, function() {
                openEvacPanelDetail(site);
            });
        });

        var marker = new maplibregl.Marker({ element: el })
            .setLngLat([parseFloat(site.longitude), parseFloat(site.latitude)])
            .addTo(map);

        evacMarkerInstances.push({ marker: marker, siteId: site.id });
    });
}

onMapReady(function() {
    renderEvacMarkers();
});

// ==================================
// EVACUATION PANEL
// ==================================
function toggleEvacPanel() {
    toggleEvacuationSitesList();
}

function renderEvacList() {
    if (activeDetailType === 'evacuation_list') {
        openEvacListPanel();
    }
}

function flyToSite(lat, lng) {
    map.flyTo({ center: [lng, lat], zoom: 16, duration: 1200 });
}

// ==================================
// MODAL (Add/Edit)
// ==================================
function openEvacModal(siteId) {
    var overlay = document.getElementById('evacModalOverlay');
    overlay.classList.add('open');

    if (siteId) {
        var site = evacuationSitesData.find(function(s) { return s.id === siteId; });
        if (!site) return;
        document.getElementById('evacModalTitle').innerHTML = '<i class="fas fa-edit" style="color:#3b82f6;" id="evacModalIcon"></i> Edit Evacuation Site';
        document.getElementById('evacModalSubtitle').textContent = 'Update details or reposition the pin on the map.';
        document.getElementById('evacId').value = site.id;
        document.getElementById('evacName').value = site.name;
        document.getElementById('evacType').value = site.type;
        document.getElementById('evacBarangay').value = site.barangay;
        setEvacCoords(site.latitude, site.longitude);
        document.getElementById('evacCapacity').value = site.capacity || '';
        document.getElementById('evacStatus').value = site.status;
        document.getElementById('evacContactPerson').value = site.contact_person || '';
        document.getElementById('evacContactNumber').value = site.contact_number || '';
        document.getElementById('evacAddress').value = site.address || '';
        document.getElementById('evacNotes').value = site.notes || '';

        // Show temp marker at site location
        if (tempMarker) tempMarker.remove();
        var el = _createEvacMarkerEl();
        tempMarker = new maplibregl.Marker({ element: el })
            .setLngLat([parseFloat(site.longitude), parseFloat(site.latitude)])
            .addTo(map);
    } else {
        document.getElementById('evacModalTitle').innerHTML = '<i class="fas fa-plus-circle" style="color:#10b981;" id="evacModalIcon"></i> Add Evacuation Site';
        document.getElementById('evacModalSubtitle').textContent = 'Fill in the details and set a location on the map.';
        document.getElementById('evacId').value = '';
        document.getElementById('evacName').value = '';
        document.getElementById('evacType').value = 'School';
        document.getElementById('evacBarangay').value = '';
        clearEvacCoords();
        document.getElementById('evacCapacity').value = '';
        document.getElementById('evacStatus').value = 'Active';
        document.getElementById('evacContactPerson').value = '';
        document.getElementById('evacContactNumber').value = '';
        document.getElementById('evacAddress').value = '';
        document.getElementById('evacNotes').value = '';

        if (tempMarker) {
            tempMarker.remove();
            tempMarker = null;
        }
    }
}

function closeEvacModal() {
    document.getElementById('evacModalOverlay').classList.remove('open');
    if (pickMode) exitPickMode();
    if (tempMarker) {
        tempMarker.remove();
        tempMarker = null;
    }
}

function editEvacSite(id) {
    openEvacModal(id);
}

// ==================================
// SAVE (Create/Update)
// ==================================
async function saveEvacSite() {
    var id = document.getElementById('evacId').value;
    var data = {
        name:           document.getElementById('evacName').value.trim(),
        type:           document.getElementById('evacType').value,
        barangay:       document.getElementById('evacBarangay').value,
        latitude:       document.getElementById('evacLat').value,
        longitude:      document.getElementById('evacLng').value,
        capacity:       document.getElementById('evacCapacity').value || null,
        status:         document.getElementById('evacStatus').value,
        contact_person: document.getElementById('evacContactPerson').value.trim() || null,
        contact_number: document.getElementById('evacContactNumber').value.trim() || null,
        address:        document.getElementById('evacAddress').value.trim() || null,
        notes:          document.getElementById('evacNotes').value.trim() || null,
    };

    if (!data.name) return showMapToast('Please enter a site name.', 'error');
    if (!data.barangay) return showMapToast('Please select a barangay.', 'error');
    if (!data.latitude || !data.longitude) return showMapToast('Please click on the map to set coordinates.', 'error');

    var url = id ? '/map/evacuation-sites/' + id : '/map/evacuation-sites';
    var method = id ? 'PUT' : 'POST';

    try {
        var response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(data),
        });

        var result = await response.json();

        if (response.ok && result.success) {
            if (id) {
                var idx = evacuationSitesData.findIndex(function(s) { return s.id == id; });
                if (idx !== -1) evacuationSitesData[idx] = result.site;
            } else {
                evacuationSitesData.push(result.site);
            }

            document.getElementById('evacCount').textContent = evacuationSitesData.length;
            renderEvacMarkers();
            renderEvacList();
            closeEvacModal();
            showMapToast(result.message, 'success');
        } else {
            var errors = result.errors ? Object.values(result.errors).flat().join(' ') : 'Failed to save.';
            showMapToast(errors, 'error');
        }
    } catch (err) {
        showMapToast('Network error. Please try again.', 'error');
    }
}

// ==================================
// DELETE
// ==================================
async function deleteEvacSite(id, name) {
    if (!confirm('Are you sure you want to delete "' + name + '"? This cannot be undone.')) return;

    try {
        var response = await fetch('/map/evacuation-sites/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        });

        var result = await response.json();
        if (response.ok && result.success) {
            var idx = evacuationSitesData.findIndex(function(s) { return s.id === id; });
            if (idx !== -1) evacuationSitesData.splice(idx, 1);
            document.getElementById('evacCount').textContent = evacuationSitesData.length;
            renderEvacMarkers();
            renderEvacList();
            showMapToast(result.message, 'success');
        } else {
            showMapToast('Failed to delete.', 'error');
        }
    } catch (err) {
        showMapToast('Network error.', 'error');
    }
}

function openEvacListPanel() {
    activeDetailType = 'evacuation_list';
    activeDetailId = 'list';

    var iconHtml = '<i class="fas fa-hospital" style="color:#ef4444;"></i>';
    var gradient = 'linear-gradient(180deg, #fef2f2 0%, rgba(255,255,255,0) 100%)';
    openDetailPanel('Evacuation Sites', 'Balilihan Emergency Shelters', iconHtml, gradient);

    var contentEl = document.getElementById('panelContent');
    var footEl = document.getElementById('panelFoot');

    if (evacuationSitesData.length === 0) {
        contentEl.innerHTML = '<div style="text-align:center;padding:40px 20px;color:#94a3b8;"><i class="fas fa-hospital" style="font-size:36px;margin-bottom:12px;display:block;opacity:.5;"></i><div style="font-weight:600;font-size:14px;color:#64748b;">No evacuation sites yet</div><div style="font-size:12px;margin-top:4px;">Click "Add Evacuation Site" to get started</div></div>';
    } else {
        var html = '<div class="evac-list-container" style="display:flex;flex-direction:column;gap:10px;padding:8px 0;">';
        evacuationSitesData.forEach(function(site) {
            var statusClass = site.status === 'Active' ? 'evac-status-active' :
                             site.status === 'Inactive' ? 'evac-status-inactive' :
                             site.status === 'Under Repair' ? 'evac-status-repair' : 'evac-status-full';
            var typeIcon = site.type === 'School' ? 'fa-school' :
                          site.type === 'Church' ? 'fa-church' :
                          site.type === 'Barangay Hall' ? 'fa-landmark' :
                          site.type === 'Gymnasium' || site.type === 'Covered Court' ? 'fa-running' :
                          'fa-building';

            html += '<div class="evac-site-item" onclick="selectEvacuationSiteFromList(' + site.id + ')" style="padding:14px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;cursor:pointer;transition:all .2s;display:flex;justify-content:space-between;align-items:center;">' +
                '<div style="min-width:0;flex:1;">' +
                    '<div style="font-weight:700;font-size:13.5px;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' +
                        '<i class="fas ' + typeIcon + '" style="color:#ef4444;margin-right:6px;font-size:13px;"></i>' + site.name +
                    '</div>' +
                    '<div style="font-size:12px;color:#64748b;margin-top:4px;">' + site.type + ' • ' + site.barangay + '</div>' +
                '</div>' +
                '<span class="evac-status-badge ' + statusClass + '" style="font-size:10px;padding:3px 8px;border-radius:20px;font-weight:700;white-space:nowrap;margin-left:8px;">' + site.status + '</span>' +
            '</div>';
        });
        html += '</div>';
        contentEl.innerHTML = html;
    }

    footEl.innerHTML = '<button class="evac-btn-save" style="width:100%;font-weight:700;padding:12px;background:#ef4444;color:#fff;border:none;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;" onclick="openEvacModal()"><i class="fas fa-plus"></i> Add Evacuation Site</button>';
    footEl.style.display = 'block';
}

function selectEvacuationSiteFromList(id) {
    var site = evacuationSitesData.find(function(s) { return s.id == id; });
    if (site) {
        focusOnLocation([parseFloat(site.latitude), parseFloat(site.longitude)], 16, function() {
            openEvacPanelDetail(site);
        });
    }
}

function toggleEvacuationSitesList() {
    var btn = document.getElementById('btnEvacuationSites');
    if (activeDetailType === 'evacuation_list') {
        closeDetailPanel();
        if (btn) btn.classList.remove('active');
    } else {
        closeDetailPanel();
        openEvacListPanel();
        if (btn) btn.classList.add('active');
    }
}
