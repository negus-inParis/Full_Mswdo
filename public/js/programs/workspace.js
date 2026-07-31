/**
 * ============================================================================
 * BENEFICIARY SELECTION WORKSPACE — Main JS Module
 * ============================================================================
 * Handles: Barangay navigation, server-side search/pagination,
 *          selection session (in-memory), household expansion,
 *          preview & confirmation, and bulk enrollment.
 *
 * Architecture: Single IIFE module (BWSWorkspace) with no external deps.
 * ============================================================================
 */
window.BWSWorkspace = (function () {
    'use strict';

    // ── Configuration ──
    var root, programId, programMode, csrf;
    var enrolledFamilies = {};  // { familyId: true }
    var enrolledMembers  = {};  // { memberId: true } (individual mode)
    var enrolledHeads    = {};  // { familyId: true } (heads enrolled in individual mode)

    // ── State ──
    var selections     = {};   // { key: { family_id, member_id, name, barangay } }
    var currentPage    = 1;
    var currentSort    = 'last_name';
    var currentDir     = 'asc';
    var currentBarangay = null;
    var currentQuery   = '';
    var totalRecords   = 0;
    var lastPage       = 1;
    var perPage        = 25;
    var expandedRows   = {};   // { familyId: true }
    var isLoading      = false;
    var searchTimeout  = null;
    var brgyData       = [];

    // ── DOM Cache ──
    var dom = {};

    // =========================================================================
    // INIT
    // =========================================================================

    function init() {
        root = document.getElementById('workspaceRoot');
        if (!root) return;

        programId   = root.dataset.programId;
        programMode = root.dataset.programMode;
        csrf        = root.dataset.csrf;

        // Parse enrolled data
        try { JSON.parse(root.dataset.enrolledFamilies).forEach(function(id) { enrolledFamilies[id] = true; }); } catch(e){}
        try { JSON.parse(root.dataset.enrolledMembers).forEach(function(id) { enrolledMembers[id] = true; }); } catch(e){}
        try { JSON.parse(root.dataset.enrolledHeads).forEach(function(id) { enrolledHeads[id] = true; }); } catch(e){}

        // Cache DOM
        dom.brgyList       = document.getElementById('brgyList');
        dom.brgyFilter     = document.getElementById('brgyFilter');
        dom.globalSearch   = document.getElementById('globalSearch');
        dom.gridBody       = document.getElementById('gridBody');
        dom.emptyState     = document.getElementById('emptyState');
        dom.loadingState   = document.getElementById('loadingState');
        dom.paginationInfo = document.getElementById('paginationInfo');
        dom.paginationBtns = document.getElementById('paginationBtns');
        dom.summaryBar     = document.getElementById('summaryBar');
        dom.selectedCountTop = document.getElementById('selectedCountTop');
        dom.totalCount     = document.getElementById('totalCount');
        dom.summarySelected  = document.getElementById('summarySelected');
        dom.summaryHouseholds = document.getElementById('summaryHouseholds');
        dom.summaryBarangays = document.getElementById('summaryBarangays');
        dom.checkAll       = document.getElementById('checkAll');

        // Bind events
        bindEvents();

        // Load initial data
        loadBarangays();
        loadGrid();
    }

    // =========================================================================
    // EVENT BINDING
    // =========================================================================

    function bindEvents() {
        // Global search with debounce
        dom.globalSearch.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                currentQuery = dom.globalSearch.value.trim();
                currentPage = 1;
                loadGrid();
            }, 300);
        });

        // Barangay filter
        dom.brgyFilter.addEventListener('input', function () {
            filterBarangayList(this.value.trim().toLowerCase());
        });

        // Sortable columns
        document.querySelectorAll('.bws-grid thead th.sortable').forEach(function (th) {
            th.addEventListener('click', function () {
                var col = th.dataset.sort;
                if (currentSort === col) {
                    currentDir = currentDir === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort = col;
                    currentDir = 'asc';
                }
                currentPage = 1;
                loadGrid();
            });
        });

        // Check All
        dom.checkAll.addEventListener('change', function () {
            toggleAllVisible(this.checked);
        });

        // Select All button
        document.getElementById('btnSelectAll').addEventListener('click', function () {
            toggleAllVisible(true);
            dom.checkAll.checked = true;
        });

        // Clear selection button
        document.getElementById('btnClearSelection').addEventListener('click', clearSelection);

        // Clear All button (in summary bar)
        document.getElementById('btnClearAll').addEventListener('click', clearSelection);

        // Confirm button
        document.getElementById('btnConfirm').addEventListener('click', openConfirmModal);

        // Final confirm
        document.getElementById('btnFinalConfirm').addEventListener('click', submitEnrollment);

        // Modal overlay click
        document.getElementById('confirmModal').addEventListener('click', function (e) {
            if (e.target === this) closeConfirmModal();
        });

        // Keyboard: Escape closes modal
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeConfirmModal();
        });
    }

    // =========================================================================
    // BARANGAY PANEL
    // =========================================================================

    function loadBarangays() {
        fetch('/programs/' + programId + '/workspace/barangays', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            brgyData = json.data || [];
            renderBarangayList(brgyData);
        })
        .catch(function () {
            dom.brgyList.innerHTML = '<div style="padding:20px;text-align:center;color:#ef4444;font-size:12px;">Failed to load barangays</div>';
        });
    }

    function renderBarangayList(list) {
        // Calculate total
        var total = 0;
        list.forEach(function (b) { total += b.family_count; });

        var html = '<div class="bws-brgy-item bws-brgy-all' + (currentBarangay === null ? ' active' : '') + '" data-brgy="">' +
            '<span class="bws-brgy-name"><i class="fas fa-globe" style="margin-right:6px;font-size:11px;opacity:.5;"></i>All Barangays</span>' +
            '<span class="bws-brgy-count">' + total + '</span></div>';

        list.forEach(function (b) {
            var isActive = currentBarangay === b.name;
            html += '<div class="bws-brgy-item' + (isActive ? ' active' : '') + '" data-brgy="' + _esc(b.name) + '">' +
                '<span class="bws-brgy-name">' + _esc(b.name) + '</span>' +
                '<span class="bws-brgy-count">' + b.family_count + '</span></div>';
        });

        dom.brgyList.innerHTML = html;

        // Bind clicks
        dom.brgyList.querySelectorAll('.bws-brgy-item').forEach(function (el) {
            el.addEventListener('click', function () {
                var brgy = el.dataset.brgy || null;
                currentBarangay = brgy;
                currentPage = 1;

                dom.brgyList.querySelectorAll('.bws-brgy-item').forEach(function (x) { x.classList.remove('active'); });
                el.classList.add('active');

                loadGrid();
            });
        });
    }

    function filterBarangayList(term) {
        if (!term) {
            renderBarangayList(brgyData);
            return;
        }
        var filtered = brgyData.filter(function (b) {
            return b.name.toLowerCase().indexOf(term) !== -1;
        });
        renderBarangayList(filtered);
    }

    // =========================================================================
    // DATA GRID — Fetch + Render
    // =========================================================================

    function loadGrid() {
        if (isLoading) return;
        isLoading = true;

        dom.loadingState.style.display = 'flex';
        dom.emptyState.style.display = 'none';
        dom.gridBody.innerHTML = '';

        var url = '/programs/' + programId + '/workspace/search?' +
            'q=' + encodeURIComponent(currentQuery) +
            '&page=' + currentPage +
            '&per_page=' + perPage +
            '&sort=' + currentSort +
            '&dir=' + currentDir +
            (currentBarangay ? '&barangay=' + encodeURIComponent(currentBarangay) : '');

        fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            isLoading = false;
            dom.loadingState.style.display = 'none';

            totalRecords = json.total || 0;
            lastPage = json.last_page || 1;
            perPage = json.per_page || 25;
            dom.totalCount.textContent = totalRecords;

            var records = json.data || [];

            if (records.length === 0) {
                dom.emptyState.style.display = 'flex';
                dom.paginationInfo.textContent = 'No records';
                dom.paginationBtns.innerHTML = '';
                return;
            }

            renderGridRows(records);
            renderPagination();
            updateSortHeaders();
        })
        .catch(function () {
            isLoading = false;
            dom.loadingState.style.display = 'none';
            dom.gridBody.innerHTML = '<tr><td colspan="11" style="text-align:center;padding:30px;color:#ef4444;">Failed to load data. Please try again.</td></tr>';
        });
    }

    function renderGridRows(records) {
        var html = '';

        records.forEach(function (r) {
            var key = selKey(r.family_id, null);
            var isSelected = !!selections[key];
            var isEnrolled = !!enrolledFamilies[r.family_id];
            var isExpanded = !!expandedRows[r.family_id];

            var fullName = (r.last_name || '') + ', ' + (r.first_name || '');
            if (r.middle_name) fullName += ' ' + r.middle_name;

            var tags = '';
            if (r.is_4ps_beneficiary) tags += '<span class="bws-badge fourps">4Ps</span> ';
            if (r.is_ip) tags += '<span class="bws-badge ip">IP</span> ';

            var statusHtml = '';
            if (isEnrolled) {
                statusHtml = '<span class="bws-badge enrolled-badge"><i class="fas fa-check" style="font-size:8px;"></i> Enrolled</span>';
            }

            var checkboxHtml = '';
            if (programMode === 'household') {
                if (isEnrolled) {
                    checkboxHtml = '<input type="checkbox" disabled checked title="Already enrolled">';
                } else {
                    checkboxHtml = '<input type="checkbox" class="row-check" data-family="' + r.family_id + '"' +
                        ' data-name="' + _esc(fullName) + '"' +
                        ' data-barangay="' + _esc(r.barangay || '') + '"' +
                        (isSelected ? ' checked' : '') + '>';
                }
            } else {
                // Individual mode — checkbox for head
                var headEnrolled = !!enrolledHeads[r.family_id];
                if (headEnrolled) {
                    checkboxHtml = '<input type="checkbox" disabled checked title="Head already enrolled">';
                } else {
                    var headKey = selKey(r.family_id, null);
                    var headSelected = !!selections[headKey];
                    checkboxHtml = '<input type="checkbox" class="row-check" data-family="' + r.family_id + '"' +
                        ' data-name="' + _esc(fullName) + '"' +
                        ' data-barangay="' + _esc(r.barangay || '') + '"' +
                        (headSelected ? ' checked' : '') + '>';
                }
            }

            var rowClass = '';
            if (isEnrolled) rowClass = ' enrolled';
            if (isSelected) rowClass = ' selected';

            html += '<tr class="family-row' + rowClass + '" data-family="' + r.family_id + '">' +
                '<td class="col-check">' + checkboxHtml + '</td>' +
                '<td style="font-weight:700;color:var(--programs,#f59e0b);font-size:12px;">#' + r.family_id + '</td>' +
                '<td>' +
                    '<div class="bws-name">' + _esc(fullName) + '</div>' +
                    '<div class="bws-name-sub">' + _esc(r.purok || '') + (r.contact_primary ? ' · ' + r.contact_primary : '') + '</div>' +
                '</td>' +
                '<td><span class="bws-badge head"><i class="fas fa-crown" style="font-size:8px;"></i> Head</span></td>' +
                '<td>' + _esc(r.barangay || '—') + '</td>' +
                '<td>' + (r.age || '—') + '</td>' +
                '<td>' + _esc(r.sex || '—') + '</td>' +
                '<td style="text-align:center;font-weight:700;">' + (r.members_count || 0) + '</td>' +
                '<td>' + tags + '</td>' +
                '<td>' + statusHtml + '</td>' +
                '<td style="text-align:center;">' +
                    (r.members_count > 0 ? '<button class="bws-expand-btn' + (isExpanded ? ' open' : '') + '" data-family="' + r.family_id + '" title="Show members">' +
                        '<i class="fas fa-chevron-right"></i> <span>' + r.members_count + '</span></button>' : '—') +
                '</td>' +
            '</tr>';

            // If expanded, add placeholder for members
            if (isExpanded) {
                html += '<tr class="bws-member-loading" data-family-members="' + r.family_id + '">' +
                    '<td colspan="11" style="padding:10px 50px;color:#94a3b8;font-size:12px;">' +
                    '<i class="fas fa-spinner fa-spin"></i> Loading members...</td></tr>';
            }
        });

        dom.gridBody.innerHTML = html;

        // Bind checkbox events
        dom.gridBody.querySelectorAll('.row-check').forEach(function (cb) {
            cb.addEventListener('change', function () {
                var fid = parseInt(cb.dataset.family);
                var mid = cb.dataset.member ? parseInt(cb.dataset.member) : null;
                var name = cb.dataset.name;
                var brgy = cb.dataset.barangay;

                if (cb.checked) {
                    addSelection(fid, mid, name, brgy);
                } else {
                    removeSelection(fid, mid);
                }
                updateUI();
            });
        });

        // Bind expand buttons
        dom.gridBody.querySelectorAll('.bws-expand-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var fid = parseInt(btn.dataset.family);
                toggleExpand(fid, btn);
            });
        });

        // Re-expand already-expanded rows
        Object.keys(expandedRows).forEach(function (fid) {
            var btn = dom.gridBody.querySelector('.bws-expand-btn[data-family="' + fid + '"]');
            if (btn) {
                loadFamilyMembers(parseInt(fid), btn);
            }
        });
    }

    // =========================================================================
    // SORTING
    // =========================================================================

    function updateSortHeaders() {
        document.querySelectorAll('.bws-grid thead th.sortable').forEach(function (th) {
            var col = th.dataset.sort;
            th.classList.remove('sorted');
            var icon = th.querySelector('.sort-icon');
            if (col === currentSort) {
                th.classList.add('sorted');
                icon.className = 'fas fa-sort-' + (currentDir === 'asc' ? 'alpha-down' : 'alpha-up') + ' sort-icon';
                if (col === 'age' || col === 'family_id') {
                    icon.className = 'fas fa-sort-' + (currentDir === 'asc' ? 'numeric-down' : 'numeric-up') + ' sort-icon';
                }
            } else {
                icon.className = 'fas fa-sort sort-icon';
            }
        });
    }

    // =========================================================================
    // PAGINATION
    // =========================================================================

    function renderPagination() {
        var start = ((currentPage - 1) * perPage) + 1;
        var end = Math.min(currentPage * perPage, totalRecords);
        dom.paginationInfo.textContent = 'Showing ' + start + '–' + end + ' of ' + totalRecords;

        var html = '';

        // Previous
        html += '<button class="bws-page-btn"' + (currentPage <= 1 ? ' disabled' : '') + ' data-page="' + (currentPage - 1) + '">' +
            '<i class="fas fa-chevron-left" style="font-size:10px;"></i></button>';

        // Page numbers
        var pages = getPageRange(currentPage, lastPage);
        pages.forEach(function (p) {
            if (p === '...') {
                html += '<span style="padding:6px 4px;font-size:12px;color:#94a3b8;">…</span>';
            } else {
                html += '<button class="bws-page-btn' + (p === currentPage ? ' active' : '') + '" data-page="' + p + '">' + p + '</button>';
            }
        });

        // Next
        html += '<button class="bws-page-btn"' + (currentPage >= lastPage ? ' disabled' : '') + ' data-page="' + (currentPage + 1) + '">' +
            '<i class="fas fa-chevron-right" style="font-size:10px;"></i></button>';

        dom.paginationBtns.innerHTML = html;

        // Bind page clicks
        dom.paginationBtns.querySelectorAll('.bws-page-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.disabled) return;
                var p = parseInt(btn.dataset.page);
                if (p >= 1 && p <= lastPage && p !== currentPage) {
                    currentPage = p;
                    loadGrid();
                    document.getElementById('gridWrap').scrollTop = 0;
                }
            });
        });
    }

    function getPageRange(current, last) {
        if (last <= 7) {
            var arr = [];
            for (var i = 1; i <= last; i++) arr.push(i);
            return arr;
        }
        var pages = [1];
        if (current > 3) pages.push('...');
        var start = Math.max(2, current - 1);
        var end = Math.min(last - 1, current + 1);
        for (var j = start; j <= end; j++) pages.push(j);
        if (current < last - 2) pages.push('...');
        pages.push(last);
        return pages;
    }

    // =========================================================================
    // HOUSEHOLD EXPANSION
    // =========================================================================

    function toggleExpand(familyId, btn) {
        if (expandedRows[familyId]) {
            delete expandedRows[familyId];
            btn.classList.remove('open');
            // Remove member rows
            var memberRows = dom.gridBody.querySelectorAll('[data-family-members="' + familyId + '"]');
            memberRows.forEach(function (r) { r.remove(); });
        } else {
            expandedRows[familyId] = true;
            btn.classList.add('open');
            loadFamilyMembers(familyId, btn);
        }
    }

    function loadFamilyMembers(familyId, btn) {
        var parentRow = btn.closest('tr');

        // Insert loading placeholder
        var loadingRow = document.createElement('tr');
        loadingRow.className = 'bws-member-loading';
        loadingRow.setAttribute('data-family-members', familyId);
        loadingRow.innerHTML = '<td colspan="11" style="padding:10px 50px;color:#94a3b8;font-size:12px;">' +
            '<i class="fas fa-spinner fa-spin"></i> Loading members...</td>';
        parentRow.after(loadingRow);

        fetch('/programs/' + programId + '/workspace/family/' + familyId, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            // Remove loading row
            loadingRow.remove();

            var members = json.members || [];
            if (members.length === 0) {
                var emptyRow = document.createElement('tr');
                emptyRow.className = 'bws-member-row';
                emptyRow.setAttribute('data-family-members', familyId);
                emptyRow.innerHTML = '<td colspan="11" class="bws-member-row"><div class="bws-member-indent" style="padding-left:56px;color:#94a3b8;font-size:12px;">No additional members</div></td>';
                parentRow.after(emptyRow);
                return;
            }

            // Render member rows in reverse so they insert in correct order
            members.reverse().forEach(function (m) {
                var row = document.createElement('tr');
                row.className = 'bws-member-row';
                row.setAttribute('data-family-members', familyId);

                var checkHtml = '';
                if (programMode === 'individual') {
                    var mEnrolled = !!enrolledMembers[m.member_id];
                    var mKey = selKey(familyId, m.member_id);
                    var mSelected = !!selections[mKey];

                    if (mEnrolled) {
                        checkHtml = '<input type="checkbox" disabled checked title="Already enrolled">';
                    } else {
                        checkHtml = '<input type="checkbox" class="row-check" data-family="' + familyId + '" data-member="' + m.member_id + '"' +
                            ' data-name="' + _esc(m.full_name) + '"' +
                            ' data-barangay="' + _esc(json.head.barangay || '') + '"' +
                            (mSelected ? ' checked' : '') + '>';
                    }
                }

                row.innerHTML = '<td class="col-check">' + checkHtml + '</td>' +
                    '<td style="font-size:11px;color:#94a3b8;">—</td>' +
                    '<td><div class="bws-member-indent">' + _esc(m.full_name) + '</div></td>' +
                    '<td><span class="bws-badge member">' + _esc(m.relationship || 'Member') + '</span></td>' +
                    '<td style="color:#94a3b8;">' + _esc(json.head.barangay || '—') + '</td>' +
                    '<td>' + (m.age || '—') + '</td>' +
                    '<td>' + _esc(m.sex || '—') + '</td>' +
                    '<td></td><td></td>' +
                    '<td>' + (enrolledMembers[m.member_id] ? '<span class="bws-badge enrolled-badge"><i class="fas fa-check" style="font-size:8px;"></i> Enrolled</span>' : '') + '</td>' +
                    '<td></td>';

                parentRow.after(row);

                // Bind member checkbox
                var cb = row.querySelector('.row-check');
                if (cb) {
                    cb.addEventListener('change', function () {
                        var fid = parseInt(cb.dataset.family);
                        var mid = parseInt(cb.dataset.member);
                        if (cb.checked) {
                            addSelection(fid, mid, cb.dataset.name, cb.dataset.barangay);
                        } else {
                            removeSelection(fid, mid);
                        }
                        updateUI();
                    });
                }
            });
        })
        .catch(function () {
            loadingRow.innerHTML = '<td colspan="11" style="padding:10px 50px;color:#ef4444;font-size:12px;">Failed to load members</td>';
        });
    }

    // =========================================================================
    // SELECTION SESSION (In-Memory)
    // =========================================================================

    function selKey(familyId, memberId) {
        return familyId + ':' + (memberId || 'head');
    }

    function addSelection(familyId, memberId, name, barangay) {
        var key = selKey(familyId, memberId);
        selections[key] = {
            family_id: familyId,
            member_id: memberId || null,
            name: name,
            barangay: barangay,
        };
    }

    function removeSelection(familyId, memberId) {
        var key = selKey(familyId, memberId);
        delete selections[key];
    }

    function clearSelection() {
        selections = {};
        dom.checkAll.checked = false;
        updateUI();
        loadGrid(); // Re-render to uncheck all
    }

    function toggleAllVisible(checked) {
        dom.gridBody.querySelectorAll('.row-check').forEach(function (cb) {
            if (cb.disabled) return;
            cb.checked = checked;

            var fid = parseInt(cb.dataset.family);
            var mid = cb.dataset.member ? parseInt(cb.dataset.member) : null;

            if (checked) {
                addSelection(fid, mid, cb.dataset.name, cb.dataset.barangay);
            } else {
                removeSelection(fid, mid);
            }
        });
        updateUI();
    }

    function getSelectionCount() {
        return Object.keys(selections).length;
    }

    function getSelectionArray() {
        return Object.values(selections);
    }

    function getSelectionStats() {
        var arr = getSelectionArray();
        var families = {};
        var barangays = {};

        arr.forEach(function (s) {
            families[s.family_id] = true;
            if (s.barangay) barangays[s.barangay] = true;
        });

        return {
            total:      arr.length,
            households: Object.keys(families).length,
            barangays:  Object.keys(barangays).length,
        };
    }

    // =========================================================================
    // UI UPDATE
    // =========================================================================

    function updateUI() {
        var count = getSelectionCount();
        var stats = getSelectionStats();

        dom.selectedCountTop.textContent = count;
        dom.summarySelected.textContent = count;
        dom.summaryHouseholds.textContent = stats.households;
        dom.summaryBarangays.textContent = stats.barangays;

        if (count > 0) {
            dom.summaryBar.classList.remove('hidden');
        } else {
            dom.summaryBar.classList.add('hidden');
        }

        // Update row highlighting
        dom.gridBody.querySelectorAll('.family-row').forEach(function (row) {
            var fid = row.dataset.family;
            var key = selKey(fid, null);
            if (selections[key]) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
            }
        });
    }

    // =========================================================================
    // CONFIRMATION MODAL
    // =========================================================================

    function openConfirmModal() {
        var count = getSelectionCount();
        if (count === 0) return;

        var stats = getSelectionStats();
        var arr = getSelectionArray();

        // Stats grid
        var statsHtml = '<div class="bws-modal-stat">' +
            '<div class="bws-modal-stat-value">' + stats.total + '</div>' +
            '<div class="bws-modal-stat-label">Total Selected</div></div>' +
            '<div class="bws-modal-stat">' +
            '<div class="bws-modal-stat-value">' + stats.households + '</div>' +
            '<div class="bws-modal-stat-label">Households</div></div>' +
            '<div class="bws-modal-stat">' +
            '<div class="bws-modal-stat-value">' + stats.barangays + '</div>' +
            '<div class="bws-modal-stat-label">Barangays</div></div>' +
            '<div class="bws-modal-stat">' +
            '<div class="bws-modal-stat-value">' + (programMode === 'household' ? '🏠' : '👤') + '</div>' +
            '<div class="bws-modal-stat-label">' + (programMode === 'household' ? 'Household' : 'Individual') + ' Mode</div></div>';

        document.getElementById('confirmStats').innerHTML = statsHtml;

        // Preview list
        var listHtml = '<table style="width:100%;border-collapse:collapse;font-size:12px;">' +
            '<thead><tr style="background:#f8fafc;">' +
            '<th style="padding:8px 12px;text-align:left;font-size:10px;font-weight:800;color:#64748b;text-transform:uppercase;">Name</th>' +
            '<th style="padding:8px 12px;text-align:left;font-size:10px;font-weight:800;color:#64748b;text-transform:uppercase;">Family ID</th>' +
            '<th style="padding:8px 12px;text-align:left;font-size:10px;font-weight:800;color:#64748b;text-transform:uppercase;">Barangay</th>' +
            '<th style="padding:8px 12px;text-align:left;font-size:10px;font-weight:800;color:#64748b;text-transform:uppercase;">Role</th>' +
            '</tr></thead><tbody>';

        arr.forEach(function (s) {
            var role = s.member_id ? 'Member' : 'Head';
            listHtml += '<tr style="border-bottom:1px solid #f1f5f9;">' +
                '<td style="padding:7px 12px;font-weight:600;">' + _esc(s.name) + '</td>' +
                '<td style="padding:7px 12px;color:var(--programs,#f59e0b);font-weight:700;">#' + s.family_id + '</td>' +
                '<td style="padding:7px 12px;">' + _esc(s.barangay || '—') + '</td>' +
                '<td style="padding:7px 12px;"><span class="bws-badge ' + (s.member_id ? 'member' : 'head') + '">' + role + '</span></td></tr>';
        });

        listHtml += '</tbody></table>';
        document.getElementById('confirmList').innerHTML = listHtml;

        // Show modal
        document.getElementById('confirmModal').classList.add('show');
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.remove('show');
    }

    // =========================================================================
    // SUBMIT ENROLLMENT
    // =========================================================================

    function submitEnrollment() {
        var arr = getSelectionArray();
        if (arr.length === 0) return;

        var btnConfirm = document.getElementById('btnFinalConfirm');
        btnConfirm.disabled = true;
        btnConfirm.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enrolling...';

        var payload = arr.map(function (s) {
            return { family_id: s.family_id, member_id: s.member_id };
        });

        fetch('/programs/' + programId + '/workspace/enroll', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ selections: payload }),
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.success) {
                // Redirect back to program show page
                window.location.href = '/programs/' + programId + '?tab=beneficiaries&msg=' +
                    encodeURIComponent(json.message);
            } else {
                btnConfirm.disabled = false;
                btnConfirm.innerHTML = '<i class="fas fa-check"></i> Enroll Beneficiaries';
                alert('Error: ' + (json.message || 'Unknown error'));
            }
        })
        .catch(function (err) {
            btnConfirm.disabled = false;
            btnConfirm.innerHTML = '<i class="fas fa-check"></i> Enroll Beneficiaries';
            alert('Network error. Please try again.');
        });
    }

    // =========================================================================
    // UTILITY
    // =========================================================================

    function _esc(str) {
        if (!str) return '';
        var d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    // =========================================================================
    // AUTO-INIT
    // =========================================================================

    document.addEventListener('DOMContentLoaded', init);

    // Public API
    return {
        closeConfirmModal: closeConfirmModal,
    };

})();
