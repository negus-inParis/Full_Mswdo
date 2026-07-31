// ==================================
// UNIFIED MAP DETAIL PANEL (Google Maps Style) — MapLibre version
// ==================================

function openDetailPanel(title, subtitle, iconHtml, gradient) {
    var panel = document.getElementById('mapDetailPanel');
    var titleEl = document.getElementById('panelTitle');
    var subtitleEl = document.getElementById('panelSubtitle');
    var iconEl = document.getElementById('panelHeaderIcon');
    var headEl = document.getElementById('panelHead');
    var contentEl = document.getElementById('panelContent');
    var loadingEl = document.getElementById('panelLoading');
    var footEl = document.getElementById('panelFoot');

    titleEl.textContent = title;
    subtitleEl.textContent = subtitle;

    if (iconHtml) iconEl.innerHTML = iconHtml;
    headEl.style.background = gradient || 'linear-gradient(180deg, #ecfdf5 0%, rgba(255,255,255,0) 100%)';

    loadingEl.style.display = 'none';
    contentEl.innerHTML = '';
    contentEl.style.display = 'block';
    footEl.style.display = 'none';
    footEl.innerHTML = '';

    panel.classList.add('open');
    panel.classList.remove('collapsed');

    var tabBtn = document.getElementById('btnToggleAppSidebar');
    var tabIcon = tabBtn ? tabBtn.querySelector('i') : null;
    if (tabIcon) tabIcon.className = 'fas fa-chevron-left';
    if (tabBtn) tabBtn.setAttribute('title', 'Collapse Panel');

    document.getElementById('mapContainer').classList.add('detail-open');
    setTimeout(function() { map.resize(); }, 350);
}

function closeDetailPanel() {
    var panel = document.getElementById('mapDetailPanel');
    if (!panel) return;
    panel.classList.remove('open');
    panel.classList.remove('collapsed');
    document.getElementById('mapContainer').classList.remove('detail-open');

    // Clear selection state
    if (typeof clearBarangaySelection === 'function') {
        clearBarangaySelection();
    } else {
        currentBrgyName = null;
    }
    activeDetailType = null;
    activeDetailId = null;

    setTimeout(function() { map.resize(); }, 350);
}

function closeBrgyPanel() { closeDetailPanel(); }

// 1. BARANGAY PANEL
async function openBrgyPanel(name) {
    activeDetailType = 'barangay';
    activeDetailId = name;
    currentBrgyName = name;

    var iconHtml = '<i class="fas fa-map-marker-alt"></i>';
    var gradient = 'linear-gradient(180deg, #ecfdf5 0%, rgba(255,255,255,0) 100%)';
    openDetailPanel(name, 'Barangay of Balilihan, Bohol', iconHtml, gradient);

    var loadingEl = document.getElementById('panelLoading');
    var contentEl = document.getElementById('panelContent');
    var loadingTextEl = document.getElementById('panelLoadingText');

    loadingTextEl.textContent = 'Loading registry data…';
    loadingEl.style.display = 'block';
    contentEl.style.display = 'none';

    try {
        var data;
        if (brgyFamiliesCache[name]) {
            data = brgyFamiliesCache[name];
        } else {
            var resp = await fetch('/map/barangay/' + encodeURIComponent(name));
            data = await resp.json();
            brgyFamiliesCache[name] = data;
        }

        if (activeDetailType === 'barangay' && activeDetailId === name) {
            renderBrgyContent(data);
        }
    } catch (err) {
        console.error('Barangay info error:', err);
        contentEl.innerHTML = '<div style="text-align:center;padding:32px;color:#ef4444;"><i class="fas fa-exclamation-triangle"></i> Failed to load data</div>';
        contentEl.style.display = 'block';
        loadingEl.style.display = 'none';
    }
}

function renderBrgyContent(data) {
    var loadingEl = document.getElementById('panelLoading');
    var contentEl = document.getElementById('panelContent');
    var footEl = document.getElementById('panelFoot');

    var html = '<div class="brgy-stats-grid">' +
        '<div class="brgy-stat"><div class="brgy-stat-val">' + data.total_families + '</div><div class="brgy-stat-lbl">Families</div></div>' +
        '<div class="brgy-stat"><div class="brgy-stat-val">' + data.total_individuals + '</div><div class="brgy-stat-lbl">Individuals</div></div>' +
        '<div class="brgy-stat"><div class="brgy-stat-val">' + data.fourps + '</div><div class="brgy-stat-lbl">4Ps Beneficiaries</div></div>' +
        '<div class="brgy-stat"><div class="brgy-stat-val">' + data.ips + '</div><div class="brgy-stat-lbl">Indigenous Peoples</div></div>' +
    '</div>';

    var vulnItems = [
        { icon: 'fa-user-clock', label: 'Senior Citizens', count: data.vuln_seniors },
        { icon: 'fa-baby', label: 'Pregnant', count: data.vuln_pregnant },
        { icon: 'fa-heart', label: 'Lactating', count: data.vuln_lactating },
        { icon: 'fa-wheelchair', label: 'PWD / Medical', count: data.vuln_pwd },
    ];
    var activeVuln = vulnItems.filter(function(v) { return v.count > 0; });
    if (activeVuln.length > 0) {
        html += '<div class="brgy-section-title">Vulnerable Sectors</div><div class="brgy-vuln-row">';
        activeVuln.forEach(function(v) {
            html += '<span class="brgy-vuln-tag"><i class="fas ' + v.icon + '"></i> ' + v.label + ' <span class="tag-count">' + v.count + '</span></span>';
        });
        html += '</div>';
    }

    html += '<div class="brgy-section-title" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">' +
        '<span>Registered Families (' + data.families.length + ')</span>' +
        '<a href="/faced?barangay=' + encodeURIComponent(data.barangay) + '" class="brgy-header-action-link" target="_blank" title="View all families in FACED database">View database <i class="fas fa-external-link-alt"></i></a>' +
    '</div>';

    if (data.families.length > 0) {
        html += '<div class="brgy-search-box"><i class="fas fa-search search-icon"></i><input type="text" id="brgyFamilySearch" placeholder="Filter families..." oninput="filterBrgyFamilies()"></div>';
        html += '<div id="brgyFamilyList">';
        html += buildFamilyListHTML(data.families);
        html += '</div>';
    } else {
        html += '<div class="brgy-family-count">No families registered yet</div>';
    }

    contentEl.innerHTML = html;
    loadingEl.style.display = 'none';
    contentEl.style.display = 'block';
    footEl.style.display = 'none';
    footEl.innerHTML = '';
}

function buildFamilyListHTML(families) {
    var html = '';
    families.forEach(function(f) {
        var initials = f.head_name.split(',')[0].charAt(0).toUpperCase();
        var sexClass = f.sex === 'Male' ? 'male' : f.sex === 'Female' ? 'female' : 'default';
        var badges = '';
        if (f.is_4ps) badges += '<span class="brgy-badge-4ps">4Ps</span>';
        if (f.is_ip) badges += '<span class="brgy-badge-ip">IP</span>';

        html += '<a href="/faced/' + f.family_id + '" class="brgy-family-item" style="text-decoration:none;">' +
            '<div class="brgy-family-avatar ' + sexClass + '">' + initials + '</div>' +
            '<div class="brgy-family-info">' +
                '<div class="brgy-family-name">' + f.head_name + '</div>' +
                '<div class="brgy-family-meta">' +
                    '<span><i class="fas fa-users" style="margin-right:2px;"></i> ' + f.members_count + '</span>' +
                    (f.purok ? '<span>Purok ' + f.purok + '</span>' : '') +
                '</div>' +
            '</div>' +
            '<div class="brgy-family-badges">' + badges + '</div>' +
        '</a>';
    });
    return html;
}

function filterBrgyFamilies() {
    var input = document.getElementById('brgyFamilySearch');
    var query = (input ? input.value : '').toLowerCase();
    var list = document.getElementById('brgyFamilyList');
    if (!list || !currentBrgyName || !brgyFamiliesCache[currentBrgyName]) return;

    var data = brgyFamiliesCache[currentBrgyName];
    var filtered = data.families.filter(function(f) {
        return f.head_name.toLowerCase().includes(query) || (f.purok && f.purok.toLowerCase().includes(query));
    });

    if (filtered.length === 0) {
        list.innerHTML = '<div class="brgy-family-count">No families match your search</div>';
    } else {
        list.innerHTML = buildFamilyListHTML(filtered);
    }
}

// 2. EVACUATION SITE DETAIL PANEL
function openEvacPanelDetail(site) {
    activeDetailType = 'evacuation';
    activeDetailId = site.id;

    var iconHtml = '<i class="fas fa-hospital"></i>';
    var gradient = 'linear-gradient(180deg, #fef2f2 0%, rgba(255,255,255,0) 100%)';
    openDetailPanel(site.name, 'Evacuation Site • ' + site.type, iconHtml, gradient);

    var contentEl = document.getElementById('panelContent');
    var footEl = document.getElementById('panelFoot');

    var statusClass = site.status === 'Active' ? 'evac-status-active' :
                     site.status === 'Inactive' ? 'evac-status-inactive' :
                     site.status === 'Under Repair' ? 'evac-status-repair' : 'evac-status-full';

    var html = '<div style="font-family:\'DM Sans\',sans-serif;">' +
        '<div style="margin-bottom:14px;">' +
            '<a href="javascript:void(0)" onclick="openEvacListPanel()" style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:#3b82f6;text-decoration:none;transition:color .2s;" onmouseover="this.style.color=\'#2563eb\'" onmouseout="this.style.color=\'#3b82f6\'">' +
                '<i class="fas fa-arrow-left"></i> Back to Evacuation List' +
            '</a>' +
        '</div>' +
        '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">' +
            '<span class="evac-status-badge ' + statusClass + '" style="font-size:11px;padding:4px 10px;border-radius:6px;">' + site.status + '</span>' +
            '<span style="font-size:12px;color:#64748b;font-weight:600;"><i class="fas fa-hashtag"></i> ID: ' + site.id + '</span>' +
        '</div>' +
        '<div class="brgy-section-title">Site Information</div>' +
        '<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:20px;display:flex;flex-direction:column;gap:12px;">' +
            '<div style="display:flex;gap:10px;font-size:13px;color:#334155;"><i class="fas fa-map-pin" style="width:18px;color:#ef4444;margin-top:2px;"></i><div><div style="font-weight:700;color:#0f172a;">Barangay</div><div style="margin-top:2px;color:#64748b;">' + site.barangay + '</div></div></div>' +
            (site.capacity ? '<div style="display:flex;gap:10px;font-size:13px;color:#334155;"><i class="fas fa-users" style="width:18px;color:#8b5cf6;margin-top:2px;"></i><div><div style="font-weight:700;color:#0f172a;">Capacity</div><div style="margin-top:2px;color:#64748b;">' + site.capacity + ' persons</div></div></div>' : '') +
            (site.address ? '<div style="display:flex;gap:10px;font-size:13px;color:#334155;"><i class="fas fa-directions" style="width:18px;color:#3b82f6;margin-top:2px;"></i><div><div style="font-weight:700;color:#0f172a;">Address</div><div style="margin-top:2px;color:#64748b;">' + site.address + '</div></div></div>' : '') +
        '</div>';

    if (site.contact_person || site.contact_number) {
        html += '<div class="brgy-section-title">Contact Directory</div>' +
            '<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:20px;display:flex;flex-direction:column;gap:12px;">' +
            (site.contact_person ? '<div style="display:flex;gap:10px;font-size:13px;color:#334155;"><i class="fas fa-user-tie" style="width:18px;color:#f59e0b;margin-top:2px;"></i><div><div style="font-weight:700;color:#0f172a;">Contact Person</div><div style="margin-top:2px;color:#64748b;">' + site.contact_person + '</div></div></div>' : '') +
            (site.contact_number ? '<div style="display:flex;gap:10px;font-size:13px;color:#334155;"><i class="fas fa-phone-alt" style="width:18px;color:#06b6d4;margin-top:2px;"></i><div><div style="font-weight:700;color:#0f172a;">Contact Number</div><div style="margin-top:2px;color:#64748b;">' + site.contact_number + '</div></div></div>' : '') +
            '</div>';
    }

    if (site.notes) {
        html += '<div class="brgy-section-title">Additional Notes</div>' +
            '<div style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:16px;font-size:13px;color:#b45309;line-height:1.5;margin-bottom:20px;font-style:italic;">' +
                '<i class="fas fa-info-circle" style="margin-right:6px;color:#d97706;"></i>' + site.notes +
            '</div>';
    }

    html += '<div class="brgy-section-title">Coordinates</div>' +
        '<div style="display:flex;gap:8px;font-family:monospace;font-size:11.5px;">' +
            '<div style="flex:1;background:#f1f5f9;border:1px solid #e2e8f0;padding:8px;border-radius:8px;text-align:center;color:#475569;"><strong style="color:#0f172a;">LAT:</strong> ' + parseFloat(site.latitude).toFixed(6) + '</div>' +
            '<div style="flex:1;background:#f1f5f9;border:1px solid #e2e8f0;padding:8px;border-radius:8px;text-align:center;color:#475569;"><strong style="color:#0f172a;">LNG:</strong> ' + parseFloat(site.longitude).toFixed(6) + '</div>' +
        '</div>' +
    '</div>';

    contentEl.innerHTML = html;

    var escapedName = site.name.replace(/'/g, "\\'");
    footEl.innerHTML = '<button class="evac-btn-sm" style="flex:1;justify-content:center;padding:10px;font-size:12.5px;font-weight:700;border-radius:8px;border:1px solid #cbd5e1;" onclick="editEvacSite(' + site.id + ')"><i class="fas fa-edit" style="color:#2563eb;"></i> Edit Details</button>' +
        '<button class="evac-btn-sm danger" style="flex:1;justify-content:center;padding:10px;font-size:12.5px;font-weight:700;border-radius:8px;" onclick="deleteEvacSite(' + site.id + ', \'' + escapedName + '\')"><i class="fas fa-trash"></i> Delete Site</button>';
    footEl.style.display = 'flex';
}

// 3. FAMILY DETAIL PANEL
async function openFamilyPanelDetail(familyId) {
    activeDetailType = 'family';
    activeDetailId = familyId;

    var iconHtml = '<i class="fas fa-users"></i>';
    var gradient = 'linear-gradient(180deg, #eff6ff 0%, rgba(255,255,255,0) 100%)';
    openDetailPanel('Loading Family…', 'Family Registry details', iconHtml, gradient);

    var loadingEl = document.getElementById('panelLoading');
    var contentEl = document.getElementById('panelContent');
    var loadingTextEl = document.getElementById('panelLoadingText');
    var footEl = document.getElementById('panelFoot');

    loadingTextEl.textContent = 'Retrieving family record…';
    loadingEl.style.display = 'block';
    contentEl.style.display = 'none';

    try {
        var resp = await fetch('/map/family/' + encodeURIComponent(familyId));
        var data = await resp.json();

        if (activeDetailType === 'family' && activeDetailId === familyId) {
            currentBrgyName = data.barangay;
            document.getElementById('panelTitle').textContent = data.head_name;
            document.getElementById('panelSubtitle').textContent = 'Family Head • Purok ' + (data.purok || '—') + ', ' + data.barangay;

            var badges = '';
            if (data.is_4ps) badges += '<span class="brgy-badge-4ps" style="padding:4px 8px;font-size:10px;border-radius:6px;">4Ps Beneficiary</span>';
            if (data.is_ip) badges += '<span class="brgy-badge-ip" style="padding:4px 8px;font-size:10px;border-radius:6px;">IP (' + (data.ip_ethnicity || "Yes") + ')</span>';

            var html = '<div style="font-family:\'DM Sans\',sans-serif;">' +
                '<div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;">' +
                    (badges || '<span style="color:#94a3b8;font-size:12px;font-style:italic;">No special beneficiary tag</span>') +
                '</div>' +
                '<div class="brgy-section-title">Family Information</div>' +
                '<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:20px;display:flex;flex-direction:column;gap:12px;">' +
                    '<div style="display:flex;justify-content:space-between;font-size:13px;border-bottom:1px solid #f1f5f9;padding-bottom:8px;"><span style="font-weight:700;color:#0f172a;">Family ID</span><span style="font-family:monospace;color:#475569;font-weight:600;">' + data.family_id + '</span></div>' +
                    '<div style="display:flex;justify-content:space-between;font-size:13px;border-bottom:1px solid #f1f5f9;padding-bottom:8px;"><span style="font-weight:700;color:#0f172a;">Sex (Head)</span><span style="color:#475569;">' + data.sex + '</span></div>' +
                    '<div style="display:flex;justify-content:space-between;font-size:13px;border-bottom:1px solid #f1f5f9;padding-bottom:8px;"><span style="font-weight:700;color:#0f172a;">Primary Contact</span><span style="color:#475569;">' + (data.contact_primary || '—') + '</span></div>' +
                    '<div style="display:flex;justify-content:space-between;font-size:13px;"><span style="font-weight:700;color:#0f172a;">Monthly Income</span><span style="color:#10b981;font-weight:700;">₱' + parseFloat(data.monthly_income || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</span></div>' +
                '</div>' +
                '<div class="brgy-section-title">Household Members (' + (data.members.length + 1) + ')</div>' +
                '<div style="display:flex;flex-direction:column;gap:8px;">' +
                    '<div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid #e2e8f0;background:#eff6ff;border-radius:10px;">' +
                        '<div class="brgy-family-avatar ' + (data.sex === 'Male' ? 'male' : 'female') + '" style="width:30px;height:30px;font-size:11px;">H</div>' +
                        '<div style="flex:1;min-width:0;"><div style="font-size:13px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + data.head_name + '</div><div style="font-size:10px;color:#3b82f6;font-weight:700;text-transform:uppercase;">Family Head</div></div>' +
                    '</div>';

            data.members.forEach(function(m) {
                var memberInitials = m.name.split(',')[0].charAt(0).toUpperCase();
                var mSexClass = m.sex === 'Male' ? 'male' : m.sex === 'Female' ? 'female' : 'default';
                html += '<div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid #f1f5f9;background:#f8fafc;border-radius:10px;">' +
                    '<div class="brgy-family-avatar ' + mSexClass + '" style="width:30px;height:30px;font-size:11px;">' + memberInitials + '</div>' +
                    '<div style="flex:1;min-width:0;"><div style="font-size:13px;font-weight:600;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + m.name + '</div><div style="font-size:11px;color:#64748b;">' + m.relationship + ' • Age: ' + (m.age || '—') + '</div></div>' +
                '</div>';
            });

            html += '</div></div>';

            contentEl.innerHTML = html;
            loadingEl.style.display = 'none';
            contentEl.style.display = 'block';

            footEl.innerHTML = '<a href="/faced/' + data.family_id + '" style="display:inline-flex;width:100%;justify-content:center;align-items:center;gap:6px;padding:10px;background:#10b981;color:#fff;border-radius:8px;font-size:12.5px;font-weight:700;text-decoration:none;transition:background .2s;box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);"><i class="fas fa-address-card"></i> View Full Family Card Details</a>';
            footEl.style.display = 'flex';
        }
    } catch (err) {
        console.error('Family details fetch error:', err);
        contentEl.innerHTML = '<div style="text-align:center;padding:32px;color:#ef4444;"><i class="fas fa-exclamation-triangle"></i> Failed to retrieve family record</div>';
        contentEl.style.display = 'block';
        loadingEl.style.display = 'none';
    }
}

// Close panel when clicking on empty map area
map.on('click', function(e) {
    // Don't close if click was on a barangay or in pick mode
    if (typeof pickMode !== 'undefined' && pickMode) return;
    if (e.defaultPrevented) return;  // was handled by barangay click
    if (activeDetailType !== null) {
        closeDetailPanel();
    }
});
